<?php
/**
 * Title: How we work
 * Slug: loopin/how-we-work
 * Categories: loopin
 * Keywords: process, steps, how we work
 * Description: Gold label, heading, intro and four numbered process steps.
 *
 * @package Loopin
 */

$loopin_steps = array(
	array(
		'title' => 'Audit',
		'text'  => 'We review your ads, website, search presence and analytics, then show you what’s working, what’s wasting money and where the quickest opportunities are.',
	),
	array(
		'title' => 'Strategy',
		'text'  => 'You get a clear plan: which channels to use, what budget to allocate, which numbers we’ll measure and a realistic timeline.',
	),
	array(
		'title' => 'Launch',
		'text'  => 'Campaigns, content and tracking go live within 10 working days of sign-off, subject to receiving the required access, content and approvals.',
	),
	array(
		'title' => 'Optimise',
		'text'  => 'We test, cut what doesn’t perform and scale what does, with clear, easy-to-understand performance reports every week.',
	),
);
?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-process","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-process"><!-- wp:group {"align":"wide","className":"loopin-steps__head","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-steps__head"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Our Process</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">From First Call to <em>Steady Growth</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-process__intro"} -->
<p class="loopin-process__intro">Our process helps businesses move from scattered marketing activities to a clear, measurable digital marketing strategy.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"loopin-process__grid","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-process__grid"><?php foreach ( $loopin_steps as $loopin_i => $loopin_step ) : ?><!-- wp:group {"className":"loopin-steps__item","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-steps__item"><!-- wp:paragraph {"className":"loopin-steps__number"} -->
<p class="loopin-steps__number"><?php echo esc_html( sprintf( '%02d', $loopin_i + 1 ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"loopin-steps__title"} -->
<h3 class="wp-block-heading loopin-steps__title"><?php echo esc_html( $loopin_step['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $loopin_step['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
