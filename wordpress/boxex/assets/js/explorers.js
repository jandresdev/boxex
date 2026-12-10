/* Boxex · exploradores: destinos, condiciones, documentos legales, pagos e indicadores. */
(function () {
	'use strict';
	var U = window.BXU;
	/* Texto en el que se busca: el original en español y, en otros idiomas, también el texto visible traducido. */
	var hay = function (el) { if (U.lang === 'es') return el.dataset.text; if (el._vt === undefined) el._vt = U.norm(el.textContent); return el.dataset.text + ' ' + el._vt; };

	/* =================== Destinos: filtro por modalidad =================== */
	var dest = U.qs('[data-bx-destinos]');
	if (dest) {
		var btns = U.qsa('[data-mode]', dest);
		var cards = U.qsa('[data-destino]', dest);
		var empty = dest.querySelector('[data-empty]');
		btns.forEach(function (b) {
			b.addEventListener('click', function () {
				var mode = b.dataset.mode, shown = 0;
				btns.forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
				cards.forEach(function (c) {
					var ok = mode === 'Todos' || (c.dataset.modes || '').split('|').indexOf(mode) > -1;
					c.hidden = !ok; if (ok) shown++;
				});
				if (empty) empty.hidden = shown > 0;
			});
		});
	}

	/* =================== Condiciones: búsqueda, acordeones e índice =================== */
	var cond = U.qs('[data-bx-conditions]');
	if (cond) {
		var items = U.qsa('[data-item]', cond);
		var sections = U.qsa('section[data-cat]', cond);
		var search = cond.querySelector('[data-search]');
		var clear = cond.querySelector('[data-clear]');
		var status = cond.querySelector('[data-status]');
		var toggleAll = cond.querySelector('[data-toggle-all]');

		var setOpen = function (item, open) {
			var b = item.querySelector('[data-acc]'), p = item.querySelector('[data-panel]');
			b.setAttribute('aria-expanded', String(open));
			p.classList.toggle('grid-rows-[1fr]', open);
			p.classList.toggle('grid-rows-[0fr]', !open);
			var inner = p.querySelector('.bx-prose');
			if (inner) { if (open) inner.removeAttribute('inert'); else inner.setAttribute('inert', ''); }
		};
		items.forEach(function (it) {
			it.querySelector('[data-acc]').addEventListener('click', function () { setOpen(it, it.querySelector('[data-acc]').getAttribute('aria-expanded') !== 'true'); });
		});
		if (toggleAll) toggleAll.addEventListener('click', function () {
			var openAll = toggleAll.dataset.state !== 'open';
			items.forEach(function (it) { setOpen(it, openAll); });
			toggleAll.dataset.state = openAll ? 'open' : '';
			toggleAll.textContent = U.t(openAll ? 'Contraer todo' : 'Expandir todo');
		});
		var q = '';
		var applySearch = function () {
			q = U.norm(search.value.trim());
			clear.hidden = !q;
			var total = 0;
			items.forEach(function (it) {
				var hit = !q || hay(it).indexOf(q) > -1;
				it.hidden = !hit; if (hit) { total++; if (q) setOpen(it, true); }
			});
			sections.forEach(function (s) { s.hidden = !U.qsa('[data-item]:not([hidden])', s).length; });
			status.hidden = !q;
			status.textContent = !q ? '' : (total === 0 ? U.t('No encontramos coincidencias. Prueba con otra palabra o escríbenos desde Ayuda y contacto.') : U.t(total === 1 ? '{n} resultado para “{q}”.' : '{n} resultados para “{q}”.').replace('{n}', total).replace('{q}', search.value.trim()));
		};
		search.addEventListener('input', applySearch);
		clear.addEventListener('click', function () { search.value = ''; applySearch(); search.focus(); });

		// El índice marca la categoría que se está leyendo.
		var links = U.qsa('[data-cat-link]', cond);
		if ('IntersectionObserver' in window) {
			var io = new IntersectionObserver(function (en) {
				var v = en.filter(function (e) { return e.isIntersecting; }).sort(function (a, b) { return a.boundingClientRect.top - b.boundingClientRect.top; })[0];
				if (!v) return;
				links.forEach(function (l) { l.setAttribute('aria-current', String(l.dataset.catLink === v.target.dataset.cat)); });
			}, { rootMargin: '-160px 0px -60% 0px' });
			sections.forEach(function (s) { io.observe(s); });
		}
	}

	/* =================== Aspectos legales: búsqueda, filtros y vista previa =================== */
	var legal = U.qs('[data-bx-legal]');
	if (legal) {
		var docs = U.qsa('[data-doc]', legal);
		var cats = U.qsa('button[data-cat]', legal);
		var lsearch = legal.querySelector('[data-search]'), lclear = legal.querySelector('[data-clear]'), lstatus = legal.querySelector('[data-status]');
		var cat = 'all';
		var filter = function () {
			var q = U.norm(lsearch.value.trim()), n = 0;
			lclear.hidden = !q;
			docs.forEach(function (d) {
				var ok = (cat === 'all' || d.dataset.cat === cat) && (!q || hay(d).indexOf(q) > -1);
				d.hidden = !ok; if (ok) n++;
			});
			lstatus.textContent = n === 0 ? U.t('No encontramos documentos con esa búsqueda.') : (q ? U.t(n === 1 ? '{n} documento para “{q}”.' : '{n} documentos para “{q}”.').replace('{q}', lsearch.value.trim()) : U.t(n === 1 ? '{n} documento.' : '{n} documentos.')).replace('{n}', n);
		};
		cats.forEach(function (b) { b.addEventListener('click', function () { cat = b.dataset.cat; cats.forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); }); filter(); }); });
		lsearch.addEventListener('input', filter);
		lclear.addEventListener('click', function () { lsearch.value = ''; filter(); lsearch.focus(); });

		var dlg = legal.querySelector('[data-dialog]');
		if (dlg && dlg.showModal) {
			var frame = dlg.querySelector('[data-dialog-frame]');
			U.qsa('[data-preview]', legal).forEach(function (b) {
				b.addEventListener('click', function () {
					dlg.querySelector('[data-dialog-title]').textContent = b.dataset.title;
					dlg.querySelector('[data-dialog-open]').href = b.dataset.preview;
					frame.src = b.dataset.preview + '#view=FitH';
					dlg.showModal();
				});
			});
			dlg.querySelector('[data-dialog-close]').addEventListener('click', function () { dlg.close(); });
			dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
			dlg.addEventListener('close', function () { frame.removeAttribute('src'); });
		}
	}

	/* =================== Pagos: pestañas con formulario oficial =================== */
	var pay = U.qs('[data-bx-paytabs]');
	if (pay) {
		var tabs = U.qsa('[role=tab]', pay), panels = U.qsa('[data-panel]', pay);
		var mount = function (panel) {
			var f = panel.querySelector('iframe');
			if (!f) return;
			if (!f.getAttribute('src')) f.setAttribute('src', f.dataset.src);
			if (!f.dataset.bound) {
				f.dataset.bound = '1';
				f.addEventListener('load', function () {
					f.classList.remove('opacity-0'); f.classList.add('opacity-100');
					var l = panel.querySelector('[data-loader]'); if (l) l.remove();
				});
			}
		};
		var pick = function (id) {
			tabs.forEach(function (t) { var on = t.dataset.pay === id; t.setAttribute('aria-selected', String(on)); t.tabIndex = on ? 0 : -1; });
			panels.forEach(function (p) { var on = p.dataset.panel === id; p.hidden = !on; if (on) mount(p); });
		};
		tabs.forEach(function (t, i) {
			t.addEventListener('click', function () { pick(t.dataset.pay); });
			t.addEventListener('keydown', function (e) {
				if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
				e.preventDefault();
				var n = tabs[(i + (e.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length];
				pick(n.dataset.pay); n.focus();
			});
		});
		pick(tabs[0].dataset.pay);
	}

	/* =================== PQR: botón de indicadores =================== */
	var ind = U.qs('[data-bx-indicators]');
	if (ind) {
		var tg = ind.querySelector('[data-toggle]'), pn = ind.querySelector('[role=region]');
		tg.addEventListener('click', function () {
			var open = tg.getAttribute('aria-expanded') !== 'true';
			tg.setAttribute('aria-expanded', String(open));
			pn.hidden = !open;
		});
	}
})();
