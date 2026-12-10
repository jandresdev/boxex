/* Boxex · encuesta de satisfacción: una pregunta a la vez (mismas reglas del formulario oficial). */
(function () {
	'use strict';
	var U = window.BXU;
	var root = U.qs('[data-bx-survey]');
	if (!root) return;
	var form = root.querySelector('form[data-bx-form]');
	var steps = U.qsa('[data-step]', form);
	var total = steps.length;
	var back = form.querySelector('[data-back-step]');
	var next = form.querySelector('[data-submit]');
	var nextText = next.querySelector('[data-submit-text]');
	var nextIcon = next.querySelector('[data-submit-icon]');
	var err = form.querySelector('[data-error]');
	var RATING = { 1: U.t('Muy mala'), 2: U.t('Mala'), 3: ( U.lang === 'es' ? 'Regular' : U.t('Fair') ), 4: U.t('Buena'), 5: U.t('Excelente') };
	var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
	var OFFICES = {};
	U.qsa('[data-offices]', form).forEach(function (el) { OFFICES[el.dataset.offices] = el; });

	var A = { service: '', otherService: '', origin: '', office: '', otherCity: '', country: '', source: '', otherSource: '', difference: [], otherDifference: '', recommend: '', recommendWhy: '', rating: 0, contact: '', fullName: '', phone: '', email: '', privacy: false };
	var i = 0, timer = 0;

	var isValid = function (id) {
		switch (id) {
			case 'service': return !!A.service && (A.service !== 'Otro' || A.otherService.trim() !== '');
			case 'origin':
				if (!A.origin) return false;
				if (A.origin === 'Otra ciudad') return A.otherCity.trim() !== '';
				return !OFFICES[A.origin] || !!A.office;
			case 'country': return !!A.country;
			case 'source': return !!A.source && (A.source !== 'Otro' || A.otherSource.trim() !== '');
			case 'difference': return A.difference.length > 0 && (A.difference.indexOf('Otro') < 0 || A.otherDifference.trim() !== '');
			case 'recommend': return !!A.recommend && (A.recommend !== 'No' || A.recommendWhy.trim() !== '');
			case 'rating': return A.rating >= 1;
			case 'contact':
				if (!A.contact || A.contact === 'No') return true; // pregunta opcional
				return A.fullName.trim() !== '' && A.phone.trim() !== '' && EMAIL.test(A.email.trim()) && A.privacy;
		}
		return false;
	};
	var stepId = function () { return steps[i].dataset.step; };

	var payload = function () {
		var p = {
			'Servicio utilizado': A.service,
			'Ciudad o estado de origen': A.origin,
			'País de destino': A.country,
			'Cómo se enteró': A.source,
			'Diferencial de Boxex': A.difference.join(', '),
			'Recomendaría el servicio': A.recommend,
			'Calificación': A.rating + ' (' + RATING[A.rating] + ')'
		};
		if (A.service === 'Otro') p['Otro servicio'] = A.otherService.trim();
		if (A.office) p['Oficina específica'] = A.office;
		if (A.origin === 'Otra ciudad') p['Otra ciudad'] = A.otherCity.trim();
		if (A.source === 'Otro') p['Otro canal'] = A.otherSource.trim();
		if (A.difference.indexOf('Otro') > -1) p['Otro diferencial de Boxex'] = A.otherDifference.trim();
		if (A.recommend === 'No') p['Por qué no recomendaría'] = A.recommendWhy.trim();
		if (A.contact) p['Desea ser contactado'] = A.contact;
		if (A.contact === 'Sí') {
			p['Nombre completo'] = A.fullName.trim();
			p['Teléfono de contacto'] = A.phone.trim();
			p['Correo electrónico'] = A.email.trim();
			p['Acepta política de tratamiento de datos'] = 'Sí';
		}
		return p;
	};

	/* ---------- Pintar el estado ---------- */
	var paint = function () {
		U.qsa('[data-field]', form).forEach(function (b) {
			var f = b.dataset.field, v = b.dataset.value;
			var on = f === 'difference' ? A.difference.indexOf(v) > -1 : A[f] === v;
			b.setAttribute('aria-checked', String(on));
		});
		var show = function (el, on) { if (el) el.hidden = !on; };
		U.qsa('[data-other]', form).forEach(function (el) {
			var k = el.dataset.other;
			show(el, (k === 'service' && A.service === 'Otro') || (k === 'origin' && A.origin === 'Otra ciudad') || (k === 'source' && A.source === 'Otro') || (k === 'difference' && A.difference.indexOf('Otro') > -1) || (k === 'recommend' && A.recommend === 'No'));
		});
		Object.keys(OFFICES).forEach(function (c) { show(OFFICES[c], A.origin === c); });
		show(form.querySelector('[data-contact-fields]'), A.contact === 'Sí');
		U.qsa('[data-star]', form).forEach(function (s) {
			var n = +s.dataset.star, on = A.rating >= n, svg = s.querySelector('svg');
			s.setAttribute('aria-checked', String(A.rating === n));
			svg.classList.toggle('fill-brand-gold', on); svg.classList.toggle('text-brand-gold', on);
			svg.classList.toggle('fill-transparent', !on); svg.classList.toggle('text-brand-blue/25', !on);
		});
		var rl = form.querySelector('[data-rating-label]');
		if (rl) rl.innerHTML = A.rating ? '' : '<span class="text-base font-medium text-brand-blue/50">1 = Muy mala · 5 = Excelente</span>';
		if (rl && A.rating) rl.textContent = RATING[A.rating];
		nav();
	};
	var restart = function (el, cls) { el.classList.remove(cls); void el.offsetWidth; el.classList.add(cls); };
	var nav = function () {
		var last = i === total - 1, ok = isValid(stepId());
		var pct = Math.round(((i + (ok ? 1 : 0)) / total) * 100);
		form.querySelector('[data-n]').textContent = String(i + 1);
		form.querySelector('[data-pct]').textContent = pct + '%';
		form.querySelector('[data-fill]').style.width = pct + '%';
		form.querySelector('[data-bar]').setAttribute('aria-valuenow', String(i + 1));
		back.disabled = i === 0;
		next.disabled = !ok;
		next.dataset.label = last ? U.t('Enviar mi calificación') : U.t('Siguiente');
		if (!next.getAttribute('aria-busy')) nextText.textContent = next.dataset.label;
		nextIcon.innerHTML = last ? '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/><path d="m21.854 2.147-10.94 10.939"/></svg>' : nextIcon.innerHTML;
	};
	var go = function (n) {
		clearTimeout(timer);
		i = Math.min(total - 1, Math.max(0, n));
		steps.forEach(function (s, k) { s.hidden = k !== i; });
		if (!U.reduced) restart(steps[i], 'survey-step-in');
		var bub = form.querySelector('[data-bubble]');
		bub.textContent = steps[i].dataset.bubbleText || '';
		var m = form.querySelector('[data-mascot]');
		if (!U.reduced) restart(m, 'survey-hop');
		err.hidden = true;
		paint();
		if (n !== 0 || i !== 0) form.scrollIntoView({ block: 'nearest', behavior: U.reduced ? 'auto' : 'smooth' });
	};
	var autoAdvance = function () {
		if (!isValid(stepId())) return;
		clearTimeout(timer);
		timer = setTimeout(function () { go(i + 1); }, 380);
	};

	/* ---------- Eventos ---------- */
	form.addEventListener('click', function (e) {
		var b = e.target.closest('[data-field]');
		if (b && form.contains(b)) {
			var f = b.dataset.field, v = b.dataset.value;
			if (f === 'difference') {
				var k = A.difference.indexOf(v);
				if (k > -1) A.difference.splice(k, 1); else A.difference.push(v);
				paint();
				return;
			}
			if (f === 'origin') { A.origin = v; A.office = ''; A.otherCity = ''; }
			else A[f] = v;
			if (f === 'recommend' && v === 'Sí') A.recommendWhy = '';
			paint();
			var completes = (f === 'service' && v !== 'Otro') || (f === 'origin' && !OFFICES[v] && v !== 'Otra ciudad') || f === 'office' || f === 'country' || (f === 'source' && v !== 'Otro') || (f === 'recommend' && v === 'Sí');
			if (completes) autoAdvance();
			var other = form.querySelector('[data-other]:not([hidden])');
			if (!completes && other && steps[i].contains(other)) other.focus();
			return;
		}
		var s = e.target.closest('[data-star]');
		if (s) {
			A.rating = +s.dataset.star; paint();
			var svg = s.querySelector('svg');
			if (!U.reduced) restart(svg, 'survey-pop');
		}
	});
	var sync = { service: 'otherService', origin: 'otherCity', source: 'otherSource', difference: 'otherDifference', recommend: 'recommendWhy' };
	form.addEventListener('input', function (e) {
		var o = e.target.closest('[data-other]');
		if (o) { A[sync[o.dataset.other]] = o.value; nav(); return; }
		var c = e.target.closest('[data-c]');
		if (c) { A[c.dataset.c] = c.type === 'checkbox' ? c.checked : c.value; nav(); }
	});
	form.addEventListener('change', function (e) {
		var c = e.target.closest('[data-c]');
		if (c && c.type === 'checkbox') { A.privacy = c.checked; nav(); }
	});
	back.addEventListener('click', function () { go(i - 1); });

	// El envío real solo ocurre en la última pregunta y con datos válidos.
	form.addEventListener('submit', function (e) {
		if (i < total - 1) { e.preventDefault(); e.stopImmediatePropagation(); if (isValid(stepId())) go(i + 1); return; }
		if (!isValid(stepId())) { e.preventDefault(); e.stopImmediatePropagation(); err.hidden = false; err.textContent = U.t('Completa esta pregunta para continuar.'); return; }
		var host = form.querySelector('[data-hidden-fields]');
		host.innerHTML = '';
		var p = payload();
		Object.keys(p).forEach(function (k) {
			var inp = document.createElement('input');
			inp.type = 'hidden'; inp.name = k; inp.value = p[k];
			host.appendChild(inp);
		});
	}, true);

	/* ---------- Pantalla de gracias: estrellas y confeti ---------- */
	var ok = root.querySelector('[data-success]');
	if (ok) {
		new MutationObserver(function () {
			if (ok.hidden) return;
			var fs = ok.querySelector('[data-final-stars]');
			if (fs && !fs.children.length) {
				var star = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="size-7 fill-brand-gold text-brand-gold" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"/></svg>';
				fs.innerHTML = new Array(Math.max(1, A.rating) + 1).join(star);
			}
			var host = ok.querySelector('[data-confetti]');
			if (host && !host.children.length && !U.reduced) {
				var colors = ['#D4AF6A', '#011689', '#ffffff', '#f59e0b', '#8b5cf6'];
				for (var n = 0; n < 28; n++) {
					var s = document.createElement('span');
					s.className = 'survey-confetti absolute opacity-0';
					var size = 6 + (n % 4) * 3;
					s.style.cssText = '--x:' + Math.round(Math.cos(n * 2.4) * (90 + (n % 5) * 38)) + 'px;--y:' + Math.round(-80 - ((n * 37) % 190)) + 'px;--r:' + ((n % 2 ? 1 : -1) * (120 + n * 17)) + 'deg;--d:' + ((n % 7) * 0.06) + 's;background:' + colors[n % 5] + ';width:' + size + 'px;height:' + (size * 1.6) + 'px;border-radius:2px';
					host.appendChild(s);
				}
			}
		}).observe(ok, { attributes: true, attributeFilter: ['hidden'] });
	}

	go(0);
})();
