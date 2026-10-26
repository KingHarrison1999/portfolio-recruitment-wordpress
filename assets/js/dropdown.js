/**
 * Custom dropdowns over the native <select class="sel"> elements (WAI-ARIA select-only combobox).
 * The select stays in the form, hidden, and keeps the real value: picking an option sets it and fires
 * input and change, so the filter scripts work unchanged. Without JavaScript the native select shows.
 */
(function () {
	var count = 0;
	var valueProp = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');

	function labelText(select) {
		var label = select.labels && select.labels[0];
		if (!label) {
			return select.getAttribute('aria-label') || '';
		}
		// A wrapping label also contains the option text; keep only the label's own text.
		return Array.prototype.filter.call(label.childNodes, function (node) {
			return node !== select && !(node.contains && node.contains(select));
		}).map(function (node) {
			return node.textContent;
		}).join(' ').replace(/\s+/g, ' ').trim();
	}

	function enhance(select) {
		var id = 'dd-' + (++count);
		var options = Array.prototype.slice.call(select.options);
		var active = -1;

		var wrap = document.createElement('div');
		wrap.className = 'dd';

		var box = document.createElement('div');
		box.className = 'dd-box';
		box.id = id;
		box.tabIndex = 0;
		box.setAttribute('role', 'combobox');
		box.setAttribute('aria-haspopup', 'listbox');
		box.setAttribute('aria-expanded', 'false');
		box.setAttribute('aria-controls', id + '-list');
		box.setAttribute('aria-label', labelText(select));

		// Every option label sits in one grid cell, so the box is as wide as the longest and never jumps.
		var value = document.createElement('span');
		value.className = 'dd-value';
		var labels = options.map(function (option) {
			var span = document.createElement('span');
			span.textContent = option.text;
			value.appendChild(span);
			return span;
		});

		var chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
		chevron.setAttribute('class', 'dd-chevron');
		chevron.setAttribute('viewBox', '0 0 24 24');
		chevron.setAttribute('aria-hidden', 'true');
		chevron.setAttribute('focusable', 'false');
		chevron.innerHTML = '<path d="M6 9l6 6 6-6"/>';

		box.appendChild(value);
		box.appendChild(chevron);

		var list = document.createElement('ul');
		list.className = 'dd-list';
		list.id = id + '-list';
		list.setAttribute('role', 'listbox');
		list.setAttribute('aria-label', box.getAttribute('aria-label'));
		list.tabIndex = -1;
		list.hidden = true;

		var items = options.map(function (option, i) {
			var li = document.createElement('li');
			li.id = id + '-' + i;
			li.className = 'dd-option';
			li.setAttribute('role', 'option');
			li.textContent = option.text;
			li.addEventListener('mousedown', function (event) {
				event.preventDefault(); // Keep focus on the box.
			});
			li.addEventListener('click', function () {
				choose(i);
				close();
			});
			li.addEventListener('mousemove', function () {
				setActive(i);
			});
			list.appendChild(li);
			return li;
		});

		wrap.appendChild(box);
		wrap.appendChild(list);
		select.parentNode.insertBefore(wrap, select);
		wrap.appendChild(select);
		select.hidden = true;
		select.tabIndex = -1;

		function sync() {
			var index = select.selectedIndex;
			labels.forEach(function (span, i) {
				span.className = i === index ? 'is-current' : '';
				span.setAttribute('aria-hidden', i === index ? 'false' : 'true');
			});
			items.forEach(function (li, i) {
				li.setAttribute('aria-selected', i === index ? 'true' : 'false');
			});
		}

		function setActive(i) {
			active = Math.max(0, Math.min(items.length - 1, i));
			items.forEach(function (li, n) {
				li.classList.toggle('is-active', n === active);
			});
			box.setAttribute('aria-activedescendant', items[active].id);
			var top = items[active].offsetTop;
			var bottom = top + items[active].offsetHeight;
			if (top < list.scrollTop) {
				list.scrollTop = top;
			} else if (bottom > list.scrollTop + list.clientHeight) {
				list.scrollTop = bottom - list.clientHeight;
			}
		}

		function open(start) {
			if (!list.hidden) {
				return;
			}
			list.hidden = false;
			box.setAttribute('aria-expanded', 'true');
			wrap.classList.add('is-open');
			setActive(typeof start === 'number' ? start : Math.max(0, select.selectedIndex));
		}

		function close() {
			list.hidden = true;
			box.setAttribute('aria-expanded', 'false');
			box.removeAttribute('aria-activedescendant');
			wrap.classList.remove('is-open');
		}

		function choose(i) {
			if (i === select.selectedIndex) {
				return;
			}
			select.selectedIndex = i;
			sync();
			select.dispatchEvent(new Event('input', { bubbles: true }));
			select.dispatchEvent(new Event('change', { bubbles: true }));
		}

		// Scripts that set select.value directly (clear filters, URL state) update the box too.
		Object.defineProperty(select, 'value', {
			configurable: true,
			get: function () {
				return valueProp.get.call(select);
			},
			set: function (v) {
				valueProp.set.call(select, v);
				sync();
			}
		});
		if (select.form) {
			select.form.addEventListener('reset', function () {
				window.setTimeout(sync, 0);
			});
		}

		box.addEventListener('click', function () {
			if (list.hidden) {
				open();
			} else {
				close();
			}
		});

		box.addEventListener('keydown', function (event) {
			var key = event.key;
			var isOpen = !list.hidden;

			if (!isOpen) {
				if (key === 'ArrowDown' || key === 'ArrowUp' || key === 'Enter' || key === ' ') {
					event.preventDefault();
					open();
				} else if (key === 'Home' || key === 'End') {
					event.preventDefault();
					open(key === 'Home' ? 0 : items.length - 1);
				} else if (key.length === 1 && /\S/.test(key)) {
					open(match(key, select.selectedIndex));
				}
				return;
			}

			if (key === 'ArrowDown' && !event.altKey) {
				event.preventDefault();
				setActive(active + 1);
			} else if (key === 'ArrowUp' && !event.altKey) {
				event.preventDefault();
				setActive(active - 1);
			} else if (key === 'Home' || key === 'PageUp') {
				event.preventDefault();
				setActive(0);
			} else if (key === 'End' || key === 'PageDown') {
				event.preventDefault();
				setActive(items.length - 1);
			} else if (key === 'Enter' || key === ' ' || (key === 'ArrowUp' && event.altKey)) {
				event.preventDefault();
				choose(active);
				close();
			} else if (key === 'Escape') {
				// Stop here so the mobile filter drawer stays open.
				event.preventDefault();
				event.stopPropagation();
				close();
			} else if (key === 'Tab') {
				choose(active);
				close();
			} else if (key.length === 1 && /\S/.test(key)) {
				setActive(match(key, active));
			}
		});

		// Type a letter to jump to the next option starting with it.
		function match(key, from) {
			var letter = key.toLowerCase();
			for (var n = 1; n <= items.length; n++) {
				var i = (from + n) % items.length;
				if (options[i].text.trim().toLowerCase().indexOf(letter) === 0) {
					return i;
				}
			}
			return Math.max(0, from);
		}

		box.addEventListener('blur', close);

		// A separate <label for> can't point at the box, so pass its clicks on.
		if (select.labels) {
			Array.prototype.forEach.call(select.labels, function (label) {
				if (!label.contains(wrap)) {
					label.addEventListener('click', function (event) {
						event.preventDefault();
						box.focus();
					});
				}
			});
		}

		sync();
	}

	Array.prototype.forEach.call(document.querySelectorAll('select.sel'), enhance);
})();
