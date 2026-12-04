/**
 * Product detail pages: capability carousel (enqueued with the "Product detail
 * page" template only, inc/product-detail.php). No libraries.
 *
 * The cards sit in a horizontally scrolling row (swipe or trackpad works
 * without this script). The two arrow squares become buttons: previous / next
 * scroll one card; each arrow is disabled at its end of the row. With
 * prefers-reduced-motion the row jumps instead of gliding.
 */
( function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function init( carousel, index ) {
		var track = carousel.querySelector( '.bz-pd-carousel__track' );
		var prev = carousel.querySelector( '.bz-pd-carousel__arrow--prev' );
		var next = carousel.querySelector( '.bz-pd-carousel__arrow--next' );
		if ( ! track || ! prev || ! next ) {
			return;
		}
		track.id = track.id || 'bz-pd-carousel-' + index;
		track.setAttribute( 'role', 'region' );
		track.setAttribute( 'aria-label', 'Advanced payment capabilities' );
		track.setAttribute( 'tabindex', '0' );

		[ [ prev, 'Previous card', -1 ], [ next, 'Next card', 1 ] ].forEach( function ( item ) {
			var arrow = item[ 0 ];
			arrow.setAttribute( 'role', 'button' );
			arrow.setAttribute( 'tabindex', '0' );
			arrow.setAttribute( 'aria-label', item[ 1 ] );
			arrow.setAttribute( 'aria-controls', track.id );

			function go() {
				if ( arrow.classList.contains( 'is-disabled' ) ) {
					return;
				}
				var card = track.firstElementChild;
				var gap = parseFloat( window.getComputedStyle( track ).columnGap ) || 0;
				var step = card ? card.getBoundingClientRect().width + gap : track.clientWidth;
				track.scrollBy( { left: item[ 2 ] * step, behavior: reduceMotion ? 'auto' : 'smooth' } );
			}
			arrow.addEventListener( 'click', go );
			arrow.addEventListener( 'keydown', function ( event ) {
				if ( 'Enter' === event.key || ' ' === event.key ) {
					event.preventDefault();
					go();
				}
			} );
		} );

		function update() {
			var max = track.scrollWidth - track.clientWidth - 2;
			var atStart = track.scrollLeft <= 2;
			var atEnd = track.scrollLeft >= max;
			[ [ prev, atStart ], [ next, atEnd || max <= 0 ] ].forEach( function ( pair ) {
				pair[ 0 ].classList.toggle( 'is-disabled', pair[ 1 ] );
				pair[ 0 ].setAttribute( 'aria-disabled', pair[ 1 ] ? 'true' : 'false' );
				pair[ 0 ].setAttribute( 'tabindex', pair[ 1 ] ? '-1' : '0' );
			} );
		}
		track.addEventListener( 'scroll', update, { passive: true } );
		window.addEventListener( 'resize', update );
		update();
	}

	function start() {
		Array.prototype.forEach.call( document.querySelectorAll( '.bz-pd-carousel' ), init );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
}() );
