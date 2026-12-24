
(function () {
	'use strict';
	var OVERLAY = '.jetpack-instant-search__overlay';
	
	var provider = null;
	
	
	function railField() {
		return document.querySelector(
			'.sidebar-column .sidebar-search input[type="search"], ' +
				'.sidebar-column .sidebar-search input[name="s"]'
		);
	}
	function field() {
		var rail = railField();
		if (rail) {
			return rail;
		}
		return document.querySelector(
			'input[type="search"][name="s"], input[name="s"]'
		);
	}
	
	function searchPage() {
		var input = field();
		var form = input && input.form;
		if (!form || !form.action) {
			return null;
		}
		return form.action + (form.action.indexOf('?') > -1 ? '&' : '?') + 's=';
	}
	
	function railFieldShown() {
		var input = railField();
		return !!input && input.getClientRects().length > 0 && !input.closest('[inert]');
	}
	
	function fieldBecomesDoor() {
		var input = railField();
		if (!input) {
			return;
		}
		input.readOnly = true;
		input.setAttribute('role', 'combobox');
		input.setAttribute('aria-haspopup', 'dialog');
		input.setAttribute('aria-expanded', 'false');
		input.setAttribute('aria-keyshortcuts', 'Meta+K Control+K');
		input.setAttribute('data-open-search', '');
	}
	
	function overlayOpen() {
		if (provider) {
			return !!provider.isOpen();
		}
		var el = document.querySelector(OVERLAY);
		if (!el) {
			return false;
		}
		return (
			!el.classList.contains('is-hidden') &&
			el.getAttribute('aria-hidden') !== 'true'
		);
	}
	
	function handOver() {
		if (provider) {
			provider.open();
			return true;
		}
		var input = field();
		if (!input) {
			return false;
		}
		input.focus();
		var form = input.closest('form');
		if (!form) {
			return false;
		}
		form.dispatchEvent(
			new Event('submit', { bubbles: true, cancelable: true })
		);
		return true;
	}
	
	function confirmOrFollow(href) {
		watch(function () {
			if (href) {
				window.location.href = href;
			}
		});
	}
	
	function watch(miss) {
		var deadline = Date.now() + 400;
		(function poll() {
			if (overlayOpen()) {
				return;
			}
			if (Date.now() < deadline) {
				window.requestAnimationFrame(poll);
				return;
			}
			miss();
		})();
	}
	
	window.architraveSearch = {
		open: function (miss) {
			if (!handOver()) {
				if (miss) {
					miss();
				}
				return false;
			}
			if (miss) {
				watch(miss);
			}
			return true;
		},
		register: function (p) {
			if (p && typeof p.open === 'function' && typeof p.isOpen === 'function') {
				provider = p;
				fieldBecomesDoor();
			}
		}
	};
	
	document.addEventListener('keydown', function (e) {
		if (!provider || e.target !== railField()) {
			return;
		}
		if (e.key === 'Enter' || e.key === ' ') {
			e.preventDefault();
			provider.open();
		}
	});
	document.addEventListener('submit', function (e) {
		if (!provider) {
			return;
		}
		var input = railField();
		if (input && e.target === input.form) {
			e.preventDefault();
			provider.open();
		}
	});
	document.addEventListener('click', function (e) {
		var control = e.target.closest('[data-open-search]');
		if (!control) {
			return;
		}
		if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) {
			return;
		}
		if (!handOver()) {
			return;
		}
		e.preventDefault();
		confirmOrFollow(
			railFieldShown() ? null : control.getAttribute('href')
		);
	});
	
	document.addEventListener('keydown', function (e) {
		if (!(e.metaKey || e.ctrlKey) || e.altKey || e.shiftKey) {
			return;
		}
		if (e.key.toLowerCase() !== 'k') {
			return;
		}
		if (document.body.classList.contains('search-hidden')) {
			return; // the owner took the search out of the navigation
		}
		var el = document.activeElement;
		if (provider) {
			if (provider.isOpen()) {
				e.preventDefault();
				if (typeof provider.close === 'function') {
					provider.close();
				}
				return;
			}
		}
		if (el && el.closest('input, textarea, [contenteditable]') && el !== railField()) {
			return;
		}
		if (!provider && !field()) {
			return;
		}
		if (handOver()) {
			e.preventDefault();
			confirmOrFollow(railFieldShown() ? null : searchPage());
		}
	});
})();
