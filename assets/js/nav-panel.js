
(function () {
	var trigger = document.querySelector('.mobile-panel-trigger');
	var searchBtn = document.querySelector('.mobile-panel [data-search]'); 
	var panel = document.getElementById('mobile-panel');
	if (!trigger || !panel) {
		return;
	}
	var footBtns = [].slice.call(
		panel.querySelectorAll('.mobile-panel-foot [data-opens]')
	);
	var subFor = function (name) {
		return panel.querySelector('[data-modal-sub="' + name + '"]');
	};
	var scrim = panel.querySelector('.quire-scrim');
	panel.querySelectorAll('button.quire-nav-section-head').forEach(function (head) {
		head.setAttribute('aria-expanded', 'true');
		head.setAttribute('inert', '');
		head.setAttribute('tabindex', '-1');
		window.architraveFold.setInert(foldFor(head), true, head);
	});
	function foldFor(head) {
		var next = head.nextElementSibling;
		if (!next && head.parentElement) {
			next = head.parentElement.nextElementSibling;
		}
		return next && next.classList.contains('quire-nav-section-body')
			? next
			: null;
	}
	function openModal() {
		return [].slice
			.call(panel.querySelectorAll('[data-modal-sub]'))
			.filter(function (s) {
				return !s.hidden;
			})[0] || null;
	}
	var subs = [].slice.call(panel.querySelectorAll('[data-modal-sub]'));
	var WORDS = window.architraveWords || {};
	var NAMES = window.architraveNavPanel || {};
	var SAYS = {
		search: (searchBtn && (searchBtn.getAttribute('aria-label') || searchBtn.textContent.trim())) || 'Search', 
		openMenu: (trigger && trigger.getAttribute('aria-label')) || 'Open menu',
		closeSearch: NAMES.closeSearch || 'Close search',
		closeMenu: NAMES.closeMenu || 'Close menu'
	};
	function backRow() {
		var icon = window.QuireIcons ? window.QuireIcons.markup('chevron-left', '') : '';
		return (
			'<button type="button" class="quire-menu-item mobile-modal-back" role="menuitem" data-branch="settings">' +
			'<span class="quire-menu-icon" aria-hidden="true">' + icon + '</span>' +
			'<span class="quire-menu-label">' + (WORDS.Settings || 'Appearance') + '</span>' +
			'</button>'
		);
	}
	function ensureBack(s) {
		if (s.dataset.modalSub === 'settings' || s.querySelector('.mobile-modal-back')) {
			return;
		}
		var isList = s.tagName === 'UL' || s.tagName === 'OL';
		var sep = '<hr class="quire-menu-separator">';
		s.insertAdjacentHTML(
			'afterbegin',
			isList ? '<li>' + backRow() + '</li><li>' + sep + '</li>' : backRow() + sep
		);
	}
	subs.forEach(function (s) {
		ensureBack(s);
		if (window.MutationObserver) {
			new MutationObserver(function () {
				ensureBack(s);
			}).observe(s, { childList: true });
		}
	});
	function setModalOpen(name, open) {
		subs.forEach(function (s) {
			s.hidden = !(open && s.dataset.modalSub === name);
		});
		footBtns.forEach(function (b) {
			var mine = open && (b.dataset.opens === name || b.dataset.opens === 'settings');
			b.setAttribute('aria-expanded', String(!!mine));
		});
	}
	function show(name) {
		panel.querySelectorAll('.sheet-takeover').forEach(function (p) {
			p.hidden = p.dataset.panel !== name;
		});
		panel.toggleAttribute('data-taken', !!name);
		if (searchBtn) {
			searchBtn.setAttribute('aria-expanded', name === 'search' ? 'true' : 'false');
			if (name === 'search') searchBtn.setAttribute('aria-label', SAYS.closeSearch); else searchBtn.removeAttribute('aria-label'); 
		}
		if (name === 'search') {
			var field = panel.querySelector('[data-panel="search"] input');
			if (field) {
				field.focus();
			}
		}
	}
	function setOpen(open) {
		if (open) {
			var bar = document.querySelector('.mobile-nav-bar');
			if (bar) {
				document.documentElement.style.setProperty(
					'--architrave-panel-top',
					Math.round(bar.getBoundingClientRect().bottom) + 'px'
				);
			}
			panel.setAttribute('data-open', '');
		} else {
			panel.removeAttribute('data-open');
			show(null);
			setModalOpen(null, false);
		}
		trigger.setAttribute('aria-expanded', String(open));
		trigger.setAttribute('aria-label', open ? SAYS.closeMenu : SAYS.openMenu);
		document.body.style.overflow = open ? 'hidden' : '';
	}
	trigger.addEventListener('click', function () {
		setOpen(!panel.hasAttribute('data-open'));
	});
	(function () {
		var root = document.documentElement;
		document.addEventListener('pointerdown', function () { root.setAttribute('data-input', 'pointer'); }, true);
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Tab' || e.key.indexOf('Arrow') === 0) root.setAttribute('data-input', 'key');
		}, true);
	}());
	(function () {
		var bar = document.querySelector('.mobile-nav-bar');
		var list = panel.querySelector('.mobile-panel-scroll');
		if (!bar) return;
		function line() {
			var under = panel.hasAttribute('data-open') ? (list && list.scrollTop > 0) : window.scrollY > 0;
			bar.toggleAttribute('data-scrolled', !!under);
		}
		window.addEventListener('scroll', line, { passive: true });
		if (list) list.addEventListener('scroll', line, { passive: true });
		new MutationObserver(line).observe(panel, { attributes: true, attributeFilter: ['data-open'] });
		line();
	}());
	(function () {
		var bar = document.querySelector('.mobile-nav-bar');
		if (!bar) return;
		var root = document.documentElement, KEY = 'architrave-topbar';
		var still = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : { matches: false };
		function mode() {
			var v = null;
			try { v = localStorage.getItem(KEY); } catch (e) { v = null; }
			return v === 'show' || v === 'hide' ? v : (still.matches ? 'show' : 'hide');
		}
		function apply() {
			var m = mode();
			root.setAttribute('data-topbar', m);
			if (m === 'show') bar.removeAttribute('data-away');
		}
		window.architraveTopBar = {
			get: mode,
			set: function (v) {
				if (v !== 'show' && v !== 'hide') return;
				try { localStorage.setItem(KEY, v); } catch (e) {  }
				apply();
			}
		};
		apply();
		var last = window.scrollY, ticking = false;
		window.addEventListener('scroll', function () {
			if (ticking) return;
			ticking = true;
			requestAnimationFrame(function () {
				var y = window.scrollY;
				if (mode() !== 'hide' || panel.hasAttribute('data-open') || y < bar.offsetHeight || y < last - 4) bar.removeAttribute('data-away');
				else if (y > last + 4) bar.setAttribute('data-away', '');
				last = y;
				ticking = false;
			});
		}, { passive: true });
		bar.addEventListener('focusin', function () { bar.removeAttribute('data-away'); });
	}());
	if (searchBtn) {
		var toTakeover = function () {
			if (!panel.hasAttribute('data-open')) {
				setOpen(true);
			}
			show('search');
		};
		searchBtn.addEventListener('click', function () {
			if (searchBtn.getAttribute('aria-expanded') === 'true') {
				show(null);
				return;
			}
			var wasOpen = panel.hasAttribute('data-open');
			if (!window.architraveSearch) {
				toTakeover();
				return;
			}
			searchBtn.focus({ preventScroll: true });
			if (!window.architraveSearch.open(toTakeover)) {
				return;
			}
			void wasOpen;
		});
	}
	footBtns.forEach(function (b) {
		b.addEventListener('click', function () {
			var s = subFor(b.dataset.opens);
			setModalOpen(b.dataset.opens, !!s && s.hidden);
		});
	});
	panel.addEventListener('click', function (e) {
		var row = e.target.closest('[data-modal-sub] [data-branch]');
		if (!row) {
			return;
		}
		setModalOpen(row.dataset.branch, !!subFor(row.dataset.branch));
	});
	if (scrim) {
		scrim.addEventListener('click', function () {
			setModalOpen(null, false);
		});
	}
	document.addEventListener('click', function (e) {
		var link = e.target.closest(
			'.mobile-panel a[href], .mobile-nav-bar a[href], .site-search a[href]'
		);
		if (
			!link ||
			e.defaultPrevented ||
			e.metaKey ||
			e.ctrlKey ||
			e.shiftKey ||
			e.altKey ||
			link.target === '_blank'
		) {
			return;
		}
		link.classList.add('is-pressed');
	});
	function unpress() {
		document
			.querySelectorAll(
				'.mobile-panel .is-pressed, .mobile-nav-bar .is-pressed, .site-search .is-pressed'
			)
			.forEach(function (el) {
				el.classList.remove('is-pressed');
			});
	}
	window.addEventListener('pagehide', unpress);
	window.addEventListener('pageshow', unpress);
	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape' || !panel.hasAttribute('data-open')) {
			return;
		}
		if (e.defaultPrevented || document.documentElement.classList.contains('has-site-search')) {
			return;
		}
		var modal = openModal();
		if (modal) {
			if (modal.dataset.modalSub !== 'settings' && subFor('settings')) {
				setModalOpen('settings', true);
				return;
			}
			var owner = footBtns.filter(function (b) {
				return subFor(b.dataset.opens) === modal || b.dataset.opens === 'settings';
			})[0];
			setModalOpen(null, false);
			if (owner) {
				owner.focus();
			}
			return;
		}
		if (panel.hasAttribute('data-taken')) {
			show(null);
			return;
		}
		setOpen(false);
		trigger.focus();
	});
	panel.addEventListener('click', function (e) {
		if (e.target.closest('[data-reading-panel-open]')) {
			setOpen(false);
			return;
		}
		var head = e.target.closest('button.quire-nav-section-head');
		if (head) {
			return;
		}
		var link = e.target.closest('a');
		if (link && !replacesThisPage(link, e)) {
			setOpen(false);
		}
	});
	function replacesThisPage(link, e) {
		if (e.defaultPrevented || e.button !== 0) {
			return false;
		}
		if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
			return false;
		}
		if (link.target && link.target !== '_self') {
			return false;
		}
		if (link.hasAttribute('download')) {
			return false;
		}
		var href = link.getAttribute('href');
		if (!href || href.charAt(0) === '#') {
			return false;
		}
		var url;
		try {
			url = new URL(link.href, location.href);
		} catch (err) {
			return false;
		}
		if (url.protocol !== 'http:' && url.protocol !== 'https:') {
			return false;
		}
		return !(
			url.pathname === location.pathname &&
			url.search === location.search &&
			url.hash
		);
	}
	window.addEventListener('pageshow', function (e) {
		if (e.persisted && panel.hasAttribute('data-open')) {
			setOpen(false);
		}
	});
	var bp = getComputedStyle(document.documentElement)
		.getPropertyValue('--breakpoint-reading-shell')
		.trim();
	if (bp) {
		var phone = window.matchMedia('(max-width: ' + bp + ')');
		var leaving = function (e) {
			if (!e.matches) {
				setOpen(false);
			}
		};
		if (phone.addEventListener) {
			phone.addEventListener('change', leaving);
		} else {
			phone.addListener(leaving);
		}
	}
})();
