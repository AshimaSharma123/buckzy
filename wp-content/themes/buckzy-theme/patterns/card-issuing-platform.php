<?php
/**
 * Title: Card Issuing page: A Card Issuing Platform Designed To Scale
 * Slug: buckzy/card-issuing-platform
 * Categories: buckzy
 * Keywords: card issuing, physical cards, virtual cards, digital payments
 * Block Types: core/group
 * Post Types: page
 * Description: Centred two-tone heading and intro, then three features (icon, title, text) in a row: Physical Cards, Virtual Cards, Digital Payments (Figma "Card Issuing Solutions").
 *
 * The Physical Cards icon is the existing Industry Solutions export; the other
 * two are not exported yet (labelled placeholder slots).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$buckzy_features = array(
	array( 'card-issuing-solutions/physical-cards.png', __( 'blue card with a red top band', 'buckzy' ), __( 'Physical Cards', 'buckzy' ), __( 'Issue branded physical cards globally with complete control over design and distribution.', 'buckzy' ) ),
	array( 'card-issuing-solutions/virtual-cards.png', __( 'blue phone with a red card, about 40 x 40', 'buckzy' ), __( 'Virtual Cards', 'buckzy' ), __( 'Enable instant virtual cards with multi-currency support and tokenized security for mobile wallets.', 'buckzy' ) ),
	array( 'card-issuing-solutions/digital-payments.png', __( 'blue phone with a red contactless badge, about 40 x 40', 'buckzy' ), __( 'Digital Payments', 'buckzy' ), __( 'Deliver seamless digital-first payment experiences that integrate with existing Apple and Google Pay ecosystems.', 'buckzy' ) ),
);
?>
<!-- wp:group {"align":"full","className":"bz-card-issuing-platform","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-card-issuing-platform"><!-- wp:group {"className":"bz-pd-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap"><!-- wp:heading {"textAlign":"center","className":"bz-pd-title bz-card-issuing-heading"} -->
<h2 class="wp-block-heading has-text-align-center bz-pd-title bz-card-issuing-heading"><?php echo esc_html__( 'A Card Issuing Platform', 'buckzy' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'Designed To Scale', 'buckzy' ); ?></mark></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"bz-card-issuing-intro"} -->
<p class="has-text-align-center bz-card-issuing-intro"><?php echo esc_html__( 'Flexible card solutions that help businesses deliver secure and seamless payment experiences at scale.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-card-issuing-features","layout":{"type":"default"}} -->
<div class="wp-block-group bz-card-issuing-features"><?php foreach ( $buckzy_features as $buckzy_feature ) : ?><!-- wp:group {"className":"bz-card-issuing-feature","layout":{"type":"default"}} -->
<div class="wp-block-group bz-card-issuing-feature"><?php
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	echo buckzy_pd_image_block( $buckzy_feature[0], $buckzy_feature[1], 'ci-feature-icon' );
	?>

<!-- wp:heading {"level":3,"className":"bz-card-issuing-feature__title"} -->
<h3 class="wp-block-heading bz-card-issuing-feature__title"><?php echo esc_html( $buckzy_feature[2] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-card-issuing-feature__text"} -->
<p class="bz-card-issuing-feature__text"><?php echo esc_html( $buckzy_feature[3] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
