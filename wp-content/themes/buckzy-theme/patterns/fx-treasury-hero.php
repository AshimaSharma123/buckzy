<?php
/**
 * Title: FX & Treasury page: hero
 * Slug: buckzy/fx-treasury-hero
 * Categories: buckzy
 * Keywords: fx, treasury, liquidity, currency, hero
 * Block Types: core/group
 * Post Types: page
 * Description: Tinted panel with the "FX and Treasury" eyebrow, the page H1, intro text, a Get Started button and the treasury dashboard image (Figma "FX and Treasury Services").
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"bz-pd-hero bz-fx-treasury-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-pd-hero bz-fx-treasury-hero"><!-- wp:group {"className":"bz-pd-wrap bz-pd-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap bz-pd-hero__panel"><!-- wp:group {"className":"bz-pd-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-hero__text"><!-- wp:paragraph {"className":"bz-pd-eyebrow"} -->
<p class="bz-pd-eyebrow"><?php echo esc_html__( 'FX and Treasury', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"bz-pd-hero__title"} -->
<h1 class="wp-block-heading bz-pd-hero__title"><?php echo esc_html__( 'One Platform for Global Liquidity and FX', 'buckzy' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-pd-text"} -->
<p class="bz-pd-text"><?php echo esc_html__( 'Manage multiple currencies, improve liquidity, and reduce financial risk with powerful FX and treasury infrastructure built for the enterprise.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<?php echo buckzy_pd_button_block( __( 'Get Started', 'buckzy' ), 'contact-sales' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></div>
<!-- /wp:group -->

<?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_pd_image_block( 'fx-treasury-services/FX-banner.png', __( '"Treasury Overview" (total balance, USD/EUR/GBP, FX Exposure chart) and "Currency Conversion" / "Market Rate (USD/EUR)" cards, about 659 x 413', 'buckzy' ), 'fx-hero' );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
