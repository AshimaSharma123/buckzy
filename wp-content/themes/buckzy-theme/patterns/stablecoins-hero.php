<?php
/**
 * Title: Stablecoins page: hero
 * Slug: buckzy/stablecoins-hero
 * Categories: buckzy
 * Keywords: stablecoins, digital assets, crypto, hero
 * Block Types: core/group
 * Post Types: page
 * Description: Tinted panel with the "Digital Assets" eyebrow, the page H1, intro text, an Explore Solutions button and the platform screenshot (Figma "Stablecoins & Digital Assets").
 *
 * "Explore Solutions" has no destination in the docs or Figma (D7), so it is
 * written without a link; add one in the editor once it is decided.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"bz-pd-hero bz-stablecoins-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-pd-hero bz-stablecoins-hero"><!-- wp:group {"className":"bz-pd-wrap bz-pd-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap bz-pd-hero__panel"><!-- wp:group {"className":"bz-pd-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-hero__text"><!-- wp:paragraph {"className":"bz-pd-eyebrow"} -->
<p class="bz-pd-eyebrow"><?php echo esc_html__( 'Digital Assets', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"bz-pd-hero__title"} -->
<h1 class="wp-block-heading bz-pd-hero__title"><?php echo esc_html__( 'The frontier between traditional finance and digital assets.', 'buckzy' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-pd-text"} -->
<p class="bz-pd-text"><?php echo esc_html__( 'Enterprise-grade integrated banking, payments and digital asset wallet infrastructure with high security, scalability and reliability built for banks, fintechs and enterprises.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<?php echo buckzy_pd_button_block( __( 'Explore Solutions', 'buckzy' ), '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. Destination pending (D7). ?></div>
<!-- /wp:group -->

<?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_pd_image_block( 'stablecoins-digital-assets/stable-banner.png', __( 'Buckzy portal screenshot: sidebar menu and a "Send Payment" crypto transfer form with transaction details, about 520 x 392', 'buckzy' ), 'sc-hero' );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
