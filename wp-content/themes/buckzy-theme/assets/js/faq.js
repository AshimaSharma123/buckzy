/*
 * FAQ page accordion (loaded only with the "FAQ page" template).
 *
 * Progressive enhancement: the questions and answers are plain blocks, so with
 * no JavaScript every answer is visible. This script turns each question
 * heading into a button (aria-expanded / aria-controls), each answer into a
 * labelled region, and opens/closes it. Interaction: every question toggles on
 * its own, so several can stay open. Keyboard: Enter / Space toggle (native
 * button); Arrow Up/Down, Home and End move between questions. A link to
 * #faq-... opens that question. The category list marks the category in view.
 * No dependencies.
 */
( function () {
	'use strict';

	var root = document.querySelector( '.bz-faq' );
	if ( ! root ) {
		return;
	}

	var items = root.querySelectorAll( '.bz-faq-item' );
	var buttons = [];

	function setOpen( item, open ) {
		var button = item.querySelector( '.bz-faq-item__btn' );
		var panel = item.querySelector( '.bz-faq-item__a' );
		if ( ! button || ! panel ) {
			return;
		}
		button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		panel.hidden = ! open;
		item.classList.toggle( 'is-open', open );
	}

	Array.prototype.forEach.call( items, function ( item, index ) {
		var heading = item.querySelector( '.bz-faq-item__q' );
		var panel = item.querySelector( '.bz-faq-item__a' );
		if ( ! heading || ! panel ) {
			return;
		}

		var base = item.id || 'faq-item-' + ( index + 1 );
		var button = document.createElement( 'button' );
		var label = document.createElement( 'span' );
		var icon = document.createElement( 'span' );

		button.type = 'button';
		button.className = 'bz-faq-item__btn';
		button.id = base + '-button';
		button.setAttribute( 'aria-controls', base + '-panel' );
		label.className = 'bz-faq-item__label';
		label.textContent = heading.textContent;
		icon.className = 'bz-faq-item__icon';
		icon.setAttribute( 'aria-hidden', 'true' );
		button.appendChild( label );
		button.appendChild( icon );

		heading.textContent = '';
		heading.appendChild( button );

		panel.id = base + '-panel';
		panel.setAttribute( 'role', 'region' );
		panel.setAttribute( 'aria-labelledby', button.id );

		buttons.push( button );
		setOpen( item, false );

		button.addEventListener( 'click', function () {
			setOpen( item, 'true' !== button.getAttribute( 'aria-expanded' ) );
		} );

		button.addEventListener( 'keydown', function ( event ) {
			var at = buttons.indexOf( button );
			var target = null;
			if ( 'ArrowDown' === event.key ) {
				target = buttons[ ( at + 1 ) % buttons.length ];
			} else if ( 'ArrowUp' === event.key ) {
				target = buttons[ ( at - 1 + buttons.length ) % buttons.length ];
			} else if ( 'Home' === event.key ) {
				target = buttons[ 0 ];
			} else if ( 'End' === event.key ) {
				target = buttons[ buttons.length - 1 ];
			}
			if ( target ) {
				event.preventDefault();
				target.focus();
			}
		} );
	} );

	root.classList.add( 'bz-faq--js' );

	// A link to a question (#faq-...) opens it.
	function openFromHash() {
		var id = window.location.hash.slice( 1 );
		if ( ! id ) {
			return;
		}
		var target = document.getElementById( id );
		if ( target && target.classList.contains( 'bz-faq-item' ) ) {
			setOpen( target, true );
			target.scrollIntoView();
		}
	}
	openFromHash();
	window.addEventListener( 'hashchange', openFromHash );

	// The category list names itself from its visible label.
	var nav = root.querySelector( '.bz-faq-nav' );
	var navLabel = root.querySelector( '.bz-faq-nav__label' );
	if ( nav && navLabel && navLabel.id ) {
		nav.setAttribute( 'aria-labelledby', navLabel.id );
	}

	// Mark the category being read.
	var links = root.querySelectorAll( '.bz-faq-nav__list a' );
	if ( links.length && 'IntersectionObserver' in window ) {
		var byId = {};
		Array.prototype.forEach.call( links, function ( link ) {
			byId[ link.getAttribute( 'href' ).slice( 1 ) ] = link;
		} );
		var observer = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting && byId[ entry.target.id ] ) {
						Array.prototype.forEach.call( links, function ( link ) {
							link.removeAttribute( 'aria-current' );
						} );
						byId[ entry.target.id ].setAttribute( 'aria-current', 'true' );
					}
				} );
			},
			{ rootMargin: '-20% 0px -70% 0px' }
		);
		root.querySelectorAll( '.bz-faq-cat' ).forEach( function ( cat ) {
			observer.observe( cat );
		} );
	}
} )();
