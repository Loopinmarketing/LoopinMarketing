<?php
/**
 * Creates the 10 service pages under Services (e.g. /services/seo/).
 *
 * Run on the server, from the WordPress folder:
 *   wp eval-file wp-content/themes/loopin/tools/create-service-pages.php
 *
 * Pages that already exist are skipped, so the client's edits are never
 * overwritten. Add the word "force" at the end to rebuild them from the draft text.
 *
 * @package Loopin
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

require_once get_theme_file_path( 'inc/service-details.php' );
require_once get_theme_file_path( 'inc/service-page.php' );

$loopin_force  = in_array( 'force', isset( $args ) ? (array) $args : array(), true );
$loopin_parent = get_page_by_path( 'services' );

if ( ! $loopin_parent ) {
	WP_CLI::error( 'The Services page (/services/) does not exist yet. Create it first (phase 6).' );
}

$loopin_number  = 0;
$loopin_created = 0;
$loopin_skipped = 0;

foreach ( loopin_services() as $loopin_slug => $loopin_service ) {
	++$loopin_number;

	$loopin_existing = get_page_by_path( 'services/' . $loopin_slug );

	if ( $loopin_existing && ! $loopin_force ) {
		WP_CLI::log( sprintf( 'Skipped  %-26s already exists (ID %d)', $loopin_service['name'], $loopin_existing->ID ) );
		++$loopin_skipped;
		continue;
	}

	$loopin_page = array(
		'post_type'     => 'page',
		'post_status'   => 'publish',
		'post_title'    => $loopin_service['name'],
		'post_name'     => $loopin_slug,
		'post_parent'   => $loopin_parent->ID,
		'menu_order'    => $loopin_number,
		'post_excerpt'  => $loopin_service['summary'],
		'post_content'  => loopin_service_page_content( $loopin_slug, $loopin_number ),
		'page_template' => 'page-sections',
	);

	if ( $loopin_existing ) {
		$loopin_page['ID'] = $loopin_existing->ID;
		$loopin_id         = wp_update_post( wp_slash( $loopin_page ), true );
	} else {
		$loopin_id = wp_insert_post( wp_slash( $loopin_page ), true );
	}

	if ( is_wp_error( $loopin_id ) ) {
		WP_CLI::warning( $loopin_service['name'] . ': ' . $loopin_id->get_error_message() );
		continue;
	}

	WP_CLI::log( sprintf( 'Created  %-26s %s', $loopin_service['name'], get_permalink( $loopin_id ) ) );
	++$loopin_created;
}

WP_CLI::success( sprintf( '%d service pages created, %d skipped.', $loopin_created, $loopin_skipped ) );
