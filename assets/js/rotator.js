/**
 * Rotating gold words in a heading, with a gold squiggle drawn underneath.
 *
 * Markup (the first word is the real text, so Google and screen readers read it):
 *   <em class="loopin-rotator" data-words="Growing Businesses|Real Estate Brands">Growing Businesses</em>
 *
 * Every 2.6 seconds the word slides up and out and the next slides up and in.
 * Off for visitors who ask their device for reduced motion.
 */
( function () {
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var svgNS = 'http://www.w3.org/2000/svg';

	Array.prototype.forEach.call( document.querySelectorAll( '.loopin-rotator[data-words]' ), function ( el ) {
		var words = el.getAttribute( 'data-words' ).split( '|' ).map( function ( w ) {
			return w.trim();
		} ).filter( Boolean );

		// Squiggle underline (drawn again each time the word changes).
		var svg = document.createElementNS( svgNS, 'svg' );
		svg.setAttribute( 'class', 'loopin-rotator__line' );
		svg.setAttribute( 'viewBox', '0 0 200 14' );
		svg.setAttribute( 'preserveAspectRatio', 'none' );
		svg.setAttribute( 'aria-hidden', 'true' );
		var path = document.createElementNS( svgNS, 'path' );
		path.setAttribute( 'pathLength', '1' );
		path.setAttribute( 'd', 'M2 9 C 22 3, 38 3, 52 8 S 82 13, 100 8 S 132 3, 150 8 S 182 13, 198 6' );
		svg.appendChild( path );

		if ( reduce || words.length < 2 ) {
			el.appendChild( svg );
			el.classList.add( 'is-ready' );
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
		el.appendChild( svg );
		el.classList.add( 'is-ready' );

		var current = 0;

		function fitWidth() {
			el.style.width = spans[ current ].offsetWidth + 'px';
		}

		function redraw() {
			el.classList.remove( 'is-drawn' );
			void svg.getBoundingClientRect(); // restart the draw animation
			el.classList.add( 'is-drawn' );
		}

		fitWidth();
		redraw();
		window.addEventListener( 'resize', fitWidth );

		window.setInterval( function () {
			var out = spans[ current ];
			current = ( current + 1 ) % spans.length;
			var next = spans[ current ];

			out.classList.remove( 'is-active' );
			out.classList.add( 'is-leaving' );
			next.classList.add( 'is-active' );
			fitWidth();
			redraw();

			window.setTimeout( function () {
				out.classList.remove( 'is-leaving' );
			}, 600 );
		}, 2600 );
	} );
} )();
