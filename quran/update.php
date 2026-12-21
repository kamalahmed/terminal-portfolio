<?php
// Copy of the latest release's update.json, for the app's update check when GitHub cannot be reached.
// Served through PHP because .json files are not served directly on this host.
$f = __DIR__ . '/update-data.json';
if (!is_file($f)) { http_response_code(404); exit; }
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=300');
header('X-Content-Type-Options: nosniff');
readfile($f);
