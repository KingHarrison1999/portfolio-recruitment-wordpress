/**
 * Motion: header state on scroll, scroll reveal and stat count-up.
 * Everything starts in its final state in the HTML. This script only hides or resets things
 * when it can also bring them back, and does nothing for reveal or count-up with reduced motion on.
 */
(function () {
	if (!('IntersectionObserver' in window)) {
		return;
	}

	// Header: a small marker at the top of the page; once it leaves the viewport the user has scrolled.
	var header = document.querySelector('.site-header');
	if (header) {
		var marker = document.createElement('div');
		marker.setAttribute('aria-hidden', 'true');
		marker.style.cssText = 'position:absolute;top:0;left:0;width:1px;height:24px;pointer-events:none;';
		document.body.appendChild(marker);
		new IntersectionObserver(function (entries) {
			header.classList.toggle('is-scrolled', !entries[0].isIntersecting);
		}).observe(marker);
	}

	// Chat launcher: lifted by the visible height of the copyright bar, so it keeps its usual gap
	// above the bar. The scroll listener only runs while the bar is near the viewport.
	var chat = document.querySelector('.chat');
	var bar = document.querySelector('.hk-footer');
	if (chat && bar) {
		var applyBar = document.querySelector('.apply-bar');
		var queued = false;
		var lift = function () {
			queued = false;
			// The single job page's fixed "Apply now" bar covers the bottom of the viewport on small screens.
			var top = bar.getBoundingClientRect().top;
			var bottom = window.innerHeight - (applyBar ? applyBar.offsetHeight : 0);
			chat.style.setProperty('--bar-lift', Math.max(0, bottom - top) + 'px');
			// The full-screen panel on phones ends at the bar's top edge.
			chat.style.setProperty('--bar-top', Math.max(0, window.innerHeight - top) + 'px');
		};
		var queue = function () {
			if (!queued) {
				queued = true;
				window.requestAnimationFrame(lift);
			}
		};
		new IntersectionObserver(function (entries) {
			var method = entries[0].isIntersecting ? 'addEventListener' : 'removeEventListener';
			window[method]('scroll', queue, { passive: true });
			window[method]('resize', queue);
			queue();
		}, { rootMargin: '0px 0px 200px 0px' }).observe(bar);
	}

	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		return;
	}

	// Scroll reveal. Items already on screen when the page loads are left alone, so nothing flickers.
	var targets = document.querySelectorAll([
		'main .section-head',
		'.board-head',
		// Not the jobs grid: 24 tickets that the filters reshuffle, and the cost showed in mobile TBT.
		'.board .ticket',
		'.related-grid .ticket',
		'.proof .wrap > div',
		'.team-head',
		'.people li',
		'.quote figure',
		'.days li',
		'.visit .wrap > *',
		'.two .wrap > div',
		'.cta-box',
		'.fact',
		'.who-head',
		'.area-card',
		'.timeline-step',
		'.panel',
		'.form-card',
		'.consultant',
		'.contact-details .detail',
		'.job-section',
		'.notfound-links'
	].join(','));


	function settle(el) {
		el.classList.remove('rv', 'rv-in');
		el.style.transitionDelay = '';
	}

	var revealer = new IntersectionObserver(function (entries) {
		// Items that come into view together, such as a row of cards, follow one another.
		var step = 0;
		entries.forEach(function (entry) {
			if (!entry.isIntersecting) {
				return;
			}
			var el = entry.target;
			revealer.unobserve(el);
			var delay = Math.min(step, 5) * 90;
			step++;
			el.style.transitionDelay = delay + 'ms';
			el.classList.add('rv-in');
			// Hand back to the element's own transitions (hover lift) once the reveal has finished.
			window.setTimeout(function () {
				settle(el);
			}, delay + 700);
		});
	}, { rootMargin: '0px 0px -8% 0px' });

	// An observer's first report says where each item starts without forcing a layout at load,
	// which reading getBoundingClientRect here did. Only items below the viewport are hidden.
	var start = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			start.unobserve(entry.target);
			if (entry.boundingClientRect.top > window.innerHeight) {
				entry.target.classList.add('rv');
				revealer.observe(entry.target);
			}
		});
	});
	Array.prototype.forEach.call(targets, function (el) {
		start.observe(el);
	});

	// Figure count-up: "1,412", "19 days", "92%" keep their text around the number.
	var duration = 1800;

	function format(value, decimals, grouped) {
		var text = value.toFixed(decimals);
		if (!grouped) {
			return text;
		}
		var parts = text.split('.');
		parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
		return parts.join('.');
	}

	function countUp(el) {
		var original = el.textContent;
		var match = original.match(/^(\D*)(\d[\d,]*(?:\.\d+)?)([\s\S]*)$/);
		if (!match) {
			return;
		}
		var digits = match[2];
		var target = parseFloat(digits.replace(/,/g, ''));
		var decimals = digits.indexOf('.') === -1 ? 0 : digits.split('.')[1].length;
		var grouped = digits.indexOf(',') !== -1;

		// The final figure stays in place (invisible, still read by screen readers) to fix the size.
		var finalSpan = document.createElement('span');
		finalSpan.className = 'count-final';
		finalSpan.textContent = original;
		var runSpan = document.createElement('span');
		runSpan.setAttribute('aria-hidden', 'true');
		el.textContent = '';
		el.appendChild(finalSpan);
		el.appendChild(runSpan);
		el.classList.add('count-up');

		function show(value) {
			runSpan.textContent = match[1] + format(value, decimals, grouped) + match[3];
		}
		show(0);

		return function start() {
			var begin = null;
			function frame(now) {
				if (begin === null) {
					begin = now;
				}
				var t = Math.min((now - begin) / duration, 1);
				var eased = 1 - Math.pow(1 - t, 3);
				show(decimals ? target * eased : Math.round(target * eased));
				if (t < 1) {
					window.requestAnimationFrame(frame);
				} else {
					el.textContent = original;
					el.classList.remove('count-up');
				}
			}
			window.requestAnimationFrame(frame);
		};
	}

	var counter = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting && entry.target.countStart) {
				counter.unobserve(entry.target);
				entry.target.countStart();
				entry.target.countStart = null;
			}
		});
	}, { threshold: 0.6 });

	document.querySelectorAll('.count, .fact strong').forEach(function (el) {
		var start = countUp(el);
		if (start) {
			el.countStart = start;
			counter.observe(el);
		}
	});
})();
