<?php
/**
 * Title: About Us: Powering Modern Financial Infrastructure
 * Slug: buckzy/about-powering
 * Categories: buckzy
 * Keywords: about, powering, infrastructure, cards
 * Description: White section: heading left, intro right, four pale-blue cards (Cross-Border Payments, Banking-as-a-Service, API-First Infrastructure, Digital Assets) (Figma Final > About Us 1296:5370, y 526-1126).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * The heading reads "Powering Modern Financial Ser Infrastructure" in Figma
 * (suspected truncation of "Services"). Kept as designed for confirmation:
 * docs/ABOUT-IMPLEMENTATION.md.
 */

// Figma order: icon file (relative to assets/img/), icon description, title, text.
$buckzy_cards = array(
	array( 'about-us/cross-border-img.png', __( 'red and blue rising bar chart icon, about 38 x 38', 'buckzy' ), __( 'Cross-Border Payments', 'buckzy' ), __( 'Enable fast, seamless cross-border transactions through a connected payment network.', 'buckzy' ) ),
	array( 'about-us/banking-service.png', __( 'red and blue puzzle icon, about 38 x 38', 'buckzy' ), __( 'Banking-as-a-Service', 'buckzy' ), __( 'Deliver embedded banking solutions through a secure and scalable platform.', 'buckzy' ) ),
	array( 'about-us/API-first.png', __( 'red and blue code brackets icon, about 38 x 38', 'buckzy' ), __( 'API-First Infrastructure', 'buckzy' ), __( 'Access 100+ APIs end points designed to support diverse transaction banking use cases and customer journeys.', 'buckzy' ) ),
	array( 'about-us/digital-asset.png', __( 'red and blue network cube icon, about 38 x 38', 'buckzy' ), __( 'Digital Assets', 'buckzy' ), __( 'Seamlessly integrate instant on/off ramps, wallet-as-a-service, liquidity, and secure custody solutions.', 'buckzy' ) ),
);
?>
<!-- wp:group {"align":"full","className":"bz-about-powering","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-about-powering"><!-- wp:group {"className":"bz-about-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-wrap"><!-- wp:group {"className":"bz-about-split-head","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-split-head"><!-- wp:heading {"className":"bz-about-title bz-about-powering__title"} -->
<h2 class="wp-block-heading bz-about-title bz-about-powering__title"><?php echo esc_html__( 'Powering Modern Financial Ser Infrastructure', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"bz-about-split-head__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-split-head__text"><!-- wp:paragraph {"className":"bz-about-text"} -->
<p class="bz-about-text"><?php echo esc_html__( 'Buckzy is powering leading global financial institutions and fintech platforms worldwide to deliver innovative, scalable, secure, and modernized financial solutions and services, helping businesses streamline payments and expand their reach across global markets.', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-about-cards bz-about-cards--tinted","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-cards bz-about-cards--tinted"><?php
foreach ( $buckzy_cards as $buckzy_card ) {
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup, escaped in the builder.
	echo buckzy_about_card_block( $buckzy_card[0], $buckzy_card[1], $buckzy_card[2], $buckzy_card[3] );
}
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
