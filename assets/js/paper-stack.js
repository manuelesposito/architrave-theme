
(function () {
	document.addEventListener('DOMContentLoaded', function () {
		var stack = document.querySelector('.paper-stack');
		var items = [].slice.call(document.querySelectorAll('[data-stack-menu-toggle]')).map(function (btn) {
			return { btn: btn, menu: btn.parentElement.querySelector('[data-stack-menu]') };
		}).filter(function (i) { return i.menu; });
		var pressing = false;
		function press(target) {
			pressing = true;
			try { target.click(); } finally { pressing = false; }
		}
		function place(item) {
			var stack = item.btn.closest('.paper-stack');
			item.menu.style.insetBlockStart = '';
			item.menu.style.transformOrigin = '';
			if (!stack) return;
			var s = stack.getBoundingClientRect(), b = item.btn.getBoundingClientRect(), h = item.menu.offsetHeight;
			
			if (s.width > s.height) { item.menu.style.transformOrigin = stack.classList.contains('paper-corner-foot') ? 'left bottom' : 'right top'; return; }
			var top = b.top;
			if (top + h > s.bottom) top = Math.max(s.top, s.bottom - h);
			item.menu.style.insetBlockStart = Math.round(top - b.top) + 'px';
			item.menu.style.transformOrigin = 'right ' + Math.round(b.top + b.height / 2 - top) + 'px';
		}
		function set(item, open) {
			if (open) place(item);
			item.menu.hidden = !open;
			item.btn.setAttribute('aria-expanded', String(open));
		}
		function closeAll(except) {
			items.forEach(function (i) { if (i !== except && !i.menu.hidden) set(i, false); });
		}
		
		var contents = stack && stack.querySelector('[data-stack-contents]');
		var source = document.querySelector('.post-sections-list');
		if (contents && !source) contents.remove();
		if (contents && source) {
			var menu = contents.querySelector('[data-stack-menu]');
			var links = [].slice.call(source.querySelectorAll('a'));
			menu.innerHTML = links.map(function (a, n) {
				return '<li><button type="button" class="quire-menu-item" role="menuitemradio" aria-checked="false" data-stack-section="' + n + '">' +
					'<span class="quire-menu-label"></span></button></li>';
			}).join('');
			[].forEach.call(menu.querySelectorAll('.quire-menu-label'), function (label, n) {
				label.textContent = links[n].textContent.trim();
			});
			menu.addEventListener('click', function (e) {
				var row = e.target.closest('[data-stack-section]');
				if (!row) return;
				press(links[+row.getAttribute('data-stack-section')]);
			});
			contents.markCurrent = function () {
				menu.querySelectorAll('[data-stack-section]').forEach(function (row, n) {
					var on = links[n].getAttribute('aria-current') === 'true';
					row.setAttribute('aria-checked', String(on));
					row.classList.toggle('is-selected', on);
				});
			};
			new MutationObserver(function () {
				if (!menu.hidden) contents.markCurrent();
			}).observe(source, { attributes: true, subtree: true, attributeFilter: ['aria-current'] });
		}
		items.forEach(function (item) {
			item.btn.addEventListener('click', function () {
				var open = item.menu.hidden;
				closeAll(item);
				set(item, open);
				if (open && item.btn.parentElement.markCurrent) item.btn.parentElement.markCurrent();
			});
		});
		
		document.addEventListener('click', function (e) {
			var row = e.target.closest('[data-stack-press]');
			if (!row) return;
			var target = document.querySelector(row.getAttribute('data-stack-press'));
			if (!target) return;
			press(target);
			var label = row.querySelector('.quire-menu-label'), was = label.textContent;
			label.textContent = row.getAttribute('data-copied') || was;
			setTimeout(function () { label.textContent = was; }, 1200);
		});
		document.addEventListener('click', function (e) {
			if (pressing) return;
			items.forEach(function (i) {
				if (!i.menu.hidden && !i.menu.contains(e.target) && !i.btn.contains(e.target)) set(i, false);
			});
		});
		var contentsItem = contents && contents.querySelector('[data-stack-menu-toggle]');
		document.addEventListener('keydown', function (e) {
			if (!contentsItem || !e.altKey || e.metaKey || e.ctrlKey || e.code !== 'KeyC') return;
			if (getComputedStyle(stack).display === 'none') return;
			var el = document.activeElement;
			if (el && el.closest('input, textarea, [contenteditable]')) return;
			e.preventDefault();
			contentsItem.click();
			if (contentsItem.getAttribute('aria-expanded') === 'true') contentsItem.focus();
		});
		document.addEventListener('keydown', function (e) {
			if (e.key !== 'Escape') return;
			items.forEach(function (i) { if (!i.menu.hidden) { set(i, false); i.btn.focus(); } });
		});
	});
})();
