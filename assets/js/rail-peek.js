
(function () {
	var root = document.documentElement;
	var rail = document.getElementById('architrave-rail');
	var strip = document.querySelector('.rail-peek');
	if (!rail || !strip) {
		return;
	}
	function collapsed() {
		return root.hasAttribute('data-rail-collapsed');
	}
	
	var exitTimer = null;
	function markPeekExit() {
		root.setAttribute('data-rail-peek-exit', '');
		window.clearTimeout(exitTimer);
		var ms =
			parseFloat(
				getComputedStyle(root).getPropertyValue('--motion-duration-reveal')
			) || 120;
		exitTimer = window.setTimeout(function () {
			root.removeAttribute('data-rail-peek-exit');
		}, ms);
	}
	function open() {
		if (!collapsed()) {
			return;
		}
		if (root.hasAttribute('data-focus-on')) {
			return;
		}
		window.clearTimeout(exitTimer);
		root.removeAttribute('data-rail-peek-exit');
		rail.removeAttribute('inert');
		root.setAttribute('data-rail-peek', '');
	}
	
	function menuOpen() {
		if (rail.querySelector('#rail-more-menu[data-open]')) {
			return true;
		}
		if (rail.querySelector('.rail-more-sub:not([hidden])')) {
			return true;
		}
		if (rail.querySelector('#rail-newsletter:not([hidden])')) {
			return true;
		}
		return !!rail.querySelector('[aria-expanded="true"][aria-haspopup]');
	}
	
	function close(event) {
		var to = event && event.relatedTarget;
		if (to && (to === strip || to === rail || rail.contains(to) || (to.closest && to.closest('.rail-expand')))) {
			return;
		}
		if (menuOpen()) {
			return;
		}
		if (!root.hasAttribute('data-rail-peek')) {
			return;
		}
		markPeekExit();
		root.removeAttribute('data-rail-peek');
		if (collapsed()) {
			rail.setAttribute('inert', '');
		}
	}
	
	var grace = null;
	function cancelGrace() {
		if (grace !== null) { window.clearTimeout(grace); grace = null; }
	}
	function graceMs() {
		var v = parseFloat(getComputedStyle(root).getPropertyValue('--motion-duration-linger'));
		return isNaN(v) ? 180 : v;
	}
	function leave(event) {
		var to = event && event.relatedTarget;
		if (to && (to === strip || to === rail || rail.contains(to) || (to.closest && to.closest('.rail-expand')))) {
			return;
		}
		cancelGrace();
		grace = window.setTimeout(function () { grace = null; close(); }, graceMs());
	}
	function stay() { cancelGrace(); }
	
	var waitTimer = null;
	function waitOff() { window.clearTimeout(waitTimer); waitTimer = null; }
	strip.addEventListener('pointerenter', function () {
		stay();
		if (root.hasAttribute('data-rail-peek')) { open(); return; }
		waitOff();
		waitTimer = window.setTimeout(function () { waitTimer = null; open(); }, 150);
	});
	strip.addEventListener('pointerleave', waitOff);
	var square = document.querySelector('.rail-expand');
	var sideways = !document.body.classList.contains('nav-top') && !document.body.classList.contains('nav-bottom');
	var hold = false;
	document.addEventListener('click', function (event) {
		if (event.target.closest && event.target.closest('.rail-collapse')) { hold = true; }
	}, true);
	if (square && sideways) {
		square.addEventListener('pointerenter', function (event) {
			if (event.pointerType && event.pointerType !== 'mouse') { return; }
			if (hold) { return; }
			stay();
			if (root.hasAttribute('data-rail-peek')) { return; }
			waitOff();
			waitTimer = window.setTimeout(function () { waitTimer = null; open(); }, 150);
		});
		square.addEventListener('pointerleave', function (event) {
			hold = false;
			waitOff();
			leave(event);
		});
	}
	rail.addEventListener('pointerenter', stay);
	strip.addEventListener('pointerleave', leave);
	rail.addEventListener('pointerleave', leave);
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && root.hasAttribute('data-rail-peek') && !menuOpen()) {
			cancelGrace();
			close();
		}
	});
	document.addEventListener('click', function (event) {
		if (!collapsed()) {
			return;
		}
		if (event.target === strip || rail.contains(event.target)) {
			return;
		}
		window.requestAnimationFrame(function () {
			if (!menuOpen()) {
				cancelGrace();
				close();
			}
		});
	});
	new MutationObserver(function () {
		if (!collapsed() && root.hasAttribute('data-rail-peek')) {
			root.removeAttribute('data-rail-peek');
			root.removeAttribute('data-rail-peek-exit');
		}
	}).observe(root, { attributes: true, attributeFilter: ['data-rail-collapsed'] });
})();
