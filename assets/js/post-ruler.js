
(function () {
	'use strict';
	var scroll = window.architraveScroll;
	if (!scroll) {
		return;
	}
	var paper = document.querySelector('.frame-paper');
	var column = document.querySelector('.content-column');
	if (!paper || !column) {
		return;
	}
	function listCards() {
		return Array.prototype.slice
			.call(column.querySelectorAll('.post-card, .theme-card, .arch-group'))
			.filter(function (card) {
				return !card.hidden;
			});
	}
	if (listCards().length < 2) {
		return;
	}
	var strings = window.architravePostRuler || {};
	var rail = document.createElement('nav');
	rail.className = 'post-ruler';
	rail.setAttribute(
		'aria-label',
		listCards()[0].classList.contains('arch-group')
			? strings.yearsLabel || 'The years on this page'
			: strings.label || 'The posts on this page'
	);
	var ol = document.createElement('ol');
	rail.appendChild(ol);
	var items = [];
	
	function secondLine(card) {
		if (card.classList.contains('arch-group')) {
			var n = card.querySelectorAll('.arch-row').length;
			var wording = n === 1 ? strings.onePost : strings.posts;
			return wording ? wording.replace('%s', String(n)) : '';
		}
		var sub = card.querySelector('.card-sub .sub-rest');
		if (card.classList.contains('theme-card') && sub) {
			return sub.textContent.trim();
		}
		var timeEl = card.querySelector('time') || sub;
		return timeEl ? timeEl.textContent.trim() : '';
	}
	function build() {
		var cards = listCards();
		
		if (cards.length < 2) {
			items = [];
			ol.textContent = '';
			rail.hidden = true;
			return;
		}
		ol.textContent = '';
		current = -1;
		wanted = -1;
		items = cards.map(function (card, i) {
			var li = document.createElement('li');
			var btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'ruler-tick';
			var heading = card.querySelector('h1, h2, h3, .card-title');
			var title = heading ? heading.textContent.trim() : (strings.postNumber || 'Post %s').replace('%s', i + 1);
			var sub = secondLine(card);
			btn.setAttribute('aria-label', title);
			var label = document.createElement('span');
			label.className = 'ruler-label';
			var t = document.createElement('span');
			t.textContent = title;
			label.appendChild(t);
			if (sub) {
				var d = document.createElement('small');
				d.textContent = sub;
				label.appendChild(d);
			}
			li.appendChild(btn);
			li.appendChild(label);
			ol.appendChild(li);
			var it = { li: li, card: card, btn: btn };
			btn.addEventListener('click', function () {
				go(i);
			});
			btn.addEventListener('keydown', function (e) {
				var n = e.key === 'ArrowDown' ? i + 1 : e.key === 'ArrowUp' ? i - 1 : e.key === 'Home' ? 0 : e.key === 'End' ? items.length - 1 : -1;
				if (n < 0 || n >= items.length) {
					return;
				}
				e.preventDefault();
				items[n].btn.focus();
				go(n);
			});
			return it;
		});
		fit();
		mark();
	}
	paper.appendChild(rail);
	
	function fit() {
		if (!items.length) {
			return;
		}
		var avail = rail.clientHeight - 64;
		var gap = Math.min(12, Math.floor(avail / items.length));
		if (gap < 4) {
			rail.hidden = true;
			return;
		}
		rail.hidden = false;
		rail.style.setProperty('--ruler-gap', gap + 'px');
	}
	
	var LEAD = 48;
	function noteHeight() {
		var note = document.querySelector('.readers-note');
		return note && note.offsetParent ? note.getBoundingClientRect().height : 0;
	}
	
	var current = -1;
	var wanted = -1;
	var wasAtEnd = false;
	function mark() {
		if (!items.length) {
			return;
		}
		var el = scroll.element();
		var sr = el.getBoundingClientRect ? el.getBoundingClientRect() : { top: 0 };
		var top = scroll.framed() ? sr.top : 0;
		var height = scroll.framed() ? el.clientHeight : window.innerHeight;
		var line = top + noteHeight() + LEAD + 2;
		var idx = 0;
		for (var i = 0; i < items.length; i++) {
			if (items[i].card.getBoundingClientRect().top <= line) {
				idx = i;
			} else {
				break;
			}
		}
		var atEnd = scroll.top() + height >= scroll.height() - 2;
		if (atEnd) {
			idx = wanted > idx ? wanted : items.length - 1;
		} else if (wasAtEnd) {
			wanted = -1;
		}
		wasAtEnd = atEnd;
		if (idx !== current) {
			if (current >= 0) {
				items[current].li.classList.remove('is-current');
			}
			items[idx].li.classList.add('is-current');
			current = idx;
		}
	}
	function go(i) {
		var el = scroll.element();
		var top = scroll.framed() ? el.getBoundingClientRect().top : 0;
		var lead = LEAD + (i > 0 ? noteHeight() : 0);
		var y = items[i].card.getBoundingClientRect().top - top + scroll.top() - lead;
		wanted = i;
		scroll.to(Math.max(0, y));
		mark();
	}
	function nearest(y) {
		var best = 0;
		var d = Infinity;
		items.forEach(function (it, i) {
			var r = it.li.getBoundingClientRect();
			var c = (r.top + r.bottom) / 2;
			if (Math.abs(c - y) < d) {
				d = Math.abs(c - y);
				best = i;
			}
		});
		return best;
	}
	function onRuler(y) {
		var r = ol.getBoundingClientRect();
		return y >= r.top && y <= r.bottom;
	}
	
	function wave(i) {
		var rest = 8;
		var crest = 32;
		var reach = 4;
		items.forEach(function (it, j) {
			if (i < 0) {
				it.btn.style.width = '';
				return;
			}
			var t = Math.max(0, 1 - Math.abs(j - i) / reach);
			it.btn.style.width = (rest + (crest - rest) * t) + 'px';
		});
	}
	function hover(i) {
		items.forEach(function (it, j) {
			it.li.classList.toggle('is-hover', j === i);
		});
		wave(i);
	}
	var dragging = false;
	rail.addEventListener('pointermove', function (e) {
		if (!dragging && !onRuler(e.clientY)) {
			hover(-1);
			return;
		}
		var i = nearest(e.clientY);
		hover(i);
		if (dragging) {
			go(i);
		}
	});
	rail.addEventListener('pointerleave', function () {
		if (!dragging) {
			hover(-1);
		}
	});
	rail.addEventListener('pointerdown', function (e) {
		if (!onRuler(e.clientY)) {
			return;
		}
		dragging = true;
		rail.setPointerCapture(e.pointerId);
		go(nearest(e.clientY));
	});
	rail.addEventListener('pointerup', function (e) {
		dragging = false;
		rail.releasePointerCapture(e.pointerId);
		if (!onRuler(e.clientY)) {
			hover(-1);
		}
	});
	rail.addEventListener('wheel', function (e) {
		if (!onRuler(e.clientY)) {
			return;
		}
		scroll.to(scroll.top() + e.deltaY);
		e.preventDefault();
	}, { passive: false });
	
	document.addEventListener('architrave:list-changed', build);
	
	scroll.onScroll(mark, { passive: true });
	window.addEventListener('resize', function () {
		fit();
		mark();
	});
	build();
})();
