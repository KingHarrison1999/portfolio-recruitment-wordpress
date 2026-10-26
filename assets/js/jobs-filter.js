/**
 * Jobs listing: client-side filtering, sorting and URL sync over the server-rendered cards.
 * Every value comes from data attributes on the cards, so this works on a static export.
 */
(function () {
	var form = document.getElementById('jobs-filter-form');
	var grid = document.getElementById('jobs-grid');
	if (!form || !grid) {
		return;
	}

	var cards = Array.prototype.slice.call(grid.querySelectorAll('.job'));
	var total = cards.length;
	var floor = parseInt(form.dataset.floor, 10);
	var ceiling = parseInt(form.dataset.ceiling, 10);
	var groups = ['sector', 'contract_type', 'work_style'];
	var sorts = ['newest', 'salary_desc', 'salary_asc', 'closing'];

	var panel = document.getElementById('jobs-filters');
	var toggle = document.querySelector('.filters-toggle');
	var doneButton = form.querySelector('.filters-done');
	var countLive = document.getElementById('jobs-count');
	var countPills = document.querySelectorAll('.jobs-aside .count');
	var empty = document.getElementById('jobs-empty');
	var sortSelect = document.getElementById('jobs-sort');
	var minInput = form.elements.salary_min;
	var maxInput = form.elements.salary_max;
	var salaryFill = form.querySelector('.range .fill');
	var minLabel = form.querySelector('[data-range-min]');
	var maxLabel = form.querySelector('[data-range-max]');

	function attr(card, name) {
		return card.getAttribute('data-' + name) || '';
	}

	function checkedValues(name) {
		return Array.prototype.map.call(form.querySelectorAll('input[name="' + name + '[]"]:checked'), function (input) {
			return input.value;
		});
	}

	function money(value) {
		return '£' + Math.round(value / 1000) + 'k';
	}

	function fill(el, count) {
		var template = count === 1 && el.dataset.one ? el.dataset.one : el.dataset.many;
		if (template) {
			el.textContent = template.replace('{count}', count.toLocaleString('en-GB'));
		}
	}

	/* Reading and writing state */

	function readUrl() {
		var params = new URLSearchParams(window.location.search);
		var keyword = params.get('q') || '';

		groups.forEach(function (group) {
			var values = params.getAll(group + '[]').concat(params.getAll(group));
			form.querySelectorAll('input[name="' + group + '[]"]').forEach(function (input) {
				input.checked = values.indexOf(input.value) !== -1;
			});
		});

		var location = params.get('location') || '';
		var where = (params.get('where') || '').trim().toLowerCase();
		var select = form.elements.location;
		if (where) {
			// The homepage search sends free text; use it as the location when it names one, otherwise search for it.
			var match = Array.prototype.filter.call(select.options, function (option) {
				return option.value && (option.value === where || option.text.toLowerCase() === where);
			})[0];
			if (match) {
				location = match.value;
			} else {
				keyword = (keyword + ' ' + where).trim();
			}
		}
		select.value = Array.prototype.some.call(select.options, function (option) {
			return option.value === location;
		}) ? location : '';

		form.elements.q.value = keyword;

		var min = parseInt(params.get('salary_min'), 10);
		var max = parseInt(params.get('salary_max'), 10);
		min = isNaN(min) ? floor : Math.min(Math.max(min, floor), ceiling);
		max = isNaN(max) ? ceiling : Math.min(Math.max(max, floor), ceiling);
		minInput.value = Math.min(min, max);
		maxInput.value = Math.max(min, max);

		var sort = params.get('sort');
		sortSelect.value = sorts.indexOf(sort) !== -1 ? sort : 'newest';
	}

	function writeUrl() {
		var params = new URLSearchParams();
		var keyword = form.elements.q.value.trim();
		if (keyword) {
			params.set('q', keyword);
		}
		groups.forEach(function (group) {
			checkedValues(group).forEach(function (value) {
				params.append(group + '[]', value);
			});
		});
		if (form.elements.location.value) {
			params.set('location', form.elements.location.value);
		}
		if (parseInt(minInput.value, 10) > floor) {
			params.set('salary_min', minInput.value);
		}
		if (parseInt(maxInput.value, 10) < ceiling) {
			params.set('salary_max', maxInput.value);
		}
		if (sortSelect.value !== 'newest') {
			params.set('sort', sortSelect.value);
		}
		var query = params.toString();
		window.history.replaceState(null, '', window.location.pathname + (query ? '?' + query : '') + window.location.hash);
	}

	/* Filtering and sorting */

	function matches(card) {
		var words = form.elements.q.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
		var text = attr(card, 'text');
		for (var w = 0; w < words.length; w++) {
			if (text.indexOf(words[w]) === -1) {
				return false;
			}
		}

		for (var g = 0; g < groups.length; g++) {
			var chosen = checkedValues(groups[g]);
			if (chosen.length && chosen.indexOf(attr(card, groups[g].replace('_', '-'))) === -1) {
				return false;
			}
		}

		var location = form.elements.location.value;
		if (location && attr(card, 'location') !== location) {
			return false;
		}

		// Same rule as the homepage: compare yearly figures (day rates x 220, hourly x 1650).
		var low = parseInt(minInput.value, 10);
		var high = parseInt(maxInput.value, 10);
		if (low > floor && parseInt(attr(card, 'annual-max'), 10) < low) {
			return false;
		}
		if (high < ceiling && parseInt(attr(card, 'annual-min'), 10) > high) {
			return false;
		}
		return true;
	}

	function compare(a, b) {
		var newest = parseInt(attr(b, 'date'), 10) - parseInt(attr(a, 'date'), 10);
		switch (sortSelect.value) {
			case 'salary_desc':
				return (parseInt(attr(b, 'annual-max'), 10) - parseInt(attr(a, 'annual-max'), 10)) || newest;
			case 'salary_asc':
				return (parseInt(attr(a, 'annual-min'), 10) - parseInt(attr(b, 'annual-min'), 10)) || newest;
			case 'closing':
				var ca = attr(a, 'closing') || '99999999';
				var cb = attr(b, 'closing') || '99999999';
				return (ca < cb ? -1 : ca > cb ? 1 : 0) || newest;
			default:
				return newest;
		}
	}

	function updateSalaryDisplay() {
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
		salaryFill.style.left = ((low - floor) / span) * 100 + '%';
		salaryFill.style.right = (100 - ((high - floor) / span) * 100) + '%';
		minLabel.textContent = money(low);
		maxLabel.textContent = money(high);
		minInput.setAttribute('aria-valuetext', money(low));
		maxInput.setAttribute('aria-valuetext', money(high));
	}

	function update() {
		updateSalaryDisplay();

		var shown = 0;
		cards.forEach(function (card) {
			var visible = matches(card);
			card.hidden = !visible;
			if (visible) {
				shown++;
			}
		});

		cards.slice().sort(compare).forEach(function (card) {
			grid.appendChild(card);
		});

		if (countLive.dataset.template) {
			countLive.textContent = countLive.dataset.template
				.replace('{shown}', shown.toLocaleString('en-GB'))
				.replace('{total}', total.toLocaleString('en-GB'));
		}
		Array.prototype.forEach.call(countPills, function (pill) {
			fill(pill, shown);
		});
		if (doneButton) {
			fill(doneButton, shown);
		}

		grid.hidden = shown === 0;
		empty.hidden = shown !== 0;

		writeUrl();
	}

	function clearFilters() {
		form.elements.q.value = '';
		form.querySelectorAll('input[type="checkbox"]').forEach(function (input) {
			input.checked = false;
		});
		form.elements.location.value = '';
		minInput.value = floor;
		maxInput.value = ceiling;
		update();
	}

	/* Mobile drawer */

	function setOpen(open) {
		if (!toggle) {
			return;
		}
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		panel.classList.toggle('is-open', open);
	}

	if (toggle) {
		toggle.addEventListener('click', function () {
			setOpen(toggle.getAttribute('aria-expanded') !== 'true');
		});
	}
	if (doneButton) {
		doneButton.addEventListener('click', function () {
			setOpen(false);
			countLive.focus();
		});
	}
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && toggle && toggle.getAttribute('aria-expanded') === 'true') {
			setOpen(false);
			toggle.focus();
		}
	});

	/* Events */

	var typing;
	form.addEventListener('input', function (event) {
		if (event.target === form.elements.q) {
			window.clearTimeout(typing);
			typing = window.setTimeout(update, 250);
			return;
		}
		update();
	});
	form.addEventListener('change', update);
	form.addEventListener('submit', function (event) {
		event.preventDefault();
		update();
	});
	sortSelect.addEventListener('change', update);
	document.querySelectorAll('[data-clear]').forEach(function (button) {
		button.addEventListener('click', clearFilters);
	});
	window.addEventListener('popstate', function () {
		readUrl();
		update();
	});

	readUrl();
	update();
})();
