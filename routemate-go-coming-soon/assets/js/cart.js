/* Korpa bez osvežavanja stranice: količina, brisanje i promo kod idu preko fetch-a. */
(function () {
	var main = document.querySelector('.rm-main.rm-cart');
	if (!main || !window.fetch || !window.DOMParser) { return; }
	var timer, queue = Promise.resolve();

	function form() { return main.querySelector('.rm-cart__form'); }

	function message(text, isError) {
		var el = main.querySelector('.rm-coupon__msg');
		var input = main.querySelector('#rm-code');
		if (el) { el.textContent = text; el.classList.toggle('is-error', !!isError); }
		if (input) { if (isError) { input.setAttribute('aria-invalid', 'true'); input.focus(); } else { input.removeAttribute('aria-invalid'); } }
	}

	function errors(doc) {
		return doc.querySelectorAll('.rm-cart .wc-block-components-notice-banner.is-error, .rm-cart .woocommerce-error');
	}

	function render(html, applying) {
		var doc = new DOMParser().parseFromString(html, 'text/html');
		var next = doc.querySelector('.rm-main.rm-cart');
		if (!next) { window.location.reload(); return; }

		var count = doc.querySelector('.rm-count');
		if (count) {
			document.querySelectorAll('.rm-count').forEach(function (el) { el.replaceWith(count.cloneNode(true)); });
		}
		// Prazna korpa: menja se ceo sadržaj.
		if (!next.querySelector('.rm-lines') || !form()) {
			next.querySelectorAll('.wc-block-components-notice-banner.is-success, .woocommerce-message').forEach(function (n) { n.remove(); });
			main.innerHTML = next.innerHTML;
			window.scrollTo(0, 0);
			return;
		}

		// Menjaju se samo stavke i iznosi, da Stripe dugmad ostanu na mestu.
		['.rm-lines', '.rm-sum__rows'].forEach(function (sel) {
			main.querySelector(sel).innerHTML = next.querySelector(sel).innerHTML;
		});
		var promo = main.querySelector('#rm-code');
		if (promo && !errors(doc).length) { promo.value = next.querySelector('#rm-code').value; }

		// Po dizajnu ponovni Apply istog koda samo potvrđuje popust, bez greške.
		var errs = errors(doc);
		if (errs.length && !(applying && /already applied/i.test(errs[0].textContent))) {
			message(errs[0].textContent.replace(/\s+/g, ' ').trim(), applying);
		} else {
			message(applying ? 'Discount applied.' : '', false);
		}

		if (window.jQuery) { window.jQuery(document.body).trigger('updated_cart_totals').trigger('wc_fragment_refresh'); }
	}

	// Zahtevi idu jedan za drugim, da se količine ne pregaze.
	function send(makeRequest, applying, fallback) {
		queue = queue.then(function () {
			main.setAttribute('aria-busy', 'true');
			return makeRequest()
				.then(function (r) { if (!r.ok) { throw new Error(r.status); } return r.text(); })
				.then(function (html) { render(html, applying); })
				.catch(fallback || function () { window.location.reload(); })
				.then(function () { main.removeAttribute('aria-busy'); });
		});
	}

	function post(name, value, applying) {
		send(function () {
			var data = new FormData(form());
			data.append(name, value);
			return fetch(form().action, { method: 'POST', body: data, credentials: 'same-origin' });
		}, applying);
	}

	function change(input, value) {
		var max = parseInt(input.max, 10);
		input.value = max ? Math.min(max, value) : value;
		clearTimeout(timer);
		timer = setTimeout(function () { post('update_cart', '1'); }, 400);
	}

	function follow(href) {
		clearTimeout(timer);
		send(function () { return fetch(href, { credentials: 'same-origin' }); }, false, function () { window.location.href = href; });
	}

	// Brisanje stavke ide kroz potvrdu iz dizajna.
	function confirmRemove(line) {
		var dialog = main.querySelector('#rm-remove');
		var href = line.querySelector('.rm-line__remove').href;
		if (!dialog || !dialog.showModal) { follow(href); return; }
		dialog.querySelector('#rm-remove-copy').textContent = line.dataset.planned === '1'
			? 'The tracker and its included plan will leave your cart.'
			: 'The tracker will leave your cart.';
		dialog.onclick = function (e) {
			var b = e.target.closest('button');
			if (b) { dialog.close(); if (b.hasAttribute('data-confirm')) { follow(href); } return; }
			var r = dialog.getBoundingClientRect();
			if (e.target === dialog && (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom)) { dialog.close(); }
		};
		dialog.showModal();
	}

	main.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-step]');
		if (btn) {
			var input = btn.closest('.rm-qty').querySelector('input');
			var value = (parseInt(input.value, 10) || 1) + parseInt(btn.dataset.step, 10);
			// Po dizajnu minus sa količine 1 uklanja stavku.
			if (value < 1) { confirmRemove(btn.closest('.rm-line')); return; }
			change(input, value);
			return;
		}
		var link = e.target.closest('.rm-line__remove, .rm-badge');
		if (link) {
			e.preventDefault();
			if (link.classList.contains('rm-line__remove')) { confirmRemove(link.closest('.rm-line')); return; }
			follow(link.href);
		}
	});

	main.addEventListener('input', function (e) {
		var value = parseInt(e.target.value, 10);
		if (e.target.matches('.rm-qty input') && value >= 1) { change(e.target, value); }
		if (e.target.id === 'rm-code') { message('', false); }
	});

	main.addEventListener('submit', function (e) {
		if (e.target !== form()) { return; }
		e.preventDefault();
		// Prazno polje: greška kao u dizajnu, bez zahteva.
		if (!main.querySelector('#rm-code').value.trim()) { message('Enter a discount code.', true); return; }
		post('apply_coupon', 'Apply', true);
	});
}());
