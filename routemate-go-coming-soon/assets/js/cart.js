/* Korpa bez osvežavanja stranice: količina, brisanje i promo kod idu preko fetch-a. */
(function () {
	var main = document.querySelector('.rm-main.rm-cart');
	if (!main || !window.fetch || !window.DOMParser) { return; }
	var timer, queue = Promise.resolve(), waiting = 0;
	// Količine koje je kupac izabrao, a server ih još nije potvrdio (ime polja => vrednost).
	var pending = {};

	function hasPending() { return Object.keys(pending).length > 0; }

	// Odgovor servera može biti stariji od poslednjih klikova: vrati ih u polja.
	function restore() {
		Object.keys(pending).forEach(function (name) {
			var input = main.querySelector('.rm-qty input[name="' + name + '"]');
			if (input) { input.value = pending[name]; } else { delete pending[name]; }
		});
	}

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

	function render(html, applying, sent) {
		Object.keys(sent).forEach(function (name) { if (pending[name] === sent[name]) { delete pending[name]; } });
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
			pending = {};
			window.scrollTo(0, 0);
			return;
		}

		// Menjaju se samo stavke i iznosi, da Stripe dugmad ostanu na mestu.
		['.rm-lines', '.rm-sum__rows'].forEach(function (sel) {
			main.querySelector(sel).innerHTML = next.querySelector(sel).innerHTML;
		});
		restore();
		var promo = main.querySelector('#rm-code');
		if (promo && !errors(doc).length) { promo.value = next.querySelector('#rm-code').value; }

		// Po dizajnu ponovni Apply istog koda samo potvrđuje popust, bez greške.
		var errs = errors(doc);
		if (errs.length && !(applying && /already applied/i.test(errs[0].textContent))) {
			message(errs[0].textContent.replace(/\s+/g, ' ').trim(), applying);
		} else {
			message(applying ? 'Discount applied.' : '', false);
		}

		// Dok ima neposlatih izmena, ne osvežava se mini korpa (paralelan zahtev bi ih pregazio).
		if (window.jQuery && !hasPending() && waiting < 2) { window.jQuery(document.body).trigger('updated_cart_totals').trigger('wc_fragment_refresh'); }
	}

	// Zahtevi idu jedan za drugim, da se količine ne pregaze.
	function send(makeRequest, applying, fallback) {
		waiting++;
		queue = queue.then(function () {
			var sent = {};
			main.setAttribute('aria-busy', 'true');
			return makeRequest(sent)
				.then(function (r) { if (!r.ok) { throw new Error(r.status); } return r.text(); })
				.then(function (html) { render(html, applying, sent); })
				.catch(fallback || function () { window.location.reload(); })
				.then(function () { waiting--; if (!waiting) { main.removeAttribute('aria-busy'); } });
		});
	}

	function post(name, value, applying) {
		send(function (sent) {
			Object.assign(sent, name === 'update_cart' ? pending : {});
			var data = new FormData(form());
			data.append(name, value);
			return fetch(form().action, { method: 'POST', body: data, credentials: 'same-origin' });
		}, applying);
	}

	function change(input, value) {
		var max = parseInt(input.max, 10);
		input.value = max ? Math.min(max, value) : value;
		pending[input.name] = input.value;
		clearTimeout(timer);
		timer = setTimeout(flush, 400);
	}

	// Odmah šalje količine koje čekaju.
	function flush() {
		clearTimeout(timer);
		if (timer && hasPending()) { post('update_cart', '1'); }
		timer = null;
	}

	function follow(href) {
		flush();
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
		// Checkout tek kad server upiše poslednje količine.
		var go = e.target.closest('a[href*="checkout"]');
		if (go && (hasPending() || waiting)) {
			e.preventDefault();
			flush();
			queue.then(function () { window.location.href = go.href; });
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
		flush();
		post('apply_coupon', 'Apply', true);
	});
}());
