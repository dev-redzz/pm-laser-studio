(function () {
  var doc = document.documentElement;
  var header = document.querySelector('.site-header');
  var toggle = document.querySelector('.menu-toggle');
  var hasDarkTop = !!document.querySelector('.hero, .page-head');

  function onScroll() {
    header.classList.toggle('is-solid', window.scrollY > 40 || !hasDarkTop);
  }
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  function setMenu(open) {
    header.classList.toggle('menu-open', open);
    toggle.setAttribute('aria-expanded', open);
    toggle.textContent = open ? 'Fechar' : 'Menu';
  }
  if (toggle) {
    toggle.addEventListener('click', function () { setMenu(!header.classList.contains('menu-open')); });
    document.querySelectorAll('.main-nav a').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
  }

  document.querySelectorAll('[data-filter]').forEach(function (bar) {
    var target = document.querySelector(bar.getAttribute('data-filter'));
    bar.addEventListener('click', function (ev) {
      var btn = ev.target.closest('button');
      if (!btn || !target) return;
      bar.querySelectorAll('button').forEach(function (b) { b.setAttribute('aria-pressed', b === btn); });
      var v = btn.getAttribute('data-value');
      target.querySelectorAll('[data-cat]').forEach(function (it) {
        it.classList.toggle('is-hidden', v !== '' && it.getAttribute('data-cat') !== v);
      });
    });
  });

  var lb, lbImg, lbCap, list = [], pos = 0;
  var svg = function (d) { return '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="' + d + '"/></svg>'; };
  function build() {
    lb = document.createElement('div');
    lb.className = 'lightbox';
    lb.setAttribute('role', 'dialog');
    lb.setAttribute('aria-modal', 'true');
    lb.innerHTML = '<figure><img alt=""><figcaption></figcaption></figure>' +
      '<button class="lb-btn lb-close" aria-label="Fechar">' + svg('M6 6l12 12M18 6 6 18') + '</button>' +
      '<button class="lb-btn lb-prev" aria-label="Foto anterior">' + svg('m15 5-7 7 7 7') + '</button>' +
      '<button class="lb-btn lb-next" aria-label="Próxima foto">' + svg('m9 5 7 7-7 7') + '</button>';
    document.body.appendChild(lb);
    lbImg = lb.querySelector('img');
    lbCap = lb.querySelector('figcaption');
    lb.querySelector('.lb-close').onclick = close;
    lb.querySelector('.lb-prev').onclick = function () { show(pos - 1); };
    lb.querySelector('.lb-next').onclick = function () { show(pos + 1); };
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
    document.addEventListener('keydown', function (e) {
      if (!lb.classList.contains('is-open')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') show(pos - 1);
      if (e.key === 'ArrowRight') show(pos + 1);
    });
  }
  function show(i) {
    pos = (i + list.length) % list.length;
    lbImg.src = list[pos].src;
    lbImg.alt = list[pos].cap || '';
    lbCap.textContent = list[pos].cap || '';
    lb.querySelector('.lb-prev').hidden = lb.querySelector('.lb-next').hidden = list.length < 2;
  }
  function close() { lb.classList.remove('is-open'); doc.style.overflow = ''; }
  document.addEventListener('click', function (e) {
    var a = e.target.closest('[data-lightbox]');
    if (!a) return;
    e.preventDefault();
    if (!lb) build();
    var all = Array.prototype.filter.call(document.querySelectorAll('[data-lightbox]'), function (x) { return !x.closest('.is-hidden'); });
    list = all.map(function (x) { return { src: x.href, cap: x.dataset.caption }; });
    show(all.indexOf(a));
    lb.classList.add('is-open');
    doc.style.overflow = 'hidden';
    lb.querySelector('.lb-close').focus();
  });

  document.querySelectorAll('.file input').forEach(function (inp) {
    inp.addEventListener('change', function () {
      if (!inp.files.length) return;
      inp.parentElement.querySelector('[data-file-label]').textContent = inp.files[0].name;
      inp.parentElement.classList.add('has-file');
    });
  });

  document.querySelectorAll('[data-mask="phone"]').forEach(function (inp) {
    inp.addEventListener('input', function () {
      var d = inp.value.replace(/\D/g, '').slice(0, 11), out = d;
      if (d.length > 2) out = '(' + d.slice(0, 2) + ') ' + d.slice(2);
      if (d.length > 7) out = '(' + d.slice(0, 2) + ') ' + d.slice(2, d.length - 4) + '-' + d.slice(-4);
      inp.value = out;
    });
  });
})();
