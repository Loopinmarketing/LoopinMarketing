<?php
/**
 * Title: Blog post page
 * Slug: loopin/single-post
 * Inserter: no
 * Description: One blog post: back link, category, title, author, date, image, article, related posts and call to action.
 *
 * @package LoopIn
 */

?>
<!-- wp:group {"tagName":"article","align":"full","className":"loopin-section loopin-article","layout":{"type":"constrained"}} -->
<article class="wp-block-group alignfull loopin-section loopin-article"><!-- wp:group {"className":"loopin-article__head","layout":{"type":"default"}} -->
<div class="wp-block-group loopin-article__head"><!-- wp:paragraph {"className":"loopin-back"} -->
<p class="loopin-back"><a href="<?php echo esc_url( home_url( '/blogs/' ) ); ?>">← Back to Blogs</a></p>
<!-- /wp:paragraph -->

<!-- wp:post-terms {"term":"category","className":"loopin-article__category"} /-->

<!-- wp:post-title {"level":1,"className":"loopin-article__title"} /-->

<!-- wp:group {"className":"loopin-article__meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group loopin-article__meta"><!-- wp:paragraph -->
<p>By LoopIn Marketing Team</p>
<!-- /wp:paragraph -->

<!-- wp:post-date {"className":"loopin-with-readtime"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"aspectRatio":"16/9","className":"loopin-article__image"} /-->

<!-- wp:post-content {"className":"loopin-article__content","layout":{"type":"constrained"}} /--></article>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"loopin-section loopin-related","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-related"><!-- wp:heading {"align":"wide","className":"loopin-related__title"} -->
<h2 class="wp-block-heading alignwide loopin-related__title">Related <em>Articles</em></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":31,"query":{"perPage":2,"pages":1,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide","className":"loopin-related__query"} -->
<div class="wp-block-query alignwide loopin-related__query"><!-- wp:post-template {"className":"loopin-post-grid loopin-related__grid","layout":{"type":"grid","columnCount":2}} -->
<?php echo loopin_post_card_blocks( 3 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"loopin-no-posts"} -->
<p class="loopin-no-posts"></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"loopin/cta"} /-->
