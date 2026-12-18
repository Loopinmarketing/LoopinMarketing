<?php
/**
 * Title: Blogs page
 * Slug: loopin/blog-home
 * Inserter: no
 * Description: Blogs page body: intro, featured newest post, category buttons and the post grid.
 *
 * @package Loopin
 */

?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-page-intro","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-page-intro"><!-- wp:group {"align":"wide","className":"loopin-page-intro__inner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide loopin-page-intro__inner"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">The Loopin Blog</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Stories, Ideas &amp; <em>Perspectives.</em></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-page-intro__text"} -->
<p class="loopin-page-intro__text">Discover interesting articles, fresh ideas, useful insights and perspectives on topics that matter. Explore new thoughts, learn something different and stay curious.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"loopin-page-intro__tagline"} -->
<p class="loopin-page-intro__tagline">Read. Explore. Discover.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"loopin-section loopin-featured","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-featured"><!-- wp:query {"queryId":21,"query":{"perPage":1,"pages":1,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"loopin-featured__list"} -->
<!-- wp:columns {"verticalAlignment":"center","className":"loopin-featured__columns"} -->
<div class="wp-block-columns are-vertically-aligned-center loopin-featured__columns"><!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"loopin-featured__image"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:group {"className":"loopin-card__meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group loopin-card__meta"><!-- wp:post-terms {"term":"category","prefix":"Featured · ","className":"loopin-card__category"} /-->

<!-- wp:post-date {"className":"loopin-with-readtime"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":2,"isLink":true,"className":"loopin-featured__title"} /-->

<!-- wp:post-excerpt {"excerptLength":36,"className":"loopin-card__excerpt"} /-->

<!-- wp:paragraph {"className":"loopin-card__author"} -->
<p class="loopin-card__author">By Loopin Marketing Team</p>
<!-- /wp:paragraph -->

<!-- wp:read-more {"content":"Read More →","className":"loopin-read-more"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"loopin-section loopin-blog-list","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-blog-list"><!-- wp:categories {"align":"wide","className":"loopin-filter"} /-->

<!-- wp:query {"queryId":22,"query":{"inherit":true},"align":"wide","className":"loopin-blog-query"} -->
<div class="wp-block-query alignwide loopin-blog-query"><!-- wp:post-template {"className":"loopin-post-grid loopin-blog-grid","layout":{"type":"grid","columnCount":3}} -->
<?php echo loopin_post_card_blocks( 3 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:post-template -->

<!-- wp:query-pagination {"className":"loopin-pagination","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous {"label":"← Newer"} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":"Older →"} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"loopin-empty"} -->
<p class="loopin-empty">New articles are on their way. Check back soon.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
