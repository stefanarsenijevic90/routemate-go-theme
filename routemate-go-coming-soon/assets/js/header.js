/* Navbar po dizajnerovom fajlu (RouteMate-GO v216, navigation.js): Products meni, mobilni meni, skrivanje pri skrolu; newsletter forma u footeru. */
(function () {
	var newsletter = document.querySelector('.rm-ft .signup');
	if (newsletter && !newsletter.getAttribute('action')) {
		newsletter.addEventListener('submit', function (e) {
			e.preventDefault();
			newsletter.querySelector('output').textContent = 'Newsletter sign-up is not available yet.';
			newsletter.reset();
		});
	}
	var header = document.querySelector('.rm-hd');
	if (!header) { return; }
	var bar = header.closest('header') || header;
	var menu = header.querySelector('.mobilemenu');
	var burger = header.querySelector('.burger');
	var burgerPath = burger.querySelector('path');
	var narrow = window.matchMedia('(max-width:767px)');

	function toggleMenu(open) {
		menu.hidden = !open;
		if (!open) { header.querySelectorAll('.mobilemenu').forEach(function (m) { m.dispatchEvent(new Event('collapse')); }); }
		header.classList.toggle('open', open);
		burger.setAttribute('aria-expanded', String(open));
		burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
		burgerPath.setAttribute('d', open ? 'M5 5l14 14M19 5L5 19' : 'M3 5h18M3 12h18M3 19h18');
	}
	burger.addEventListener('click', function () { toggleMenu(menu.hidden); });
	document.addEventListener('click', function (e) {
		if (!menu.hidden && !e.composedPath().includes(burger) && !e.composedPath().includes(menu)) { toggleMenu(false); }
	});
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !menu.hidden) { toggleMenu(false); burger.focus(); } });
	narrow.addEventListener('change', function () { toggleMenu(false); });

	header.querySelectorAll('nav').forEach(function (nav) {
		var mobile = nav === menu;
		var trigger = nav.querySelector('.catalog-toggle');
		var list = nav.querySelector('.catalog');
		var timeout;
		function show(open) {
			clearTimeout(timeout);
			trigger.setAttribute('aria-expanded', String(open));
			list.inert = !open;
		}
		function inside(t) { return trigger.contains(t) || list.contains(t); }
		if (!mobile) {
			[trigger, list].forEach(function (node) {
				node.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { show(true); } });
				node.addEventListener('pointerleave', function (e) {
					if (e.pointerType === 'mouse') { timeout = setTimeout(function () { show(false); }, 200); }
				});
			});
			document.addEventListener('pointerdown', function (e) { if (!inside(e.target)) { show(false); } });
			narrow.addEventListener('change', function () { show(false); });
		}
		nav.addEventListener('collapse', function () { show(false); });
		trigger.addEventListener('click', function (e) {
			e.stopPropagation();
			if (e.target.closest('svg')) {
				show(list.inert || (!mobile && e.pointerType === 'mouse'));
				return;
			}
			window.location.href = trigger.dataset.href;
		});
		document.addEventListener('focusin', function (e) { if (!inside(e.target)) { show(false); } });
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && !list.inert) {
				e.stopImmediatePropagation();
				show(false);
				trigger.focus();
			}
			if (!inside(e.target) || !['ArrowDown', 'ArrowUp', 'ArrowLeft', 'ArrowRight'].includes(e.key)) { return; }
			e.preventDefault();
			e.stopPropagation();
			show(true);
			var items = Array.prototype.slice.call(list.querySelectorAll('a'));
			var i = items.indexOf(e.target);
			var step = ['ArrowLeft', 'ArrowUp'].includes(e.key) ? -1 : 1;
			items[i < 0 ? 0 : (i + step + items.length) % items.length].focus();
		}, true);
	});

	/* Header se sklanja pri skrolu naniže. */
	var limit = 0;
	function measure() { limit = Math.max(0, document.documentElement.scrollHeight - window.innerHeight); }
	measure();
	new ResizeObserver(measure).observe(document.body);
	window.addEventListener('resize', measure);
	function position() { return Math.max(0, Math.min(window.scrollY, limit)); }
	var previous = position();
	function reveal() { previous = position(); header.classList.remove('nav-away'); bar.classList.remove('nav-away'); }
	window.addEventListener('scroll', function () {
		var y = position();
		var delta = y - previous;
		if (y && Math.abs(delta) < (delta > 0 ? 16 : 10)) { return; }
		previous = y;
		var hide = y > 16 && delta > 0;
		if (hide === bar.classList.contains('nav-away')) { return; }
		if (hide && (header.querySelector('[aria-expanded="true"], :focus-visible') || document.querySelector('dialog[open]'))) { return; }
		bar.classList.toggle('nav-away', hide);
		header.classList.toggle('nav-away', hide);
	}, { passive: true });
	header.addEventListener('focusin', reveal);
	window.addEventListener('pageshow', reveal);
}());

/* "Plans" popup (link u footeru). Bez JS-a link vodi na shop. */
(function () {
	var dialog = document.querySelector('.rm-plans');
	if (!dialog || !dialog.showModal) { return; }
	document.addEventListener('click', function (e) {
		if (e.target.closest('[data-plans]')) { e.preventDefault(); dialog.showModal(); }
	});
	dialog.querySelector('.rm-plans__close').addEventListener('click', function () { dialog.close(); });
	dialog.addEventListener('click', function (e) {
		if (e.target !== dialog) { return; }
		var r = dialog.getBoundingClientRect();
		if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) { dialog.close(); }
	});
})();
