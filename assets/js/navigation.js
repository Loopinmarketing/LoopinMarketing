/**
 * Highlight the menu link for the page you are on (gold), like the design.
 * Blog posts highlight "Blogs"; service pages highlight "Services".
 */
( function () {
	var here = window.location.pathname.replace( /\/?$/, '/' );
	var links = document.querySelectorAll( '.loopin-nav a.wp-block-navigation-item__content' );

	links.forEach( function ( link ) {
		if ( link.closest( '.loopin-nav__cta' ) ) {
			return;
		}
		var path = new URL( link.href, window.location.origin ).pathname.replace( /\/?$/, '/' );
		var isHome = path === '/';
		var match = isHome ? here === '/' : here.indexOf( path ) === 0;

		if ( match ) {
			link.setAttribute( 'aria-current', 'page' );
		}
	} );
} )();
