/* Boxex · inicio: carrusel de campañas y carrusel 3D de servicios. */
(function () {
	'use strict';
	var U = window.BXU;

	/* =================== Carrusel del hero =================== */
	var root = document.querySelector('[data-bx-hero]');
	if (root) {
		var today = new Date().toLocaleDateString('en-CA');
		var all = U.qsa('[data-slide]', root);
		var brand = all.filter(function (s) { return s.dataset.kind === 'brand'; })[0];
		var campaigns = all.filter(function (s) { return s.dataset.kind === 'campaign'; });
		// Las campañas vencidas desaparecen solas (también en páginas guardadas en caché).
		campaigns = campaigns.filter(function (s) {
			var keep = !s.dataset.until || s.dataset.until >= today;
			if (!keep) s.remove();
			return keep;
		});
		var slides = campaigns.length ? campaigns : (brand ? [brand] : []);
		if (brand && campaigns.length) brand.remove();
		var total = slides.length;
		var copy = root.querySelector('[data-brand-copy]');
		var controls = root.querySelector('[data-controls]');
		var dotsHost = root.querySelector('[data-dots]');
		var index = 0, paused = false, timer = 0;
		var video = brand && brand.querySelector('video');

		var setActive = function (el, on) {
			el.classList.toggle('z-[1]', on);
			el.classList.toggle('opacity-100', on);
			el.classList.toggle('pointer-events-none', !on);
			el.classList.toggle('opacity-0', !on);
			if (on) { el.removeAttribute('inert'); el.removeAttribute('aria-hidden'); }
			else { el.setAttribute('inert', ''); el.setAttribute('aria-hidden', 'true'); }
			var c = el.querySelector('.campaign-copy');
			if (c) c.dataset.active = String(on);
		};
		var playVideo = function (on) {
			if (!video) return;
			if (on) {
				if (!video.getAttribute('src') && brand.dataset.src && !U.reduced) video.setAttribute('src', brand.dataset.src);
				if (!U.reduced) { var p = video.play(); if (p && p.catch) p.catch(function () {}); }
			} else { video.pause(); }
		};
		/* Videos de fondo de las campañas: solo suena (se mueve) el de la diapositiva activa. */
		var slideVideos = U.qsa('[data-slide-video]', root);
		var playSlideVideos = function (active) {
			slideVideos.forEach(function (v) {
				var on = active && active.contains(v) && !U.reduced;
				if (on) {
					if (!v.getAttribute('src') && v.dataset.src) v.setAttribute('src', v.dataset.src);
					var p = v.play(); if (p && p.catch) p.catch(function () {});
				} else { v.pause(); }
			});
		};
		var dots = [];
		var show = function (i) {
			index = ((i % total) + total) % total;
			slides.forEach(function (s, n) { setActive(s, n === index); });
			var isBrand = slides[index].dataset.kind === 'brand';
			if (copy) {
				copy.classList.toggle('opacity-100', isBrand);
				copy.classList.toggle('pointer-events-none', !isBrand);
				copy.classList.toggle('opacity-0', !isBrand);
				if (isBrand) copy.removeAttribute('inert'); else copy.setAttribute('inert', '');
			}
			playVideo(isBrand);
			playSlideVideos(slides[index]);
			dots.forEach(function (d, n) { d.setAttribute('aria-current', String(n === index)); });
			schedule();
		};
		var schedule = function () {
			clearTimeout(timer);
			if (total <= 1 || paused || U.reduced) return;
			timer = setTimeout(function () { show(index + 1); }, parseInt(slides[index].dataset.duration || '7000', 10));
		};
		if (!total) { root.hidden = true; }
		else {
			if (copy && slides[0].dataset.kind !== 'brand') { copy.classList.add('opacity-0', 'pointer-events-none'); copy.classList.remove('opacity-100'); copy.setAttribute('inert', ''); }
			if (controls) {
				if (total <= 1) controls.hidden = true;
				else {
					slides.forEach(function (s, n) {
						var b = document.createElement('button');
						b.type = 'button';
						b.setAttribute('aria-label', window.BXU.t('Ir a la diapositiva {n} de {t}').replace('{n}', n + 1).replace('{t}', total));
						b.className = 'size-2.5 cursor-pointer rounded-full bg-white/50 transition-all hover:bg-white/80 aria-[current=true]:w-6 aria-[current=true]:bg-brand-gold';
						b.addEventListener('click', function () { show(n); });
						dotsHost.appendChild(b); dots.push(b);
					});
					controls.querySelector('[data-prev]').addEventListener('click', function () { show(index - 1); });
					controls.querySelector('[data-next]').addEventListener('click', function () { show(index + 1); });
					controls.addEventListener('mouseenter', function () { paused = true; clearTimeout(timer); });
					controls.addEventListener('mouseleave', function () { paused = false; schedule(); });
				}
			}
			root.addEventListener('focusin', function (e) { if (e.target.matches(':focus-visible')) { paused = true; clearTimeout(timer); } });
			root.addEventListener('focusout', function () { paused = false; schedule(); });
			// El video solo se reproduce cuando es visible.
			if (video && 'IntersectionObserver' in window) {
				new IntersectionObserver(function (en) {
					if (slides[index].dataset.kind !== 'brand' || U.reduced) return;
					if (en[0].isIntersecting) { var p = video.play(); if (p && p.catch) p.catch(function () {}); } else video.pause();
				}, { threshold: 0.1 }).observe(video);
			}
			show(0);
		}
	}

	/* =================== Carrusel 3D de servicios =================== */
	var cf = document.querySelector('[data-bx-coverflow]');
	if (cf) {
		var stage = cf.querySelector('[data-stage]');
		var cards = U.qsa('[data-card]', cf);
		var cdots = U.qsa('[data-dot]', cf);
		var N = cards.length, idx = 0, width = stage.getBoundingClientRect().width || 1100;
		var drag = { on: false, startX: 0, moved: false }, hold = false, auto = 0;

		var offsetOf = function (i) {
			var o = i - idx;
			if (o > N / 2) o -= N;
			if (o < -N / 2) o += N;
			return o;
		};
		var layout = function () {
			var cw = Math.min(380, Math.max(260, width * 0.3));
			var sx = cw * 1.05, depth = cw * 0.62;
			cards.forEach(function (el, i) {
				var off = offsetOf(i), abs = Math.abs(off), center = off === 0;
				var link = el.querySelector('a');
				el.style.display = abs > 2 ? 'none' : '';
				el.style.width = cw + 'px';
				el.style.zIndex = String(10 - abs);
				el.style.opacity = abs > 1 ? '0.3' : '1';
				el.style.transition = U.reduced ? 'none' : 'transform 550ms cubic-bezier(0.22, 1, 0.36, 1), opacity 550ms';
				el.style.transform = 'translate(-50%, -50%) translateX(' + (off * sx) + 'px) translateZ(' + (-abs * depth) + 'px) rotateY(' + (off * -30) + 'deg) scale(' + (center ? 1 : 0.84) + ')';
				if (center) el.removeAttribute('aria-hidden'); else el.setAttribute('aria-hidden', 'true');
				link.setAttribute('tabindex', center ? '0' : '-1');
				link.dataset.center = String(center);
			});
			cdots.forEach(function (d, i) { d.setAttribute('aria-current', String(i === idx)); });
		};
		var go = function (d) { idx = ((idx + d) % N + N) % N; layout(); };
		var setAuto = function () {
			clearInterval(auto);
			if (U.reduced || hold) return;
			auto = setInterval(function () { go(1); }, 3200);
		};
		layout();
		new ResizeObserver(function (en) { width = en[0].contentRect.width; layout(); }).observe(stage);
		cf.querySelector('[data-prev]').addEventListener('click', function () { go(-1); });
		cf.querySelector('[data-next]').addEventListener('click', function () { go(1); });
		cdots.forEach(function (d, i) { d.addEventListener('click', function () { idx = i; layout(); }); });
		cf.addEventListener('keydown', function (e) { if (e.key === 'ArrowLeft') go(-1); if (e.key === 'ArrowRight') go(1); });
		cf.addEventListener('mouseenter', function () { hold = true; clearInterval(auto); });
		cf.addEventListener('mouseleave', function () { hold = false; setAuto(); });
		cf.addEventListener('focusin', function () { hold = true; clearInterval(auto); });
		cf.addEventListener('focusout', function () { hold = false; setAuto(); });
		stage.addEventListener('pointerdown', function (e) { drag = { on: true, startX: e.clientX, moved: false }; hold = true; clearInterval(auto); });
		stage.addEventListener('pointermove', function (e) {
			if (!drag.on || drag.moved) return;
			if (Math.abs(e.clientX - drag.startX) > 6) { drag.moved = true; try { stage.setPointerCapture(e.pointerId); } catch (x) { /* noop */ } }
		});
		var end = function (e) {
			if (!drag.on) return;
			var dx = e.clientX - drag.startX;
			drag.on = false; hold = false;
			if (Math.abs(dx) > 40) go(dx < 0 ? 1 : -1);
			setAuto();
		};
		stage.addEventListener('pointerup', end);
		stage.addEventListener('pointerleave', end);
		// Un arrastre nunca debe abrir una página.
		stage.addEventListener('click', function (e) {
			if (drag.moved) { e.preventDefault(); e.stopPropagation(); drag.moved = false; }
		}, true);
		setAuto();
	}
})();
