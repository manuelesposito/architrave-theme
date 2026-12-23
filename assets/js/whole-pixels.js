
(function () {
	var bar = document.querySelector('.sidebar-column');
	if (!bar || !window.matchMedia) {
		return;
	}
	var desk = window.matchMedia('(min-width: 1010px)');
	var SEL = '.quire-masthead, .sidebar-nav a, .rail-more-trigger';
	var done = [];
	function frac(v) {
		return Math.abs(v - Math.round(v)) > 0.01;
	}
	function clear() {
		done.forEach(function (e) {
			e.style.removeProperty('min-inline-size');
			e.style.removeProperty('flex');
		});
		done = [];
	}
	
	function extraOf(e) {
		var cs = getComputedStyle(e);
		return cs.boxSizing === 'border-box' ? 0 :
			parseFloat(cs.paddingLeft) + parseFloat(cs.paddingRight) + parseFloat(cs.borderLeftWidth) + parseFloat(cs.borderRightWidth);
	}
	function grow(e, w, extra) {
		e.style.setProperty('min-inline-size', (w - extra) + 'px');
		done.push(e);
	}
	function snap() {
		clear();
		if (!desk.matches) {
			return;
		}
		var items = Array.prototype.slice.call(bar.querySelectorAll(SEL));
		var widths = items.map(function (e) {
			return e.getBoundingClientRect().width;
		});
		var extras = items.map(function (e, i) {
			return widths[i] && frac(widths[i]) ? extraOf(e) : 0;
		});
		items.forEach(function (e, i) {
			if (widths[i] && frac(widths[i])) {
				grow(e, Math.ceil(widths[i]), extras[i]);
			}
		});
		bar.querySelectorAll('.quire-segmented').forEach(function (seg) {
			var first = seg.querySelector(':scope > :is(a, button)');
			var w = first ? parseFloat(getComputedStyle(first).width) : 0;
			if (w && frac(w)) {
				first.style.setProperty('flex', '0 0 ' + Math.ceil(w) + 'px');
				done.push(first);
			}
		});
		var lasts = [];
		bar.querySelectorAll('.sidebar-nav ul').forEach(function (ul) {
			var r = ul.getBoundingClientRect();
			if (!r.width || !frac(r.left)) {
				return;
			}
			var links = ul.querySelectorAll(':scope > li > a');
			var last = links[links.length - 1];
			if (last) {
				lasts.push([last, Math.round(last.getBoundingClientRect().width) + 1, extraOf(last)]);
			}
		});
		lasts.forEach(function (x) {
			grow(x[0], x[1], x[2]);
		});
	}
	var wait;
	function later() {
		clearTimeout(wait);
		wait = setTimeout(snap, 120);
	}
	snap();
	if (document.fonts && document.fonts.ready) {
		document.fonts.ready.then(snap);
	}
	window.addEventListener('resize', later);
	if (desk.addEventListener) {
		desk.addEventListener('change', snap);
	}
})();
