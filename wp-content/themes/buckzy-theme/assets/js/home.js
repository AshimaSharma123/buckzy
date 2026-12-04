/**
 * Homepage behaviour (front page only, enqueued in inc/enqueue.php). No libraries.
 *
 * 1. Hero slider (.bz-hero-slider). Each .bz-hero-slide is a whole slide: its
 *    own eyebrow, heading, CTA button and image (.bz-hero__media), so every
 *    control changes text and image together. The two hero arrow chips become
 *    real buttons; Left / Right arrow keys work while focus is in the slider;
 *    swipe left / right on touch screens. Slides move horizontally: going
 *    forward the old slide leaves to the left and the new one enters from the
 *    right (backward is the mirror); text and image move together (CSS in
 *    home.css, state classes set here). Autoplay every 7s (DELAY), restarted by
 *    any manual change, paused on hover / keyboard focus inside the hero, while
 *    the hero is off screen and while the tab is hidden. With
 *    prefers-reduced-motion: no autoplay and no movement (instant change).
 *    Without JavaScript only slide 1 shows.
 *
 * The statistics counter moved to assets/js/stats.js (all pages with the stats strip).
 */
( function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* ------------------------------------------------------------------ *
	 * 1. Hero slider
	 * ------------------------------------------------------------------ */
	function initSlider( hero ) {
		var frame = hero.querySelector( '.bz-hero-slider' );
		if ( ! frame ) {
			return;
		}
		var slides = Array.prototype.filter.call( frame.children, function ( el ) {
			return el.classList.contains( 'bz-hero-slide' );
		} );
		if ( slides.length < 2 ) {
			return;
		}

		var DELAY = 7000;
		var current = 0;
		var timer = null;
		var paused = false; // Hover or focus inside the hero.
		var inView = true;
		var ready = false; // True after the first show(): later changes animate.

		frame.id = frame.id || 'bz-hero-slider';
		frame.setAttribute( 'role', 'region' );
		frame.setAttribute( 'aria-roledescription', 'carousel' );
		frame.setAttribute( 'aria-label', 'Highlights' );

		var status = document.createElement( 'p' );
		status.className = 'screen-reader-text';
		status.setAttribute( 'aria-live', 'polite' );
		frame.appendChild( status );

		slides.forEach( function ( slide, i ) {
			slide.setAttribute( 'role', 'group' );
			slide.setAttribute( 'aria-roledescription', 'slide' );
			slide.setAttribute( 'aria-label', ( i + 1 ) + ' of ' + slides.length );
		} );

		// dir: 1 = forward (new slide enters from the right), -1 = backward.
		function show( index, announce, dir ) {
			var previous = current;
			current = ( index + slides.length ) % slides.length;
			var moving = ready && previous !== current;
			if ( moving ) {
				// Park the incoming slide on its starting side without animating.
				var incoming = slides[ current ];
				incoming.classList.add( 'is-snap' );
				incoming.classList.toggle( 'is-before', dir < 0 );
				void frame.offsetWidth; // Flush styles so the snap is not animated.
				incoming.classList.remove( 'is-snap' );
				// Outgoing slide leaves in the direction of travel (left when going forward).
				slides[ previous ].classList.toggle( 'is-before', dir > 0 );
			}
			slides.forEach( function ( slide, i ) {
				var active = i === current;
				slide.classList.toggle( 'is-active', active );
				if ( active ) {
					slide.removeAttribute( 'aria-hidden' );
					slide.inert = false;
				} else {
					slide.setAttribute( 'aria-hidden', 'true' );
					slide.inert = true; // Hidden slides' buttons are not focusable.
				}
			} );
			frame.setAttribute( 'data-active-slide', String( current + 1 ) );
			if ( announce ) {
				var title = slides[ current ].querySelector( '.bz-hero__title' );
				status.textContent = 'Slide ' + ( current + 1 ) + ' of ' + slides.length +
					( title ? ': ' + title.textContent.replace( /\s+/g, ' ' ).trim() : '' );
			}
		}

		function go( step ) {
			show( current + step, true, step );
			start(); // Restart the interval after manual navigation.
		}

		function visible() {
			return frame.offsetParent !== null;
		}

		function stop() {
			window.clearInterval( timer );
			timer = null;
		}

		function start() {
			stop();
			if ( reduceMotion || paused || ! inView || document.hidden || ! visible() ) {
				return;
			}
			timer = window.setInterval( function () {
				show( current + 1, false, 1 );
			}, DELAY );
		}

		// Arrow chips: replace the decorative block groups with buttons (same classes, same look).
		var labels = { prev: 'Previous slide', next: 'Next slide' };
		[ 'prev', 'next' ].forEach( function ( dir ) {
			var chip = hero.querySelector( '.bz-hero__chips .bz-chip--' + dir );
			if ( ! chip ) {
				return;
			}
			var button = document.createElement( 'button' );
			button.type = 'button';
			button.className = chip.className + ' bz-chip--button';
			button.setAttribute( 'aria-label', labels[ dir ] );
			button.setAttribute( 'aria-controls', frame.id );
			chip.parentNode.replaceChild( button, chip );
			button.addEventListener( 'click', function () {
				go( 'prev' === dir ? -1 : 1 );
			} );
		} );

		// Keyboard: Left / Right arrows while focus is inside the slider.
		frame.addEventListener( 'keydown', function ( event ) {
			if ( event.altKey || event.ctrlKey || event.metaKey ) {
				return;
			}
			if ( 'ArrowLeft' === event.key || 'ArrowRight' === event.key ) {
				event.preventDefault();
				go( 'ArrowLeft' === event.key ? -1 : 1 );
			}
		} );

		// Pause on hover and while keyboard focus is inside the hero (restarts the 7s timer on resume).
		var canHover = window.matchMedia && window.matchMedia( '(hover: hover)' ).matches;
		hero.addEventListener( 'mouseenter', function () {
			if ( ! canHover ) {
				return; // Touch taps emit mouseenter without a mouseleave.
			}
			paused = true;
			stop();
		} );
		// Only keyboard focus pauses autoplay: after a mouse click the arrow
		// button keeps focus, which must not stop the slider for good.
		function keyboardFocusInside() {
			var el = document.activeElement;
			return !! el && hero.contains( el ) && el.matches( ':focus-visible' );
		}
		hero.addEventListener( 'mouseleave', function () {
			paused = keyboardFocusInside();
			start();
		} );
		hero.addEventListener( 'focusin', function () {
			if ( keyboardFocusInside() ) {
				paused = true;
				stop();
			}
		} );
		hero.addEventListener( 'focusout', function ( event ) {
			if ( ! hero.contains( event.relatedTarget ) ) {
				paused = hero.matches( ':hover' );
				start();
			}
		} );

		document.addEventListener( 'visibilitychange', start );
		window.addEventListener( 'resize', function () {
			if ( ! timer ) {
				start();
			} else if ( ! visible() ) {
				stop();
			}
		} );

		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entries ) {
				inView = entries[ 0 ].isIntersecting;
				start();
			} ).observe( hero );
		}

		// Swipe (touch screens): horizontal moves of 40px or more change the slide.
		var startX = null;
		var startY = null;
		frame.addEventListener( 'touchstart', function ( event ) {
			startX = event.touches[ 0 ].clientX;
			startY = event.touches[ 0 ].clientY;
		}, { passive: true } );
		frame.addEventListener( 'touchend', function ( event ) {
			if ( null === startX ) {
				return;
			}
			var dx = event.changedTouches[ 0 ].clientX - startX;
			var dy = event.changedTouches[ 0 ].clientY - startY;
			startX = null;
			if ( Math.abs( dx ) >= 40 && Math.abs( dx ) > Math.abs( dy ) ) {
				go( dx < 0 ? 1 : -1 );
			}
		}, { passive: true } );

		// Mark the first slide active and the slider ready in the same task,
		// so slide 1 does not animate in on page load.
		show( 0, false, 1 );
		frame.classList.add( 'is-ready' );
		ready = true;
		start();
	}

	var hero = document.querySelector( '.bz-hero' );
	if ( hero ) {
		initSlider( hero );
	}
}() );
