/**
 * Demo forms (apply and contact). Validates in the browser and never sends anything:
 * on a valid submit it hides the form and shows the demo notice instead.
 *
 * Markup contract:
 * - <form class="demo-form" data-notice="notice-id" novalidate>, submit button starts disabled.
 * - Each checked control has an error element with id "<control id>-error".
 * - Messages come from data attributes on the control:
 *   data-required, data-invalid (email format), data-error-type and data-error-size (file).
 * - A radio group is a <fieldset class="choices" id="..." data-required="..."> holding the radios.
 */
(function () {
	var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	var CV_TYPES = /\.(pdf|docx?)$/i;
	var MAX_BYTES = 5 * 1024 * 1024;

	function setError(target, message) {
		var error = document.getElementById(target.id + '-error');
		if (!error) {
			return;
		}
		if (message) {
			target.setAttribute('aria-invalid', 'true');
			error.textContent = message;
			error.hidden = false;
		} else {
			target.removeAttribute('aria-invalid');
			error.textContent = '';
			error.hidden = true;
		}
	}

	function check(target) {
		var data = target.dataset;

		if (target.tagName === 'FIELDSET') {
			return target.querySelector('input:checked') ? '' : data.required || '';
		}

		if (target.type === 'file') {
			var file = target.files && target.files[0];
			if (!file) {
				return data.required || '';
			}
			if (!CV_TYPES.test(file.name)) {
				return data.errorType || '';
			}
			return file.size > MAX_BYTES ? data.errorSize || '' : '';
		}

		var value = target.value.trim();
		if (!value) {
			return data.required || '';
		}
		if (target.type === 'email' && !EMAIL.test(value)) {
			return data.invalid || '';
		}
		return '';
	}

	function focusTarget(target) {
		var el = target.tagName === 'FIELDSET' ? target.querySelector('input') : target;
		el.focus();
	}

	Array.prototype.forEach.call(document.querySelectorAll('form.demo-form'), function (form) {
		var notice = document.getElementById(form.dataset.notice);
		var submit = form.querySelector('[type="submit"]');
		if (!notice || !submit) {
			return;
		}
		submit.disabled = false;

		var targets = Array.prototype.filter.call(form.querySelectorAll('[data-required], fieldset.choices'), function (el) {
			return el.id;
		});

		// Once a field has shown an error, re-check it as the visitor fixes it.
		targets.forEach(function (target) {
			var recheck = function () {
				if (target.getAttribute('aria-invalid') === 'true') {
					setError(target, check(target));
				}
			};
			target.addEventListener('input', recheck);
			target.addEventListener('change', recheck);
			if (target.tagName !== 'FIELDSET' && target.type !== 'file') {
				target.addEventListener('blur', function () {
					if (target.value) {
						setError(target, check(target));
					}
				});
			}
		});

		form.addEventListener('submit', function (event) {
			event.preventDefault();

			var firstInvalid = null;
			targets.forEach(function (target) {
				var message = check(target);
				setError(target, message);
				if (message && !firstInvalid) {
					firstInvalid = target;
				}
			});

			if (firstInvalid) {
				focusTarget(firstInvalid);
				return;
			}

			// Demo site: nothing is sent. Clear the form and show the notice.
			form.reset();
			form.hidden = true;
			notice.hidden = false;
			notice.focus();
		});
	});
})();
