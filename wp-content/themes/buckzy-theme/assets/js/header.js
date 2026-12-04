/**
 * Header behaviour.
 *
 * 1. Menu button (below 1280px): opens and closes the menu panel. Basic
 *    open/close only, as in docs/RESPONSIVE-PROPOSALS.md.
 * 2. Primary menu dropdowns: each top-level item with child items has a toggle
 *    button (added in inc/template-tags.php). On desktop (1280px and up) the
 *    dropdown also opens on hover (CSS); the button opens it by click, touch
 *    and keyboard. Below 1280px the button expands the items inside the menu
 *    panel. Escape closes the open dropdown, and it closes when focus or a
 *    click leaves it.
 * 3. Language switcher: the button opens and closes the language list (the
 *    list itself is rendered from WPML); Escape or a click elsewhere closes it.
 */
( function () {
	var header = document.querySelector( '.site-header' );
	if ( ! header ) {
		return;
	}

	var toggle = header.querySelector( '.site-header__toggle' );
	var subToggles = header.querySelectorAll( '.site-nav__sub-toggle' );

	function setOpen( open ) {
		header.classList.toggle( 'is-open', open );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	}

	function setSubOpen( item, open ) {
		var button = item.querySelector( ':scope > .site-nav__sub-toggle' );
		item.classList.toggle( 'is-open', open );
		if ( button ) {
			button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		}
	}

	function openSubItem() {
		return header.querySelector( '.site-nav__list > li.is-open' );
	}

	function closeSubs( except ) {
		header.querySelectorAll( '.site-nav__list > li.is-open' ).forEach( function ( item ) {
			if ( item !== except ) {
				setSubOpen( item, false );
			}
		} );
	}

	subToggles.forEach( function ( button ) {
		var item = button.parentElement;

		button.addEventListener( 'click', function () {
			var open = ! item.classList.contains( 'is-open' );
			closeSubs( item );
			setSubOpen( item, open );
		} );

		// Close when keyboard focus moves to an element outside this item. Checked
		// after the focus change; focus falling back to the page itself (e.g. a
		// tap on an unlinked label) keeps the dropdown open.
		item.addEventListener( 'focusout', function () {
			window.setTimeout( function () {
				var active = document.activeElement;
				if ( active && active !== document.body && ! item.contains( active ) ) {
					setSubOpen( item, false );
				}
			}, 0 );
		} );
	} );

	// A link in a dropdown may stay on this page (e.g. /industries/#banks): close
	// the dropdown and the menu panel so the fixed header does not cover it.
	header.querySelectorAll( '.site-nav .sub-menu a[href]' ).forEach( function ( link ) {
		link.addEventListener( 'click', function () {
			closeSubs( null );
			if ( toggle ) {
				setOpen( false );
			}
		} );
	} );

	// Close an open dropdown on a click anywhere else.
	document.addEventListener( 'click', function ( event ) {
		var item = openSubItem();
		if ( item && ! item.contains( event.target ) ) {
			setSubOpen( item, false );
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' !== event.key ) {
			return;
		}
		// An open dropdown closes first, then the menu panel.
		var item = openSubItem();
		if ( item ) {
			setSubOpen( item, false );
			item.querySelector( ':scope > .site-nav__sub-toggle' ).focus();
			return;
		}
		if ( toggle && header.classList.contains( 'is-open' ) ) {
			setOpen( false );
			toggle.focus();
		}
	} );

	// 3. Language switcher (list supplied by WPML, template-parts/global/language-switcher.php).
	var lang = header.querySelector( '.lang-switcher' );
	var langButton = lang ? lang.querySelector( '.lang-switcher__toggle' ) : null;

	// On desktop the list also opens on hover (CSS). "is-dismissed" keeps it closed
	// after Escape or a click on the button while the pointer is still over it, until
	// the pointer enters again.
	function setLangOpen( open ) {
		lang.classList.toggle( 'is-open', open );
		lang.classList.toggle( 'is-dismissed', ! open );
		langButton.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	}

	if ( langButton ) {
		lang.addEventListener( 'mouseenter', function () {
			lang.classList.remove( 'is-dismissed' );
		} );

		langButton.addEventListener( 'click', function () {
			setLangOpen( ! lang.classList.contains( 'is-open' ) );
		} );

		lang.addEventListener( 'focusout', function () {
			window.setTimeout( function () {
				var active = document.activeElement;
				if ( active && active !== document.body && ! lang.contains( active ) ) {
					setLangOpen( false );
				}
			}, 0 );
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( lang.classList.contains( 'is-open' ) && ! lang.contains( event.target ) ) {
				setLangOpen( false );
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && lang.classList.contains( 'is-open' ) ) {
				setLangOpen( false );
				langButton.focus();
			}
		} );
	}

	if ( ! toggle ) {
		return;
	}

	toggle.addEventListener( 'click', function () {
		setOpen( ! header.classList.contains( 'is-open' ) );
	} );

	// Close the panel (and any dropdown) if the window grows back to the desktop header.
	window.matchMedia( '(min-width: 1280px)' ).addEventListener( 'change', function ( event ) {
		if ( event.matches ) {
			setOpen( false );
			closeSubs( null );
		}
	} );
}() );
