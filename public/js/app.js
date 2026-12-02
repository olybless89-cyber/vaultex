// Vaultex front-end helpers
(function () {
  // FAQ accordion
  document.querySelectorAll('.faq-q').forEach(function (b) {
    b.addEventListener('click', function () {
      var item = b.closest('.faq-item');
      var open = item.classList.contains('open');
      document.querySelectorAll('.faq-item.open').forEach(function (i) { i.classList.remove('open'); });
      if (!open) item.classList.add('open');
    });
  });

  // sidebar toggle (dashboard)
  var tgl = document.querySelector('[data-sidebar-toggle]');
  if (tgl) tgl.addEventListener('click', function () {
    document.querySelector('.sidebar').classList.toggle('open');
  });

  // 6-digit passcode auto-advance
  var pcs = document.querySelectorAll('.passcode-grid input');
  if (pcs.length) {
    pcs.forEach(function (inp, i) {
      inp.addEventListener('input', function () {
        inp.value = inp.value.replace(/\D/g, '').slice(0, 1);
        if (inp.value && pcs[i + 1]) pcs[i + 1].focus();
        var hidden = document.getElementById('passcode-value');
        if (hidden) hidden.value = Array.from(pcs).map(function (x) { return x.value; }).join('');
      });
      inp.addEventListener('keydown', function (e) {
        if (e.key === 'Backspace' && !inp.value && pcs[i - 1]) pcs[i - 1].focus();
      });
    });
  }

  // copy buttons
  document.querySelectorAll('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var t = btn.getAttribute('data-copy');
      navigator.clipboard && navigator.clipboard.writeText(t);
      var old = btn.innerHTML; btn.innerHTML = '<i class="bx bx-check"></i> Copied';
      setTimeout(function () { btn.innerHTML = old; }, 1500);
    });
  });

  // live price refresh on pages that opt in (elements with data-price="SYM")
  function refreshPrices() {
    var nodes = document.querySelectorAll('[data-price]');
    if (!nodes.length) return;
    fetch('/api/prices').then(function (r) { return r.json(); }).then(function (data) {
      document.querySelectorAll('[data-price]').forEach(function (n) {
        var sym = n.getAttribute('data-price');
        if (data[sym]) n.textContent = '$' + Number(data[sym].usd).toLocaleString(undefined, { maximumFractionDigits: data[sym].usd < 1 ? 4 : 2 });
      });
      document.querySelectorAll('[data-change]').forEach(function (n) {
        var sym = n.getAttribute('data-change');
        if (data[sym]) {
          var c = Number(data[sym].change);
          n.textContent = (c >= 0 ? '+' : '') + c.toFixed(2) + '%';
          n.classList.toggle('up', c >= 0); n.classList.toggle('down', c < 0);
        }
      });
    }).catch(function () {});
  }
  if (document.querySelector('[data-price]')) { setInterval(refreshPrices, 30000); }
})();
