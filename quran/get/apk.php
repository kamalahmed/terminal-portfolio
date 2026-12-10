<?php
// Streams the APK only for a valid, unexpired link from the download button.
define('HQ', 1);
require __DIR__ . '/../private/lib.php';

$method = $_SERVER['REQUEST_METHOD'] ?? '';
if ($method !== 'GET' && $method !== 'HEAD') hq_deny(405, 'method');
$ua = hq_ua();
if (hq_is_bot($ua)) hq_deny(403, 'agent');

// Referer must be this site. A browser that strips it is still accepted
// when it reports a same-origin navigation.
$ref = $_SERVER['HTTP_REFERER'] ?? '';
if ($ref !== '') { if (!hq_host_ok($ref)) hq_deny(403, 'referer'); }
elseif (($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '') !== 'same-origin') hq_deny(403, 'referer');

$t = (string)($_GET['t'] ?? '');
$p = explode('.', $t);
if (count($p) !== 3 || !ctype_digit($p[0])) hq_deny(403, 'token');
$age = time() - (int)$p[0];
if ($age < 0 || $age > HQ_TOKEN_TTL) hq_deny(403, 'expired');
$sid = $_COOKIE['hq_s'] ?? '';
if (!preg_match('/^[a-f0-9]{32}$/', $sid)) hq_deny(403, 'session');
$want = hq_sign('t|' . $p[0] . '|' . $p[1] . '|' . $sid . '|' . hash('sha256', $ua));
if (!hash_equals($want, $p[2])) hq_deny(403, 'token');
if (!hq_rate_ok('dl', 10, 600)) hq_deny(429, 'rate');

// Latest release from GitHub (cached); the APK on this server is the fallback.
$gh = hq_github_release();
if ($gh) {
    hq_no_cache();
    header('Referrer-Policy: no-referrer');
    header('Location: ' . $gh['apk_url'], true, 302);
    exit;
}

$r = hq_release();
if (!$r['exists'] || !hq_version_ok((string)$r['version'])) hq_deny(404, 'missing');

hq_no_cache();
header('Content-Type: application/vnd.android.package-archive');
header('Content-Disposition: attachment; filename="' . basename($r['file']) . '"');
header('Content-Length: ' . $r['bytes']);
header('X-Content-SHA256: ' . $r['sha256']);
if ($method === 'HEAD') exit;

@set_time_limit(0);
while (ob_get_level()) ob_end_clean();
$fh = fopen($r['path'], 'rb');
while (!feof($fh)) { echo fread($fh, 1 << 16); flush(); if (connection_aborted()) break; }
fclose($fh);
