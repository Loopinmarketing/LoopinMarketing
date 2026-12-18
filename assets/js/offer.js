/**
 * First-visit offer popup: shows once per visitor, a few seconds after the
 * page loads. Closes with the X, a click outside, the Esc key, or any link in it.
 * When the offer text is changed in WordPress, visitors see the new offer once.
 */
( function () {
	var popup = document.getElementById( 'loopin-offer' );
	if ( ! popup ) {
		return;
	}

	var key = 'loopinOfferSeen';
	var version = popup.getAttribute( 'data-version' ) || '1';
	var lastFocus = null;

	try {
		if ( window.localStorage.getItem( key ) === version ) {
			return;
		}
	} catch ( e ) {
		return; // Private mode or storage blocked: never nag.
	}

	function close() {
		popup.classList.remove( 'is-open' );
		document.documentElement.classList.remove( 'loopin-offer-open' );
		document.removeEventListener( 'keydown', onKey );
		window.setTimeout( function () {
			popup.hidden = true;
		}, 250 );
		if ( lastFocus && lastFocus.focus ) {
			lastFocus.focus();
		}
	}

	function onKey( event ) {
		if ( event.key === 'Escape' ) {
			close();
			return;
		}
		// Keep keyboard focus inside the popup.
		if ( event.key === 'Tab' ) {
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
		lastFocus = document.activeElement;
		popup.hidden = false;
		document.documentElement.classList.add( 'loopin-offer-open' );
		// Next frame, so the fade-in animation runs.
		window.requestAnimationFrame( function () {
			popup.classList.add( 'is-open' );
		} );
		document.addEventListener( 'keydown', onKey );
		var closeButton = popup.querySelector( '.loopin-offer__close' );
		if ( closeButton ) {
			closeButton.focus();
		}
		try {
			window.localStorage.setItem( key, version );
		} catch ( e ) {}
	}

	popup.addEventListener( 'click', function ( event ) {
		if ( event.target.closest( '[data-offer-close]' ) || event.target.closest( 'a' ) ) {
			close();
		}
	} );

	window.setTimeout( open, 2500 );
} )();
