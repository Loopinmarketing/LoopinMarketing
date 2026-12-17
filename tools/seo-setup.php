<?php
/**
 * Sets the Google title, description and focus keyword (Rank Math) for every
 * main page and the 10 service pages.
 *
 * Run on the server, from the WordPress folder (after installing Rank Math):
 *   wp eval-file wp-content/themes/loopin/tools/seo-setup.php
 *
 * Pages that already have a Rank Math title are skipped, so the client's SEO
 * edits are never overwritten. Add the word "force" at the end to reset them.
 *
 * @package LoopIn
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( ! defined( 'RANK_MATH_VERSION' ) ) {
	WP_CLI::error( 'Rank Math is not active. Run: wp plugin install seo-by-rank-math --activate' );
}

$loopin_force = in_array( 'force', isset( $args ) ? (array) $args : array(), true );

/**
 * Trim a description to Google's ~160 characters, at a word boundary.
 *
 * @param string $text Text.
 * @return string
 */
$loopin_trim = static function ( $text ) {
	if ( mb_strlen( $text ) <= 160 ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, 157 );
	return mb_substr( $cut, 0, (int) mb_strrpos( $cut, ' ' ) ) . '…';
};

// Path (or "home" for the front page) => title, description, focus keyword.
$loopin_seo = array(
	'home'           => array(
		'LoopIn Marketing | Digital Marketing Agency in Chennai',
		'Chennai digital marketing agency for social media, Meta Ads, Google Ads, SEO, ChatGPT Ads and websites. Clear strategy, honest reporting, real growth.',
		'digital marketing agency in chennai',
	),
	'services'       => array(
		'Digital Marketing Services in Chennai | LoopIn Marketing',
		'Social media, Meta Ads, Google Ads, SEO, ChatGPT Ads, content, LinkedIn, websites, ad films and Spotify Ads — tailored to your growth goals.',
		'digital marketing services in chennai',
	),
	'blogs'          => array(
		'Digital Marketing Blog | LoopIn Marketing',
		'Practical notes on paid ads, SEO, social media and websites from the LoopIn Marketing team in Chennai.',
		'digital marketing blog',
	),
	'contact'        => array(
		'Contact LoopIn Marketing | Digital Marketing Agency, Chennai',
		'Tell us about your business and goals. Call +91 93617 35234 or send an enquiry — we reply within one business day.',
		'contact digital marketing agency chennai',
	),
	'privacy-policy' => array(
		'Privacy Policy | LoopIn Marketing',
		'How LoopIn Marketing collects, uses and protects your personal information under India’s Digital Personal Data Protection Act, 2023.',
		'',
	),
	'terms-of-use'   => array(
		'Terms of Use | LoopIn Marketing',
		'The terms that apply when you use the LoopIn Marketing website.',
		'',
	),
);

foreach ( loopin_services() as $loopin_slug => $loopin_service ) {
	$loopin_seo[ 'services/' . $loopin_slug ] = array(
		$loopin_service['name'] . ' Services in Chennai | LoopIn Marketing',
		$loopin_service['summary'],
		strtolower( $loopin_service['name'] ) . ' services in chennai',
	);
}

$loopin_done = 0;

foreach ( $loopin_seo as $loopin_path => $loopin_meta ) {
	$loopin_id = 'home' === $loopin_path ? (int) get_option( 'page_on_front' ) : ( get_page_by_path( $loopin_path ) ? get_page_by_path( $loopin_path )->ID : 0 );

	if ( ! $loopin_id ) {
		WP_CLI::warning( "Page not found: /{$loopin_path}/ (skipped)" );
		continue;
	}

	if ( ! $loopin_force && get_post_meta( $loopin_id, 'rank_math_title', true ) ) {
		WP_CLI::log( sprintf( 'Skipped  /%s/  already has an SEO title', 'home' === $loopin_path ? '' : $loopin_path ) );
		continue;
	}

	update_post_meta( $loopin_id, 'rank_math_title', $loopin_meta[0] );
	update_post_meta( $loopin_id, 'rank_math_description', $loopin_trim( $loopin_meta[1] ) );
	if ( $loopin_meta[2] ) {
		update_post_meta( $loopin_id, 'rank_math_focus_keyword', $loopin_meta[2] );
	}

	WP_CLI::log( sprintf( 'SEO set  %-45s %s', '/' . ( 'home' === $loopin_path ? '' : $loopin_path . '/' ), $loopin_meta[0] ) );
	++$loopin_done;
}

WP_CLI::success( "{$loopin_done} pages updated. Edit any of them in WordPress: open the page, then the Rank Math box." );
