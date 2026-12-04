/**
 * Global Accounts page: the Virtual IBAN field's copy button copies the field's
 * value to the clipboard (Clipboard API, with a select + execCommand fallback)
 * and announces "Copied" to screen readers. Clicking the field selects its text.
 */
( function () {
	'use strict';

	document.querySelectorAll( '[data-bz-copy]' ).forEach( function ( box ) {
		var input = box.querySelector( 'input' );
		var button = box.querySelector( 'button' );
		var status = box.querySelector( '[role="status"]' );
		var timer = null;
		if ( ! input || ! button ) {
			return;
		}

		function done( ok ) {
			box.classList.toggle( 'is-copied', ok );
			button.setAttribute( 'data-label', ok ? 'Copied!' : 'Copy failed' );
			input.select(); // Show what was copied.
			if ( status ) {
				status.textContent = ok ? 'Copied' : 'Copy failed';
			}
			window.clearTimeout( timer );
			timer = window.setTimeout( function () {
				box.classList.remove( 'is-copied' );
				button.removeAttribute( 'data-label' );
				if ( status ) {
					status.textContent = '';
				}
			}, 1800 );
		}

		function fallback() {
			input.focus();
			input.select();
			var ok = false;
			try {
				ok = document.execCommand( 'copy' );
			} catch ( e ) {
				ok = false;
			}
			done( ok );
		}

		input.addEventListener( 'focus', function () {
			input.select();
		} );
		button.addEventListener( 'click', function () {
			if ( navigator.clipboard && window.isSecureContext ) {
				navigator.clipboard.writeText( input.value ).then( function () {
					done( true );
				}, fallback );
			} else {
				fallback();
			}
		} );
	} );
}() );
