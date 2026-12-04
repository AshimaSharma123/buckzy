<?php
/**
 * Title: Clearing and Settlement: Pay out Network
 * Slug: buckzy/clearing-payout-network
 * Categories: buckzy
 * Keywords: clearing, payout, network, map
 * Description: Heading "Buckzy Pay out Network" beside an intro paragraph, then a panel with the world map, connector lines and a "150+ Payout Markets" card (Figma Final > Clearing and Settlement).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * The world map is the same Figma export as the Products page
 * (assets/img/product/payout-section-map.png). The connector lines and the
 * card icon are drawn differently here and still need their own exports.
 */
?>
<!-- wp:group {"align":"full","className":"bz-pd-network","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-pd-network"><!-- wp:group {"className":"bz-pd-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap"><!-- wp:group {"className":"bz-pd-split-head","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-split-head"><!-- wp:heading {"className":"bz-pd-title bz-pd-network__title"} -->
<h2 class="wp-block-heading bz-pd-title bz-pd-network__title"><?php echo esc_html__( 'Buckzy Pay out Network', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-pd-text"} -->
<p class="bz-pd-text"><?php echo esc_html__( 'Buckzy\'s market leading global payment network infrastructure offers faster clearing and settlement infrastructure that is fully regulatory compliant, secure and modernized payment service, built using ISO20022 standards. Its own proprietary network is designed to enable global settlements in 150+ countries using local payment rails to deliver payments into bank accounts and mobile wallets around the world.', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-pd-map","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-map"><?php
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_pd_image_block( 'product/payout-section-map.png', __( 'world map', 'buckzy' ), 'map', __( 'World map of the countries reached by the Buckzy payout network', 'buckzy' ) );
echo "\n\n" . buckzy_pd_image_block( 'clearing-settlement/network-signal-img.png', __( 'three curved connector lines with blue dots, 198 x 151', 'buckzy' ), 'lines' );
// phpcs:enable
?>

<!-- wp:group {"className":"bz-pd-stat-card","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-stat-card"><?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_pd_image_block( 'clearing-settlement/payout-s-icon.png', __( 'blue coin icon (30 x 30) on a light-blue 52 x 52 square', 'buckzy' ), 'stat-icon' );
?>

<!-- wp:paragraph {"className":"bz-pd-stat-card__value"} -->
<p class="bz-pd-stat-card__value">150+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bz-pd-stat-card__label"} -->
<p class="bz-pd-stat-card__label"><?php echo esc_html__( 'Payout Markets', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
