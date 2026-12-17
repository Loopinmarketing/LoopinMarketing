<?php
/**
 * Title: Blog category page
 * Slug: loopin/blog-archive
 * Inserter: no
 * Description: Category (and other archive) pages: title, category buttons and the post grid.
 *
 * @package LoopIn
 */

?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-page-intro","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-page-intro"><!-- wp:group {"align":"wide","className":"loopin-page-intro__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-page-intro__inner"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Journal &amp; Perspectives</p>
<!-- /wp:paragraph -->

<!-- wp:query-title {"type":"archive","showPrefix":false} /-->

<!-- wp:term-description {"className":"loopin-page-intro__text"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"loopin-section loopin-blog-list","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-blog-list"><!-- wp:categories {"align":"wide","className":"loopin-filter"} /-->

<!-- wp:query {"queryId":23,"query":{"inherit":true},"align":"wide","className":"loopin-blog-query"} -->
<div class="wp-block-query alignwide loopin-blog-query"><!-- wp:post-template {"className":"loopin-post-grid","layout":{"type":"grid","columnCount":3}} -->
<?php echo loopin_post_card_blocks( 3 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:post-template -->

<!-- wp:query-pagination {"className":"loopin-pagination","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous {"label":"← Newer"} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":"Older →"} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"loopin-empty"} -->
<p class="loopin-empty">No articles here yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
