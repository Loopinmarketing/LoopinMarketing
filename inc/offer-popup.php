<?php
/**
 * First-visit offer popup.
 *
 * The popup text is a reusable block called "Offer popup"
 * (WordPress: Appearance -> Editor -> Patterns, or Patterns in the admin menu).
 * - Edit the block to change the offer text or button.
 * - Set it to Draft (or delete it) to switch the popup off.
 * Each visitor sees it once (remembered in their browser). It never shows on
 * the Contact page.
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The published "Offer popup" reusable block, if any.
 *
 * @return WP_Post|null
 */
function loopin_offer_block() {
	$blocks = get_posts(
		array(
			'post_type'      => 'wp_block',
			'post_status'    => 'publish',
			'title'          => 'Offer popup',
			'posts_per_page' => 1,
		)
	);
	return $blocks ? $blocks[0] : null;
}

/**
 * Print the popup (hidden) at the end of the page; the script decides when to show it.
 */
function loopin_render_offer_popup() {
	if ( is_admin() || is_page( 'contact' ) ) {
		return;
	}
	$block = loopin_offer_block();
	if ( ! $block || '' === trim( $block->post_content ) ) {
		return;
	}

	wp_enqueue_script(
		'loopin-offer',
		get_theme_file_uri( 'assets/js/offer.js' ),
		array(),
		LOOPIN_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
	?>
<div class="loopin-offer" id="loopin-offer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Special offer', 'loopin' ); ?>" data-version="<?php echo esc_attr( (string) strtotime( $block->post_modified_gmt ) ); ?>" hidden>
	<div class="loopin-offer__backdrop" data-offer-close></div>
	<div class="loopin-offer__box">
		<button type="button" class="loopin-offer__close" data-offer-close aria-label="<?php esc_attr_e( 'Close offer', 'loopin' ); ?>">&times;</button>
		<div class="loopin-offer__content">
			<?php echo do_blocks( $block->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput -- block content written by the site admin. ?>
		</div>
	</div>
</div>
	<?php
}
add_action( 'wp_footer', 'loopin_render_offer_popup' );
