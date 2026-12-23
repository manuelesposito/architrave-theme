
(function () {
	'use strict';
	var cached = null;
	
	var listeners = [];
	var boundTo = null;
	
	var windowScrolls = false;
	function paper() {
		if (cached && cached.isConnected) {
			return cached;
		}
		cached = null;
		if (windowScrolls) {
			return null;
		}
		if (!document.body) {
			return null;
		}
		if (!document.body.classList.contains('has-frame')) {
			windowScrolls = true;
			return null;
		}
		var column = document.querySelector('.content-column');
		if (!column) {
			return null;
		}
		var overflow = getComputedStyle(column).overflowY;
		if (overflow !== 'auto' && overflow !== 'scroll') {
			windowScrolls = true;
			return null;
		}
		cached = column;
		return cached;
	}
	var api = {
		element: function () {
			return paper() || document.scrollingElement || document.documentElement;
		},
		
		framed: function () {
			return paper() !== null;
		},
		
		top: function () {
			var p = paper();
			return p ? p.scrollTop : window.scrollY;
		},
		
		height: function () {
			var p = paper();
			return p ? p.scrollHeight : document.documentElement.scrollHeight;
		},
		
		viewportBottom: function () {
			var p = paper();
			return p ? p.getBoundingClientRect().bottom : window.innerHeight;
		},
		
		scrollPadding: function () {
			var p = paper() || document.documentElement;
			return parseFloat(getComputedStyle(p).scrollPaddingTop) || 0;
		},
		
		to: function (y, opts) {
			var p = paper();
			var behavior = opts && opts.smooth ? 'smooth' : 'instant';
			if (p) {
				p.scrollTo({ top: y, behavior: behavior });
			} else {
				window.scrollTo({ top: y, left: 0, behavior: behavior });
			}
		},
		
		onScroll: function (fn, options) {
			var entry = { fn: fn, options: options || { passive: true } };
			listeners.push(entry);
			target().addEventListener('scroll', entry.fn, entry.options);
		}
	};
	
	function target() {
		boundTo = paper() || window;
		return boundTo;
	}
	function rebind() {
		var was = boundTo;
		cached = null;
		windowScrolls = false;
		var now = paper() || window;
		if (now === was) {
			return;
		}
		listeners.forEach(function (l) {
			if (was) {
				was.removeEventListener('scroll', l.fn, l.options);
			}
			now.addEventListener('scroll', l.fn, l.options);
		});
		boundTo = now;
		listeners.forEach(function (l) {
			l.fn();
		});
	}
	window.addEventListener('resize', rebind);
	window.architraveScroll = api;
	
	var KEY = 'architrave:where:';
	function remember() {
		if (!api.framed()) {
			return;
		}
		try {
			sessionStorage.setItem(KEY + location.pathname, String(api.top()));
		} catch (e) {
		}
	}
	function restore() {
		if (!api.framed()) {
			return;
		}
		var nav = performance.getEntriesByType
			? performance.getEntriesByType('navigation')[0]
			: null;
		if (!nav || nav.type !== 'back_forward') {
			return;
		}
		try {
			var y = parseFloat(sessionStorage.getItem(KEY + location.pathname));
			if (y > 0) {
				api.to(y);
			}
		} catch (e) {
		}
	}
	window.addEventListener('pagehide', remember);
	window.addEventListener('load', restore);
})();
