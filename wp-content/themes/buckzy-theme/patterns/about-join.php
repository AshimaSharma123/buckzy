<?php
/**
 * Title: About Us: Join Buckzy
 * Slug: buckzy/about-join
 * Categories: buckzy
 * Keywords: about, careers, join, recruiting, jobs
 * Description: Light-blue band (#f3f6ff): heading left, recruiting text with a mailto link right, four white cards (Instant on/off-ramp, Wallet-as-a-Service, Global Liquidity, Institutional Digital Asset) (Figma Final > About Us 1296:5370, y 3626-4363).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Text is copied as it appears in Figma. The intro mentions "roles we are
 * actively recruiting for" while the cards below describe products; kept as
 * designed for confirmation (docs/ABOUT-IMPLEMENTATION.md). The visible email
 * keeps the Figma capitalisation; the mailto address is lower case (approved).
 */

// Figma order: icon file (relative to assets/img/), icon description, title, text.
// The four cards are the same as the Product page's Frontier cards
// (patterns/product-feature-cards.php), so their icons are reused.
$buckzy_cards = array(
	array( 'product/frontier-icon1.png', __( 'blue bank building icon, about 24 x 24', 'buckzy' ), __( 'Instant on/off-ramp', 'buckzy' ), __( 'Integrated API-first platform enabling seamless conversions between fiat and crypto and between different coins.', 'buckzy' ) ),
	array( 'product/frontier-icon2.png', __( 'blue card icon, about 24 x 24', 'buckzy' ), __( 'Wallet-as-a-Service', 'buckzy' ), __( 'Wallets-as-a-Service for secure, scalable asset management enabling seamless wallet creation, fund segregation, and efficient operations from thousands to millions of users.', 'buckzy' ) ),
	array( 'product/frontier-icon3.png', __( 'blue globe icon, about 24 x 24', 'buckzy' ), __( 'Global Liquidity', 'buckzy' ), __( 'Access competitive liquidity rates for major traded cryptocurrencies through APIs.', 'buckzy' ) ),
	array( 'product/frontier-icon4.png', __( 'blue dollar coin icon, about 24 x 24', 'buckzy' ), __( 'Institutional Digital Asset', 'buckzy' ), __( 'Operate your digital asset treasury with robust security, policy controls, automated workflows, and ecosystem connectivity.', 'buckzy' ) ),
);
?>
<!-- wp:group {"align":"full","className":"bz-about-join","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-about-join"><!-- wp:group {"className":"bz-about-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-wrap"><!-- wp:group {"className":"bz-about-split-head bz-about-join__head","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-split-head bz-about-join__head"><!-- wp:heading {"className":"bz-about-title bz-about-join__title"} -->
<h2 class="wp-block-heading bz-about-title bz-about-join__title"><?php echo esc_html__( 'Join Buckzy and help us transform the global money movement experience', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"bz-about-split-head__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-split-head__text"><!-- wp:paragraph {"className":"bz-about-text"} -->
<p class="bz-about-text"><?php echo esc_html__( 'Below are some of the roles we are actively recruiting for, but we are always looking for exceptional talent.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bz-about-text"} -->
<p class="bz-about-text"><?php echo esc_html__( 'If you don\'t see a role for you here but you feel Buckzy is the right place for you, please send us your CV and a cover letter to', 'buckzy' ); ?> <a class="bz-about-mail" href="mailto:recruiting@buckzy.net">recruiting@Buckzy.net</a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-about-cards bz-about-cards--white","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-cards bz-about-cards--white"><?php
foreach ( $buckzy_cards as $buckzy_card ) {
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup, escaped in the builder.
	echo buckzy_about_card_block( $buckzy_card[0], $buckzy_card[1], $buckzy_card[2], $buckzy_card[3] );
}
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
