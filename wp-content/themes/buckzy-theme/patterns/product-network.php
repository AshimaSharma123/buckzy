<?php
/**
 * Title: Product: Network card and map
 * Slug: buckzy/product-network
 * Categories: buckzy
 * Keywords: product, network, payout, payin, map
 * Description: Payout & Payin Network card (icon, line graphic, text, two figures) beside the world map (Figma Final > Product page 1020:1047, y 698-1132).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"bz-product-network","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-product-network"><!-- wp:group {"className":"bz-product-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-wrap">

<!-- wp:group {"className":"bz-product-network__card","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-network__card">

<!-- wp:group {"className":"bz-product-slot bz-product-slot--network-lines","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-slot bz-product-slot--network-lines"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/product/payout-right.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-product-slot bz-product-slot--icon bz-product-slot--network-icon","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-slot bz-product-slot--icon bz-product-slot--network-icon"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/product/payout-handicon.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":2,"className":"bz-product-network__title"} -->
<h2 class="wp-block-heading bz-product-network__title"><?php echo esc_html__( 'Payout & Payin Network', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-product-network__text"} -->
<p class="bz-product-network__text"><?php echo esc_html__( 'Buckzy’s API-first payment platform enables global pay-ins and payouts with real time payments, bank transfers, SWIFT, Stablecoin and push to card capabilities.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-product-network__figures","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-network__figures"><!-- wp:group {"className":"bz-product-figure","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-figure"><!-- wp:paragraph {"className":"bz-product-figure__value"} -->
<p class="bz-product-figure__value">150+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bz-product-figure__label"} -->
<p class="bz-product-figure__label"><?php echo esc_html__( 'Payouts', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-product-figure","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-figure"><!-- wp:paragraph {"className":"bz-product-figure__value"} -->
<p class="bz-product-figure__value">50+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bz-product-figure__label"} -->
<p class="bz-product-figure__label"><?php echo esc_html__( 'Collections', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-product-slot bz-product-slot--network-map","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-slot bz-product-slot--network-map"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/product/payout-section-map.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
