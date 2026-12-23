
(function () {
	var desk = window.matchMedia('(min-width: 1010px)');
	var root = document.documentElement;
	function start() {
		var body = document.body;
		var eye = body.classList.contains('contents-opposite') && document.querySelector('.paper-stack-focus[data-side]');
		if (eye) eye.setAttribute('data-side', body.classList.contains('nav-top') ? 'right' : 'left');
		var bar = body.classList.contains('nav-top') || body.classList.contains('nav-bottom');
		var right = body.classList.contains('nav-right');
		var item = document.querySelector('.paper-stack [data-stack-contents]');
		var source = document.querySelector('.post-sections-list');
		var foot = document.querySelector('.paper-stack.paper-corner-foot');
		var paper = document.querySelector('.frame-paper');
		if (!item || !source || !foot || !paper) return;
		var corner = foot;
		if (bar) {
			corner = document.createElement('div');
			corner.className = 'paper-stack paper-corner-contents';
			foot.parentNode.insertBefore(corner, foot.nextSibling);
		}
		var btn = item.querySelector('[data-stack-menu-toggle]');
		var home = item.parentNode;
		var homeNext = item.nextSibling;
		var links = [].slice.call(source.querySelectorAll('a'));
		
		var drawer = document.createElement('aside');
		drawer.className = 'contents-drawer';
		drawer.id = 'contents-drawer';
		drawer.setAttribute('aria-label', btn.getAttribute('aria-label') || 'Contents');
		var list = document.createElement('ul');
		list.className = 'contents-drawer-list';
		var heading = document.querySelector('.single-post-article .wp-block-post-title');
		var STANDING = true;
		if (heading && !STANDING) {
			var tli = document.createElement('li');
			var trow = document.createElement('button');
			trow.type = 'button';
			trow.className = 'contents-drawer-row contents-drawer-top';
			trow.setAttribute('data-contents-row', '-1');
			trow.textContent = heading.textContent.trim();
			tli.appendChild(trow);
			list.appendChild(tli);
		}
		links.forEach(function (a, n) {
			var li = document.createElement('li');
			var row = document.createElement('button');
			row.type = 'button';
			row.className = 'contents-drawer-row';
			row.setAttribute('data-contents-row', String(n));
			var num = document.createElement('span');
			num.className = 'contents-drawer-num';
			num.setAttribute('aria-hidden', 'true');
			num.textContent = (n + 1 < 10 ? '0' : '') + (n + 1); 
			var words = document.createElement('span');
			words.className = 'contents-drawer-words';
			words.textContent = a.textContent.trim();
			row.appendChild(num);
			row.appendChild(words);
			li.appendChild(row);
			list.appendChild(li);
		});
		
		if (STANDING && !body.classList.contains('contents-opposite')) {
			var named = document.createElement('p');
			named.className = 'contents-drawer-title';
			named.setAttribute('aria-hidden', 'true');
			named.textContent = drawer.getAttribute('aria-label');
			drawer.appendChild(named);
		}
		drawer.appendChild(list);
		drawer.inert = true;
		paper.appendChild(drawer);
		function mark() {
			var any = links.some(function (a) { return a.getAttribute('aria-current') === 'true'; });
			list.querySelectorAll('[data-contents-row]').forEach(function (row) {
				var n = +row.getAttribute('data-contents-row');
				var on = n < 0 ? !any : links[n].getAttribute('aria-current') === 'true';
				row.classList.toggle('is-current', on);
				if (on) row.setAttribute('aria-current', 'true');
				else row.removeAttribute('aria-current');
			});
		}
		new MutationObserver(mark).observe(source, { attributes: true, subtree: true, attributeFilter: ['aria-current'] });
		function isOpen() {
			return root.hasAttribute('data-contents-open');
		}
		function set(open) {
			if (open === isOpen()) return;
			if (open) {
				mark();
				root.setAttribute('data-contents-open', '');
			} else {
				root.removeAttribute('data-contents-open');
			}
			drawer.inert = !open;
			btn.setAttribute('aria-expanded', String(open));
		}
		list.addEventListener('click', function (e) {
			var row = e.target.closest('[data-contents-row]');
			if (!row) return;
			var n = +row.getAttribute('data-contents-row');
			var api = window.architraveScroll;
			var y = 0;
			if (n >= 0) {
				var id = (links[n].getAttribute('href') || '').replace(/^#/, '');
				var target = id && document.getElementById(id);
				if (!target) return;
				var box = api && api.element ? api.element() : null;
				var top = box && box.getBoundingClientRect ? box.getBoundingClientRect().top : 0;
				y = (api ? api.top() : 0) + target.getBoundingClientRect().top - top - (api ? api.scrollPadding() : 0)
					
					- (parseFloat(getComputedStyle(root).getPropertyValue('--space-6')) || 24) + 2;
				history.replaceState(null, '', '#' + id);
			} else {
				history.replaceState(null, '', location.pathname + location.search);
			}
			if (api && api.to) api.to(Math.max(0, Math.round(y)), { smooth: true });
		});
		
		document.addEventListener('click', function (e) {
			if (!root.hasAttribute('data-contents-drawer')) return;
			if (btn.contains(e.target)) {
				e.stopImmediatePropagation();
				e.preventDefault();
				set(!isOpen());
				return;
			}
			if (isOpen() && !drawer.contains(e.target)) set(false);
		}, true);
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && isOpen()) {
				set(false);
				btn.focus();
			}
		});
		
		var writing = document.querySelector('.single-post-article .wp-block-post-content');
		var box = window.architraveScroll && window.architraveScroll.element ? window.architraveScroll.element() : null;
		var BAR = body.classList.contains('contents-bar');
		var OPP = body.classList.contains('contents-opposite');
		if (OPP) BAR = true;
		var listRight = OPP ? (bar ? body.classList.contains('nav-top') : !right) : right;
		if (OPP) {
			root.setAttribute('data-contents-side', listRight ? 'end' : 'start');
			if (bar) root.setAttribute('data-contents-edge', body.classList.contains('nav-top') ? 'bottom' : 'top');
		}
		var anchor = null;
		var article = document.querySelector('.single-post-article');
		if (BAR && article) {
			anchor = document.createElement('div');
			anchor.className = 'contents-anchor';
			article.appendChild(anchor);
		}
		function startAt() {
			var date = document.querySelector('.single-post-article time');
			return date || (writing && writing.firstElementChild) || writing || heading;
		}
		function gone() {
			if (!BAR) return;
			var on = root.hasAttribute('data-contents-room');
			var d = drawer.getBoundingClientRect(), top = paper.getBoundingClientRect().top;
			if (!on || !anchor) d = (heading || writing || paper).getBoundingClientRect();
			if (OPP && (!on || !anchor) && startAt()) d = { bottom: startAt().getBoundingClientRect().top + drawer.offsetHeight };
			var cs = getComputedStyle(root);
			var inset = parseFloat(cs.getPropertyValue('--frame-inset')) || 8;
			var square = parseFloat(cs.getPropertyValue('--layout-action-square')) || 32;
			var out = (on && anchor || OPP) && d.bottom < top + inset + square + inset;
			if (out !== root.hasAttribute('data-contents-gone')) {
				if (out) root.setAttribute('data-contents-gone', ''); else root.removeAttribute('data-contents-gone');
			}
		}
		var sectionsBar = document.querySelector('.post-sections-bar');
		var toComments = sectionsBar && sectionsBar.querySelector('.contents-bar-comments');
		
		var barSide = root.getAttribute('data-contents-edge') === 'bottom' ? 'top' : 'bottom';
		function withTip(el, label, side) {
			var wrap = document.createElement('span');
			wrap.className = 'quire-tooltip contents-bar-tip';
			wrap.setAttribute('data-side', side);
			var bubble = document.createElement('span');
			bubble.className = 'quire-tooltip-bubble';
			bubble.setAttribute('role', 'tooltip');
			bubble.textContent = label;
			wrap.appendChild(el);
			wrap.appendChild(bubble);
			return wrap;
		}
		function twinOf(orig, side) {
			var twin = orig.cloneNode(true);
			twin.removeAttribute('id');
			twin.removeAttribute('data-post-copy');
			twin.removeAttribute('data-post-copy-src');
			twin.classList.add('contents-bar-copy');
			var tipEl = orig.parentNode.querySelector('[data-post-copy-tip]');
			var label = (tipEl && tipEl.textContent.trim()) || orig.getAttribute('aria-label') || '';
			if (label) twin.setAttribute('aria-label', label);
			twin.querySelectorAll('[data-post-copy-tip], .quire-tooltip-bubble').forEach(function (n) { n.remove(); });
			var wrap = withTip(twin, label, side);
			var bubble = wrap.lastChild;
			var timer;
			twin.addEventListener('click', function (e) {
				e.preventDefault();
				e.stopPropagation();
				orig.click();
				var word = (tipEl && tipEl.getAttribute('data-copied')) || 'Copied';
				bubble.textContent = word;
				wrap.setAttribute('data-tooltip-shown', '');
				clearTimeout(timer);
				timer = setTimeout(function () {
					bubble.textContent = label;
					wrap.removeAttribute('data-tooltip-shown');
				}, 1600);
			});
			return wrap;
		}
		function goComments(e) {
			var seam = document.querySelector('.comments-fold-seam');
			var fold = seam && seam.querySelector('[data-comments-fold]');
			if (!seam) return;
			e.preventDefault();
			e.stopPropagation();
			var api = window.architraveScroll;
			var scroller = api && api.element ? api.element() : null;
			var from = scroller && scroller.getBoundingClientRect ? scroller.getBoundingClientRect().top : 0;
			var y = (api ? api.top() : 0) + seam.getBoundingClientRect().top - from
				- (parseFloat(getComputedStyle(seam).scrollMarginTop) || 0);
			if (fold && fold.getAttribute('aria-expanded') !== 'true') fold.click();
			if (api && api.to) api.to(Math.max(0, Math.round(y)), { smooth: true });
			else seam.scrollIntoView({ behavior: 'smooth' });
		}
		function commentsWithTip(link, side) {
			link.addEventListener('click', goComments);
			return withTip(link, link.getAttribute('aria-label') || '', side);
		}
		function actionsRow(cls, comments) {
			var row = document.createElement('span');
			row.className = cls;
			[ '.post-actions .copy-url-btn', '.post-actions .post-share-more-btn[data-post-copy-src]' ].forEach(function (sel) {
				var orig = document.querySelector(sel);
				if (orig) row.appendChild(twinOf(orig, barSide));
			});
			if (comments) row.appendChild(commentsWithTip(comments, barSide));
			return row;
		}
		if (OPP && sectionsBar) {
			var foldLater = 0;
			new MutationObserver(function () {
				clearTimeout(foldLater);
				if (!root.hasAttribute('data-focus-on')) return;
				var wait = parseFloat(getComputedStyle(sectionsBar).transitionDuration) * 1000 || 450;
				foldLater = setTimeout(function () {
					var t = sectionsBar.querySelector('.post-sections-phone-toggle[aria-expanded="true"]');
					if (t && root.hasAttribute('data-focus-on')) t.click();
				}, wait + 50);
			}).observe(root, { attributes: true, attributeFilter: ['data-focus-on'] });
		}
		if (OPP && sectionsBar) {
			var barHead = sectionsBar.querySelector('.post-sections-phone-head');
			var barRow = actionsRow('contents-bar-actions', toComments);
			if (barRow.children.length && barHead) barHead.appendChild(barRow);
			var lineComments = document.querySelector('.single-post-article .post-actions .post-share-split .contents-bar-comments');
			if (lineComments) lineComments.addEventListener('click', goComments);
		} else if (toComments) {
			toComments.addEventListener('click', goComments);
		}
		function fit() {
			var corner = OPP && sectionsBar && sectionsBar.querySelector('.contents-bar-actions');
			if (corner && corner.offsetHeight) {
				var hb = corner.parentNode.getBoundingClientRect();
				var line = parseFloat(getComputedStyle(corner.parentNode).borderBottomWidth) + parseFloat(getComputedStyle(corner.parentNode).borderTopWidth) || 0;
				var cornerLeft = root.getAttribute('data-contents-side') === 'start';
				var away = ((hb.height - line - corner.offsetHeight) / 2).toFixed(1) + 'px';
				corner.style.right = cornerLeft ? 'auto' : away;
				corner.style.left = cornerLeft ? away : 'auto';
			}
			if (OPP && sectionsBar && writing) {
				var gapNum = parseFloat(getComputedStyle(root).getPropertyValue('--space-8')) || 32;
				sectionsBar.style.setProperty('--contents-bar-start', Math.round(writing.getBoundingClientRect().left - paper.getBoundingClientRect().left - gapNum) + 'px');
			}
			if (!desk.matches || !writing) { root.removeAttribute('data-contents-room'); gone(); return; }
			var cs = getComputedStyle(root);
			var px = function (name, fall) { var v = parseFloat(cs.getPropertyValue(name)); return isNaN(v) ? fall : v; };
			var p = paper.getBoundingClientRect(), w = writing.getBoundingClientRect();
			var inset = px('--frame-inset', 8), gap = px('--space-8', 32);
			var lead = inset;
			if (anchor && !OPP) {
				lead = inset + px('--layout-action-square', 32) + inset - px('--space-2', 8);
			}
			var room = (listRight ? p.right - w.right : w.left - p.left) - lead - gap;
			var most = px('--layout-rail-width', 275) - 2 * inset;
			if (room >= 160) { 
				var title = OPP ? startAt() : heading || writing;
				var scrolled = box && box !== document.documentElement ? box.scrollTop : (window.scrollY || 0);
				var width = Math.floor(Math.min(room, most));
				root.style.setProperty('--contents-inline-size', width + 'px');
				if (anchor) {
					if (drawer.parentNode !== anchor) anchor.appendChild(drawer);
					var a = anchor.getBoundingClientRect();
					drawer.style.top = Math.round(title.getBoundingClientRect().top - a.top) + 'px';
					var firstRow = OPP && drawer.querySelector('.contents-drawer-words');
					if (firstRow) {
						var lineMid = function (el) {
							var n = document.createTreeWalker(el, NodeFilter.SHOW_TEXT).nextNode();
							if (!n) return null;
							var rg = document.createRange();
							rg.setStart(n, 0);
							rg.setEnd(n, Math.min(1, n.length));
							var rr = rg.getClientRects()[0];
							return rr ? (rr.top + rr.bottom) / 2 : null;
						};
						var want = lineMid(title), have = lineMid(firstRow);
						if (want !== null && have !== null) drawer.style.top = Math.round(title.getBoundingClientRect().top - a.top + want - have) + 'px';
					}
					drawer.style.left = Math.round((listRight ? p.right - lead - width : p.left + lead) - a.left) + 'px';
					drawer.style.right = 'auto';
				} else {
					drawer.style.top = Math.max(0, Math.round(title.getBoundingClientRect().top + scrolled - p.top)) + 'px';
				}
				root.setAttribute('data-contents-room', '');
			} else {
				root.removeAttribute('data-contents-room');
			}
			gone();
		}
		
		function place() {
			if (STANDING) {
				if (desk.matches) {
					root.setAttribute('data-contents-standing', '');
					if (BAR) root.setAttribute('data-contents-bar', ''); else root.removeAttribute('data-contents-bar');
					drawer.inert = false;
					mark();
				} else {
					root.removeAttribute('data-contents-standing');
					drawer.inert = true;
					root.removeAttribute('data-contents-bar');
				}
				fit();
				return;
			}
			if (desk.matches) {
				if (item.parentNode !== corner) corner.appendChild(item);
				btn.setAttribute('aria-haspopup', 'true');
				btn.setAttribute('aria-controls', 'contents-drawer');
				var low = !bar || body.classList.contains('nav-top');
				item.setAttribute('data-side', low ? 'top' : 'bottom');
				item.setAttribute('data-align', right ? 'end' : 'start');
				if (!bar) {
					var eye = foot.querySelector('.paper-stack-focus');
					if (eye) {
						eye.setAttribute('data-side', 'top');
						eye.setAttribute('data-align', right ? 'end' : 'start');
					}
				}
				root.setAttribute('data-contents-drawer', '');
			} else {
				set(false);
				if (item.parentNode !== home) home.insertBefore(item, homeNext && homeNext.parentNode === home ? homeNext : null);
				btn.setAttribute('aria-haspopup', 'menu');
				btn.removeAttribute('aria-controls');
				item.removeAttribute('data-align');
				root.removeAttribute('data-contents-drawer');
			}
		}
		place();
		if (desk.addEventListener) desk.addEventListener('change', place);
		if (STANDING) {
			drawer.addEventListener('wheel', function (e) {
				if (!root.hasAttribute('data-contents-standing') || BAR || e.ctrlKey || !box) return;
				var dy = e.deltaMode === 1 ? e.deltaY * 16 : e.deltaMode === 2 ? e.deltaY * drawer.clientHeight : e.deltaY;
				var canSelf = dy > 0 ? drawer.scrollTop + drawer.clientHeight < drawer.scrollHeight - 1 : drawer.scrollTop > 0;
				if (canSelf) return;
				e.preventDefault();
				(box === document.documentElement || box === document.body ? window : box).scrollBy({ top: dy, behavior: 'instant' });
			}, { passive: false });
			if (BAR && window.architraveScroll && window.architraveScroll.onScroll) window.architraveScroll.onScroll(gone);
			window.addEventListener('resize', fit);
			if (window.ResizeObserver) {
				var ro = new ResizeObserver(function () { fit(); });
				ro.observe(paper);
				if (writing) ro.observe(writing);
			}
		}
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', start);
	} else {
		start();
	}
})();
