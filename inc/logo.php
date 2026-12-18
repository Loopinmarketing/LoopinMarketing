<?php
/**
 * The Loopin Marketing logo (header and footer): gold infinity mark, then
 * LOOPIN on top and MARKETING underneath in a gold bar of the same width.
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Logo link HTML. One place, so the header and footer always match.
 *
 * @return string
 */
function loopin_logo_html() {
	$letters = '';
	foreach ( str_split( 'MARKETING' ) as $letter ) {
		$letters .= '<span>' . $letter . '</span>';
	}

	return sprintf(
		'<a href="%1$s" aria-label="%2$s"><img class="loopin-logo__mark" src="%3$s" alt="" width="44" height="22"><span class="loopin-logo__text" aria-hidden="true"><strong class="loopin-logo__name">LOOPIN</strong><span class="loopin-logo__sub">%4$s</span></span></a>',
		esc_url( home_url( '/' ) ),
		esc_attr__( 'Loopin Marketing home', 'loopin' ),
		esc_url( get_theme_file_uri( 'assets/images/logo-mark.svg' ) ),
		$letters
	);
}
