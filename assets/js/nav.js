/**
 * Mobile menu toggle. Without JS the nav stays visible as a scrolling row.
 */
(function () {
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.getElementById('site-nav');
	if (!toggle || !nav) {
		return;
	}

	var desktop = window.matchMedia('(min-width: 860px)');

	function setOpen(open) {
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		nav.classList.toggle('is-open', open);
	}

	toggle.addEventListener('click', function () {
		var open = toggle.getAttribute('aria-expanded') !== 'true';
		setOpen(open);
		if (open) {
			var first = nav.querySelector('a');
			if (first) {
				first.focus();
			}
		}
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
			setOpen(false);
			toggle.focus();
		}
	});

	desktop.addEventListener('change', function (event) {
		if (event.matches) {
			setOpen(false);
		}
	});
})();
