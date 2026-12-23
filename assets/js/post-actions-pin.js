
(function () {
	var frame = window.matchMedia('(min-width: 1010px)');
	var root = document.documentElement;
	var shell = document.querySelector('body.has-frame .comments-open');
	var meta = document.querySelector('.single-post-article .article-meta');
	var actions = meta && meta.querySelector('.post-actions');
	var btn = shell && shell.querySelector('.comments-open-btn');
	if (!shell || !meta || !actions || !btn) {
		return;
	}
	var bubble = shell.querySelector('.quire-tooltip-bubble');
	
	var seat = document.createElement('span');
	seat.className = 'quire-tooltip comments-inline';
	seat.setAttribute('data-side', 'top');
	var home = document.createComment('post-actions');
	
	function tips(on) {
		var all = actions.querySelectorAll('.quire-tooltip[data-side]');
		Array.prototype.forEach.call(all, function (tip, i) {
			tip.setAttribute('data-side', on ? 'bottom' : 'top');
			var mirrored = document.body.classList.contains('nav-right');
			if (on && mirrored && (i === 0 || tip.classList.contains('post-arrow'))) {
				tip.setAttribute('data-align', 'start');
			} else if (on && !mirrored && (i === all.length - 1 || tip.classList.contains('post-arrow'))) {
				tip.setAttribute('data-align', 'end');
			} else {
				tip.removeAttribute('data-align');
			}
		});
	}
	var pinned = false;
	function pin(on) {
		if (on === pinned) {
			return;
		}
		pinned = on;
		if (on) {
			meta.style.minHeight = meta.offsetHeight + 'px';
			actions.parentNode.insertBefore(home, actions);
			shell.appendChild(actions);
			tips(true);
			root.setAttribute('data-actions-pinned', '');
			root.style.setProperty('--door-room', (Math.ceil(shell.getBoundingClientRect().width) + 8) + 'px');
		} else {
			home.parentNode.insertBefore(actions, home);
			home.parentNode.removeChild(home);
			tips(false);
			meta.style.minHeight = '';
			root.removeAttribute('data-actions-pinned');
			root.style.setProperty('--door-room', '0px');
		}
	}
	var scroller = window.architraveScroll && window.architraveScroll.element ? window.architraveScroll.element() : null;
	var LOCK = false;
	function check() {
		if (!frame.matches || !LOCK) {
			pin(false);
			return;
		}
		var top = scroller && scroller.getBoundingClientRect ? scroller.getBoundingClientRect().top : 0;
		pin(meta.getBoundingClientRect().bottom < top + 8);
	}
	function place() {
		if (frame.matches) {
			if (seat.parentNode !== actions) {
				seat.appendChild(btn);
				if (bubble) {
					seat.appendChild(bubble);
				}
				actions.insertBefore(seat, actions.firstChild);
			}
			shell.classList.remove('quire-tooltip');
			root.setAttribute('data-door-inline', '');
			root.style.setProperty('--door-room', '0px');
			if (placed || !window.requestAnimationFrame) {
				check();
			} else {
				window.requestAnimationFrame(check);
			}
		} else {
			pin(false);
			shell.appendChild(btn);
			if (bubble) {
				shell.appendChild(bubble);
			}
			if (seat.parentNode) {
				seat.parentNode.removeChild(seat);
			}
			shell.classList.add('quire-tooltip');
			root.removeAttribute('data-door-inline');
		}
	}
	var placed = false;
	place();
	placed = true;
	(scroller && scroller !== document.documentElement ? scroller : window).addEventListener('scroll', check, { passive: true });
	window.addEventListener('resize', check);
	if (frame.addEventListener) {
		frame.addEventListener('change', place);
	}
})();
