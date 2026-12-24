
(function () {
	var root = document.documentElement;
	var Modes = window.QuireModes, Reading = window.QuireReading, Icons = window.QuireIcons;
	var WORDS = window.architraveWords || {};
	function t(word) { return WORDS[word] || word; }
	function icon(name, attrs) { return Icons && Icons.markup ? Icons.markup(name, attrs || '') : ''; }
	if (!Reading) return;
	
	var LOOKS = [{ id: 'auto', label: 'Automatic' }, { id: 'light', label: 'Light' }, { id: 'dark', label: 'Dark' }];
	var PALETTE = '[data-quire-modes="palette"] ';
	var panel, scrim, trigger = null, pressing = false;
	var modalBackground = [], backgroundObserver;
	function isPhone() { return !window.matchMedia('(min-width: 1010px)').matches; }
	function markBackground() {
		Array.prototype.forEach.call(document.body.children, function (el) {
			if (el === panel || el === scrim || el.hasAttribute('inert')) return;
			el.setAttribute('inert', '');
			modalBackground.push(el);
		});
	}
	function syncModal() {
		var modal = !panel.hidden && isPhone();
		scrim.hidden = !modal;
		panel.setAttribute('aria-modal', String(modal));
		if (modal) {
			if (!panel.contains(document.activeElement)) {
				var title = panel.querySelector('#reading-panel-title');
				if (title) title.focus({ preventScroll: true });
			}
			markBackground();
			backgroundObserver.observe(document.body, { childList: true });
		} else {
			backgroundObserver.disconnect();
			modalBackground.forEach(function (el) { el.removeAttribute('inert'); });
			modalBackground = [];
		}
	}
	function press(selector) {
		var row = document.querySelector(selector);
		if (!row) return;
		pressing = true;
		try { row.click(); } finally { pressing = false; }
	}
	function now() {
		var sideBtn = document.querySelector(PALETTE + '[data-side][aria-pressed="true"]');
		var mode = root.getAttribute('data-theme') || (Modes ? Modes.default : 'neutral-light');
		return {
			side: sideBtn ? sideBtn.getAttribute('data-side') : 'auto',
			resolvedSide: String(mode).split('-')[1] || 'light',
			reading: root.getAttribute(Reading.attribute) || 'default'
		};
	}
	
	function rest() {
		var own = root.getAttribute('data-reading-base');
		return own && Reading.ids.indexOf(own) !== -1 ? own : Reading.ids.indexOf('default') !== -1 ? 'default' : Reading.default;
	}
	function label(at) { return Reading.steps[at] ? Reading.steps[at].label : ''; }
	function share(at) { return Reading.ids.length > 1 ? Math.max(0, at) / (Reading.ids.length - 1) : 0; }
	
	var hand = null, justDragged = false;
	function size(at) {
		var id = Reading.ids[at];
		if (!id || id === now().reading) return;
		press('[data-quire-reading] [data-reading-step="' + id + '"]');
		var name = panel.querySelector('.rw-name'), range = panel.querySelector('[data-panel-range]');
		if (name) name.textContent = t(label(at));
		if (range) { range.value = at; range.setAttribute('aria-valuetext', t(label(at))); }
	}
	function handStart(e) {
		var rail = e.target.closest && e.target.closest('.rw-rail');
		if (!rail || e.button || hand) return;
		var box = rail.getBoundingClientRect(), way = box.width - 24;
		if (way <= 0) return;
		var at = box.left + 12 + way * (parseFloat(rail.style.getPropertyValue('--f')) || 0);
		var on = Math.abs(e.clientX - at) <= 12, off = on ? e.clientX - at : 0;
		hand = { rail: rail, id: e.pointerId, x: e.clientX, y: e.clientY, go: false, knob: on, to: function (x) { return Math.max(0, Math.min(1, (x - off - box.left - 12) / way)); } };
		if (e.pointerType !== 'touch') { handTake(); if (!on) handStep(e.clientX, false); }
	}
	function handTake() {
		hand.go = true;
		var range = hand.rail.querySelector('input');
		if (range) range.focus({ preventScroll: true });
		try { hand.rail.setPointerCapture(hand.id); } catch (x) {  }
	}
	function handStep(x, follow) {
		var f = hand.to(x), last = Reading.ids.length - 1, at = Math.round(f * last);
		hand.rail.classList.toggle('is-held', follow);
		hand.rail.style.setProperty('--f', String(follow ? f : share(at)));
		size(at);
	}
	function handMove(e) {
		if (!hand || e.pointerId !== hand.id) return;
		var dx = Math.abs(e.clientX - hand.x), dy = Math.abs(e.clientY - hand.y);
		if (!hand.go) {
			if (dy > 6 && dy >= dx) { hand = null; return; }
			if (dx <= 6) return;
			handTake();
		}
		if (dx > 2 || hand.rail.classList.contains('is-held')) handStep(e.clientX, true);
	}
	function handEnd(e) {
		if (!hand || e.pointerId !== hand.id) return;
		var h = hand;
		if (e.type === 'pointerup' && !h.go && !h.knob) handStep(e.clientX, false);
		h.rail.classList.remove('is-held');
		h.rail.style.setProperty('--f', String(share(Reading.ids.indexOf(now().reading))));
		hand = null;
		justDragged = true;
		setTimeout(function () { justDragged = false; render(); }, 60);
	}
	function render() {
		if (!panel || panel.hidden || hand) return; 
		var n = now(), ids = Reading.ids, at = ids.indexOf(n.reading), away = ids[at] !== rest();
		var active = document.activeElement, key = '';
		if (active && panel.contains(active)) {
			if (active.hasAttribute('data-panel-size')) key = '[data-panel-size="' + active.getAttribute('data-panel-size') + '"]';
			else if (active.hasAttribute('data-panel-range')) key = '[data-panel-range]';
			else if (active.hasAttribute('data-panel-side')) key = '[data-panel-side="' + active.getAttribute('data-panel-side') + '"]';
			else if (active.hasAttribute('data-panel-topbar')) key = '[data-panel-topbar="' + active.getAttribute('data-panel-topbar') + '"]';
			else if (active.hasAttribute('data-panel-close')) key = '[data-panel-close]';
			else if (active.id === 'reading-panel-title') key = '#reading-panel-title';
		}
		var dark = n.resolvedSide === 'dark';
		panel.innerHTML =
			'<div class="reading-window" data-side="' + (dark ? 'dark' : 'light') + '">' +
				'<div class="rw-bar">' +
					'<button type="button" class="rw-close" data-panel-close data-t-label="Close">' + icon('close') + '</button>' +
					'<p class="rw-title" id="reading-panel-title" tabindex="-1" data-t="Settings"></p>' +
				'</div>' +
				'<div class="rw-scroll">' +
					
					(window.architraveFixedSide ? '' : '<p class="rw-group" data-t="Appearance"></p>' +
					'<div class="rw-looks" role="radiogroup" data-t-label="Appearance">' +
						LOOKS.map(function (s) {
							var on = s.id === n.side;
							return '<button type="button" role="radio" class="rw-look' + (on ? ' is-on' : '') + '" aria-checked="' + on + '" data-panel-side="' + s.id + '">' +
								'<span data-t="' + s.label + '"></span></button>';
						}).join('') +
					'</div>') +
					'<p class="rw-group"><span data-t="Text size"></span>' + (away ?
						'<button type="button" class="rw-name is-away" data-panel-size="rest" data-t="' + label(at) + '" data-t-label="Reset text size" data-t-title="Reset text size"></button>' :
						'<span class="rw-name" data-t="' + label(at) + '"></span>') + '</p>' +
					'<div class="rw-size" role="group" data-t-label="Text size">' +
						'<span class="rw-a" aria-hidden="true">A</span>' +
						'<span class="rw-rail" style="--f:' + share(at) + '">' +
							ids.map(function (x, k) { return '<i style="--f:' + share(k) + '"></i>'; }).join('') +
							'<b class="rw-knob" aria-hidden="true"></b>' +
							'<input type="range" min="0" max="' + (ids.length - 1) + '" step="1" value="' + Math.max(0, at) + '" data-panel-range data-t-label="Text size">' +
						'</span>' +
						'<span class="rw-a rw-a-large" aria-hidden="true">A</span>' +
					'</div>' +
					(isPhone() && window.architraveTopBar ? (function () {
						var m = window.architraveTopBar.get();
						return '<p class="rw-group" data-t="Top bar"></p>' +
							'<div class="rw-looks rw-two" role="radiogroup" data-t-label="Top bar">' +
							[['hide', 'Hide on scroll'], ['show', 'Always show']].map(function (o) {
								var on = o[0] === m;
								return '<button type="button" role="radio" class="rw-look' + (on ? ' is-on' : '') + '" aria-checked="' + on + '" data-panel-topbar="' + o[0] + '"><span data-t="' + o[1] + '"></span></button>';
							}).join('') + '</div>';
					}()) : '') +
					(document.getElementById('shortcuts-sheet') ? '<button type="button" class="rw-keys" data-shortcuts-open aria-haspopup="dialog"><span data-t="Keyboard shortcuts"></span><kbd aria-hidden="true">?</kbd></button>' : '') +
				'</div>' +
			'</div>';
		Array.prototype.forEach.call(panel.querySelectorAll('[data-t]'), function (el) { el.textContent = t(el.getAttribute('data-t')); });
		Array.prototype.forEach.call(panel.querySelectorAll('[data-t-label]'), function (el) { el.setAttribute('aria-label', t(el.getAttribute('data-t-label'))); });
		Array.prototype.forEach.call(panel.querySelectorAll('[data-t-title]'), function (el) { el.title = t(el.getAttribute('data-t-title')); });
		var range = panel.querySelector('[data-panel-range]');
		if (range) range.setAttribute('aria-valuetext', t(label(at)));
		panel.setAttribute('data-panel-side', n.resolvedSide === 'dark' ? 'dark' : 'light');
		if (key) { var again = panel.querySelector(key); if (again) again.focus({ preventScroll: true }); }
		syncModal();
		anchor();
	}
	
	function anchor() {
		if (!panel || isPhone() || !trigger) return;
		var r = trigger.getBoundingClientRect();
		var stack = trigger.closest('.paper-stack');
		if (stack && stack.classList.contains('paper-corner-foot')) {
			var corner = Array.prototype.filter.call(document.querySelectorAll('.rail-collapse-corner, .rail-expand'), function (c) { var b = c.getBoundingClientRect(); return b.width > 0 && b.height > 0; })[0];
			var paper = document.querySelector('.frame-paper'), bar = document.getElementById('wpadminbar');
			var headTop = Math.max(16, corner ? corner.getBoundingClientRect().top : 0, paper ? paper.getBoundingClientRect().top + 8 : 0, bar ? bar.getBoundingClientRect().bottom + 8 : 0);
			var sb = stack.getBoundingClientRect();
			panel.classList.add('is-above');
			panel.style.setProperty('--panel-anchor-bottom', Math.round(window.innerHeight - sb.bottom) + 'px');
			panel.style.setProperty('--panel-anchor-max', Math.round(sb.bottom - headTop) + 'px');
			panel.style.setProperty('--panel-anchor-right', Math.round(window.innerWidth - r.left + 8) + 'px');
			panel.style.transformOrigin = 'right bottom';
			return;
		}
		var foot = trigger.closest('.rail-foot');
		if (foot) {
			var cornerF = Array.prototype.filter.call(document.querySelectorAll('.rail-collapse-corner, .rail-expand'), function (c) { var b = c.getBoundingClientRect(); return b.width > 0 && b.height > 0; })[0];
			var paperF = document.querySelector('.frame-paper'), barF = document.getElementById('wpadminbar');
			var headTopF = Math.max(16, cornerF ? cornerF.getBoundingClientRect().top : 0, paperF ? paperF.getBoundingClientRect().top + 8 : 0, barF ? barF.getBoundingClientRect().bottom + 8 : 0);
			var fb = foot.getBoundingClientRect();
			var wF = panel.offsetWidth || parseFloat(getComputedStyle(panel).width) || 360;
			
			var inBarF = document.body.classList.contains('has-frame') && (document.body.classList.contains('nav-top') || document.body.classList.contains('nav-bottom'));
			var gapF = inBarF ? 4 : 8;
			var moreF = foot.classList.contains('has-search') ? foot.querySelector('.sidebar-search') : foot.querySelector('.rail-more-trigger'); 
			var mb = moreF && moreF.getClientRects().length ? moreF.getBoundingClientRect() : null;
			var topF = !inBarF && mb ? mb.top : fb.top;
			var leftF = !inBarF && mb ? Math.min(mb.left, r.left) : fb.left;
			var edgeF = !inBarF && mb ? Math.max(mb.right, r.right) : fb.right;
			if (!inBarF && mb) panel.style.setProperty('--rw-width', Math.round(edgeF - leftF) + 'px');
			wF = !inBarF && mb ? Math.round(edgeF - leftF) : wF;
			var rightF = inBarF ? r.right : (paperF ? paperF.getBoundingClientRect().right : fb.right);
			if (fb.top < window.innerHeight / 2) {
				var topB = Math.round(fb.bottom + gapF);
				panel.classList.remove('is-above');
				panel.style.setProperty('--panel-anchor-top', topB + 'px');
				panel.style.setProperty('--panel-anchor-max', Math.round(window.innerHeight - topB - 16) + 'px');
				panel.style.setProperty('--panel-anchor-right', Math.round(window.innerWidth - rightF) + 'px');
				panel.style.transformOrigin = 'right top';
				return;
			}
			panel.classList.add('is-above');
			panel.style.setProperty('--panel-anchor-bottom', Math.round(window.innerHeight - topF + gapF) + 'px');
			panel.style.setProperty('--panel-anchor-max', Math.round(topF - gapF - headTopF) + 'px');
			var railRight = paperF && fb.left > paperF.getBoundingClientRect().left;
			var inBar = inBarF && document.body.classList.contains('nav-bottom');
			panel.style.setProperty('--panel-anchor-right', Math.round(inBar ? window.innerWidth - rightF : railRight ? window.innerWidth - edgeF : window.innerWidth - (leftF + wF)) + 'px');
			panel.style.transformOrigin = (railRight || inBar) ? 'right bottom' : 'left bottom';
			return;
		}
		if (stack && stack.getBoundingClientRect().width > stack.getBoundingClientRect().height) {
			var sr = stack.getBoundingClientRect(), topR = Math.round(sr.bottom + 8);
			panel.classList.remove('is-above');
			panel.style.setProperty('--panel-anchor-max', Math.round(window.innerHeight - topR - 16) + 'px');
			panel.style.setProperty('--panel-anchor-top', topR + 'px');
			panel.style.setProperty('--panel-anchor-right', Math.round(window.innerWidth - r.right) + 'px');
			panel.style.transformOrigin = 'right top';
			return;
		}
		panel.style.transformOrigin = '';
		var above = r.top > window.innerHeight / 2;
		panel.classList.toggle('is-above', above);
		panel.style.setProperty('--panel-anchor-top', Math.round(r.bottom + 8) + 'px');
		panel.style.setProperty('--panel-anchor-bottom', Math.round(window.innerHeight - r.top + 8) + 'px');
		panel.style.setProperty('--panel-anchor-right', Math.max(8, Math.round(window.innerWidth - r.right)) + 'px');
	}
	function open(btn) {
		trigger = btn;
		if (window.ArchitraveMoreMenu) window.ArchitraveMoreMenu.close();
		anchor();
		panel.hidden = false;
		document.body.setAttribute('data-aa-open', ''); 
		panel.classList.remove('is-opening'); void panel.offsetWidth; panel.classList.add('is-opening');
		render();
		document.querySelectorAll('[data-reading-panel-open]').forEach(function (b) { b.setAttribute('aria-expanded', b === btn ? 'true' : 'false'); });
		var title = panel.querySelector('#reading-panel-title');
		if (title && title.getClientRects().length) { if (document.activeElement !== title) title.focus({ preventScroll: true }); }
		else panel.focus({ preventScroll: true }); 
	}
	function canRestoreFocus(btn) {
		return btn && btn.getClientRects().length && !btn.closest('[inert]') && getComputedStyle(btn).visibility === 'visible';
	}
	function close(keepFocus) {
		if (!panel || panel.hidden) return;
		panel.hidden = true;
		document.body.removeAttribute('data-aa-open');
		syncModal();
		document.querySelectorAll('[data-reading-panel-open]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
		var menu = isPhone() && document.querySelector('.mobile-panel-trigger');
		var target = canRestoreFocus(trigger) ? trigger : canRestoreFocus(menu) ? menu : Array.prototype.find.call(
			document.querySelectorAll('[data-reading-panel-open]'), canRestoreFocus
		);
		if (target && !keepFocus) target.focus({ preventScroll: true });
	}
	window.ArchitraveReadingPanel = { close: close };
	window.addEventListener('resize', function () { if (panel && !panel.hidden) { anchor(); render(); } });
	window.addEventListener('scroll', function () { if (panel && !panel.hidden) anchor(); }, { passive: true });
	document.addEventListener('DOMContentLoaded', function () {
		if (!document.querySelector('[data-reading-panel-open]')) return;
		panel = document.createElement('div');
		panel.className = 'reading-panel reading-panel-tiny quire-surface';
		panel.setAttribute('role', 'dialog');
		panel.setAttribute('aria-label', t('Settings'));
		panel.setAttribute('tabindex', '-1');
		panel.hidden = true;
		scrim = document.createElement('div');
		scrim.className = 'reading-panel-scrim';
		scrim.hidden = true;
		document.body.appendChild(scrim);
		document.body.appendChild(panel);
		backgroundObserver = new MutationObserver(markBackground);
		panel.addEventListener('pointerdown', handStart);
		panel.addEventListener('mousedown', function (e) { if (e.target.closest('.rw-rail')) e.preventDefault(); }); 
		document.addEventListener('pointermove', handMove);
		document.addEventListener('pointerup', handEnd);
		document.addEventListener('pointercancel', handEnd);
		panel.addEventListener('input', function (e) { if (e.target.matches('[data-panel-range]')) { size(+e.target.value); render(); } });
		new MutationObserver(function () { render(); }).observe(root, { attributes: true, attributeFilter: ['data-theme', Reading.attribute] });
		document.addEventListener('click', function (e) {
			if (pressing || justDragged) return;
			var opener = e.target.closest('[data-reading-panel-open]');
			if (opener) { e.preventDefault(); if (panel.hidden || trigger !== opener) open(opener); else close(); return; }
			if (panel.hidden) return;
			if (!panel.contains(e.target)) { if (e.isTrusted) close(); return; }
			var b = e.target.closest('button');
			if (!b || b.getAttribute('aria-disabled') === 'true') return;
			if (b.hasAttribute('data-panel-close')) { close(); return; }
			if (b.hasAttribute('data-panel-size')) {
				press('[data-quire-reading] [data-reading-step="' + rest() + '"]');
			} else if (b.hasAttribute('data-panel-side')) {
				press(PALETTE + '[data-side="' + b.getAttribute('data-panel-side') + '"]');
			} else if (b.hasAttribute('data-panel-topbar') && window.architraveTopBar) {
				window.architraveTopBar.set(b.getAttribute('data-panel-topbar'));
			}
			render();
			if (b.hasAttribute('data-panel-size')) { var range = panel.querySelector('[data-panel-range]'); if (range) range.focus(); } 
		});
		document.addEventListener('keydown', function (e) {
			if (e.key !== 'Tab' || !panel || panel.hidden || panel.getAttribute('aria-modal') !== 'true') return;
			var stops = [].filter.call(panel.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'), function (el) {
				return !el.disabled && el.getClientRects().length > 0;
			});
			if (!stops.length) { e.preventDefault(); return; }
			var first = stops[0], last = stops[stops.length - 1], at = document.activeElement;
			var inside = stops.indexOf(at) !== -1;
			if (e.shiftKey && (!inside || at === first)) { e.preventDefault(); last.focus(); }
			else if (!e.shiftKey && (!inside || at === last)) { e.preventDefault(); first.focus(); }
		});
		document.addEventListener('keydown', function (e) {
			if (!e.altKey || e.metaKey || e.ctrlKey || e.shiftKey || e.code !== 'KeyS') return;
			if (e.target && e.target.closest && e.target.closest('input, textarea, select, [contenteditable=""], [contenteditable="true"]')) return;
			e.preventDefault();
			if (!panel.hidden) { close(); return; }
			var door = Array.prototype.filter.call(document.querySelectorAll('[data-reading-panel-open]'), function (b) { return b.getClientRects().length && getComputedStyle(b).visibility !== 'hidden'; })[0];
			if (door) open(door);
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && panel && !panel.hidden && !document.querySelector('.rail-more-trigger[aria-expanded="true"], .rail-more-sub:not([hidden])')) { e.preventDefault(); close(); }
		});
	});
})();
