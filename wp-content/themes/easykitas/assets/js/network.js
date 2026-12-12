/* EasyKitas: seksi animasi "jaringan" (#jaringan) - adaptasi dari animasi Visaku (kode milik pemilik yang sama).
   Adegan 3D (Three.js, dimuat malas saat seksi mendekati layar): orang dari berbagai arah (sebagian berkoper) berjalan,
   sebagian mampir ke lapak, lalu berkumpul di platform dan berubah warna brand; batang grafik naik; perahu, pesawat, awan.
   Menghormati prefers-reduced-motion; berhenti saat tidak terlihat. */
(function () {
	'use strict';
	var sec = document.getElementById('jaringan');
	if (!sec) return;
	var stage = document.getElementById('ek-net-stage'),
		cvE = document.getElementById('ek-net-enso'),
		cv3 = document.getElementById('ek-net-3d'),
		reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

	function seeded(s) { return function () { s |= 0; s = s + 0x6D2B79F5 | 0; var t = Math.imul(s ^ s >>> 15, 1 | s); t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t; return ((t ^ t >>> 14) >>> 0) / 4294967296; }; }
	function hash(n) { var s = Math.sin(n * 127.1 + 311.7) * 43758.5453; return s - Math.floor(s); }
	function vnoise(x) { var i = Math.floor(x), f = x - i, u = f * f * (3 - 2 * f); return hash(i) + (hash(i + 1) - hash(i)) * u; }

	/* ---------- ensō ---------- */
	var enso = (function () {
		if (!cvE) return { play: function () {} }; // lingkaran kuas dibuang; kode dipertahankan bila ingin dipakai lagi
		var ctx = cvE.getContext('2d'), N = 84, rnd = seeded(31), A0 = -2.05, SW = Math.PI * 2 * .92, hairs = [], S = 0, raf = 0, run = 0, i;
		for (i = 0; i < N; i++) {
			var o = i / (N - 1) - .5;
			hairs.push({ o: o, from: Math.pow(Math.abs(o) * 2, 2.3) * .04 + rnd() * .006, dry: .36 + rnd() * .5 + (o > 0 ? .08 : 0), ph: rnd() * 200, fq: 4 + rnd() * 13, a: .76 + rnd() * .24, w: .7 + rnd() * 1.25, streak: rnd() < .4, to: .92 + rnd() * .08 });
		}
		function rad(t) { return 1 + .028 * Math.sin(6.1 * t + .9) + .013 * Math.sin(17 * t + 2.1) + (t > .88 ? (t - .88) * .3 : 0); }
		function thick(t) { return (t < .08 ? 1.45 - (t / .08) * .45 : 1) * (.92 + .08 * Math.sin(4.2 * t + 1.3)) * (t > .5 ? 1 - Math.pow((t - .5) / .5, 1.4) * .82 : 1); }
		function inkAt(h, t) {
			if (t < h.from || t > h.to) return 0;
			if (h.streak && t > .1 && vnoise(t * h.fq * 5 + h.ph * 3) > .78) return 0;
			if (t < h.dry) return 1;
			return vnoise(t * h.fq * 9 + h.ph) > (t - h.dry) / (1 - h.dry) * .95 ? 1 : 0;
		}
		function pt(h, t) { var r = S * .41 * rad(t) + h.o * S * .105 * thick(t), a = A0 + SW * t; return [S / 2 + Math.cos(a) * r * 1.01, S / 2 + Math.sin(a) * r * .975]; }
		function stroke(f, t1) {
			ctx.strokeStyle = '#0F1B2D'; ctx.lineCap = ctx.lineJoin = 'round';
			var steps = Math.max(2, Math.ceil((t1 - f) * 1100));
			hairs.forEach(function (h) {
				ctx.globalAlpha = h.a; ctx.lineWidth = h.w * S / 600 * 2.6;
				var prev = pt(h, f), on = inkAt(h, f), k, t, p, ink;
				ctx.beginPath(); if (on) ctx.moveTo(prev[0], prev[1]);
				for (k = 1; k <= steps; k++) {
					t = f + (t1 - f) * k / steps; p = pt(h, t); ink = inkAt(h, t);
					if (ink) { if (!on) ctx.moveTo(prev[0], prev[1]); ctx.lineTo(p[0], p[1]); }
					on = ink; prev = p;
				}
				ctx.stroke();
			});
			if (f < .02) { ctx.globalAlpha = .9; ctx.fillStyle = '#0F1B2D'; var p0 = pt({ o: 0 }, .012); ctx.beginPath(); ctx.ellipse(p0[0], p0[1], S * .05, S * .042, A0 + .6, 0, Math.PI * 2); ctx.fill(); }
			ctx.globalAlpha = 1;
		}
		function size() { var q = cvE.getBoundingClientRect(), d = Math.min(window.devicePixelRatio || 1, 2); S = Math.max(1, Math.round(q.width * d)); cvE.width = cvE.height = S; }
		function ease(x) { return x < .5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2; }
		function play(delay) {
			cancelAnimationFrame(raf); size(); ctx.clearRect(0, 0, S, S);
			var id = ++run;
			if (reduce) { stroke(0, 1); return; }
			var t0 = null, last = 0;
			(function f(ts) {
				if (id !== run) return;
				if (t0 === null) t0 = ts;
				var e = ts - t0;
				if (e < delay) { raf = requestAnimationFrame(f); return; }
				var x = Math.min(1, (e - delay) / 1700), t = ease(x);
				if (t > last) { stroke(last, t); last = t; }
				if (x < 1) raf = requestAnimationFrame(f);
			})(performance.now());
		}
		var rz; window.addEventListener('resize', function () { clearTimeout(rz); rz = setTimeout(function () { run++; cancelAnimationFrame(raf); size(); ctx.clearRect(0, 0, S, S); stroke(0, 1); }, 180); });
		return { play: play };
	})();
	if (cvE) cvE.parentNode.addEventListener('click', function () { enso.play(150); });

	/* ---------- adegan 3D ---------- */
	function scene3d() {
		var T = window.THREE; if (!T) return;
		var renderer = new T.WebGLRenderer({ canvas: cv3, antialias: true, alpha: true });
		renderer.setClearColor(0, 0);
		var scene = new T.Scene(), cam = new T.OrthographicCamera(-1, 1, 1, -1, .1, 120);
		cam.position.set(14, 14, 14); cam.lookAt(0, 0, 0);
		scene.add(new T.HemisphereLight(0xffffff, 0xcfd8e6, .95));
		var sun = new T.DirectionalLight(0xffffff, .55); sun.position.set(6, 10, 3); scene.add(sun);
		var VIEW_H = 20, TEAL = 0xEE4B2B;
		/* kanvas selebar seluruh seksi: orang & mobil datang dari luar layar, menembus area teks (dipudarkan) */
		var FW = 1, FH = 1, OX = 0, OY = 0, PPU = 27, CLIM = 30, qual = 1, PRU = 1, pole = null, POLE_H = 10;
		function applyPR() { // resolusi render: dibatasi pada kanvas lebar, dan turun otomatis bila perangkat lambat
			var pr = Math.min(window.devicePixelRatio || 1, 3);
			pr = Math.min(pr, Math.max(1, Math.sqrt(9000000 / (FW * FH)))); // anggaran ±9 juta piksel agar tetap tajam di layar beresolusi tinggi
			pr = Math.max(1, pr * qual); PRU = pr;
			renderer.setPixelRatio(1); renderer.setSize(Math.round(FW * pr), Math.round(FH * pr), false); // buffer = piksel layar yang sebenarnya, tanpa skala pecahan
		}
		function resize() {
			var sr = stage.getBoundingClientRect(), qr = sec.getBoundingClientRect(), w = sec.clientWidth, h = sec.clientHeight,
				narrow = sr.width < 520, px = narrow ? .6 : .58, py = narrow ? .78 : .76;
			PPU = sr.height / VIEW_H; OX = sr.left - qr.left + sr.width * px; OY = sr.top - qr.top + sr.height * py; FW = w; FH = h;
			var vw = w / PPU, vh = h / PPU, fx = OX / w, fy = OY / h;
			applyPR();
			cam.left = -vw / 2 - (fx - .5) * vw; cam.right = vw / 2 - (fx - .5) * vw;
			cam.top = vh / 2 + (fy - .5) * vh; cam.bottom = -vh / 2 + (fy - .5) * vh;
			cam.updateProjectionMatrix();
			CLIM = Math.max(OX, w - OX) / PPU + 4;
			var mask;
			if (window.innerWidth > 860) { var m = (sr.left - qr.left) / w; mask = 'linear-gradient(90deg,rgba(0,0,0,.28) ' + Math.max(0, m - .07) * 100 + '%,#000 ' + (m + .02) * 100 + '%)'; }
			else { var t = (sr.top - qr.top) / h; mask = 'linear-gradient(180deg,rgba(0,0,0,.28) ' + Math.max(0, t - .06) * 100 + '%,#000 ' + (t + .02) * 100 + '%)'; }
			cv3.style.webkitMaskImage = cv3.style.maskImage = mask;
			/* logo kecil tepat di atas lingkaran putih; tiang (garis) menyambung dari lingkaran sampai logo */
			var el = stage.querySelector('.ek-net-enso');
			if (el) {
				var lw = Math.max(104, Math.min(150, sr.width * .24)); el.style.width = lw + 'px'; el.style.left = sr.width * px + 'px'; el.style.top = Math.round(sr.height * .1) + 'px';
				var lh = el.offsetHeight || lw * .29, bottom = sr.height * .1 + lh + 6;
				POLE_H = Math.max(2, (sr.height * py - bottom) / (.8165 * PPU)); if (pole) pole.scale.y = POLE_H;
			}
		}
		resize(); window.addEventListener('resize', resize); window.addEventListener('load', resize); setTimeout(resize, 700);

		function M(c) { return new T.MeshLambertMaterial({ color: c }); }
		function box(w, h, d, mat, x, y, z) { var m = new T.Mesh(new T.BoxGeometry(w, h, d), mat); m.position.set(x, y, z); return m; }

		/* pulau Bali + lautan */
		var decals = [];
		function disc(r0, r1, color, op, y) {
			var m = new T.Mesh(r0 ? new T.RingGeometry(r0, r1, 72) : new T.CircleGeometry(r1, 72), new T.MeshBasicMaterial({ color: color, transparent: true, opacity: op, side: T.DoubleSide, depthWrite: false }));
			m.rotation.x = -Math.PI / 2; m.position.y = y; scene.add(m); return m;
		}
		/* lon/lat -> bidang adegan (utara = atas layar, timur = kanan layar); pusat = Bali tengah (tiang logo) */
		var K = 9.7, SQ = Math.SQRT1_2;
		function ll(lon, lat) { var e = (lon - 115.07) * K, n = (lat + 8.45) * K; return [SQ * (e - n), -SQ * (e + n)]; }
		var BALI = [[114.43, -8.17], [114.55, -8.14], [114.68, -8.14], [114.82, -8.17], [114.95, -8.16], [115.05, -8.13], [115.15, -8.12], [115.25, -8.14], [115.35, -8.15], [115.47, -8.20], [115.57, -8.23], [115.65, -8.28], [115.70, -8.36], [115.71, -8.45],
			[115.65, -8.49], [115.58, -8.50], [115.53, -8.53], [115.44, -8.57], [115.36, -8.63], [115.28, -8.69], [115.24, -8.74], [115.25, -8.79], [115.20, -8.82], [115.13, -8.84], [115.08, -8.84],
			[115.12, -8.79], [115.15, -8.76], [115.15, -8.70], [115.13, -8.65], [115.09, -8.61], [115.00, -8.57], [114.91, -8.52], [114.84, -8.46], [114.76, -8.40], [114.64, -8.37], [114.55, -8.33], [114.47, -8.27]].map(function (q) { return ll(q[0], q[1]); });
		var PENIDA = [[115.45, -8.72], [115.52, -8.69], [115.60, -8.70], [115.63, -8.74], [115.58, -8.78], [115.50, -8.77]].map(function (q) { return ll(q[0], q[1]); });
		function inPoly(poly, x, z) { var c = false, i, j, a, b; for (i = 0, j = poly.length - 1; i < poly.length; j = i++) { a = poly[i]; b = poly[j]; if ((a[1] > z) !== (b[1] > z) && x < (b[0] - a[0]) * (z - a[1]) / (b[1] - a[1]) + a[0]) c = !c; } return c; }
		function coastNear(x, z) { // titik pantai Bali terdekat
			var best = 1e9, bx = 0, bz = 0, i, a, b, dx, dz, t, px, pz, d;
			for (i = 0; i < BALI.length; i++) {
				a = BALI[i]; b = BALI[(i + 1) % BALI.length]; dx = b[0] - a[0]; dz = b[1] - a[1];
				t = Math.max(0, Math.min(1, ((x - a[0]) * dx + (z - a[1]) * dz) / (dx * dx + dz * dz))); px = a[0] + dx * t; pz = a[1] + dz * t; d = (px - x) * (px - x) + (pz - z) * (pz - z);
				if (d < best) { best = d; bx = px; bz = pz; }
			}
			return new T.Vector3(bx * .97, 0, bz * .97);
		}
		function slab(poly, sc, depth, mats, y) {
			var sh = new T.Shape(); poly.forEach(function (q, i) { var x = q[0] * sc, yy = -q[1] * sc; if (i) sh.lineTo(x, yy); else sh.moveTo(x, yy); });
			var g = new T.ExtrudeGeometry(sh, { depth: depth, bevelEnabled: false }); g.rotateX(-Math.PI / 2);
			var m = new T.Mesh(g, mats); m.position.y = y; scene.add(m); return m;
		}
		/* lautan: bidang besar berujung memudar + garis ombak yang berkedip */
		var OCR = 20, oc = document.createElement('canvas'); oc.width = oc.height = 256;
		(function () { var x = oc.getContext('2d'), gr = x.createRadialGradient(128, 128, 0, 128, 128, 128); gr.addColorStop(0, 'rgba(96,180,224,.9)'); gr.addColorStop(.55, 'rgba(126,198,232,.78)'); gr.addColorStop(1, 'rgba(165,218,242,0)'); x.fillStyle = gr; x.fillRect(0, 0, 256, 256); })();
		var ocean = new T.Mesh(new T.PlaneGeometry(OCR * 2, OCR * 2), new T.MeshBasicMaterial({ map: new T.CanvasTexture(oc), transparent: true, depthWrite: false }));
		ocean.rotation.x = -Math.PI / 2; ocean.position.y = -.02; scene.add(ocean);
		slab(BALI, 1.13, .012, new T.MeshBasicMaterial({ color: 0xeaf7fc, transparent: true, opacity: .85, depthWrite: false }), -.014);
		slab(PENIDA, 1.18, .012, new T.MeshBasicMaterial({ color: 0xeaf7fc, transparent: true, opacity: .85, depthWrite: false }), -.014);
		var landTop = M(0xa3d49a), landSide = M(0xd9c79a);
		slab(BALI, 1, .3, [landTop, landSide], -.3); slab(PENIDA, 1, .3, [landTop, landSide], -.3);
		/* gunung berapi: Batur, Agung, Batukaru */
		var CONES = [[115.38, -8.24, .62, 1.15], [115.51, -8.34, .78, 1.6], [115.09, -8.34, .55, .95]].map(function (c) {
			var xz = ll(c[0], c[1]), m = new T.Mesh(new T.ConeGeometry(c[2] * 1.45, c[3] * 1.35, 9), M(0x7fb57a)); m.position.set(xz[0], c[3] * .675, xz[1]); scene.add(m);
			var cap = new T.Mesh(new T.ConeGeometry(c[2] * .45, c[3] * .4, 9), M(0xf3f1ea)); cap.position.set(xz[0], c[3] * 1.13, xz[1]); scene.add(cap);
			return { x: xz[0], z: xz[1], r: c[2] * 1.45 };
		});
		var WAVES = [], waveMesh = new T.InstancedMesh(new T.BoxGeometry(.9, .02, .06), new T.MeshBasicMaterial({ color: 0xffffff, transparent: true, opacity: .75, depthWrite: false }), 170), wd = new T.Object3D();
		(function () {
			var n = 0, tries = 0, x, z;
			while (n < 170 && tries++ < 2000) {
				x = (Math.random() * 2 - 1) * (OCR - 1.5); z = (Math.random() * 2 - 1) * (OCR - 1.5);
				if (x * x + z * z > (OCR - 1.5) * (OCR - 1.5) || inPoly(BALI, x / 1.2, z / 1.2) || inPoly(PENIDA, x / 1.25, z / 1.25)) continue;
				WAVES.push({ x: x, z: z, ph: Math.random() * 6.3, sp: .6 + Math.random() * .8 }); n++;
			}
			waveMesh.count = WAVES.length; waveMesh.frustumCulled = false; scene.add(waveMesh);
		})();
		function stepWaves() {
			for (var i = 0; i < WAVES.length; i++) {
				var w = WAVES[i], k = .55 + .45 * Math.sin(time * w.sp + w.ph);
				wd.position.set(w.x, -.005, w.z); wd.rotation.y = Math.PI / 4; wd.scale.set(k, 1, 1); wd.updateMatrix(); waveMesh.setMatrixAt(i, wd.matrix);
			}
			waveMesh.instanceMatrix.needsUpdate = true;
		}
		disc(0, .7, 0xffffff, 1, .02); disc(.7, .92, 0x0F1B2D, 1, .022);
		var ripple = disc(.96, 1, TEAL, .5, .03);
		var shock = disc(.96, 1, 0xff512f, 0, .035);
		var poleMat = new T.MeshBasicMaterial({ color: 0x0F1B2D }), poleGeo = new T.CylinderGeometry(.04, .04, 1, 8); poleGeo.translate(0, .5, 0);
		pole = new T.Mesh(poleGeo, poleMat); pole.scale.y = POLE_H; scene.add(pole);
		var poleDot = new T.Mesh(new T.CylinderGeometry(.2, .2, .03, 20), poleMat); poleDot.position.y = .045; scene.add(poleDot);
		var pulse = new T.Mesh(new T.SphereGeometry(.1, 10, 8), new T.MeshBasicMaterial({ color: 0xEE4B2B })); scene.add(pulse);
		resize();

		/* (grafik batang dihapus) */
		var bars = [];

		/* orang */
		var bodyGeo = new T.CylinderGeometry(.15, .21, .56, 8); bodyGeo.translate(0, .42, 0);
		var headGeo = new T.SphereGeometry(.145, 10, 8); headGeo.translate(0, .88, 0);
		var shGeo = new T.CircleGeometry(.3, 14); shGeo.rotateX(-Math.PI / 2); shGeo.translate(0, .025, 0);
		var shMat = new T.MeshBasicMaterial({ color: 0, transparent: true, opacity: .14, depthWrite: false });
		var caseGeo = new T.BoxGeometry(.06, .15, .22); caseGeo.translate(.23, .3, .02);
		var caseMat = M(0x5a3a22);
		var skins = [0xf0cfae, 0xd9a77f, 0xb97a56, 0x8a5a3c], coats = [0xf4f4f1, 0x6b7280, 0xcfd3d6, 0x8b7b6a, 0xd63a1a, 0xf5c451],
			suits = [0x1f2a44, 0x2d3340, 0x3b3b3b, 0x14325c];
		var FANS = [0xEE4B2B, 0xF26B3A, 0xFC6203, 0xC93A1E];
		function pick(a) { return a[Math.floor(Math.random() * a.length)]; }
		var BARDIR = Math.atan2(1, -1), RING = [2.28, 3.28, 4.28], MAXF = 96, people = [], load = 1;
		/* semua orang digambar lewat 4 objek instancing (badan, kepala, bayangan, koper): ±800 objek jadi 4 panggilan gambar */
		var MAXP = 260, whiteMat = new T.MeshLambertMaterial({ color: 0xffffff }),
			iBody = new T.InstancedMesh(bodyGeo, whiteMat, MAXP), iHead = new T.InstancedMesh(headGeo, whiteMat, MAXP),
			iSh = new T.InstancedMesh(shGeo, shMat, MAXP), iCase = new T.InstancedMesh(caseGeo, caseMat, MAXP), zeroM = new T.Matrix4().makeScale(0, 0, 0);
		iBody.setColorAt(0, new T.Color(0xffffff)); iHead.setColorAt(0, new T.Color(0xffffff)); // buat array warna penuh (panjang = MAXP) sebelum count dinolkan
		[iBody, iHead, iSh, iCase].forEach(function (m) { m.frustumCulled = false; m.count = 0; scene.add(m); });
		function syncPeople() {
			var n = Math.min(people.length, MAXP), i, p;
			for (i = 0; i < n; i++) {
				p = people[i]; p.g.updateMatrix();
				iBody.setMatrixAt(i, p.g.matrix); iHead.setMatrixAt(i, p.g.matrix); iSh.setMatrixAt(i, p.g.matrix); iCase.setMatrixAt(i, p.biz ? p.g.matrix : zeroM);
				iBody.setColorAt(i, p.col); iHead.setColorAt(i, p.hc);
			}
			iBody.count = iHead.count = iSh.count = iCase.count = n;
			iBody.instanceMatrix.needsUpdate = iHead.instanceMatrix.needsUpdate = iSh.instanceMatrix.needsUpdate = iCase.instanceMatrix.needsUpdate = true;
			if (iBody.instanceColor) { iBody.instanceColor.needsUpdate = true; iHead.instanceColor.needsUpdate = true; }
		}
		function ad(a, b) { return Math.atan2(Math.sin(a - b), Math.cos(a - b)); }
		function slot() {
			for (var k = 0; k < 70; k++) {
				var x = -7.5 + Math.random() * 15, z = -7.5 + Math.random() * 15;
				if (!inPoly(BALI, x, z) || x * x + z * z < 2.6) continue;
				if (CONES.some(function (c) { return (x - c.x) * (x - c.x) + (z - c.z) * (z - c.z) < 2.2; })) continue;
				var v = new T.Vector3(x, 0, z);
				if (people.every(function (p) { return p.target.distanceTo(v) > .38; })) return v;
			}
			var f = ll(115.14, -8.62); return new T.Vector3(f[0], 0, f[1]);
		}

		/* lapak jual beli */
		var stalls = [];
		function makeStall(x, z) {
			var g = new T.Group(), toC = new T.Vector3(-x, 0, -z).normalize();
			g.add(box(1.5, .55, .5, M(0xb98a5a), 0, .28, .3));
			[-.7, .7].forEach(function (px) { g.add(box(.07, 1.35, .07, M(0x7a5a3a), px, .68, -.15)); });
			var aw = new T.Group();
			[0xff512f, 0xffffff, 0xff512f, 0xffffff].forEach(function (c, i) { aw.add(box(.4, .06, 1.0, M(c), -.6 + i * .4, 0, .2)); });
			aw.position.set(0, 1.38, .1); aw.rotation.x = .22; g.add(aw);
			[0xEE4B2B, 0xf5c451, 0x1c2f4d].forEach(function (c, i) { g.add(box(.2, .2, .2, M(c), -.45 + i * .45, .65, .3)); });
			var seller = new T.Group();
			seller.add(new T.Mesh(bodyGeo, M(0xff512f)), new T.Mesh(headGeo, M(0xd9a77f)));
			seller.position.set(0, 0, -.3); g.add(seller);
			g.position.set(x, 0, z); g.rotation.y = Math.atan2(toC.x, toC.z); scene.add(g);
			var front = new T.Vector3(x, 0, z).addScaledVector(toC, 1.35);
			var top = new T.Vector3(x, 1.0, z).addScaledVector(toC, .25);
			stalls.push({ g: g, front: front, top: top, seller: seller, pos: new T.Vector3(x, 0, z) });
		}
		var st1 = ll(115.15, -8.70), st2 = ll(115.27, -8.51); makeStall(st1[0], st1[1]); makeStall(st2[0], st2[1]);

		/* koin & barang melayang (jual beli) */
		var coinGeo = new T.CylinderGeometry(.09, .09, .025, 12), coinMat = new T.MeshLambertMaterial({ color: 0xf5c451, emissive: 0x6a4a00 }), goodsGeo = new T.BoxGeometry(.16, .16, .16), items = [];
		function sendItem(kind, from, to) {
			var m = new T.Mesh(kind === 'coin' ? coinGeo : goodsGeo, kind === 'coin' ? coinMat : M(pick([0xEE4B2B, 0x1c2f4d, 0xff512f, 0xffffff])));
			scene.add(m); items.push({ m: m, from: from.clone(), to: to.clone(), t: 0, kind: kind });
		}
		function stepItems(dt) {
			for (var i = items.length - 1; i >= 0; i--) {
				var it = items[i]; it.t += dt / .75;
				if (it.t >= 1) { scene.remove(it.m); items.splice(i, 1); continue; }
				var u = it.t;
				it.m.position.set(it.from.x + (it.to.x - it.from.x) * u, (it.from.y || .8) + ((it.to.y || .8) - (it.from.y || .8)) * u + Math.sin(Math.PI * u) * .9 + .5, it.from.z + (it.to.z - it.from.z) * u);
				it.m.rotation.y += dt * 10;
			}
		}

		function edgePos(a) { // titik terdekat di luar bingkai pada arah a
			var ca = Math.cos(a), sa = Math.sin(a), pad = 1.8 * PPU;
			for (var r = 9; r < 120; r += .5) {
				var x = ca * r, z = sa * r, sx = OX + (x - z) * .7071 * PPU, sy = OY + (x + z) * .7071 * .5774 * PPU;
				if (sx < -pad || sx > FW + pad || sy < -pad || sy > FH + pad) return new T.Vector3(x, 0, z);
			}
			return new T.Vector3(ca * 40, 0, sa * 40);
		}
		function spawn(at) {
			var pos;
			if (at) pos = at.clone();
			else {
				var ei = Math.floor(Math.random() * BALI.length), ea = BALI[ei], eb = BALI[(ei + 1) % BALI.length], et = Math.random(); // tiba dari pantai
				pos = new T.Vector3((ea[0] + (eb[0] - ea[0]) * et) * .97, 0, (ea[1] + (eb[1] - ea[1]) * et) * .97);
			}
			var g = new T.Object3D(), biz = Math.random() < .45, bc = new T.Color(biz ? pick(suits) : pick(coats));
			g.position.copy(pos);
			var stall = Math.random() < .38 ? pick(stalls) : null;
			people.push({ g: g, biz: biz, col: bc.clone(), hc: new T.Color(pick(skins)), state: 'walk', target: slot(), wp: stall ? stall.front.clone().add(new T.Vector3((Math.random() - .5) * .7, 0, (Math.random() - .5) * .7)) : null, stall: stall, tt: 0, did: 0, speed: (1.3 + Math.random() * .7) * Math.max(1, pos.length() / 22), ph: Math.random() * 10, from: bc.clone(), to: new T.Color(pick(FANS)), k: 0, age: 0, pop: 0, panic: 0 });
		}

		/* orang menghindari gunung */
		function avoidBars(v) {
			CONES.forEach(function (c) {
				var dx = v.x - c.x, dz = v.z - c.z, d = Math.sqrt(dx * dx + dz * dz), R = c.r + .25;
				if (d < R) { if (d < .001) { dx = .7; dz = .7; d = 1; } v.x = c.x + dx / d * R; v.z = c.z + dz / d * R; }
			});
		}

		/* sungai & perahu */
		var RVx = new T.Vector3(1, 0, -1).normalize(), UVx = new T.Vector3(-1, 0, -1).normalize(), ROAD = -6.5, BOATR = 17, boats = [], boatT = 1;
		
		var glassMat = M(0xcfe8f5), sailMat = new T.MeshLambertMaterial({ color: 0xffffff, side: T.DoubleSide }), wakeMat = new T.MeshBasicMaterial({ color: 0xffffff, transparent: true, opacity: .4, depthWrite: false });
		var sailShape = new T.Shape(); sailShape.moveTo(0, 0); sailShape.lineTo(0, 1.25); sailShape.lineTo(.8, 0); sailShape.closePath();
		var sailGeo = new T.ShapeGeometry(sailShape), bowGeo = new T.ConeGeometry(.39, .6, 4), mastGeo = new T.CylinderGeometry(.025, .025, 1.5, 6), wakeGeo = new T.PlaneGeometry(.8, 1.9);
		function makeBoat() {
			var g = new T.Group(), col = M(pick([0x0F1B2D, 0xff512f, 0xEE4B2B, 0xf5c451, 0x1c2f4d, 0xffffff])), sail = Math.random() < .5;
			g.add(box(.55, .2, 1.3, col, 0, .12, 0));
			var bow = new T.Mesh(bowGeo, col); bow.rotation.y = Math.PI / 4; bow.rotation.x = Math.PI / 2; bow.position.set(0, .12, .95); g.add(bow);
			if (sail) {
				var mast = new T.Mesh(mastGeo, M(0x7a5a3a)); mast.position.set(0, .9, .15); g.add(mast);
				var s = new T.Mesh(sailGeo, sailMat); s.rotation.y = Math.PI / 2; s.position.set(0, .3, .15); g.add(s);
				g.add(box(.2, .1, .02, M(0xff512f), 0, 1.62, .15));
			} else {
				g.add(box(.42, .3, .55, M(0xffffff), 0, .42, -.12), box(.44, .1, .3, glassMat, 0, .46, .05), box(.46, .04, .6, M(0xff512f), 0, .6, -.12));
			}
			var wk = new T.Mesh(wakeGeo, wakeMat); wk.rotation.x = -Math.PI / 2; wk.position.set(0, .035, -1.45); g.add(wk);
			g.scale.setScalar(1.4); return g;
		}
		function boatPos(c) { var off = ROAD + (c.dir > 0 ? -.6 : .6); return new T.Vector3(RVx.x * c.s + UVx.x * off, 0, RVx.z * c.s + UVx.z * off); }
		function stepBoats(dt) {
			boatT -= dt;
			if (boatT <= 0 && boats.length < 6) {
				var dir = Math.random() < .5 ? 1 : -1, g = makeBoat(), c = { g: g, dir: dir, s: -dir * BOATR, speed: 2.4 + Math.random() * 1.6, state: 'sail', stopS: -3 + Math.random() * 8, stop: Math.random() < .5 && people.length < 190, pt: 0, dropped: false, went: false, ph: Math.random() * 6 };
				g.rotation.y = Math.atan2(RVx.x * dir, RVx.z * dir); g.position.copy(boatPos(c)); scene.add(g); boats.push(c); boatT = 1.8 + Math.random() * 2.8;
			}
			for (var i = boats.length - 1; i >= 0; i--) {
				var c = boats[i];
				if (c.state === 'sail') {
					c.s += c.dir * c.speed * dt; c.g.position.copy(boatPos(c));
					if (c.stop && !c.went && c.dir * (c.s - c.stopS) >= 0) { c.state = 'dock'; c.pt = 0; c.went = true; }
					if (Math.abs(c.s) > BOATR + .5) { scene.remove(c.g); boats.splice(i, 1); continue; }
				} else {
					c.pt += dt;
					if (c.pt > .6 && !c.dropped) {
						c.dropped = true; var n = 2 + Math.floor(Math.random() * 3), bp = boatPos(c), d = 1.75 - (c.dir > 0 ? -.6 : .6);
						for (var k = 0; k < n; k++) spawn(coastNear(bp.x, bp.z));
					}
					if (c.pt > 2.2) c.state = 'sail';
				}
				c.g.scale.setScalar(1.4 * Math.max(.01, Math.min(1, (BOATR - Math.abs(c.s)) / 2.5))); c.g.position.y = Math.sin(time * 2 + c.ph) * .03; c.g.rotation.z = Math.sin(time * 1.6 + c.ph) * .05;
			}
		}

		/* pesawat (beberapa sekaligus) */
		var PLANE_ACC = [0xff512f, 0xEE4B2B, 0x1c2f4d, 0xf5c451, 0x0F1B2D];
		function newPlane() {
			var g = new T.Group(), white = M(0xffffff), wing = M(0xe6edf5), navy = M(0x0F1B2D), org = M(pick(PLANE_ACC));
			var fus = new T.CylinderGeometry(.22, .22, 2.2, 10); fus.rotateX(Math.PI / 2);
			var nose = new T.ConeGeometry(.22, .55, 10); nose.rotateX(Math.PI / 2); nose.translate(0, 0, 1.38);
			var tail = new T.ConeGeometry(.22, .8, 10); tail.rotateX(-Math.PI / 2); tail.translate(0, 0, -1.5);
			var band = new T.CylinderGeometry(.227, .227, .3, 10); band.rotateX(Math.PI / 2); band.translate(0, 0, .35);
			g.add(new T.Mesh(fus, white), new T.Mesh(nose, navy), new T.Mesh(tail, white), new T.Mesh(band, org),
				box(3.3, .06, .62, wing, 0, -.02, .1), box(1.1, .05, .3, wing, 0, .05, -1.35), box(.06, .62, .42, org, 0, .38, -1.3),
				box(.2, .14, .3, navy, 0, .16, .85));
			g.scale.setScalar(1.15); g.visible = false; scene.add(g);
			var sh = new T.Mesh(new T.CircleGeometry(1, 16), shMat); sh.rotation.x = -Math.PI / 2; sh.scale.set(1.6, .8, 1); sh.visible = false; scene.add(sh);
			return { g: g, sh: sh, on: false, s: 0, dir: 1, off: 0, alt: 8, puff: 0, speed: 6.8 };
		}
		var planes = [newPlane(), newPlane(), newPlane()], planeT = 1.5;
		var puffs = [], puffGeo = new T.SphereGeometry(.11, 6, 5), RV = new T.Vector3(1, 0, -1).normalize(), UV = new T.Vector3(-1, 0, -1).normalize();
		function launchPlane(P) { P.on = true; P.s = -CLIM; P.dir = Math.random() < .5 ? 1 : -1; P.off = -3 + Math.random() * 10; P.alt = 6 + Math.random() * 5; P.speed = 5.5 + Math.random() * 3; P.g.visible = P.sh.visible = true; }
		function movePlane(P, dt) {
			P.s += dt * P.speed;
			var s = P.s * P.dir, x = RV.x * s + UV.x * P.off, z = RV.z * s + UV.z * P.off, y = P.alt + Math.sin(P.s * .3) * .25;
			P.g.position.set(x, y, z); P.g.rotation.y = Math.atan2(RV.x * P.dir, RV.z * P.dir); P.g.rotation.z = Math.sin(P.s * .25) * .12;
			P.sh.position.set(x, .03, z); P.sh.rotation.z = -P.g.rotation.y;
			P.puff -= dt;
			if (P.puff <= 0) {
				P.puff = .09;
				var m = new T.Mesh(puffGeo, new T.MeshBasicMaterial({ color: 0xffffff, transparent: true, opacity: .55, depthWrite: false }));
				m.position.set(x - RV.x * P.dir * 1.9, y, z - RV.z * P.dir * 1.9); scene.add(m); puffs.push({ m: m, t: 0 });
			}
			if (P.s > CLIM) { P.on = false; P.g.visible = P.sh.visible = false; }
		}
		function stepPlanes(dt) {
			planeT -= dt;
			if (planeT <= 0) { for (var i = 0; i < planes.length; i++) if (!planes[i].on) { launchPlane(planes[i]); break; } planeT = 2.2 + Math.random() * 3.5; }
			for (var j = 0; j < planes.length; j++) if (planes[j].on) movePlane(planes[j], dt);
		}
		function stepPuffs(dt) {
			for (var i = puffs.length - 1; i >= 0; i--) {
				var p = puffs[i]; p.t += dt / 1.8;
				if (p.t >= 1) { scene.remove(p.m); p.m.material.dispose(); puffs.splice(i, 1); continue; }
				p.m.scale.setScalar(1 + p.t * 2.2); p.m.material.opacity = .55 * (1 - p.t);
			}
		}

		/* awan & hujan: 2 objek instancing saja (awan, tetes hujan) */
		var CLOUD_N = 8, CLOUD_P = 7, clouds = [], m4 = new T.Matrix4(), cq = new T.Quaternion(), cp = new T.Vector3(), cs = new T.Vector3(),
			iCloud = new T.InstancedMesh(new T.SphereGeometry(1, 10, 8), new T.MeshLambertMaterial({ color: 0xffffff }), CLOUD_N * CLOUD_P);
		iCloud.frustumCulled = false; scene.add(iCloud);
		(function () {
			for (var c = 0; c < CLOUD_N; c++) {
				var k = .85 + Math.random() * .6, shade = new T.Color(Math.random() < .55 ? 0xa9b8ca : 0x8797ad), puffs = [];
				for (var j = 0; j < CLOUD_P; j++) {
					var r = (.65 + Math.random() * .55) * k;
					puffs.push({ ox: (j / (CLOUD_P - 1) - .5) * 3.4 * k + (Math.random() - .5) * .4, oy: (Math.random() - .3) * .5 * k + (j % 2 ? .25 : 0), oz: (Math.random() - .5) * 1.2 * k, r: r });
					iCloud.setColorAt(c * CLOUD_P + j, shade);
				}
				clouds.push({ s: (Math.random() * 2 - 1) * CLIM, off: -3 + Math.random() * 6, alt: 8 + Math.random() * 3.5, v: .45 + Math.random() * .7, puffs: puffs });
			}
		})();
		function stepWeather(dt) {
			var i, c, p;
			for (c = 0; c < CLOUD_N; c++) {
				var cl = clouds[c]; cl.s += cl.v * dt; if (cl.s > CLIM + 6) cl.s = -CLIM - 6;
				var bx = RV.x * cl.s + UV.x * cl.off, bz = RV.z * cl.s + UV.z * cl.off;
				for (i = 0; i < CLOUD_P; i++) {
					p = cl.puffs[i];
					cp.set(bx + RV.x * p.ox + UV.x * p.oz, cl.alt + p.oy, bz + RV.z * p.ox + UV.z * p.oz); cs.set(p.r * 1.15, p.r * .75, p.r * 1.15);
					m4.compose(cp, cq, cs); iCloud.setMatrixAt(c * CLOUD_P + i, m4);
				}
			}
			iCloud.instanceMatrix.needsUpdate = true;
					}

		var tmp = new T.Vector3(), spawnT = 0, time = 0;
		function step(dt) {
			time += dt; spawnT -= dt;
			var walkers = 0, fans = 0, i;
			people.forEach(function (p) { if (p.state === 'fan') fans++; else if (p.state !== 'leave') walkers++; });
			if (spawnT <= 0 && walkers < Math.round(72 * load) && people.length < Math.round(200 * load)) { spawn(); spawnT = .07 + Math.random() * .1; }
			for (i = people.length - 1; i >= 0; i--) {
				var p = people[i], g = p.g; p.age += dt;
				if (p.state === 'walk') {
					var goal = p.wp || p.target; tmp.subVectors(goal, g.position); tmp.y = 0; var d = tmp.length();
					if (d < .06) { if (p.wp) { p.state = 'trade'; p.tt = 0; p.did = 0; } else { p.state = 'fan'; p.pop = 0; } continue; }
					tmp.normalize(); p.panic = Math.max(0, p.panic - dt);
					g.position.addScaledVector(tmp, Math.min(d, p.speed * (p.panic > 0 ? 1.8 : 1) * dt));
					avoidBars(g.position);
					g.rotation.y = Math.atan2(tmp.x, tmp.z);
					var w = time * 9 + p.ph; g.position.y = Math.abs(Math.sin(w)) * .06; g.rotation.z = Math.sin(w) * .05; g.scale.setScalar(Math.min(1, p.age * 2.5));
				} else if (p.state === 'trade') { // jual beli di lapak: koin ke penjual, barang ke pembeli
					p.tt += dt; g.position.y = 0; g.rotation.z = 0;
					g.rotation.y = Math.atan2(p.stall.pos.x - g.position.x, p.stall.pos.z - g.position.z);
					if (p.tt > .3 && p.did < 1) { p.did = 1; var f1 = g.position.clone(); f1.y = .8; sendItem('coin', f1, p.stall.top); }
					if (p.tt > 1.1 && p.did < 2) { p.did = 2; var t1 = g.position.clone(); t1.y = .8; sendItem('goods', p.stall.top, t1); }
					if (p.tt > 1.9) { p.wp = null; p.state = 'walk'; }
				} else if (p.state === 'fan') {
					g.position.y = 0; g.rotation.z = 0; g.rotation.y = Math.atan2(-g.position.x, -g.position.z);
					p.k = Math.min(1, p.k + dt / .9); p.col.copy(p.from).lerp(p.to, p.k);
					p.pop += dt; g.scale.setScalar(p.pop < .4 ? 1 + Math.sin(p.pop / .4 * Math.PI) * .18 : 1);
				} else {
					p.pop += dt; var s = Math.max(0, 1 - p.pop / .6); g.scale.setScalar(s);
					if (s <= 0) people.splice(i, 1);
				}
			}
			if (fans > Math.round(MAXF * load)) {
				var old = null; people.forEach(function (p) { if (p.state === 'fan' && (!old || p.age > old.age)) old = p; });
				if (old) { old.state = 'leave'; old.pop = 0; }
			}
			stalls.forEach(function (s, k) { s.seller.position.y = Math.abs(Math.sin(time * 2.4 + k)) * .03; });
			pulse.position.y = ((time % 2.4) / 2.4) * POLE_H; stepItems(dt); stepWeather(dt); stepWaves(dt); stepBoats(dt); stepPlanes(dt); stepPuffs(dt);
			var ratio = Math.min(1, fans / Math.round(MAXF * load));
			bars.forEach(function (b) { b.h += ((.05 + b.base * ratio) - b.h) * Math.min(1, dt * 2.2); b.m.scale.y = Math.max(.01, b.h); });
			decals.forEach(function (m) { m.material.opacity = m.userData.base * (.7 + .3 * Math.sin(time * 1.6 + m.userData.i * 1.4)); });
			var rp = (time % 3.2) / 3.2; ripple.scale.setScalar(1.4 + rp * 3.6); ripple.material.opacity = .5 * (1 - rp);
		}
		var visible = true, last = performance.now();
		new IntersectionObserver(function (e) { visible = e[0].isIntersecting; last = performance.now(); }).observe(stage);
		var accT = 0, accN = 0, warm = 0, dbg = null, dbgT = 0, fpsN = 0, fpsT = 0, fpsV = 0;
		if (/[?&]vhdebug/.test(location.search)) { dbg = document.createElement('div'); dbg.style.cssText = 'position:fixed;left:8px;bottom:8px;z-index:99999;background:#000c;color:#fff;font:12px/1.4 monospace;padding:6px 8px;border-radius:6px;pointer-events:none'; document.body.appendChild(dbg); }
		(function loop(now) {
			requestAnimationFrame(loop);
			var raw = (now - last) / 1000, dt = Math.min(.05, raw); last = now;
			if (!visible || document.hidden) { accT = accN = 0; return; }
			step(dt); syncPeople(); renderer.render(scene, cam);
			if (++warm < 120) return; // abaikan frame awal (kompilasi shader, pengisian adegan)
			accT += raw; accN++; fpsN++; fpsT += raw;
			if (fpsT >= 1) { fpsV = Math.round(fpsN / fpsT); fpsN = 0; fpsT = 0; if (dbg) dbg.textContent = 'dpr ' + (window.devicePixelRatio || 1) + ' | render x' + PRU.toFixed(2) + ' | buffer ' + cv3.width + 'x' + cv3.height + ' | css ' + cv3.clientWidth + 'x' + cv3.clientHeight + ' | qual ' + qual.toFixed(2) + ' | beban ' + load.toFixed(2) + ' | orang ' + people.length + ' | ' + fpsV + ' fps'; }
			if (accN >= 60) { // bila lambat (<20 fps): kurangi jumlah orang dulu; resolusi baru turun belakangan dan sedikit saja
					if (accT / accN > .05) { if (load > .5) load *= .85; else if (qual > .8 && accT / accN > .085) { qual *= .92; applyPR(); } }
					accT = accN = 0;
				}
		})(performance.now());
		for (var n = 0; n < (reduce ? 1500 : 560); n++) step(.05);
		syncPeople(); if (reduce) renderer.render(scene, cam);
		cv3.classList.add('on');
	}

	/* dimuat hanya saat seksi hampir terlihat (hemat bandwidth & CPU) */
	var started = false;
	function boot() {
		if (started) return; started = true;
		enso.play(400);
		var s = document.createElement('script'); s.src = sec.getAttribute('data-three'); s.onload = scene3d; document.head.appendChild(s);
	}
	if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (e) { if (e[0].isIntersecting) { io.disconnect(); boot(); } }, { rootMargin: '250px 0px' });
		io.observe(sec);
	} else boot();
})();
