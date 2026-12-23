
(function () {
	if (document.body.classList.contains('nav-top') || document.body.classList.contains('nav-bottom')) {
		return;
	}
	if (!document.body.classList.contains('has-frame')) {
		return;
	}
	var column = document.querySelector('.sidebar-column');
	var nav = column && column.querySelector('.sidebar-nav');
	if (!nav || !window.matchMedia) {
		return;
	}
	var desk = window.matchMedia('(min-width: 1010px)');
	var GROW = 48;
	var arrows = {};
	var PATHS = {
		start: 'M3.5 10 8 5.5l4.5 4.5',
		end: 'M3.5 6 8 10.5 12.5 6'
	};
	['start', 'end'].forEach(function (side) {
		var b = document.createElement('button');
		b.type = 'button';
		b.className = 'rail-arrow rail-arrow-' + side;
		b.tabIndex = -1;
		b.setAttribute('aria-hidden', 'true');
		b.innerHTML = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="' + PATHS[side] + '"/></svg>';
		b.addEventListener('click', function () {
			if (b.hasAttribute('data-idle')) {
				return; 
			}
			nav.scrollBy({ top: (side === 'start' ? -1 : 1) * nav.clientHeight * 0.7, behavior: 'smooth' });
		});
		b.addEventListener('pointerleave', function () {
			if (b.hasAttribute('data-idle')) {
				mark();
			}
		});
		column.appendChild(b);
		arrows[side] = b;
	});
	function keep(a, want) {
		var hold = !want && a.hasAttribute('data-show') && a.matches(':hover');
		a.toggleAttribute('data-idle', hold);
		a.toggleAttribute('data-show', want || hold);
	}
	function mark() {
		if (!desk.matches) {
			keep(arrows.start, false);
			keep(arrows.end, false);
			['--rail-fade-top', '--rail-fade-bottom', '--rail-clip-top', '--rail-clip-bottom'].forEach(function (v) {
				nav.style.removeProperty(v);
			});
			return;
		}
		var max = nav.scrollHeight - nav.clientHeight;
		var atStart = nav.scrollTop <= 1;
		var atEnd = nav.scrollTop >= max - 1;
		var moreStart = max > 1 && !atStart;
		var moreEnd = max > 1 && !atEnd;
		var growStart = Math.min(1, Math.max(0, nav.scrollTop / GROW));
		var growEnd = Math.min(1, Math.max(0, (max - nav.scrollTop) / GROW));
		var cs = getComputedStyle(nav);
		var nr = nav.getBoundingClientRect(), cr = column.getBoundingClientRect();
		var padTop = parseFloat(cs.paddingTop) || 0;
		var padBottom = parseFloat(cs.paddingBottom) || 0;
		var left = Math.round(nr.left - cr.left + (parseFloat(cs.paddingLeft) || 0));
		var width = Math.round(nr.width - (parseFloat(cs.paddingLeft) || 0) - (parseFloat(cs.paddingRight) || 0));
		var h = 20;
		['start', 'end'].forEach(function (side) {
			arrows[side].style.left = left + 'px';
			arrows[side].style.width = width + 'px';
		});
		arrows.start.style.top = Math.round(nr.top - cr.top + padTop) + 'px';
		arrows.end.style.top = Math.round(nr.bottom - cr.top - padBottom - h) + 'px';
		nav.style.setProperty('--rail-clip-top', (moreStart ? padTop : 0) + 'px');
		nav.style.setProperty('--rail-clip-bottom', (moreEnd ? padBottom : 0) + 'px');
		nav.style.setProperty('--rail-fade-top', (moreStart ? 24 + 40 * growStart : 0).toFixed(2) + 'px');
		nav.style.setProperty('--rail-fade-bottom', (moreEnd ? 24 + 40 * growEnd : 0).toFixed(2) + 'px');
		keep(arrows.start, moreStart);
		keep(arrows.end, moreEnd);
	}
	nav.addEventListener('scroll', mark, { passive: true });
	window.addEventListener('resize', mark);
	if (desk.addEventListener) {
		desk.addEventListener('change', mark);
	}
	if (document.fonts && document.fonts.ready) {
		document.fonts.ready.then(mark);
	}
	if (window.ResizeObserver) {
		new ResizeObserver(mark).observe(nav);
		Array.prototype.forEach.call(nav.children, function (c) {
			new ResizeObserver(mark).observe(c);
		});
	} else {
		mark();
	}
})();
