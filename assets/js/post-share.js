
(function () {
var buttons = document.querySelectorAll('[data-post-copy]');
Array.prototype.forEach.call(buttons, function (btn) {
	
	var tip = btn.querySelector('[data-post-copy-tip]');
	var wrapper = tip ? null : btn.closest('.quire-tooltip');
	if (!tip && wrapper) {
		tip = wrapper.querySelector('[data-post-copy-tip]');
	}
	if (!tip) {
		return;
	}
	var label = tip.textContent;
	var timer = null;
	var src = btn.getAttribute('data-post-copy-src');
	var ready = null;
	var report = function (words) {
		if (!wrapper) {
			btn.style.minWidth = btn.offsetWidth + 'px';
		}
		tip.textContent = words;
		if (wrapper) {
			wrapper.setAttribute('data-tooltip-shown', '');
		}
		clearTimeout(timer);
		timer = setTimeout(function () {
			if (wrapper) {
				wrapper.removeAttribute('data-tooltip-shown');
			}
			tip.textContent = label;
		}, 1400);
	};
	var done = function () {
		report(tip.getAttribute('data-copied') || 'Copied');
	};
	var failed = function () {
		report(tip.getAttribute('data-failed') || label);
	};
	var legacy = function (text) {
		var field = document.createElement('textarea');
		field.value = text;
		field.setAttribute('readonly', '');
		field.style.position = 'fixed';
		field.style.opacity = '0';
		document.body.appendChild(field);
		field.select();
		var ok = false;
		try {
			ok = document.execCommand('copy');
		} catch (err) {
			ok = false;
		}
		document.body.removeChild(field);
		return ok;
	};
	var put = function (text) {
		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(text).then(done, function () {
				if (legacy(text)) {
					done();
				} else {
					failed();
				}
			});
		} else if (legacy(text)) {
			done();
		} else {
			failed();
		}
	};
	
	var fetchText = function () {
		if (!ready) {
			ready = fetch(src, { credentials: 'same-origin' }).then(function (r) {
				if (!r.ok) {
					throw new Error(r.status);
				}
				return r.text();
			});
			ready.catch(function () {
				ready = null;
			});
		}
		return ready;
	};
	var have = null;
	if (src) {
		var warm = function () {
			fetchText().then(function (text) {
				have = text;
			}, function () {});
		};
		btn.addEventListener('pointerenter', warm);
		btn.addEventListener('focus', warm);
	}
	btn.addEventListener('click', function () {
		if (!src) {
			put(btn.getAttribute('data-post-copy-url') || window.location.href);
			return;
		}
		if (have !== null) {
			put(have);
			return;
		}
		var promise = fetchText();
		if (navigator.clipboard && navigator.clipboard.write && window.ClipboardItem) {
			var item;
			try {
				item = new ClipboardItem({
					'text/plain': promise.then(function (text) {
						have = text;
						return new Blob([text], { type: 'text/plain' });
					})
				});
			} catch (err) {
				item = null;
			}
			if (item) {
				navigator.clipboard.write([item]).then(done, function () {
					promise.then(put, failed);
				});
				return;
			}
		}
		promise.then(put, failed);
	});
});
})();
