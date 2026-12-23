
(function () {
	var root = document.documentElement;
	if (!document.body.classList.contains('has-frame')) return;
	if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
	var frame = window.matchMedia('(min-width: 1010px)');
	
	var STILL = 2000;
	var timer = null;
	var hasScrolled = false;
	var CONTROLS = '.paper-stack, .rail-collapse-corner, .rail-expand, .rail-corner-language, .comments-open';
	var OPEN = CONTROLS.split(',').map(function (c) { return c.trim() + ' [aria-haspopup][aria-expanded="true"]'; }).join(', ');
	function busy() {
		if (!frame.matches) return true;
		if (root.getAttribute('data-focus-mode') === 'off') return true;
		if (document.querySelector(OPEN)) return true;
		var panel = document.querySelector('.reading-panel');
		if (panel && !panel.hidden) return true;
		var search = document.querySelector('.jetpack-instant-search__overlay');
		if (search && !search.classList.contains('is-hidden')) return true;
		var palette = document.querySelector('.site-search');
		if (palette && !palette.hidden) return true;
		if (root.hasAttribute('data-rail-peek')) return true;
		if (root.hasAttribute('data-bar-peek')) return true;
		var over = document.querySelectorAll(CONTROLS);
		for (var i = 0; i < over.length; i++) if (over[i].matches(':hover')) return true;
		var el = document.activeElement;
		if (el && el.closest && el.closest(CONTROLS)) return true;
		return false;
	}
	function fade() {
		timer = null;
		if (!hasScrolled || busy()) return;
		root.setAttribute('data-focus', '');
	}
	function wake() {
		if (root.hasAttribute('data-focus')) root.removeAttribute('data-focus');
		if (timer !== null) clearTimeout(timer);
		timer = hasScrolled ? setTimeout(fade, STILL) : null;
	}
	var paper = window.architraveScroll && window.architraveScroll.element ? window.architraveScroll.element() : null;
	(paper || window).addEventListener('scroll', function () { hasScrolled = true; wake(); }, { passive: true });
	document.addEventListener('pointermove', wake, { passive: true });
	document.addEventListener('pointerdown', wake, { passive: true });
	document.addEventListener('keydown', wake);
	document.addEventListener('wheel', wake, { passive: true });
	new MutationObserver(wake).observe(document.body, { attributes: true, subtree: true, attributeFilter: ['aria-expanded', 'hidden'] });
	new MutationObserver(wake).observe(root, { attributes: true, attributeFilter: ['data-bar-peek'] });
})();
