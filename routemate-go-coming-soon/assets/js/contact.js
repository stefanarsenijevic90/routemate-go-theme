/* "Reason for contact": Figma padajući meni preko običnog selecta (tastatura: strelice, Enter, Esc). */
document.querySelectorAll('.rm-field--select select').forEach(function (select, n) {
	var box = document.createElement('div'), btn = document.createElement('button'), list = document.createElement('ul');
	var options = Array.prototype.slice.call(select.options, 1), active = 0;
	box.className = 'rm-select';
	btn.type = 'button';
	btn.className = 'rm-select__button';
	btn.setAttribute('aria-haspopup', 'listbox');
	btn.setAttribute('aria-expanded', 'false');
	list.className = 'rm-select__list';
	list.id = 'rm-reason-' + n;
	list.setAttribute('role', 'listbox');
	list.setAttribute('aria-label', select.options[0].text);
	list.hidden = true;
	btn.setAttribute('aria-controls', list.id);

	options.forEach(function (o, i) {
		var li = document.createElement('li');
		li.id = list.id + '-' + i;
		li.setAttribute('role', 'option');
		li.textContent = o.text;
		li.addEventListener('mousedown', function (e) { e.preventDefault(); });
		li.addEventListener('click', function () { choose(i); });
		list.appendChild(li);
	});

	function sync() {
		var i = select.selectedIndex;
		btn.textContent = i > 0 ? select.options[i].text : '\u00a0';
		box.classList.toggle('has-value', i > 0);
		Array.prototype.forEach.call(list.children, function (li, k) { li.setAttribute('aria-selected', k === i - 1); });
		btn.setAttribute('aria-invalid', select.getAttribute('aria-invalid') || 'false');
	}
	function highlight(i) {
		active = (i + options.length) % options.length;
		Array.prototype.forEach.call(list.children, function (li, k) { li.classList.toggle('is-active', k === active); });
		btn.setAttribute('aria-activedescendant', list.children[active].id);
	}
	function toggle(open) {
		list.hidden = !open;
		box.classList.toggle('is-open', open);
		btn.setAttribute('aria-expanded', open);
		if (open) { highlight(Math.max(0, select.selectedIndex - 1)); } else { btn.removeAttribute('aria-activedescendant'); }
	}
	function choose(i) {
		select.selectedIndex = i + 1;
		select.dispatchEvent(new Event('change', { bubbles: true }));
		toggle(false);
		btn.focus();
	}

	btn.addEventListener('click', function () { toggle(list.hidden); });
	btn.addEventListener('blur', function () { toggle(false); });
	btn.addEventListener('keydown', function (e) {
		if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
			e.preventDefault();
			if (list.hidden) { toggle(true); } else { highlight(active + (e.key === 'ArrowDown' ? 1 : -1)); }
		} else if ((e.key === 'Enter' || e.key === ' ') && !list.hidden) {
			e.preventDefault();
			choose(active);
		} else if (e.key === 'Escape') {
			toggle(false);
		}
	});
	select.addEventListener('change', sync);
	new MutationObserver(sync).observe(select, { attributes: true, attributeFilter: ['aria-invalid'] });
	select.form.addEventListener('reset', function () { setTimeout(sync); });

	var label = document.createElement('span');
	label.className = 'rm-field__label';
	label.textContent = select.options[0].text;
	label.id = list.id + '-label';
	btn.id = list.id + '-value';
	btn.setAttribute('aria-labelledby', label.id + ' ' + btn.id);
	select.hidden = true;
	select.tabIndex = -1;
	box.appendChild(btn);
	box.appendChild(label);
	box.insertAdjacentHTML('beforeend', '<svg class="rm-select__chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5"/></svg>');
	box.appendChild(list);
	select.parentNode.appendChild(box);
	sync();
});

/* Provera polja i poruke kao u dizajnu; CF7 šalje tek kad je sve ispravno. */
document.querySelectorAll('.rm-form').forEach(function (form) {
	var prompts = {
		'full-name': 'Enter your full name.',
		'your-email': 'Enter a valid email address.',
		phone: 'Enter a valid phone number.',
		reason: 'Select a reason for contact.',
		message: 'Enter a message.'
	};
	var fields = Object.keys(prompts).map(function (n) { return form.elements[n]; }).filter(Boolean);
	function check(field) {
		var value = field.value.trim();
		/* Bez field.validity: CF7 upisuje svoju customValidity koja ostaje posle kucanja. */
		var optional = field.type === 'tel'; // telefon nije obavezan; ako se upiše, mora biti ispravan
		var valid = !!value && (field.type !== 'email' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value));
		if (valid && field.type === 'tel') {
			valid = /^[+()0-9.\s-]+$/.test(value) && /^\d{7,15}$/.test(value.replace(/\D/g, ''));
		}
		if (!value && optional) { valid = true; }
		var box = field.closest('.rm-field'), error = box.querySelector('.rm-error');
		var tip = box.querySelector('.wpcf7-not-valid-tip');
		if (tip) { tip.remove(); }
		if (!error) {
			error = document.createElement('small');
			error.className = 'rm-error';
			error.id = 'rm-error-' + field.name;
			box.appendChild(error);
		}
		error.textContent = valid ? '' : prompts[field.name];
		field.setAttribute('aria-invalid', String(!valid));
		field.setAttribute('aria-describedby', error.id);
		return valid;
	}
	function edit(e) {
		if (e.target.getAttribute('aria-invalid') === 'true') { check(e.target); }
	}
	form.noValidate = true;
	form.addEventListener('input', edit);
	form.addEventListener('change', edit);
	/* capture na dokumentu: pre CF7 osluškivača na formi */
	document.addEventListener('submit', function (e) {
		if (e.target !== form) { return; }
		if (form.classList.contains('submitting')) { // već se šalje (npr. dupli Enter)
			e.preventDefault();
			e.stopImmediatePropagation();
			return;
		}
		var errors = fields.filter(function (f) { return !check(f); });
		if (errors.length) {
			e.preventDefault();
			e.stopImmediatePropagation();
			var first = errors[0];
			(first.tagName === 'SELECT' ? first.closest('.rm-field').querySelector('.rm-select__button') : first).focus();
		}
	}, true);
});

/* "Support" link: unapred izabran razlog "Customer support". */
(function () {
	function support() {
		if (location.hash !== '#support') { return; }
		var select = document.querySelector('.rm-form select[name="reason"]');
		if (select) {
			select.value = 'Customer support';
			select.dispatchEvent(new Event('change', { bubbles: true }));
		}
	}
	window.addEventListener('hashchange', support);
	support();
})();

/* Ulazak sadržaja, kao u dizajnu (motion.js): naslov i tekst redom, zatim polja pa dugme. */
(function () {
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
	var root = document.querySelector('.rm-contact');
	if (!root || reduce.matches || !('IntersectionObserver' in window)) { return; }
	function finish(el) {
		observer.unobserve(el);
		delete el.dataset.rise;
		el.style.removeProperty('--rise-index');
	}
	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (!entry.isIntersecting) { return; }
			observer.unobserve(entry.target);
			entry.target.style.setProperty('--rise-index', entry.target.rmIndex);
			entry.target.dataset.rise = 'enter';
		});
	}, { threshold: 0, rootMargin: '0px 0px -24px 0px' });
	function watch(el, index) {
		el.rmIndex = index;
		el.dataset.rise = 'pending';
		observer.observe(el);
	}
	root.querySelectorAll('.rm-contact__label, .rm-contact__title, .rm-contact__text').forEach(function (el, i) { watch(el, Math.min(3, i)); });
	root.querySelectorAll('.rm-form > .rm-row, .rm-form > .rm-field').forEach(function (el) { watch(el, 0); });
	root.querySelectorAll('.rm-form > .rm-submit').forEach(function (el) { watch(el, 1); });
	root.addEventListener('animationend', function (e) { if (e.animationName === 'rm-rise') { finish(e.target); } });
	root.addEventListener('focusin', function (e) {
		for (var el = e.target; el && el !== root; el = el.parentElement) { if (el.dataset.rise) { finish(el); } }
	});
}());
