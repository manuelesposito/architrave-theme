
window.architraveFold = (function () {
	'use strict';
	
	function setFoldInert(fold, open, control) {
		if (!fold) {
			return;
		}
		if (open) {
			fold.removeAttribute('inert');
			return;
		}
		if (control && fold.contains(document.activeElement)) {
			control.focus();
		}
		fold.setAttribute('inert', '');
	}
	return { setInert: setFoldInert };
})();
