<?php
define('HQ', 1);
require __DIR__ . '/private/lib.php';
require __DIR__ . '/private/view.php';
$r = hq_current_release();
$ver = $r['version'];
$mb = number_format($r['bytes'] / 1048576, 1);
$date = DateTime::createFromFormat('Y-m-d', $r['date']);
$bnMonths = ['জানুয়ারি','ফেব্রুয়ারি','মার্চ','এপ্রিল','মে','জুন','জুলাই','আগস্ট','সেপ্টেম্বর','অক্টোবর','নভেম্বর','ডিসেম্বর'];
$dateBn = bn_digits($date->format('j')) . ' ' . $bnMonths[(int)$date->format('n') - 1] . ' ' . bn_digits($date->format('Y'));
$dateEn = $date->format('j F Y');
$nonce = hq_make_nonce();
header('Cache-Control: no-cache, max-age=0');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
$css = 'assets/site.css?v=' . filemtime(__DIR__ . '/assets/site.css');
$js  = 'assets/site.js?v=' . filemtime(__DIR__ . '/assets/site.js');
?><!doctype html>
<html lang="bn" data-title-bn="নূরানী হাফেজী কুরআন — ছাপা মুসহাফের পাতা, আপনার অ্যান্ড্রয়েডে" data-title-en="Hafezi Quran — the printed 15-line mushaf on your Android">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.getItem('hq-lang')==='en'){document.documentElement.className='pending-en'}}catch(e){}</script>
<title>নূরানী হাফেজী কুরআন — ছাপা মুসহাফের পাতা, আপনার অ্যান্ড্রয়েডে</title>
<meta name="description" content="১৫ লাইনের নূরানী হাফেজী কুরআন শরীফ, ঠিক ছাপা কপির মতো পাতায় পাতায়। শব্দে শব্দে অর্থ, বইয়ের মতো পাতা উল্টানো, রাতের মোড, আর কুরআন পড়া পুরোপুরি অফলাইন। কামাল আহমেদের অ্যান্ড্রয়েড অ্যাপ।">
<meta name="theme-color" content="#0f5e52">
<link rel="canonical" href="https://kamalahmed.me/quran/">
<meta property="og:type" content="website">
<meta property="og:title" content="নূরানী হাফেজী কুরআন — Hafezi Quran">
<meta property="og:description" content="১৫ লাইনের হাফেজী কুরআন, ছাপা কপির মতো। শব্দে শব্দে অর্থসহ; কুরআন পড়া পুরোপুরি অফলাইন।">
<meta property="og:image" content="https://kamalahmed.me/quran/assets/og.jpg">
<meta property="og:url" content="https://kamalahmed.me/quran/">
<meta property="og:locale" content="bn_BD">
<link rel="icon" href="assets/icon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="assets/icon-192.png">
<link rel="preload" href="assets/fonts/noto-serif-bengali.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= $css ?>">
</head>
<body data-n="<?= e($nonce) ?>">
<a class="skip" href="#main" data-en="Skip to content">মূল লেখায় যান</a>
<div class="topline"><div class="wrap"><?= tx('span', 'বেটা সংস্করণ ' . bn_digits($ver) . ' · লাইনের পাশের চোখে চাপ দিন, শব্দে শব্দে অর্থ দেখুন', 'Beta ' . $ver . ' · Tap the eye beside a line for word-by-word meanings') ?></div></div>
<div class="wrap">
<header class="nav">
  <a class="brand" href="./" aria-label="নূরানী হাফেজী কুরআন" data-en-aria="Hafezi Quran home"><img src="assets/icon.svg" width="44" height="44" alt=""><span><?= tx('b', 'নূরানী হাফেজী কুরআন', 'Hafezi Quran') ?><?= tx('small', '১৫ লাইন · অ্যান্ড্রয়েড', '15-line · Android') ?></span></a>
  <nav class="links" aria-label="প্রধান" data-en-aria="Main">
    <?= tx('a', 'বৈশিষ্ট্য', 'Features', 'href="#features"') ?>
    <?= tx('a', 'শব্দার্থ', 'Meanings', 'href="#meanings"') ?>
    <?= tx('a', 'ব্যবহারবিধি', 'How to use', 'href="#guide"') ?>
    <?= tx('a', 'ডাউনলোড', 'Download', 'href="#download" class="nav-dl"') ?>
    <button class="lang" type="button" id="lang" aria-label="Switch to English" data-en-aria="বাংলায় দেখুন"><span class="on-bn">English</span><span class="on-en">বাংলা</span></button>
  </nav>
</header>

<main id="main">
<section class="hero">
  <div class="hero-copy reveal">
    <?= tx('p', 'এমদাদিয়া লাইব্রেরির ছাপা কপির মতো · ১৫ লাইনের ইন্দোপাক মুসহাফ', 'Just like the Emdadia printed copy · 15-line IndoPak mushaf', 'class="eyebrow"') ?>
    <?= tx('h1', 'চেনা পাতা,<br><em>হাতের মুঠোয়।</em>', 'The pages you know,<br><em>in your hand.</em>') ?>
    <?= tx('p', 'যে নূরানী হাফেজী কুরআন শরীফ দেখে হিফজ করেছেন, এই অ্যাপে পাবেন ঠিক সেই পাতা — একই লাইন, একই জায়গায় একই শব্দ। ফোল্ড ফোনে খুললে সামনে খোলা বইয়ের মতো দুই পাতা।', 'The Noorani Hafezi Quran Sharif you memorised from, page for page — the same lines, with every word in the same place. Open it on a foldable and two pages lie before you like an open book.', 'class="lead"') ?>
    <div class="actions">
      <a class="button" href="#download"><?= tx('span', 'বিনামূল্যে ডাউনলোড', 'Download free') ?><span aria-hidden="true">&nbsp;↓</span></a>
      <?= tx('a', 'কীভাবে কাজ করে দেখুন', 'See how it works', 'class="button ghost" href="#features"') ?>
    </div>
    <ul class="stats" aria-label="এক নজরে" data-en-aria="At a glance">
      <li><?= tx('b', '১১৪', '114') ?><?= tx('span', 'সূরা', 'surahs') ?></li>
      <li><?= tx('b', '৬,২৩৬', '6,236') ?><?= tx('span', 'আয়াত', 'ayahs') ?></li>
      <li><?= tx('b', '৮৩,৬৬৮', '83,668') ?><?= tx('span', 'শব্দ যাচাই করা', 'words checked') ?></li>
    </ul>
  </div>
  <div class="hero-art reveal" aria-hidden="false">
    <div class="stage">
      <div class="device fold"><img src="assets/img/spread-p2-3-960.webp" srcset="assets/img/spread-p2-3-960.webp 960w, assets/img/spread-p2-3-1600.webp 1600w" sizes="(max-width: 800px) 92vw, 620px" width="1600" height="1209" alt="গ্যালাক্সি ফোল্ডের ভেতরের স্ক্রিনে কুরআনের প্রথম দুই পাতা — সূরা ফাতিহা ও সূরা বাকারার শুরু" data-en-alt="The first two pages, Al-Fatiha and the opening of Al-Baqara, on a Galaxy Fold’s inner screen" fetchpriority="high"></div>
      <div class="device phone"><img src="assets/img/cover-card-bn-420.webp" width="420" height="663" alt="কভার স্ক্রিনে একটি লাইনের শব্দে শব্দে বাংলা অর্থ" data-en-alt="Word-by-word Bangla meanings for one line on the cover screen"></div>
      <span class="badge"><?= tx('span', 'নতুন: শব্দে শব্দে অর্থ', 'New: word meanings') ?></span>
    </div>
  </div>
</section>

<section class="section" id="start">
  <div class="intro">
    <div><?= tx('p', 'শুরু করা খুব সহজ', 'Getting started is easy', 'class="eyebrow"') ?><?= tx('h2', 'তিন ধাপে<br>পড়া শুরু।', 'Reading in<br>three steps.') ?></div>
    <?= tx('p', 'কোনো অ্যাকাউন্ট নেই, সাইন-ইন নেই, বিজ্ঞাপন নেই। একবার ইনস্টল করলেই পুরো কুরআন শরীফ আপনার ফোনে — ইন্টারনেট ছাড়াই পড়া যায়।', 'No account, no sign-in, no ads. Install it once and you can read the whole Quran on your phone without the internet.') ?>
  </div>
  <ol class="steps">
    <li class="step"><span class="num">১</span><?= tx('h3', 'ডাউনলোড করুন', 'Download') ?><?= tx('p', 'নিচের বোতাম থেকে APK ফাইলটি নামিয়ে নিন। মাত্র ' . bn_digits($mb) . ' MB।', 'Get the APK file with the button below. Just ' . $mb . ' MB.') ?></li>
    <li class="step"><span class="num">২</span><?= tx('h3', 'ইনস্টল করুন', 'Install') ?><?= tx('p', 'ফাইলটি খুলে <b>Install</b> চাপুন। প্রথমবার অ্যান্ড্রয়েড অনুমতি চাইতে পারে।', 'Open the file and tap <b>Install</b>. Android may ask for permission the first time.') ?></li>
    <li class="step"><span class="num">৩</span><?= tx('h3', 'পড়া শুরু করুন', 'Start reading') ?><?= tx('p', 'যেকোনো সূরা, পারা বা পৃষ্ঠা বেছে নিন। অ্যাপ মনে রাখবে আপনি কোথায় থেমেছিলেন।', 'Pick any surah, para or page. The app remembers where you stopped.') ?></li>
  </ol>
</section>

<section class="section trust">
  <div class="local">
    <div>
      <?= tx('p', 'আমানতের সাথে তৈরি', 'Made with care', 'class="eyebrow"') ?>
      <?= tx('h2', 'প্রতিটি শব্দ,<br>মিলিয়ে দেখা।', 'Every word,<br>checked.') ?>
      <?= tx('p', 'কুরআনের লেখা ছবি থেকে নয় — হরফ দিয়ে আঁকা পাতা। প্রতিটি শব্দ যাচাই করা উৎসের সাথে মিলিয়ে নেওয়া হয়েছে: ১১৪টি সূরা, ৬,২৩৬টি আয়াত, ৮৩,৬৬৮টি শব্দ। একটি হরফও বদলানো বা বাদ দেওয়া হয়নি।', 'The pages are drawn from a font, not from photos. Every word has been matched against a verified source: 114 surahs, 6,236 ayahs and 83,668 words. Not a single letter is changed or left out.') ?>
    </div>
    <ul class="checks">
      <?= tx('li', '<b>ছাপা কপির লাইন ভাঙন।</b> প্রতিটি লাইনে ঠিক ছাপা লাইনের শব্দগুলোই থাকে, কখনো পরের লাইনে গড়িয়ে যায় না।', '<b>The printed line breaks.</b> Each line holds exactly the words of the printed line and never wraps.') ?>
      <?= tx('li', '<b>একই পৃষ্ঠা নম্বর।</b> পৃষ্ঠা ২ থেকে ৬১১ — ছাপা কুরআনের সাথে মিলিয়ে হিফজ ও দাওর করুন।', '<b>The same page numbers.</b> Pages 2 to 611, so you can memorise and revise alongside the printed copy.') ?>
      <?= tx('li', '<b>কুরআন পড়তে অফলাইনেই চলে।</b> পুরো কুরআন শরীফ, শব্দার্থ আর অনুবাদ অ্যাপের ভেতরেই। ইন্টারনেট শুধু নতুন সংস্করণ খুঁজতে ব্যবহার হয়, আর সেটি সেটিংস থেকে বন্ধ করা যায়। কোনো অ্যানালিটিক্স নেই।', '<b>The Quran itself works fully offline.</b> The whole Quran, the word meanings and the translations are inside the app. The internet is used only to check for new versions, and you can switch that off in settings. No analytics.') ?>
      <?= tx('li', '<b>সৌন্দর্য শুধু চারপাশে।</b> ছায়া, আলো, পাতা উল্টানো — এসব শুধু সাজসজ্জা; কুরআনের লেখায় কেউ হাত দেয় না।', '<b>Beauty only around the text.</b> Shadows, light and page turns are only decoration; the Quran text itself is never touched.') ?>
    </ul>
  </div>
</section>

<section class="section" id="features">
  <div class="intro">
    <div><?= tx('p', 'খোলা বইয়ের মতো', 'Like an open book', 'class="eyebrow"') ?><?= tx('h2', 'ফোল্ডে দুই পাতা,<br>ফোনে এক পাতা।', 'Two pages on a Fold,<br>one on a phone.') ?></div>
    <?= tx('p', 'গ্যালাক্সি জেড ফোল্ডের ভেতরের বড় স্ক্রিনে বা ট্যাবলেটে পাশাপাশি দুই পাতা দেখা যায় — ছাপা কুরআনের মতো জোড় পৃষ্ঠা ডানে, পৃষ্ঠা ২-এর মুখোমুখি পৃষ্ঠা ৩। মাঝখানে বাঁধাইয়ের নরম ছায়া। ফোন বা কভার স্ক্রিনে এক সময়ে এক পাতা।', 'On the large inner screen of a Galaxy Z Fold or on a tablet, two pages sit side by side — the even page on the right, page 2 facing page 3, just like the printed Quran — with a soft shadow at the spine. On a phone or the cover screen you see one page at a time.') ?>
  </div>
  <div class="gallery g-wide">
    <?= shot('spread-eye', 'wide', 'ফোল্ডের ভেতরের স্ক্রিনে পাশাপাশি দুই পাতা, মাঝে বাঁধাইয়ের ছায়া', 'Two pages side by side on the Fold’s inner screen, with a shadow at the spine', 'ভেতরের স্ক্রিন: খোলা বইয়ের মতো দুই পাতা, মাঝে বাঁধাইয়ের ছায়া।', 'Inner screen: two pages like an open book, with a shadow at the spine.') ?>
    <?= shot('cover-opening', 'phone', 'কভার স্ক্রিনে সূরা ফাতিহার পাতা', 'The Al-Fatiha page on the cover screen', 'কভার স্ক্রিন: এক পাতা, পুরো নকশাসহ।', 'Cover screen: one page, with its full border.') ?>
  </div>
  <div class="gallery g-tablet">
    <?= shot('spread-warm', 'wide', 'উষ্ণ (Warm) মোডে পাশাপাশি দুই পাতা', 'Two pages side by side in Warm mode', 'উষ্ণ মোডে খোলা বই — ট্যাবলেটেও একই রকম।', 'The open book in Warm mode — the same on tablets.') ?>
    <?= shot('cover-bars', 'phone', 'পাতায় চাপ দিলে উপরে সূরার নাম ও নিচে পৃষ্ঠা স্লাইডার দেখা যায়', 'Tapping the page shows the surah name at the top and a page slider at the bottom', 'পাতায় একবার চাপ দিলে টুলবার: সূরা, পারা, পৃষ্ঠা আর স্লাইডার।', 'Tap the page once for the toolbar: surah, para, page and a slider.') ?>
  </div>
</section>

<section class="section" id="turning">
  <div class="intro">
    <div><?= tx('p', 'কাগজের অনুভূতি', 'The feel of paper', 'class="eyebrow"') ?><?= tx('h2', 'পাতা উল্টান<br>বইয়ের মতো।', 'Turn the page<br>like a book.') ?></div>
    <?= tx('p', 'পাতা টেনে সরান বা পাতার কিনারায় চাপ দিন — ছাপা আরবি বইয়ের মতোই পাতাটি কাগজের মতো ভাঁজ হয়ে উল্টে যায়, সাথে মৃদু কাগজের শব্দ। শব্দটি কয়েক রকমের, তাই একঘেয়ে লাগে না। চাইলে শব্দ বন্ধ করুন বা আওয়াজ কমান।', 'Swipe the page or tap its edge — it curls over like paper, the way pages turn in a printed Arabic book, with a soft paper sound. There are several sounds, so it never feels repetitive. Turn the sound off or lower it whenever you like.') ?>
  </div>
  <div class="gallery g-wide">
    <?= shot('spread-curl', 'wide', 'ফোল্ডের ভেতরের স্ক্রিনে পাতা উল্টানোর মাঝামাঝি মুহূর্ত', 'A page midway through its curl on the Fold’s inner screen', 'বই মোডে প্রতিবার একটি পুরো পাতা (দুই পৃষ্ঠা) উল্টায়।', 'In book view each turn moves a whole sheet (two pages).') ?>
    <?= shot('cover-settings-volume', 'phone', 'পড়ার সেটিংসে পাতা উল্টানোর ধরন, শব্দ ও শব্দের ভলিউম', 'Page turning style, sound and sound volume in the reading settings', 'Curl, Slide বা None — আর শব্দের ভলিউম।', 'Curl, Slide or None — and the sound volume.') ?>
  </div>
  <ul class="tips">
    <?= tx('li', '<b>টেনে সরান</b> ডানে বা বাঁয়ে, অথবা পাতার ডান-বাঁ কিনারায় <b>চাপ দিন</b>।', '<b>Swipe</b> left or right, or <b>tap</b> the left or right edge of the page.') ?>
    <?= tx('li', 'শব্দ বাজে ফোনের মিডিয়া ভলিউমে; ফোন সাইলেন্ট থাকলে মিডিয়া ভলিউম কমিয়ে রাখুন।', 'The sound follows your phone’s media volume.') ?>
    <?= tx('li', 'ফোনে অ্যানিমেশন বন্ধ থাকলে পাতা চুপচাপ বদলায়।', 'If animations are off on your phone, pages change without the curl.') ?>
  </ul>
</section>

<section class="section feature-new" id="meanings">
  <div class="intro">
    <div><?= tx('p', 'সংস্করণ ০.৪-এ নতুন', 'New in version 0.4', 'class="eyebrow new"') ?><?= tx('h2', 'শব্দে শব্দে অর্থ,<br>পাতা না বদলেই।', 'Word by word,<br>without leaving the page.') ?></div>
    <?= tx('p', 'প্রতিটি লাইনের পাশে মার্জিনে একটি ছোট্ট চোখের চিহ্ন আছে। চাপ দিলেই একটি কার্ড খোলে — সেই আয়াতের প্রতিটি শব্দের নিচে তার অর্থ, আর নিচে পুরো আয়াতের অনুবাদ। বাংলা বা ইংরেজি, যেটা চান। মুসহাফের পাতা যেমন ছিল তেমনই থাকে।', 'Beside every line, in the margin, there’s a small eye icon. Tap it and a card opens with the meaning under each word of that ayah, and the full translation of the ayah below — in Bangla or English, whichever you choose. The mushaf page stays exactly as it was.') ?>
  </div>
  <div class="gallery g-wide">
    <?= shot('spread-card-bn', 'wide', 'ফোল্ডের ভেতরের স্ক্রিনে পাতার পাশে শব্দে শব্দে বাংলা অর্থের কার্ড', 'A word-by-word Bangla meaning card beside the page on the Fold’s inner screen', 'বড় স্ক্রিনে কার্ডটি পাতার পাশে ভাসে; যে লাইনে চাপ দিয়েছেন তার শব্দগুলো রঙিন।', 'On a large screen the card floats beside the page; the words of the line you tapped are shaded.') ?>
  </div>
  <div class="rail">
    <?= shot('cover-icons', 'phone', 'প্রতিটি লাইনের পাশে মার্জিনে ছোট্ট চোখের চিহ্ন', 'A small eye icon in the margin beside each line', '১. লাইনের পাশের ছোট্ট চোখের চিহ্নে চাপ দিন।', '1. Tap the small eye beside a line.') ?>
    <?= shot('cover-card-bn', 'phone', 'নিচ থেকে উঠে আসা কার্ডে শব্দে শব্দে বাংলা অর্থ ও অনুবাদ', 'A card sliding up from the bottom with word-by-word Bangla meanings and translation', '২. শব্দের অর্থ আর আয়াতের অনুবাদ পড়ুন।', '2. Read each word’s meaning and the ayah’s translation.') ?>
    <?= shot('cover-active-eye', 'phone', 'ইংরেজিতে শব্দার্থের কার্ড; বেছে নেওয়া লাইনের চোখটি ভরাট', 'The meaning card in English; the chosen line shows a filled eye', '৩. চাইলে ইংরেজিতে — বেছে নেওয়া লাইনে ভরাট চোখ।', '3. Or in English — the chosen line shows a filled eye.') ?>
    <?= shot('cover-tapword', 'phone', 'একটি শব্দে চাপ দিলে শুধু সেই শব্দের অর্থ ছোট বাক্সে দেখায়', 'Tapping a single word shows just its meaning in a small bubble', '৪. শব্দে চাপ দিয়ে শুধু সেই শব্দের অর্থ (ঐচ্ছিক)।', '4. Tap a single word for just its meaning (optional).') ?>
    <?= shot('cover-settings-lang', 'phone', 'পড়ার সেটিংসে অনুবাদের ভাষা ইংরেজি বা বাংলা বেছে নেওয়ার জায়গা', 'Choosing English or Bangla as the translation language in the reading settings', '৫. পড়ার সেটিংসে ভাষা বেছে নিন।', '5. Choose the language in the reading settings.') ?>
  </div>
  <div class="howto">
    <div class="howto-card">
      <?= tx('h3', 'কীভাবে ব্যবহার করবেন', 'How to use it') ?>
      <ol>
        <?= tx('li', 'পাতার মার্জিনে, যে লাইনের অর্থ জানতে চান তার পাশের হালকা চোখের চিহ্নে চাপ দিন। বেছে নেওয়া লাইনের চোখটি ভরাট হয়ে যায়।', 'Tap the faint eye in the margin beside the line you want to understand. The chosen line’s eye fills in.') ?>
        <?= tx('li', 'কার্ডে পুরো আয়াত শব্দে শব্দে আসে; আপনার লাইনের শব্দগুলো রঙিন, আয়াতের বাকি অংশ হালকা।', 'The card shows the whole ayah word by word; the words on your line are shaded and the rest of the ayah is faded.') ?>
        <?= tx('li', '<b>Previous line</b> আর <b>Next line</b> দিয়ে আগের-পরের লাইনে যান — পৃষ্ঠা পেরিয়েও চলে।', 'Use <b>Previous line</b> and <b>Next line</b> to move on — it carries on across pages.') ?>
        <?= tx('li', 'বন্ধ করতে কার্ডের বাইরে চাপ দিন বা ✕ চাপুন।', 'Tap outside the card or the ✕ to close it.') ?>
      </ol>
    </div>
    <div class="howto-card soft">
      <?= tx('h3', 'পড়ার সেটিংসে (Reading settings)', 'In Reading settings') ?>
      <ul>
        <?= tx('li', '<b>Translation language:</b> English অথবা বাংলা।', '<b>Translation language:</b> English or বাংলা.') ?>
        <?= tx('li', '<b>Line meaning icons:</b> লাইনের পাশের চোখের চিহ্নগুলো দেখাবেন কি না।', '<b>Line meaning icons:</b> show or hide the eye icons beside the lines.') ?>
        <?= tx('li', '<b>Tap a word for its meaning:</b> চালু করলে যেকোনো শব্দে চাপ দিলেই অর্থ (শুরুতে বন্ধ থাকে)।', '<b>Tap a word for its meaning:</b> when on, tap any word to see its meaning (off by default).') ?>
      </ul>
      <?= tx('p', 'শব্দার্থ: গ্রিনটেক অ্যাপস ফাউন্ডেশন। অনুবাদ: মুহিউদ্দীন খান (বাংলা) ও সহীহ ইন্টারন্যাশনাল (ইংরেজি), তানজিলের মাধ্যমে। সবকিছু অ্যাপের ভেতরেই, তাই অফলাইনেও চলে।', 'Word meanings: Greentech Apps Foundation. Translations: Muhiuddin Khan (Bangla) and Saheeh International (English), via Tanzil. Everything is inside the app, so it works offline.', 'class="note"') ?>
    </div>
  </div>
  <div class="gallery g-two">
    <?= shot('spread-tapword-night', 'wide', 'ফোল্ডের ভেতরের স্ক্রিনে একটি শব্দের অর্থ', 'One word’s meaning on the Fold’s inner screen', 'একটি শব্দে চাপ দিলে শুধু সেই শব্দের অর্থ।', 'Tap a word for just that word.') ?>
    <?= shot('spread-night-card', 'wide', 'নাইট মোডের গাঢ় পাতার পাশে গাঢ় শব্দার্থের কার্ড', 'A dark meaning card beside a dark Night-mode page', '<b>সংস্করণ ০.৫:</b> কার্ডটি পড়ার থিমের সাথে মেলে — লাইট ও উষ্ণে হালকা, ডার্ক ও নাইটে গাঢ়।', '<b>Version 0.5:</b> the card matches the reading theme — light in Light and Warm, dark in Dark and Night.') ?>
  </div>
  <div class="rail themes">
    <?= shot('cover-theme-light', 'phone', 'লাইট মোডে হালকা শব্দার্থের কার্ড', 'A light meaning card in Light mode', 'লাইট — হালকা কার্ড', 'Light — light card') ?>
    <?= shot('cover-theme-warm', 'phone', 'উষ্ণ মোডে হালকা শব্দার্থের কার্ড', 'A light meaning card in Warm mode', 'উষ্ণ (Warm) — হালকা কার্ড', 'Warm — light card') ?>
    <?= shot('cover-theme-dark', 'phone', 'ডার্ক মোডে গাঢ় শব্দার্থের কার্ড', 'A dark meaning card in Dark mode', 'ডার্ক — গাঢ় কার্ড', 'Dark — dark card') ?>
    <?= shot('cover-theme-night', 'phone', 'নাইট মোডে গাঢ় শব্দার্থের কার্ড', 'A dark meaning card in Night mode', 'নাইট — গাঢ় কার্ড', 'Night — dark card') ?>
  </div>
</section>

<section class="section" id="modes">
  <div class="intro">
    <div><?= tx('p', 'দিনে-রাতে আরামে', 'Comfortable day and night', 'class="eyebrow"') ?><?= tx('h2', 'চোখের আরামে<br>চার রকম পাতা।', 'Four kinds of page,<br>easy on the eyes.') ?></div>
    <?= tx('p', 'লাইট, উষ্ণ (Warm), ডার্ক আর নাইট (পুরো কালো) — ঘরের আলো বুঝে বেছে নিন। সন্ধ্যায় পড়ার জন্য উষ্ণ আলোর স্লাইডার আর আলাদা ডিমার আছে। পড়ার মোড শুধু কুরআনের পাতায় রং দেয়; অ্যাপের বাকি অংশ চলে অ্যাপের থিমে।', 'Light, Warm, Dark and Night (true black) — choose what suits the room. For evening reading there’s a warm-light slider and a separate dimmer. The reading mode colours only the Quran page; the rest of the app follows the app theme.') ?>
  </div>
  <div class="rail four">
    <?= shot('cover-light', 'phone', 'লাইট মোডে পাতা', 'A page in Light mode', 'লাইট', 'Light') ?>
    <?= shot('cover-warm', 'phone', 'উষ্ণ মোডে পাতা', 'A page in Warm mode', 'উষ্ণ (Warm)', 'Warm') ?>
    <?= shot('cover-dark', 'phone', 'ডার্ক মোডে পাতা', 'A page in Dark mode', 'ডার্ক', 'Dark') ?>
    <?= shot('cover-night', 'phone', 'নাইট মোডে কালো পটভূমিতে পাতা', 'A page in Night mode on a black background', 'নাইট (পুরো কালো)', 'Night (true black)') ?>
    <?= shot('cover-warmlight', 'phone', 'উষ্ণ আলোর স্লাইডার বাড়ানো অবস্থায় পাতা', 'A page with the warm-light slider turned up', 'সন্ধ্যার জন্য উষ্ণ আলো', 'Warm light for the evening') ?>
  </div>
  <div class="gallery g-wide single">
    <?= shot('spread-night-curl', 'wide', 'নাইট মোডে ফোল্ডের ভেতরের স্ক্রিনে পাতা উল্টানো', 'Turning a page in Night mode on the Fold’s inner screen', 'নাইট মোডে রাতের তিলাওয়াত — পাতা উল্টানোর ছায়াও মোড অনুযায়ী।', 'Night reading — even the page-turn shadow matches the mode.') ?>
  </div>
</section>

<section class="section" id="fit">
  <div class="intro">
    <div><?= tx('p', 'পুরো স্ক্রিন জুড়ে', 'Using the whole screen', 'class="eyebrow"') ?><?= tx('h2', 'নিজের মাপে<br>পাতা।', 'The page,<br>your size.') ?></div>
    <?= tx('p', 'পড়ার সময় স্ট্যাটাস বার আর টাস্কবার সরে যায়, পাতা পুরো জায়গা নেয়। <b>Fit</b> রাখে ছাপা পাতার আকার; <b>Fill the screen</b> পাতাকে স্ক্রিন ভরে টেনে দেয়। দুই আঙুলে চিমটি কেটে জুম করুন, টেনে সরান, ডাবল-ট্যাপে জুম বা আগের অবস্থায় ফেরত। শব্দ আর লাইন ভাঙন কখনো বদলায় না।', 'While you read, the status bar and taskbar step aside and the page uses all the room there is. <b>Fit</b> keeps the printed page shape; <b>Fill the screen</b> stretches the page to fill it. Pinch to zoom, drag to move, and double-tap to zoom in or reset. The words and line breaks never change.') ?>
  </div>
  <div class="rail">
    <?= shot('cover-fit', 'phone', 'Fit: ছাপা পাতার আকারে', 'Fit: the printed page shape', 'Fit — ছাপা পাতার আকার', 'Fit — the printed shape') ?>
    <?= shot('cover-fill', 'phone', 'Fill: পুরো স্ক্রিন জুড়ে পাতা', 'Fill: the page fills the screen', 'Fill — পুরো স্ক্রিন জুড়ে', 'Fill — the whole screen') ?>
    <?= shot('cover-zoom', 'phone', 'দুইগুণ জুম করা পাতা, বড় হরফ', 'A page zoomed to twice the size, with large letters', 'চিমটি কেটে জুম', 'Pinch to zoom') ?>
    <?= shot('cover-settings-page', 'phone', 'পড়ার সেটিংসে পাতার মাপ, বইয়ের ছায়া ও পাতা উল্টানোর ধরন', 'Page size, book shadow and page turning in the reading settings', 'পাতার মাপ, ছায়া ও উল্টানো', 'Page size, shadow and turning') ?>
  </div>
</section>

<section class="section" id="home">
  <div class="intro">
    <div><?= tx('p', 'পড়ার সঙ্গী', 'Your reading companion', 'class="eyebrow"') ?><?= tx('h2', 'যেখানে থেমেছিলেন,<br>সেখান থেকেই।', 'Pick up<br>where you stopped.') ?></div>
    <?= tx('p', 'হোম স্ক্রিনে শেষ পড়া জায়গা, প্রিয় সূরার শর্টকাট (আল-মুলক, আল-কাহফ, আয়াতুল কুরসি, ইয়াসিন, আর-রহমান) আর সূরা, পৃষ্ঠা ও পারা অনুযায়ী তালিকা। ফোল্ডারে সাজানো বুকমার্ক, আর প্রতিদিনের পড়ার হিসাব।', 'The home screen shows where you last read, shortcuts to favourite surahs (Al-Mulk, Al-Kahf, Ayatul Kursi, Ya Sin, Ar-Rahman) and lists by surah, page and para. Bookmarks sorted into folders, and your daily reading record.') ?>
  </div>
  <div class="rail">
    <?= shot('cover-home', 'phone', 'হোম স্ক্রিন: শেষ পড়া, কুইক লিংক ও সূরার তালিকা', 'Home screen: Last Read, Quick Links and the surah list', 'হোম: শেষ পড়া, কুইক লিংক, সূরার তালিকা', 'Home: Last Read, Quick Links, surahs') ?>
    <?= shot('cover-juz', 'phone', 'পারা অনুযায়ী তালিকা', 'The list by para (juz)', 'পারা অনুযায়ী খুঁজুন', 'Browse by para') ?>
    <?= shot('cover-bookmarks', 'phone', 'ফোল্ডারে সাজানো বুকমার্ক', 'Bookmarks sorted into folders', 'ফোল্ডারে বুকমার্ক', 'Bookmarks in folders') ?>
    <?= shot('cover-stats', 'phone', 'পড়ার হিসাব: আজ, এই সপ্তাহ ও ধারাবাহিকতা', 'Reading stats: today, this week and the streak', 'আজ, এই সপ্তাহ, ধারাবাহিকতা', 'Today, this week, streak') ?>
    <?= shot('cover-app-settings', 'phone', 'অ্যাপের থিম ও পড়ার মোডের সেটিংস', 'App theme and reading mode settings', 'অ্যাপের থিম ও সেটিংস', 'App theme and settings') ?>
  </div>
  <div class="minis">
    <?= tx('div', '<b>বুকমার্ক</b><span>শিরোনাম দিন, ফোল্ডারে রাখুন, নাম বদলান বা সরান।</span>', '<b>Bookmarks</b><span>Give them a title, sort them into folders, rename or move them.</span>', 'class="mini"') ?>
    <?= tx('div', '<b>পড়ার টাইমার</b><span>আজ ও এই সপ্তাহে কত মিনিট, কত পৃষ্ঠা — আর প্রতিদিনের ধারাবাহিকতা।</span>', '<b>Reading timer</b><span>Minutes and pages today and this week, plus your daily streak.</span>', 'class="mini"') ?>
    <?= tx('div', '<b>স্ক্রিন জেগে থাকে</b><span>পড়ার সময় স্ক্রিন বন্ধ হয় না (চাইলে বন্ধ করুন)।</span>', '<b>Screen stays on</b><span>The screen won’t switch off while you read (you can change this).</span>', 'class="mini"') ?>
    <?= tx('div', '<b>লাইন ঠিক করা</b><span>কোনো লাইনের প্রথম বা শেষ শব্দ আগের-পরের লাইনে সরানোর সুযোগ, শুধু আপনার ফোনে সংরক্ষিত।</span>', '<b>Correction mode</b><span>Move a line’s first or last word to the neighbouring line, saved only on your phone.</span>', 'class="mini"') ?>
  </div>
</section>

<section class="section" id="hifz-v082">
  <div class="intro">
    <div><?= tx('p', 'সংস্করণ ০.৮.২-এ নতুন', 'New in version 0.8.2', 'class="eyebrow new"') ?><?= tx('h2', 'আরও সহজে পড়া,<br>একটানা রেকর্ডিং।', 'Easier reading,<br>continuous recording.') ?></div>
    <?= tx('p', 'পড়া পৃষ্ঠা চিহ্নিত করুন, ভাসমান টুলস ব্যবহার করুন এবং পৃষ্ঠা পরিবর্তন করলেও রেকর্ডিং চালিয়ে যান।', 'Mark pages as read, use the floating tools and keep recording as you turn pages.') ?>
  </div>
  <ul class="tips">
    <?= tx('li', '<b>পড়া হয়েছে চিহ্ন ও পৃষ্ঠা গণনা:</b> পৃষ্ঠার নিচের টিক চিহ্নে চাপ দিয়ে আজকের জন্য পৃষ্ঠাটি পড়া হয়েছে বলে চিহ্নিত করুন; আবার চাপ দিলে চিহ্ন উঠে যাবে। সেটিংস → পৃষ্ঠা গণনা থেকে স্বয়ংক্রিয়, নিজে চিহ্ন দিয়ে বা দুটোই বেছে নিন। সেটিংস থেকে বোতামটি লুকানো যায়।', '<b>Mark as read and Count pages:</b> Tap the check button below a page to mark it as read for today, or tap again to undo. Choose Automatic, Manual or Both under Settings → Count pages. You can hide the button in Settings.') ?>
    <?= tx('li', '<b>ভাসমান টুলস বোতাম:</b> পৃষ্ঠার পাশের সরানো যায় এমন বোতাম থেকে পড়ার সেটিংস, হিফজ টুলস ও অন্যান্য অপশন খুলুন। এটিকে ছোট করে পাশে রাখতে পারেন অথবা সেটিংস থেকে বন্ধ করতে পারেন।', '<b>Floating tools button:</b> A draggable button on the edge of the page opens reading settings, Hifz tools and other reader options. Collapse it to a thin tab or turn it off in Settings.') ?>
    <?= tx('li', '<b>বার লুকানো এখন সহজ:</b> পড়ার সময় উপরের ও নিচের বার দেখা গেলে পৃষ্ঠার যেকোনো জায়গায় চাপ দিলে সেগুলো লুকাবে। কয়েক সেকেন্ড পরে নিজে থেকেই অথবা ব্যাক চাপলেও লুকাবে।', '<b>Easier to hide the bars:</b> While the reader bars are showing, tap anywhere on the page to hide them. They also hide after a few seconds, or when you press Back.') ?>
    <?= tx('li', '<b>বড় হিফজ বোতাম:</b> হিফজ টুলবারের বোতামগুলো এখন আরও বড় ও চাপতে সহজ। প্যানেলটি পৃষ্ঠার উপর ভেসে থাকে, পৃষ্ঠাকে ছোট করে না।', '<b>Bigger Hifz buttons:</b> The Hifz toolbar has larger, easier-to-tap buttons, and the panel floats over the page without making it smaller.') ?>
    <?= tx('li', '<b>একটানা রেকর্ডিং:</b> পৃষ্ঠা পরিবর্তন করলেও এখন রেকর্ডিং চলতে থাকে। প্রতিটি রেকর্ডিং একটি ফাইলে সংরক্ষিত হয় এবং শুরু ও শেষের পৃষ্ঠা দেখানো হয়।', '<b>Continuous recording:</b> Recording now continues across page turns. Each take is saved as one file and labelled with the pages where it started and ended.') ?>
    <?= tx('li', '<b>ফোন ও বড় স্ক্রিনের বিন্যাস:</b> ফোনে ছোট ও গোছানো হোম স্ক্রিন; খোলা ফোল্ডেবল ফোন ও ট্যাবলেটে পাশে নেভিগেশন এবং দুই কলামের বিন্যাস।', '<b>Phone and wide-screen layouts:</b> A compact Home screen on phones, and side navigation with two-column layouts on unfolded foldables and tablets.') ?>
    <?= tx('li', '<b>ভুলের চিহ্ন প্রদর্শনের সংশোধন:</b> বাদ পড়া, আটকে যাওয়া ও দ্বিধা করা শব্দের নিচেও অন্যান্য শব্দের মতো এখন স্পষ্ট দাগ ও রং দেখা যাবে। আগের সংরক্ষিত চিহ্নগুলোও দেখা যাবে।', '<b>Mistake marks fix:</b> Missed, stumbled and hesitated words now show a clear underline and colour on the page, just like the other word marks. Previously saved marks appear too.') ?>
    <?= tx('li', '<b>প্রেয়ার অ্যাপের সাথে পড়ার সময় শেয়ার:</b> প্রতিদিনের পড়ার সময় ও পৃষ্ঠার সংখ্যা প্রেয়ার অ্যাপের সাথে শেয়ার করুন। সেটিংস থেকে এটি চালু বা বন্ধ করতে পারবেন।', '<b>Reading time sharing with Prayer app:</b> Share your daily reading time and pages with the Prayer app. Turn this on or off in Settings with &quot;Share reading time with Prayer app&quot;.') ?>
    <?= tx('li', '<b>কৃতজ্ঞতা স্বীকার:</b> গোপনীয়তা নীতি ও ব্যবহারের শর্তাবলির লিংক যুক্ত হয়েছে।', '<b>Credits:</b> Links to the Privacy Policy and Terms of Use.') ?>
    <?= tx('li', '<b>তেলাওয়াতের অডিও:</b> অ্যাপ বন্ধ থাকলেও সংরক্ষিত পুরোনো তেলাওয়াতের অডিও এখন নিজে থেকেই মুছে যায়।', '<b>Recitation audio:</b> Old saved recitation audio is now deleted automatically, even when the app is closed.') ?>
  </ul>
</section>

<section class="section" id="hifz-v081">
  <div class="intro">
    <div><?= tx('p', 'সংস্করণ ০.৮.১-এ নতুন', 'New in version 0.8.1', 'class="eyebrow new"') ?><?= tx('h2', 'প্রতিদিনের হিফজ পরিকল্পনা,<br>শুনুন ও পুনরাবৃত্তি করুন।', 'A daily Hifz plan,<br>listen and repeat.') ?></div>
    <?= tx('p', 'একা হিফজ করার জন্য প্রতিদিনের পরিকল্পনা, অগ্রগতির মানচিত্র, ভুলের হিসাব ও নিজে পরীক্ষার সুবিধা, সঙ্গে তেলাওয়াত শোনা এবং ব্যাকআপ সংরক্ষণ।', 'A daily plan, progress map, mistake tracker and self-tests to help you memorize on your own, plus recitation audio and backups.') ?>
  </div>
  <ul class="tips">
    <?= tx('li', '<b>প্রতিদিনের হিফজ পরিকল্পনা:</b> লক্ষ্য ও তারিখ ঠিক করুন। সূরা, পারা ও পৃষ্ঠার হিসাব দেখুন এবং ৬১০টি পৃষ্ঠার অগ্রগতির মানচিত্র ব্যবহার করুন।', '<b>Daily Hifz plan:</b> Set a goal and a date. See your Surah, Para and page counts and use the 610-page progress map.') ?>
    <?= tx('li', '<b>শুনুন ও পুনরাবৃত্তি করুন:</b> চারজন ক্বারীর একজনের কণ্ঠে আয়াত, লাইন বা পৃষ্ঠা শুনুন। তেলাওয়াতের অডিও: Quran Foundation, EveryAyah থেকে।', '<b>Listen and repeat:</b> Hear an ayah, a line or a page from one of four reciters. Recitation audio: Quran Foundation, from EveryAyah.') ?>
    <?= tx('li', '<b>ভুলের হিসাব ও নিজে পরীক্ষা:</b> দুর্বল জায়গা চিহ্নিত করুন, আড়াল মোডে অনুশীলন করুন এবং দৈনিক রিমাইন্ডার চালু করুন।', '<b>Mistake tracker and self-tests:</b> Mark weak spots, practice with Fade mode and set daily reminders.') ?>
    <?= tx('li', '<b>ব্যাকআপ ও সহায়িকা:</b> একটি ফাইলে আপনার তথ্য সংরক্ষণ ও ফিরিয়ে আনুন। সেটিংসে সহায়িকা ও কৃতজ্ঞতা স্বীকার পাতা পাবেন, আর নতুন সংস্করণ এলে নোটিফিকেশন পাবেন।', '<b>Backup and Help:</b> Save and restore your data as one file. Find Help and Credits in Settings, and get a notification when a new version is available.') ?>
  </ul>
</section>

<section class="section" id="update-fix-v072">
  <div class="intro">
    <div><?= tx('p', 'সংস্করণ ০.৭.২-এ নতুন', 'New in version 0.7.2', 'class="eyebrow new"') ?><?= tx('h2', 'আপডেট চেক ঠিক করা,<br>সরাসরি ডাউনলোড অংশ।', 'Update check fixed,<br>straight to the download.') ?></div>
    <?= tx('p', 'অ্যাপের ভেতরের আপডেট চেক আবার ঠিকমতো কাজ করে, "ডাউনলোড পৃষ্ঠা খুলুন" বাটন সরাসরি এই পাতার ডাউনলোড অংশে নিয়ে যায়, আর আপডেটের বার্তাগুলো বাংলায় দেখায়।', 'The in-app update check works again, the "Open download page" button goes straight to the download section of this page, and the update messages are shown in Bangla.') ?>
  </div>
  <ul class="tips">
    <?= tx('li', '<b>আপডেট চেক ঠিক করা হয়েছে:</b> ইন্টারনেট ঠিক থাকলেও "এখনই আপডেট চেক করুন" চাপলে "চেক করা যায়নি" দেখানোর সমস্যাটি সমাধান করা হয়েছে। এখন অ্যাপ একাধিক উৎস থেকে আপডেটের তথ্য দেখে, তাই একটি উৎস ধীর বা বন্ধ থাকলেও চেক কাজ করে।', '<b>Update check fixed:</b> Solved the problem where "Check for updates now" showed "Couldn\'t check. Are you online?" even with a working connection. The app now looks for update information in more than one place, so the check still works if one source is slow or blocked.') ?>
    <?= tx('li', '<b>ডাউনলোড বাটনে সরাসরি ডাউনলোড অংশ:</b> নতুন সংস্করণের বার্তায় "ডাউনলোড পৃষ্ঠা খুলুন" চাপলে ব্রাউজার এই পাতার ডাউনলোড অংশেই খুলবে।', '<b>Download button opens the download section:</b> Tapping "Open download page" on the new-version message opens this page right at its download section.') ?>
    <?= tx('li', '<b>বাংলায় আপডেটের বার্তা ও পরিষ্কার হোম স্ক্রিন:</b> অ্যাপের ভাষা বাংলা হলে আপডেট সেটিংস ও বার্তাগুলো বাংলায় দেখাবে। হোম স্ক্রিনের ওপরের বাম দিকের বাড়তি মেনু বাটনটি সরানো হয়েছে, কারণ সেটিংস নিচের নেভিগেশন বারেই আছে।', '<b>Bangla update messages &amp; a cleaner Home screen:</b> When the app language is Bangla, the update settings and messages are shown in Bangla. The extra menu button at the top left of the Home screen is removed, since Settings is already in the bottom navigation bar.') ?>
  </ul>
</section>

<section class="section" id="polish-v071">
  <div class="intro">
    <div><?= tx('p', 'সংস্করণ ০.৭.১-এ নতুন', 'New in version 0.7.1', 'class="eyebrow new"') ?><?= tx('h2', 'সূরায় পারা নম্বর, উষ্ণ থিম<br>ও সম্পূর্ণ কালো নাইট মোড।', 'Para on every Surah, Warm theme<br>&amp; true-black Night mode.') ?></div>
    <?= tx('p', 'রিয়েল ডিভাইস পরীক্ষার ফিডব্যাক অনুযায়ী সূরা তালিকায় পারা নম্বর, নতুন উষ্ণ (Warm) থিম, খাঁটি OLED কালো নাইট থিম, ডার্ক মোডের কনট্রাস্ট সংশোধন এবং বাকি বাংলা অনুবাদ সম্পূর্ণ করা হয়েছে।', 'Built from real-device feedback: Para numbers under every Surah, a new cozy Warm sepia theme, a pure OLED true-black Night theme with neutral gray gradients, fixed dark-mode contrast, and complete Bangla translations.') ?>
  </div>
  <ul class="tips">
    <?= tx('li', '<b>প্রতিটি সূরার নিচে পারা নম্বর:</b> সূরা তালিকায় আয়াত ও পৃষ্ঠার সাথে সাথেই প্রতিটি সূরার পারা নম্বর বা রেঞ্জ (যেমন <b>পারা ১</b>, <b>পারা ১–৩</b>) দেখা যাবে।', '<b>Para (Juz) on every Surah:</b> Each Surah row now shows its Para number or range (e.g. <b>Para 1</b>, <b>Para 1–3</b>) right next to Ayah count and page number.') ?>
    <?= tx('li', '<b>নতুন উষ্ণ (Warm) ও খাঁটি কালো নাইট থিম:</b> লাইট ও ডার্কের মাঝামাঝি চোখের জন্য আরামদায়ক উষ্ণ কাগজের <b>উষ্ণ (Warm)</b> থিম যোগ হয়েছে, আর <b>নাইট (সম্পূর্ণ কালো)</b> থিমে সবুজ আভা বাদ দিয়ে খাঁটি <code>#000000</code> কালো ও হালকা ধূসর গ্রেডিয়েন্ট ব্যবহার করা হয়েছে।', '<b>New Warm &amp; true-black Night themes:</b> A cozy parchment <b>Warm</b> theme sits between Light and Dark, and <b>Night (true black)</b> is now pure OLED <code>#000000</code> with subtle neutral gray gradients and zero green tint.') ?>
    <?= tx('li', '<b>ডার্ক মোড কনট্রাস্ট ও সম্পূর্ণ বাংলা অনুবাদ:</b> ডার্ক ও নাইট মোডে সেটিংস ও বুকমার্ক ফোল্ডারের নাম স্পষ্ট করা হয়েছে এবং অনুরূপ আয়াত (মুতাশাবিহাত), পিক / ডাবল-ট্যাপ, পেন্সিল চিহ্ন ও রিডার টুলের বাকি ইংরেজি লেখাগুলো বাংলায় অনুবাদ করা হয়েছে।', '<b>Dark contrast &amp; complete Bangla UI:</b> Fixed dark text in Settings headers and Bookmarks folder titles, and translated remaining labels in Similar Verses (Mutashabihat), Peek / Double-tap to reveal, Pencil marks, Recordings, and Reader controls.') ?>
  </ul>
</section>

<section class="section" id="modern-ui-v070">
  <div class="intro">
    <div><?= tx('p', 'সংস্করণ ০.৭.০-এ নতুন', 'New in version 0.7.0', 'class="eyebrow new"') ?><?= tx('h2', 'আধুনিক গ্লাস ডিজাইন,<br>সম্পূর্ণ বাংলা ও নতুন পরিসংখ্যান।', 'Modern glass UI,<br>full Bangla &amp; upgraded stats.') ?></div>
    <?= tx('p', 'লাইট ও ডার্ক দুই মোডেই নতুন পরিচ্ছন্ন ডিজাইন, বাংলাদেশের প্রচলিত ১১৪টি সূরার বাংলা নামসহ সম্পূর্ণ বাংলা অ্যাপ ইন্টারফেস, এবং মাসিক-বাৎসরিক পরিসংখ্যান। ছাপা কুরআনের মূল পাঠ একটুও বদলানো হয়নি।', 'A fresh modern Light and midnight-teal Dark glass design, full Bangladeshi Bangla interface with all 114 Bangla Surah names, and upgraded reading statistics. The printed Quran text itself is untouched.') ?>
  </div>
  <ul class="tips">
    <?= tx('li', '<b>আধুনিক লাইট ও ডার্ক গ্লাস ডিজাইন:</b> লাইট মোডে উষ্ণ আইভরি কার্ড ও এমারেল্ড-গোল্ড গ্রেডিয়েন্ট, ডার্ক মোডে গভীর মিডনাইট-টিল গ্লাস কার্ড এবং নিচে ভাসমান গ্লাস পিল নেভিগেশন বার।', '<b>Modern Light &amp; midnight-teal Dark glass UI:</b> Warm ivory cards with emerald-and-gold gradients in Light mode, translucent midnight-teal glass cards in Dark mode, and a floating glass pill bottom navigation bar.') ?>
    <?= tx('li', '<b>সম্পূর্ণ বাংলা অ্যাপ ও ১১৪টি সূরার বাংলা নাম:</b> সেটিংস → ভাষা ও অঞ্চল থেকে পুরো অ্যাপ <b>বাংলা</b> বা <b>English</b> ভাষায় চালানো যাবে, সাথে বাংলাদেশের প্রচলিত ১১৪টি সূরার বাংলা নাম ও বাংলায় সূরা খোঁজার সুবিধা।', '<b>Full Bangla UI &amp; all 114 Bangla Surah names:</b> Switch the entire app between <b>English</b> and <b>বাংলা</b> in Settings → Language &amp; Region, including all 114 standard Bangladeshi Bangla Surah names and Bangla search.') ?>
    <?= tx('li', '<b>নতুন হোম কার্ড ও অ্যাডাপ্টিভ সেটিংস:</b> হোম স্ক্রিনের হিরো কার্ডে সূরার নাম ও আয়াত রেঞ্জ স্পষ্টভাবে দেখায়, ফোনে আইফোন-ধাঁচের গ্রুপড সেটিংস এবং বড় বা আনফোল্ড স্ক্রিনে দুই-প্যানেল আইপ্যাড-ধাঁচের স্প্লিট সেটিংস।', '<b>Upgraded Home &amp; adaptive iPhone/iPad Settings:</b> Hero Continue card shows Surah name and ayah range prominently, with inset grouped Settings on phones and a two-pane split layout on unfolded foldables and tablets.') ?>
    <?= tx('li', '<b>উন্নত রেকর্ডিং সমুহ ও পরিসংখ্যান:</b> রেকর্ডিং কার্ডের ওপরে সূরার নাম, নিচে পৃষ্ঠা/লাইন, ঘড়ি আইকনসহ সময়কাল ও ফাইলের সাইজ; পরিসংখ্যান পাতায় <b>সপ্তাহ · মাস · বছর · ক্যালেন্ডার</b> ভিউ ও উত্তম অভ্যাসের পরামর্শ।', '<b>Surah-first Recordings &amp; rich Statistics:</b> Recordings show Surah name on top with Page/Line below, clock duration and file size; Statistics adds <b>Week · Month · Year · Calendar</b> views plus grounded Habit Suggestions.') ?>
  </ul>
</section>

<section class="section" id="hifz-v061">
  <div class="intro">
    <div><?= tx('p', 'সংস্করণ ০.৬.১-এ নতুন', 'New in version 0.6.1', 'class="eyebrow new"') ?><?= tx('h2', 'আরও সহজ হিফজ টুলবার,<br>নিখুঁত মুতাশাবিহাত।', 'Refined Hifz toolbar,<br>sharper similar verses.') ?></div>
    <?= tx('p', 'সিঙ্গেল-স্ক্রিন ফোন ও দুই-পাতার ফোল্ডেবল ভিউ—দুই জায়গাতেই একা হিফজ ও মুরাজাআ আরও স্বাচ্ছন্দ্যময় করতে নতুন আপডেট। কুরআনের মূল পাঠ একটুও বদলানো হয়নি।', 'Thoughtful refinements for solo memorization on both single-screen phones and 2-page foldables. The Quran text itself is unchanged.') ?>
  </div>
  <ul class="tips">
    <?= tx('li', '<b>ভাঁজ করা ও সরানো যায় এমন টুলবার:</b> Hifz ডকটি টেনে স্ক্রিনের যেকোনো জায়গায় সরানো বা ছোট পিল আকারে গুটিয়ে রাখা যায়; দুই-পাতার ভিউতে এক ট্যাপে বাম/ডান পাতায় সরিয়ে নেওয়া যায় যাতে নিচের লাইন কখনো ঢেকে না যায়।', '<b>Collapsible &amp; movable toolbar:</b> Drag the Hifz dock anywhere on screen or collapse it into a compact floating pill, plus a one-tap Left/Right flip in 2-page spread mode so line 15 is never covered.') ?>
    <?= tx('li', '<b>শব্দ চেপে ধরে মেনু ও লাইন রেকর্ডিং:</b> যেকোনো শব্দ চেপে ধরে রাখলে ঠিক এক লাইন নিচেই দ্রুত পেন্সিল মার্ক ও <b>Record this line</b> অপশন খোলে। একাধিক রেকর্ডিং সংরক্ষণ, শোনা ও মুছে ফেলা যায়, আর লাইন-ভিত্তিক রেকর্ডিং রিভিউয়ে লাইনটি ঢাকা থাকে এবং <b>ডাবল-ট্যাপে</b> খোলে।', '<b>Tap-and-hold word menu &amp; multi-take recordings:</b> Hold any word for instant Pencil marks and <b>Record this line</b> (anchored cleanly one line below). Save multiple takes per page or line, review line-linked takes with <b>double-tap to reveal</b>, and browse <b>Bookmarks · Marks · Recordings</b> in one tabbed screen.') ?>
    <?= tx('li', '<b>বড় করা যায় এমন মুতাশাবিহাত ও ঐচ্ছিক অর্থ:</b> মোবাইলে Similar verses প্যানেল টেনে ৮৫% উচ্চতা পর্যন্ত বড় করা যায়, সাধারণ শব্দের ভুল মিল বাদ দিয়ে ম্যাচিং আরও নিখুঁত করা হয়েছে, এবং Reading সেটিংসে ঐচ্ছিক <b>আয়াতের অর্থ</b> ও <b>শব্দে-শব্দে অর্থ</b> চালু করার সুইচ যোগ হয়েছে।', '<b>Resizable Mutashabihat &amp; optional meanings:</b> Drag the Similar verses panel up to 85% height on mobile, with stricter matching that filters out generic formulaic overlaps, plus optional Reading settings toggles for verse and word-by-word meanings.') ?>
    <?= tx('li', '<b>নতুন আইকন, সেটিংস সুইচ ও ফোল্ডেবল ফিক্স:</b> ওপরের বারে নতুন খোলা কিতাবের আইকন, Reading সেটিংসে Hifz tools চালু/বন্ধ করার সুইচ, আর ফোল্ড/আনফোল্ডের পর পারা বা সূরায় জাম্প করলে আগের পাতা আটকে থাকার সমস্যাটি সমাধান করা হয়েছে।', '<b>New open-book icon, settings switch &amp; foldable fix:</b> Replaced the top toolbar icon with a clean open-book silhouette, added a Hifz tools on/off toggle in Reading settings, and fixed an intermittent page-jump desync after folding/unfolding.') ?>
  </ul>
</section>

<section class="section" id="hifz-tools">
  <div class="intro">
    <div><?= tx('p', 'সংস্করণ ০.৬.০-এ নতুন', 'New in version 0.6.0', 'class="eyebrow new"') ?><?= tx('h2', 'একা হিফজ ও মুরাজাআর<br>চারটি নতুন টুল।', 'Four Hifz tools<br>for solo memorizers.') ?></div>
    <?= tx('p', 'রিডারের ওপরের বারের বই আইকন (অথবা <b>More → Hifz tools</b>) থেকে খুলুন। বন্ধ রাখলে সাধারণ তিলাওয়াতের পাতা আগের মতোই পরিষ্কার থাকে। কুরআনের মূল পাঠ একটুও বদলানো হয়নি।', 'Open from the book icon in the reader toolbar (or <b>More → Hifz tools</b>). Normal reading stays completely clean when closed. The Quran text itself is unchanged.') ?>
  </div>
  <ul class="tips">
    <?= tx('li', '<b>Peek / Self-test:</b> প্রতি লাইন ঢেকে রাখুন (<b>First word</b> মোডে প্রথম শব্দ দেখিয়ে বাকিটা ঢাকা, অথবা <b>Hide lines</b>)। যেকোনো লাইনে ট্যাপ করে দেখুন বা ঢাকুন, অথবা <b>Next line</b>, <b>Show all</b> ও <b>Hide all</b> ব্যবহার করুন।', '<b>Peek / Self-test:</b> Cover each line with a paper-matched veil in <b>First word</b> (leaves the first word visible as a prompt) or <b>Hide lines</b> mode. Tap any line to reveal or hide it, or use <b>Next line</b>, <b>Show all</b> and <b>Hide all</b>.') ?>
    <?= tx('li', '<b>Record &amp; self-review:</b> প্রতিটি পৃষ্ঠার তিলাওয়াত সরাসরি ফোনেই রেকর্ড করে শুনুন (মাইক্রোফোন অনুমতি শুধু Record চাপলেই চাওয়া হয়, রেকর্ডিং শুধু আপনার ফোনেই থাকে)। <b>Peek</b>-এর সাথে একসাথেই কাজ করে — এক ট্যাপে লাইন ঢেকে রেকর্ড করুন, তারপর <b>Unpeek</b> ও <b>Play</b> চেপে নিজের পড়া মিলিয়ে দেখুন।', '<b>Record &amp; self-review:</b> Record your recitation per page on-device (microphone permission is requested only when you tap Record; recordings stay private on your phone). Works directly with <b>Peek</b> — hide lines, record yourself, then tap <b>Unpeek</b> and <b>Play</b> to check your recitation.') ?>
    <?= tx('li', '<b>Mutashabihat (সদৃশ আয়াত):</b> বর্তমান পৃষ্ঠার যে আয়াতগুলোর সাথে কুরআনের অন্য স্থানের আয়াতের মিল আছে, সেগুলো পাশাপাশি দেখায় — ঠিক কোন শব্দগুলোতে পার্থক্য আছে তা হাইলাইট করে এবং এক ট্যাপে ওই পৃষ্ঠায় যাওয়ার <b>Go to page</b> বাটনসহ।', '<b>Mutashabihat (similar verses):</b> Lists ayahs on the current page that closely resemble verses elsewhere in the Quran, comparing them side by side with the exact differing words highlighted and a one-tap <b>Go to page</b> link.') ?>
    <?= tx('li', '<b>Pencil marks:</b> Pencil মোডে যেকোনো শব্দ বা লাইনে ট্যাপ করে <b>Harakah / Tajweed</b>, <b>Forgotten / Stuck</b> বা <b>Similar verse</b> দাগ দিন (শোনার সময়ও দাগ দেওয়া যায়), আর <b>Marked pages</b> তালিকা থেকে অনুশীলন করে মুছে ফেলুন।', '<b>Pencil marks:</b> Tap any word or line in Pencil mode to drop a light, erasable underline for <b>Harakah / Tajweed</b>, <b>Forgotten / Stuck</b> or <b>Similar verse</b> slips (even while listening back), plus a <b>Marked pages</b> review list.') ?>
  </ul>
</section>

<section class="section" id="page-numbers">
  <div class="intro">
    <div><?= tx('p', 'সংস্করণ ০.৫.৪-এ নতুন', 'New in version 0.5.4', 'class="eyebrow new"') ?><?= tx('h2', 'পৃষ্ঠা ও পারা,<br>ছাপা বইয়ের মতো।', 'Page and para,<br>as in the printed book.') ?></div>
    <?= tx('p', 'প্রতিটি পৃষ্ঠায় এখন ছাপা হাফেজি কুরআনের মতো বইয়ের পৃষ্ঠা নম্বর আর পারার ভেতরে তার স্থান দেখা যায়: যেমন <b>১৩৩ (৭:১১)</b> মানে পৃষ্ঠা ১৩৩, ৭ পারার ১১তম পৃষ্ঠা।', 'Every page now shows its book page number and its place in the para (juz), as the printed Hafezi Quran numbers it: for example <b>133 (7:11)</b> is page 133, the 11th page of para 7.') ?>
  </div>
  <ul class="tips">
    <?= tx('li', 'পারার পৃষ্ঠা নম্বর নিচের বাইরের কোণে ছোট <b>صفحہ</b> ডিম্বাকারেও দেখানো হয়।', 'The page of the para is also shown in a small <b>صفحہ</b> oval at the outer bottom corner.') ?>
    <?= tx('li', 'প্রতিটি পারার প্রথম পৃষ্ঠা আলাদা করে চোখে পড়ে: সোনালি রেখাসহ সবুজ ফ্রেম, কোণে নকশা, আর ওপরে পারার নম্বর ও নামসহ <b>পারা</b> লেবেল।', 'The first page of every para stands out: a green frame with a gold line, rosettes on the corners, and a label at the top with the para number and name.') ?>
    <?= tx('li', '<b>Numbering language</b> (Settings → Page and Juz numbers): নম্বর বাংলায় (শুরুতে এটিই, পারা লেখাসহ), ইংরেজিতে (Juz) বা আরবিতে (الجزء)।', '<b>Numbering language</b> (Settings → Page and Juz numbers): show the numbers in Bangla (the default, with পারা), English (Juz) or Arabic (الجزء).') ?>
    <?= tx('li', 'ছাপা বইয়ের মতোই ১ম পারা গোনা শুরু হয় পৃষ্ঠা ৩ থেকে। কুরআনের মূল পাঠ একটুও বদলানো হয়নি।', 'As in the printed book, para 1 is counted from page 3. The Quran text itself is unchanged.') ?>
  </ul>
</section>

<section class="section" id="updates">
  <div class="intro">
    <div><?= tx('p', 'সংস্করণ ০.৫-এ নতুন', 'New in version 0.5', 'class="eyebrow new"') ?><?= tx('h2', 'নতুন সংস্করণ এলে<br>অ্যাপই জানাবে।', 'When there’s a new version,<br>the app tells you.') ?></div>
    <?= tx('p', 'অ্যাপ দিনে একবার, খোলার সময়, নতুন সংস্করণ আছে কি না দেখে নেয়। থাকলে হোম স্ক্রিনে একটি ছোট বার্তা আসে — <b>Open download page</b> চাপলে ব্রাউজারে এই পাতা খুলবে, এখান থেকে নতুন সংস্করণ নামিয়ে ইনস্টল করুন। অ্যাপ নিজে কিছু ডাউনলোড বা ইনস্টল করে না। আপনার বুকমার্ক ও সেটিংস যেমন ছিল তেমনই থাকে।', 'Once a day, when you open it, the app checks whether a new version is available. If there is one, a small message appears on the home screen — tap <b>Open download page</b> to open this page in your browser, then download and install the new version from here. The app itself never downloads or installs anything. Your bookmarks and settings stay as they were.') ?>
  </div>
  <div class="gallery g-single-phone">
    <?= shot('cover-update-settings', 'phone', 'সেটিংসে Updates অংশ: Automatic update check ও Check for updates now', 'The Updates section in Settings: Automatic update check and Check for updates now', 'Settings → Updates: নিজে থেকে খোঁজা চালু বা বন্ধ, আর এখনই খোঁজার বোতাম।', 'Settings → Updates: switch automatic checks on or off, and check right now.') ?>
  </div>
  <ul class="tips">
    <?= tx('li', '<b>Automatic update check:</b> শুরুতে চালু থাকে, চাইলে বন্ধ করুন।', '<b>Automatic update check:</b> on by default; turn it off whenever you like.') ?>
    <?= tx('li', '<b>Check for updates now:</b> নিজে যেকোনো সময় খুঁজে দেখুন।', '<b>Check for updates now:</b> look for a new version yourself at any time.') ?>
    <?= tx('li', 'ইন্টারনেট শুধু নতুন সংস্করণ খোঁজার কাজেই লাগে।', 'The internet is used only to check for new versions.') ?>
  </ul>
</section>

<section class="section" id="guide">
  <div class="intro">
    <div><?= tx('p', 'ব্যবহারবিধি', 'Guide', 'class="eyebrow"') ?><?= tx('h2', 'কোনটা<br>কোথায়?', 'Where<br>is what?') ?></div>
    <?= tx('p', 'অ্যাপের মেনু ও বোতামগুলো ইংরেজিতে; নিচে প্রতিটির নাম দেওয়া আছে, যাতে সহজে খুঁজে পান।', 'The app’s menus and buttons are in English; their names are given below so you can find them easily.') ?>
  </div>
  <div class="faq">
    <details open><?= tx('summary', 'পড়া শুরু করব কীভাবে?', 'How do I start reading?') ?><?= tx('p', 'হোম স্ক্রিনে <b>Continue Reading</b>, <b>Last Read</b>-এর কোনো চিপ, কোনো <b>Quick Link</b>, অথবা তালিকা থেকে যেকোনো সূরা, পৃষ্ঠা বা পারায় চাপ দিন। সূরা খুঁজতে উপরের সার্চ চিহ্নে চাপ দিয়ে নাম বা নম্বর লিখুন।', 'On the home screen tap <b>Continue Reading</b>, a <b>Last Read</b> chip, a <b>Quick Link</b>, or any surah, page or para in the lists. To find a surah, tap the search icon at the top and type its name or number.') ?></details>
    <details><?= tx('summary', 'পাতা উল্টাব কীভাবে?', 'How do I turn pages?') ?><?= tx('p', 'ডানে-বাঁয়ে টেনে সরান, বা পাতার ডান কিংবা বাঁ কিনারায় চাপ দিন। বই মোডে (দুই পাতা) প্রতিবার একটি পুরো পাতা, অর্থাৎ দুই পৃষ্ঠা এগোয়।', 'Swipe left or right, or tap the left or right edge of the page. In book view (two pages) each turn moves a whole sheet — two pages.') ?></details>
    <details><?= tx('summary', 'টুলবার, সূরা বা পৃষ্ঠায় যাওয়া', 'Toolbar, and jumping to a surah or page') ?><?= tx('p', 'পাতার যেকোনো জায়গায় একবার চাপ দিলে টুলবার আসে, আবার চাপ দিলে লুকায়। টুলবারে সূরার নামে (▾) চাপ দিয়ে সূরা বা পারা বেছে নিন। পৃষ্ঠা নম্বরে চাপ দিয়ে ২ থেকে ৬১১-এর মধ্যে যেকোনো পৃষ্ঠা লিখুন, অথবা নিচের স্লাইডার টানুন। স্ট্যাটাস বার এক মুহূর্তের জন্য দেখতে স্ক্রিনের কিনারা থেকে ভেতরে টানুন।', 'Tap anywhere on the page to show the toolbar, and again to hide it. Tap the surah name (▾) to pick a surah or para. Tap the page number to type any page from 2 to 611, or drag the slider at the bottom. To see the status bar for a moment, swipe in from the edge of the screen.') ?></details>
    <details><?= tx('summary', 'জুম করব কীভাবে?', 'How do I zoom?') ?><?= tx('p', 'দুই আঙুলে চিমটি কেটে বড় করুন, টেনে সরান। ডাবল-ট্যাপে জুম হয়, আবার ডাবল-ট্যাপে আগের মাপে ফেরে।', 'Pinch the page to zoom and drag to move it. Double-tap to zoom in and double-tap again to reset.') ?></details>
    <details><?= tx('summary', 'বুকমার্ক রাখা ও সাজানো', 'Adding and organising bookmarks') ?><?= tx('p', 'টুলবারে বুকমার্ক চিহ্নে চাপ দিন, চাইলে শিরোনাম বদলান, ফোল্ডার বেছে <b>Save</b> চাপুন। আবার চাপ দিলে বুকমার্ক মুছে যায়। <b>Bookmarks</b> ট্যাবে বুকমার্ক খুলুন, অথবা <b>⋮</b> দিয়ে নাম বদলান, সরান বা মুছুন; <b>New folder</b> দিয়ে নতুন ফোল্ডার।', 'Tap the bookmark icon in the toolbar, change the title if you like, choose a folder and tap <b>Save</b>. Tap it again to remove it. In the <b>Bookmarks</b> tab open a bookmark, or use <b>⋮</b> to rename, move or delete it; add folders with <b>New folder</b>.') ?></details>
    <details><?= tx('summary', 'পড়ার মোড, উষ্ণ আলো, পাতার মাপ ও শব্দ', 'Reading mode, warm light, page size and sound') ?><?= tx('p', 'পড়ার সময় টুলবারের সেটিংস চিহ্নে চাপ দিন। সেখানে Light, Warm, Dark বা Night বেছে নিন; <b>Warm light</b> ও <b>Dim</b> ঘরের আলো অনুযায়ী ঠিক করুন। একই জায়গায় <b>Page size</b> (Fit বা Fill), <b>Book shadow</b>, <b>Page turning</b> (Curl, Slide, None), <b>Page-turn sound</b> ও তার ভলিউম, আর শব্দার্থের সেটিংস।', 'Tap the settings icon in the reader’s toolbar. Pick Light, Warm, Dark or Night and set <b>Warm light</b> and <b>Dim</b> to suit the room. In the same place: <b>Page size</b> (Fit or Fill), <b>Book shadow</b>, <b>Page turning</b> (Curl, Slide, None), the <b>Page-turn sound</b> and its volume, and the word-meaning settings.') ?></details>
    <details><?= tx('summary', 'পড়ার টাইমার কীভাবে গোনে?', 'How does the reading timer count?') ?><?= tx('p', 'পাতা খোলা থাকলে টাইমার চলে; অ্যাপ থেকে বেরোলে, ফোন লক করলে বা কিছুক্ষণ (শুরুতে ৫ মিনিট) কিছু না করলে থামে। কোনো পৃষ্ঠা প্রায় ৮ সেকেন্ড স্ক্রিনে থাকলে পড়া হয়েছে ধরা হয়। হিসাব দেখুন <b>Stats</b> ট্যাবে।', 'The timer runs while a page is open and pauses when you leave, lock the phone or stop for a while (5 minutes by default). A page counts as read after about 8 seconds on screen. See your progress in the <b>Stats</b> tab.') ?></details>
    <details><?= tx('summary', 'লাইন ভাঙন ঠিক করা (Correction mode)', 'Fixing a line break (Correction mode)') ?><?= tx('p', 'টুলবারে <b>⋮ → Correct line breaks</b> খুলুন, যে লাইন বদলাতে চান তাতে লম্বা চাপ দিন, তারপর <b>First word → line above</b> বা <b>Last word → line below</b> বেছে নিন। শেষ হলে <b>⋮ → Done correcting</b>। পরিবর্তন শুধু আপনার ফোনে থাকে; <b>Export corrections</b> দিয়ে কপি রাখুন, <b>Reset corrections</b> দিয়ে ছাপা লাইনে ফিরে যান।', 'Open <b>⋮ → Correct line breaks</b>, long-press the line you want to change, then choose <b>First word → line above</b> or <b>Last word → line below</b>. When finished, <b>⋮ → Done correcting</b>. Changes stay on your phone; keep a copy with <b>Export corrections</b>, or go back to the printed lines with <b>Reset corrections</b>.') ?></details>
  </div>
</section>

<section class="section" id="download">
  <div class="download">
    <div>
      <?= tx('p', 'ডাউনলোড', 'Download', 'class="eyebrow"') ?>
      <?= tx('h2', 'আজই পড়া<br>শুরু করুন।', 'Start reading<br>today.') ?>
      <?= tx('p', 'অ্যাপটি এখন বেটা পর্যায়ে, অর্থাৎ পরীক্ষামূলক। কিছু খুঁটিনাটি বদলাতে পারে। কোনো সমস্যা চোখে পড়লে বা পরামর্শ থাকলে জানাবেন — আপনার মতামতেই অ্যাপটি আরও ভালো হবে।', 'The app is in beta, which means it’s still being tested and some details may change. If you notice a problem or have a suggestion, please let me know — your feedback makes the app better.') ?>
      <div class="install">
        <?= tx('h3', 'ইনস্টল করার নিয়ম', 'How to install') ?>
        <ol>
          <?= tx('li', 'নিচের <b>ডাউনলোড</b> বোতামে চাপ দিন। ফাইলটি ফোনের <b>Downloads</b>-এ জমা হবে।', 'Tap the <b>Download</b> button. The file is saved to your phone’s <b>Downloads</b>.') ?>
          <?= tx('li', 'নোটিফিকেশন বা <b>Files / My Files → Downloads</b> থেকে <b>' . e(basename($r['file'])) . '</b> ফাইলটি খুলুন।', 'Open <b>' . e(basename($r['file'])) . '</b> from the notification or from <b>Files / My Files → Downloads</b>.') ?>
          <?= tx('li', 'অ্যান্ড্রয়েড “অজানা অ্যাপ” ইনস্টলের অনুমতি চাইলে <b>Settings</b> চাপুন এবং যে অ্যাপ দিয়ে খুলছেন (যেমন Chrome বা My Files) তার জন্য <b>Allow from this source</b> চালু করুন।', 'If Android asks about installing unknown apps, tap <b>Settings</b> and turn on <b>Allow from this source</b> for the app you’re opening it with (such as Chrome or My Files).') ?>
          <?= tx('li', 'ফিরে এসে <b>Install</b>, তারপর <b>Open</b> চাপুন। এই সময় Google Play Protect একটি সতর্কবার্তা দেখাতে পারে — নিচের বাক্সটি দেখুন।', 'Go back and tap <b>Install</b>, then <b>Open</b>. Google Play Protect may show a warning at this point — see the box below.') ?>
        </ol>
        <aside class="protect" id="play-protect">
          <?= tx('h4', 'Play Protect-এর বার্তা দেখলে ভয় পাবেন না', 'Seeing a Play Protect message? Don’t worry') ?>
          <?= tx('p', 'Play Protect চালু থাকলে ফোনে নিচের মতো একটি স্ক্রিন আসতে পারে, কারণ গুগল এই অ্যাপটি আগে দেখেনি। প্লে স্টোরের বাইরে থেকে ইনস্টল করা যেকোনো অ্যাপেই এটা স্বাভাবিক। <b>অ্যাপটি সম্পূর্ণ নিরাপদ।</b>', 'If Play Protect is on, your phone may show a screen like the one below, because Google hasn’t seen this app before. That’s normal for any app installed from outside the Play Store. <b>The app is completely safe.</b>') ?>

          <figure class="pp-figure">
            <div class="pp-dialog" lang="en" dir="ltr" role="img" aria-label="Illustration of the Google Play Protect screen “App scan recommended” for Hafezi Quran, with the buttons Install without scanning, Scan app and Don’t install app.">
              <div class="pp-brand">
                <svg class="pp-shield" viewBox="0 0 48 48" aria-hidden="true"><path fill="#8ab4f8" d="M24 3 6 9.5v12.2c0 11.2 7.6 21.6 18 24.3 10.4-2.7 18-13.1 18-24.3V9.5L24 3z"/><path fill="#1f1f1f" d="M19.5 14.5v19L34 24z"/></svg>
                <span>Google Play Protect</span>
              </div>
              <p class="pp-title">App scan recommended</p>
              <div class="pp-app"><img src="assets/icon.svg" width="40" height="40" alt=""><span>Hafezi Quran</span></div>
              <p class="pp-body">Play Protect hasn’t seen this app before. To protect your device and data, send this app to Google for a security scan.</p>
              <p class="pp-body">The scan may take a little while. You’ll see results on this screen. <u>How Play Protect works</u></p>
              <div class="pp-actions">
                <span class="pp-text-btn">Install without scanning</span>
                <span class="pp-pills"><span class="pp-pill">Scan app</span><span class="pp-pill">Don’t install app</span></span>
              </div>
            </div>
            <?= tx('figcaption', 'ফোনের স্ক্রিনের একটি নমুনা — আপনার ফোনে ঠিক এভাবেই দেখাবে।', 'An illustration of the phone’s screen — this is what you’ll see.') ?>
          </figure>

          <?= tx('p', 'দুটি উপায়ের যেকোনোটি বেছে নিন:', 'Choose either of these two ways:', 'class="protect-sub"') ?>
          <ol class="pp-options">
            <?= tx('li', '<b>“Scan app”</b> চাপুন — গুগল অ্যাপটি যাচাই করে দেখবে। এটি নিরাপদ, তবে ঐচ্ছিক। ফলাফল আসা পর্যন্ত অপেক্ষা করুন, তারপর ইনস্টল করুন।', 'Tap <b>“Scan app”</b> to have Google check the app. This is safe, but optional. Wait for the result, then install.') ?>
            <?= tx('li', '<b>“Install without scanning”</b> চাপুন, তারপর ফিঙ্গারপ্রিন্ট বা স্ক্রিন লক দিয়ে নিশ্চিত করুন।', 'Tap <b>“Install without scanning”</b>, then confirm with your fingerprint or screen lock.') ?>
          </ol>
          <?= tx('p', 'দুইভাবেই নিরাপদ। শুধু <b>“Don’t install app”</b> চাপবেন না — তাহলে অ্যাপটি ইনস্টল হবে না।', 'Either way is safe. Just don’t tap <b>“Don’t install app”</b> — that would cancel the installation.', 'class="pp-safe"') ?>

          <details class="pp-older">
            <?= tx('summary', 'অন্য রকম সতর্কবার্তা দেখলে (পুরোনো ফোন)', 'If you see a different warning (older phones)') ?>
            <?= tx('p', 'কিছু ফোনে Play Protect “harmful app”, “unsafe app blocked” বা “app not recognised / not scanned” লেখা বার্তা দেখায়। এটাও গুগলের সাধারণ সতর্কতা। তখন:', 'Some phones show a Play Protect message saying “harmful app”, “unsafe app blocked” or “app not recognised / not scanned”. This is also Google’s generic warning. Then:') ?>
            <ol>
              <?= tx('li', 'ডাউনলোডের সময় ব্রাউজার (যেমন Chrome) সতর্ক করলে <b>Download anyway</b> বা <b>Keep</b> চাপুন।', 'If your browser (such as Chrome) warns you while downloading, tap <b>Download anyway</b> or <b>Keep</b>.') ?>
              <?= tx('li', 'অ্যান্ড্রয়েড <b>Install unknown apps</b> চাইলে <b>Settings</b> চেপে আপনার ব্রাউজার বা ফাইল অ্যাপের জন্য <b>Allow from this source</b> চালু করুন, তারপর ফিরে আসুন।', 'When Android asks for <b>Install unknown apps</b>, tap <b>Settings</b>, turn on <b>Allow from this source</b> for your browser or file manager, then go back.') ?>
              <?= tx('li', 'Play Protect-এর বার্তায় <b>More details</b> (বিস্তারিত) চাপুন, তারপর <b>Install anyway</b> (তবুও ইনস্টল করুন)। এরপর <b>Open</b>।', 'On the Play Protect message, tap <b>More details</b>, then <b>Install anyway</b>. Then <b>Open</b>.') ?>
            </ol>
          </details>
        </aside>
        <?= tx('p', 'আগের বেটা ইনস্টল করা থাকলে নতুনটি তার উপরেই বসে যাবে; শেষ পড়া পৃষ্ঠা, বুকমার্ক ও সেটিংস থেকে যাবে। <b>একবারের জন্য ব্যতিক্রম:</b> 0.5.3 থেকে অ্যাপ আইডি নতুন, তাই 0.5.2 বা তার আগের কপি থাকলে নতুন সংস্করণ আলাদা অ্যাপ হিসেবে ইনস্টল হবে, আর আগের বুকমার্ক পুরোনো কপিতেই থাকবে। নতুনটি ঠিকমতো চললে পুরোনোটি মুছে ফেলতে পারেন। 0.5.3 থাকলে 0.5.4 আগের মতো উপরেই বসবে।', 'If an earlier beta is installed, the new one installs over it; your last page, bookmarks and settings are kept. <b>One-time exception:</b> since version 0.5.3 the app has a new app ID, so if you have 0.5.2 or older, the new version installs as a separate app and your earlier bookmarks stay in the old copy. Once the new one works, you can uninstall the old one. If you have 0.5.3, version 0.5.4 installs over it as usual.', 'class="note"') ?>
      </div>
    </div>
    <div class="availability" id="dl-card">
      <div class="dl-head">
        <img src="assets/icon.svg" width="64" height="64" alt="">
        <div><?= tx('b', 'নূরানী হাফেজী কুরআন', 'Hafezi Quran') ?><?= tx('span', 'অ্যান্ড্রয়েড অ্যাপ · বেটা', 'Android app · Beta', 'class="status"') ?></div>
      </div>
      <dl class="facts">
        <div><?= tx('dt', 'সংস্করণ', 'Version') ?><?= tx('dd', bn_digits($ver) . ' (বেটা)', $ver . ' (beta)') ?></div>
        <div><?= tx('dt', 'আকার', 'Size') ?><?= tx('dd', bn_digits($mb) . ' MB', $mb . ' MB') ?></div>
        <div><?= tx('dt', 'প্রয়োজন', 'Requires') ?><?= tx('dd', 'অ্যান্ড্রয়েড ' . bn_digits($r['min_android']) . ' বা নতুন', 'Android ' . e($r['min_android']) . ' or newer') ?></div>
        <div><?= tx('dt', 'প্রকাশ', 'Released') ?><?= tx('dd', $dateBn, $dateEn) ?></div>
      </dl>
      <?php if ($r['available']): ?>
      <button class="button big" type="button" id="dl-btn"><span class="dl-label" data-en="Download the APK">APK ডাউনলোড করুন</span><span aria-hidden="true">&nbsp;↓</span></button>
      <?php else: ?>
      <button class="button big" type="button" disabled><?= tx('span', 'শীঘ্রই ডাউনলোড করা যাবে', 'Download available soon') ?></button>
      <?php endif; ?>
      <p class="dl-status" id="dl-status" role="status" aria-live="polite"></p>
      <noscript><p class="dl-status show">ডাউনলোড করতে ব্রাউজারে জাভাস্ক্রিপ্ট চালু করুন। · Please turn on JavaScript to download.</p></noscript>
      <?= tx('p', 'সরাসরি এই সাইট থেকে, বিনামূল্যে। অ্যাকাউন্ট, বিজ্ঞাপন বা অ্যানালিটিক্স নেই। কুরআন পড়তে ইন্টারনেট লাগে না; নতুন সংস্করণ এলে অ্যাপ নিজেই জানায়।', 'Directly from this site, free. No account, ads or analytics. You don’t need the internet to read the Quran; the app lets you know when a new version is out.', 'class="note"') ?>
      <details class="sha"><?= tx('summary', 'ফাইল যাচাই (SHA-256)', 'Verify the file (SHA-256)') ?><code><?= e($r['sha256']) ?></code></details>
      <p class="releases-link"><?= tx('a', 'সব রিলিজ GitHub-এ', 'All releases on GitHub', 'href="https://github.com/' . HQ_GH_REPO . '/releases" target="_blank" rel="noopener"') ?><span aria-hidden="true"> ↗</span></p>
    </div>
  </div>
</section>

<section class="section" id="faq">
  <div class="intro">
    <div><?= tx('p', 'প্রশ্নোত্তর', 'Questions', 'class="eyebrow"') ?><?= tx('h2', 'যা জানতে<br>চাইতে পারেন।', 'Things you<br>might ask.') ?></div>
    <div class="faq">
      <details><?= tx('summary', 'ইন্টারনেট লাগবে?', 'Do I need the internet?') ?><?= tx('p', 'কুরআন পড়তে নয়। পুরো কুরআন শরীফ, শব্দার্থ আর অনুবাদ অ্যাপের ভেতরেই, তাই ইন্টারনেট ছাড়াই সব পড়া যায়। ইন্টারনেট শুধু নতুন সংস্করণ খুঁজতে লাগে: অ্যাপ দিনে একবার দেখে নেয়, আর নতুন কিছু থাকলে জানায়। <b>Settings → Updates → Automatic update check</b> বন্ধ করলে অ্যাপ আর ইন্টারনেট ব্যবহার করে না।', 'Not to read the Quran. The whole Quran, the word meanings and the translations are inside the app, so everything works without the internet. The internet is only used to check for new versions: once a day the app looks, and tells you if there is one. Turn off <b>Settings → Updates → Automatic update check</b> and the app doesn’t use the internet at all.') ?></details>
      <details><?= tx('summary', 'শুধু ফোল্ড ফোনে চলে?', 'Is it only for foldables?') ?><?= tx('p', 'না। অ্যান্ড্রয়েড ৮.০ বা নতুন যেকোনো ফোন ও ট্যাবলেটে চলে। ফোল্ড ও ট্যাবলেটে দুই পাতা, সাধারণ ফোনে এক পাতা দেখায়।', 'No. It runs on any phone or tablet with Android 8.0 or newer. Foldables and tablets show two pages; ordinary phones show one.') ?></details>
      <details><?= tx('summary', 'আইফোনে পাওয়া যাবে?', 'Is there an iPhone version?') ?><?= tx('p', 'আপাতত শুধু অ্যান্ড্রয়েডের জন্য।', 'For now it’s Android only.') ?></details>
      <details><?= tx('summary', 'গুগল প্লে স্টোরে নেই কেন?', 'Why isn’t it on Google Play?') ?><?= tx('p', 'অ্যাপটি এখনো বেটা পরীক্ষায় আছে, তাই আপাতত শুধু এই সাইট থেকে দেওয়া হচ্ছে।', 'The app is still in beta testing, so for now it’s offered only from this site.') ?></details>
      <details><?= tx('summary', 'নতুন সংস্করণ এলে কী করব?', 'What do I do when a new version comes out?') ?><?= tx('p', 'নতুন সংস্করণ এলে অ্যাপ নিজেই হোম স্ক্রিনে জানাবে — <b>Open download page</b> চাপলে এই পাতা খুলবে, এখান থেকে নতুন APK নামিয়ে ইনস্টল করুন। পুরোনোটা মুছতে হবে না; আপনার বুকমার্ক ও সেটিংস থেকে যাবে (শুধু 0.5.2 বা তার আগের কপি থেকে আসার সময় একবার আলাদা অ্যাপ হিসেবে ইনস্টল হয়, ওপরের নোট দেখুন)।', 'When a new version is out, the app tells you on its home screen — tap <b>Open download page</b> to open this page, then download and install the new APK from here. No need to uninstall the old one; your bookmarks and settings are kept (except once, coming from 0.5.2 or older, when it installs as a separate app — see the note above).') ?></details>
      <details><?= tx('summary', 'ভুল চোখে পড়লে?', 'What if I spot a mistake?') ?><?= tx('p', 'অনুগ্রহ করে পৃষ্ঠা ও লাইন নম্বরসহ ইমেইল করুন: <a href="mailto:kamalacca@gmail.com">kamalacca@gmail.com</a>। সম্ভব হলে স্ক্রিনশট দিন।', 'Please email the page and line number to <a href="mailto:kamalacca@gmail.com">kamalacca@gmail.com</a>, with a screenshot if you can.') ?></details>
    </div>
  </div>
</section>
</main>

<footer class="footer">
  <span><?= tx('span', 'নূরানী হাফেজী কুরআন · তৈরি করেছেন', 'Hafezi Quran · Made by') ?> <a href="https://kamalahmed.me/"><?= tx('span', 'কামাল আহমেদ', 'Kamal Ahmed') ?></a></span>
  <div class="footer-links"><?= tx('a', 'ডাউনলোড', 'Download', 'href="#download"') ?><?= tx('a', 'রিংক্যাল', 'RingCal', 'href="https://kamalahmed.me/ringcal/"') ?><?= tx('a', 'ইমেইল', 'Email', 'href="mailto:kamalacca@gmail.com"') ?><?= tx('a', 'গোপনীয়তা নীতি', 'Privacy Policy', 'href="/quran/privacy/"') ?><?= tx('a', 'ব্যবহারের শর্তাবলি', 'Terms of Use', 'href="/quran/terms/"') ?></div>
</footer>
</div>

<dialog id="viewer" aria-label="ছবি" data-en-aria="Image">
  <button class="close" type="button" aria-label="বন্ধ করুন" data-en-aria="Close">✕</button>
  <img alt="">
  <p class="cap"></p>
</dialog>
<script src="<?= $js ?>" defer></script>
</body>
</html>
