<?php
/**
 * The Loopin Marketing logo (header and footer), matching the brand artwork:
 * gold infinity mark, then LOOPIN with a smaller, spaced-out MARKETING centred
 * underneath. A soft light keeps flowing around the infinity loop.
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Logo link HTML. One place, so the header and footer always match.
 *
 * @param string $id_suffix Makes the gradient id unique when the logo appears twice on a page.
 * @return string
 */
function loopin_logo_html( $id_suffix = 'h' ) {
	$grad = 'loopin-gold-' . sanitize_key( $id_suffix );
	$loop = 'M32 16C38 8 45 5.5 51.5 6.5C59.5 8 61.5 18 56 23.5C50.5 28.5 40.5 26 32 16C23.5 6 13.5 3.5 8 8.5C2.5 14 4.5 24 12.5 25.5C19 26.5 26 24 32 16Z';

	$mark = '<svg class="loopin-logo__mark" viewBox="0 0 64 32" width="44" height="22" aria-hidden="true" focusable="false">'
		. '<defs><linearGradient id="' . $grad . '" x1="0" y1="0" x2="1" y2="1">'
		. '<stop offset="0" stop-color="#FFE45C"/><stop offset="0.5" stop-color="#F5C518"/><stop offset="1" stop-color="#E0A100"/>'
		. '</linearGradient></defs>'
		. '<path class="loopin-logo__loop" d="' . $loop . '" fill="none" stroke="url(#' . $grad . ')" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>'
		. '<path class="loopin-logo__glow" d="' . $loop . '" pathLength="100" fill="none" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>'
		. '</svg>';

	return sprintf(
		'<a href="%1$s" aria-label="%2$s">%3$s<span class="loopin-logo__text" aria-hidden="true"><strong class="loopin-logo__name">LOOPIN</strong><span class="loopin-logo__sub">MARKETING</span></span></a>',
		esc_url( home_url( '/' ) ),
		esc_attr__( 'Loopin Marketing home', 'loopin' ),
		$mark
	);
}
