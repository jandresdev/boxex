/* Boxex · cotizador en línea: pide el precio a WordPress y lo dibuja en la página. */
(function () {
	'use strict';
	var U = window.BXU;
	var form = U && U.qs('[data-bx-cotizador]');
	if (!form) return;

	var f = form.elements;
	var btn = U.qs('[data-q-btn]', form);
	var err = U.qs('[data-q-error]', form);
	var out = U.qs('[data-q-result]');
	var cards = U.qs('[data-q-cards]', out);
	var wa = U.qs('[data-q-wa]', out);
	var list = U.qs('datalist', form);
	var label = U.qs('[data-q-label]', btn);
	var idle = label.textContent;
	var cities = null, loading = null, busy = false;
	var locale = { es: 'es-CO', en: 'en-US', zh: 'zh-CN' }[U.lang] || 'es-CO';

	var MESSAGES = {
		bad_city: 'Elige la ciudad de destino de la lista.',
		bad_weight: 'Escribe el peso en libras, mayor que cero.',
		max_weight: 'El peso máximo por envío es de 110 libras.',
		bad_dims: 'Escribe las tres medidas en pulgadas o deja las tres vacías.',
		max_dims: 'Ningún lado puede superar 59 pulgadas y la suma de las tres no puede pasar de 118.',
		bad_value: 'Escribe el valor declarado solo con números.',
		max_value: 'El valor declarado máximo por envío es de USD 2.000.',
		no_rate: 'No tenemos una tarifa automática para este envío. Escríbenos por WhatsApp y te cotizamos.',
		rate: 'Has hecho muchas consultas. Inténtalo de nuevo en unos minutos.',
		upstream: 'No pudimos calcular el precio en este momento. Inténtalo de nuevo o escríbenos por WhatsApp.'
	};

	/* Eventos para analítica, sin datos personales. */
	function track(event, extra) {
		window.dataLayer = window.dataLayer || [];
		window.dataLayer.push(Object.assign({ event: event }, extra || {}));
	}

	function call(data) {
		var fd = new FormData();
		Object.keys(data).forEach(function (k) { fd.append(k, data[k]); });
		return fetch(window.BX.ajax, { method: 'POST', body: fd, credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.catch(function () { return { ok: false, code: 'upstream' }; });
	}

	function loadCities() {
		if (cities) return Promise.resolve(cities);
		if (loading) return loading;
		loading = call({ action: 'bx_quote_cities' }).then(function (res) {
			loading = null;
			if (!res.ok) return null;
			cities = {};
			var frag = document.createDocumentFragment();
			res.cities.forEach(function (c) {
				cities[U.norm(c[1])] = c[0];
				var o = document.createElement('option');
				o.value = c[1];
				frag.appendChild(o);
			});
			list.textContent = '';
			list.appendChild(frag);
			return cities;
		});
		return loading;
	}

	function cityId(map) {
		var typed = U.norm(f.city_name.value.trim());
		if (map[typed]) return map[typed];
		/* «Cali» sin departamento: vale si solo una ciudad se llama así. */
		var same = Object.keys(map).filter(function (k) { return k.split(' - ')[0] === typed; });
		return same.length === 1 ? map[same[0]] : 0;
	}

	function money(n, currency) {
		try {
			return new Intl.NumberFormat(locale, { style: 'currency', currency: currency, currencyDisplay: 'code' }).format(n);
		} catch (e) { return currency + ' ' + n.toFixed(2); }
	}

	function el(tag, cls, text) {
		var n = document.createElement(tag);
		if (cls) n.className = cls;
		if (text !== undefined) n.textContent = text;
		return n;
	}

	function fail(code) {
		out.hidden = true;
		err.textContent = U.t(MESSAGES[code] || MESSAGES.upstream);
		err.hidden = false;
		track('cotizacion_error', { codigo: code });
	}

	function render(res) {
		cards.textContent = '';
		res.productos.forEach(function (p) {
			var card = el('article', 'rounded-xl border border-brand-line bg-white p-6');
			var head = el('div', 'flex flex-wrap items-baseline justify-between gap-2');
			head.appendChild(el('h3', 'text-base font-semibold text-brand-blue', U.t(p.nombre)));
			head.appendChild(el('strong', 'text-2xl font-bold text-brand-blue', money(p.total, res.moneda)));
			card.appendChild(head);
			card.appendChild(el('p', 'mt-1 text-xs text-brand-blue/60', U.t('Peso a cobrar: {p}').replace('{p}', p.peso + ' ' + p.unidad)));
			var dl = el('ul', 'mt-4 border-t border-brand-line pt-3 text-sm text-brand-blue/80');
			p.conceptos.forEach(function (c) {
				var li = el('li', 'flex justify-between gap-4 py-1');
				li.appendChild(el('span', '', U.t(c.nombre)));
				li.appendChild(el('span', 'whitespace-nowrap font-medium', money(c.total, res.moneda)));
				dl.appendChild(li);
			});
			card.appendChild(dl);
			cards.appendChild(card);
		});
		/* El mensaje para el equipo va siempre en español. */
		var msg = 'Hola, Boxex. Coticé en la web un envío a ' + res.ciudad + ': ' + f.weight.value + ' lb' +
			(f.dim_l.value ? ', ' + f.dim_l.value + ' × ' + f.dim_w.value + ' × ' + f.dim_h.value + ' in' : '') +
			'. ' + res.productos.map(function (p) { return p.nombre + ' ' + res.moneda + ' ' + p.total.toFixed(2); }).join('; ') +
			'. Quiero confirmarlo.';
		wa.href = (window.BX.wa || 'https://wa.me/') + (window.BX.wa && window.BX.wa.indexOf('?') > -1 ? '&' : '?') + 'text=' + encodeURIComponent(msg);
		out.hidden = false;
		out.scrollIntoView({ block: 'nearest', behavior: U.reduced ? 'auto' : 'smooth' });
		track('cotizacion_ok', { productos: res.productos.length });
	}

	function setBusy(on) {
		busy = on;
		btn.disabled = on;
		label.textContent = on ? U.t('Calculando…') : idle;
	}

	form.addEventListener('focusin', loadCities, { once: true });

	form.addEventListener('submit', function (e) {
		e.preventDefault();
		if (busy) return;
		err.hidden = true;
		setBusy(true);
		track('cotizacion_iniciada');
		loadCities().then(function (map) {
			if (!map) { fail('upstream'); return null; }
			var id = cityId(map);
			if (!id) { fail('bad_city'); f.city_name.focus(); return null; }
			return call({
				action: 'bx_quote', city: id, weight: f.weight.value, length: f.dim_l.value,
				width: f.dim_w.value, height: f.dim_h.value, value: f.value.value, bx_website: f.bx_website.value
			}).then(function (res) { if (res.ok) render(res); else fail(res.code); });
		}).then(function () { setBusy(false); });
	});

	wa.addEventListener('click', function () { track('clic_whatsapp', { origen: 'cotizador' }); });
	U.qs('[data-q-casillero]', out).addEventListener('click', function () { track('clic_casillero', { origen: 'cotizador' }); });
})();
