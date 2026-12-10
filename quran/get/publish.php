<?php
// Publisher endpoint: lets the release script upload a new APK and switch the download to it,
// without SSH or a git commit. Bearer token only (its SHA-256 is in private/publish.hash.php).
define('HQ', 1);
require __DIR__ . '/../private/lib.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

function out(int $code, array $d): void { http_response_code($code); echo json_encode($d); exit; }

$auth = $_SERVER['HTTP_AUTHORIZATION'] ?? ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? ($_SERVER['HTTP_X_PUBLISH_TOKEN'] ?? ''));
$tok = trim(preg_replace('/^Bearer\s+/i', '', (string)$auth));
$want = (string)(require __DIR__ . '/../private/publish.hash.php');
if (!hq_rate_ok('pub', 120, 600)) out(429, ['ok' => false, 'error' => 'rate']);
if ($tok === '' || !hash_equals($want, hash('sha256', $tok))) { usleep(600000); out(403, ['ok' => false, 'error' => 'auth']); }

$priv = realpath(__DIR__ . '/../private');
$a = $_GET['a'] ?? '';
$name_ok = fn($n) => is_string($n) && preg_match('/^hafezi-quran-v[0-9]+\.[0-9]+\.[0-9]+-beta\.apk$/', $n);

if ($a === 'status') { $r = hq_release(); out(200, ['ok' => true, 'version' => $r['version'], 'file' => $r['file'], 'date' => $r['date'], 'exists' => $r['exists'], 'bytes' => $r['bytes'], 'sha256' => $r['sha256']]); }

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') out(405, ['ok' => false, 'error' => 'method']);

if ($a === 'put') {                       // one chunk of the APK, appended in order
    $n = $_SERVER['HTTP_X_FILE'] ?? ''; $off = (int)($_SERVER['HTTP_X_OFFSET'] ?? -1);
    if (!$name_ok($n) || $off < 0) out(400, ['ok' => false, 'error' => 'args']);
    $part = $priv . '/.upload-' . $n . '.part';
    if ($off === 0) @unlink($part);
    $have = is_file($part) ? filesize($part) : 0;
    if ($have !== $off) out(409, ['ok' => false, 'error' => 'offset', 'have' => $have]);
    $in = fopen('php://input', 'rb'); $o = fopen($part, 'ab'); $len = 0;
    while (!feof($in)) { $b = fread($in, 1 << 16); if ($b === false) break; $len += strlen($b); if ($len > 8388608) { fclose($o); out(413, ['ok' => false, 'error' => 'chunk']); } fwrite($o, $b); }
    fclose($in); fclose($o); clearstatcache();
    out(200, ['ok' => true, 'size' => filesize($part)]);
}

if ($a === 'commit') {                    // verify, switch over, delete older APKs
    $d = json_decode((string)file_get_contents('php://input', false, null, 0, 4096), true) ?: [];
    $n = $d['file'] ?? ''; $ver = $d['version'] ?? ''; $date = $d['date'] ?? ''; $sha = strtolower($d['sha256'] ?? ''); $size = (int)($d['size'] ?? 0);
    if (!$name_ok($n) || !preg_match('/^[0-9]+\.[0-9]+\.[0-9]+$/', $ver) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !preg_match('/^[a-f0-9]{64}$/', $sha) || $n !== "hafezi-quran-v{$ver}-beta.apk") out(400, ['ok' => false, 'error' => 'args']);
    $part = $priv . '/.upload-' . $n . '.part';
    if (!is_file($part) || filesize($part) !== $size || $size < 1000000) out(409, ['ok' => false, 'error' => 'size', 'have' => is_file($part) ? filesize($part) : 0]);
    if (!hash_equals($sha, hash_file('sha256', $part))) { @unlink($part); out(409, ['ok' => false, 'error' => 'sha256']); }
    $fh = fopen($part, 'rb'); $magic = fread($fh, 4); fclose($fh);
    if ($magic !== "PK\x03\x04") { @unlink($part); out(422, ['ok' => false, 'error' => 'not an apk']); }
    if (!rename($part, $priv . '/' . $n)) out(500, ['ok' => false, 'error' => 'rename']);
    @chmod($priv . '/' . $n, 0644);
    $json = json_encode(['version' => $ver, 'file' => $n, 'date' => $date, 'min_android' => (string)($d['min_android'] ?? '8.0')], JSON_UNESCAPED_SLASHES);
    file_put_contents($priv . '/release.json.tmp', $json, LOCK_EX); rename($priv . '/release.json.tmp', $priv . '/release.json');
    $removed = [];
    foreach ((array)glob($priv . '/hafezi-quran-v*.apk') as $f) if (basename($f) !== $n) { @unlink($f); $removed[] = basename($f); }
    foreach ((array)glob($priv . '/cache-*.txt') as $f) @unlink($f);
    foreach ((array)glob($priv . '/.upload-*.part') as $f) @unlink($f);
    $r = hq_release();
    out(200, ['ok' => true, 'version' => $r['version'], 'file' => $r['file'], 'bytes' => $r['bytes'], 'sha256' => $r['sha256'], 'removed' => $removed]);
}
out(400, ['ok' => false, 'error' => 'action']);
