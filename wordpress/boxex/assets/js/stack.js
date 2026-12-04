/* Boxex · Servicios: tarjetas apiladas con profundidad al hacer scroll. */
(function () {
	'use strict';
	var list = document.querySelector('[data-bx-stack]');
	if (!list || window.BXU.reduced) return;
	var items = window.BXU.qsa('[data-stack-item]', list);
	var frame = 0;
	var update = function () {
		frame = 0;
		var vh = window.innerHeight;
		items.forEach(function (item, i) {
			var card = item.querySelector('[data-stack-card]');
			var shade = item.querySelector('[data-stack-shade]');
			var art = item.querySelector('[data-stack-art]');
			if (!card || !shade || !art) return;
			var rect = card.getBoundingClientRect();
			var stickyTop = parseFloat(getComputedStyle(item).top) || 0;
			var enter = Math.min(1, Math.max(0, (vh - rect.top) / (vh - stickyTop)));
			art.style.transform = 'translate3d(0,' + ((1 - enter) * 60) + 'px,0) scale(' + (1.12 - enter * 0.12) + ')';
			var next = items[i + 1] && items[i + 1].querySelector('[data-stack-card]');
			var covered = 0;
			if (next) covered = Math.min(1, Math.max(0, (rect.bottom - next.getBoundingClientRect().top) / rect.height));
			var depth = items.length - 1 - i;
			card.style.transform = 'scale(' + (1 - covered * 0.04 * Math.min(depth, 2)) + ')';
			shade.style.opacity = String(covered * 0.45);
		});
	};
	var onScroll = function () { if (!frame) frame = requestAnimationFrame(update); };
	update();
	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onScroll);
})();
