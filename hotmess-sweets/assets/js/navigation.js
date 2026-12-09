/**
 * Mobile navigation toggle for Hotmess Sweets.
 */
( function () {
	'use strict';

	var toggle = document.querySelector( '.hs-menu-toggle' );
	var nav = document.querySelector( '.hs-nav' );

	if ( ! toggle || ! nav ) {
		return;
	}

	toggle.addEventListener( 'click', function () {
		var expanded = toggle.getAttribute( 'aria-expanded' ) === 'true';
		toggle.setAttribute( 'aria-expanded', String( ! expanded ) );
		nav.classList.toggle( 'hs-nav-open' );
	} );

	// Close the menu when a link is followed (useful for single-page anchors).
	nav.addEventListener( 'click', function ( event ) {
		if ( event.target.closest( 'a' ) ) {
			toggle.setAttribute( 'aria-expanded', 'false' );
			nav.classList.remove( 'hs-nav-open' );
		}
	} );

	// Reset state on resize back to desktop.
	window.addEventListener( 'resize', function () {
		if ( window.innerWidth > 860 ) {
			toggle.setAttribute( 'aria-expanded', 'false' );
			nav.classList.remove( 'hs-nav-open' );
		}
	} );
}() );