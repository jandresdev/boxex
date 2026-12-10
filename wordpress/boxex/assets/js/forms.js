/* Boxex · formularios públicos (envío por AJAX a WordPress, respaldo por WhatsApp) y utilidades de formulario. */
(function () {
	'use strict';
	var U = window.BXU;

	/* ---------- Envío genérico ---------- */
	var INTERNAL = ['action', 'form', 'lang', 'bx_website', 'bx_t', 'consentimiento', 'confirmacion'];

	function bindForm(wrap) {
		var form = wrap.querySelector('form[data-bx-form]');
		if (!form || form.dataset.bound) return;
		form.dataset.bound = '1';
		var ok = wrap.querySelector('[data-success]');
		var fb = wrap.querySelector('[data-fallback]');
		var btn = form.querySelector('[data-submit]');
		var btnText = btn && btn.querySelector('[data-submit-text]');
		var sending = false;

		var swap = function (show) {
			form.hidden = show !== 'form';
			if (ok) ok.hidden = show !== 'ok';
			if (fb) fb.hidden = show !== 'fb';
			var target = show === 'form' ? form : (show === 'ok' ? ok : fb);
			if (target && target.scrollIntoView) target.scrollIntoView({ block: 'center', behavior: U.reduced ? 'auto' : 'smooth' });
		};
		var setSending = function (on) {
			sending = on;
			form.setAttribute('aria-busy', String(on));
			if (btn) { btn.disabled = on; if (btnText) btnText.textContent = on ? U.t('Enviando…') : btn.dataset.label; }
		};

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (sending) return;
			if (!form.checkValidity()) { form.reportValidity(); return; }
			var fd = new FormData(form);
			fd.append('action', 'bx_form');
			fd.append('form', form.dataset.bxForm);
			fd.append('lang', U.lang);
			var lines = [];
			fd.forEach(function (v, k) {
				if (INTERNAL.indexOf(k) > -1 || typeof v !== 'string' || !v.trim()) return;
				lines.push(k + ': ' + v.trim());
			});
			setSending(true);
			// PHP convierte espacios y puntos de los nombres de campo en «_»; por eso los campos
			// con etiqueta legible viajan como f[Etiqueta] (las claves interiores se conservan tal cual).
			var counts = {};
			fd.forEach(function (v, k) { counts[k] = (counts[k] || 0) + 1; });
			var out = new FormData();
			fd.forEach(function (v, k) {
				if (INTERNAL.indexOf(k) > -1 || k === 'autorizacion') { out.append(k, v); return; }
				out.append('f[' + k + ']' + (counts[k] > 1 ? '[]' : ''), v);
			});
			fetch(BX.ajax, { method: 'POST', body: out, credentials: 'same-origin' })
				.then(function (r) { return r.json().catch(function () { return { success: false, message: 'Respuesta no válida.' }; }); })
				.then(function (res) {
					setSending(false);
					if (res && res.success) { swap('ok'); return; }
					// Error de validación del servidor: se muestra el mensaje en el formulario.
					if (res && res.message && /^(Falta|El correo|Formulario)/.test(res.message)) { showError(form, res.message); return; }
					throw new Error('fail');
				})
				.catch(function () {
					setSending(false);
					var text = (wrap.dataset.intro || 'Hola, Boxex.') + '\n' + lines.join('\n');
					var pre = fb && fb.querySelector('[data-message]');
					var a = fb && fb.querySelector('[data-wa-link]');
					if (pre) pre.textContent = text;
					if (a) a.href = 'https://wa.me/' + (wrap.dataset.wa || '') + '?text=' + encodeURIComponent(text);
					swap('fb');
				});
		});
		var back = wrap.querySelector('[data-back]');
		if (back) back.addEventListener('click', function () { swap('form'); });
		var reset = wrap.querySelector('[data-reset]');
		if (reset) reset.addEventListener('click', function () { form.reset(); form.dispatchEvent(new Event('bx:reset')); swap('form'); });
	}

	function showError(form, msg) {
		var el = form.querySelector('[data-error]');
		if (!el) {
			el = document.createElement('p');
			el.setAttribute('data-error', '');
			el.setAttribute('role', 'alert');
			el.className = 'mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800';
			form.insertBefore(el, form.firstChild);
		}
		el.textContent = msg;
		el.scrollIntoView({ block: 'center' });
	}

	U.qsa('[data-bx-formwrap]').forEach(bindForm);
	window.BXForms = { bind: bindForm };

	/* ---------- Cotizar: mensaje preparado para WhatsApp ---------- */
	var quote = U.qs('[data-bx-quote]');
	if (quote) {
		var origin = quote.elements.origin, service = quote.elements.service;
		service.addEventListener('change', function () { origin.value = service.value === 'Exportación desde Colombia' ? 'Colombia' : 'Estados Unidos'; });
		quote.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!quote.checkValidity()) { quote.reportValidity(); return; }
			var f = quote.elements;
			var msg = 'Hola, Boxex. Quiero consultar una cotización.\n' +
				'Servicio: ' + f.service.value + '\n' +
				'Origen: ' + f.city.value.trim() + ', ' + f.origin.value + '\n' +
				'Destino: ' + f.toCity.value.trim() + ', ' + f.destination.value + '\n' +
				'Contenido: ' + f.content.value.trim() + '\n' +
				'Peso aproximado: ' + (f.weight.value ? f.weight.value + ' lb' : 'por confirmar') + '\n' +
				'Medidas: ' + (f.dimensions.value || 'por confirmar') + '\n' +
				'Por favor, confirmen cobertura, costo completo, condiciones y tiempo estimado.';
			var res = quote.querySelector('[data-result]');
			res.hidden = false;
			res.querySelector('[data-message]').textContent = msg;
			res.querySelector('[data-wa]').href = (BX.wa || 'https://wa.me/') + (BX.wa && BX.wa.indexOf('?') > -1 ? '&' : '?') + 'text=' + encodeURIComponent(msg);
			res.scrollIntoView({ block: 'nearest', behavior: U.reduced ? 'auto' : 'smooth' });
		});
	}

	/* ---------- Ayuda: formulario de contacto dinámico ---------- */
	var contact = U.qs('[data-bx-contact]');
	if (contact) {
		var form = contact.querySelector('form[data-bx-form]');
		var tabs = U.qsa('[data-topic]', contact);
		var panels = U.qsa('[data-topic-body]', contact);
		var asides = U.qsa('[data-topic-aside]', contact);
		var intro = contact.querySelector('[data-topic-intro]');
		var hint = contact.querySelector('[data-topic-hint]');
		var temaInput = form.elements['Tema'];
		var msgBox = form.elements['Mensaje'], counter = contact.querySelector('[data-count]');
		var wrap = contact.querySelector('[data-bx-formwrap]');

		var select = function (id) {
			tabs.forEach(function (t) {
				var on = t.dataset.topic === id;
				t.setAttribute('aria-checked', String(on));
				t.classList.toggle('border-brand-blue', on); t.classList.toggle('bg-brand-blue', on); t.classList.toggle('text-white', on);
				t.classList.toggle('shadow-[0_12px_30px_rgba(1,22,137,0.3)]', on);
				t.classList.toggle('border-brand-line', !on); t.classList.toggle('bg-white', !on); t.classList.toggle('text-brand-blue', !on);
			});
			panels.forEach(function (p) {
				var on = p.dataset.topicBody === id;
				p.hidden = !on;
				// Un fieldset deshabilitado no se envía ni se valida.
				U.qsa('fieldset[data-fields]', p).forEach(function (fs) { fs.disabled = !on; });
				p.classList.toggle('grid-rows-[1fr]', on);
			});
			asides.forEach(function (a) { a.hidden = a.dataset.topicAside !== id; });
			if (intro) intro.hidden = !!id;
			if (hint) hint.hidden = !!id;
			var t = tabs.filter(function (x) { return x.dataset.topic === id; })[0];
			if (temaInput) temaInput.value = t ? (t.dataset.value || t.dataset.label) : ''; // el valor enviado va siempre en español
			var sub = id && contact.querySelector('[data-topic-body="' + id + '"][data-form-topic]');
			contact.querySelector('[data-form-parts]').hidden = !sub;
			U.qsa('[data-form-parts] input, [data-form-parts] textarea, [data-form-parts] select, [data-form-parts] button', contact).forEach(function (el) {
				if (el.type !== 'hidden') el.disabled = !sub;
			});
			if (temaInput) temaInput.disabled = false;
			contact.dataset.current = id || '';
		};
		tabs.forEach(function (t) { t.addEventListener('click', function () { select(t.dataset.topic); }); });
		U.qsa('[data-pick-topic]', contact).forEach(function (b) { b.addEventListener('click', function () { select(b.dataset.pickTopic); }); });
		if (msgBox && counter) msgBox.addEventListener('input', function () { counter.textContent = msgBox.value.length; });
		if (wrap) wrap.dataset.intro = 'Hola, Boxex. Tengo una consulta.';
		form.addEventListener('submit', function () {
			var t = tabs.filter(function (x) { return x.dataset.topic === contact.dataset.current; })[0];
			if (t && wrap) wrap.dataset.intro = 'Hola, Boxex. Tengo una consulta sobre: ' + (t.dataset.value || t.dataset.label) + '.';
			if (t && t.dataset.wa) wrap.dataset.wa = t.dataset.wa;
		}, true);
		form.addEventListener('bx:reset', function () { select(''); if (counter) counter.textContent = '0'; });
		var q = new URLSearchParams(location.search).get('tema');
		select(q && tabs.some(function (t) { return t.dataset.topic === q; }) ? q : '');
	}
})();
