
( function () {
	'use strict';
	function set( button, open ) {
		var card = button.closest( '.post-neighbour' );
		var view = card.querySelector( '.post-neighbour-view' );
		button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		card.classList.toggle( 'is-open', open );
		if ( view ) {
			if ( open ) {
				view.removeAttribute( 'tabindex' );
			} else {
				view.setAttribute( 'tabindex', '-1' );
			}
		}
	}
	document.querySelectorAll( '.post-neighbours' ).forEach( function ( row ) {
		var buttons = row.querySelectorAll( '.post-neighbour-more' );
		buttons.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				set( button, 'true' !== button.getAttribute( 'aria-expanded' ) );
			} );
		} );
	} );
} )();
