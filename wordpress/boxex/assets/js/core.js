/* Boxex · núcleo: revelado al scroll, menú móvil, personaje del cursor y protección ligera. */
(function () {
	'use strict';

	var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ---------- Revelado al hacer scroll ---------- */
	var items = [].slice.call(document.querySelectorAll('.bx-reveal'));
	if (items.length) {
		if (reduced || !('IntersectionObserver' in window)) {
			items.forEach(function (el) { el.classList.add('is-in'); });
		} else {
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
				});
			}, { threshold: 0.15, rootMargin: '0px 0px -10% 0px' });
			items.forEach(function (el) { io.observe(el); });
		}
	}

	/* ---------- Menú móvil ---------- */
	var menu = document.getElementById('bx-menu');
	var openBtn = document.querySelector('[data-bx-menu-open]');
	if (menu && openBtn) {
		var setMenu = function (open) {
			menu.hidden = !open;
			openBtn.setAttribute('aria-expanded', String(open));
			document.documentElement.style.overflow = open ? 'hidden' : '';
			if (open) { var f = menu.querySelector('a, button'); if (f) f.focus(); } else { openBtn.focus(); }
		};
		openBtn.addEventListener('click', function () { setMenu(true); });
		[].forEach.call(menu.querySelectorAll('[data-bx-menu-close]'), function (b) { b.addEventListener('click', function () { setMenu(false); }); });
		menu.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !menu.hidden) setMenu(false); });
	}

	/* ---------- Personaje que sigue el cursor ---------- */
	var root = document.querySelector('[data-bx-buddy]');
	var tilt = document.querySelector('[data-bx-buddy-tilt]');
	var fine = window.matchMedia('(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)').matches;
	if (root && tilt && fine) {
		var INTERACTIVE = 'a, button, summary, select, [role="button"], label[for]';
		var OX = 18, OY = 20, EASE = 0.14;
		var x = -100, y = -100, tx = -100, ty = -100, facing = 1, frame = 0, started = false;
		var tick = function () {
			var dx = tx - x, dy = ty - y;
			x += dx * EASE; y += dy * EASE;
			if (Math.abs(dx) > 1.5) facing = dx > 0 ? 1 : -1;
			var lean = Math.max(-16, Math.min(16, dx * 0.35));
			root.style.transform = 'translate3d(' + x + 'px,' + y + 'px,0)';
			tilt.style.transform = 'rotate(' + lean + 'deg) scaleX(' + facing + ')';
			if (Math.abs(dx) < 0.2 && Math.abs(dy) < 0.2) { frame = 0; return; }
			frame = requestAnimationFrame(tick);
		};
		var wake = function () { if (!frame) frame = requestAnimationFrame(tick); };
		window.addEventListener('pointermove', function (e) {
			if (e.pointerType !== 'mouse') return;
			tx = e.clientX + OX; ty = e.clientY + OY;
			if (!started) { started = true; x = tx; y = ty; }
			root.dataset.visible = 'true';
			wake();
		}, { passive: true });
		document.addEventListener('pointerover', function (e) {
			root.dataset.state = e.target && e.target.closest && e.target.closest(INTERACTIVE) ? 'hop' : 'idle';
		}, { passive: true });
		document.documentElement.addEventListener('pointerleave', function () { root.dataset.visible = 'false'; });
	}

	/* ---------- Tarjetas que se inclinan hacia el puntero ---------- */
	[].forEach.call(document.querySelectorAll('[data-tilt]'), function (el) {
		var rest = parseFloat(el.getAttribute('data-rest') || '0');
		var base = 'perspective(1000px) rotateX(0deg) rotateY(' + rest + 'deg)';
		el.style.transform = base;
		el.style.transition = 'transform 400ms cubic-bezier(0.16, 1, 0.3, 1)';
		el.style.transformStyle = 'preserve-3d';
		if (reduced) return;
		el.addEventListener('pointermove', function (e) {
			var r = el.getBoundingClientRect();
			var px = (e.clientX - r.left) / r.width - 0.5, py = (e.clientY - r.top) / r.height - 0.5;
			el.style.transform = 'perspective(1000px) rotateX(' + (-py * 10).toFixed(2) + 'deg) rotateY(' + (px * 14).toFixed(2) + 'deg) translateZ(10px)';
		});
		el.addEventListener('pointerleave', function () { el.style.transform = base; });
	});

	/* ---------- Disuasión ligera de copia (no aplica a quien edita el sitio) ---------- */
	if (!document.body.classList.contains('logged-in')) {
		document.addEventListener('contextmenu', function (e) { e.preventDefault(); });
		document.addEventListener('keydown', function (e) {
			var k = (e.key || '').toLowerCase();
			if (k === 'f12') { e.preventDefault(); return; }
			var mod = e.ctrlKey || e.metaKey;
			if (mod && ((e.shiftKey && ['i', 'j', 'c'].indexOf(k) > -1) || k === 'u')) e.preventDefault();
		});
	}

	/* ---------- Utilidades compartidas ---------- */
	window.BXU = {
		reduced: reduced,
		qs: function (s, c) { return (c || document).querySelector(s); },
		qsa: function (s, c) { return [].slice.call((c || document).querySelectorAll(s)); },
		lang: (window.BX && BX.lang) || 'es',
		/* Traduce un texto que se dibuja en el navegador (el diccionario llega desde PHP en BX.i18n). */
		t: function (s) { var d = (window.BX && BX.i18n) || {}; return Object.prototype.hasOwnProperty.call(d, s) ? d[s] : s; },
		norm: function (s) { return String(s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase(); }
	};
})();
