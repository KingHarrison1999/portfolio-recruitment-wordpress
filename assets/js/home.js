/**
 * Homepage: live filter count, salary slider and card sorting.
 * Submitting the filter panel goes to /jobs/ with the chosen filters in the URL.
 */
(function () {
	var form = document.getElementById('home-filters');
	var dataEl = document.getElementById('home-jobs-data');
	if (!form || !dataEl) {
		return;
	}

	var jobs = [];
	try {
		jobs = JSON.parse(dataEl.textContent) || [];
	} catch (e) {
		jobs = [];
	}

	var floor = parseInt(form.dataset.floor, 10);
	var ceiling = parseInt(form.dataset.ceiling, 10);
	var minInput = form.querySelector('input[name="salary_min"]');
	var maxInput = form.querySelector('input[name="salary_max"]');
	var fill = form.querySelector('.range .fill');
	var minLabel = form.querySelector('[data-range-min]');
	var maxLabel = form.querySelector('[data-range-max]');
	var countEl = form.querySelector('.count');
	var button = form.querySelector('button[type="submit"]');

	function checked(name) {
		return Array.prototype.map.call(form.querySelectorAll('input[name="' + name + '[]"]:checked'), function (input) {
			return input.value;
		});
	}

	function salaryNarrowed() {
		return parseInt(minInput.value, 10) > floor || parseInt(maxInput.value, 10) < ceiling;
	}

	function matches(job) {
		var keyword = form.elements.q.value.trim().toLowerCase();
		if (keyword && job.text.indexOf(keyword) === -1) {
			return false;
		}
		var groups = ['sector', 'contract_type', 'work_style'];
		for (var i = 0; i < groups.length; i++) {
			var chosen = checked(groups[i]);
			if (chosen.length && chosen.indexOf(job[groups[i]]) === -1) {
				return false;
			}
		}
		if (form.elements.location.value && form.elements.location.value !== job.location) {
			return false;
		}
		// Same rule as the jobs page: compare yearly figures (day rates x 220, hourly x 1650).
		if (salaryNarrowed()) {
			var low = parseInt(minInput.value, 10);
			var high = parseInt(maxInput.value, 10);
			if (low > floor && annual(job.max || job.min, job.period) < low) {
				return false;
			}
			if (high < ceiling && annual(job.min, job.period) > high) {
				return false;
			}
		}
		return true;
	}

	function annual(amount, period) {
		var multipliers = { year: 1, day: 220, hour: 1650 };
		return amount * (multipliers[period] || 1);
	}

	function label(el, count) {
		var template = count === 1 && el.dataset.one ? el.dataset.one : el.dataset.many;
		if (template) {
			el.textContent = template.replace('{count}', count.toLocaleString('en-GB'));
		}
	}

	function updateSlider() {
		var low = parseInt(minInput.value, 10);
		var high = parseInt(maxInput.value, 10);
		if (low > high) {
			if (document.activeElement === minInput) {
				minInput.value = high;
				low = high;
			} else {
				maxInput.value = low;
				high = low;
			}
		}
		var span = ceiling - floor;
		fill.style.left = ((low - floor) / span) * 100 + '%';
		fill.style.right = (100 - ((high - floor) / span) * 100) + '%';
		minLabel.textContent = '£' + Math.round(low / 1000) + 'k';
		maxLabel.textContent = '£' + Math.round(high / 1000) + 'k';
	}

	function update() {
		updateSlider();
		var count = jobs.filter(matches).length;
		if (countEl) {
			label(countEl, count);
		}
		if (button) {
			label(button, count);
		}
	}

	form.addEventListener('input', update);
	form.addEventListener('change', update);
	form.addEventListener('reset', function () {
		window.setTimeout(update, 0);
	});

	// Keep the URL clean: leave out empty fields and salary handles left at the ends.
	form.addEventListener('submit', function () {
		Array.prototype.forEach.call(form.elements, function (el) {
			if (!el.name) {
				return;
			}
			if ((el.name === 'salary_min' && parseInt(el.value, 10) <= floor) || (el.name === 'salary_max' && parseInt(el.value, 10) >= ceiling)) {
				el.disabled = true;
			} else if ((el.type === 'search' || el.tagName === 'SELECT') && !el.value) {
				el.disabled = true;
			}
		});
		window.setTimeout(function () {
			Array.prototype.forEach.call(form.elements, function (el) {
				el.disabled = false;
			});
		}, 0);
	});

	// Sort the visible cards. Day rates are compared as a yearly figure over 220 working days.
	var sort = document.getElementById('home-sort');
	var grid = document.querySelector('.home-jobs .job-grid');
	if (sort && grid) {
		sort.addEventListener('change', function () {
			var cards = Array.prototype.slice.call(grid.children);
			cards.sort(function (a, b) {
				if (sort.value === 'salary') {
					return yearly(b) - yearly(a);
				}
				return parseInt(b.dataset.date, 10) - parseInt(a.dataset.date, 10);
			});
			cards.forEach(function (card) {
				grid.appendChild(card);
			});
		});
	}

	function yearly(card) {
		var value = parseInt(card.dataset.salary, 10) || 0;
		return card.dataset.period === 'day' ? value * 220 : value;
	}

	update();
})();
