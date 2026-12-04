/**
 * Developer Information popup (inc/developers-popup.php). No libraries.
 *
 * - Opens only from a user action: the header "Developers" menu item (its link
 *   is set to #developer-information in inc/developers-popup.php), or any link or
 *   button with href="#developer-information" or data-bz-developers-popup-open.
 *   (It also reopens after the form was sent, to show the result.)
 * - Uses the native <dialog>: focus is trapped inside and the page behind is
 *   inert while open; Escape closes it (browser default).
 * - Closes with the close (x) button, Escape, or a click on the overlay.
 * - Page scrolling is locked while open; focus returns to the trigger on close.
 * - Validates before sending (the server always validates again; the form also
 *   works without this script): messages next to the fields, focus moves to
 *   the first problem, a field's message clears when it is corrected.
 */
( function () {
	'use strict';

	var dialog = document.getElementById( 'developer-information' );
	if ( ! dialog || 'function' !== typeof dialog.showModal ) {
		return;
	}

	var root = document.documentElement;
	var lockClass = 'bz-developers-popup-lock';
	var lastTrigger = null;

	function open( trigger ) {
		if ( dialog.open ) {
			return;
		}
		lastTrigger = trigger || document.activeElement;
		// Small screens: fold the header menu away so it is not left open behind the popup.
		var menuButton = document.querySelector( '.site-header__toggle[aria-expanded="true"]' );
		if ( menuButton ) {
			menuButton.click();
		}
		dialog.showModal();
		root.classList.add( lockClass );
	}

	function close() {
		if ( dialog.open ) {
			dialog.close();
		}
	}

	dialog.addEventListener( 'close', function () {
		root.classList.remove( lockClass );
		if ( lastTrigger && document.contains( lastTrigger ) && 'function' === typeof lastTrigger.focus ) {
			lastTrigger.focus();
		}
		lastTrigger = null;
	} );

	// Triggers (event delegation: works for links added by the editor later).
	document.addEventListener( 'click', function ( event ) {
		var trigger = event.target.closest ? event.target.closest( 'a[href="#developer-information"], [data-bz-developers-popup-open]' ) : null;
		if ( trigger && ! dialog.contains( trigger ) ) {
			event.preventDefault();
			open( trigger );
		}
	} );

	// Close button.
	dialog.addEventListener( 'click', function ( event ) {
		if ( event.target.closest( '[data-bz-developers-popup-close]' ) ) {
			close();
			return;
		}
		// Click on the overlay: the dialog element itself is the target, outside the card.
		if ( event.target === dialog ) {
			close();
		}
	} );

	// Reopen after a form round trip so the visitor sees the result.
	var status = dialog.getAttribute( 'data-bz-developers-popup-status' );
	if ( status ) {
		open( null );
		var notice = dialog.querySelector( '.bz-developers-popup-notice' );
		if ( notice ) {
			notice.focus();
		}
		// Keep the address clean so a reload does not show the old result.
		if ( window.history && window.history.replaceState ) {
			var url = new URL( window.location.href );
			url.searchParams.delete( 'bz_developer' );
			url.hash = '';
			window.history.replaceState( null, '', url.pathname + url.search );
		}
	}

	// Inline validation.
	var form = dialog.querySelector( 'form[data-bz-developers-popup-form]' );
	if ( ! form || ! form.checkValidity ) {
		return;
	}

	function labelText( field ) {
		var label = field.querySelector( '.bz-developers-popup-label' );
		return label ? label.textContent.replace( /[*?]/g, '' ).trim().toLowerCase().replace( /^your\s+/, '' ).replace( /buckzy/i, 'Buckzy' ) : '';
	}

	function messageFor( control, field ) {
		var v = control.validity;
		if ( v.valueMissing ) {
			return 'email' === control.type ? 'Please enter your email address.' : 'Please enter your ' + labelText( field ) + '.';
		}
		if ( v.typeMismatch && 'email' === control.type ) {
			return 'Please enter a valid email address, e.g. name@company.com.';
		}
		if ( v.tooLong ) {
			return 'Please shorten this text.';
		}
		return '';
	}

	function show( field, text ) {
		var slot = field.querySelector( '.bz-developers-popup-error' );
		var control = field.querySelector( 'input' );
		field.classList.toggle( 'has-error', !! text );
		if ( slot ) {
			slot.textContent = text;
			slot.hidden = ! text;
		}
		if ( control ) {
			if ( text ) {
				control.setAttribute( 'aria-invalid', 'true' );
			} else {
				control.removeAttribute( 'aria-invalid' );
			}
		}
	}

	function check( field ) {
		var control = field.querySelector( 'input' );
		if ( ! control ) {
			return true;
		}
		var text = messageFor( control, field );
		show( field, text );
		return ! text;
	}

	var fields = Array.prototype.slice.call( form.querySelectorAll( '.bz-developers-popup-field' ) );
	var sending = false;

	form.addEventListener( 'submit', function ( event ) {
		if ( sending ) {
			event.preventDefault();
			return;
		}
		var first = null;
		fields.forEach( function ( field ) {
			if ( ! check( field ) && ! first ) {
				first = field.querySelector( 'input' );
			}
		} );
		if ( first ) {
			event.preventDefault();
			first.focus();
			return;
		}
		sending = true; // Stop double submits.
		var button = form.querySelector( '[type="submit"]' );
		if ( button ) {
			button.setAttribute( 'aria-disabled', 'true' );
		}
	} );

	fields.forEach( function ( field ) {
		field.addEventListener( 'input', function () {
			if ( field.classList.contains( 'has-error' ) ) {
				check( field );
			}
		} );
	} );
}() );
