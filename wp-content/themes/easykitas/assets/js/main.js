/* EasyKitas theme JS: mobile nav, mega menu toggle, services filter. Vanilla, ~1 KB. */
(function () {
  'use strict';

  var burger = document.querySelector('.ek-burger');
  var nav = document.getElementById('ek-nav');
  if (burger && nav) {
    burger.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Mega menu: tap to toggle on touch / small screens.
  var mega = document.querySelector('.has-mega > a');
  if (mega) {
    mega.addEventListener('click', function (e) {
      if (window.matchMedia('(max-width: 860px)').matches) {
        e.preventDefault();
        mega.parentElement.classList.toggle('open');
      }
    });
  }

  // Esc closes menus.
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    if (nav) nav.classList.remove('open');
    if (burger) burger.setAttribute('aria-expanded', 'false');
    var m = document.querySelector('.has-mega.open');
    if (m) m.classList.remove('open');
  });

  // Services page live filter.
  var f = document.getElementById('ek-svc-filter');
  if (f) {
    var cards = document.querySelectorAll('.ek-svc[data-q]');
    var secs = document.querySelectorAll('.ek-cat-sec');
    f.addEventListener('input', function () {
      var q = f.value.trim().toLowerCase();
      cards.forEach(function (c) {
        c.style.display = !q || c.dataset.q.indexOf(q) > -1 ? '' : 'none';
      });
      secs.forEach(function (s) {
        var any = s.querySelectorAll('.ek-svc:not([style*="none"])').length;
        s.style.display = any ? '' : 'none';
      });
    });
  }
})();
