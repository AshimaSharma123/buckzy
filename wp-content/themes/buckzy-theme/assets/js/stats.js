/**
 * Statistics counter for the stats strip (.bz-stats, pattern buckzy/stats-strip),
 * on every page that has it (Home, Products, Industry Solutions, Blog, ...).
 * Enqueued site-wide in inc/enqueue.php; does nothing on pages without the strip.
 *
 * Counts from 0 to the value written in the block (e.g. "150+": the "+" and
 * any other prefix/suffix are kept exactly) when the strip scrolls into view;
 * once per page load. With prefers-reduced-motion, or without
 * IntersectionObserver, the final values are left untouched. The HTML always
 * contains the real values (SEO, no-JS). Moved from home.js (same behaviour).
 */
( function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function initCounters() {
		var strip = document.querySelector( '.bz-stats' );
		if ( ! strip || reduceMotion || ! ( 'IntersectionObserver' in window ) || ! window.requestAnimationFrame ) {
			return;
		}

		var DURATION = 1800;
		var counters = [];

		Array.prototype.forEach.call( strip.querySelectorAll( '.bz-stat__value' ), function ( el ) {
			var text = el.textContent;
			// Prefix, number (with optional thousands separators / decimals), suffix.
			var match = text.match( /^(\D*?)(\d[\d,]*(?:\.\d+)?)(.*)$/ );
			if ( ! match ) {
				return;
			}
			var raw = match[ 2 ];
			var decimals = raw.indexOf( '.' ) > -1 ? raw.split( '.' )[ 1 ].length : 0;
			counters.push( {
				el: el,
				text: text,
				prefix: match[ 1 ],
				suffix: match[ 3 ],
				target: parseFloat( raw.replace( /,/g, '' ) ),
				decimals: decimals,
				grouped: raw.indexOf( ',' ) > -1,
			} );
		} );
		if ( ! counters.length ) {
			return;
		}

		function format( c, value ) {
			var n = value.toFixed( c.decimals );
			if ( c.grouped ) {
				n = Number( n ).toLocaleString( 'en-US', { minimumFractionDigits: c.decimals, maximumFractionDigits: c.decimals } );
			}
			return c.prefix + n + c.suffix;
		}

		// Screen readers get the final value straight away; the moving digits are visual only.
		counters.forEach( function ( c ) {
			c.el.setAttribute( 'aria-label', c.text );
			c.el.textContent = format( c, 0 );
		} );

		function run() {
			var t0 = null;
			function frame( now ) {
				if ( null === t0 ) {
					t0 = now;
				}
				var p = Math.min( ( now - t0 ) / DURATION, 1 );
				var eased = 1 - Math.pow( 1 - p, 3 ); // easeOutCubic
				counters.forEach( function ( c ) {
					c.el.textContent = p < 1 ? format( c, c.target * eased ) : c.text; // Ends on the exact original text.
				} );
				if ( p < 1 ) {
					window.requestAnimationFrame( frame );
				} else {
					counters.forEach( function ( c ) {
						c.el.removeAttribute( 'aria-label' );
					} );
				}
			}
			window.requestAnimationFrame( frame );
		}

		var observer = new IntersectionObserver( function ( entries ) {
			if ( entries[ 0 ].isIntersecting ) {
				observer.disconnect(); // Once per page load.
				run();
			}
		}, { threshold: 0.35 } );
		observer.observe( strip );
	}

	initCounters();
}() );
