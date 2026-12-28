(function ($) {
	// Starter package: select -> kartice.
	$('.variations_form select').each(function () {
		var $select = $(this);
		var $group = $('<div class="rm-packages" role="group"></div>');
		var rank = function (o) { var n = o.text.match(/\d+/); return n ? +n[0] : 0; }; // Device only, 6, 12, 24
		$select.find('option[value!=""]').get().sort(function (a, b) { return rank(a) - rank(b); }).forEach(function (el) {
			var label = $(el).text(), m = label.match(/^Device\s*\+?\s*(.+)$/i);
			var $b = $('<button type="button"></button>').attr('data-value', el.value);
			if (m) {
				$('<span>').text(/\+/.test(label) ? 'Device +' : 'Device').appendTo($b);
				$('<b>').text(m[1]).appendTo($b);
			} else {
				$('<span>').text('Device').appendTo($b);
				$('<b>').text(label.replace(/^Device\s*/i, '') || label).appendTo($b);
			}
			$b.appendTo($group);
		});
		var mark = function () {
			$group.children().each(function () {
				var on = this.getAttribute('data-value') === $select.val();
				var v = this.getAttribute('data-value');
				this.disabled = !$select.find('option').filter(function () { return this.value === v; }).length; // nema cenu
				$(this).toggleClass('is-selected', on).attr('aria-pressed', on);
			});
			$('[data-plan-only]').toggle($select.val() !== 'device-only');
		};
		$group.on('click', 'button', function () {
			$select.val(this.getAttribute('data-value')).trigger('change');
		});
		$select.addClass('rm-sr').attr('tabindex', -1).after($group).on('change', mark);
		$select.closest('form').on('woocommerce_update_variation_values', mark);
		mark();
	});

	// Količina: − / +
	$('form.cart .quantity').each(function () {
		var $q = $(this), $i = $q.find('input.qty');
		if ($i.attr('type') === 'hidden') { return; }
		$('<button type="button" class="rm-step" aria-label="Decrease quantity"></button>').prependTo($q);
		$('<button type="button" class="rm-step rm-step--plus" aria-label="Increase quantity"></button>').appendTo($q);
		$q.on('click', '.rm-step', function () {
			var v = parseInt($i.val(), 10) || 1, max = parseInt($i.attr('max'), 10) || 99;
			v += $(this).hasClass('rm-step--plus') ? 1 : -1;
			$i.val(Math.min(max, Math.max(1, v))).trigger('change');
		});
		var limit = function () { $q.children('.rm-step').first().prop('disabled', (parseInt($i.val(), 10) || 1) <= 1); };
		$i.on('change input', limit);
		limit();
	});
})(jQuery);
