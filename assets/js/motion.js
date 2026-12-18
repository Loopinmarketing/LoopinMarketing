/**
 * Site motion:
 * - Header tightens and darkens once the page is scrolled.
 * - Gold reading-progress bar on blog posts.
 * - Ripple on button clicks.
 * - Content fades up as it scrolls into view (anything already visible when
 *   the page opens is left alone, so there is no flicker).
 * Skipped for visitors who ask their device for reduced motion (except the
 * header state). If this script does not run, everything simply shows as normal.
 */
( function () {
	var root = document.documentElement;
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* ---------- Header state on scroll ---------- */
	var ticking = false;
	var progress = null;

	if ( ! reduce && document.body.classList.contains( 'single-post' ) ) {
		progress = document.createElement( 'div' );
		progress.className = 'loopin-progress';
		progress.setAttribute( 'aria-hidden', 'true' );
		document.body.appendChild( progress );
	}

	function onScroll() {
		ticking = false;
		var y = window.scrollY || window.pageYOffset;
		root.classList.toggle( 'loopin-scrolled', y > 24 );
		if ( progress ) {
			var max = document.documentElement.scrollHeight - window.innerHeight;
			progress.style.transform = 'scaleX(' + ( max > 0 ? Math.min( 1, y / max ) : 0 ) + ')';
		}
	}

	window.addEventListener(
		'scroll',
		function () {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( onScroll );
			}
		},
		{ passive: true }
	);
	onScroll();

	if ( reduce ) {
		return;
	}

	/* ---------- Click ripple on buttons ---------- */
	document.addEventListener( 'pointerdown', function ( event ) {
		var button = event.target.closest( '.wp-block-button__link, .loopin-form__submit' );
		if ( ! button ) {
			return;
		}
		var rect = button.getBoundingClientRect();
		var size = Math.max( rect.width, rect.height ) * 2;
		var ripple = document.createElement( 'span' );
		ripple.className = 'loopin-ripple';
		ripple.style.width = ripple.style.height = size + 'px';
		ripple.style.left = event.clientX - rect.left - size / 2 + 'px';
		ripple.style.top = event.clientY - rect.top - size / 2 + 'px';
		button.appendChild( ripple );
		window.setTimeout( function () {
			ripple.remove();
		}, 650 );
	} );

	/* ---------- Scroll reveal ---------- */
	if ( ! ( 'IntersectionObserver' in window ) ) {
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
		'.loopin-article__content > *',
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
		if ( el.closest( '.loopin-promo' ) || el.closest( '[data-reveal]' ) || el.closest( '.loopin-hero__inner, .loopin-page-intro__inner, .loopin-article__head' ) ) {
			return;
		}
		// Already on screen: leave it visible.
		if ( el.getBoundingClientRect().top < viewport * 0.92 ) {
			return;
		}
		// Stagger between siblings (max 0.36 s).
		var index = Array.prototype.indexOf.call( el.parentNode.children, el );
		el.style.transitionDelay = Math.min( index, 4 ) * 90 + 'ms';
		el.setAttribute( 'data-reveal', '' );
		observer.observe( el );
	} );
} )();
