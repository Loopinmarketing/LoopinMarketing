<?php
/**
 * Applies the 18 Dec 2026 content changes to the live site (safe to run again):
 * - "LoopIn" -> "Loopin" in pages, posts, reusable blocks, SEO titles/descriptions,
 *   the site name and Rank Math's business details (the logo stays "LOOPIN").
 * - Removes em dashes from SEO descriptions.
 * - Content Creation page -> Video Production (/services/video-production/).
 * - Ad Commercials -> AD Commercials.
 * - AD Commercials page -> Influencer Marketing (/services/influencer-marketing/), 18 Dec 2026.
 *
 * Run on the server, from the WordPress folder:
 *   wp eval-file wp-content/themes/loopin/tools/apply-content-updates.php
 *
 * @package Loopin
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

require_once get_theme_file_path( 'inc/service-details.php' );
require_once get_theme_file_path( 'inc/service-page.php' );

global $wpdb;

$loopin_text_map = array(
	'LoopIn'                           => 'Loopin',
	'Spotify Ads — tailored'           => 'Spotify Ads, tailored',
	'send an enquiry — we reply'       => 'send an enquiry. We reply',
	' — '                              => ', ',
	'—'                                => ', ',
);

$loopin_replace = static function ( $text ) use ( $loopin_text_map ) {
	return strtr( (string) $text, $loopin_text_map );
};

// 1. Pages, posts and reusable blocks.
$loopin_changed = 0;
$loopin_rows    = $wpdb->get_results( "SELECT ID, post_title, post_content, post_excerpt FROM {$wpdb->posts} WHERE post_type IN ('page','post','wp_block') AND post_status IN ('publish','private','draft','future')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
foreach ( $loopin_rows as $loopin_row ) {
	$loopin_new = array(
		'post_title'   => $loopin_replace( $loopin_row->post_title ),
		'post_content' => $loopin_replace( $loopin_row->post_content ),
		'post_excerpt' => $loopin_replace( $loopin_row->post_excerpt ),
	);
	if ( $loopin_new['post_title'] !== $loopin_row->post_title || $loopin_new['post_content'] !== $loopin_row->post_content || $loopin_new['post_excerpt'] !== $loopin_row->post_excerpt ) {
		wp_update_post( wp_slash( array_merge( array( 'ID' => (int) $loopin_row->ID ), $loopin_new ) ) );
		WP_CLI::log( "Updated text: {$loopin_new['post_title']} (ID {$loopin_row->ID})" );
		++$loopin_changed;
	}
}

// 2. SEO titles and descriptions.
$loopin_meta = $wpdb->get_results( "SELECT meta_id, post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_key IN ('rank_math_title','rank_math_description')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
foreach ( $loopin_meta as $loopin_m ) {
	$loopin_value = $loopin_replace( $loopin_m->meta_value );
	if ( $loopin_value !== $loopin_m->meta_value ) {
		update_post_meta( (int) $loopin_m->post_id, $loopin_m->meta_key, $loopin_value );
		++$loopin_changed;
	}
}

// 3. Content Creation -> Video Production.
$loopin_old = get_page_by_path( 'services/content-creation' );
$loopin_vp  = get_page_by_path( 'services/video-production' );
if ( $loopin_old && ! $loopin_vp ) {
	$loopin_services = loopin_services();
	$loopin_number   = array_search( 'video-production', array_keys( $loopin_services ), true ) + 1;
	wp_update_post(
		wp_slash(
			array(
				'ID'           => $loopin_old->ID,
				'post_title'   => 'Video Production',
				'post_name'    => 'video-production',
				'post_excerpt' => $loopin_services['video-production']['summary'],
				'post_content' => loopin_service_page_content( 'video-production', $loopin_number ),
			)
		)
	);
	update_post_meta( $loopin_old->ID, 'rank_math_title', 'Video Production Services in Chennai | Loopin Marketing' );
	update_post_meta( $loopin_old->ID, 'rank_math_description', $loopin_services['video-production']['summary'] );
	update_post_meta( $loopin_old->ID, 'rank_math_focus_keyword', 'video production services in chennai' );
	WP_CLI::log( 'Content Creation page is now Video Production: ' . get_permalink( $loopin_old->ID ) );
	++$loopin_changed;
}

// 4. Ad Commercials -> AD Commercials.
$loopin_ad = get_page_by_path( 'services/advertisement-commercials' );
if ( $loopin_ad && false !== strpos( $loopin_ad->post_title . $loopin_ad->post_content, 'Ad Commercials' ) ) {
	wp_update_post(
		wp_slash(
			array(
				'ID'           => $loopin_ad->ID,
				'post_title'   => 'AD Commercials',
				'post_content' => str_replace( 'Ad Commercials', 'AD Commercials', $loopin_ad->post_content ),
			)
		)
	);
	update_post_meta( $loopin_ad->ID, 'rank_math_title', 'AD Commercials in Chennai | Loopin Marketing' );
	WP_CLI::log( 'Ad Commercials page is now AD Commercials.' );
	++$loopin_changed;
}

// 4b. AD Commercials page -> Influencer Marketing (client request). Old address redirects in inc/performance.php.
$loopin_adc = get_page_by_path( 'services/advertisement-commercials' );
if ( $loopin_adc && ! get_page_by_path( 'services/influencer-marketing' ) ) {
	$loopin_services = loopin_services();
	$loopin_number   = array_search( 'influencer-marketing', array_keys( $loopin_services ), true ) + 1;
	wp_update_post(
		wp_slash(
			array(
				'ID'           => $loopin_adc->ID,
				'post_title'   => 'Influencer Marketing',
				'post_name'    => 'influencer-marketing',
				'post_excerpt' => $loopin_services['influencer-marketing']['summary'],
				'post_content' => loopin_service_page_content( 'influencer-marketing', $loopin_number ),
			)
		)
	);
	update_post_meta( $loopin_adc->ID, 'rank_math_title', 'Influencer Marketing Agency in Chennai | Loopin Marketing' );
	update_post_meta( $loopin_adc->ID, 'rank_math_description', $loopin_services['influencer-marketing']['summary'] );
	update_post_meta( $loopin_adc->ID, 'rank_math_focus_keyword', 'influencer marketing agency in chennai' );
	WP_CLI::log( 'AD Commercials page is now Influencer Marketing: ' . get_permalink( $loopin_adc->ID ) );
	++$loopin_changed;
}

// 5. Site name and Rank Math business details.
update_option( 'blogname', 'Loopin Marketing' );
$loopin_rm                             = get_option( 'rank-math-options-titles', array() );
$loopin_rm['website_name']             = 'Loopin Marketing';
$loopin_rm['knowledgegraph_name']      = 'Loopin Marketing';
$loopin_rm['website_alternate_name']   = 'Loopin';
$loopin_rm['organization_description'] = 'Loopin Marketing is a digital marketing agency in Chennai offering social media marketing, Meta Ads, Google Ads, SEO, ChatGPT Ads, video production and website development.';
update_option( 'rank-math-options-titles', $loopin_rm );

WP_CLI::success( "{$loopin_changed} items updated, plus the site name and Rank Math details." );
