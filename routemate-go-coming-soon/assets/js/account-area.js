/* Korisnički panel: prozori, meni na telefonu, FAQ, štampa. */
(function () {
	/* Kao u dizajnu: fokus ide na prvo polje, a u potvrdama na „Cancel“. */
	function openDialog(d) {
		d.showModal();
		d.scrollTop = 0;
		var first = d.querySelector('input:not([type=hidden]),select,.m-secondary');
		if (first) { first.focus({ preventScroll: true }); }
	}
	/* Poruka o uspehu je kratko obaveštenje na dnu; poruke sa linkom i greške ostaju na stranici. */
	document.querySelectorAll('.member .woocommerce-message, .member .wc-block-components-notice-banner.is-success').forEach(function (n) {
		if (n.querySelector('a,button')) { return; }
		var toast = document.createElement('div');
		toast.className = 'm-toast';
		toast.setAttribute('role', 'status');
		n.closest('.member').appendChild(toast);
		toast.textContent = n.textContent.trim();
		n.remove();
		setTimeout(function () { toast.textContent = ''; }, 2600);
	});
	document.addEventListener('click', function (e) {
		var t = e.target.closest('[data-dialog],[data-close],[data-print],.m-menu,.pd-question > button');
		if (!t) { return; }
		if (t.dataset.dialog) {
			var d = document.getElementById(t.dataset.dialog);
			if (d && !d.open) { openDialog(d); }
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
		openDialog(auto);
	}
})();
