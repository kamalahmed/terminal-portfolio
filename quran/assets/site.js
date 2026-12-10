/* Hafezi Quran site: language toggle, image viewer, protected download. */
(function () {
  'use strict';
  var root = document.documentElement;
  var loadedAt = Date.now();

  /* ---------- Language ---------- */
  var MSG = {
    bn: { prep: 'ডাউনলোড প্রস্তুত হচ্ছে…', start: 'ডাউনলোড শুরু হয়েছে। শেষ হলে ফাইলটি খুলে Install চাপুন।', fail: 'ডাউনলোড শুরু করা গেল না। পাতাটি রিফ্রেশ করে আবার চেষ্টা করুন।', busy: 'অনেকবার চেষ্টা হয়েছে। কয়েক মিনিট পরে আবার চেষ্টা করুন।', toEn: 'Switch to English', toBn: 'বাংলায় দেখুন' },
    en: { prep: 'Preparing your download…', start: 'Your download has started. When it finishes, open the file and tap Install.', fail: 'The download couldn’t start. Please refresh the page and try again.', busy: 'Too many attempts. Please try again in a few minutes.', toEn: 'Switch to English', toBn: 'বাংলায় দেখুন' }
  };
  function lang() { return root.lang === 'en' ? 'en' : 'bn'; }

  function apply(to) {
    document.querySelectorAll('[data-en]').forEach(function (el) {
      if (el.dataset.bn === undefined) el.dataset.bn = el.innerHTML;
      el.innerHTML = to === 'en' ? el.dataset.en : el.dataset.bn;
    });
    document.querySelectorAll('[data-en-alt]').forEach(function (el) {
      if (el.dataset.bnAlt === undefined) el.dataset.bnAlt = el.alt;
      el.alt = to === 'en' ? el.dataset.enAlt : el.dataset.bnAlt;
    });
    document.querySelectorAll('[data-en-aria]').forEach(function (el) {
      if (el.dataset.bnAria === undefined) el.dataset.bnAria = el.getAttribute('aria-label') || '';
      el.setAttribute('aria-label', to === 'en' ? el.dataset.enAria : el.dataset.bnAria);
    });
    root.lang = to;
    document.title = root.getAttribute(to === 'en' ? 'data-title-en' : 'data-title-bn');
    var status = document.getElementById('dl-status');
    if (status && status.dataset.key) status.textContent = MSG[to][status.dataset.key];
    root.classList.remove('pending-en');
  }

  var saved = null;
  try { saved = localStorage.getItem('hq-lang'); } catch (e) {}
  var q = /[?&]lang=(en|bn)\b/.exec(location.search);
  if (q) { saved = q[1]; try { localStorage.setItem('hq-lang', saved); } catch (e) {} }
  if (saved === 'en') apply('en'); else root.classList.remove('pending-en');

  var btn = document.getElementById('lang');
  if (btn) btn.addEventListener('click', function () {
    var to = lang() === 'en' ? 'bn' : 'en';
    apply(to);
    try { localStorage.setItem('hq-lang', to); } catch (e) {}
  });

  /* ---------- Image viewer ---------- */
  var dlg = document.getElementById('viewer');
  if (dlg && typeof dlg.showModal === 'function') {
    var vImg = dlg.querySelector('img'), vCap = dlg.querySelector('.cap');
    document.addEventListener('click', function (ev) {
      var z = ev.target.closest && ev.target.closest('.zoom');
      if (!z) return;
      var img = z.querySelector('img'), cap = z.parentNode.querySelector('figcaption');
      vImg.src = z.dataset.full; vImg.alt = img.alt;
      vCap.textContent = cap ? cap.textContent : img.alt;
      dlg.showModal();
    });
    dlg.addEventListener('click', function (ev) { if (ev.target === dlg || ev.target.classList.contains('close')) dlg.close(); });
  } else {
    document.querySelectorAll('.zoom').forEach(function (z) { z.style.cursor = 'default'; });
  }

  /* ---------- Protected download ---------- */
  var dl = document.getElementById('dl-btn');
  var status = document.getElementById('dl-status');
  function say(key, err) {
    status.dataset.key = key;
    status.textContent = MSG[lang()][key];
    status.classList.toggle('err', !!err);
  }
  function hex(buf) { return Array.prototype.map.call(new Uint8Array(buf), function (b) { return ('0' + b.toString(16)).slice(-2); }).join(''); }
  async function proof(nonce) {
    var enc = new TextEncoder();
    for (var c = 0; c < 5000000; c++) {
      var h = hex(await crypto.subtle.digest('SHA-256', enc.encode(nonce + ':' + c)));
      if (h.slice(0, 3) === '000') return String(c);
    }
    throw new Error('proof');
  }
  function wait(ms) { return new Promise(function (r) { setTimeout(r, ms); }); }

  if (dl) dl.addEventListener('click', async function (ev) {
    if (!ev.isTrusted || dl.disabled) return;
    dl.disabled = true;
    say('prep');
    try {
      var nonce = document.body.dataset.n;
      var c = await proof(nonce);
      var left = 2600 - (Date.now() - loadedAt);
      if (left > 0) await wait(left);
      var res = await fetch('get/token.php', {
        method: 'POST', credentials: 'same-origin', cache: 'no-store',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-HQ-Request': '1' },
        body: JSON.stringify({ n: nonce, c: c })
      });
      if (res.status === 429) { say('busy', true); return; }
      var data = await res.json();
      if (!data.ok || !data.url) throw new Error(data.error || 'token');
      window.location.href = data.url;
      say('start');
    } catch (e) {
      say('fail', true);
    } finally {
      setTimeout(function () { dl.disabled = false; }, 4000);
    }
  });
})();
