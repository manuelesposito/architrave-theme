
(function () {
	var root = document.documentElement;
	var KEY = 'architrave-reading';
	var WORDS = window.architraveWords || {};
	function t(word) { return WORDS[word] || word; }
	var Reading = window.QuireReading;
	if (!Reading) return;
	var SITE_DEFAULT = Reading.ids.indexOf('default') !== -1
		? 'default'
		: Reading.default;
	function apply(step) {
		root.setAttribute(Reading.attribute, Reading.resolve(step));
	}
	var raw = null;
	try { raw = localStorage.getItem(KEY); } catch (e) { raw = null; }
	var initial = Reading.ids.indexOf(raw) !== -1 ? raw : SITE_DEFAULT;
	
	var printed = root.getAttribute(Reading.attribute);
	if (Reading.ids.indexOf(raw) !== -1 || !printed || Reading.ids.indexOf(printed) === -1) apply(initial);
	else initial = printed;
	document.addEventListener('DOMContentLoaded', function () {
		var CHECK = window.QuireIcons
			? window.QuireIcons.markup('check', 'class="quire-menu-check"')
			: '';
		
		document.querySelectorAll('[data-quire-reading]').forEach(function (host) {
			host.innerHTML = Reading.steps.map(function (s) {
				return '<li><button type="button" class="quire-menu-item" role="menuitemradio" ' +
					'aria-checked="false" data-reading-step="' + s.id + '">' +
					'<span class="quire-menu-label">' + (s.site || s.own ? s.label : t(s.label)) + '</span>' + CHECK + '</button></li>';
			}).join('');
		});
		function mark(step) {
			document.querySelectorAll('[data-reading-step]').forEach(function (b) {
				var on = b.getAttribute('data-reading-step') === step;
				b.classList.toggle('is-selected', on);
				b.setAttribute('aria-checked', on ? 'true' : 'false');
			});
		}
		mark(initial);
		
		document.addEventListener('click', function (e) {
			var row = e.target.closest('[data-reading-step]');
			if (!row) return;
			var step = row.getAttribute('data-reading-step');
			if (Reading.ids.indexOf(step) === -1) return;
			apply(step);
			try { localStorage.setItem(KEY, step); } catch (err) {}
			mark(step);
		});
	});
})();
