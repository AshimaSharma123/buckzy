<?php
/**
 * Title: Stablecoins page: Digital Asset Infrastructure Built to Scale
 * Slug: buckzy/stablecoins-infrastructure
 * Categories: buckzy
 * Keywords: stablecoins, digital assets, wallet, liquidity, on-ramp, off-ramp
 * Block Types: core/group
 * Post Types: page
 * Description: Centred two-tone heading and intro, then four cards (Instant on / off-ramp, Wallet-as-a-Service, Global liquidity, Institutional digital asset), each with an icon (Figma "Stablecoins & Digital Assets").
 *
 * Three icons are the same Figma exports already used on the Industry Solutions
 * page (red and blue icon set); the map-pin icon is not exported yet.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$buckzy_cards = array(
	array( 'stablecoins-digital-assets/instant-icon.png', __( 'blue code brackets with a red slash', 'buckzy' ), __( 'Instant on / off-ramp', 'buckzy' ), __( 'Offer customers crypto wallets for major cryptocurrencies and stablecoins, with instant on/off-ramp capabilities through Buckzy\'s APIs.', 'buckzy' ) ),
	array( 'stablecoins-digital-assets/wallet-icon.png', __( 'blue wallet with red coins', 'buckzy' ), __( 'Wallet-as-a-Service', 'buckzy' ), __( 'Deliver a seamless crypto wallet experience integrated into Buckzy\'s embedded banking platform.', 'buckzy' ) ),
	array( 'stablecoins-digital-assets/global-liquidity.png', __( 'blue globe with red arrows', 'buckzy' ), __( 'Global liquidity', 'buckzy' ), __( 'Access competitive liquidity rates for major traded cryptocurrencies through flexible APIs, or work directly with our OTC desk for larger transaction sizes.', 'buckzy' ) ),
	array( 'stablecoins-digital-assets/Institutional-icon.png', __( 'red map pin over a blue base, about 32 x 32', 'buckzy' ), __( 'Institutional digital asset', 'buckzy' ), __( 'Operate your digital asset treasury with robust security, policy controls, automated workflows and the ecosystem connectivity your institution needs.', 'buckzy' ) ),
);
?>
<!-- wp:group {"align":"full","className":"bz-stablecoins-infra","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-stablecoins-infra"><!-- wp:group {"className":"bz-pd-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap"><!-- wp:heading {"textAlign":"center","className":"bz-pd-title bz-stablecoins-infra__title"} -->
<h2 class="wp-block-heading has-text-align-center bz-pd-title bz-stablecoins-infra__title"><?php echo esc_html__( 'Digital Asset Infrastructure', 'buckzy' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'Built to Scale', 'buckzy' ); ?></mark></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"bz-stablecoins-infra__intro"} -->
<p class="has-text-align-center bz-stablecoins-infra__intro"><?php echo esc_html__( 'Via API, our portal or the OTC desk, Buckzy can support all your fiat and crypto needs.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-stablecoins-infra__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bz-stablecoins-infra__grid"><?php foreach ( $buckzy_cards as $buckzy_card ) : ?><!-- wp:group {"className":"bz-stablecoins-card","layout":{"type":"default"}} -->
<div class="wp-block-group bz-stablecoins-card"><?php
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	echo buckzy_pd_image_block( $buckzy_card[0], $buckzy_card[1], 'sc-icon' );
	?>

<!-- wp:heading {"level":3,"className":"bz-stablecoins-card__title"} -->
<h3 class="wp-block-heading bz-stablecoins-card__title"><?php echo esc_html( $buckzy_card[2] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-stablecoins-card__text"} -->
<p class="bz-stablecoins-card__text"><?php echo esc_html( $buckzy_card[3] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
