<?php
/**
 * Refreshes the saved service pages after text or order changes in the theme.
 *
 * Run on the server, from the WordPress folder:
 *   wp eval-file wp-content/themes/loopin/tools/refresh-service-pages.php social-media-marketing
 *
 * - Every service page gets its "Service 01-10" label set to its place in the current order.
 * - Pages named after the file (by slug) are rebuilt in full from inc/service-details.php.
 *   Other pages keep their content.
 *
 * @package Loopin
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

require_once get_theme_file_path( 'inc/service-details.php' );
require_once get_theme_file_path( 'inc/service-page.php' );

global $wpdb;

$loopin_rebuild = isset( $args ) ? (array) $args : array();
$loopin_number  = 0;

foreach ( loopin_services() as $loopin_slug => $loopin_service ) {
	++$loopin_number;
	$loopin_page = get_page_by_path( 'services/' . $loopin_slug );

	if ( ! $loopin_page ) {
		WP_CLI::warning( $loopin_service['name'] . ': page not found' );
		continue;
	}

	if ( in_array( $loopin_slug, $loopin_rebuild, true ) ) {
		$loopin_content = loopin_service_page_content( $loopin_slug, $loopin_number );
		$loopin_note    = 'rebuilt';
	} else {
		$loopin_content = preg_replace(
			'#<p class="is-style-label">Service \d{2}</p>#',
			'<p class="is-style-label">Service ' . sprintf( '%02d', $loopin_number ) . '</p>',
			$loopin_page->post_content,
			1
		);
		$loopin_note    = 'label set';
	}

	$wpdb->update(
		$wpdb->posts,
		array(
			'post_content' => $loopin_content,
			'post_excerpt' => $loopin_service['summary'],
			'menu_order'   => $loopin_number,
		),
		array( 'ID' => $loopin_page->ID )
	);
	clean_post_cache( $loopin_page->ID );

	WP_CLI::log( sprintf( '%02d  %-26s %s', $loopin_number, $loopin_service['name'], $loopin_note ) );
}

WP_CLI::success( 'Service pages refreshed.' );
