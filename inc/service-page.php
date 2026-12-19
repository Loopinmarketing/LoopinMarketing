<?php
/**
 * Builds the starting block content of one service page.
 * The result is saved into the page once, so the client edits ordinary blocks.
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Block markup for a service page.
 *
 * @param string $slug   Service slug, e.g. "seo".
 * @param int    $number Position in the services list (1-10).
 * @return string
 */
function loopin_service_page_content( $slug, $number ) {
	$service = loopin_services()[ $slug ];
	$detail  = loopin_service_details()[ $slug ];
	$e       = 'esc_html';
	$contact = esc_url( home_url( '/contact/' ) );
	$all     = esc_url( home_url( '/services/' ) );

	// Optional per-service text (falls back to the original layout).
	$title          = isset( $detail['title'] ) ? $detail['title'] : $service['name'];
	$approach_title = isset( $detail['approach_title'] ) ? $detail['approach_title'] : array( 'Three Steps, ', 'No Noise' );
	$cta            = isset( $detail['cta'] ) ? $detail['cta'] : array(
		'heading' => array( 'Ready to start with ', $service['name'], '?' ),
		'lead'    => '',
		'text'    => 'Tell us about your goals. We reply within one business day with a clear, practical plan.',
	);

	ob_start();
	?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-page-intro loopin-service-intro","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-page-intro loopin-service-intro"><!-- wp:group {"align":"wide","className":"loopin-page-intro__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-page-intro__inner"><!-- wp:paragraph {"className":"loopin-back"} -->
<p class="loopin-back"><a href="<?php echo $all; // phpcs:ignore WordPress.Security.EscapeOutput ?>">← All Services</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Service <?php echo $e( sprintf( '%02d', $number ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo $e( $title ); ?></h1>
<!-- /wp:heading -->

<?php foreach ( (array) $detail['intro'] as $intro_i => $intro_text ) : ?><?php echo $intro_i ? "\n\n" : ''; ?><!-- wp:paragraph {"className":"loopin-page-intro__text"} -->
<p class="loopin-page-intro__text"><?php echo $e( $intro_text ); ?></p>
<!-- /wp:paragraph --><?php endforeach; ?>

<!-- wp:buttons {"className":"loopin-service-intro__actions"} -->
<div class="wp-block-buttons loopin-service-intro__actions"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo $contact; // phpcs:ignore WordPress.Security.EscapeOutput ?>">Let’s Talk →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"loopin-section loopin-offer","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-offer"><!-- wp:columns {"align":"wide","className":"loopin-offer__columns"} -->
<div class="wp-block-columns alignwide loopin-offer__columns"><!-- wp:column {"width":"34%"} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">What’s Included</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">What We <em>Offer</em></h2>
<!-- /wp:heading --><?php if ( ! empty( $detail['offer_intro'] ) ) : ?>

<!-- wp:paragraph {"className":"loopin-offer__intro"} -->
<p class="loopin-offer__intro"><?php echo $e( $detail['offer_intro'] ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66%"} -->
<div class="wp-block-column" style="flex-basis:66%"><!-- wp:list {"className":"loopin-checklist"} -->
<ul class="wp-block-list loopin-checklist"><?php foreach ( $detail['offerings'] as $item ) : ?><!-- wp:list-item -->
<li><?php echo $e( $item ); ?></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<?php if ( ! empty( $detail['plans'] ) ) : ?><!-- wp:group {"align":"full","className":"loopin-section loopin-plans","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-plans"><!-- wp:group {"align":"wide","className":"loopin-steps__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-steps__head"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Pricing</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Plans &amp; <em>Pricing</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<?php
	// Main plans first (three across), then the extra cards (e.g. one-time service, custom pricing) two across.
	$plan_rows = array(
		'loopin-plans__grid'                          => array(),
		'loopin-plans__grid loopin-plans__grid--two' => array(),
	);
	foreach ( $detail['plans'] as $plan ) {
		$plan_rows[ empty( $plan['extra'] ) ? 'loopin-plans__grid' : 'loopin-plans__grid loopin-plans__grid--two' ][] = $plan;
	}
	foreach ( $plan_rows as $row_class => $row_plans ) :
		if ( empty( $row_plans ) ) {
			continue;
		}
		?><!-- wp:group {"align":"wide","className":"<?php echo esc_attr( $row_class ); ?>","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide <?php echo esc_attr( $row_class ); ?>"><?php foreach ( $row_plans as $plan ) : ?>
	<?php
	$plan_class = 'loopin-plan';
	if ( ! empty( $plan['featured'] ) ) {
		$plan_class .= ' loopin-plan--featured';
	}
	if ( ! empty( $plan['wide'] ) ) {
		$plan_class .= ' loopin-plan--wide';
	}
	$plan_price  = isset( $plan['price'] ) ? $plan['price'] : '';
	$plan_period = isset( $plan['period'] ) ? $plan['period'] : '';
	$plan_button = isset( $plan['button'] ) ? $plan['button'] : 'Select ' . $plan['name'];
	$plan_label  = loopin_plan_label( $plan ); // Same name the contact form's budget list uses.
	$plan_link   = esc_url(
		add_query_arg(
			array(
				'service' => rawurlencode( $service['name'] ),
				'plan'    => rawurlencode( $plan_label ),
			),
			home_url( '/contact/' )
		) . '#contact-form'
	);
	?><!-- wp:group {"className":"<?php echo esc_attr( $plan_class ); ?>","layout":{"type":"default"}} -->
<div class="wp-block-group <?php echo esc_attr( $plan_class ); ?>"><!-- wp:group {"className":"loopin-plan__head","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-plan__head"><!-- wp:paragraph {"className":"loopin-plan__tag"} -->
<p class="loopin-plan__tag"><?php echo $e( $plan['tag'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"loopin-plan__name"} -->
<h3 class="wp-block-heading loopin-plan__name"><?php echo $e( $plan['name'] ); ?></h3>
<!-- /wp:heading --><?php if ( '' !== $plan_price ) : ?>

<!-- wp:paragraph {"className":"loopin-plan__price"} -->
<p class="loopin-plan__price"><strong><?php echo $e( $plan_price ); ?></strong> <span><?php echo $e( $plan_period ); ?></span></p>
<!-- /wp:paragraph --><?php endif; ?><?php if ( ! empty( $plan['note'] ) ) : ?>

<!-- wp:paragraph {"className":"loopin-plan__note"} -->
<p class="loopin-plan__note"><?php echo $e( $plan['note'] ); ?></p>
<!-- /wp:paragraph --><?php endif; ?>

<!-- wp:paragraph {"className":"loopin-plan__text"} -->
<p class="loopin-plan__text"><?php echo $e( $plan['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"loopin-plan__list"} -->
<ul class="wp-block-list loopin-plan__list"><?php foreach ( $plan['items'] as $item ) : ?><!-- wp:list-item -->
<li><?php echo $e( $item ); ?></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"loopin-plan__action"} -->
<div class="wp-block-buttons loopin-plan__action"><?php if ( ! empty( $plan['featured'] ) ) : ?><!-- wp:button {"width":100} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><?php else : ?><!-- wp:button {"width":100,"className":"is-style-outline"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><?php endif; ?><a class="wp-block-button__link wp-element-button" href="<?php echo $plan_link; // phpcs:ignore WordPress.Security.EscapeOutput ?>"><?php echo $e( $plan_button ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<?php endforeach; ?></div>
<!-- /wp:group -->
<?php endforeach; ?><?php if ( ! empty( $detail['compare'] ) ) : ?>

<!-- wp:group {"align":"wide","className":"loopin-compare","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-compare"><!-- wp:heading {"level":3,"className":"loopin-compare__title"} -->
<h3 class="wp-block-heading loopin-compare__title"><?php echo $e( $detail['compare']['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:table {"className":"loopin-compare__table"} -->
<figure class="wp-block-table loopin-compare__table"><table><thead><tr><?php foreach ( $detail['compare']['columns'] as $i => $column ) : ?><th<?php echo ( isset( $detail['compare']['highlight'] ) && $detail['compare']['highlight'] === $i ) ? ' class="is-highlight"' : ''; ?>><?php echo $e( $column ); ?></th><?php endforeach; ?></tr></thead><tbody><?php foreach ( $detail['compare']['rows'] as $row ) : ?><tr><?php foreach ( $row as $i => $cell ) : ?><?php $cell_tag = 0 === $i ? 'th' : 'td'; ?><<?php echo $cell_tag; // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo ( isset( $detail['compare']['highlight'] ) && $detail['compare']['highlight'] === $i ) ? ' class="is-highlight"' : ''; ?>><?php
	if ( true === $cell ) {
		echo '<span class="loopin-compare__yes" role="img" aria-label="Included">✓</span>';
	} elseif ( false === $cell ) {
		echo '<span class="loopin-compare__no" role="img" aria-label="Not included">–</span>';
	} else {
		echo $e( $cell ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	?></<?php echo $cell_tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></figure>
<!-- /wp:table --><?php if ( ! empty( $detail['compare']['note'] ) ) : ?>

<!-- wp:paragraph {"className":"loopin-compare__note"} -->
<p class="loopin-compare__note"><?php echo $e( $detail['compare']['note'] ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --><?php endif; ?><?php
	// Lists under the prices: an optional "scope" list, then the terms.
	$term_lists = array();
	foreach ( array( 'scope', 'terms' ) as $list_key ) {
		if ( ! empty( $detail[ $list_key ] ) ) {
			$term_lists[] = $detail[ $list_key ];
		}
	}
	foreach ( $term_lists as $term_list ) :
		?>

<!-- wp:group {"align":"wide","className":"loopin-terms","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-terms"><!-- wp:heading {"level":3,"className":"loopin-terms__title"} -->
<h3 class="wp-block-heading loopin-terms__title"><?php echo $e( $term_list['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"loopin-terms__list"} -->
<ul class="wp-block-list loopin-terms__list"><?php foreach ( $term_list['items'] as $item ) : ?><!-- wp:list-item -->
<li><?php echo $e( $item ); ?></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --><?php endif; ?>

<!-- wp:group {"align":"full","className":"loopin-section loopin-steps","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-steps"><!-- wp:group {"align":"wide","className":"loopin-steps__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-steps__head"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Our Approach</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo $e( $approach_title[0] ); ?><em><?php echo $e( $approach_title[1] ); ?></em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"loopin-steps__columns"} -->
<div class="wp-block-columns alignwide loopin-steps__columns"><?php foreach ( $detail['approach'] as $i => $step ) : ?><!-- wp:column {"className":"loopin-steps__item"} -->
<div class="wp-block-column loopin-steps__item"><!-- wp:paragraph {"className":"loopin-steps__number"} -->
<p class="loopin-steps__number"><?php echo $e( sprintf( '%02d', $i + 1 ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"loopin-steps__title"} -->
<h3 class="wp-block-heading loopin-steps__title"><?php echo $e( $step[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo $e( $step[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --><?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"loopin-section loopin-benefits","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-benefits"><!-- wp:group {"align":"wide","className":"loopin-steps__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-steps__head"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Why It Matters</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">What You <em>Gain</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"loopin-benefits__columns"} -->
<div class="wp-block-columns alignwide loopin-benefits__columns"><?php foreach ( $detail['benefits'] as $benefit ) : ?><!-- wp:column {"className":"loopin-benefits__item"} -->
<div class="wp-block-column loopin-benefits__item"><!-- wp:heading {"level":3,"className":"loopin-benefits__title"} -->
<h3 class="wp-block-heading loopin-benefits__title"><?php echo $e( $benefit[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo $e( $benefit[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --><?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group --><?php if ( ! empty( $detail['why'] ) ) : ?>

<!-- wp:group {"align":"full","className":"loopin-section loopin-service-why","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-service-why"><!-- wp:group {"align":"wide","className":"loopin-service-why__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-service-why__inner"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo $e( $detail['why'][0] ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-service-why__text"} -->
<p class="loopin-service-why__text"><?php echo $e( $detail['why'][1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><?php endif; ?>

<!-- wp:group {"align":"full","className":"loopin-section loopin-cta","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-cta"><!-- wp:group {"align":"wide","className":"loopin-cta__inner","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide loopin-cta__inner"><?php if ( '' !== $cta['lead'] ) : ?><!-- wp:group {"className":"loopin-cta__text loopin-cta__text--wide","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-cta__text loopin-cta__text--wide"><?php else : ?><!-- wp:group {"className":"loopin-cta__text","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-cta__text"><?php endif; ?><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo $e( $cta['heading'][0] ); ?><em><?php echo $e( $cta['heading'][1] ); ?></em><?php echo $e( $cta['heading'][2] ); ?></h2>
<!-- /wp:heading --><?php if ( '' !== $cta['lead'] ) : ?>

<!-- wp:paragraph {"className":"loopin-cta__lead"} -->
<p class="loopin-cta__lead"><?php echo $e( $cta['lead'] ); ?></p>
<!-- /wp:paragraph --><?php endif; ?>

<!-- wp:paragraph -->
<p><?php echo $e( $cta['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo $contact; // phpcs:ignore WordPress.Security.EscapeOutput ?>">Let’s Talk →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
	<?php
	return trim( ob_get_clean() );
}
