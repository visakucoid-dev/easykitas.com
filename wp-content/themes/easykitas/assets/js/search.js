/* Pencarian beranda EasyKitas: semua visa, izin tinggal & layanan. Tanpa dependensi, tanpa innerHTML. */
(function () {
	'use strict';
	var dataEl = document.getElementById('ek-search-data');
	var input = document.getElementById('ek-q');
	if (!dataEl || !input) { return; }

	var D;
	try { D = JSON.parse(dataEl.textContent); } catch (e) { return; }
	var items = D.items || [], cfg = D.cfg || {}, T = cfg.i || {};

	var panel = document.getElementById('ek-panel');
	var list = document.getElementById('ek-results');
	var tabs = document.getElementById('ek-tabs');
	var count = document.getElementById('ek-count');
	var more = document.getElementById('ek-more');
	var none = document.getElementById('ek-none');
	var chips = document.getElementById('ek-chips');
	var clearBtn = document.getElementById('ek-qx');

	var PAGE = 8, shown = PAGE, tab = 'all', active = -1, results = [], lastQ = '';

	/* kata yang dianggap sepadan (EN / ID / kode) */
	var GROUPS = [
		['tourist', 'tourism', 'turis', 'wisata', 'holiday', 'liburan', 'vacation', 'travel', 'plesir'],
		['work', 'working', 'kerja', 'job', 'employee', 'employment', 'pekerja', 'karyawan', 'tka', 'expat', 'expatriate', 'worker'],
		['investor', 'invest', 'investment', 'investasi', 'penanam', 'modal', 'shareholder', 'saham', 'pma'],
		['family', 'keluarga', 'spouse', 'istri', 'suami', 'wife', 'husband', 'menikah', 'marriage', 'marry', 'wed', 'wedding', 'kawin', 'perkawinan', 'pernikahan', 'nikah', 'married', 'child', 'children', 'anak', 'parent', 'parents', 'orang tua', 'reunification'],
		['retire', 'retired', 'retirement', 'pensiun', 'pensiunan', 'lansia', 'senior', 'silver'],
		['student', 'pelajar', 'mahasiswa', 'study', 'studying', 'sekolah', 'school', 'university', 'kuliah', 'campus'],
		['nomad', 'remote', 'digital', 'freelance', 'freelancer'],
		['extend', 'extension', 'renew', 'renewal', 'perpanjang', 'perpanjangan', 'prolong'],
		['permanent', 'tetap', 'kitap', 'itap'],
		['business', 'bisnis', 'meeting', 'rapat', 'usaha'],
		['company', 'perusahaan', 'pt', 'cv', 'yayasan', 'foundation', 'firma', 'setup', 'pendirian', 'establish'],
		['medical', 'medis', 'kesehatan', 'berobat', 'hospital', 'rumah sakit'],
		['journalist', 'journalism', 'jurnalis', 'pers', 'wartawan', 'press', 'media'],
		['exit', 'keluar', 'reentry', 're entry', 'merp', 'erp', 'epo'],
		['police', 'polisi', 'skck', 'stm'],
		['translation', 'translate', 'terjemahan', 'penerjemah', 'legalisasi', 'legalization', 'apostille'],
		['china', 'tiongkok', 'chinese'],
		['sponsor', 'penjamin'],
		['golden', 'emas'],
		['arrival', 'voa', 'evoa', 'kedatangan'],
		['citizen', 'citizenship', 'wni', 'kewarganegaraan', 'naturalization', 'naturalisasi', 'pewarganegaraan'],
		['research', 'peneliti', 'penelitian', 'researcher', 'training', 'pelatihan', 'religious', 'rohaniawan', 'magang', 'internship'],
		['property', 'properti', 'rumah', 'apartment', 'apartemen', 'tanah', 'land']
	];
	var SYN = {};
	GROUPS.forEach(function (g) { g.forEach(function (w) { (SYN[w] = SYN[w] || []).push(g); }); });

	var STOP = ['the','a','an','in','on','at','by','with','from','for','to','of','and','or','my','me','i','need','want','get','how','do','is','visa','permit','indonesia','indonesian','di','ke','untuk','yang','dan','atau','saya','ingin','mau','butuh','dengan','izin'];
	function tokens(q) {
		var all = norm(q).split(' ').filter(Boolean);
		var kept = all.filter(function (t) { return STOP.indexOf(t) < 0; });
		return kept.length ? kept : all;
	}

	function norm(s) {
		s = String(s || '').toLowerCase();
		if (s.normalize) { s = s.normalize('NFD').replace(/[̀-ͯ]/g, ''); }
		return s.replace(/[^a-z0-9]+/g, ' ').replace(/\s+/g, ' ').trim();
	}

	/* siapkan teks pencarian sekali */
	items.forEach(function (it) {
		it._n = ' ' + norm(it.n) + ' ';
		it._c = norm(it.code || '');
		it._k = ' ' + norm((it.k || '') + ' ' + (it.c || '')) + ' ';
		it._d = ' ' + norm(it.d || '') + ' ';
	});

	function expand(tok) {
		var out = [tok];
		(SYN[tok] || []).forEach(function (g) { g.forEach(function (w) { var n = norm(w); if (n && out.indexOf(n) < 0) { out.push(n); } }); });
		return out;
	}

	function scoreItem(it, toks, q) {
		var total = 0, matched = 0, i, j, t, alts, best, a;
		for (i = 0; i < toks.length; i++) {
			t = toks[i];
			alts = expand(t);
			best = 0;
			for (j = 0; j < alts.length; j++) {
				a = alts[j];
				var w = j === 0 ? 1 : 0.55; /* sinonim bernilai lebih kecil */
				var s = 0;
				var isCode = /^[a-z][0-9]{1,2}[a-z]?$/.test(a); /* mis. c1, d1, e23, c22a: cocokkan sebagai kata utuh */
				if (it._c && it._c === a) { s = 100; }
				else if (it._c && it._c.indexOf(a) === 0 && a.length > 2) { s = 60; }
				else if (it._n.indexOf(' ' + a + ' ') > -1) { s = 34; }
				else if (it._k.indexOf(' ' + a + ' ') > -1) { s = 14; }
				else if (isCode) { s = 0; }
				else if (it._n.indexOf(' ' + a) > -1) { s = 24; }
				else if (it._n.indexOf(a) > -1 && a.length > 2) { s = 13; }
				else if (it._k.indexOf(' ' + a) > -1) { s = 10; }
				else if (it._k.indexOf(a) > -1 && a.length > 3) { s = 6; }
				else if (it._d.indexOf(' ' + a) > -1) { s = 5; }
				else if (it._d.indexOf(a) > -1 && a.length > 3) { s = 2; }
				s *= w;
				if (s > best) { best = s; }
			}
			if (best > 0) { matched++; total += best; }
		}
		if (!matched) { return null; }
		var full = matched === toks.length;
		if (full && it._n.indexOf(' ' + q) > -1) { total += 25; }
		if (it.t === 'svc') { total += 12; } else if (it.t === 'visa') { total += 5; }
		if (!full) { total = total * 0.4; } /* cocok sebagian */
		return { s: total, full: full };
	}

	function search(q) {
		var toks = tokens(q);
		if (!toks.length) { return []; }
		var nq = toks.join(' '), full = [], part = [];
		items.forEach(function (it, idx) {
			var r = scoreItem(it, toks, nq);
			if (!r) { return; }
			(r.full ? full : part).push({ it: it, s: r.s, i: idx });
		});
		var cmp = function (a, b) { return b.s - a.s || a.i - b.i; };
		full.sort(cmp); part.sort(cmp);
		/* bila yang cocok penuh sedikit, tambahkan yang cocok sebagian (lebih rendah) */
		return full.length < 6 ? full.concat(part.slice(0, 24)) : full;
	}

	function el(tag, cls, text) {
		var e = document.createElement(tag);
		if (cls) { e.className = cls; }
		if (text != null) { e.textContent = text; }
		return e;
	}

	function highlight(parent, text, toks) {
		var re = null;
		var ws = toks.filter(function (t) { return t.length > 1; }).map(function (t) { return t.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'); });
		if (ws.length) { try { re = new RegExp('(' + ws.join('|') + ')', 'ig'); } catch (e) { re = null; } }
		if (!re) { parent.appendChild(document.createTextNode(text)); return; }
		var last = 0, m;
		while ((m = re.exec(text)) !== null) {
			if (m.index > last) { parent.appendChild(document.createTextNode(text.slice(last, m.index))); }
			parent.appendChild(el('mark', null, m[0]));
			last = m.index + m[0].length;
			if (m[0].length === 0) { re.lastIndex++; }
		}
		if (last < text.length) { parent.appendChild(document.createTextNode(text.slice(last))); }
	}

	function typeLabel(t) { return t === 'svc' ? T.tsvc : (t === 'guide' ? T.tguide : T.tvisa); }

	function render() {
		var q = input.value;
		var toks = tokens(q);
		clearBtn.hidden = !q;
		if (!toks.length) {
			panel.hidden = true; chips.hidden = false;
			input.setAttribute('aria-expanded', 'false');
			return;
		}
		chips.hidden = true;
		panel.hidden = false;
		input.setAttribute('aria-expanded', 'true');

		var all = search(q);
		var counts = { all: all.length, svc: 0, visa: 0, guide: 0 };
		all.forEach(function (r) { counts[r.it.t]++; });
		if (tab !== 'all' && !counts[tab]) { tab = 'all'; }
		results = tab === 'all' ? all : all.filter(function (r) { return r.it.t === tab; });
		if (lastQ !== q) { shown = PAGE; active = -1; lastQ = q; }

		/* tab */
		while (tabs.firstChild) { tabs.removeChild(tabs.firstChild); }
		['all', 'svc', 'visa', 'guide'].forEach(function (k) {
			if (k !== 'all' && !counts[k]) { return; }
			var b = el('button', 'ek-tab' + (tab === k ? ' on' : ''));
			b.type = 'button'; b.setAttribute('role', 'tab'); b.setAttribute('aria-selected', tab === k ? 'true' : 'false');
			b.appendChild(document.createTextNode(T[k] + ' '));
			b.appendChild(el('b', null, String(counts[k])));
			b.addEventListener('click', function () { tab = k; shown = PAGE; active = -1; render(); });
			tabs.appendChild(b);
		});

		count.textContent = all.length ? (all.length + ' ' + (all.length === 1 ? T.result : T.results)) : '';

		/* hasil */
		while (list.firstChild) { list.removeChild(list.firstChild); }
		results.slice(0, shown).forEach(function (r, n) {
			var it = r.it;
			var li = el('li', 'ek-res'); li.setAttribute('role', 'presentation');
			var a = el('a', 'ek-res-a' + (n === active ? ' on' : '')); a.href = it.u; a.id = 'ek-opt-' + n; a.setAttribute('role', 'option'); a.setAttribute('aria-selected', n === active ? 'true' : 'false');
			var badge = el('span', 'ek-res-badge ek-res-' + it.t, it.code ? it.code : typeLabel(it.t));
			var body = el('span', 'ek-res-body');
			var title = el('span', 'ek-res-t'); highlight(title, it.n, toks);
			body.appendChild(title);
			if (it.d) { var d = el('span', 'ek-res-d'); d.textContent = it.d.length > 150 ? it.d.slice(0, 148) + '…' : it.d; body.appendChild(d); }
			var meta = el('span', 'ek-res-m', (it.code ? typeLabel(it.t) + ' · ' : '') + (it.c || ''));
			body.appendChild(meta);
			a.appendChild(badge); a.appendChild(body);
			if (it.p) { var p = el('span', 'ek-res-p'); p.appendChild(el('small', null, T.from)); p.appendChild(document.createTextNode(' ' + it.p)); a.appendChild(p); }
			a.appendChild(el('span', 'ek-res-go', '→'));
			li.appendChild(a); list.appendChild(li);
		});

		if (results.length > shown) { more.hidden = false; more.textContent = T.more + ' (' + (results.length - shown) + ')'; } else { more.hidden = true; }
		if (!results.length) { none.hidden = false; none.firstElementChild.textContent = T.none; } else { none.hidden = true; }
		if (active > -1) { input.setAttribute('aria-activedescendant', 'ek-opt-' + active); } else { input.removeAttribute('aria-activedescendant'); }
	}

	function setActive(n) {
		var max = Math.min(results.length, shown) - 1;
		if (max < 0) { return; }
		active = n < 0 ? max : (n > max ? 0 : n);
		render();
		var a = document.getElementById('ek-opt-' + active);
		if (a && a.scrollIntoView) { a.scrollIntoView({ block: 'nearest' }); }
	}

	input.addEventListener('input', function () { render(); });
	input.addEventListener('keydown', function (e) {
		if (e.key === 'ArrowDown') { e.preventDefault(); setActive(active + 1); }
		else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(active - 1); }
		else if (e.key === 'Enter') {
			var n = active > -1 ? active : 0, a = document.getElementById('ek-opt-' + n);
			if (a) { e.preventDefault(); window.location.href = a.href; }
		} else if (e.key === 'Escape') { input.value = ''; active = -1; render(); }
	});
	clearBtn.addEventListener('click', function () { input.value = ''; active = -1; render(); input.focus(); });
	more.addEventListener('click', function () { shown += 10; render(); });
	chips.addEventListener('click', function (e) {
		var b = e.target.closest ? e.target.closest('.ek-chip') : null;
		if (!b) { return; }
		input.value = b.getAttribute('data-q'); tab = 'all'; render(); input.focus();
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === '/' && !/^(INPUT|TEXTAREA|SELECT)$/.test((document.activeElement || {}).tagName || '') && !e.ctrlKey && !e.metaKey && !e.altKey) {
			e.preventDefault(); input.focus();
			var s = document.getElementById('cari'); if (s && s.scrollIntoView) { s.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
		}
	});
	render();
})();
