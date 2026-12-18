<?php
/**
 * "Enquiries" menu in WordPress: every contact form message is saved here.
 * Enquiries are private (never shown on the website) and cannot be created by
 * hand, only by the Contact form.
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fields saved with each enquiry: meta key => label.
 *
 * @return array<string, string>
 */
function loopin_enquiry_fields() {
	return array(
		'_loopin_name'    => __( 'Name', 'loopin' ),
		'_loopin_email'   => __( 'Email', 'loopin' ),
		'_loopin_phone'   => __( 'Phone', 'loopin' ),
		'_loopin_company' => __( 'Company', 'loopin' ),
		'_loopin_service' => __( 'Service', 'loopin' ),
		'_loopin_budget'  => __( 'Budget', 'loopin' ),
		'_loopin_message' => __( 'Message', 'loopin' ),
		'_loopin_page'    => __( 'Sent from', 'loopin' ),
	);
}

/**
 * Register the Enquiries list.
 */
function loopin_register_enquiries() {
	register_post_type(
		'loopin_enquiry',
		array(
			'labels'          => array(
				'name'          => __( 'Enquiries', 'loopin' ),
				'singular_name' => __( 'Enquiry', 'loopin' ),
				'menu_name'     => __( 'Enquiries', 'loopin' ),
				'all_items'     => __( 'All Enquiries', 'loopin' ),
				'edit_item'     => __( 'Enquiry', 'loopin' ),
				'search_items'  => __( 'Search Enquiries', 'loopin' ),
				'not_found'     => __( 'No enquiries yet.', 'loopin' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'show_in_rest'    => false,
			'menu_position'   => 25,
			'menu_icon'       => 'dashicons-email-alt',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'loopin_register_enquiries' );

/**
 * Columns in the Enquiries list.
 *
 * @param array $columns Default columns.
 * @return array
 */
function loopin_enquiry_columns( $columns ) {
	return array(
		'cb'              => $columns['cb'],
		'title'           => __( 'Enquiry', 'loopin' ),
		'loopin_email'    => __( 'Email', 'loopin' ),
		'loopin_phone'    => __( 'Phone', 'loopin' ),
		'loopin_service'  => __( 'Service', 'loopin' ),
		'date'            => __( 'Received', 'loopin' ),
	);
}
add_filter( 'manage_loopin_enquiry_posts_columns', 'loopin_enquiry_columns' );

/**
 * Fill the custom columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Enquiry ID.
 */
function loopin_enquiry_column_content( $column, $post_id ) {
	if ( 'loopin_email' === $column ) {
		$email = get_post_meta( $post_id, '_loopin_email', true );
		printf( '<a href="mailto:%1$s">%2$s</a>', esc_attr( $email ), esc_html( $email ) );
	} elseif ( 'loopin_phone' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_loopin_phone', true ) );
	} elseif ( 'loopin_service' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_loopin_service', true ) );
	}
}
add_action( 'manage_loopin_enquiry_posts_custom_column', 'loopin_enquiry_column_content', 10, 2 );

/**
 * Show the full enquiry on its own screen.
 */
function loopin_enquiry_meta_box() {
	add_meta_box(
		'loopin_enquiry_details',
		__( 'Enquiry details', 'loopin' ),
		'loopin_enquiry_meta_box_html',
		'loopin_enquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'loopin_enquiry_meta_box' );

/**
 * Enquiry details table.
 *
 * @param WP_Post $post Enquiry.
 */
function loopin_enquiry_meta_box_html( $post ) {
	echo '<table class="widefat striped"><tbody>';
	foreach ( loopin_enquiry_fields() as $key => $label ) {
		$value = (string) get_post_meta( $post->ID, $key, true );
		if ( '_loopin_email' === $key && $value ) {
			$value_html = sprintf( '<a href="mailto:%1$s">%2$s</a>', esc_attr( $value ), esc_html( $value ) );
		} elseif ( '_loopin_phone' === $key && $value ) {
			$value_html = sprintf( '<a href="tel:%1$s">%2$s</a>', esc_attr( preg_replace( '/[^0-9+]/', '', $value ) ), esc_html( $value ) );
		} else {
			$value_html = nl2br( esc_html( '' !== $value ? $value : 'Not given' ) );
		}
		printf( '<tr><th style="width:160px">%1$s</th><td>%2$s</td></tr>', esc_html( $label ), $value_html ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</tbody></table>';
	printf(
		'<p>%s</p>',
		esc_html( sprintf( /* translators: %s: date and time. */ __( 'Received: %s', 'loopin' ), get_the_date( 'j M Y, g:i a', $post ) ) )
	);
}

/**
 * Count of new (unread) enquiries next to the menu item.
 */
function loopin_enquiry_menu_badge() {
	global $menu;
	$unread = (int) wp_count_posts( 'loopin_enquiry' )->private;
	if ( ! $unread || ! is_array( $menu ) ) {
		return;
	}
	foreach ( $menu as $i => $item ) {
		if ( isset( $item[2] ) && 'edit.php?post_type=loopin_enquiry' === $item[2] ) {
			$menu[ $i ][0] .= sprintf( ' <span class="awaiting-mod count-%1$d"><span class="pending-count">%1$d</span></span>', $unread ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		}
	}
}
add_action( 'admin_menu', 'loopin_enquiry_menu_badge', 99 );

/**
 * Opening an enquiry marks it as read (status "publish" = read, "private" = new).
 */
function loopin_enquiry_mark_read() {
	$screen = get_current_screen();
	if ( ! $screen || 'loopin_enquiry' !== $screen->post_type || 'post' !== $screen->base ) {
		return;
	}
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $post_id && 'private' === get_post_status( $post_id ) && current_user_can( 'edit_post', $post_id ) ) {
		wp_update_post(
			array(
				'ID'          => $post_id,
				'post_status' => 'publish',
			)
		);
	}
}
add_action( 'current_screen', 'loopin_enquiry_mark_read' );
