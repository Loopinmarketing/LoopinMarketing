<?php
/**
 * Title: Contact page
 * Slug: loopin/contact-page
 * Categories: loopin
 * Inserter: no
 * Description: Contact page: heading, intro and contact details on the left, the enquiry form on the right. On phones the form comes before the details.
 *
 * @package Loopin
 */

?>
<!-- wp:group {"align":"full","className":"loopin-section loopin-contact","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull loopin-section loopin-contact"><!-- wp:columns {"align":"wide","className":"loopin-contact__columns"} -->
<div class="wp-block-columns alignwide loopin-contact__columns"><!-- wp:column {"width":"40%","className":"loopin-contact__info"} -->
<div class="wp-block-column loopin-contact__info" style="flex-basis:40%"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Contact</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Let’s Start a <em>Conversation.</em></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"loopin-contact__intro"} -->
<p class="loopin-contact__intro">Tell us about your business, your current marketing channels, and what you are looking to achieve. We reply within one business day.</p>
<!-- /wp:paragraph -->

<!-- wp:separator {"className":"loopin-contact__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity loopin-contact__rule"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"className":"loopin-contact__label"} -->
<p class="loopin-contact__label">Email</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"loopin-contact__value"} -->
<p class="loopin-contact__value"><a href="mailto:<?php echo esc_attr( loopin_contact( 'email' ) ); ?>"><?php echo esc_html( loopin_contact( 'email' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"loopin-contact__label"} -->
<p class="loopin-contact__label">Phone</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"loopin-contact__value"} -->
<p class="loopin-contact__value"><a href="tel:<?php echo esc_attr( loopin_contact( 'phone_link' ) ); ?>"><?php echo esc_html( loopin_contact( 'phone' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"loopin-contact__label"} -->
<p class="loopin-contact__label">WhatsApp</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"loopin-contact__value"} -->
<p class="loopin-contact__value"><a href="<?php echo esc_url( loopin_contact( 'whatsapp' ) ); ?>" target="_blank" rel="noreferrer noopener"><?php echo esc_html( loopin_contact( 'whatsapp_label' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"loopin-contact__label"} -->
<p class="loopin-contact__label">Instagram</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"loopin-contact__value"} -->
<p class="loopin-contact__value"><a href="<?php echo esc_url( loopin_contact( 'instagram' ) ); ?>" target="_blank" rel="noreferrer noopener"><?php echo esc_html( loopin_contact( 'instagram_handle' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"loopin-contact__label"} -->
<p class="loopin-contact__label">LinkedIn</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"loopin-contact__value"} -->
<p class="loopin-contact__value"><a href="<?php echo esc_url( loopin_contact( 'linkedin' ) ); ?>" target="_blank" rel="noreferrer noopener"><?php echo esc_html( loopin_contact( 'linkedin_name' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:group {"anchor":"contact-form","className":"is-style-card loopin-contact__card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card loopin-contact__card" id="contact-form"><!-- wp:shortcode -->
[loopin_contact_form]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
