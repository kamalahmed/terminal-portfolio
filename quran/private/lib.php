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

// ---------------------------------------------------------------------------
// Latest release on GitHub (public repo kamalahmed/hafezi-quran-releases).
// The download endpoint redirects there; the page takes version, date, size and
// SHA-256 from the release's update.json. Cached on the server for ~10 minutes.
// ---------------------------------------------------------------------------
const HQ_GH_REPO     = 'kamalahmed/hafezi-quran-releases';
const HQ_GH_TTL      = 600;  // seconds a successful lookup is reused
const HQ_GH_FAIL_TTL = 120;  // seconds before retrying after a failed lookup
const HQ_GH_TIMEOUT  = 5;    // seconds per HTTP request

// Small HTTPS GET with a timeout. Returns [status, body] or [0, ''].
function hq_http_get(string $url): array {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 3,
            CURLOPT_CONNECTTIMEOUT => 3, CURLOPT_TIMEOUT => HQ_GH_TIMEOUT,
            CURLOPT_USERAGENT => 'kamalahmed.me-quran-site',
            CURLOPT_HTTPHEADER => ['Accept: application/vnd.github+json'],
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
        ]);
        $body = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        return [$code, is_string($body) ? $body : ''];
    }
    $ctx = stream_context_create(['http' => ['timeout' => HQ_GH_TIMEOUT, 'user_agent' => 'kamalahmed.me-quran-site', 'header' => "Accept: application/vnd.github+json\r\n", 'ignore_errors' => true]]);
    $body = @file_get_contents($url, false, $ctx);
    $code = 0;
    foreach ($http_response_header ?? [] as $h) if (preg_match('~^HTTP/\S+\s+(\d{3})~', $h, $m)) $code = (int)$m[1];
    return [$code, is_string($body) ? $body : ''];
}

function hq_version_ok(string $v): bool {
    return (bool)preg_match('/^\d+\.\d+\.\d+$/', $v) && version_compare($v, '1.0.0', '<');
}

// Asks GitHub for the latest release and its update.json. Returns the release data or null.
function hq_github_fetch(): ?array {
    [$code, $body] = hq_http_get('https://api.github.com/repos/' . HQ_GH_REPO . '/releases/latest');
    if ($code !== 200) return null;
    $rel = json_decode($body, true);
    if (!is_array($rel) || !empty($rel['draft'])) return null;
    $tag = (string)($rel['tag_name'] ?? '');
    $ver = ltrim($tag, 'vV');
    if (!hq_version_ok($ver)) return null;

    $apk = null; $upd = null;
    foreach ((array)($rel['assets'] ?? []) as $a) {
        if (!is_array($a) || ($a['state'] ?? '') !== 'uploaded') continue;
        $name = (string)($a['name'] ?? '');
        if ($name === 'hafezi-quran-v' . $ver . '-beta.apk') $apk = $a;
        if ($name === 'update.json') $upd = $a;
    }
    if (!$apk) return null;
    $apkUrl = (string)($apk['browser_download_url'] ?? '');
    if (!hq_github_asset_ok($apkUrl, $ver)) return null;

    $sha = ''; $size = (int)($apk['size'] ?? 0);
    if (preg_match('/^sha256:([a-f0-9]{64})$/', (string)($apk['digest'] ?? ''), $m)) $sha = $m[1];

    // update.json is the source of truth for what the page shows, when it agrees with the release.
    if ($upd && !empty($upd['browser_download_url'])) {
        [$uc, $ub] = hq_http_get((string)$upd['browser_download_url']);
        $u = $uc === 200 ? json_decode($ub, true) : null;
        if (is_array($u) && (string)($u['versionName'] ?? '') === $ver) {
            if (preg_match('/^[a-f0-9]{64}$/', strtolower((string)($u['sha256'] ?? '')))) $sha = strtolower((string)$u['sha256']);
            if ((int)($u['size'] ?? 0) > 0) $size = (int)$u['size'];
            if (isset($u['apk']) && hq_github_asset_ok((string)$u['apk'], $ver)) $apkUrl = (string)$u['apk'];
        }
    }
    if ($sha === '') return null;

    // update.json has no date, so the release date is when it was published on GitHub (Dubai time).
    try { $d = new DateTime((string)($rel['published_at'] ?? 'now')); } catch (Exception $e) { $d = new DateTime('now'); }
    $date = $d->setTimezone(new DateTimeZone('Asia/Dubai'))->format('Y-m-d');
    return ['version' => $ver, 'file' => basename($apkUrl), 'date' => $date, 'bytes' => $size, 'sha256' => $sha, 'apk_url' => $apkUrl];
}

// Only an APK asset of this repo and this version may be redirected to (no open redirect).
function hq_github_asset_ok(string $url, string $ver): bool {
    $want = 'https://github.com/' . HQ_GH_REPO . '/releases/download/';
    return (bool)preg_match('~^' . preg_quote($want, '~') . 'v?' . preg_quote($ver, '~') . '/hafezi-quran-v' . preg_quote($ver, '~') . '-beta\.apk$~', $url);
}

// Cached GitHub release, or null when GitHub can't be reached and nothing is cached.
function hq_github_release(): ?array {
    static $memo = false;
    if ($memo !== false) return $memo;
    $f = __DIR__ . '/cache-gh-release.json';
    $c = is_file($f) ? json_decode((string)@file_get_contents($f), true) : null;
    $c = is_array($c) ? $c : [];
    $last = isset($c['data']) && is_array($c['data']) ? $c['data'] : null;
    $age = time() - (int)($c['checked'] ?? 0);
    $ttl = !empty($c['ok']) ? HQ_GH_TTL : HQ_GH_FAIL_TTL;
    if ($age >= 0 && $age < $ttl) return $memo = $last;

    $fresh = hq_github_fetch();
    $new = ['checked' => time(), 'ok' => $fresh !== null, 'data' => $fresh ?? $last];
    $tmp = $f . '.' . getmypid() . '.tmp';
    if (@file_put_contents($tmp, json_encode($new), LOCK_EX) !== false) @rename($tmp, $f);
    return $memo = $new['data'];
}

// What the page shows and what the download serves: GitHub's latest release when known,
// otherwise the APK stored on this server (written by tools/publish_apk.sh).
function hq_current_release(): array {
    $local = hq_release();
    $localOk = $local['exists'] && hq_version_ok((string)$local['version']);
    $gh = hq_github_release();
    if ($gh) {
        return ['source' => 'github', 'version' => $gh['version'], 'file' => $gh['file'], 'date' => $gh['date'],
                'bytes' => (int)$gh['bytes'], 'sha256' => $gh['sha256'], 'apk_url' => $gh['apk_url'],
                'min_android' => $local['min_android'], 'available' => true];
    }
    return ['source' => 'local', 'version' => $local['version'], 'file' => $local['file'], 'date' => $local['date'],
            'bytes' => (int)$local['bytes'], 'sha256' => $local['sha256'], 'apk_url' => '',
            'min_android' => $local['min_android'], 'available' => $localOk, 'path' => $local['path']];
}
