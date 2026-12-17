<?php
/**
 * Title: Why choose us
 * Slug: loopin/why-choose-us
 * Categories: loopin
 * Keywords: why, benefits, features, reasons
 * Description: Gold label, heading and three reasons with gold icons.
 *
 * @package LoopIn
 */

$loopin_reasons = array(
	array(
		'icon'  => 'chart',
		'title' => 'Commercial Alignment',
		'text'  => 'Every campaign is structured around pipeline, customer acquisition cost and sustainable revenue, not surface impressions.',
	),
	array(
		'icon'  => 'sliders',
		'title' => 'Senior-Led Execution',
		'text'  => 'You work directly with experienced strategists, media buyers and designers from kickoff through optimisation.',
	),
	array(
		'icon'  => 'eye',
		'title' => 'Transparent Reporting',
		'text'  => 'Clear, jargon-free reporting that shows exactly where your budget goes and what it returns each week.',
	),
);
?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-why","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-why"><!-- wp:group {"align":"wide","className":"loopin-why__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-why__head"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Why Choose Us</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Built for Clarity, Speed, and <em>Accountability</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"loopin-why__columns"} -->
<div class="wp-block-columns alignwide loopin-why__columns"><?php foreach ( $loopin_reasons as $loopin_reason ) : ?><!-- wp:column {"className":"loopin-why__item"} -->
<div class="wp-block-column loopin-why__item"><!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","linkDestination":"none","className":"loopin-why__icon"} -->
<figure class="wp-block-image size-full is-resized loopin-why__icon"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/icons/' . $loopin_reason['icon'] . '.svg' ) ); ?>" alt="" style="width:24px;height:24px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"loopin-why__title"} -->
<h3 class="wp-block-heading loopin-why__title"><?php echo esc_html( $loopin_reason['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $loopin_reason['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --><?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
