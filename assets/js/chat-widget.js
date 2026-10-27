/**
 * Chat widget: floating button and panel that talk to the Cloudflare Worker.
 * Copy and the endpoint come from <script id="chat-config"> (inc/chatbot.php), which also
 * renders the button and loads this script and its styles when the button is first clicked.
 *
 * The conversation is kept in sessionStorage for this tab only, so it survives clicking
 * through to a job page. Nothing is stored by the Worker.
 */
(function () {
	var configEl = document.getElementById('chat-config');
	if (!configEl) {
		return;
	}
	var config;
	try {
		config = JSON.parse(configEl.textContent);
	} catch (e) {
		return;
	}
	if (!config.endpoint) {
		return;
	}

	var STORE_KEY = 'affinityChat';
	var MAX_HISTORY = 6;
	var history = [];
	try {
		history = JSON.parse(window.sessionStorage.getItem(STORE_KEY) || '[]');
	} catch (e) {
		history = [];
	}

	function el(tag, attrs, children) {
		var node = document.createElement(tag);
		Object.keys(attrs || {}).forEach(function (key) {
			if (key === 'text') {
				node.textContent = attrs[key];
			} else if (key === 'className') {
				node.className = attrs[key];
			} else {
				node.setAttribute(key, attrs[key]);
			}
		});
		(children || []).forEach(function (child) {
			node.appendChild(child);
		});
		return node;
	}

	function icon(name) {
		var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
		svg.setAttribute('class', 'i');
		svg.setAttribute('aria-hidden', 'true');
		svg.setAttribute('focusable', 'false');
		var use = document.createElementNS('http://www.w3.org/2000/svg', 'use');
		use.setAttribute('href', '#i-' + name);
		svg.appendChild(use);
		return svg;
	}

	/* Build the widget */

	// The launcher is in the page already (inc/chatbot.php); this script loads on its first click.
	var root = document.querySelector('.chat');
	var launcher = root && root.querySelector('.chat-launcher');
	if (!launcher) {
		return;
	}
	launcher.setAttribute('aria-controls', 'chat-panel');
	var closeButton = el('button', { type: 'button', className: 'chat-close', 'aria-label': config.close }, [icon('close')]);
	var log = el('div', { className: 'chat-log', role: 'log', 'aria-live': 'polite', 'aria-relevant': 'additions' });
	var starters = el('div', { className: 'chat-starters' });
	var typing = el('div', { className: 'chat-typing', role: 'status' });
	var input = el('textarea', { id: 'chat-input', rows: '1', maxlength: '500', placeholder: config.placeholder, autocomplete: 'off' });
	var sendButton = el('button', { type: 'submit', className: 'chat-send' }, [icon('arrow'), el('span', { className: 'sr-only', text: config.send })]);
	var form = el('form', { className: 'chat-form' }, [
		el('label', { className: 'sr-only', for: 'chat-input', text: config.inputLabel }),
		input,
		sendButton
	]);
	var logo = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
	logo.setAttribute('viewBox', '0 0 38.5 36');
	logo.setAttribute('aria-hidden', 'true');
	logo.innerHTML = '<path d="M1 33 12.5 3 24 33h-6.5L13 25.5 8.5 33z" fill="#FF7AB6"/><path d="M20.5 4h17l-1.6 6.5h-5L26.1 33h-6.8l4.8-22.5h-5z" fill="#BFF0DC" stroke="#062B26" stroke-width="1.6" stroke-linejoin="round" paint-order="stroke"/>';

	var panel = el('section', { id: 'chat-panel', className: 'chat-panel', role: 'dialog', 'aria-labelledby': 'chat-title', hidden: '' }, [
		// A div, not a header: inside the dialog a header would count as a second banner landmark.
		el('div', { className: 'chat-head' }, [
			el('span', { className: 'chat-logo' }, [logo]),
			el('h2', { id: 'chat-title', text: config.title }),
			closeButton
		]),
		log,
		starters,
		typing,
		form,
		el('p', { className: 'chat-note', text: config.note })
	]);

	root.insertBefore(panel, launcher);

	/* Messages */

	// Turn reply text into safe DOM: paragraphs, "- " lists, **bold** and links to pages on this site.
	function inline(text, parent) {
		var pattern = /\[([^\]]+)\]\((\/[^)\s]*)\)|\*\*([^*]+)\*\*|(\/(?:jobs|contact|for-employers)\/[a-z0-9\-\/?=&%\[\]]*)/g;
		var last = 0;
		var match;
		while ((match = pattern.exec(text))) {
			if (match.index > last) {
				parent.appendChild(document.createTextNode(text.slice(last, match.index)));
			}
			if (match[1]) {
				parent.appendChild(link(match[2], match[1]));
			} else if (match[3]) {
				parent.appendChild(el('strong', { text: match[3] }));
			} else {
				var path = match[4].replace(/[.,;:!?]+$/, '');
				parent.appendChild(link(path, path));
				last = match.index + path.length;
				pattern.lastIndex = last;
				continue;
			}
			last = pattern.lastIndex;
		}
		if (last < text.length) {
			parent.appendChild(document.createTextNode(text.slice(last)));
		}
	}

	function link(href, label) {
		if (href.charAt(0) !== '/' || href.charAt(1) === '/') {
			return document.createTextNode(label);
		}
		return el('a', { href: href, text: label });
	}

	function renderText(text, bubble) {
		text.split(/\n{2,}/).forEach(function (block) {
			var lines = block.split('\n');
			var isList = lines.every(function (line) {
				return /^\s*(?:[-*•]|\d+\.)\s+/.test(line) || !line.trim();
			});
			if (isList) {
				var list = el('ul');
				lines.forEach(function (line) {
					if (line.trim()) {
						var item = el('li');
						inline(line.replace(/^\s*(?:[-*•]|\d+\.)\s+/, ''), item);
						list.appendChild(item);
					}
				});
				bubble.appendChild(list);
			} else {
				var p = el('p');
				lines.forEach(function (line, i) {
					if (i) {
						p.appendChild(el('br'));
					}
					inline(line, p);
				});
				bubble.appendChild(p);
			}
		});
	}

	function addMessage(role, text) {
		var bubble = el('div', { className: 'chat-msg chat-msg-' + (role === 'user' ? 'user' : 'bot') });
		if (role === 'user') {
			bubble.appendChild(el('p', { text: text }));
		} else {
			renderText(text, bubble);
		}
		log.appendChild(bubble);
		log.scrollTop = log.scrollHeight;
	}

	function save() {
		try {
			window.sessionStorage.setItem(STORE_KEY, JSON.stringify(history.slice(-20)));
		} catch (e) {
			// Private mode or storage full: the chat still works for this page.
		}
	}

	function renderStarters() {
		starters.textContent = '';
		if (history.length) {
			starters.hidden = true;
			return;
		}
		starters.hidden = false;
		(config.starters || []).forEach(function (text) {
			var chip = el('button', { type: 'button', className: 'chat-starter', text: text });
			chip.addEventListener('click', function () {
				send(text);
			});
			starters.appendChild(chip);
		});
	}

	var rendered = false;
	function renderLog() {
		if (rendered) {
			return;
		}
		rendered = true;
		if (config.greeting) {
			addMessage('assistant', config.greeting);
		}
		history.forEach(function (message) {
			addMessage(message.role, message.content);
		});
		renderStarters();
	}

	/* Sending */

	var busy = false;
	function setBusy(state) {
		busy = state;
		sendButton.disabled = state;
		typing.textContent = '';
		if (state) {
			typing.appendChild(el('span', { className: 'chat-dots', 'aria-hidden': 'true' }, [el('span'), el('span'), el('span')]));
			typing.appendChild(el('span', { text: config.typing }));
		}
		typing.classList.toggle('is-active', state);
	}

	function send(text) {
		text = (text || '').trim();
		if (!text || busy) {
			return;
		}
		history.push({ role: 'user', content: text });
		save();
		addMessage('user', text);
		renderStarters();
		input.value = '';
		resize();
		setBusy(true);

		var controller = 'AbortController' in window ? new AbortController() : null;
		var timer = window.setTimeout(function () {
			if (controller) {
				controller.abort();
			}
		}, 25000);

		fetch(config.endpoint, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify({ messages: history.slice(-MAX_HISTORY) }),
			signal: controller ? controller.signal : undefined
		})
			.then(function (response) {
				return response.json();
			})
			.then(function (data) {
				var reply = data && typeof data.reply === 'string' && data.reply ? data.reply : config.error;
				// Limit and error notices are shown but kept out of the history sent to the model.
				if (!data.limited && !data.error) {
					history.push({ role: 'assistant', content: reply });
					save();
				}
				addMessage('assistant', reply);
			})
			.catch(function () {
				addMessage('assistant', config.error);
			})
			.then(function () {
				window.clearTimeout(timer);
				setBusy(false);
			});
	}

	form.addEventListener('submit', function (event) {
		event.preventDefault();
		send(input.value);
	});

	input.addEventListener('keydown', function (event) {
		if (event.key === 'Enter' && !event.shiftKey) {
			event.preventDefault();
			send(input.value);
		}
	});

	function resize() {
		input.style.height = 'auto';
		input.style.height = Math.min(input.scrollHeight, 120) + 'px';
	}
	input.addEventListener('input', resize);

	/* Opening and closing */

	function open() {
		renderLog();
		panel.hidden = false;
		launcher.setAttribute('aria-expanded', 'true');
		root.classList.add('is-open');
		document.documentElement.classList.add('chat-open');
		log.scrollTop = log.scrollHeight;
		input.focus();
	}

	function close() {
		panel.hidden = true;
		launcher.setAttribute('aria-expanded', 'false');
		root.classList.remove('is-open');
		document.documentElement.classList.remove('chat-open');
		launcher.focus();
	}

	launcher.addEventListener('click', function () {
		if (panel.hidden) {
			open();
		} else {
			close();
		}
	});
	closeButton.addEventListener('click', close);

	panel.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			event.preventDefault();
			close();
			return;
		}
		// Keep Tab inside the panel while it is open.
		if (event.key === 'Tab') {
			var focusables = Array.prototype.filter.call(panel.querySelectorAll('a[href], button:not([disabled]), textarea'), function (node) {
				return node.offsetParent !== null;
			});
			var first = focusables[0];
			var last = focusables[focusables.length - 1];
			if (event.shiftKey && document.activeElement === first) {
				event.preventDefault();
				last.focus();
			} else if (!event.shiftKey && document.activeElement === last) {
				event.preventDefault();
				first.focus();
			}
		}
	});

	// Loaded by that first click, so answer it.
	open();
})();
