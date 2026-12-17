<?php
/**
 * LoopIn theme setup.
 *
 * @package LoopIn
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LOOPIN_VERSION', '0.1.0' );

/**
 * Theme supports.
 */
function loopin_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	add_editor_style( 'assets/css/theme.css' );
}
add_action( 'after_setup_theme', 'loopin_setup' );

/**
 * Front-end styles.
 */
function loopin_enqueue_assets() {
	wp_enqueue_style(
		'loopin-theme',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		LOOPIN_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'loopin_enqueue_assets' );
