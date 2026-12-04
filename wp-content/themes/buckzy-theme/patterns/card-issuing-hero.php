<?php
/**
 * Title: Card Issuing page: hero
 * Slug: buckzy/card-issuing-hero
 * Categories: buckzy
 * Keywords: card issuing, cards, hero
 * Block Types: core/group
 * Post Types: page
 * Description: Tinted panel with the "Card Issuing Solutions" eyebrow, the page H1, intro text, a Get Started button and the card dashboard image (Figma "Card Issuing Solutions").
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"bz-pd-hero bz-card-issuing-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-pd-hero bz-card-issuing-hero"><!-- wp:group {"className":"bz-pd-wrap bz-pd-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap bz-pd-hero__panel"><!-- wp:group {"className":"bz-pd-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-hero__text"><!-- wp:paragraph {"className":"bz-pd-eyebrow"} -->
<p class="bz-pd-eyebrow"><?php echo esc_html__( 'Card Issuing Solutions', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"bz-pd-hero__title"} -->
<h1 class="wp-block-heading bz-pd-hero__title"><?php echo esc_html__( 'Powerful Card Built For Your Business', 'buckzy' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-pd-text"} -->
<p class="bz-pd-text"><?php echo esc_html__( 'Create physical, virtual, and digital first card experiences with flexible controls, global payment capabilities, and embedded financial infrastructure.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<?php echo buckzy_pd_button_block( __( 'Get Started', 'buckzy' ), 'contact-sales' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></div>
<!-- /wp:group -->

<?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_pd_image_block( 'card-issuing-solutions/card-dashboard-img.png', __( '"Card Dashboard" (total card spend, active / virtual / physical cards, Spend Overview chart) with a blue VISA and a white Mastercard business card and a shield badge, about 650 x 423', 'buckzy' ), 'ci-hero' );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
