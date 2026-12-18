<?php
/**
 * Title: Home call to action
 * Slug: loopin/home-cta
 * Categories: loopin
 * Keywords: cta, contact, talk, banner, home
 * Description: Home page closing band: heading, two lines of text and a "Let's Talk" button.
 *
 * @package Loopin
 */

?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-cta","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-cta"><!-- wp:group {"align":"wide","className":"loopin-cta__inner","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide loopin-cta__inner"><!-- wp:group {"className":"loopin-cta__text loopin-cta__text--wide","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-cta__text loopin-cta__text--wide"><!-- wp:heading -->
<h2 class="wp-block-heading">Need a Tailored Digital Marketing <em>Strategy</em>?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-cta__lead"} -->
<p class="loopin-cta__lead">Let’s discuss which channels will drive the highest return for your stage of growth.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Whether you need social media marketing, performance advertising, video production or a complete digital strategy, Loopin Marketing is ready to help your business move forward.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Let’s Talk →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
