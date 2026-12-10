<?php
// Current APK. The publish script (tools/publish_apk.sh) writes private/release.json on the
// server, which overrides the defaults below, so a release needs no git commit.
// Manual alternative: upload the .apk to private/ and edit version / file / date here.
$r = [
    'version'     => '0.4.1',
    'file'        => 'hafezi-quran-v0.4.1-beta.apk',
    'date'        => '2026-12-10',
    'min_android' => '8.0',
];
$j = __DIR__ . '/release.json';
if (is_file($j)) {
    $o = json_decode((string)@file_get_contents($j), true);
    if (is_array($o)) foreach (['version', 'file', 'date', 'min_android'] as $k) if (!empty($o[$k]) && is_string($o[$k])) $r[$k] = $o[$k];
}
return $r;
