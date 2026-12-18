<?php
/**
 * Creates the "Offer popup" reusable block (the first-visit 50% offer).
 *
 * Run on the server, from the WordPress folder:
 *   wp eval-file wp-content/themes/loopin/tools/create-offer-popup.php
 *
 * Skipped if it already exists, so the client's edits are never overwritten.
 *
 * @package Loopin
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( loopin_offer_block() ) {
	WP_CLI::success( 'The Offer popup already exists. Edit it in Patterns.' );
	return;
}

$loopin_content = '<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Launch Offer</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"loopin-promo__title"} -->
<h2 class="wp-block-heading loopin-promo__title"><em>50% OFF</em><br>your first month</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Start any Loopin Marketing service at half price for your first month. A limited-time offer for new clients.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Claim the Offer →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"loopin-promo__note"} -->
<p class="loopin-promo__note">Terms apply. Ask us for details.</p>
<!-- /wp:paragraph -->';

$loopin_id = wp_insert_post(
	wp_slash(
		array(
			'post_type'    => 'wp_block',
			'post_status'  => 'publish',
			'post_title'   => 'Offer popup',
			'post_content' => $loopin_content,
		)
	),
	true
);

if ( is_wp_error( $loopin_id ) ) {
	WP_CLI::error( $loopin_id->get_error_message() );
}
WP_CLI::success( "Offer popup created (ID {$loopin_id}). Edit it in Patterns; set it to Draft to switch the popup off." );
