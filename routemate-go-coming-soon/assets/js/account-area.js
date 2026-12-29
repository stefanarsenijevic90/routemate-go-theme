/* Korisnički panel: prozori, meni na telefonu, FAQ, štampa. */
(function () {
	document.addEventListener('click', function (e) {
		var t = e.target.closest('[data-dialog],[data-close],[data-print],.m-menu,.pd-question > button');
		if (!t) {
			if (e.target.matches('dialog.m-dialog')) { e.target.close(); }
			return;
		}
		if (t.dataset.dialog) {
			var d = document.getElementById(t.dataset.dialog);
			if (d && !d.open) { d.showModal(); }
		} else if (t.hasAttribute('data-close')) {
			t.closest('dialog').close();
		} else if (t.hasAttribute('data-print')) {
			window.print();
		} else {
			var open = t.getAttribute('aria-expanded') !== 'true';
			t.setAttribute('aria-expanded', open);
			if (!t.classList.contains('m-menu')) { t.nextElementSibling.setAttribute('aria-hidden', !open); }
		}
	});
	document.addEventListener('change', function (e) {
		if (!e.target.matches('[data-same]')) { return; }
		var on = e.target.checked;
		e.target.closest('form').querySelectorAll('.m-address input, .m-address select').forEach(function (el) {
			var from = document.querySelector('#address-billing [name="' + el.name.replace('shipping_', 'billing_') + '"]');
			if (on) { el.dataset.was = el.value; el.value = from ? from.value : ''; } else { el.value = el.dataset.was || ''; }
		});
	});
	var auto = document.querySelector('dialog[data-auto]');
	if (auto) {
		/* Poruka o grešci ide u sam prozor. */
		var err = document.querySelector('.m-body .woocommerce-error, .m-body .is-error');
		if (err) { auto.querySelector('.m-actions').before(err); }
		auto.showModal();
	}
})();
