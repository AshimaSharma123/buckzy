<?php
/**
 * Title: Product: Image and text (image left, button)
 * Slug: buckzy/product-split-reverse
 * Categories: buckzy
 * Keywords: product, card issuing, checklist, split, button
 * Description: Tinted band (alternate tint, modifier bz-product-split--alt) with an illustration card on the left and heading, intro, check-mark list and button on the right (Figma Final > Product page 1020:1047, Card Issuing, y 3392-4118). The button has no link until a destination is approved (D7).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$buckzy_items = array(
	__( 'Instantly issue virtual and start using your cards', 'buckzy' ),
	__( 'Implement granular spend controls', 'buckzy' ),
	__( 'Configure cards with open APIs', 'buckzy' ),
	__( 'Customize or brand your physical cards', 'buckzy' ),
	__( 'Tokenize & integrate cards into digital wallets', 'buckzy' ),
	__( 'Manage your card program from an integrated portal', 'buckzy' ),
);
?>
<!-- wp:group {"align":"full","className":"bz-product-split bz-product-split--reverse bz-product-split--alt","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-product-split bz-product-split--reverse bz-product-split--alt"><!-- wp:group {"className":"bz-product-wrap bz-product-split__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-wrap bz-product-split__inner">

<!-- wp:group {"className":"bz-product-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-split__media"><!-- wp:group {"className":"bz-product-slot bz-product-slot--split","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-slot bz-product-slot--split"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/product/unified-left-img.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-product-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-split__text">

<!-- wp:heading {"className":"bz-product-title bz-product-split__title"} -->
<h2 class="wp-block-heading bz-product-title bz-product-split__title"><?php echo esc_html__( 'Unified Expense & Card Issuing Platform', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-product-text bz-product-split__intro"} -->
<p class="bz-product-text bz-product-split__intro"><?php echo esc_html__( 'Using Buckzy’s card issuing platform, build an expense management program for businesses to spend using credit, earned funds, or Stablecoin balances. Customize virtual or physical cards, apply your branding, and control card usage.', 'buckzy' ); ?></p>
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

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-bz-primary"} -->
<div class="wp-block-button is-style-bz-primary"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Get Started', 'buckzy' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
