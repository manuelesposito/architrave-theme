
( function () {
	var CONFIRM_MS = 1600;
	var SAYS = window.architraveCodeCopy || {};
	var canCopy = !! ( navigator.clipboard && window.isSecureContext );
	document.querySelectorAll( '.code-block' ).forEach( function ( block ) {
		var pre = block.querySelector( 'pre' );
		if ( ! pre ) {
			return;
		}
		wireKeyboardScroll( pre );
		wireEdgeFade( pre );
		var copy = block.querySelector( '.code-block-copy' );
		if ( copy && canCopy ) {
			wireCopy( block, pre, copy );
		}
		var folds = block.querySelectorAll( '.code-block-fold' );
		if ( folds.length ) {
			wireFold( block, folds );
		}
	} );
	function wireEdgeFade( pre ) {
		pre.classList.add( 'quire-scroll-fade', 'inline' );
		function flags() {
			var lead = pre.scrollLeft > 1 ? 1 : 0;
			var trail =
				pre.scrollLeft + pre.clientWidth < pre.scrollWidth - 1 ? 1 : 0;
			pre.style.setProperty( '--qsf-lead', lead );
			pre.style.setProperty( '--qsf-trail', trail );
		}
		pre.addEventListener( 'scroll', flags );
		if ( window.ResizeObserver ) {
			new ResizeObserver( flags ).observe( pre );
		} else {
			flags();
		}
	}
	function wireKeyboardScroll( pre ) {
		var update = function () {
			var overflows = pre.scrollWidth > pre.clientWidth + 1;
			if ( overflows === ( pre.getAttribute( 'tabindex' ) === '0' ) ) {
				return;
			}
			if ( overflows ) {
				pre.setAttribute( 'tabindex', '0' );
				pre.setAttribute( 'role', 'region' );
				pre.setAttribute( 'aria-label', pre.dataset.regionLabel || SAYS.region || 'Code, scrollable' );
			} else {
				pre.removeAttribute( 'tabindex' );
				pre.removeAttribute( 'role' );
				pre.removeAttribute( 'aria-label' );
			}
		};
		if ( window.ResizeObserver ) {
			new ResizeObserver( update ).observe( pre );
		} else {
			update();
		}
	}
	function wireFold( block, buttons ) {
		block.classList.add( 'has-fold', 'is-folded' );
		var bubble = block.querySelector( '.code-block-fold-tip .quire-tooltip-bubble' );
		function rename( folded ) {
			buttons.forEach( function ( button ) {
				var shortLabel = button.dataset.labelShort || ( button.dataset.labelShort = button.getAttribute( 'aria-label' ) );
				var openLabel = button.dataset.labelOpen || shortLabel;
				var label = folded ? shortLabel : openLabel;
				button.setAttribute( 'aria-expanded', folded ? 'false' : 'true' );
				button.setAttribute( 'aria-label', label );
				if ( button.classList.contains( 'code-block-more' ) ) {
					button.textContent = label;
				}
			} );
			if ( bubble ) {
				bubble.textContent = folded ? buttons[ 0 ].dataset.labelShort : ( buttons[ 0 ].dataset.labelOpen || buttons[ 0 ].dataset.labelShort );
			}
		}
		buttons.forEach( function ( button ) {
			button.hidden = false;
			button.addEventListener( 'click', function () {
				rename( block.classList.toggle( 'is-folded' ) );
			} );
		} );
		rename( true );
	}
	function wireCopy( block, pre, button ) {
		button.hidden = false;
		block.classList.add( 'has-copy' );
		var timer = null;
		button.addEventListener( 'click', function () {
			navigator.clipboard.writeText( pre.innerText ).then(
				function () {
					mark( 'is-copied', SAYS.copied || 'Copied' );
				},
				function () {
					mark( 'is-failed', SAYS.failed || 'Press ⌘C' );
				}
			);
		} );
		var bubble = block.querySelector( '.code-block-copy-tip .quire-tooltip-bubble' );
		var resting = bubble ? bubble.textContent : '';
		var named = button.getAttribute( 'aria-label' ) || 'Copy code';
		function mark( state, message ) {
			button.classList.add( state );
			button.setAttribute( 'aria-label', message );
			if ( bubble ) {
				bubble.textContent = message;
			}
			window.clearTimeout( timer );
			timer = window.setTimeout( function () {
				button.classList.remove( state );
				button.setAttribute( 'aria-label', named );
				if ( bubble ) {
					bubble.textContent = resting;
				}
			}, CONFIRM_MS );
		}
	}
} )();
