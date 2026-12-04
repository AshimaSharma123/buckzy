<?php
/**
 * Title: Contact Us: intro and form
 * Slug: buckzy/contact-hero
 * Categories: buckzy
 * Keywords: contact, form, email, location, support
 * Description: "CONTACT US" pill, heading "How can we help you?", intro, email and location rows on the left; the contact form card on the right (Figma Final > Contact Us).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Text as in Figma. The visible email keeps the Figma capitalisation
 * ("customersupport@Buckzy.net"); the mailto link is lower case (same rule as
 * the recruiting address on About Us). Change the texts here in the editor;
 * the form itself is the "Buckzy contact form" block (inc/contact.php).
 */
?>
<!-- wp:group {"align":"full","className":"bz-contact","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-contact"><!-- wp:group {"className":"bz-contact-wrap bz-contact__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-contact-wrap bz-contact__inner"><!-- wp:group {"className":"bz-contact__intro","layout":{"type":"default"}} -->
<div class="wp-block-group bz-contact__intro"><!-- wp:paragraph {"className":"bz-contact-pill"} -->
<p class="bz-contact-pill"><?php echo esc_html__( 'CONTACT US', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"bz-contact__title"} -->
<h1 class="wp-block-heading bz-contact__title"><?php echo esc_html__( 'How can we help', 'buckzy' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'you?', 'buckzy' ); ?></mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-contact__text"} -->
<p class="bz-contact__text"><?php echo esc_html__( 'Have a question, need support, or interested in partnering with us? We\'d love to hear from you.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-contact-details","layout":{"type":"default"}} -->
<div class="wp-block-group bz-contact-details"><!-- wp:group {"className":"bz-contact-detail bz-contact-detail--email","layout":{"type":"default"}} -->
<div class="wp-block-group bz-contact-detail bz-contact-detail--email"><!-- wp:paragraph {"className":"bz-contact-detail__label"} -->
<p class="bz-contact-detail__label"><?php echo esc_html__( 'EMAIL:', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bz-contact-detail__value"} -->
<p class="bz-contact-detail__value"><a href="mailto:customersupport@buckzy.net">customersupport@Buckzy.net</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-contact-detail bz-contact-detail--location","layout":{"type":"default"}} -->
<div class="wp-block-group bz-contact-detail bz-contact-detail--location"><!-- wp:paragraph {"className":"bz-contact-detail__label"} -->
<p class="bz-contact-detail__label"><?php echo esc_html__( 'LOCATION:', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bz-contact-detail__value"} -->
<p class="bz-contact-detail__value"><?php echo esc_html__( '100 King St W, Toronto, Ontario, Canada M5K2A1', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:buckzy/contact-form /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
