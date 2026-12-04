/**
 * Contact Us form: show validation messages next to the fields before the
 * form is sent (inc/contact.php always validates again on the server, and the
 * form works without this script). No libraries.
 *
 * On submit: checks required fields and the email format with the browser's
 * own constraint checks, writes the message into each field's message slot,
 * marks the field (aria-invalid) and moves focus to the first problem. A
 * field's message clears as soon as it is corrected.
 */
( function () {
	'use strict';

	var form = document.querySelector( 'form[data-bz-contact]' );
	if ( ! form || ! form.checkValidity ) {
		return;
	}

	// Our messages replace the browser's bubbles.
	form.setAttribute( 'novalidate', '' );

	function labelText( field ) {
		var label = field.querySelector( '.bz-contact-label' );
		return label ? label.textContent.replace( /[*?]/g, '' ).trim().toLowerCase() : '';
	}

	function messageFor( control, field ) {
		var v = control.validity;
		if ( 'radio' === control.type || 'SELECT' === control.tagName ) {
			return v.valueMissing ? 'Please choose an option.' : '';
		}
		if ( v.valueMissing ) {
			if ( 'email' === control.type ) {
				return 'Please enter your email address.';
			}
			if ( control.getAttribute( 'data-required-message' ) ) {
				return control.getAttribute( 'data-required-message' );
			}
			return 'Please enter your ' + labelText( field ) + '.';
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
		var slot = field.querySelector( '.bz-contact-error' );
		var controls = field.querySelectorAll( 'input, select, textarea' );
		field.classList.toggle( 'has-error', !! text );
		if ( slot ) {
			slot.textContent = text;
			slot.hidden = ! text;
		}
		Array.prototype.forEach.call( controls, function ( c ) {
			if ( text ) {
				c.setAttribute( 'aria-invalid', 'true' );
			} else {
				c.removeAttribute( 'aria-invalid' );
			}
		} );
	}

	function check( field ) {
		var control = field.querySelector( 'input, select, textarea' );
		if ( ! control ) {
			return true;
		}
		var text = messageFor( control, field );
		show( field, text );
		return ! text;
	}

	var fields = Array.prototype.slice.call( form.querySelectorAll( '.bz-contact-field' ) );

	form.addEventListener( 'submit', function ( event ) {
		var first = null;
		fields.forEach( function ( field ) {
			if ( ! check( field ) && ! first ) {
				first = field.querySelector( 'input, select, textarea' );
			}
		} );
		if ( first ) {
			event.preventDefault();
			first.focus();
			return;
		}
		// Stop double submits.
		var button = form.querySelector( '[type="submit"]' );
		if ( button ) {
			button.setAttribute( 'aria-disabled', 'true' );
			form.addEventListener( 'submit', function ( e ) {
				e.preventDefault();
			} );
		}
	} );

	// Re-check a field once the visitor changes it (only if it shows a message).
	fields.forEach( function ( field ) {
		field.addEventListener( 'input', function () {
			if ( field.classList.contains( 'has-error' ) ) {
				check( field );
			}
		} );
		field.addEventListener( 'change', function () {
			if ( field.classList.contains( 'has-error' ) ) {
				check( field );
			}
		} );
	} );

	// After a server round trip with a message, move focus to it.
	var notice = document.querySelector( '.bz-contact-notice' );
	if ( notice && window.location.hash === '#bz-contact' ) {
		notice.focus();
	}
}() );
