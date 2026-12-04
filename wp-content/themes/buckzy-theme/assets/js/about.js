/**
 * About Us page: leadership team slider (enqueued on the About Us template only,
 * inc/enqueue.php). No libraries.
 *
 * The cards come from the "buckzy/team-members" block (Team Members in the
 * dashboard). The two arrows next to the heading become buttons: next / previous
 * move the row by one card and loop around, so they always work, also when every
 * card fits on screen. Swipe left / right on touch screens. Arrows are disabled
 * when there is only one member. With prefers-reduced-motion the row moves
 * without animation. Without JavaScript the cards simply wrap onto rows.
 */
( function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var DURATION = 450;

	function initSlider( section ) {
		var viewport = section.querySelector( '.bz-about-leaders__viewport' );
		var track = viewport && viewport.querySelector( '.bz-about-leaders__grid' );
		var prev = section.querySelector( '.bz-about-arrow--prev' );
		var next = section.querySelector( '.bz-about-arrow--next' );
		if ( ! track || ! prev || ! next ) {
			return;
		}

		var busy = false;
		var count = track.children.length;

		track.id = track.id || 'bz-leaders-track';
		viewport.setAttribute( 'role', 'region' );
		viewport.setAttribute( 'aria-roledescription', 'carousel' );
		viewport.setAttribute( 'aria-label', 'Leadership team' );
		section.classList.add( 'has-slider' );

		[ [ prev, 'Previous team member' ], [ next, 'Next team member' ] ].forEach( function ( pair ) {
			var arrow = pair[ 0 ];
			arrow.setAttribute( 'role', 'button' );
			arrow.setAttribute( 'tabindex', '0' );
			arrow.setAttribute( 'aria-label', pair[ 1 ] );
			arrow.setAttribute( 'aria-controls', track.id );
		} );

		function setDisabled( disabled ) {
			[ prev, next ].forEach( function ( arrow ) {
				arrow.classList.toggle( 'is-disabled', disabled );
				arrow.setAttribute( 'aria-disabled', disabled ? 'true' : 'false' );
				arrow.setAttribute( 'tabindex', disabled ? '-1' : '0' );
			} );
		}
		setDisabled( count < 2 );

		function step() {
			var first = track.children[ 0 ];
			var gap = parseFloat( window.getComputedStyle( track ).columnGap ) || 0;
			return first ? first.getBoundingClientRect().width + gap : 0;
		}

		function finish( callback ) {
			if ( reduceMotion ) {
				callback();
				return;
			}
			var done = false;
			function end() {
				if ( done ) {
					return;
				}
				done = true;
				track.removeEventListener( 'transitionend', end );
				callback();
			}
			track.addEventListener( 'transitionend', end );
			window.setTimeout( end, DURATION + 100 ); // Fallback if transitionend does not fire.
		}

		function animateTo( offset ) {
			track.style.transition = reduceMotion ? 'none' : 'transform ' + DURATION + 'ms ease';
			track.style.transform = offset ? 'translateX(' + offset + 'px)' : '';
		}

		function reset() {
			track.style.transition = 'none';
			track.style.transform = '';
		}

		function goNext() {
			if ( busy || count < 2 ) {
				return;
			}
			busy = true;
			animateTo( -step() );
			finish( function () {
				reset();
				track.appendChild( track.children[ 0 ] );
				busy = false;
			} );
		}

		function goPrev() {
			if ( busy || count < 2 ) {
				return;
			}
			busy = true;
			var distance = step();
			track.style.transition = 'none';
			track.insertBefore( track.children[ count - 1 ], track.children[ 0 ] );
			track.style.transform = 'translateX(' + -distance + 'px)';
			void track.offsetWidth; // Apply the start position before animating.
			animateTo( 0 );
			finish( function () {
				reset();
				busy = false;
			} );
		}

		function bind( arrow, action ) {
			arrow.addEventListener( 'click', function () {
				if ( ! arrow.classList.contains( 'is-disabled' ) ) {
					action();
				}
			} );
			arrow.addEventListener( 'keydown', function ( event ) {
				if ( 'Enter' === event.key || ' ' === event.key ) {
					event.preventDefault();
					if ( ! arrow.classList.contains( 'is-disabled' ) ) {
						action();
					}
				}
			} );
		}
		bind( prev, goPrev );
		bind( next, goNext );

		// Swipe (touch and pen). Vertical scrolling stays with the browser (touch-action: pan-y).
		var startX = null;
		var startY = null;
		viewport.addEventListener( 'pointerdown', function ( event ) {
			if ( 'mouse' === event.pointerType ) {
				return;
			}
			startX = event.clientX;
			startY = event.clientY;
		} );
		viewport.addEventListener( 'pointerup', function ( event ) {
			if ( null === startX ) {
				return;
			}
			var dx = event.clientX - startX;
			var dy = event.clientY - startY;
			startX = null;
			if ( Math.abs( dx ) > 40 && Math.abs( dx ) > Math.abs( dy ) ) {
				( dx < 0 ? goNext : goPrev )();
			}
		} );
		viewport.addEventListener( 'pointercancel', function () {
			startX = null;
		} );
	}

	function init() {
		Array.prototype.forEach.call( document.querySelectorAll( '.bz-about-leaders' ), initSlider );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
