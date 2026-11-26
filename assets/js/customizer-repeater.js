/**
 * Damar Birawa V2 — Customizer Repeater
 */
/* global jQuery, wp */
(function ($) {
	'use strict';

	function syncValue($list) {
		var rows = [];
		$list.find('> .dbv2-repeater-row').each(function () {
			var row = {};
			$(this).find('[data-name]').each(function () {
				var $el = $(this);
				if ($el.is(':checkbox')) {
					row[$el.data('name')] = $el.is(':checked') ? '1' : '';
				} else {
					row[$el.data('name')] = $el.val();
				}
			});
			rows.push(row);
		});
		$list.closest('.customize-control').find('.dbv2-repeater-value').val(JSON.stringify(rows)).trigger('change');
	}

	function updateRowTitle($row) {
		var title = '';
		$row.find('[data-name]').each(function () {
			if (!title && $(this).is('input[type=text],select') && $(this).val()) {
				title = $(this).val();
			}
		});
		$row.find('.dbv2-repeater-row-title').text(title || 'Item');
	}

	function initList($list) {
		// sortable
		if ($list.hasClass('ui-sortable')) {
			$list.sortable('destroy');
		}
		$list.sortable({
			items: '> .dbv2-repeater-row',
			handle: '.dbv2-repeater-row-head',
			update: function () {
				syncValue($list);
			}
		});
	}

	function initMedia($scope) {
		var frame = null;
		$scope.on('click', '.dbv2-image-choose', function (e) {
			e.preventDefault();
			var $btn = $(this);
			var $wrap = $btn.closest('.dbv2-repeater-image');
			if (frame) {
				frame.close();
			}
			frame = wp.media({ title: 'Pilih Gambar', multiple: false, library: { type: 'image' } });
			frame.on('select', function () {
				var att = frame.state().get('selection').first().toJSON();
				var url = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
				$wrap.find('input[data-name]').val(url).trigger('change');
				$wrap.find('.dbv2-repeater-image-preview').show().find('img').attr('src', url);
				$wrap.find('.dbv2-image-remove').show();
			});
			frame.open();
		});
		$scope.on('click', '.dbv2-image-remove', function (e) {
			e.preventDefault();
			var $wrap = $(this).closest('.dbv2-repeater-image');
			$wrap.find('input[data-name]').val('').trigger('change');
			$wrap.find('.dbv2-repeater-image-preview').hide();
			$(this).hide();
		});
	}

	$(function () {
		var $controls = $('.customize-control-dbv2_repeater');

		$controls.each(function () {
			var $control = $(this);
			var $list = $control.find('.dbv2-repeater');
			initList($list);
			initMedia($control);

			// toggle row
			$control.on('click', '.dbv2-repeater-toggle', function () {
				$(this).closest('.dbv2-repeater-row').toggleClass('open').find('.dbv2-repeater-row-body').toggle();
			});

			// add row
			$control.on('click', '.dbv2-repeater-add', function (e) {
				e.preventDefault();
				var tpl = $control.find('.dbv2-repeater-row-template').html().replace(/__INDEX__/g, String(Date.now()));
				var $row = $(tpl);
				$row.addClass('open').find('.dbv2-repeater-row-body').show();
				$list.append($row);
				syncValue($list);
			});

			// remove row
			$control.on('click', '.dbv2-repeater-remove', function (e) {
				e.preventDefault();
				if (window.confirm('Hapus item ini?')) {
					$(this).closest('.dbv2-repeater-row').remove();
					syncValue($list);
				}
			});

			// input changes
			$control.on('change input', '[data-name]', function () {
				updateRowTitle($(this).closest('.dbv2-repeater-row'));
				syncValue($list);
			});

			// init open state untuk baris pertama
			$list.find('> .dbv2-repeater-row').first().addClass('open').find('.dbv2-repeater-row-body').show();
		});
	});
})(jQuery);
