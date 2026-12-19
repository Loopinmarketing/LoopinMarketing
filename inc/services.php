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
		'chatgpt-ads'               => array(
			'name'    => 'ChatGPT Ads',
			'summary' => 'Position your brand in AI-powered conversations and connect with audiences exploring relevant solutions.',
		),
		'video-production'          => array(
			'name'    => 'Video Production',
			'summary' => 'Create compelling brand films, reels and promotional videos that capture attention and build trust.',
		),
		'website-development'       => array(
			'name'    => 'Website Development',
			'summary' => 'Build fast, responsive and user-friendly websites designed to engage visitors and convert customers.',
		),
		'social-media-marketing'    => array(
			'name'    => 'Social Media Marketing',
			'summary' => 'Build a consistent brand presence with engaging content, strategic planning and audience growth.',
		),
		'influencer-marketing'      => array(
			'name'    => 'Influencer Marketing',
			'summary' => 'Connect with relevant creators to expand brand reach, build trust and influence buying decisions.',
		),
		'meta-ads'                  => array(
			'name'    => 'Meta Ads',
			'summary' => 'Reach the right audience through targeted Facebook and Instagram campaigns that drive results.',
		),
		'seo'                       => array(
			'name'    => 'SEO',
			'summary' => 'Improve search visibility, attract organic traffic and help your business rank where it matters.',
		),
		'google-ads'                => array(
			'name'    => 'Google Ads',
			'summary' => 'Capture high-intent customers through targeted search, display and shopping advertising campaigns.',
		),
		'linkedin-marketing'        => array(
			'name'    => 'LinkedIn Marketing',
			'summary' => 'Strengthen your professional presence, build industry connections and generate quality B2B opportunities.',
		),
		'spotify-ads'               => array(
			'name'    => 'Spotify Ads',
			'summary' => 'Reach engaged listeners through targeted audio campaigns that increase brand awareness and recall.',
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
