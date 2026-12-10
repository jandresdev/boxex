/* Boxex · rastreo: consulta la guía a través de WordPress y dibuja el historial en la página. */
(function () {
	'use strict';
	var U = window.BXU;
	var form = U && U.qs('[data-bx-track]');
	if (!form) return;

	var input = form.elements.nrogui;
	var btn = U.qs('[data-track-btn]', form);
	var wrap = U.qs('[data-track-result]');
	var err = U.qs('[data-track-error]', wrap);
	var data = U.qs('[data-track-data]', wrap);
	var list = U.qs('[data-track-list]', wrap);
	var guiaEl = U.qs('[data-track-guia]', wrap);
	var idle = btn.textContent;
	var busy = false;
	var locale = { es: 'es-CO', en: 'en-US', zh: 'zh-CN' }[U.lang] || 'es-CO';

	function fecha(s) {
		var m = /^(\d{4})-(\d{2})-(\d{2})/.exec(s || '');
		if (!m) return s || '';
		try {
			return new Intl.DateTimeFormat(locale, { day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC' }).format(new Date(Date.UTC(+m[1], +m[2] - 1, +m[3])));
		} catch (e) { return s; }
	}

	function show(msg) {
		wrap.hidden = false;
		data.hidden = true;
		err.textContent = msg;
		err.hidden = false;
	}

	function item(name, date, state) {
		var li = document.createElement('li');
		li.className = 'relative pb-6 pl-6 last:pb-0';
		var dot = document.createElement('span');
		dot.setAttribute('aria-hidden', 'true');
		dot.className = 'absolute -left-[9px] top-1 size-4 rounded-full border-2 ' + (state === 'pending' ? 'border-brand-line bg-white' : state === 'last' ? 'border-brand-gold bg-brand-gold' : 'border-brand-blue bg-brand-blue');
		var t = document.createElement('p');
		t.className = 'text-[15px] font-semibold ' + (state === 'pending' ? 'text-brand-blue/50' : 'text-brand-blue');
		t.textContent = name;
		li.appendChild(dot);
		li.appendChild(t);
		if (date) {
			var d = document.createElement('p');
			d.className = 'text-xs text-brand-blue/60';
			d.textContent = date;
			li.appendChild(d);
		}
		return li;
	}

	function render(res) {
		list.textContent = '';
		var ev = res.estatus || [];
		var delivered = ev.some(function (e) { return /^entregad/i.test(e.nombre); });
		ev.forEach(function (e, i) {
			list.appendChild(item(U.t(e.nombre), fecha(e.fecha), i === ev.length - 1 ? 'last' : 'done'));
		});
		if (!delivered) list.appendChild(item(U.t('Pendiente de entregar'), '', 'pending'));
		guiaEl.textContent = U.t('Guía {g}').replace('{g}', res.guia);
		err.hidden = true;
		data.hidden = false;
		wrap.hidden = false;
		wrap.scrollIntoView({ behavior: U.reduced ? 'auto' : 'smooth', block: 'nearest' });
	}

	function lookup(guia) {
		guia = String(guia || '').trim();
		if (!/^[A-Za-z0-9\-]{3,40}$/.test(guia)) { show(U.t('Número de guía no válido.')); return; }
		if (busy) return;
		busy = true;
		btn.disabled = true;
		btn.textContent = U.t('Consultando…');
		var fd = new FormData();
		fd.append('action', 'bx_track');
		fd.append('guia', guia);
		fetch(window.BX.ajax, { method: 'POST', body: fd, credentials: 'same-origin' })
			.then(function (r) { return r.json().catch(function () { return { ok: false, code: 'upstream' }; }); })
			.then(function (res) {
				if (res && res.ok) return render(res);
				var code = res && res.code;
				show(U.t(code === 'notfound' ? 'Guía no encontrada. Revisa el número e inténtalo de nuevo.'
					: code === 'rate' ? 'Has hecho muchas consultas. Inténtalo de nuevo en unos minutos.'
					: code === 'invalid' ? 'Número de guía no válido.'
					: 'No pudimos consultar el sistema en este momento. Inténtalo de nuevo en unos minutos.'));
			})
			.catch(function () { show(U.t('No pudimos consultar el sistema en este momento. Inténtalo de nuevo en unos minutos.')); })
			.then(function () { busy = false; btn.disabled = false; btn.textContent = idle; });
	}

	form.addEventListener('submit', function (e) {
		e.preventDefault();
		lookup(input.value);
		try { history.replaceState(null, '', '?nrogui=' + encodeURIComponent(input.value.trim())); } catch (x) { /* sin historial */ }
	});

	/* Compatibilidad con enlaces del formulario anterior: /rastreo?nrogui=XXXX */
	var q = new URLSearchParams(window.location.search).get('nrogui');
	if (q) { input.value = q; lookup(q); }
})();
