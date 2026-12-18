<?php
/**
 * The 10 Loopin services: address (slug), name and one-line summary.
 * Used by the footer, the Home page and the Services page patterns.
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * All services, in display order.
 *
 * @return array<string, array{name: string, summary: string}>
 */
function loopin_services() {
	return array(
		'social-media-marketing'    => array(
			'name'    => 'Social Media Marketing',
			'summary' => 'Consistent brand presence, editorial calendars and community management built for organic reach.',
		),
		'meta-ads'                  => array(
			'name'    => 'Meta Ads',
			'summary' => 'Full-funnel Facebook and Instagram advertising with disciplined creative testing and return-on-ad-spend tracking.',
		),
		'google-ads'                => array(
			'name'    => 'Google Ads',
			'summary' => 'High-intent search, shopping and display campaigns built to capture buyers who are already looking for you.',
		),
		'seo'                       => array(
			'name'    => 'SEO',
			'summary' => 'Technical fixes, keyword strategy and useful content that grow your organic traffic month after month.',
		),
		'chatgpt-ads'               => array(
			'name'    => 'ChatGPT Ads',
			'summary' => 'Sponsored placements inside ChatGPT conversations that put your brand in front of people actively asking about what you offer.',
		),
		'video-production'          => array(
			'name'    => 'Video Production',
			'summary' => 'Brand films, reels, product and corporate videos, from planning and shooting to editing, made for social media and the web.',
		),
		'linkedin-marketing'        => array(
			'name'    => 'LinkedIn Marketing',
			'summary' => 'Founder and company positioning plus B2B lead generation that reaches decision-makers directly.',
		),
		'website-development'       => array(
			'name'    => 'Website Development',
			'summary' => 'Fast, modern, responsive websites built for clarity and conversion, and easy for your team to update.',
		),
		'influencer-marketing'      => array(
			'name'    => 'Influencer Marketing',
			'summary' => 'Creator partnerships on Instagram and YouTube that put your brand in front of engaged audiences through people they already trust.',
		),
		'spotify-ads'               => array(
			'name'    => 'Spotify Ads',
			'summary' => 'Targeted audio and podcast advertising that builds brand recall with engaged, attentive listeners.',
		),
	);
}

/**
 * Address of a service page, e.g. https://loopinmarketing.com/services/seo/.
 *
 * @param string $slug Service slug.
 * @return string
 */
function loopin_service_url( $slug ) {
	return home_url( '/services/' . $slug . '/' );
}
