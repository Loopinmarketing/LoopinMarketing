<?php
/**
 * Title: Services overview
 * Slug: loopin/services-overview
 * Categories: loopin
 * Keywords: services, capabilities, list
 * Description: Heading and intro on the left, five featured service rows (Home-only text) on the right, then a link to all services.
 *
 * @package Loopin
 */

// Home page text for each featured service (the Services page keeps its own shorter summaries).
$loopin_featured = array(
	'chatgpt-ads'            => array(
		'text'  => 'Connect your brand with audiences exploring products, services and solutions through ChatGPT. Discover new opportunities to reach potential customers through conversational advertising.',
		'badge' => 'New',
	),
	'video-production'       => array(
		'text' => 'Bring your brand’s story to life through engaging, high-quality videos. From promotional videos and brand commercials to social media reels, we create visual content that captures attention and connects with your audience.',
	),
	'website-development'    => array(
		'text' => 'Turn website visitors into potential customers with fast, responsive and user-friendly websites designed around your business goals.',
	),
	'social-media-marketing' => array(
		'text' => 'Build a brand people recognise and remember. We plan, create and manage engaging social media content that strengthens your online presence and connects with your audience.',
	),
	'meta-ads'               => array(
		'text' => 'Turn Facebook and Instagram into powerful channels for business growth. We create targeted advertising campaigns designed to generate quality leads, increase sales and maximise your advertising budget.',
	),
);
$loopin_all = loopin_services();
?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-overview","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-overview"><!-- wp:columns {"align":"wide","className":"loopin-overview__columns"} -->
<div class="wp-block-columns alignwide loopin-overview__columns"><!-- wp:column {"width":"34%","className":"loopin-overview__intro"} -->
<div class="wp-block-column loopin-overview__intro" style="flex-basis:34%"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">What We Do</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Focused Digital Marketing Services That Drive <em>Revenue</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>As a digital marketing agency in Chennai, we bring strategy, creativity and performance together to help businesses build stronger brands, reach the right audience and achieve meaningful growth.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">View All Services →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66%","className":"loopin-service-list"} -->
<div class="wp-block-column loopin-service-list" style="flex-basis:66%"><?php foreach ( $loopin_featured as $loopin_slug => $loopin_item ) : ?><!-- wp:group {"className":"loopin-service-row loopin-service-row--stacked","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-service-row loopin-service-row--stacked"><!-- wp:group {"className":"loopin-service-row__text","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-service-row__text"><!-- wp:heading {"level":3,"className":"loopin-service-row__title"} -->
<h3 class="wp-block-heading loopin-service-row__title"><?php echo esc_html( $loopin_all[ $loopin_slug ]['name'] ); ?><?php if ( ! empty( $loopin_item['badge'] ) ) : ?> <span class="loopin-badge"><?php echo esc_html( $loopin_item['badge'] ); ?></span><?php endif; ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-service-row__summary"} -->
<p class="loopin-service-row__summary"><?php echo esc_html( $loopin_item['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"loopin-more"} -->
<p class="loopin-more"><a href="<?php echo esc_url( loopin_service_url( $loopin_slug ) ); ?>">Explore <?php echo esc_html( $loopin_all[ $loopin_slug ]['name'] ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php endforeach; ?>

<!-- wp:group {"className":"loopin-service-row loopin-service-row--stacked loopin-overview__all","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-service-row loopin-service-row--stacked loopin-overview__all"><!-- wp:group {"className":"loopin-service-row__text","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-service-row__text"><!-- wp:heading {"level":3,"className":"loopin-service-row__title"} -->
<h3 class="wp-block-heading loopin-service-row__title">More Services</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-service-row__summary"} -->
<p class="loopin-service-row__summary">Includes SEO, Google Ads, LinkedIn Marketing, Spotify Ads and Influencer Marketing.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"loopin-more"} -->
<p class="loopin-more"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">View All 10 Services →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
