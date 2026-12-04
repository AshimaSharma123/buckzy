<?php
/**
 * Title: Clearing and Settlement: hero
 * Slug: buckzy/clearing-hero
 * Categories: buckzy
 * Keywords: clearing, settlement, product, hero
 * Description: Light-blue rounded panel: eyebrow, heading "Powering Global Payments Without Limits", intro, Get Started button (Contact Sales), dashboard image on the right (Figma Final > Clearing and Settlement).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"bz-pd-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-pd-hero"><!-- wp:group {"className":"bz-pd-wrap bz-pd-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap bz-pd-hero__panel"><!-- wp:group {"className":"bz-pd-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-hero__text"><!-- wp:paragraph {"className":"bz-pd-eyebrow"} -->
<p class="bz-pd-eyebrow"><?php echo esc_html__( 'Global Clearing & Settlement Network', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"bz-pd-hero__title"} -->
<h1 class="wp-block-heading bz-pd-hero__title"><?php echo esc_html__( 'Powering Global Payments Without Limits', 'buckzy' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-pd-text"} -->
<p class="bz-pd-text"><?php echo esc_html__( 'Connect to a secure, scalable payment infrastructure that enables faster settlements, seamless cross border transactions, and business growth worldwide.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<?php echo buckzy_pd_button_block( __( 'Get Started', 'buckzy' ), 'contact-sales' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></div>
<!-- /wp:group -->

<?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_pd_image_block( 'clearing-settlement/banner-img.png', __( 'Buckzy portal "Single Payment" screen, 590 x 408', 'buckzy' ), 'hero' );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
