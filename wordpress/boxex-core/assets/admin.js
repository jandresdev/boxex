/* Selector de medios para los campos de imagen y archivo del panel Boxex. */
(function ($) {
	'use strict';
	$(document).on('click', '.bxc-media .bxc-pick', function (e) {
		e.preventDefault();
		var $box = $(this).closest('.bxc-media');
		var kind = $box.data('type');
		var isImage = kind === 'image';
		var frame = wp.media({
			title: isImage ? 'Elegir imagen' : (kind === 'video' ? 'Elegir o subir video' : 'Elegir archivo'),
			button: { text: 'Usar este archivo' },
			library: isImage ? { type: 'image' } : (kind === 'video' ? { type: 'video' } : {}),
			multiple: false
		});
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			$box.find('input[type=hidden]').val(a.id).trigger('change');
			var html = '';
			if (isImage) {
				var u = (a.sizes && a.sizes.medium ? a.sizes.medium.url : a.url);
				html = '<img class="bxc-thumb" src="' + u + '" alt="">' +
					'<span class="bxc-dim">' + a.width + ' × ' + a.height + ' px</span>';
			} else {
				html = '<code>' + $('<div>').text(a.filename || a.title).html() + '</code>';
			}
			$box.find('.bxc-preview').html(html);
			$box.find('.bxc-clear').show();
		});
		frame.open();
	});
	$(document).on('click', '.bxc-media .bxc-clear', function (e) {
		e.preventDefault();
		var $box = $(this).closest('.bxc-media');
		$box.find('input[type=hidden]').val('').trigger('change');
		$box.find('.bxc-preview').empty();
		$(this).hide();
	});
})(jQuery);
