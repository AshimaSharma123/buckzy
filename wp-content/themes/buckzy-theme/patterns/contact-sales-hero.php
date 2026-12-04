<?php
/**
 * Title: Contact Sales: intro and form
 * Slug: buckzy/contact-sales-hero
 * Categories: buckzy
 * Keywords: contact, sales, partnership, form, enquiry
 * Description: "LET'S TALK" pill, heading "Let's Build Something Great Together", intro and partnerships email on the left; the sales form card on the right (Figma Final > Contact Us for sales).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Same layout and classes as buckzy/contact-hero (styles: assets/css/contact.css),
 * with the Figma "Contact Us for sales" text. The form is the "Buckzy contact
 * form" block with the "sales" variant (inc/contact.php). The visible email
 * keeps the Figma capitalisation; the mailto link is lower case.
 */
?>
<!-- wp:group {"align":"full","className":"bz-contact bz-contact--sales","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-contact bz-contact--sales"><!-- wp:group {"className":"bz-contact-wrap bz-contact__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-contact-wrap bz-contact__inner"><!-- wp:group {"className":"bz-contact__intro","layout":{"type":"default"}} -->
<div class="wp-block-group bz-contact__intro"><!-- wp:paragraph {"className":"bz-contact-pill"} -->
<p class="bz-contact-pill"><?php echo esc_html__( 'LET\'S TALK', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"bz-contact__title"} -->
<h1 class="wp-block-heading bz-contact__title"><?php echo esc_html__( 'Let\'s Build Something Great', 'buckzy' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'Together', 'buckzy' ); ?></mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-contact__text"} -->
<p class="bz-contact__text"><?php echo esc_html__( 'Please share a bit more information about your company to help make our chat more productive.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-contact-details","layout":{"type":"default"}} -->
<div class="wp-block-group bz-contact-details"><!-- wp:group {"className":"bz-contact-detail bz-contact-detail--email","layout":{"type":"default"}} -->
<div class="wp-block-group bz-contact-detail bz-contact-detail--email"><!-- wp:paragraph {"className":"bz-contact-detail__label"} -->
<p class="bz-contact-detail__label"><?php echo esc_html__( 'EMAIL:', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bz-contact-detail__value"} -->
<p class="bz-contact-detail__value"><a href="mailto:partnerships@buckzy.net">partnerships@Buckzy.net</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:buckzy/contact-form {"variant":"sales"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
