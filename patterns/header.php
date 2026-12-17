<?php
/**
 * Title: Header
 * Slug: loopin/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package LoopIn
 */

$loopin_home = home_url( '/' );
?>
<!-- wp:group {"tagName":"div","className":"loopin-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group loopin-header"><!-- wp:group {"align":"wide","className":"loopin-header__inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide loopin-header__inner"><!-- wp:paragraph {"className":"loopin-logo"} -->
<p class="loopin-logo"><a href="<?php echo esc_url( $loopin_home ); ?>"><img class="loopin-logo__mark" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-mark.svg' ) ); ?>" alt="" width="44" height="22"><strong>LOOPIN</strong> MARKETING</a></p>
<!-- /wp:paragraph -->

<!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"black","overlayTextColor":"white","className":"loopin-nav","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:navigation-link {"label":"Home","url":"<?php echo esc_url( $loopin_home ); ?>","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"Services","url":"<?php echo esc_url( home_url( '/services/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"Blogs","url":"<?php echo esc_url( home_url( '/blogs/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"Contact","url":"<?php echo esc_url( home_url( '/contact/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"Let’s Talk →","url":"<?php echo esc_url( home_url( '/contact/' ) ); ?>","kind":"custom","isTopLevelLink":true,"className":"loopin-nav__cta"} /-->
<!-- /wp:navigation -->

<!-- wp:buttons {"className":"loopin-header__cta"} -->
<div class="wp-block-buttons loopin-header__cta"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Let’s Talk →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
