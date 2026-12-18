<?php
/**
 * Title: Why choose us
 * Slug: loopin/why-choose-us
 * Categories: loopin
 * Keywords: why, benefits, features, reasons
 * Description: Gold label, heading, intro and three numbered reason cards with a small lift on hover or tap.
 *
 * @package Loopin
 */

$loopin_reasons = array(
	array(
		'title' => 'Business-First Approach',
		'text'  => 'Marketing decisions aligned with your business goals. We understand your requirements before recommending the right marketing activities.',
	),
	array(
		'title' => 'Faster Execution',
		'text'  => 'From planning to execution, we keep the process focused and move forward without unnecessary delays.',
	),
	array(
		'title' => 'Transparent Reporting',
		'text'  => 'Clear updates on campaign spending, performance and progress. You’ll know where your marketing budget goes and how your campaigns are performing.',
	),
);
?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-why","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-why"><!-- wp:group {"align":"wide","className":"loopin-why__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-why__head"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Why Choose Us</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Built for Clarity, Speed and <em>Accountability</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-why__intro"} -->
<p class="loopin-why__intro">Choosing the right digital marketing agency in Chennai means finding a team that understands your business goals, not just your social media numbers.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"loopin-why__grid","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-why__grid"><?php foreach ( $loopin_reasons as $loopin_i => $loopin_reason ) : ?><!-- wp:group {"className":"loopin-why__item loopin-why__card","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-why__item loopin-why__card" tabindex="0"><!-- wp:paragraph {"className":"loopin-steps__number"} -->
<p class="loopin-steps__number"><?php echo esc_html( sprintf( '%02d', $loopin_i + 1 ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"loopin-why__title"} -->
<h3 class="wp-block-heading loopin-why__title"><?php echo esc_html( $loopin_reason['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $loopin_reason['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
