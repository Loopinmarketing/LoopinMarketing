<?php
/**
 * Title: Services overview
 * Slug: loopin/services-overview
 * Categories: loopin
 * Keywords: services, capabilities, list
 * Description: Heading and intro on the left, six service rows with "Learn More" links on the right.
 *
 * @package Loopin
 */

$loopin_featured = array( 'social-media-marketing', 'meta-ads', 'google-ads', 'seo', 'chatgpt-ads', 'website-development' );
$loopin_all      = loopin_services();
?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-overview","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-overview"><!-- wp:columns {"align":"wide","className":"loopin-overview__columns"} -->
<div class="wp-block-columns alignwide loopin-overview__columns"><!-- wp:column {"width":"34%","className":"loopin-overview__intro"} -->
<div class="wp-block-column loopin-overview__intro" style="flex-basis:34%"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Capabilities</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Focused Services for <em>Measurable</em> Reach</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We focus on the channels that drive real business outcomes, combining paid media precision, organic search and thoughtful brand craft.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">View All Services</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66%","className":"loopin-service-list"} -->
<div class="wp-block-column loopin-service-list" style="flex-basis:66%"><?php foreach ( $loopin_featured as $loopin_slug ) : ?><!-- wp:group {"className":"loopin-service-row","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group loopin-service-row"><!-- wp:group {"className":"loopin-service-row__text","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-service-row__text"><!-- wp:heading {"level":3,"className":"loopin-service-row__title"} -->
<h3 class="wp-block-heading loopin-service-row__title"><?php echo esc_html( $loopin_all[ $loopin_slug ]['name'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-service-row__summary"} -->
<p class="loopin-service-row__summary"><?php echo esc_html( $loopin_all[ $loopin_slug ]['summary'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"loopin-more"} -->
<p class="loopin-more"><a href="<?php echo esc_url( loopin_service_url( $loopin_slug ) ); ?>">Learn More →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
