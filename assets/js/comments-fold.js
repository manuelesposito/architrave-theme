
document.addEventListener('DOMContentLoaded', function () {
	var btn = document.querySelector('[data-comments-fold]');
	if (!btn) {
		return;
	}
	var body = document.querySelector('.comments-fold-body');
	var seam = btn.closest('.comments-fold-seam');
	if (!body || !seam) {
		return;
	}
	var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	
	function stopFor(el) {
		return !el || el === body || el.id === 'comments' ? seam : el;
	}
	function setOpen(open) {
		btn.setAttribute('aria-expanded', String(open));
		body.classList.toggle('is-open', open);
		window.architraveFold.setInert(body, open, btn);
		btn.textContent = open
			? btn.dataset.labelOpen
			: btn.dataset.labelClosed;
	}
	
	var hash = window.location.hash;
	var id = hash.slice(1);
	try {
		id = decodeURIComponent(id);
	} catch (e) {
	}
	var arriving = id ? document.getElementById(id) : null;
	var wanted =
		hash &&
		(hash.indexOf('#comment') === 0 ||
			hash.indexOf('#respond') === 0 ||
			(arriving !== null && body.contains(arriving)));
	if (wanted) {
		body.style.transition = 'none';
		setOpen(true);
		void body.offsetHeight;
		var moved = false;
		var arrive = function () {
			if (arriving && !moved) {
				stopFor(arriving).scrollIntoView({ behavior: 'instant', block: 'start' });
			}
		};
		['wheel', 'touchstart', 'pointerdown', 'keydown'].forEach(function (what) {
			window.addEventListener(what, function () { moved = true; }, { passive: true, once: true });
		});
		arrive();
		window.addEventListener('load', function () {
			window.requestAnimationFrame(function () {
				body.style.transition = '';
				arrive();
			});
		});
	} else {
		setOpen(false);
	}
	
	document.addEventListener('click', function (e) {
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
		var intoTheFold = target
			? body.contains(target)
			: id.indexOf('comment') === 0 || id === 'respond';
		if (!intoTheFold) {
			return;
		}
		e.preventDefault();
		if (btn.getAttribute('aria-expanded') !== 'true') {
			setOpen(true);
		}
		if (history.replaceState) {
			history.replaceState(null, '', url.hash);
		}
		var landed = false;
		var go = function () {
			stopFor(document.getElementById(id)).scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
		};
		body.addEventListener('transitionend', function once(ev) {
			if (ev.propertyName !== 'grid-template-rows' || landed) {
				return;
			}
			landed = true;
			body.removeEventListener('transitionend', once);
			go();
		});
		window.setTimeout(function () {
			if (!landed) {
				landed = true;
				go();
			}
		}, 600);
	});
	btn.addEventListener('click', function () {
		var open = btn.getAttribute('aria-expanded') !== 'true';
		setOpen(open);
		if (!open) {
			return;
		}
		var done = false;
		var go = function () {
			seam.scrollIntoView({
				behavior: reduced ? 'auto' : 'smooth',
				block: 'start',
			});
		};
		body.addEventListener('transitionend', function once(e) {
			if (e.propertyName !== 'grid-template-rows' || done) {
				return;
			}
			done = true;
			body.removeEventListener('transitionend', once);
			go();
		});
		window.setTimeout(function () {
			if (!done) {
				done = true;
				go();
			}
		}, 600);
	});
});
