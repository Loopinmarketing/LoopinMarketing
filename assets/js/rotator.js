/**
 * Rotating gold words in the Home hero heading.
 *
 * Markup (the first word is the real text, so Google and screen readers read it):
 *   <em class="loopin-rotator" data-words="Growing Businesses|Founders">Growing Businesses</em>
 *
 * Every 2 seconds the word slides up and out and the next slides up and in.
 * Off for visitors who ask their device for reduced motion.
 */
( function () {
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	Array.prototype.forEach.call( document.querySelectorAll( '.loopin-rotator[data-words]' ), function ( el ) {
		var words = el.getAttribute( 'data-words' ).split( '|' ).map( function ( w ) {
			return w.trim();
		} ).filter( Boolean );

		if ( reduce || words.length < 2 ) {
			return;
		}

		// One span per word; only the first is read aloud.
		el.textContent = '';
		var spans = words.map( function ( word, i ) {
			var span = document.createElement( 'span' );
			span.className = 'loopin-rotator__word' + ( 0 === i ? ' is-active' : '' );
			span.textContent = word;
			if ( i > 0 ) {
				span.setAttribute( 'aria-hidden', 'true' );
			}
			el.appendChild( span );
			return span;
		} );
		el.classList.add( 'is-ready' );

		var current = 0;

		function fitWidth() {
			el.style.width = spans[ current ].offsetWidth + 'px';
		}

		fitWidth();
		window.addEventListener( 'resize', fitWidth );

		window.setInterval( function () {
			var out = spans[ current ];
			current = ( current + 1 ) % spans.length;
			var next = spans[ current ];

			out.classList.remove( 'is-active' );
			out.classList.add( 'is-leaving' );
			next.classList.add( 'is-active' );
			fitWidth();

			window.setTimeout( function () {
				out.classList.remove( 'is-leaving' );
			}, 600 );
		}, 2000 );
	} );
} )();
