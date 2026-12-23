
(function () {
	'use strict';
	var list = document.querySelector('.arch-list');
	if (!list || !window.architraveFold) {
		return;
	}
	list.addEventListener('click', function (e) {
		var head = e.target.closest('button[data-archive-year]');
		if (!head) {
			return;
		}
		var open = head.getAttribute('aria-expanded') !== 'true';
		head.setAttribute('aria-expanded', String(open));
		window.architraveFold.setInert(
			document.getElementById(head.getAttribute('aria-controls')),
			open,
			head
		);
	});
})();
