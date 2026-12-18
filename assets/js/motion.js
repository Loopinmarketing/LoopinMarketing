/**
 * Minimal motion: content fades up gently as it scrolls into view.
 * - Anything already visible when the page opens is left alone (no flicker).
 * - Skipped entirely for visitors who ask their device for reduced motion.
 * - If this script does not run, everything simply shows as normal.
 */
( function () {
	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	if ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	var selectors = [
		'.loopin-section .alignwide > *:not(.loopin-services__list):not(.wp-block-query):not(.loopin-service-list)',
		'.loopin-service-row',
		'.loopin-services__row',
		'.loopin-why__item',
		'.loopin-steps__item',
		'.loopin-benefits__item',
		'.loopin-checklist li',
		'.loopin-post-grid > .wp-block-post',
		'.loopin-footer__columns > .wp-block-column',
	];

	var items = Array.prototype.slice.call( document.querySelectorAll( selectors.join( ',' ) ) );
	var viewport = window.innerHeight || document.documentElement.clientHeight;

	var observer = new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-revealed' );
					observer.unobserve( entry.target );
				}
			} );
		},
		{ rootMargin: '0px 0px -8% 0px', threshold: 0.08 }
	);

	items.forEach( function ( el ) {
		if ( el.closest( '.loopin-offer' ) || el.closest( '[data-reveal]' ) ) {
			return;
		}
		// Already on screen: leave it visible.
		if ( el.getBoundingClientRect().top < viewport * 0.92 ) {
			return;
		}
		// Small stagger between siblings (max 0.3 s).
		var index = Array.prototype.indexOf.call( el.parentNode.children, el );
		el.style.transitionDelay = Math.min( index, 5 ) * 60 + 'ms';
		el.setAttribute( 'data-reveal', '' );
		observer.observe( el );
	} );
} )();
