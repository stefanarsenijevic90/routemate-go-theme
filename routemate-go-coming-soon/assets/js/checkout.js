/* Checkout: plutajuće labele, kupon, provera polja, prozor sa detaljima porudžbine. */
jQuery(function ($) {
	function filled(el) {
		var row = el.closest('.form-row');
		if (row) { row.classList.toggle('is-filled', el.value !== ''); }
	}
	function refresh() { $('.rm-fields').find('input, select').each(function () { filled(this); }); }
	$(document.body).on('input change blur', '.rm-fields input, .rm-fields select', function () { filled(this); });
	$(document.body).on('country_to_state_changed updated_checkout', function () { setTimeout(refresh, 0); });
	refresh();
	setTimeout(refresh, 600); // Automatsko popunjavanje browsera.

	/* Bez posebne adrese za naplatu, billing polja (koja čita Stripe) prate adresu za isporuku. */
	var splitKeys = ['first_name', 'last_name', 'address_1', 'address_2', 'city', 'state', 'postcode', 'country'];
	function mirror() {
		var box = $('#rm-diff-billing');
		if (!box.length || box.is(':checked')) { return; }
		$.each(splitKeys, function (i, key) {
			var from = $('#shipping_' + key), to = $('#billing_' + key);
			if (!from.length || !to.length || to.val() === from.val()) { return; }
			to.val(from.val());
			if (to.is('select')) { to.trigger('change.select2'); }
		});
	}
	$(document.body).on('input change', '.woocommerce-shipping-fields :input', mirror);
	$(document.body).on('updated_checkout country_to_state_changed', function () { setTimeout(mirror, 0); });
	$(document.body).on('click', '#place_order', mirror);
	$(document.body).on('change', '#rm-diff-billing', function () {
		var on = this.checked;
		$('.rm-billing').prop('hidden', !on);
		if (on) {
			// Kopija adrese za isporuku se prazni, da kupac upiše pravu adresu za naplatu.
			var same = $('#billing_address_1').val() === $('#shipping_address_1').val() && $('#billing_postcode').val() === $('#shipping_postcode').val();
			if (same) { $.each(splitKeys, function (i, key) { if (key !== 'country') { $('#billing_' + key).val('').trigger('change'); } }); }
			refresh();
		} else {
			mirror();
			$('.rm-billing .form-row').removeClass('has-error').find('.rm-error').remove();
		}
		$(document.body).trigger('update_checkout');
	});
	mirror();

	/* Iznos na dugmetu: "Pay $X" (kod pouzeća "Place order"). */
	var note = null;
	function payLabel() {
		var total = $('#rm-summary-body').data('total');
		var method = $('input[name="payment_method"]:checked').val();
		var text = method === 'cod' || !total ? 'Place order' : 'Pay ' + $('#rm-summary-body').attr('data-total');
		$('#place_order').text(text).attr('data-value', text).val(text);
	}
	function showNote() {
		if (!note) { return; }
		$('.rm-coupon__msg').text(note.text).toggleClass('is-error', note.error);
		if (note.error) { $('#rm-code').val(note.code).attr('aria-invalid', 'true'); }
		note = null;
	}
	$(document.body).on('updated_checkout payment_method_selected', function () {
		payLabel();
		showNote();
		var count = $('#rm-summary-body').attr('data-count');
		if (count) { $('.rm-count').text(count); }
		if (count === '0') { window.location.reload(); }
	});
	payLabel();

	/* Kupon bez napuštanja forme (WooCommerce AJAX). */
	function coupon(action, nonce, data, done) {
		data.security = nonce;
		$.post(wc_checkout_params.wc_ajax_url.toString().replace('%%endpoint%%', action), data, function (html) {
			done($('<div>').html(html));
			$(document.body).trigger('update_checkout');
		});
	}
	function apply() {
		var code = $.trim($('#rm-code').val());
		// Prazno polje: greška kao u dizajnu, bez zahteva.
		if (!code) { $('.rm-coupon__msg').text('Enter a discount code.').addClass('is-error'); $('#rm-code').attr('aria-invalid', 'true').trigger('focus'); return; }
		coupon('apply_coupon', wc_checkout_params.apply_coupon_nonce, { coupon_code: code, billing_email: $('#billing_email').val() }, function (res) {
			var error = res.find('.is-error, .woocommerce-error').add(res.filter('.is-error, .woocommerce-error'));
			// Po dizajnu ponovni Apply istog koda samo potvrđuje popust, bez greške.
			if (/already applied/i.test(error.text())) { error = $(); }
			note = error.length ? { text: $.trim(error.first().text()), error: true, code: code } : { text: 'Discount applied.', error: false };
		});
	}
	$(document.body).on('click', '.rm-co-sum .rm-apply', function (e) { e.preventDefault(); apply(); });
	$(document.body).on('keydown', '.rm-co-sum #rm-code', function (e) { if (e.key === 'Enter') { e.preventDefault(); apply(); } });
	$(document.body).on('input', '.rm-co-sum #rm-code', function () { $(this).removeAttr('aria-invalid'); $('.rm-coupon__msg').text(''); });
	$(document.body).on('click', '.rm-co-sum .rm-badge', function (e) {
		e.preventDefault();
		coupon('remove_coupon', wc_checkout_params.remove_coupon_nonce, { coupon: $(this).attr('data-code') }, function () {});
	});

	/*
	 * Odbijena kartica vodi na ekran "Payment failed" iz dizajna (adresu šalje inc/checkout.php).
	 * Odgovor se menja pre nego što ga WooCommerce obradi, da crvena poruka ne bljesne pre preusmeravanja.
	 */
	$.ajaxPrefilter(function (options) {
		if (!/wc-ajax=checkout/.test(options.url)) { return; }
		var previous = options.dataFilter;
		options.dataFilter = function (raw, type) {
			var data = previous ? previous.apply(this, arguments) : raw;
			try {
				var result = JSON.parse(data);
				var url = result.result === 'failure' && $('<div>').html(result.messages).find('[data-rm-failed]').attr('data-rm-failed');
				if (url && new URL(url, window.location.href).origin === window.location.origin) {
					return JSON.stringify({ result: 'success', redirect: url });
				}
			} catch (e) {}
			return data;
		};
	});

	/* Poruke ispod polja, kao u dizajnu. */
	function validate(el) {
		var row = $(el).closest('.form-row');
		var error = '';
		if (row.hasClass('validate-required') && !$.trim(el.value)) { error = 'This field is required.'; }
		else if (el.value && el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value)) { error = 'Enter a valid email address.'; }
		else if (el.value && /_postcode$/.test(el.id) && $('#' + el.id.replace('postcode', 'country')).val() === 'US' && !/^\d{5}(-\d{4})?$/.test(el.value)) { error = 'Enter a five-digit ZIP code.'; }
		row.toggleClass('has-error', !!error).find('.rm-error').remove();
		if (error) { $('<small class="rm-error" role="alert">').text(error).appendTo(row); }
		return !error;
	}
	var inputs = '.rm-fields input:not([type=hidden]), .rm-fields select';
	$(document.body).on('input change', inputs, function () { if ($(this).closest('.form-row').hasClass('has-error')) { validate(this); } });
	$('form.rm-co-form').on('checkout_place_order', function () {
		var bad = $(this).find(inputs).filter(':visible').filter(function () { return !validate(this); });
		if (bad.length) { bad.first().trigger('focus'); return false; }
		return true;
	});

	/* Order details: zamućena pozadina, blago gašenje, kopiranje broja porudžbine. */
	var dialog = document.querySelector('.rm-order');
	if (dialog) {
		var timer, copyTimer, outsideStart = false;
		var scroll = dialog.querySelector('.rm-om__scroll');
		var copy = dialog.querySelector('[data-copy]');
		var label = copy.innerHTML;
		var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
		var close = function () {
			if (!dialog.open || dialog.classList.contains('closing')) { return; }
			if (reduce.matches) { dialog.close(); return; }
			dialog.classList.add('closing');
			timer = setTimeout(function () { dialog.close(); }, 300);
		};
		var outside = function (e) {
			var r = dialog.getBoundingClientRect();
			return e.target === dialog && (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom);
		};
		$('[data-open-order]').on('click', function () {
			dialog.showModal();
			scroll.scrollTop = 0;
			scroll.tabIndex = scroll.scrollHeight > scroll.clientHeight ? 0 : -1;
			dialog.querySelector('.rm-om__x').focus({ preventScroll: true });
		});
		dialog.addEventListener('pointerdown', function (e) { outsideStart = outside(e); });
		dialog.addEventListener('click', function (e) { if (e.target.closest('[data-close]') || (outsideStart && outside(e))) { close(); } });
		dialog.addEventListener('cancel', function (e) { e.preventDefault(); close(); });
		dialog.addEventListener('close', function () { clearTimeout(timer); dialog.classList.remove('closing'); });
		copy.addEventListener('click', function () {
			if (!navigator.clipboard) { return; }
			navigator.clipboard.writeText(copy.dataset.copy).then(function () {
				copy.textContent = 'Order number copied';
				clearTimeout(copyTimer);
				copyTimer = setTimeout(function () { copy.innerHTML = label; }, 1600);
			});
		});
	}
});
