/**
 * First-visit offer popup: shows once per visitor, 6 seconds after the page
 * loads, or earlier on a computer when the mouse leaves the top of the window
 * (exit intent). On phones it is a slim banner at the bottom instead of a
 * full-screen popup, so it never covers the page.
 * Closes with the X, "No thanks", a click outside, the Esc key, or any link in it.
 * When the offer text is changed in WordPress, visitors see the new offer once.
 */
( function () {
	var popup = document.getElementById( 'loopin-promo' );
	if ( ! popup ) {
		return;
	}

	var key = 'loopinOfferSeen';
	var version = popup.getAttribute( 'data-version' ) || '1';
	var lastFocus = null;
	var opened = false;
	var isBanner = window.matchMedia && window.matchMedia( '(max-width: 599px)' ).matches;
	var root = document.documentElement;

	try {
		if ( window.localStorage.getItem( key ) === version ) {
			return;
		}
	} catch ( e ) {
		return; // Private mode or storage blocked: never nag.
	}

	function close() {
		popup.classList.remove( 'is-open' );
		root.classList.remove( 'loopin-promo-open', 'loopin-promo-banner' );
		document.removeEventListener( 'keydown', onKey );
		window.setTimeout( function () {
			popup.hidden = true;
		}, 250 );
		if ( ! isBanner && lastFocus && lastFocus.focus ) {
			lastFocus.focus();
		}
	}

	function onKey( event ) {
		if ( event.key === 'Escape' ) {
			close();
			return;
		}
		// Keep keyboard focus inside the popup (not the banner: the page stays usable).
		if ( event.key === 'Tab' && ! isBanner ) {
			var items = popup.querySelectorAll( 'a[href], button' );
			var first = items[ 0 ];
			var last = items[ items.length - 1 ];
			if ( event.shiftKey && document.activeElement === first ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && document.activeElement === last ) {
				event.preventDefault();
				first.focus();
			}
		}
	}

	function open() {
		if ( opened ) {
			return;
		}
		opened = true;
		document.removeEventListener( 'mouseout', onExitIntent );
		lastFocus = document.activeElement;
		popup.hidden = false;

		if ( isBanner ) {
			popup.classList.add( 'is-banner' );
			popup.setAttribute( 'aria-modal', 'false' );
			root.classList.add( 'loopin-promo-banner' );
		} else {
			root.classList.add( 'loopin-promo-open' );
		}

		// Next frame, so the fade-in animation runs.
		window.requestAnimationFrame( function () {
			popup.classList.add( 'is-open' );
		} );
		document.addEventListener( 'keydown', onKey );
		if ( ! isBanner ) {
			var closeButton = popup.querySelector( '.loopin-promo__close' );
			if ( closeButton ) {
				closeButton.focus();
			}
		}
		try {
			window.localStorage.setItem( key, version );
		} catch ( e ) {}
	}

	// Mouse leaves through the top of the window (towards the tabs or address bar).
	function onExitIntent( event ) {
		if ( ! event.relatedTarget && event.clientY <= 0 ) {
			open();
		}
	}

	popup.addEventListener( 'click', function ( event ) {
		if ( event.target.closest( '[data-offer-close]' ) || event.target.closest( 'a' ) ) {
			close();
		}
	} );

	if ( ! isBanner ) {
		document.addEventListener( 'mouseout', onExitIntent );
	}
	window.setTimeout( open, 6000 );
} )();
