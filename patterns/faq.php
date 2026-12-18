<?php
/**
 * Title: FAQ
 * Slug: loopin/faq
 * Categories: loopin
 * Keywords: faq, questions, answers, accordion
 * Description: Frequently asked questions that open and close on click. Text lives in inc/home-faq.php.
 *
 * @package Loopin
 */

$loopin_faqs = function_exists( 'loopin_home_faqs' ) ? loopin_home_faqs() : array();
?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-faq","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-faq"><!-- wp:columns {"align":"wide","className":"loopin-faq__columns"} -->
<div class="wp-block-columns alignwide loopin-faq__columns"><!-- wp:column {"width":"34%","className":"loopin-faq__head"} -->
<div class="wp-block-column loopin-faq__head" style="flex-basis:34%"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">FAQ</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Frequently Asked <em>Questions</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66%","className":"loopin-faq__list"} -->
<div class="wp-block-column loopin-faq__list" style="flex-basis:66%"><?php foreach ( $loopin_faqs as $loopin_faq ) : ?><!-- wp:details {"className":"loopin-faq__item"} -->
<details class="wp-block-details loopin-faq__item"><summary><?php echo esc_html( $loopin_faq['q'] ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( $loopin_faq['a'] ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<?php endforeach; ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
