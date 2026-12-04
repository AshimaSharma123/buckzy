<?php
/**
 * Title: Product: Dark feature band
 * Slug: buckzy/product-feature-dark
 * Categories: buckzy
 * Keywords: product, embedded banking, dark, features, list
 * Description: Full-width navy band with heading, intro and four icon rows; the visual (flags and dashboard) is one exported image (Figma Final > Product page 1020:1047, y 1216-1918).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$buckzy_rows = array(
	array(
		'icon'  => 'assets/img/product/embedded-Vector1.png',
		'title' => __( 'Named Bank Accounts / IBANs', 'buckzy' ),
		'text'  => __( 'Issue dedicated accounts in major currencies.', 'buckzy' ),
	),
	array(
		'icon'  => 'assets/img/product/embedded-icon-2.png',
		'title' => __( 'Virtual Accounts', 'buckzy' ),
		'text'  => __( 'Reconcile and segregate funds at scale.', 'buckzy' ),
	),
	array(
		'icon'  => 'assets/img/product/embedded-icon-3.png',
		'title' => __( 'Money Market Accounts', 'buckzy' ),
		'text'  => __( 'Yield-bearing balances with daily liquidity.', 'buckzy' ),
	),
	array(
		'icon'  => 'assets/img/product/embedded-icon-4.png',
		'title' => __( 'FX & Treasury Solutions', 'buckzy' ),
		'text'  => __( 'Mid-market FX with hedging and sweeps.', 'buckzy' ),
	),
);
?>
<!-- wp:group {"align":"full","className":"bz-product-dark","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-product-dark"><!-- wp:group {"className":"bz-product-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-wrap">

<!-- wp:group {"className":"bz-product-dark__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-dark__text">

<!-- wp:heading {"className":"bz-product-title bz-product-title--light"} -->
<h2 class="wp-block-heading bz-product-title bz-product-title--light"><?php echo esc_html__( 'Embedded Banking', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-product-dark__intro"} -->
<p class="bz-product-dark__intro"><?php echo esc_html__( 'Named multi-currency Fiat accounts for non-resident regulated entities, corporates and individuals for first and third-party payouts and collections.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-product-dark__rows","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-dark__rows">
<?php foreach ( $buckzy_rows as $buckzy_row ) : ?>
<!-- wp:group {"className":"bz-product-row","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-row"><!-- wp:group {"className":"bz-product-slot bz-product-slot--icon bz-product-slot--row-icon","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-slot bz-product-slot--icon bz-product-slot--row-icon"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( $buckzy_row['icon'] ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"bz-product-row__title"} -->
<h3 class="wp-block-heading bz-product-row__title"><?php echo esc_html( $buckzy_row['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-product-row__text"} -->
<p class="bz-product-row__text"><?php echo esc_html( $buckzy_row['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-product-slot bz-product-slot--dark-visual","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-slot bz-product-slot--dark-visual"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/product/embedded-section-rightimg.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
