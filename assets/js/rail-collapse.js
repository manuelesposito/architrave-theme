
(function () {
	var KEY = 'architraveRailSections';
	var stored = {};
	try {
		stored = JSON.parse(localStorage.getItem(KEY) || '{}');
	} catch (e) {
	}
	var heads = document.querySelectorAll(
		'.sidebar-column button.quire-nav-section-head[data-section]'
	);
	var asBar = document.body.matches('.nav-top.has-frame, .nav-bottom.has-frame'); 
	Array.prototype.forEach.call(asBar ? [] : heads, function (head) {
		var id = head.dataset.section;
		var body = head.parentElement && head.parentElement.nextElementSibling;
		if (!body || !body.classList.contains('quire-nav-section-body')) {
			return;
		}
		var holdsCurrent = !!body.querySelector(
			'[aria-current="page"], .current-menu-item, .current_page_item'
		);
		var fallback = head.dataset.default !== 'shut';
		var open = holdsCurrent || (typeof stored[id] === 'boolean' ? stored[id] : fallback);
		head.setAttribute('aria-expanded', String(open));
		window.architraveFold.setInert(body, open, head);
	});
	var early = document.getElementById('architrave-rail-shut');
	if (early) early.parentNode.removeChild(early);
	document.addEventListener('click', function (e) {
		var head = e.target.closest(
			'.sidebar-column button.quire-nav-section-head[data-section]'
		);
		if (!head) {
			return;
		}
		var open = head.getAttribute('aria-expanded') !== 'true';
		head.setAttribute('aria-expanded', String(open));
		var body = head.parentElement && head.parentElement.nextElementSibling;
		if (body && body.classList.contains('quire-nav-section-body')) {
			window.architraveFold.setInert(body, open, head);
		}
		stored[head.dataset.section] = open;
		try {
			localStorage.setItem(KEY, JSON.stringify(stored));
		} catch (err) {
		}
	});
})();
(function () {
	function titleTruncated() {
		var labels = document.querySelectorAll(
			'.sidebar-column .wp-block-navigation-item__label, .sidebar-column .wp-block-pages-list__item__link > span, .sidebar-column .quire-nav-section-head > *'
		);
		Array.prototype.forEach.call(labels, function (el) {
			if (el.scrollWidth > el.clientWidth + 1) {
				el.setAttribute('title', el.textContent.trim());
			} else {
				el.removeAttribute('title');
			}
		});
	}
	if (window.requestAnimationFrame) {
		window.requestAnimationFrame(titleTruncated);
	} else {
		titleTruncated();
	}
	window.addEventListener('resize', titleTruncated);
})();
(function () {
	var KEY = 'architraveRailCollapsed';
	var root = document.documentElement;
	var rail = document.getElementById('architrave-rail');
	var collapseBtn = document.querySelector('.rail-collapse-btn');
	var expandBtn = document.querySelector('.rail-expand-btn');
	if (!rail || !collapseBtn || !expandBtn) {
		return;
	}
	var settled = false; 
	function apply(collapsed, focusEl) {
		var active = document.activeElement;
		var focusLost = collapsed ? rail.contains(active) : active === expandBtn;
		
		
		var pinning = !collapsed && (root.hasAttribute('data-rail-peek') || root.hasAttribute('data-bar-peek'));
		if (pinning) {
			root.setAttribute('data-rail-pin', '');
			requestAnimationFrame(function () {
				requestAnimationFrame(function () { root.removeAttribute('data-rail-pin'); });
			});
		}
		if (!pinning && settled && !root.hasAttribute('data-focus-pressing') && window.ArchitraveFocus) { 
			root.setAttribute('data-rail-motion', collapsed ? 'out' : 'in'); 
			var ms = window.ArchitraveFocus.motion(true);
			clearTimeout(window.__architraveRailMotion);
			window.__architraveRailMotion = setTimeout(function () { root.removeAttribute('data-rail-motion'); }, ms + 80);
		}
		if (collapsed) {
			root.setAttribute('data-rail-collapsed', '');
			rail.setAttribute('inert', '');
		} else {
			root.removeAttribute('data-rail-collapsed');
			rail.removeAttribute('inert');
		}
		collapseBtn.setAttribute('aria-expanded', String(!collapsed));
		expandBtn.setAttribute('aria-expanded', String(!collapsed));
		if (focusLost && focusEl) {
			focusEl.focus();
		}
	}
	var remembered = null;
	try { remembered = window.localStorage && localStorage.getItem(KEY); } catch (e) {}
	if (window.architraveRailLook) remembered = window.architraveRailLook === 'folded' ? '1' : '0';
	if (remembered === '1') {
		apply(true);
	}
	settled = true;
	requestAnimationFrame(function () {
		root.setAttribute('data-rail-ready', '');
	});
	function dismissTipOf(el) {
		var tip = el && el.closest ? el.closest('.quire-tooltip') : null;
		if (tip) {
			tip.setAttribute('data-tooltip-dismissed', '');
		}
	}
	function store(value) {
		try {
			localStorage.setItem(KEY, value);
		} catch (e) {
		}
	}
	collapseBtn.addEventListener('click', function (e) {
		apply(true, expandBtn);
		if (e.detail > 0) {
			dismissTipOf(collapseBtn);
			dismissTipOf(expandBtn);
		}
		store('1');
	});
	expandBtn.addEventListener('click', function (e) {
		apply(false, collapseBtn);
		if (e.detail > 0) {
			dismissTipOf(expandBtn);
			dismissTipOf(collapseBtn);
		}
		store('0');
	});
	document.addEventListener('keydown', function (e) {
		if (
			(e.metaKey || e.ctrlKey) &&
			!e.shiftKey &&
			!e.altKey &&
			e.key &&
			e.key.toLowerCase() === 'b'
		) {
			e.preventDefault();
			var collapsed = root.hasAttribute('data-rail-collapsed');
			apply(!collapsed, collapsed ? collapseBtn : expandBtn);
			store(collapsed ? '0' : '1');
		} else if (e.key === 'Escape') {
			var active = document.activeElement;
			var tip = active && active.closest ? active.closest('.quire-tooltip') : null;
			if (tip) {
				tip.setAttribute('data-tooltip-dismissed', '');
			}
		}
	});
	document.addEventListener('focusout', function (e) {
		var tip = e.target && e.target.closest ? e.target.closest('.quire-tooltip') : null;
		if (tip) {
			tip.removeAttribute('data-tooltip-dismissed');
		}
	});
	document.addEventListener('pointermove', function () {
		var dismissed = document.querySelectorAll(
			'.quire-tooltip[data-tooltip-dismissed]'
		);
		if (!dismissed.length) {
			return;
		}
		Array.prototype.forEach.call(dismissed, function (tip) {
			if (!tip.matches(':hover') && !tip.matches(':has(:focus-visible)')) {
				tip.removeAttribute('data-tooltip-dismissed');
			}
		});
	});
})();
(function () {
	var nav = document.querySelector('.sidebar-column .sidebar-nav');
	if (!nav) {
		return;
	}
	var flags = function () {
		nav.style.setProperty('--rail-fade-lead', nav.scrollTop > 1 ? '1' : '0');
		nav.style.setProperty(
			'--rail-fade-trail',
			nav.scrollTop + nav.clientHeight < nav.scrollHeight - 1 ? '1' : '0'
		);
	};
	nav.addEventListener('scroll', flags, { passive: true });
	window.addEventListener('resize', flags);
	nav.addEventListener('transitionend', function (event) {
		if (!/color|opacity|shadow|fill|stroke/i.test(event.propertyName || '')) {
			flags();
		}
	});
	nav.addEventListener('click', function () {
		setTimeout(flags, 0);
	});
	flags();
})();
