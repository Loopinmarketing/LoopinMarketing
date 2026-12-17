<?php
/**
 * Title: Call to action
 * Slug: loopin/cta
 * Categories: loopin
 * Keywords: cta, contact, talk, banner
 * Description: Charcoal band with a heading, one line of text and a "Let's Talk" button.
 *
 * @package LoopIn
 */

?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-cta","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-cta"><!-- wp:group {"align":"wide","className":"loopin-cta__inner","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide loopin-cta__inner"><!-- wp:group {"className":"loopin-cta__text","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-cta__text"><!-- wp:heading -->
<h2 class="wp-block-heading">Ready to build your next <em>growth</em> chapter?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Tell us about your goals. We will respond with a clear, practical perspective.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Let’s Talk →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
