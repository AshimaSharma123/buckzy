/**
 * Header menu button (below 1024px): opens and closes the menu panel.
 * Basic open/close only, as in docs/RESPONSIVE-PROPOSALS.md.
 */
( function () {
	var header = document.querySelector( '.site-header' );
	var toggle = header && header.querySelector( '.site-header__toggle' );
	if ( ! toggle ) {
		return;
	}

	function setOpen( open ) {
		header.classList.toggle( 'is-open', open );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	}

	toggle.addEventListener( 'click', function () {
		setOpen( ! header.classList.contains( 'is-open' ) );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key && header.classList.contains( 'is-open' ) ) {
			setOpen( false );
			toggle.focus();
		}
	} );

	// Close the panel if the window grows back to the desktop header.
	window.matchMedia( '(min-width: 1024px)' ).addEventListener( 'change', function ( event ) {
		if ( event.matches ) {
			setOpen( false );
		}
	} );
}() );
