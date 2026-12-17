<?php
/**
 * Title: Latest blogs
 * Slug: loopin/latest-blogs
 * Categories: loopin
 * Keywords: blog, posts, news, latest
 * Description: The 3 newest blog posts, updated automatically. Hidden while there are no posts.
 *
 * @package LoopIn
 */

?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-latest","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-latest"><!-- wp:group {"align":"wide","className":"loopin-latest__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide loopin-latest__head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Journal &amp; Perspectives</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Latest <em>Insights</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"loopin-more"} -->
<p class="loopin-more"><a href="<?php echo esc_url( home_url( '/blogs/' ) ); ?>">View All Blogs →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide","className":"loopin-latest__query"} -->
<div class="wp-block-query alignwide loopin-latest__query"><!-- wp:post-template {"className":"loopin-post-grid","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"loopin-card__image"} /-->

<!-- wp:group {"className":"loopin-card__meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group loopin-card__meta"><!-- wp:post-terms {"term":"category","className":"loopin-card__category"} /-->

<!-- wp:post-date /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true,"className":"loopin-card__title"} /-->

<!-- wp:post-excerpt {"excerptLength":22,"className":"loopin-card__excerpt"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"loopin-no-posts"} -->
<p class="loopin-no-posts"></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
