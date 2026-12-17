<?php
/**
 * Blog helpers: read time, image placeholder and the category filter buttons.
 *
 * @package LoopIn
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Minutes needed to read a post (about 200 words a minute, at least 1).
 *
 * @param int $post_id Post ID.
 * @return int
 */
function loopin_read_minutes( $post_id ) {
	$words = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Does a block carry one of our class names?
 *
 * @param array  $block     Parsed block.
 * @param string $class_name Class to look for.
 * @return bool
 */
function loopin_block_has_class( $block, $class_name ) {
	$classes = isset( $block['attrs']['className'] ) ? explode( ' ', $block['attrs']['className'] ) : array();
	return in_array( $class_name, $classes, true );
}

/**
 * Small additions to blog blocks:
 * - Post date with class "loopin-with-readtime" gets " · 3 min read" after it.
 * - Featured image with class "loopin-card__image" or "loopin-featured__image"
 *   shows the gold LoopIn mark on a dark box when the post has no image.
 * - Categories list with class "loopin-filter" gets an "All" button first.
 *
 * @param string   $content Rendered block HTML.
 * @param array    $block   Parsed block.
 * @param WP_Block $instance Block instance (gives the current post).
 * @return string
 */
function loopin_blog_render_block( $content, $block, $instance ) {
	$name    = isset( $block['blockName'] ) ? $block['blockName'] : '';
	$post_id = isset( $instance->context['postId'] ) ? (int) $instance->context['postId'] : 0;

	if ( 'core/post-date' === $name && $post_id && loopin_block_has_class( $block, 'loopin-with-readtime' ) && $content ) {
		$minutes = loopin_read_minutes( $post_id );
		/* translators: %d: minutes. */
		$label   = sprintf( _n( '%d min read', '%d min read', $minutes, 'loopin' ), $minutes );
		$content = preg_replace( '#</div>\s*$#', '<span class="loopin-readtime"> · ' . esc_html( $label ) . '</span></div>', $content, 1 );
	}

	if ( 'core/post-featured-image' === $name && $post_id && '' === trim( $content )
		&& ( loopin_block_has_class( $block, 'loopin-card__image' ) || loopin_block_has_class( $block, 'loopin-featured__image' ) ) ) {
		$classes = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		$content = sprintf(
			'<figure class="wp-block-post-featured-image %1$s loopin-placeholder"><a href="%2$s" tabindex="-1" aria-hidden="true"><img src="%3$s" alt="" width="64" height="32"></a></figure>',
			esc_attr( $classes ),
			esc_url( get_permalink( $post_id ) ),
			esc_url( get_theme_file_uri( 'assets/images/logo-mark.svg' ) )
		);
	}

	if ( 'core/categories' === $name && loopin_block_has_class( $block, 'loopin-filter' ) ) {
		$blog_url  = get_permalink( (int) get_option( 'page_for_posts' ) );
		$blog_url  = $blog_url ? $blog_url : home_url( '/blogs/' );
		$all_class = is_home() ? 'cat-item cat-item-all current-cat' : 'cat-item cat-item-all';
		$all_item  = sprintf(
			'<li class="%1$s"><a href="%2$s"%3$s>%4$s</a></li>',
			esc_attr( $all_class ),
			esc_url( $blog_url ),
			is_home() ? ' aria-current="page"' : '',
			esc_html__( 'All', 'loopin' )
		);
		$content   = preg_replace( '#(<ul[^>]*>)#', '$1' . $all_item, $content, 1 );
	}

	return $content;
}
add_filter( 'render_block', 'loopin_blog_render_block', 10, 3 );

/**
 * Blog lists show 9 posts a page, so the grid fills 3 full rows.
 * (Settings -> Reading can still change it.)
 */
function loopin_blog_defaults() {
	if ( false === get_option( 'loopin_blog_defaults_set' ) ) {
		update_option( 'posts_per_page', 9 );
		update_option( 'loopin_blog_defaults_set', 1 );
	}
}
add_action( 'after_switch_theme', 'loopin_blog_defaults' );

/**
 * Block markup for one blog card (used inside a Query Loop's post template):
 * image, category + date + read time, title, excerpt, author and "Read More".
 *
 * @param string $heading_level Heading level for the title, e.g. 3.
 * @return string
 */
function loopin_post_card_blocks( $heading_level = 3 ) {
	$level = (int) $heading_level;
	return '<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"loopin-card__image"} /-->

<!-- wp:group {"className":"loopin-card__meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group loopin-card__meta"><!-- wp:post-terms {"term":"category","className":"loopin-card__category"} /-->

<!-- wp:post-date {"className":"loopin-with-readtime"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":' . $level . ',"isLink":true,"className":"loopin-card__title"} /-->

<!-- wp:post-excerpt {"excerptLength":24,"className":"loopin-card__excerpt"} /-->

<!-- wp:paragraph {"className":"loopin-card__author"} -->
<p class="loopin-card__author">By LoopIn Marketing Team</p>
<!-- /wp:paragraph -->

<!-- wp:read-more {"content":"Read More →","className":"loopin-read-more"} /-->';
}

/**
 * Logged-in admins also see their Private posts in the blog lists (featured
 * post, Home "Latest" and the grid), so a post can be checked in place before
 * it is published. Visitors only ever see published posts.
 *
 * @param array $query Query vars built from a Query Loop block.
 * @return array
 */
function loopin_query_loop_show_private_to_admins( $query ) {
	if ( is_user_logged_in() && current_user_can( 'read_private_posts' ) ) {
		$query['post_status'] = array( 'publish', 'private' );
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'loopin_query_loop_show_private_to_admins' );

/**
 * "Related Articles" (Query Loop with class "loopin-related__query") on a blog
 * post: the newest posts from the same category, never the post being read.
 * If the category has too few, other recent posts fill the gap.
 *
 * @param array    $query Query vars built from the Query Loop block.
 * @param WP_Block $block The Query Loop block.
 * @return array
 */
function loopin_related_posts_query( $query, $block ) {
	$class = isset( $block->parsed_block['attrs']['className'] ) ? $block->parsed_block['attrs']['className'] : '';
	if ( false === strpos( $class, 'loopin-related__query' ) || ! is_singular( 'post' ) ) {
		return $query;
	}

	$current = get_queried_object_id();
	$wanted  = isset( $query['posts_per_page'] ) ? (int) $query['posts_per_page'] : 2;
	$cats    = wp_get_post_categories( $current );
	$status  = isset( $query['post_status'] ) ? $query['post_status'] : 'publish';

	$same = $cats ? get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => $status,
			'category__in'   => $cats,
			'post__not_in'   => array( $current ),
			'posts_per_page' => $wanted,
			'fields'         => 'ids',
		)
	) : array();

	if ( count( $same ) < $wanted ) {
		$same = array_merge(
			$same,
			get_posts(
				array(
					'post_type'      => 'post',
					'post_status'    => $status,
					'post__not_in'   => array_merge( array( $current ), $same ),
					'posts_per_page' => $wanted - count( $same ),
					'fields'         => 'ids',
				)
			)
		);
	}

	$query['post__in']     = $same ? $same : array( 0 );
	$query['orderby']      = 'post__in';
	$query['post__not_in'] = array( $current );
	unset( $query['offset'] );

	return $query;
}
add_filter( 'query_loop_block_query_vars', 'loopin_related_posts_query', 20, 2 );
