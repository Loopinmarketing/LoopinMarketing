<?php
/**
 * Title: Trust strip
 * Slug: loopin/trust-strip
 * Categories: loopin
 * Keywords: trust, promise, strip, values
 * Description: Charcoal band with four short promises side by side.
 *
 * @package Loopin
 */

$loopin_points = array(
	array(
		'title' => 'Strategy Before Spending',
		'text'  => 'We plan channels, budgets and targets before a single rupee goes into advertising.',
	),
	array(
		'title' => 'Content That Connects',
		'text'  => 'Posts, videos and copy made for your audience, not just the algorithm.',
	),
	array(
		'title' => 'Advertising With Purpose',
		'text'  => 'Every campaign has one clear goal: leads, sales or bookings.',
	),
	array(
		'title' => 'Data-Driven Decisions',
		'text'  => 'We cut what doesn’t work and scale what does, based on real numbers.',
	),
);
?>
<!-- wp:group {"align":"full","className":"loopin-trust","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-trust"><!-- wp:group {"align":"wide","className":"loopin-trust__grid","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-trust__grid"><?php foreach ( $loopin_points as $loopin_point ) : ?><!-- wp:group {"className":"loopin-trust__item","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-trust__item"><!-- wp:heading {"level":3,"className":"loopin-trust__title"} -->
<h3 class="wp-block-heading loopin-trust__title"><?php echo esc_html( $loopin_point['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-trust__text"} -->
<p class="loopin-trust__text"><?php echo esc_html( $loopin_point['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
