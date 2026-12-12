/* EasyKitas - kalkulator biaya. Data harga datang dari server (#ek-calc-data). */
(function () {
	'use strict';
	var root = document.getElementById('ek-calc');
	var raw = document.getElementById('ek-calc-data');
	if (!root || !raw) { return; }
	var D;
	try { D = JSON.parse(raw.textContent); } catch (e) { return; }
	var T = D.t;
	var byId = {};
	D.cats.forEach(function (c) { c.items.forEach(function (it) { byId[it.id] = it; }); });

	function idr(n) { return 'Rp ' + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
	function h(tag, attrs, kids) {
		var el = document.createElement(tag);
		Object.keys(attrs || {}).forEach(function (k) {
			if (k === 'text') { el.textContent = attrs[k]; }
			else if (k === 'class') { el.className = attrs[k]; }
			else { el.setAttribute(k, attrs[k]); }
		});
		(kids || []).forEach(function (c) { if (c) { el.appendChild(c); } });
		return el;
	}

	var lines = [];
	var seq = 0;
	function newLine() { return { key: ++seq, id: 0, speed: 'regular', qty: 1 }; }
	function price(l) {
		var it = byId[l.id];
		if (!it) { return 0; }
		var p = l.speed === 'express' && it.e ? it.e : it.r;
		return p * (l.qty > 0 ? l.qty : 0);
	}

	var list = h('div', { 'class': 'ek-calc-lines' });
	var sum = h('div', { 'class': 'ek-calc-sum', 'aria-live': 'polite' });
	var addBtn = h('button', { 'type': 'button', 'class': 'ek-btn ek-btn-ghost ek-calc-add', text: '+ ' + T.add });
	root.appendChild(list);
	root.appendChild(addBtn);
	root.appendChild(sum);

	function selectFor(l) {
		var s = h('select', { 'class': 'ek-calc-sel', 'aria-label': T.service });
		s.appendChild(h('option', { value: '0', text: T.choose }));
		D.cats.forEach(function (c) {
			var g = h('optgroup', { label: c.name });
			c.items.forEach(function (it) {
				var o = h('option', { value: String(it.id), text: it.n });
				if (it.id === l.id) { o.selected = true; }
				g.appendChild(o);
			});
			s.appendChild(g);
		});
		s.addEventListener('change', function () {
			l.id = parseInt(s.value, 10) || 0;
			var it = byId[l.id];
			if (!it || !it.e) { l.speed = 'regular'; }
			if (it && it.u === 0) { /* orang */ }
			render();
		});
		return s;
	}

	function speedFor(l) {
		var it = byId[l.id];
		var wrap = h('div', { 'class': 'ek-calc-speed', role: 'radiogroup', 'aria-label': T.speed });
		['regular', 'express'].forEach(function (sp) {
			var avail = sp === 'regular' || (it && it.e);
			var b = h('button', {
				type: 'button',
				role: 'radio',
				'aria-checked': l.speed === sp ? 'true' : 'false',
				'class': 'ek-sp' + (l.speed === sp ? ' on' : ''),
				text: T[sp]
			});
			if (!it) { b.disabled = true; }
			else if (!avail) { b.disabled = true; b.title = T.notAvail; }
			b.addEventListener('click', function () { l.speed = sp; render(); });
			wrap.appendChild(b);
		});
		return wrap;
	}

	function lineEl(l, idx) {
		var it = byId[l.id];
		var qty = h('input', { type: 'number', min: '1', max: '99', inputmode: 'numeric', value: String(l.qty), 'class': 'ek-calc-qty', 'aria-label': it && it.u ? T.qtyPage : T.qty });
		qty.addEventListener('input', function () {
			var v = parseInt(qty.value, 10);
			l.qty = v > 0 ? Math.min(v, 99) : 0;
			updateTotals();
		});
		qty.addEventListener('blur', function () { if (!(l.qty > 0)) { l.qty = 1; render(); } });
		var tot = h('div', { 'class': 'ek-calc-line-total', 'data-total': String(l.key), text: it ? idr(price(l)) : '-' });
		var rm = h('button', { type: 'button', 'class': 'ek-calc-rm', 'aria-label': T.remove, text: '×' });
		rm.addEventListener('click', function () {
			lines = lines.filter(function (x) { return x !== l; });
			if (!lines.length) { lines.push(newLine()); }
			render();
		});
		if (lines.length === 1) { rm.style.visibility = 'hidden'; }
		return h('div', { 'class': 'ek-calc-line' }, [
			h('div', { 'class': 'ek-calc-c1' }, [selectFor(l)]),
			h('div', { 'class': 'ek-calc-c2' }, [speedFor(l)]),
			h('label', { 'class': 'ek-calc-c3' }, [h('span', { text: it && it.u ? T.qtyPage : T.qty }), qty]),
			tot,
			rm
		]);
	}

	function waText(total) {
		var out = [T.msgHead];
		lines.forEach(function (l) {
			var it = byId[l.id];
			if (!it) { return; }
			out.push('- ' + it.n + ' (' + (l.speed === 'express' && it.e ? T.express : T.regular) + ') x' + l.qty + ' = ' + idr(price(l)));
		});
		out.push(T.msgTotal + ': ' + idr(total));
		return out.join('\n');
	}

	function updateTotals() {
		var total = 0, n = 0;
		lines.forEach(function (l) {
			var it = byId[l.id];
			var t = price(l);
			if (it) { total += t; n++; }
			var el = root.querySelector('[data-total="' + l.key + '"]');
			if (el) { el.textContent = it ? idr(t) : '-'; }
		});
		sum.textContent = '';
		if (!n) {
			sum.appendChild(h('p', { 'class': 'ek-calc-empty', text: T.empty }));
			return;
		}
		sum.appendChild(h('div', { 'class': 'ek-calc-total' }, [h('span', { text: T.total }), h('b', { text: idr(total) })]));
		sum.appendChild(h('p', { 'class': 'ek-fine', text: T.eta }));
		var href = D.wa ? ('https://wa.me/' + D.wa + '?text=' + encodeURIComponent(waText(total))) : D.contact;
		sum.appendChild(h('p', { 'class': 'ek-calc-cta' }, [
			h('a', { 'class': 'ek-btn ek-btn-primary', href: href, rel: 'noopener', target: D.wa ? '_blank' : '_self', text: D.wa ? T.waBtn : T.quoteBtn }),
			D.wa ? h('a', { 'class': 'ek-btn ek-btn-ghost', href: D.contact, text: T.quoteBtn }) : null
		]));
	}

	function render() {
		list.textContent = '';
		lines.forEach(function (l, i) { list.appendChild(lineEl(l, i)); });
		updateTotals();
	}

	addBtn.addEventListener('click', function () {
		if (lines.length < 12) { lines.push(newLine()); render(); }
	});

	lines.push(newLine());
	render();
}());
