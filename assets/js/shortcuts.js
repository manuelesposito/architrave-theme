
(function () {
	var sheet = document.getElementById('shortcuts-sheet');
	if (!sheet || typeof sheet.showModal !== 'function') {
		return;
	}
	var desk = window.matchMedia('(min-width: 1010px)');
	var mac = /Mac|iPhone|iPad/.test(navigator.platform || navigator.userAgent);
	if (!mac) {
		sheet.querySelectorAll('kbd').forEach(function (k) {
			if (k.textContent === '⌘') { k.textContent = 'Ctrl'; }
			else if (k.textContent === '⌥') { k.textContent = 'Alt'; }
		});
	}
	var opener = null;
	function fit() {
		sheet.querySelectorAll('.shortcuts-row[data-when]').forEach(function (row) {
			var found = false;
			try { found = !!document.querySelector(row.getAttribute('data-when')); } catch (e) { found = false; }
			row.hidden = !found;
		});
		sheet.querySelectorAll('.shortcuts-group').forEach(function (g) {
			g.hidden = !g.querySelector('.shortcuts-row:not([hidden])');
		});
	}
	function open(from) {
		if (sheet.open) { return; }
		var more = document.querySelector('.rail-more-trigger[aria-expanded="true"]');
		if (more) { more.click(); }
		if (from && from.closest && from.closest('.reading-panel')) {
			if (window.ArchitraveReadingPanel && typeof window.ArchitraveReadingPanel.close === 'function') { window.ArchitraveReadingPanel.close(true); }
			from = Array.prototype.filter.call(document.querySelectorAll('[data-reading-panel-open]'), function (b) { return b.getClientRects().length && getComputedStyle(b).visibility !== 'hidden'; })[0] || null;
		}
		opener = from || document.activeElement;
		fit();
		sheet.showModal();
	}
	function close() {
		if (sheet.open) { sheet.close(); }
	}
	sheet.addEventListener('close', function () {
		if (opener && opener.focus && document.contains(opener)) { opener.focus(); }
		opener = null;
	});
	sheet.addEventListener('click', function (e) {
		if (e.target === sheet || e.target.closest('[data-shortcuts-close]')) { close(); }
	});
	window.ArchitraveShortcuts = { open: open };
	document.addEventListener('click', function (e) {
		var b = e.target.closest && e.target.closest('[data-shortcuts-open]');
		if (b) { e.preventDefault(); open(b); }
	});
	function vibetilesOpen() {
		var w = document.getElementById('ldp-window');
		return !!(w && !w.hidden && w.getClientRects().length && getComputedStyle(w).visibility !== 'hidden');
	}
	document.addEventListener('keydown', function (e) {
		if (e.key !== '?' || e.metaKey || e.ctrlKey || e.altKey || e.defaultPrevented || !desk.matches) { return; }
		var t = e.target;
		if (t && t.closest && t.closest('input, textarea, select, [contenteditable=""], [contenteditable="true"]')) { return; }
		if (vibetilesOpen()) { return; }
		e.preventDefault();
		if (sheet.open) { close(); } else { open(null); }
	});
})();
