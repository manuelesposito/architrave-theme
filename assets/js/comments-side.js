
document.addEventListener('DOMContentLoaded', function () {
	var root = document.documentElement;
	var respond = document.getElementById('respond');
	if (respond && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		var placed = respond.parentNode;
		var arrived = function () { respond.classList.remove('is-arriving'); };
		respond.addEventListener('animationend', function (e) { if (e.target === respond) arrived(); });
		new MutationObserver(function () {
			if (respond.parentNode !== placed && document.body.contains(respond)) {
				placed = respond.parentNode;
				arrived();
				void respond.offsetWidth; 
				respond.classList.add('is-arriving');
			}
		}).observe(document.body, { childList: true, subtree: true });
	}
	if (document.body.classList.contains('parked')) {
		return;
	}
	var side = document.getElementById('comments-side');
	var openBtn = document.querySelector('.comments-open-btn');
	var closeBtn = document.querySelector('.comments-close-btn');
	var strip = document.querySelector('.comments-peek');
	var inner = side && side.querySelector('.comments-side-inner');
	var scroller = side && side.querySelector('.comments-side-scroll');
	var group = document.querySelector('.comments-section');
	if (!side || !openBtn || !closeBtn || !strip || !inner || !scroller || !group) {
		return;
	}
	var frame = window.matchMedia('(min-width: 1010px)');
	var home = group.parentNode; // where the template put it
	var homeNext = group.nextSibling;
	function isOpen() {
		return root.hasAttribute('data-comments-open');
	}
	
	function replyLinks() {
		return group.querySelectorAll('.wp-block-comment-reply-link a');
	}
	function moveIn() {
		if (group.parentNode === inner) {
			return;
		}
		inner.appendChild(group);
		root.setAttribute('data-comments-side', '');
		Array.prototype.forEach.call(replyLinks(), function (a) {
			a.classList.remove('quire-link');
			a.classList.add('quire-button', 'ghost', 'small', 'comment-reply');
		});
		if (!isOpen()) {
			side.setAttribute('inert', '');
		}
		flags();
	}
	function moveOut() {
		if (group.parentNode !== inner) {
			return;
		}
		home.insertBefore(group, homeNext && homeNext.parentNode === home ? homeNext : null);
		Array.prototype.forEach.call(replyLinks(), function (a) {
			a.classList.remove('quire-button', 'ghost', 'small', 'comment-reply');
			a.classList.add('quire-link');
		});
		side.removeAttribute('inert');
		root.removeAttribute('data-comments-side');
		root.removeAttribute('data-comments-open');
		root.removeAttribute('data-comments-peek');
	}
	var openLabel = openBtn.getAttribute('aria-label') || '';
	var closeLabel = (closeBtn.textContent || '').trim() || openLabel;
	var bubble = openBtn.parentElement && openBtn.parentElement.querySelector('.quire-tooltip-bubble');
	function set(open) {
		var active = document.activeElement;
		var focusLost = open ? active === openBtn : side.contains(active);
		if (!root.hasAttribute('data-focus-pressing') && window.ArchitraveFocus) window.ArchitraveFocus.motion(true); 
		root.removeAttribute('data-comments-peek');
		if (open) {
			root.setAttribute('data-comments-open', '');
			side.removeAttribute('inert');
		} else {
			root.removeAttribute('data-comments-open');
			side.setAttribute('inert', '');
		}
		openBtn.setAttribute('aria-expanded', String(open));
		closeBtn.setAttribute('aria-expanded', String(open));
		var label = open ? closeLabel : openLabel;
		openBtn.setAttribute('aria-label', label);
		if (bubble) {
			bubble.textContent = label;
		}
		if (focusLost) {
			openBtn.focus();
		}
	}
	openBtn.addEventListener('click', function () {
		set(!isOpen());
	});
	closeBtn.addEventListener('click', function () {
		set(false);
		openBtn.focus();
	});
	
	document.addEventListener('keydown', function (e) {
		if (!frame.matches) {
			return;
		}
		if (e.altKey && !e.metaKey && !e.ctrlKey && e.code === 'KeyM') {
			var el = document.activeElement;
			if (el && el.closest && el.closest('input, textarea, [contenteditable]')) {
				return;
			}
			e.preventDefault();
			set(!isOpen());
			openBtn.focus();
			return;
		}
		if (e.key === 'Escape' && isOpen()) {
			set(false);
			openBtn.focus();
		}
	});
	
	function flags() {
		scroller.style.setProperty('--side-fade-lead', scroller.scrollTop > 1 ? 1 : 0);
		scroller.style.setProperty(
			'--side-fade-trail',
			scroller.scrollTop + scroller.clientHeight < scroller.scrollHeight - 1 ? 1 : 0
		);
	}
	scroller.addEventListener('scroll', flags, { passive: true });
	window.addEventListener('resize', flags);
	
	function peekOpen() {
		if (isOpen() || !frame.matches) {
			return;
		}
		if (root.hasAttribute('data-focus-on')) {
			return;
		}
		side.removeAttribute('inert');
		root.setAttribute('data-comments-peek', '');
		flags();
	}
	function peekClose(event) {
		var to = event && event.relatedTarget;
		if (to && (to === strip || to === side || side.contains(to))) {
			return;
		}
		if (!root.hasAttribute('data-comments-peek')) {
			return;
		}
		root.removeAttribute('data-comments-peek');
		if (!isOpen()) {
			side.setAttribute('inert', '');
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
	function peekLeave(event) {
		var to = event && event.relatedTarget;
		if (to && (to === strip || to === side || side.contains(to))) {
			return;
		}
		cancelGrace();
		grace = window.setTimeout(function () { grace = null; peekClose(); }, graceMs());
	}
	strip.addEventListener('pointerenter', function () { cancelGrace(); peekOpen(); });
	side.addEventListener('pointerenter', cancelGrace);
	strip.addEventListener('pointerleave', peekLeave);
	side.addEventListener('pointerleave', peekLeave);
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && root.hasAttribute('data-comments-peek')) {
			cancelGrace();
			peekClose();
		}
	});
	document.addEventListener('click', function (event) {
		if (isOpen()) {
			return;
		}
		if (side.contains(event.target) || event.target === strip) {
			return;
		}
		cancelGrace();
		peekClose();
	});
	
	function scrollTo(target) {
		if (!target) {
			return;
		}
		requestAnimationFrame(function () {
			target.scrollIntoView({ behavior: 'auto', block: 'start' });
			flags();
		});
	}
	document.addEventListener('click', function (e) {
		if (!frame.matches) {
			return;
		}
		var link = e.target.closest('a[href*="#"]');
		if (!link || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.button) {
			return;
		}
		var url = new URL(link.href, window.location.href);
		if (url.origin !== window.location.origin || url.pathname !== window.location.pathname) {
			return;
		}
		var id = url.hash.slice(1);
		if (!id) {
			return;
		}
		var target = document.getElementById(id);
		if (!target || !side.contains(target)) {
			return;
		}
		e.preventDefault();
		if (!isOpen()) {
			set(true);
		}
		scrollTo(target);
	});
	
	function arrive() {
		var hash = window.location.hash;
		if (!hash || hash.length < 2) {
			return;
		}
		var id = hash.slice(1);
		try {
			id = decodeURIComponent(id);
		} catch (e) {
		}
		var target = document.getElementById(id);
		if (!target || !side.contains(target)) {
			return;
		}
		set(true);
		scrollTo(target);
		requestAnimationFrame(function () {
			if (window.architraveScroll && window.architraveScroll.to) {
				window.architraveScroll.to(0);
			}
		});
	}
	function layout() {
		if (frame.matches) {
			moveIn();
			arrive();
		} else {
			moveOut();
		}
	}
	layout();
	if (frame.addEventListener) {
		frame.addEventListener('change', layout);
	} else if (frame.addListener) {
		frame.addListener(layout);
	}
});
