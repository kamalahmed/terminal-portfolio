<?php
// Small view helpers for index.php.
if (!defined('HQ')) { http_response_code(403); exit; }

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function bn_digits(string $s): string { return strtr($s, ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯']); }

// Bangla content inline, English kept in data-en and swapped in by site.js.
function tx(string $tag, string $bn, string $en, string $attrs = ''): string {
    $a = $attrs !== '' ? ' ' . $attrs : '';
    return "<{$tag}{$a} data-en=\"" . e($en) . "\">{$bn}</{$tag}>";
}

const HQ_SIZES = ['wide' => [[960, 725], [1600, 1209]], 'tablet' => [[960, 600], [1600, 1000]], 'phone' => [[420, 663], [720, 1136]]];

function shot(string $img, string $kind, string $altBn, string $altEn, string $capBn = '', string $capEn = '', string $cls = ''): string {
    [$s, $l] = HQ_SIZES[$kind];
    $sizes = $kind === 'phone' ? '(max-width: 520px) 70vw, 300px' : '(max-width: 800px) 100vw, 1100px';
    $h  = '<figure class="shot shot-' . $kind . ($cls ? ' ' . $cls : '') . '">';
    $h .= '<button class="zoom" type="button" data-full="assets/img/' . $img . '-' . $l[0] . '.webp" aria-label="বড় করে দেখুন" data-en-aria="View larger">';
    $h .= '<img loading="lazy" decoding="async" src="assets/img/' . $img . '-' . $s[0] . '.webp" srcset="assets/img/' . $img . '-' . $s[0] . '.webp ' . $s[0] . 'w, assets/img/' . $img . '-' . $l[0] . '.webp ' . $l[0] . 'w" sizes="' . $sizes . '" width="' . $l[0] . '" height="' . $l[1] . '" alt="' . e($altBn) . '" data-en-alt="' . e($altEn) . '">';
    $h .= '</button>';
    if ($capBn !== '') $h .= tx('figcaption', $capBn, $capEn);
    return $h . '</figure>';
}
