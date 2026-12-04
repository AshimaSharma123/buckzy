<?php
/**
 * Title: Product: Centered heading and four cards
 * Slug: buckzy/product-feature-cards
 * Categories: buckzy
 * Keywords: product, stablecoins, digital assets, cards, features
 * Description: Centered two-tone heading, subtitle and four bordered cards with an icon chip, title and text (Figma Final > Product page 1020:1047, y 1918-2666).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$buckzy_cards = array(
	array(
		'icon'  => 'assets/img/product/frontier-icon1.png',
		'title' => __( 'Instant on/off-ramp', 'buckzy' ),
		'text'  => __( 'Integrated API-first platform enabling seamless conversions between fiat and crypto and between different coins.', 'buckzy' ),
	),
	array(
		'icon'  => 'assets/img/product/frontier-icon2.png',
		'title' => __( 'Wallet-as-a-Service', 'buckzy' ),
		'text'  => __( 'Wallets-as-a-Service for secure, scalable asset management enabling seamless wallet creation, fund segregation, and efficient operations from thousands to millions of users.', 'buckzy' ),
	),
	array(
		'icon'  => 'assets/img/product/frontier-icon3.png',
		'title' => __( 'Global Liquidity', 'buckzy' ),
		'text'  => __( 'Access competitive liquidity rates for major traded cryptocurrencies through APIs.', 'buckzy' ),
	),
	array(
		'icon'  => 'assets/img/product/frontier-icon4.png',
		'title' => __( 'Institutional Digital Asset', 'buckzy' ),
		'text'  => __( 'Operate your digital asset treasury with robust security, policy controls, automated workflows, and ecosystem connectivity.', 'buckzy' ),
	),
);
?>
<!-- wp:group {"align":"full","className":"bz-product-cards","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-product-cards"><!-- wp:group {"className":"bz-product-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-wrap">

<!-- wp:heading {"textAlign":"center","className":"bz-product-title bz-product-title--center"} -->
<h2 class="wp-block-heading has-text-align-center bz-product-title bz-product-title--center"><?php echo esc_html__( 'The Frontier between', 'buckzy' ); ?> <span class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'Traditional Finance', 'buckzy' ); ?></span> <?php echo esc_html__( 'and', 'buckzy' ); ?> <span class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'Digital Assets', 'buckzy' ); ?></span></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"bz-product-text bz-product-cards__subtitle"} -->
<p class="has-text-align-center bz-product-text bz-product-cards__subtitle"><?php echo esc_html__( 'Enterprise-grade integrated banking, payments and digital asset wallet infrastructure with high security, scalability and reliability built for banks, fintechs and enterprises.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-product-cards__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-cards__grid">
<?php foreach ( $buckzy_cards as $buckzy_card ) : ?>
<!-- wp:group {"className":"bz-product-card","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-card"><!-- wp:group {"className":"bz-product-slot bz-product-slot--icon bz-product-slot--chip","layout":{"type":"default"}} -->
<div class="wp-block-group bz-product-slot bz-product-slot--icon bz-product-slot--chip"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( $buckzy_card['icon'] ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"bz-product-card__title"} -->
<h3 class="wp-block-heading bz-product-card__title"><?php echo esc_html( $buckzy_card['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-product-card__text"} -->
<p class="bz-product-card__text"><?php echo esc_html( $buckzy_card['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
