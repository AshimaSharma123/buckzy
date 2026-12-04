<?php
/**
 * Title: Newsletter band
 * Slug: buckzy/newsletter-band
 * Categories: buckzy
 * Keywords: newsletter, subscribe, email, insights, blog
 * Description: Lavender-to-pink band: "Get insights delivered directly to your inbox", subtitle, and an email field with a Subscribe button (Figma Final > About Us and Our Blogs). The email field and Subscribe button are a working sign-up form (block buckzy/newsletter-form).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Reusable on any page (styles: assets/css/newsletter.css, loaded on the About
 * Us template and on any page whose content contains this band).
 *
 * Sign-up form: block buckzy/newsletter-form (inc/newsletter.php). Sign-ups
 * are stored under Subscribers in the dashboard.
 */
?>
<!-- wp:group {"align":"full","className":"bz-newsletter","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-newsletter"><!-- wp:group {"className":"bz-newsletter__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-newsletter__inner"><!-- wp:group {"className":"bz-newsletter__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-newsletter__text"><!-- wp:heading {"className":"bz-newsletter__title"} -->
<h2 class="wp-block-heading bz-newsletter__title"><?php echo esc_html__( 'Get insights delivered', 'buckzy' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'directly to your inbox', 'buckzy' ); ?></mark></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-newsletter__lead"} -->
<p class="bz-newsletter__lead"><?php echo esc_html__( 'Join 10,000+ subscribers receiving the latest updates.', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buckzy/newsletter-form /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
