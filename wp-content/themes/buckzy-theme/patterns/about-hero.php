<?php
/**
 * Title: About Us: hero
 * Slug: buckzy/about-hero
 * Categories: buckzy
 * Keywords: about, hero, founded, intro
 * Description: Light-blue band (#f3f6ff): "FOUNDED IN 2019" pill, centred h1 "Real-Time Payments. Embedded Finance. Global Scale." and intro (Figma Final > About Us 1296:5370, y 89-526).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Text is copied as it appears in Figma, including "Buckzy payments i nc"
 * (suspected typo, kept for confirmation: docs/ABOUT-IMPLEMENTATION.md).
 */
?>
<!-- wp:group {"align":"full","className":"bz-about-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-about-hero"><!-- wp:group {"className":"bz-about-wrap bz-about-hero__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-wrap bz-about-hero__inner"><!-- wp:paragraph {"className":"bz-about-pill"} -->
<p class="bz-about-pill"><?php echo esc_html__( 'FOUNDED IN 2019', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"bz-about-hero__title"} -->
<h1 class="wp-block-heading bz-about-hero__title"><?php echo esc_html__( 'Real-Time Payments. Embedded Finance. Global Scale.', 'buckzy' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-about-hero__lead"} -->
<p class="bz-about-hero__lead"><?php echo esc_html__( 'Buckzy payments i nc was created with a vision to transform cross-border payments into a real-time payment scheme network, supporting global business. Within a short span of time, Buckzy has grown to become a global leader in enabling cross-border payments and related financial services company.', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
