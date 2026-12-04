<?php
/**
 * Title: Product: Text and image (image right)
 * Slug: buckzy/product-split
 * Categories: buckzy
 * Keywords: product, fx, treasury, checklist, split
 * Description: Tinted band with heading, intro and check-mark list on the left and an illustration card on the right (Figma Final > Product page 1020:1047, FX and Treasury, y 2666-3392).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$buckzy_items = array(
	__( 'Multi Currency Management', 'buckzy' ),
	__( 'Liquidity Intelligence', 'buckzy' ),
	__( 'Risk Management', 'buckzy' ),
	__( 'Direct API integration for automated trading', 'buckzy' ),
	__( 'Unified Fiat + Crypto treasury management', 'buckzy' ),
	__( 'Intra company automated pooling', 'buckzy' ),
	__( 'FX Forward Contracts — Plan Ahead with Fixed Exchange Rates', 'buckzy' ),
);
?>
<!-- wp:group {"align":"full","className":"bz-product-split","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-product-split"><!-- wp:group {"className":"bz-product-wrap bz-product-split__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-wrap bz-product-split__inner">

<!-- wp:group {"className":"bz-product-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-split__text">

<!-- wp:heading {"className":"bz-product-title bz-product-split__title"} -->
<h2 class="wp-block-heading bz-product-title bz-product-split__title"><?php echo esc_html__( 'FX and Treasury', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-product-text bz-product-split__intro"} -->
<p class="bz-product-text bz-product-split__intro"><?php echo esc_html__( 'Manage multiple currencies, improve liquidity, and reduce financial risk with powerful FX and treasury infrastructure covering traditional and digital assets, built for the enterprise.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"bz-product-checklist"} -->
<ul class="wp-block-list bz-product-checklist">
<?php foreach ( $buckzy_items as $buckzy_item ) : ?>
<!-- wp:list-item -->
<li><?php echo esc_html( $buckzy_item ); ?></li>
<!-- /wp:list-item -->
<?php endforeach; ?>
</ul>
<!-- /wp:list -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-product-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-split__media"><!-- wp:group {"className":"bz-product-slot bz-product-slot--split","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-slot bz-product-slot--split"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/product/FX-right-img.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
