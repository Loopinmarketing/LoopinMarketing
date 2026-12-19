<?php
/**
 * Title: Services list (01-10)
 * Slug: loopin/services-list
 * Categories: loopin
 * Keywords: services, list, numbered
 * Description: All 10 services as numbered rows with a one-line summary and a "Get Details" link.
 *
 * @package Loopin
 */

$loopin_number = 0;
?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-services","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-services"><!-- wp:group {"align":"wide","className":"loopin-services__list","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-services__list"><?php foreach ( loopin_services() as $loopin_slug => $loopin_service ) : ?>
	<?php ++$loopin_number; ?><!-- wp:group {"className":"loopin-services__row","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-services__row"><!-- wp:paragraph {"className":"loopin-services__number"} -->
<p class="loopin-services__number"><?php echo esc_html( sprintf( '%02d', $loopin_number ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"loopin-services__name"} -->
<h2 class="wp-block-heading loopin-services__name"><?php echo esc_html( $loopin_service['name'] ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-services__summary"} -->
<p class="loopin-services__summary"><?php echo esc_html( $loopin_service['summary'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"loopin-more"} -->
<p class="loopin-more"><a href="<?php echo esc_url( loopin_service_url( $loopin_slug ) ); ?>">Get Details →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
