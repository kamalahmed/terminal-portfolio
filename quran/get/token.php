<?php
// Issues a short-lived signed download link. Called by the page's download button.
define('HQ', 1);
require __DIR__ . '/../private/lib.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') hq_deny(405, 'method');
if (($_SERVER['HTTP_X_HQ_REQUEST'] ?? '') !== '1') hq_deny(403, 'header');
$ua = hq_ua();
if (hq_is_bot($ua)) hq_deny(403, 'agent');
if (!hq_origin_ok()) hq_deny(403, 'origin');
if (!hq_rate_ok('tok', 20, 600)) hq_deny(429, 'rate');

$in = json_decode((string)file_get_contents('php://input', false, null, 0, 4096), true);
$nonce = is_array($in) ? (string)($in['n'] ?? '') : '';
$ctr   = is_array($in) ? (string)($in['c'] ?? '') : '';
if (!hq_check_nonce($nonce)) hq_deny(403, 'nonce');
if (!ctype_digit($ctr) || strlen($ctr) > 10) hq_deny(403, 'proof');
if (strpos(hash('sha256', $nonce . ':' . $ctr), HQ_POW_PREFIX) !== 0) hq_deny(403, 'proof');

// Session cookie ties the link to this browser, so a copied link won't work elsewhere.
$sid = $_COOKIE['hq_s'] ?? '';
if (!preg_match('/^[a-f0-9]{32}$/', $sid)) {
    $sid = bin2hex(random_bytes(16));
    setcookie('hq_s', $sid, ['expires' => 0, 'path' => rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME']))), '/') . '/', 'secure' => !getenv('HQ_DEV'), 'httponly' => true, 'samesite' => 'Lax']);
}

$ts = time(); $rnd = bin2hex(random_bytes(6));
$sig = hq_sign('t|' . $ts . '|' . $rnd . '|' . $sid . '|' . hash('sha256', $ua));
$token = $ts . '.' . $rnd . '.' . $sig;

hq_no_cache();
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['ok' => true, 'url' => 'get/apk.php?t=' . rawurlencode($token), 'ttl' => HQ_TOKEN_TTL]);
