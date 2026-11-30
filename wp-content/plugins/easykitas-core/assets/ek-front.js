/* EasyKitas front-end: lead form (AJAX) + Visa Finder. Vanilla JS, no dependencies. */
(function () {
  'use strict';

  /* ---------- Lead form ---------- */
  document.querySelectorAll('form.ek-form').forEach(function (form) {
    var msg = form.querySelector('.ek-form-msg');
    var btn = form.querySelector('button[type=submit]');
    form.querySelector('input[name=page]').value = location.href;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!form.reportValidity()) return;
      btn.disabled = true;
      msg.className = 'ek-form-msg';
      msg.textContent = '…';
      fetch(form.dataset.ajax, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          if (j && j.success) {
            msg.classList.add('ok');
            msg.innerHTML = '';
            msg.appendChild(document.createTextNode(j.data.msg + ' '));
            if (j.data.wa) {
              var a = document.createElement('a');
              a.href = j.data.wa; a.target = '_blank'; a.rel = 'noopener';
              a.textContent = 'WhatsApp →';
              msg.appendChild(a);
            }
            form.reset();
            if (window.dataLayer) window.dataLayer.push({ event: 'ek_lead_submitted' });
          } else {
            msg.classList.add('err');
            msg.textContent = (j && j.data && j.data.msg) || 'Error';
            btn.disabled = false;
          }
        })
        .catch(function () {
          msg.classList.add('err');
          msg.textContent = 'Network error. Please try again or WhatsApp us.';
          btn.disabled = false;
        });
    });
  });

  /* ---------- Visa Finder ---------- */
  document.querySelectorAll('.ek-finder').forEach(function (box) {
    var map = {};
    try { map = JSON.parse(box.dataset.map); } catch (e) { return; }
    var out = box.querySelector('.ek-finder-out');
    var chips = box.querySelectorAll('.ek-chip');
    function el(tag, cls, txt) {
      var n = document.createElement(tag);
      if (cls) n.className = cls;
      if (txt) n.textContent = txt;
      return n;
    }
    chips.forEach(function (c) {
      c.addEventListener('click', function () {
        chips.forEach(function (x) { x.classList.remove('on'); x.setAttribute('aria-pressed', 'false'); });
        c.classList.add('on'); c.setAttribute('aria-pressed', 'true');
        var m = map[c.dataset.k];
        out.innerHTML = '';
        if (!m) return;
        var grid = el('div', 'ek-finder-grid');
        m.items.forEach(function (it, i) {
          var a = el('a', 'ek-finder-card' + (i === 0 ? ' best' : ''));
          a.href = it.u;
          a.appendChild(el('strong', '', it.n));
          a.appendChild(el('span', '', it.s));
          grid.appendChild(a);
        });
        out.appendChild(grid);
        var cta = el('a', 'ek-btn ek-btn-primary', box.dataset.cta);
        cta.href = box.dataset.ctaUrl;
        out.appendChild(cta);
      });
    });
  });
})();
