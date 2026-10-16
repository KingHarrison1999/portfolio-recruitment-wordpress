/**
 * Apply form on single job pages. Validates in the browser and never sends anything:
 * on a valid submit it shows the demo notice instead.
 */
(function () {
	var form = document.getElementById('apply-form');
	var notice = document.getElementById('apply-notice');
	if (!form || !notice) {
		return;
	}

	var MAX_BYTES = 5 * 1024 * 1024;
	var ALLOWED = /\.(pdf|docx?)$/i;
	var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	var messages = form.dataset;

	var submit = form.querySelector('button[type="submit"]');
	submit.disabled = false;

	function setError(input, message) {
		var error = document.getElementById(input.id + '-error');
		if (message) {
			input.setAttribute('aria-invalid', 'true');
			error.textContent = message;
			error.hidden = false;
		} else {
			input.removeAttribute('aria-invalid');
			error.textContent = '';
			error.hidden = true;
		}
	}

	function check(input) {
		var value = input.value.trim();
		switch (input.name) {
			case 'name':
				return value ? '' : messages.errorName;
			case 'email':
				if (!value) {
					return messages.errorEmail;
				}
				return EMAIL.test(value) ? '' : messages.errorEmailInvalid;
			case 'cv':
				var file = input.files && input.files[0];
				if (!file) {
					return messages.errorCv;
				}
				if (!ALLOWED.test(file.name)) {
					return messages.errorCvType;
				}
				return file.size > MAX_BYTES ? messages.errorCvSize : '';
			default:
				return '';
		}
	}

	var fields = Array.prototype.filter.call(form.elements, function (el) {
		return ['name', 'email', 'cv'].indexOf(el.name) !== -1;
	});

	// Once a field has shown an error, re-check it as the visitor fixes it.
	fields.forEach(function (input) {
		var eventName = input.type === 'file' ? 'change' : 'input';
		input.addEventListener(eventName, function () {
			if (input.getAttribute('aria-invalid') === 'true') {
				setError(input, check(input));
			}
		});
		input.addEventListener('blur', function () {
			if (input.value) {
				setError(input, check(input));
			}
		});
	});

	form.addEventListener('submit', function (event) {
		event.preventDefault();

		var firstInvalid = null;
		fields.forEach(function (input) {
			var message = check(input);
			setError(input, message);
			if (message && !firstInvalid) {
				firstInvalid = input;
			}
		});

		if (firstInvalid) {
			firstInvalid.focus();
			return;
		}

		// Demo site: nothing is sent. Clear the form and show the notice.
		form.reset();
		form.hidden = true;
		notice.hidden = false;
		notice.focus();
	});

	// Mobile apply bar: hide it while the apply form is on screen.
	var bar = document.querySelector('.apply-bar');
	var card = document.getElementById('apply');
	if (bar && card && 'IntersectionObserver' in window) {
		new IntersectionObserver(function (entries) {
			bar.classList.toggle('is-hidden', entries[0].isIntersecting);
		}).observe(card);
	}
})();
