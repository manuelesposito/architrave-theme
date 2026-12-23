
(function () {
	'use strict';
	var root = document.documentElement;
	var words = window.architravePictureNote || {};
	var CONTENT = ':is(.single-post-article, .post-card.format-link .post-format-body) .wp-block-post-content';
	function note(host, label) {
		if (host.querySelector(':scope > .picture-note')) return;
		var b = document.createElement('button');
		b.type = 'button';
		b.className = 'picture-note wp-element-caption';
		b.textContent = label;
		host.insertBefore(b, host.firstChild);
	}
	function write() {
		if (root.getAttribute('data-pictures') !== 'hidden') return;
		document.querySelectorAll(CONTENT + ' .wp-block-gallery').forEach(function (g) {
			var n = g.querySelectorAll('img').length;
			if (n) note(g, (words.many || 'Show %d pictures').replace('%d', n));
		});
		document.querySelectorAll(CONTENT + ' figure').forEach(function (f) {
			if (f.closest('.wp-block-gallery') || !f.querySelector('img')) return;
			note(f, words.one || 'Show picture');
		});
	}
	document.addEventListener('click', function (e) {
		var b = e.target.closest && e.target.closest('.picture-note');
		if (b && b.parentNode) b.parentNode.classList.add('is-shown');
	});
	new MutationObserver(write).observe(root, { attributes: true, attributeFilter: ['data-pictures'] });
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', write); else write();
})();
