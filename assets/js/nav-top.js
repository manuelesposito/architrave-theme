
(function () {
	var onTop = document.body.classList.contains('nav-top');
	var atBottom = document.body.classList.contains('nav-bottom');
	if (!onTop && !atBottom) {
		return;
	}
	var bar = document.querySelector('.sidebar-column');
	if (!bar) {
		return;
	}
	var LEAVE = 200;
	var nav = bar.querySelector('.sidebar-nav');
	var sections = Array.prototype.slice.call(bar.querySelectorAll('.sidebar-nav .quire-nav-section'));
	function parts(section) {
		var head = section.querySelector('button.quire-nav-section-head');
		var body = section.querySelector('.quire-nav-section-body');
		return { head: head, body: body };
	}
	
	function rtl() {
		return !!nav && getComputedStyle(nav).direction === 'rtl';
	}
	function pos() {
		return rtl() ? nav.scrollWidth - nav.clientWidth + nav.scrollLeft : nav.scrollLeft;
	}
	
	function place(section) {
		var p = parts(section);
		var r = p.head.getBoundingClientRect();
		var w = p.body.offsetWidth;
		var x = Math.max(8, Math.min(rtl() ? r.right - w : r.left, document.documentElement.clientWidth - w - 8));
		p.body.style.setProperty('--drop-x', Math.round(x) + 'px');
		p.body.style.setProperty('--drop-ox', Math.round(r.left + r.width / 2 - x) + 'px'); 
		p.body.style.setProperty('--drop-y', Math.round(r.bottom + 8) + 'px');
		p.body.style.setProperty('--drop-bottom', Math.round(window.innerHeight - r.top + 8) + 'px');
		var admin = document.getElementById('wpadminbar');
		var roof = admin && admin.getClientRects().length ? Math.max(0, admin.getBoundingClientRect().bottom) : 0;
		var room = document.body.classList.contains('nav-bottom') ? r.top - 16 - roof : window.innerHeight - r.bottom - 16;
		p.body.removeAttribute('data-tall');
		p.body.style.setProperty('--drop-room', Math.max(96, Math.round(room)) + 'px');
		p.body.toggleAttribute('data-tall', p.body.offsetHeight > room);
	}
	
	var sliding = 0;
	function clearOfFade(head, x) {
		if (!nav || nav.scrollWidth <= nav.clientWidth + 1) {
			return 0;
		}
		var pad = parseFloat(getComputedStyle(nav).scrollPaddingInlineStart) || 0;
		var nr = nav.getBoundingClientRect();
		var r = head.getBoundingClientRect();
		var max = nav.scrollWidth - nav.clientWidth;
		var shift = 0;
		if (r.right > nr.right - pad) {
			shift = Math.min(r.right - (nr.right - pad), max - pos());
			if (x != null) {
				shift = Math.min(shift, r.right - x - 8);
			}
			shift = Math.max(0, shift);
		} else if (r.left < nr.left + pad) {
			shift = Math.max(r.left - (nr.left + pad), -pos());
			if (x != null) {
				shift = Math.max(shift, r.left - x + 8);
			}
			shift = Math.min(0, shift);
		}
		return Math.round(shift);
	}
	function slide(item, x) {
		var shift = clearOfFade(item, x);
		if (!shift) {
			return;
		}
		var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		clearTimeout(sliding);
		sliding = setTimeout(function () {
			sliding = 0;
		}, still ? 50 : 700);
		nav.scrollBy({ left: shift, behavior: still ? 'auto' : 'smooth' });
	}
	
	var moreTrigger = bar.querySelector('.rail-more-trigger');
	var moreMenu = bar.querySelector('#rail-more-menu');
	function moreOpen() {
		return !!(moreTrigger && moreTrigger.getAttribute('aria-expanded') === 'true');
	}
	function anyOpen() {
		return moreOpen() || sections.some(function (s) {
			return s.hasAttribute('data-open');
		});
	}
	function instant(el) {
		if (!el) {
			return;
		}
		el.setAttribute('data-instant', '');
		requestAnimationFrame(function () {
			requestAnimationFrame(function () {
				el.removeAttribute('data-instant');
			});
		});
	}
	function closeMore(now) {
		if (moreOpen() && window.ArchitraveMoreMenu) {
			if (now) {
				instant(moreMenu);
			}
			window.ArchitraveMoreMenu.close();
		}
	}
	function set(section, open, x) {
		var p = parts(section);
		if (!p.head || !p.body) {
			return;
		}
		clearTimeout(section._navTopLeave);
		clearTimeout(section._navTopEnter);
		if (open) {
			slide(p.head, x);
			place(section);
			sections.forEach(function (other) {
				if (other !== section && other.hasAttribute('data-open')) {
					instant(parts(other).body);
					set(other, false);
				}
			});
			closeMore(true);
			section.setAttribute('data-open', '');
		} else {
			section.removeAttribute('data-open');
			section._byHover = false;
		}
		p.head.setAttribute('aria-expanded', String(open));
		p.body.inert = !open;
	}
	
	var INTENT = 100;
	sections.forEach(function (section) {
		set(section, false);
		section.addEventListener('pointerenter', function (e) {
			if (e.pointerType !== 'mouse') {
				return;
			}
			var x = e.clientX;
			var go = function () {
				if (!section.hasAttribute('data-open')) {
					section._byHover = true;
					set(section, true, x);
				}
			};
			clearTimeout(section._navTopLeave);
			clearTimeout(section._navTopEnter);
			if (anyOpen()) {
				go();
			} else {
				section._navTopEnter = setTimeout(go, INTENT);
			}
		});
		section.addEventListener('pointerleave', function (e) {
			if (e.pointerType !== 'mouse') {
				return;
			}
			clearTimeout(section._navTopEnter);
			clearTimeout(section._navTopLeave);
			section._navTopLeave = setTimeout(function () {
				if (!section.contains(document.activeElement)) {
					set(section, false);
				}
			}, LEAVE);
		});
		section.addEventListener('focusout', function (e) {
			if (!section.contains(e.relatedTarget)) {
				set(section, false);
			}
		});
	});
	
	document.addEventListener('click', function (e) {
		var head = e.target.closest && e.target.closest('.sidebar-column .sidebar-nav button.quire-nav-section-head');
		var inside = e.target.closest && e.target.closest('.sidebar-column .sidebar-nav .quire-nav-section');
		if (head) {
			e.stopImmediatePropagation();
			var section = head.closest('.quire-nav-section');
			if (section._byHover && section.hasAttribute('data-open')) {
				section._byHover = false;
				return;
			}
			set(section, !section.hasAttribute('data-open'), e.detail ? e.clientX : null);
			return;
		}
		if (moreTrigger && e.target.closest && e.target.closest('.rail-more-trigger') === moreTrigger && moreTrigger._byHover && moreOpen()) {
			e.stopImmediatePropagation();
			moreTrigger._byHover = false;
			return;
		}
		sections.forEach(function (section) {
			if (section !== inside) {
				set(section, false);
			}
		});
	}, true);
	if (moreTrigger && moreMenu) {
		var moreEnter = 0;
		var moreLeave = 0;
		var openMore = function () {
			if (moreOpen()) {
				return;
			}
			sections.forEach(function (s) {
				if (s.hasAttribute('data-open')) {
					instant(parts(s).body);
					set(s, false);
				}
			});
			moreTrigger.click(); 
			moreTrigger._byHover = true;
		};
		[moreTrigger, moreMenu].forEach(function (el) {
			el.addEventListener('pointerenter', function (e) {
				if (e.pointerType !== 'mouse') {
					return;
				}
				clearTimeout(moreLeave);
				if (el !== moreTrigger || moreOpen()) {
					return;
				}
				clearTimeout(moreEnter);
				if (anyOpen()) {
					openMore();
				} else {
					moreEnter = setTimeout(openMore, INTENT);
				}
			});
			el.addEventListener('pointerleave', function (e) {
				if (e.pointerType !== 'mouse') {
					return;
				}
				clearTimeout(moreEnter);
				clearTimeout(moreLeave);
				moreLeave = setTimeout(function () {
					if (!moreTrigger.matches(':hover') && !moreMenu.matches(':hover') && !moreMenu.contains(document.activeElement)) {
						moreTrigger._byHover = false;
						closeMore(false);
					}
				}, LEAVE);
			});
		});
	}
	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') {
			return;
		}
		sections.forEach(function (section) {
			if (section.hasAttribute('data-open')) {
				var head = parts(section).head;
				set(section, false);
				if (section.contains(document.activeElement) && head) {
					head.focus();
				}
			}
		});
	});
	
	if (nav) {
		var arrows = {};
		['start', 'end'].forEach(function (side) {
			var b = document.createElement('button');
			b.type = 'button';
			b.className = 'nav-top-arrow nav-top-arrow-' + side;
			b.tabIndex = -1;
			b.setAttribute('aria-hidden', 'true');
			b.innerHTML = side === 'start'
				? '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10 3.5 5.5 8l4.5 4.5"/></svg>'
				: '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3.5 10.5 8 6 12.5"/></svg>';
			b.addEventListener('click', function () {
				if (b.hasAttribute('data-idle')) {
					return; 
				}
				nav.scrollBy({ left: (side === 'start' ? -1 : 1) * nav.clientWidth * 0.7, behavior: 'smooth' });
			});
			b.addEventListener('pointerleave', function () {
				if (b.hasAttribute('data-idle')) {
					mark();
				}
			});
			bar.appendChild(b);
			arrows[side] = b;
		});
		var mark = function () {
			var max = nav.scrollWidth - nav.clientWidth;
			var at = pos();
			var atStart = at <= 1;
			var atEnd = at >= max - 1;
			nav.toggleAttribute('data-more-start', max > 1 && !atStart);
			nav.toggleAttribute('data-more-end', max > 1 && !atEnd);
			var GROW = 48;
			arrows.start.style.setProperty('--grow', Math.min(1, Math.max(0, at / GROW)).toFixed(3));
			arrows.end.style.setProperty('--grow', Math.min(1, Math.max(0, (max - at) / GROW)).toFixed(3));
			var keep = function (a, want) {
				var hold = !want && a.hasAttribute('data-show') && a.matches(':hover');
				a.toggleAttribute('data-idle', hold);
				a.toggleAttribute('data-show', want || hold);
			};
			keep(arrows.start, max > 1 && !atStart);
			keep(arrows.end, max > 1 && !atEnd);
			var nr = nav.getBoundingClientRect(), br = bar.getBoundingClientRect();
			arrows.start.style.left = Math.floor(nr.left - br.left) + 'px';
			arrows.end.style.left = (Math.ceil(nr.right - br.left) - arrows.end.offsetWidth) + 'px';
		};
		nav.addEventListener('scroll', function () {
			mark();
			sections.forEach(function (section) {
				if (sliding && section.hasAttribute('data-open')) {
					place(section); 
				} else {
					set(section, false);
				}
			});
		}, { passive: true });
		nav.addEventListener('pointermove', function (e) {
			if (e.pointerType !== 'mouse' || sliding) {
				return;
			}
			var item = e.target.closest && e.target.closest('.wp-block-navigation-item > a, button.quire-nav-section-head');
			if (!item || !nav.contains(item) || item.closest('.quire-nav-section-body')) {
				return;
			}
			slide(item, e.clientX);
		});
		nav.addEventListener('scrollend', function () {
			clearTimeout(sliding);
			sliding = 0;
		});
		nav.addEventListener('wheel', function (e) {
			if (e.target.closest && e.target.closest('.quire-nav-section-body')) {
				return; 
			}
			if (nav.scrollWidth <= nav.clientWidth + 1 || Math.abs(e.deltaX) > Math.abs(e.deltaY)) {
				return;
			}
			e.preventDefault();
			nav.scrollLeft += rtl() ? -e.deltaY : e.deltaY;
		}, { passive: false });
		
		var start = bar.querySelector('.nav-start');
		var end = bar.querySelector('.nav-end');
		var balance = function () {
			if (!start || !end || !end.offsetWidth) {
				return;
			}
			var right = Math.ceil(end.getBoundingClientRect().width);
			var rail = start.getBoundingClientRect().width; 
			var side = Math.max(rail, right);
			bar.style.setProperty('--bar-side', side + 'px');
			bar.style.setProperty('--bar-end-pad', (side - right) + 'px');
		};
		var settle = function () {
			bar.style.setProperty('--bar-end-pad', '0px');
			bar.style.removeProperty('--bar-side');
			balance();
			mark();
			sections.forEach(function (section) { 
				if (section.hasAttribute('data-open')) {
					place(section);
				}
			});
		};
		window.addEventListener('resize', settle);
		if (document.fonts && document.fonts.ready) {
			document.fonts.ready.then(settle);
		}
		settle();
		if (window.ResizeObserver) {
			new ResizeObserver(mark).observe(nav);
		}
		mark();
		nav.addEventListener('focusin', function (e) {
			if (e.target.scrollIntoView) {
				e.target.scrollIntoView({ block: 'nearest', inline: 'nearest' });
			}
		});
	}
	
	Array.prototype.forEach.call(atBottom ? [] : bar.querySelectorAll('.quire-tooltip[data-side="top"]'), function (tip) {
		tip.setAttribute('data-side', 'bottom');
	});
	
	{
		var root = document.documentElement;
		
		var EDGE = 6;
		var peekLeave;
		var atEdgeNow = false;
		var holding = function () {
			var panel = document.querySelector('.reading-panel');
			return bar.querySelector('[data-open], [aria-expanded="true"].rail-more-trigger') || (panel && !panel.hidden);
		};
		var peekWait = null;
		var squareHold = false;
		document.addEventListener('click', function (e) {
			if (e.target.closest && e.target.closest('.rail-collapse')) {
				squareHold = true;
			}
		}, true);
		var lingerMs = function () {
			var v = parseFloat(getComputedStyle(root).getPropertyValue('--motion-duration-linger'));
			return isNaN(v) ? 180 : v;
		};
		var peekOff = function () {
			clearTimeout(peekLeave);
			peekLeave = setTimeout(function () {
				if (holding() || bar.matches(':hover') || atEdgeNow) {
					return;
				}
				root.removeAttribute('data-bar-peek');
			}, lingerMs());
		};
		document.addEventListener('mouseout', function (e) {
			if (!e.relatedTarget && peekWait !== null) {
				clearTimeout(peekWait);
				peekWait = null;
				atEdgeNow = false;
			}
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && root.hasAttribute('data-bar-peek') && !holding()) {
				clearTimeout(peekLeave);
				root.removeAttribute('data-bar-peek');
			}
		});
		document.addEventListener('mousemove', function (e) {
			if (document.body.classList.contains('bar-float')) {
				return;
			}
			if (!root.hasAttribute('data-rail-collapsed') || root.hasAttribute('data-focus-on')) {
				return;
			}
			var admin = document.getElementById('wpadminbar');
			var top = admin ? admin.getBoundingClientRect().bottom : 0;
			var paper = document.querySelector('.frame-paper');
			var pr = paper ? paper.getBoundingClientRect() : { top: top + EDGE, bottom: window.innerHeight - EDGE };
			var atEdge = onTop ? e.clientY >= top && e.clientY <= Math.max(pr.top, top + EDGE) : e.clientY >= Math.min(pr.bottom, window.innerHeight - EDGE);
			var onSquare = !!(e.target && e.target.closest && e.target.closest('.rail-expand'));
			if (!onSquare) {
				squareHold = false;
			}
			if (!atEdge && onSquare && !squareHold) {
				atEdge = true;
			}
			atEdgeNow = atEdge;
			if (!atEdge && peekWait !== null) {
				clearTimeout(peekWait);
				peekWait = null;
			}
			if (atEdge && !root.hasAttribute('data-bar-peek')) {
				clearTimeout(peekLeave);
				if (peekWait === null) {
					peekWait = setTimeout(function () {
						peekWait = null;
						if (atEdgeNow && root.hasAttribute('data-rail-collapsed') && !root.hasAttribute('data-focus-on')) {
							root.setAttribute('data-bar-peek', '');
						}
					}, 150);
				}
			} else if (!atEdge && root.hasAttribute('data-bar-peek') && !bar.matches(':hover')) {
				peekOff();
			}
		}, { passive: true });
		bar.addEventListener('mouseenter', function () {
			clearTimeout(peekLeave);
		});
		bar.addEventListener('mouseleave', function () {
			if (root.hasAttribute('data-bar-peek')) {
				peekOff();
			}
		});
		document.addEventListener('click', function () {
			if (root.hasAttribute('data-bar-peek')) {
				setTimeout(peekOff, 0);
			}
		});
		var rail = document.getElementById('architrave-rail');
		new MutationObserver(function (records) {
			records.forEach(function (r) {
				if (r.attributeName === 'data-rail-collapsed' && !root.hasAttribute('data-rail-collapsed')) {
					root.removeAttribute('data-bar-peek');
				}
				if (r.attributeName === 'data-bar-peek' && rail) {
					if (root.hasAttribute('data-bar-peek')) {
						rail.removeAttribute('inert');
					} else if (root.hasAttribute('data-rail-collapsed')) {
						rail.setAttribute('inert', '');
					}
				}
			});
		}).observe(root, { attributes: true, attributeFilter: ['data-rail-collapsed', 'data-bar-peek'] });
	}
})();
(function () {
	function turn() {
		var eye = document.querySelector('.paper-corner-foot .paper-stack-focus');
		if (!eye) return;
		var low = document.body.classList.contains('nav-bottom');
		eye.setAttribute('data-side', low ? 'bottom' : 'top');
		eye.setAttribute('data-align', 'start');
		Array.prototype.forEach.call(document.querySelectorAll('.rail-expand.quire-tooltip, .rail-collapse.quire-tooltip'), function (tip) {
			tip.setAttribute('data-side', low ? 'top' : 'bottom');
			tip.setAttribute('data-align', 'start');
		});
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', turn);
	} else {
		turn();
	}
})();
(function () {
	var body = document.body;
	if (!body.classList.contains('bar-float')) {
		return;
	}
	var root = document.documentElement;
	var rail = document.getElementById('architrave-rail');
	var bar = document.querySelector('.sidebar-column');
	var STEP = 6;
	var last = null;
	function holding() {
		var panel = document.querySelector('.reading-panel');
		return !!(bar && (bar.querySelector('[data-open], [aria-expanded="true"].rail-more-trigger') || bar.matches(':focus-within'))) || !!(panel && !panel.hidden);
	}
	function away(on) {
		if (on === root.hasAttribute('data-bar-away')) {
			return;
		}
		if (on) {
			root.setAttribute('data-bar-away', '');
		} else {
			root.removeAttribute('data-bar-away');
		}
	}
	function inert() {
		if (!rail) {
			return;
		}
		if (root.hasAttribute('data-bar-away') || root.hasAttribute('data-focus-on')) {
			rail.setAttribute('inert', '');
		} else {
			rail.removeAttribute('inert');
		}
	}
	document.addEventListener('scroll', function (e) {
		var el = e.target === document ? document.scrollingElement : e.target;
		if (!el || !el.classList || !(el.matches('main.content-column') || el === document.scrollingElement)) {
			return;
		}
		var y = el.scrollTop;
		if (last === null) {
			last = y;
			return;
		}
		var d = y - last;
		if (y <= STEP) {
			away(false);
			last = y;
		} else if (d > STEP) {
			if (!holding() && y > bar.offsetHeight) {
				away(true);
			}
			last = y;
		} else if (d < -STEP) {
			away(false);
			last = y;
		}
	}, { capture: true, passive: true });
	document.addEventListener('mousemove', function (e) {
		if (root.hasAttribute('data-bar-away') && e.clientY <= STEP + (document.getElementById('wpadminbar') ? document.getElementById('wpadminbar').offsetHeight : 0)) {
			away(false);
		}
	}, { passive: true });
	new MutationObserver(inert).observe(root, { attributes: true, attributeFilter: ['data-bar-away', 'data-focus-on', 'data-rail-collapsed'] });
	inert();
})();
