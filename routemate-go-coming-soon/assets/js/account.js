(function () {
	var eye = 'M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12ZM15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z';
	var eyeOff = 'M3 3l18 18M10.6 5.1c.45-.07.92-.1 1.4-.1 6.5 0 10 7 10 7a19 19 0 0 1-3.1 4.2M6.2 6.2C3.5 8.4 2 12 2 12s3.5 7 10 7c1.5 0 2.9-.4 4.1-1M10 10a2.8 2.8 0 0 0 4 4';

	document.addEventListener('click', function (e) {
		var b = e.target.closest('.rm-field__eye');
		if (!b) { return; }
		var i = b.parentNode.querySelector('input'), show = i.type === 'password';
		i.type = show ? 'text' : 'password';
		i.classList.toggle('is-shown', show);
		b.setAttribute('aria-pressed', show);
		b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
		b.querySelector('path').setAttribute('d', show ? eyeOff : eye);
	});

	/* Provera polja i poruke kao u dizajnu. Server proverava isto. */
	document.querySelectorAll('.rm-auth__form').forEach(function (form) {
		var fields = Array.prototype.slice.call(form.querySelectorAll('.rm-field input'));
		if (!fields.length) { return; }
		function check(input) {
			var value = input.value, text = '';
			if (!value.trim()) {
				text = 'This field is required.';
			} else if (input.name === 'email' || input.name === 'user_login') {
				text = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim()) ? '' : 'Enter a valid email address.';
			} else if (input.name === 'code') {
				text = /^\d{6}$/.test(value) ? '' : 'Enter a six-digit verification code.';
			} else if (input.autocomplete === 'new-password' && value.length < 8) {
				text = 'Use at least 8 characters.';
			}
			if (!text && (input.name === 'password_confirm' || input.name === 'password_2')) {
				var first = form.querySelector('input[name="password"], input[name="password_1"]');
				if (first && first.value !== value) { text = 'Passwords do not match.'; }
			}
			var box = input.closest('.rm-field'), error = box.querySelector('.rm-field__error');
			if (!error) {
				error = document.createElement('small');
				error.className = 'rm-field__error';
				error.id = input.id + '-error';
				box.appendChild(error);
			}
			error.textContent = text;
			input.setAttribute('aria-invalid', String(!!text));
			input.setAttribute('aria-describedby', error.id);
			return !text;
		}
		form.noValidate = true;
		form.addEventListener('input', function (e) {
			if (e.target.name === 'code') { e.target.value = e.target.value.replace(/\D/g, '').slice(0, 6); }
			if (e.target.getAttribute('aria-invalid') === 'true') { check(e.target); }
		});
		form.addEventListener('submit', function (e) {
			var errors = fields.filter(function (i) { return !check(i); });
			if (errors.length) {
				e.preventDefault();
				e.stopImmediatePropagation();
				errors[0].focus();
			}
		});
	});
})();
