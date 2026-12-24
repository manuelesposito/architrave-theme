
(function () {
	var column = document.getElementById('post-sections');
	var phoneHead = document.querySelector('[data-sections-phone]');
	if (!column && !phoneHead) {
		return;
	}
	var root = document.documentElement;
	var links = Array.prototype.slice.call(
		document.querySelectorAll('.post-sections-list a')
	);
	var current = document.querySelector('[data-sections-current]');
	var headings = links
		.map(function (a) {
			return document.getElementById(a.getAttribute('href').slice(1));
		})
		.filter(Boolean);
	if (!headings.length) {
		return;
	}
	
	var pinned = null;
	
	var lastTop = null;
	
	function sameSection(a, h) {
		var href = a.getAttribute('href') || '';
		var at = href.indexOf('#');
		if (!h || at < 0) return false;
		var id = href.slice(at + 1);
		try { id = decodeURIComponent(id); } catch (e) {}
		return id === h.id;
	}
	function byHash(href) {
		if (!href || href.charAt(0) !== '#' || href.length < 2) {
			return null;
		}
		var id = href.slice(1);
		try {
			id = decodeURIComponent(id);
		} catch (e) {
		}
		return document.getElementById(id);
	}
	
	function mark() {
		root.toggleAttribute('data-sections-scrolled', window.architraveScroll.top() > 0);
		var bar = document.querySelector('.mobile-nav-bar');
		var barBottom = bar && bar.getBoundingClientRect().width
			? bar.getBoundingClientRect().bottom
			: 0;
		
		var rowOffset = Math.max(barBottom, 0) + 'px';
		if (rowOffset !== lastTop) {
			lastTop = rowOffset;
			(document.querySelector('.post-sections-bar') || root).style.setProperty('--architrave-sections-top', rowOffset);
		}
		var row = document.querySelector('.post-sections-phone');
		
		var article = document.querySelector('.single-post-article');
		
		var pad = window.architraveScroll.scrollPadding();
		
		var air =
			parseFloat(
				getComputedStyle(root).getPropertyValue('--space-6')
			) || 24;
		
		var rowHeight = row ? row.offsetHeight : 0;
		var paperEl = document.querySelector('.frame-paper');
		var rowTop =
			paperEl && window.architraveScroll.framed()
				? paperEl.getBoundingClientRect().top
				: barBottom;
		var line = Math.max(rowTop + rowHeight, pad) + air;
		
		var pastTheEnd = article
			? article.getBoundingClientRect().bottom <= rowTop + rowHeight
			: false;
		
		var willShow = !pastTheEnd;
		if (willShow) {
			root.setAttribute('data-sections-visible', '');
		} else {
			root.removeAttribute('data-sections-visible');
			if (phoneHead && phoneHead.getAttribute('aria-expanded') === 'true') {
				phoneHead.setAttribute('aria-expanded', 'false');
			}
		}
		var found = null;
		headings.forEach(function (h) {
			if (h.getBoundingClientRect().top <= line + 1) {
				found = h;
			}
		});
		if (
			window.architraveScroll.element().clientHeight +
				window.architraveScroll.top() >=
			window.architraveScroll.height() - 2
		) {
			found = headings[headings.length - 1];
		}
		
		if (pinned) {
			var pinIndex = headings.indexOf(pinned);
			var foundIndex = found ? headings.indexOf(found) : -1;
			if (pinIndex === -1 || foundIndex >= pinIndex) {
				pinned = null;
			} else {
				found = pinned;
			}
		}
		links.forEach(function (a) {
			if (found && sameSection(a, found)) {
				a.setAttribute('aria-current', 'true');
			} else {
				a.removeAttribute('aria-current');
			}
		});
		if (current) {
			
			var open = phoneHead && phoneHead.getAttribute('aria-expanded') === 'true' && !document.body.classList.contains('contents-bar') && !document.body.classList.contains('contents-opposite');
			var named = open ? null : found;
			if (!named && document.body.classList.contains('contents-opposite') && links[0]) {
				named = document.getElementById(decodeURIComponent((links[0].getAttribute('href') || '').split('#')[1] || '')) || null;
			}
			current.textContent = named
				? named.textContent
				: current.getAttribute('data-sections-contents') || 'Contents';
			var at = named ? links.findIndex(function (l) { return sameSection(l, named); }) : -1;
			if (at >= 0) current.setAttribute('data-number', (at + 1 < 10 ? '0' : '') + (at + 1));
			else current.removeAttribute('data-number');
			var headRow = phoneHead && phoneHead.closest('.post-sections-phone-head');
			if (headRow) {
				if (found && named === found) {
					headRow.setAttribute('data-naming-current', '');
				} else {
					headRow.removeAttribute('data-naming-current');
				}
			}
			
			var jump = document.querySelector('[data-sections-jump]');
			if (jump) {
				jump.setAttribute('href', '#' + (named ? named.id : headings[0].id));
				if (named) {
					jump.removeAttribute('data-to-top');
				} else {
					jump.setAttribute('data-to-top', '');
				}
			}
		}
	}
	var ticking = false;
	function onScroll() {
		if (ticking) {
			return;
		}
		ticking = true;
		requestAnimationFrame(function () {
			mark();
			ticking = false;
		});
	}
	
	window.architraveScroll.onScroll(onScroll, { passive: true });
	window.addEventListener('resize', onScroll);
	
	['wheel', 'touchmove', 'keydown'].forEach(function (ev) {
		document.addEventListener(
			ev,
			function () {
				pinned = null;
			},
			{ passive: true }
		);
	});
	mark();
	
	if (phoneHead) {
		var fold = document.getElementById('post-sections-phone-list');
		
		function setFold(open) {
			phoneHead.setAttribute('aria-expanded', String(open));
			if (!fold) {
				return;
			}
			if (open) {
				fold.removeAttribute('inert');
			} else {
				if (fold.contains(document.activeElement)) {
					phoneHead.focus();
				}
				fold.setAttribute('inert', '');
			}
		}
		setFold(false);
		phoneHead.addEventListener('click', function () {
			setFold(phoneHead.getAttribute('aria-expanded') !== 'true');
			mark();
		});
		
		var jumpName = document.querySelector('[data-sections-jump]');
		if (jumpName) {
			jumpName.addEventListener('click', function (e) {
				e.preventDefault();
				if (phoneHead.getAttribute('aria-expanded') !== 'true') {
					setFold(true);
					mark();
					return;
				}
				
				var toTop = jumpName.hasAttribute('data-to-top');
				var target = byHash(jumpName.getAttribute('href'));
				if (toTop) {
					pinned = null;
				}
				setFold(false);
				mark();
				if (toTop) {
					window.architraveScroll.to(0, { smooth: true });
					return;
				}
				if (target) {
					target.scrollIntoView({ block: 'start' });
				}
			});
		}
		
		var headLine = phoneHead.closest('.post-sections-phone-head');
		if (headLine) {
			headLine.addEventListener('click', function (e) {
				if (phoneHead.getAttribute('aria-expanded') === 'true') {
					return;
				}
				if (e.target.closest('[data-sections-jump], [data-sections-phone]')) {
					return;
				}
				setFold(true);
				mark();
			});
		}
		
		document.addEventListener('keydown', function (e) {
			if (!e.altKey || e.metaKey || e.ctrlKey || e.code !== 'KeyC') {
				return;
			}
			var el = document.activeElement;
			if (el && el.closest('input, textarea, [contenteditable]')) {
				return;
			}
			if (getComputedStyle(phoneHead).display === 'none') {
				return;
			}
			e.preventDefault();
			setFold(phoneHead.getAttribute('aria-expanded') !== 'true');
			mark();
		});
		links.forEach(function (a) {
			a.addEventListener('click', function () {
				pinned = byHash(a.getAttribute('href'));
				
				requestAnimationFrame(function () {
					setFold(false);
					mark();
				});
			});
		});
		document.addEventListener('pointerdown', function (e) {
			if (phoneHead.getAttribute('aria-expanded') !== 'true') {
				return;
			}
			
			if (
				!e.target.closest(
					'.post-sections-phone-head, .post-sections-phone-body .post-sections-list, [data-focus-toggle]'
				)
			) {
				setFold(false);
				mark();
			}
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && phoneHead.getAttribute('aria-expanded') === 'true') {
				setFold(false);
				phoneHead.focus();
				mark();
			}
		});
	}
	var bar = document.querySelector('.post-sections-bar');
	if (bar && window.architraveScroll.framed()) {
		bar.addEventListener(
			'wheel',
			function (e) {
				var scroller = window.architraveScroll.element();
				if (!scroller || scroller === document.documentElement) {
					return;
				}
				var list = e.target.closest('.post-sections-list');
				if (list && list.scrollHeight > list.clientHeight) {
					var up = e.deltaY < 0;
					var atTop = list.scrollTop <= 0;
					var atEnd =
						list.scrollTop + list.clientHeight >= list.scrollHeight - 1;
					if ((up && !atTop) || (!up && !atEnd)) {
						return;
					}
				}
				scroller.scrollBy({ top: e.deltaY, behavior: 'instant' });
				e.preventDefault();
			},
			{ passive: false }
		);
	}
	
})();
