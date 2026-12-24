
(function () {
	'use strict';
	var api = window.architraveScroll;
	if (!api) {
		return;
	}
	var paper = document.querySelector('.frame-paper > .content-column');
	if (!paper) {
		return;
	}
	
	var SLACK = 1;
	
	var was = '0 0';
	function paint() {
		var top = paper.scrollTop;
		var visible = paper.clientHeight;
		var total = paper.scrollHeight;
		var lead = top > SLACK ? 1 : 0;
		var trail = top + visible < total - SLACK ? 1 : 0;
		if (was === lead + ' ' + trail) {
			return;
		}
		was = lead + ' ' + trail;
		paper.style.setProperty('--paper-fade-lead', lead);
		paper.style.setProperty('--paper-fade-trail', trail);
	}
	var ticking = false;
	function onScroll() {
		if (ticking) {
			return;
		}
		ticking = true;
		requestAnimationFrame(function () {
			paint();
			ticking = false;
		});
	}
	api.onScroll(onScroll);
	window.addEventListener('resize', onScroll);
	
	window.addEventListener('load', paint);
	paint();
})();
