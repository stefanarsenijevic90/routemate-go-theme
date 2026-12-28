/* Grid / list prikaz; izbor se pamti u browseru. */
(function () {
	var items = document.querySelector('#tracker-list .listing-items'), buttons = document.querySelectorAll('#tracker-list .listing-switch button');
	if (!items || !buttons.length) { return; }
	function set(view) {
		items.dataset.view = view;
		buttons.forEach(function (b) { b.setAttribute('aria-pressed', String(b.dataset.view === view)); });
	}
	buttons.forEach(function (b) {
		b.addEventListener('click', function () {
			set(b.dataset.view);
			try { localStorage.setItem('rmView', b.dataset.view); } catch (e) {}
		});
	});
	// Na telefonu se uvek otvara lista (Stefanova odluka); na širem ekranu važi zapamćen izbor.
	if (window.matchMedia('(max-width:767px)').matches) { set('list'); return; }
	try { if (localStorage.getItem('rmView') === 'list') { set('list'); } } catch (e) {}
})();
