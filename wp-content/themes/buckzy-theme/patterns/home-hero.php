<?php
/**
 * Title: Home: hero
 * Slug: buckzy/home-hero
 * Categories: buckzy
 * Keywords: home, hero
 * Description: Homepage hero slider (assets/js/home.js). Each slide (.bz-hero-slide) holds its own eyebrow, heading, CTA button and image, so the arrow chips change the whole slide. Slide 1 is the approved Figma hero (hex graphic 1020:626); slides 2-4 are labelled placeholders until the approved copy and images exist (docs/DECISIONS.md D4).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"className":"bz-hero","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-hero"><!-- wp:group {"className":"bz-hero__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-hero__inner"><!-- wp:group {"className":"bz-hero-slider","layout":{"type":"default"}} -->
<div class="wp-block-group bz-hero-slider"><!-- wp:group {"className":"bz-hero-slide","layout":{"type":"default"}} -->
<div class="wp-block-group bz-hero-slide"><!-- wp:group {"className":"bz-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-hero__text"><!-- wp:paragraph {"className":"bz-hero__eyebrow"} -->
<p class="bz-hero__eyebrow"><?php echo esc_html__( 'Global Banking, Payments & Digital Assets Infrastructure', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"bz-hero__title"} -->
<h1 class="wp-block-heading bz-hero__title"><?php echo esc_html__( 'Super charge', 'buckzy' ); ?> <span class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'your business', 'buckzy' ); ?></span> <?php echo esc_html__( 'with Enterprise grade banking and', 'buckzy' ); ?> <span class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'faster payments', 'buckzy' ); ?></span></h1>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-bz-primary"} -->
<div class="wp-block-button is-style-bz-primary"><a class="wp-block-button__link wp-element-button"<?php echo buckzy_page_url( 'products' ) ? ' href="' . esc_url( buckzy_page_url( 'products' ) ) . '"' : ''; ?>><?php echo esc_html__( 'Learn More', 'buckzy' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-slot bz-slot--hero-hex bz-hero__media","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--hero-hex bz-hero__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home/hero-hex-graphic.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-hero-slide bz-hero-slide--placeholder","layout":{"type":"default"}} -->
<div class="wp-block-group bz-hero-slide bz-hero-slide--placeholder"><!-- wp:group {"className":"bz-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-hero__text"><!-- wp:paragraph {"className":"bz-hero__eyebrow"} -->
<p class="bz-hero__eyebrow"><?php echo esc_html__( 'PLACEHOLDER: slide 2 eyebrow', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"bz-hero__title"} -->
<h2 class="wp-block-heading bz-hero__title"><?php echo esc_html__( 'PLACEHOLDER: slide 2 heading. Replace with the approved copy.', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-bz-primary"} -->
<div class="wp-block-button is-style-bz-primary"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'PLACEHOLDER: CTA', 'buckzy' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-slot bz-slot--hero-hex bz-hero__media","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--hero-hex bz-hero__media"><!-- wp:paragraph {"className":"bz-slot__label"} -->
<p class="bz-slot__label"><?php echo esc_html__( 'PLACEHOLDER: hero slide 2 image. Replace with the approved Figma export (463 x 474, transparent PNG).', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-hero-slide bz-hero-slide--placeholder","layout":{"type":"default"}} -->
<div class="wp-block-group bz-hero-slide bz-hero-slide--placeholder"><!-- wp:group {"className":"bz-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-hero__text"><!-- wp:paragraph {"className":"bz-hero__eyebrow"} -->
<p class="bz-hero__eyebrow"><?php echo esc_html__( 'PLACEHOLDER: slide 3 eyebrow', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"bz-hero__title"} -->
<h2 class="wp-block-heading bz-hero__title"><?php echo esc_html__( 'PLACEHOLDER: slide 3 heading. Replace with the approved copy.', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-bz-primary"} -->
<div class="wp-block-button is-style-bz-primary"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'PLACEHOLDER: CTA', 'buckzy' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-slot bz-slot--hero-hex bz-hero__media","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--hero-hex bz-hero__media"><!-- wp:paragraph {"className":"bz-slot__label"} -->
<p class="bz-slot__label"><?php echo esc_html__( 'PLACEHOLDER: hero slide 3 image. Replace with the approved Figma export (463 x 474, transparent PNG).', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-hero-slide bz-hero-slide--placeholder","layout":{"type":"default"}} -->
<div class="wp-block-group bz-hero-slide bz-hero-slide--placeholder"><!-- wp:group {"className":"bz-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-hero__text"><!-- wp:paragraph {"className":"bz-hero__eyebrow"} -->
<p class="bz-hero__eyebrow"><?php echo esc_html__( 'PLACEHOLDER: slide 4 eyebrow', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"bz-hero__title"} -->
<h2 class="wp-block-heading bz-hero__title"><?php echo esc_html__( 'PLACEHOLDER: slide 4 heading. Replace with the approved copy.', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-bz-primary"} -->
<div class="wp-block-button is-style-bz-primary"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'PLACEHOLDER: CTA', 'buckzy' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-slot bz-slot--hero-hex bz-hero__media","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--hero-hex bz-hero__media"><!-- wp:paragraph {"className":"bz-slot__label"} -->
<p class="bz-slot__label"><?php echo esc_html__( 'PLACEHOLDER: hero slide 4 image. Replace with the approved Figma export (463 x 474, transparent PNG).', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-hero__chips","layout":{"type":"default"}} -->
<div class="wp-block-group bz-hero__chips"><!-- wp:group {"className":"bz-chip bz-chip--prev","layout":{"type":"default"}} -->
<div class="wp-block-group bz-chip bz-chip--prev"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-chip bz-chip--next","layout":{"type":"default"}} -->
<div class="wp-block-group bz-chip bz-chip--next"></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
