<?php
/**
 * Creates the "Offer popup" reusable block (the first-visit 50% offer).
 *
 * Run on the server, from the WordPress folder:
 *   wp eval-file wp-content/themes/loopin/tools/create-offer-popup.php
 *
 * Skipped if it already exists, so the client's edits are never overwritten.
 * Add the word force to replace the existing popup text:
 *   wp eval-file wp-content/themes/loopin/tools/create-offer-popup.php force
 *
 * @package Loopin
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$loopin_content = '<!-- wp:heading {"className":"loopin-promo__title"} -->
<h2 class="wp-block-heading loopin-promo__title"><em>50% Off</em> Your New Website</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>New to Loopin? Get 50% off website development on your first project with us.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Claim My 50% Off →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"loopin-promo__note"} -->
<p class="loopin-promo__note">First-time clients only. Applies to website development only. Excludes hosting, domains and advertising spend. Terms and Conditions apply.</p>
<!-- /wp:paragraph -->';

$loopin_existing = loopin_offer_block();
if ( $loopin_existing ) {
	if ( ! in_array( 'force', (array) ( $args ?? array() ), true ) ) {
		WP_CLI::success( 'The Offer popup already exists. Edit it in Patterns, or add "force" to replace its text.' );
		return;
	}
	wp_update_post(
		wp_slash(
			array(
				'ID'           => $loopin_existing->ID,
				'post_content' => $loopin_content,
			)
		)
	);
	WP_CLI::success( "Offer popup text replaced (ID {$loopin_existing->ID})." );
	return;
}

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
