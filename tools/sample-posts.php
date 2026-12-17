<?php
/**
 * Test blog posts for checking the Blogs page design. They are PRIVATE:
 * only logged-in admins see them, never visitors.
 *
 * Run on the server, from the WordPress folder:
 *   Create: wp eval-file wp-content/themes/loopin/tools/sample-posts.php create
 *   Delete: wp eval-file wp-content/themes/loopin/tools/sample-posts.php delete
 *
 * @package LoopIn
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$loopin_action = isset( $args[0] ) ? $args[0] : '';

if ( 'delete' === $loopin_action ) {
	$loopin_ids = get_posts(
		array(
			'post_type'   => 'post',
			'post_status' => 'any',
			'numberposts' => -1,
			'fields'      => 'ids',
			'meta_key'    => '_loopin_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	foreach ( $loopin_ids as $loopin_id ) {
		wp_delete_post( $loopin_id, true );
	}
	WP_CLI::success( sprintf( '%d sample posts deleted.', count( $loopin_ids ) ) );
	return;
}

if ( 'create' !== $loopin_action ) {
	WP_CLI::error( 'Add "create" or "delete" after the file name.' );
}

$loopin_samples = array(
	array(
		'title'    => 'Structuring Meta & Google Ads for Predictable Scale',
		'category' => 'Paid Media',
		'days_ago' => 1,
		'excerpt'  => 'How consolidating campaign structures and aligning landing page messaging reduces acquisition cost while improving signal quality.',
		'content'  => array(
			'Many paid media accounts struggle not because the product lacks demand, but because budgets are spread across too many overlapping campaigns and ad sets.',
			'## 1. Align campaign structure with commercial intent',
			'On Google Ads, separate high-intent searches from broader discovery terms. Each ad group should lead to a landing page that mirrors the searcher’s language.',
			'## 2. Treat creative as the main targeting lever on Meta',
			'Rather than micro-segmenting audiences, test distinct messaging angles inside a clean, consolidated campaign structure.',
		),
	),
	array(
		'title'    => 'Technical SEO Foundations Every Corporate Site Needs',
		'category' => 'SEO',
		'days_ago' => 8,
		'excerpt'  => 'Clean URL structures, semantic markup and fast page loads remain the highest-leverage organic investments.',
		'content'  => array(
			'Before chasing new keywords, make sure search engines can crawl, understand and load every important page.',
			'## Start with speed and structure',
			'Fast pages, clear headings and sensible internal links help both visitors and search engines.',
		),
	),
	array(
		'title'    => 'A Simple Content Calendar for Small Teams',
		'category' => 'Social Media',
		'days_ago' => 15,
		'excerpt'  => 'A simple calendar with three content pillars and two posting days a week keeps small teams consistent.',
		'content'  => array(
			'Most small businesses post inconsistently because planning feels like a big job. It does not have to be.',
			'## Three pillars, two days a week',
			'Pick three themes your customers care about and post on the same two days every week.',
		),
	),
);

foreach ( $loopin_samples as $loopin_sample ) {
	$loopin_term = term_exists( $loopin_sample['category'], 'category' );
	if ( ! $loopin_term ) {
		$loopin_term = wp_insert_term( $loopin_sample['category'], 'category' );
	}
	$loopin_term_id = is_array( $loopin_term ) ? (int) $loopin_term['term_id'] : (int) $loopin_term;

	$loopin_blocks = '';
	foreach ( $loopin_sample['content'] as $loopin_line ) {
		if ( 0 === strpos( $loopin_line, '## ' ) ) {
			$loopin_blocks .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( substr( $loopin_line, 3 ) ) . "</h2>\n<!-- /wp:heading -->\n\n";
		} else {
			$loopin_blocks .= "<!-- wp:paragraph -->\n<p>" . esc_html( $loopin_line ) . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
	}

	$loopin_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'     => 'post',
				'post_status'   => 'private',
				'post_title'    => $loopin_sample['title'],
				'post_excerpt'  => $loopin_sample['excerpt'],
				'post_content'  => trim( $loopin_blocks ),
				'post_date'     => gmdate( 'Y-m-d H:i:s', strtotime( '-' . $loopin_sample['days_ago'] . ' days' ) ),
				'post_category' => array( $loopin_term_id ),
				'meta_input'    => array( '_loopin_sample' => '1' ),
			)
		),
		true
	);

	if ( is_wp_error( $loopin_id ) ) {
		WP_CLI::warning( $loopin_id->get_error_message() );
		continue;
	}
	WP_CLI::log( 'Created (private): ' . $loopin_sample['title'] );
}

WP_CLI::success( 'Sample posts created. Only logged-in admins can see them.' );
