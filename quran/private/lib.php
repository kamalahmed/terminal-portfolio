<?php
// Shared helpers for the page and the download endpoints.
if (!defined('HQ')) { http_response_code(403); exit; }

const HQ_TOKEN_TTL   = 180;   // seconds a download link stays valid
const HQ_NONCE_MIN   = 2;     // page must be open this long before a link is issued
const HQ_NONCE_TTL   = 7200;  // page nonce lifetime
const HQ_POW_PREFIX  = '000'; // proof-of-work: sha256(nonce:counter) must start with this

function hq_release(): array {
    $r = require __DIR__ . '/release.php';
    if (!preg_match('/^hafezi-quran-v[0-9.]+-beta\.apk$/', (string)$r['file'])) $r['file'] = 'missing.apk';
    $path = __DIR__ . '/' . basename($r['file']);
    $r['path']  = $path;
    $r['exists'] = is_file($path);
    $r['bytes'] = $r['exists'] ? filesize($path) : 0;
    $r['sha256'] = $r['exists'] ? hq_sha256_cached($path) : '';
    return $r;
}

function hq_sha256_cached(string $path): string {
    $key = __DIR__ . '/cache-' . md5($path . '|' . filesize($path) . '|' . filemtime($path)) . '.txt';
    if (is_file($key)) { $v = trim((string)@file_get_contents($key)); if (strlen($v) === 64) return $v; }
    $v = hash_file('sha256', $path);
    @file_put_contents($key, $v);
    return $v;
}

// The signing key lives only on the server: created once on first use (exclusive create,
// so parallel first requests agree), read as plain text so no opcode cache can keep a stale copy.
function hq_secret(): string {
    static $k = null;
    if ($k !== null) return $k;
    $f = __DIR__ . '/secret.key';
    if (!is_file($f)) {
        $fh = @fopen($f, 'x');
        if ($fh) { fwrite($fh, bin2hex(random_bytes(32))); fclose($fh); @chmod($f, 0600); }
        else usleep(50000);
    }
    $k = trim((string)@file_get_contents($f));
    if (strlen($k) < 64) { http_response_code(503); exit; }
    return $k;
}

function hq_b64(string $s): string { return rtrim(strtr(base64_encode($s), '+/', '-_'), '='); }
function hq_unb64(string $s): string { return (string)base64_decode(strtr($s, '-_', '+/')); }

function hq_sign(string $data): string { return hq_b64(hash_hmac('sha256', $data, hq_secret(), true)); }

function hq_ua(): string { return substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 512); }

function hq_is_bot(string $ua): bool {
    if (trim($ua) === '' || strlen($ua) < 20) return true;
    if (stripos($ua, 'Mozilla/') !== 0) return true;
    return (bool)preg_match('~bot\b|bot/|crawl|spider|slurp|scrap|curl|wget|python|httpclient|http-client|java/|go-http|libwww|perl|ruby|php/|okhttp|axios|node-fetch|undici|aiohttp|httpx|postman|insomnia|powershell|headless|phantom|selenium|puppeteer|playwright|lighthouse|pagespeed|facebookexternalhit|preview|monitor|uptime|feedfetcher|mediapartners|ia_archiver|archive\.org|semrush|ahrefs|mj12|dotbot|petal|bytespider|gptbot|ccbot|claude|anthropic|perplexity|amazonbot|applebot|yandex|baidu|bingpreview|duckduck|sogou|exabot|seznam|qwant|discord|telegram|whatsapp|slack|twitter|skype|linkedin~i', $ua);
}

function hq_allowed_hosts(): array {
    $h = ['kamalahmed.me', 'www.kamalahmed.me'];
    if (getenv('HQ_DEV') === '1') { $h[] = 'localhost:8088'; $h[] = '127.0.0.1:8088'; }
    return $h;
}

function hq_host_ok(?string $url): bool {
    if (!$url) return false;
    $p = parse_url($url);
    if (!$p || empty($p['host'])) return false;
    $host = strtolower($p['host']) . (isset($p['port']) ? ':' . $p['port'] : '');
    return in_array($host, hq_allowed_hosts(), true);
}

// Origin/Referer must be this site. Returns false when absent or foreign.
function hq_origin_ok(): bool {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $ref    = $_SERVER['HTTP_REFERER'] ?? '';
    if ($origin !== '' && !hq_host_ok($origin)) return false;
    if ($ref !== '' && !hq_host_ok($ref)) return false;
    return $origin !== '' || $ref !== '';
}

function hq_client_ip(): string {
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) return trim(explode(',', $_SERVER[$k])[0]);
    }
    return '0.0.0.0';
}

// Light per-IP limit; fails open when the folder is not writable.
function hq_rate_ok(string $bucket, int $max, int $window): bool {
    $dir = __DIR__ . '/rl';
    if (!is_dir($dir) && !@mkdir($dir, 0700)) return true;
    $f = $dir . '/' . $bucket . '-' . md5(hq_client_ip()) . '.txt';
    $now = time();
    $hits = [];
    if (is_file($f)) foreach (explode(',', (string)@file_get_contents($f)) as $t) if ((int)$t > $now - $window) $hits[] = (int)$t;
    if (count($hits) >= $max) return false;
    $hits[] = $now;
    @file_put_contents($f, implode(',', $hits), LOCK_EX);
    if (mt_rand(1, 200) === 1) foreach ((array)glob($dir . '/*.txt') as $old) if (@filemtime($old) < $now - 86400) @unlink($old);
    return true;
}

// Page nonce: issued when the page renders, used for the proof-of-work.
function hq_make_nonce(): string {
    $ts = time(); $rnd = bin2hex(random_bytes(8));
    return $ts . '.' . $rnd . '.' . hq_sign('n|' . $ts . '|' . $rnd);
}
function hq_check_nonce(string $n): bool {
    $p = explode('.', $n);
    if (count($p) !== 3 || !ctype_digit($p[0])) return false;
    if (!hash_equals(hq_sign('n|' . $p[0] . '|' . $p[1]), $p[2])) return false;
    $age = time() - (int)$p[0];
    return $age >= HQ_NONCE_MIN && $age <= HQ_NONCE_TTL;
}

function hq_no_cache(): void {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('X-Robots-Tag: noindex, nofollow, noarchive');
    header('X-Content-Type-Options: nosniff');
}

function hq_deny(int $code, string $why): void {
    hq_no_cache();
    http_response_code($code);
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    if (strpos($accept, 'application/json') !== false) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => $why]);
    } else {
        header('Content-Type: text/html; charset=utf-8');
        echo '<!doctype html><html lang="bn"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>ডাউনলোড লিংকটি কাজ করছে না</title>'
           . '<body style="font:18px/1.7 system-ui,sans-serif;max-width:560px;margin:12vh auto;padding:0 20px;color:#23201c;background:#fbf4e6">'
           . '<h1 style="font-size:24px">লিংকটির মেয়াদ শেষ বা এটি সরাসরি খোলা যায় না।</h1>'
           . '<p>অ্যাপটি ডাউনলোড করতে অনুগ্রহ করে মূল পাতায় ফিরে যান এবং ডাউনলোড বোতামে চাপুন।</p>'
           . '<p lang="en" style="color:#5d564c">This download link has expired or can’t be opened directly. Please use the download button on the page.</p>'
           . '<p><a href="/quran/#download" style="color:#0f5e52">← নূরানী হাফেজী কুরআন · ডাউনলোড</a></p></body></html>';
    }
    exit;
}
