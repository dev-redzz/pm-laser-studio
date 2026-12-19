(function () {
  var doc = document.documentElement;
  doc.classList.remove('no-js');
  var header = document.querySelector('.site-header');
  var toggle = document.querySelector('.menu-toggle');

  function onScroll() {
    if (header) header.classList.toggle('is-solid', window.scrollY > 30 || !document.querySelector('.hero, .page-hero'));
  }
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  if (toggle) {
    toggle.addEventListener('click', function () {
      var open = header.classList.toggle('menu-open');
      toggle.setAttribute('aria-expanded', open);
      toggle.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
    });
    document.querySelectorAll('.main-nav a').forEach(function (a) {
      a.addEventListener('click', function () { header.classList.remove('menu-open'); toggle.setAttribute('aria-expanded', false); });
    });
  }

  var items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    items.forEach(function (el, i) {
      if (!el.style.transitionDelay && el.parentElement && el.parentElement.children.length > 1) {
        var idx = Array.prototype.indexOf.call(el.parentElement.children, el);
        el.style.transitionDelay = Math.min(idx, 6) * 70 + 'ms';
      }
      if (el.getBoundingClientRect().top < window.innerHeight) requestAnimationFrame(function () { el.classList.add('is-in'); });
      else io.observe(el);
    });
  } else {
    items.forEach(function (el) { el.classList.add('is-in'); });
  }

  document.querySelectorAll('[data-filter]').forEach(function (bar) {
    var target = document.querySelector(bar.getAttribute('data-filter'));
    bar.addEventListener('click', function (ev) {
      var btn = ev.target.closest('.chip');
      if (!btn || !target) return;
      bar.querySelectorAll('.chip').forEach(function (c) { c.classList.toggle('is-active', c === btn); });
      var v = btn.getAttribute('data-value');
      target.querySelectorAll('[data-cat]').forEach(function (it) {
        it.classList.toggle('is-hidden', v !== '' && it.getAttribute('data-cat') !== v);
      });
    });
  });

  var mainImg = document.getElementById('detail-main-img');
  document.querySelectorAll('.thumb').forEach(function (t) {
    t.addEventListener('click', function () {
      document.querySelectorAll('.thumb').forEach(function (x) { x.classList.toggle('is-active', x === t); });
      mainImg.src = t.dataset.src;
      mainImg.closest('a').href = t.dataset.src;
    });
  });

  var lb, lbImg, lbCap, list = [], pos = 0;
  function buildLightbox() {
    lb = document.createElement('div');
    lb.className = 'lightbox';
    lb.setAttribute('role', 'dialog');
    lb.setAttribute('aria-modal', 'true');
    lb.innerHTML = '<figure><img alt=""><figcaption></figcaption></figure>' +
      '<button class="lb-btn lb-close" aria-label="Fechar"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 6l12 12M18 6 6 18"/></svg></button>' +
      '<button class="lb-btn lb-prev" aria-label="Anterior"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m15 5-7 7 7 7"/></svg></button>' +
      '<button class="lb-btn lb-next" aria-label="Próxima"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m9 5 7 7-7 7"/></svg></button>';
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
    var multi = list.length > 1;
    lb.querySelector('.lb-prev').hidden = !multi;
    lb.querySelector('.lb-next').hidden = !multi;
  }
  function close() { lb.classList.remove('is-open'); doc.style.overflow = ''; }

  document.addEventListener('click', function (e) {
    var a = e.target.closest('[data-lightbox]');
    if (!a) return;
    e.preventDefault();
    if (!lb) buildLightbox();
    if (a.dataset.group === 'produto') {
      var thumbs = document.querySelectorAll('.thumb');
      list = thumbs.length ? Array.prototype.map.call(thumbs, function (t) { return { src: t.dataset.src, cap: a.dataset.caption }; }) : [{ src: a.href, cap: a.dataset.caption }];
      pos = Math.max(0, list.findIndex(function (x) { return a.href.indexOf(x.src) !== -1; }));
    } else {
      var all = Array.prototype.filter.call(document.querySelectorAll('[data-lightbox]:not([data-group])'), function (x) { return !x.classList.contains('is-hidden'); });
      list = all.map(function (x) { return { src: x.href, cap: x.dataset.caption }; });
      pos = all.indexOf(a);
    }
    show(pos);
    lb.classList.add('is-open');
    doc.style.overflow = 'hidden';
  });

  document.querySelectorAll('.file-drop input').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var label = inp.parentElement.querySelector('[data-file-label]');
      if (inp.files.length) { label.textContent = inp.files[0].name; inp.parentElement.classList.add('has-file'); }
    });
  });

  document.querySelectorAll('[data-mask="phone"]').forEach(function (inp) {
    inp.addEventListener('input', function () {
      var d = inp.value.replace(/\D/g, '').slice(0, 11);
      var out = d;
      if (d.length > 2) out = '(' + d.slice(0, 2) + ') ' + d.slice(2);
      if (d.length > 7) out = '(' + d.slice(0, 2) + ') ' + d.slice(2, d.length - 4) + '-' + d.slice(-4);
      inp.value = out;
    });
  });
})();
