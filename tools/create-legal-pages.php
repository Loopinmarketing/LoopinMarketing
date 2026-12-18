<?php
/**
 * Creates the Privacy Policy (/privacy-policy/) and Terms of Use (/terms-of-use/) pages.
 *
 * Run on the server, from the WordPress folder:
 *   wp eval-file wp-content/themes/loopin/tools/create-legal-pages.php
 *
 * Pages that already exist are skipped, so the client's edits are never
 * overwritten. Add the word "force" at the end to rebuild them from the draft text.
 *
 * @package Loopin
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

require_once get_theme_file_path( 'inc/legal-content.php' );

$loopin_force = in_array( 'force', isset( $args ) ? (array) $args : array(), true );
$loopin_pages = array(
	'privacy-policy' => array( 'Privacy Policy', loopin_privacy_lines() ),
	'terms-of-use'   => array( 'Terms of Use', loopin_terms_lines() ),
);

foreach ( $loopin_pages as $loopin_slug => $loopin_page ) {
	$loopin_existing = get_page_by_path( $loopin_slug );

	if ( $loopin_existing && ! $loopin_force ) {
		WP_CLI::log( sprintf( 'Skipped  %-15s already exists (ID %d)', $loopin_page[0], $loopin_existing->ID ) );
		$loopin_id = $loopin_existing->ID;
	} else {
		$loopin_data = array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $loopin_page[0],
			'post_name'    => $loopin_slug,
			'post_content' => loopin_lines_to_blocks( $loopin_page[1] ),
		);
		if ( $loopin_existing ) {
			$loopin_data['ID'] = $loopin_existing->ID;
			$loopin_id         = wp_update_post( wp_slash( $loopin_data ), true );
		} else {
			$loopin_id = wp_insert_post( wp_slash( $loopin_data ), true );
		}
		if ( is_wp_error( $loopin_id ) ) {
			WP_CLI::warning( $loopin_page[0] . ': ' . $loopin_id->get_error_message() );
			continue;
		}
		WP_CLI::log( sprintf( 'Created  %-15s %s', $loopin_page[0], get_permalink( $loopin_id ) ) );
	}

	// Tell WordPress which page is the Privacy Policy (Settings -> Privacy).
	if ( 'privacy-policy' === $loopin_slug ) {
		update_option( 'wp_page_for_privacy_policy', (int) $loopin_id );
	}
}

WP_CLI::success( 'Legal pages ready. Review the draft text before launch.' );
