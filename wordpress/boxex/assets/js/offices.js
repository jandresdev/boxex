/**
 * Oficinas: filtros, búsqueda, geolocalización y mapa MapLibre (módulo ES).
 * El marcado (lista) llega renderizado desde PHP; aquí solo se gestiona el estado.
 */
import * as maplibregl from '../vendor/maplibre/maplibre-gl.mjs';

const STYLE_URL = 'https://tiles.openfreemap.org/styles/liberty';
const PIN_SVG = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="m7.5 4.27 9 5.15"/></svg>';

const t = (s) => (window.BX && window.BX.i18n && Object.prototype.hasOwnProperty.call(window.BX.i18n, s) ? window.BX.i18n[s] : s);
const norm = (s) => String(s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();
const digits = (s) => String(s || '').replace(/\D/g, '');

function fmtPhone(e164) {
	const d = digits(e164);
	if (d.length === 11 && d[0] === '1') return `+1 (${d.slice(1, 4)}) ${d.slice(4, 7)} ${d.slice(7)}`;
	if (d.length === 12 && d.startsWith('57')) return `+57 (${d.slice(2, 5)}) ${d.slice(5, 8)} ${d.slice(8)}`;
	if (d.length === 11 && d.startsWith('502')) return `+502 ${d.slice(3, 7)} ${d.slice(7)}`;
	return e164;
}

function haversine(a, b) {
	const R = 6371, rad = (x) => (x * Math.PI) / 180;
	const dLat = rad(b.lat - a.lat), dLng = rad(b.lng - a.lng);
	const h = Math.sin(dLat / 2) ** 2 + Math.cos(rad(a.lat)) * Math.cos(rad(b.lat)) * Math.sin(dLng / 2) ** 2;
	return 2 * R * Math.asin(Math.sqrt(h));
}

function init(root) {
	let offices = [];
	try {
		offices = JSON.parse(root.querySelector('#bx-offices-data')?.textContent || '[]');
	} catch (e) {
		return;
	}
	if (!offices.length) return;

	const $ = (s) => root.querySelector(s);
	const items = new Map([...root.querySelectorAll('[data-office]')].map((li) => [li.dataset.office, li]));
	const state = { country: 'all', q: '', selected: null, tilt: false, user: null, visible: new Set(offices.map((o) => o.id)) };
	const card = $('[data-card]');
	const box = $('[data-mapbox]');
	let map = null, markers = new Map(), userMarker = null, mapFailed = false;

	const boundsOf = (list) => {
		const b = new maplibregl.LngLatBounds();
		list.forEach((o) => b.extend([o.lng, o.lat]));
		return b;
	};

	function applyFilters() {
		const q = norm(state.q);
		state.visible = new Set(
			offices.filter((o) => (state.country === 'all' || o.country === state.country) && (!q || norm(`${o.country} ${o.city} ${o.address}`).includes(q))).map((o) => o.id)
		);
		items.forEach((li, id) => { li.hidden = !state.visible.has(id); });
		const n = state.visible.size;
		$('[data-count]').textContent = `${n} ${t(n === 1 ? 'oficina' : 'oficinas')}`;
		$('[data-none]').hidden = n !== 0;
		markers.forEach(({ root: r }, id) => { r.style.display = state.visible.has(id) ? '' : 'none'; });
		if (state.selected && !state.visible.has(state.selected)) select(null);
		else if (!state.selected) fit();
	}

	function fit() {
		if (!map) return;
		const vis = offices.filter((o) => state.visible.has(o.id));
		if (!vis.length) return;
		map.fitBounds(boundsOf(vis), { padding: 64, maxZoom: vis.length === 1 ? 13 : 9, pitch: 0, bearing: 0, duration: 1600 });
	}

	function fillCard(o) {
		const set = (k, v) => { const el = card.querySelector(`[data-f="${k}"]`); if (el) el.textContent = v; };
		set('country', t(o.country));
		set('city', o.city);
		set('address', o.address);
		const p = card.querySelector('[data-f="precision"]');
		const exact = o.precision === 'exacta';
		p.textContent = t(exact ? 'Ubicación exacta' : 'Ubicación aproximada');
		p.className = 'inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-medium ' + (exact ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700');
		const near = card.querySelector('[data-f="near"]');
		if (state.user) {
			near.hidden = false;
			near.textContent = t('A {n} km de ti').replace('{n}', Math.round(haversine(state.user, o)));
		} else {
			near.hidden = true;
		}
		const tel = card.querySelector('[data-f="tel"]');
		tel.href = `tel:${o.tel}`;
		tel.querySelector('span').textContent = fmtPhone(o.tel);
		const wa = card.querySelector('[data-f="wa"]');
		wa.hidden = !o.whatsapp;
		if (o.whatsapp) wa.href = `https://wa.me/${digits(o.whatsapp)}?text=${encodeURIComponent(`Hola, Boxex ${o.city}. Quisiera más información.`)}`;
		const mail = card.querySelector('[data-f="mail"]');
		mail.hidden = !o.email;
		if (o.email) mail.href = `mailto:${o.email}`;
		card.querySelector('[data-f="dir"]').href = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(`${o.address}, ${o.country}`)}`;
		card.querySelector('[data-f="osm"]').href = `https://www.openstreetmap.org/?mlat=${o.lat}&mlon=${o.lng}#map=17/${o.lat}/${o.lng}`;
	}

	function select(id, { scroll = false } = {}) {
		state.selected = id;
		items.forEach((li, k) => {
			const on = k === id;
			li.dataset.active = String(on);
			li.querySelector('[data-select]')?.setAttribute('aria-pressed', String(on));
		});
		markers.forEach(({ pin, root: r }, k) => { pin.dataset.active = String(k === id); r.style.zIndex = k === id ? '3' : '1'; });
		const o = offices.find((x) => x.id === id);
		card.hidden = !o;
		if (!o) { fit(); return; }
		fillCard(o);
		if (map) {
			const compact = window.innerWidth < 640;
			map.flyTo({
				center: [o.lng, o.lat],
				padding: compact ? { top: 20, bottom: 250, left: 0, right: 0 } : { top: 0, bottom: 0, left: 0, right: 0 },
				zoom: o.precision === 'exacta' ? 16.2 : 14.2,
				pitch: state.tilt ? 60 : 0,
				bearing: state.tilt ? -17 : 0,
				duration: 2200,
				curve: 1.5,
			});
		}
		if (scroll) box.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'nearest' });
	}

	function failMap() {
		mapFailed = true;
		const t = $('[data-placeholder-text]');
		if (t) t.textContent = t('No pudimos cargar el mapa. Usa la lista o los enlaces “Cómo llegar”.');
		const ph = $('[data-placeholder]');
		if (ph) ph.hidden = false;
	}

	function buildMap() {
		if (map || mapFailed) return;
		try {
			maplibregl.setWorkerUrl(new URL('../vendor/maplibre/maplibre-gl-worker.mjs', import.meta.url).toString());
			map = new maplibregl.Map({
				container: $('[data-map]'),
				style: STYLE_URL,
				bounds: boundsOf(offices),
				fitBoundsOptions: { padding: 56 },
				attributionControl: { compact: true },
				maxPitch: 70,
			});
		} catch (e) {
			map = null;
			failMap();
			return;
		}
		map.addControl(new maplibregl.NavigationControl({ showCompass: false }), 'top-right');
		map.on('error', (e) => {
			if (!map.isStyleLoaded() && String(e?.error?.message || '').includes('style')) failMap();
		});
		map.once('load', () => { $('[data-placeholder]')?.setAttribute('hidden', ''); });
		offices.forEach((o) => {
			const el = document.createElement('div');
			el.className = 'office-marker';
			const pin = document.createElement('button');
			pin.type = 'button';
			pin.className = 'office-pin';
			pin.setAttribute('aria-label', `${o.city}: ${o.address}`);
			pin.innerHTML = PIN_SVG;
			pin.addEventListener('click', (ev) => { ev.stopPropagation(); select(o.id); });
			pin.addEventListener('mouseenter', () => { if (state.selected !== o.id) pin.dataset.hover = 'true'; });
			pin.addEventListener('mouseleave', () => { pin.dataset.hover = 'false'; });
			const label = document.createElement('span');
			label.className = 'office-pin-label';
			label.textContent = o.city;
			el.append(pin, label);
			const marker = new maplibregl.Marker({ element: el, anchor: 'center' }).setLngLat([o.lng, o.lat]).addTo(map);
			markers.set(o.id, { marker, root: el, pin });
		});
		new ResizeObserver(() => map && map.resize()).observe($('[data-map]'));
		applyFilters();
		if (state.selected) select(state.selected);
	}

	// Carga diferida del mapa cuando entra al viewport.
	if ('IntersectionObserver' in window) {
		const io = new IntersectionObserver((ents) => {
			if (ents.some((e) => e.isIntersecting)) { io.disconnect(); buildMap(); }
		}, { rootMargin: '300px' });
		io.observe(box);
	} else {
		buildMap();
	}

	// Eventos
	root.querySelectorAll('[data-country]').forEach((b) => {
		if (!b.matches('button')) return;
		b.addEventListener('click', () => {
			state.country = b.dataset.country;
			root.querySelectorAll('button[data-country]').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
			applyFilters();
		});
	});
	$('[data-q]').addEventListener('input', (e) => { state.q = e.target.value; applyFilters(); });
	items.forEach((li, id) => {
		li.querySelector('[data-select]')?.addEventListener('click', () => select(state.selected === id ? null : id, { scroll: true }));
		li.addEventListener('mouseenter', () => { const m = markers.get(id); if (m && state.selected !== id) m.pin.dataset.hover = 'true'; });
		li.addEventListener('mouseleave', () => { const m = markers.get(id); if (m) m.pin.dataset.hover = 'false'; });
	});
	$('[data-reset]').addEventListener('click', () => { select(null); });
	$('[data-card-close]').addEventListener('click', () => select(null));
	const tiltBtn = $('[data-tilt-toggle]');
	tiltBtn.addEventListener('click', () => {
		state.tilt = !state.tilt;
		tiltBtn.setAttribute('aria-pressed', String(state.tilt));
		if (map) map.easeTo({ pitch: state.tilt ? 60 : 0, bearing: state.tilt ? -17 : 0, duration: 900 });
	});
	const locBtn = $('[data-locate]');
	const locTxt = $('[data-locate-text]');
	locBtn.addEventListener('click', () => {
		if (!navigator.geolocation) { locTxt.textContent = t('Ubicación no disponible'); return; }
		locBtn.disabled = true;
		locTxt.textContent = t('Buscando…');
		navigator.geolocation.getCurrentPosition(
			(pos) => {
				state.user = { lat: pos.coords.latitude, lng: pos.coords.longitude };
				locBtn.disabled = false;
				locTxt.textContent = t('Oficina más cercana');
				buildMap();
				const el = document.createElement('div');
				el.className = 'user-dot';
				el.setAttribute('aria-label', t('Tu ubicación'));
				if (userMarker) userMarker.remove();
				if (map) userMarker = new maplibregl.Marker({ element: el }).setLngLat([state.user.lng, state.user.lat]).addTo(map);
				const nearest = offices.reduce((a, b) => (haversine(state.user, a) <= haversine(state.user, b) ? a : b));
				// Mostrar todas para que la cercana siempre sea visible.
				state.country = 'all'; state.q = '';
				$('[data-q]').value = '';
				root.querySelectorAll('button[data-country]').forEach((x) => x.setAttribute('aria-pressed', String(x.dataset.country === 'all')));
				applyFilters();
				select(nearest.id, { scroll: true });
			},
			() => {
				locBtn.disabled = false;
				locTxt.textContent = t('No pudimos ubicarte');
				setTimeout(() => { locTxt.textContent = t('Oficina más cercana'); }, 3500);
			},
			{ enableHighAccuracy: false, timeout: 10000, maximumAge: 300000 }
		);
	});

	if (location.hash === '#mapa') box.scrollIntoView();
}

document.querySelectorAll('[data-bx-offices]').forEach(init);
