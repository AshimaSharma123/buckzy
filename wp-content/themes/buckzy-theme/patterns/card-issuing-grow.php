<?php
/**
 * Title: Card Issuing page: Build. Launch. Grow.
 * Slug: buckzy/card-issuing-grow
 * Categories: buckzy
 * Keywords: card issuing, revenue, api, stablecoin, white label
 * Block Types: core/group
 * Post Types: page
 * Description: Centred two-tone heading and intro, then four cards (Grow Revenue, Enhancing your Offering, API First Platform, Stablecoin Enabled), each with an icon (Figma "Card Issuing Solutions").
 *
 * Two icons are existing Industry Solutions exports; the other two are not
 * exported yet (labelled placeholder slots).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$buckzy_cards = array(
	array( 'card-issuing-solutions/grow-revenue.png', __( 'blue bar chart with a red rising arrow', 'buckzy' ), __( 'Grow Revenue', 'buckzy' ), __( 'Create new revenue opportunities through interchange sharing and card issuing fees.', 'buckzy' ) ),
	array( 'card-issuing-solutions/enhancing.png', __( 'red and blue squares with arrows, about 34 x 34', 'buckzy' ), __( 'Enhancing your Offering', 'buckzy' ), __( 'Expand your financial products with seamlessly integrated white label card services.', 'buckzy' ) ),
	array( 'card-issuing-solutions/API-first.png', __( 'blue code brackets with a red slash', 'buckzy' ), __( 'API First Platform', 'buckzy' ), __( 'Launch scalable programs using developer friendly APIs and robust webhooks.', 'buckzy' ) ),
	array( 'card-issuing-solutions/stablecoin-enabled.png', __( 'red lock on a blue wallet, about 34 x 34', 'buckzy' ), __( 'Stablecoin Enabled', 'buckzy' ), __( 'Enable modern spending by linking card balances to digital asset and Stablecoin wallets.', 'buckzy' ) ),
);
?>
<!-- wp:group {"align":"full","className":"bz-card-issuing-grow","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-card-issuing-grow"><!-- wp:group {"className":"bz-pd-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap"><!-- wp:heading {"textAlign":"center","className":"bz-pd-title bz-card-issuing-heading"} -->
<h2 class="wp-block-heading has-text-align-center bz-pd-title bz-card-issuing-heading"><?php echo esc_html__( 'Build. Launch.', 'buckzy' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'Grow.', 'buckzy' ); ?></mark></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"bz-card-issuing-intro bz-card-issuing-grow__intro"} -->
<p class="has-text-align-center bz-card-issuing-intro bz-card-issuing-grow__intro"><?php echo esc_html__( 'A complete card issuing infrastructure designed to help businesses create new revenue opportunities and deliver better financial products.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-card-issuing-grow__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bz-card-issuing-grow__grid"><?php foreach ( $buckzy_cards as $buckzy_card ) : ?><!-- wp:group {"className":"bz-card-issuing-card","layout":{"type":"default"}} -->
<div class="wp-block-group bz-card-issuing-card"><?php
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	echo buckzy_pd_image_block( $buckzy_card[0], $buckzy_card[1], 'ci-icon' );
	?>

<!-- wp:heading {"level":3,"className":"bz-card-issuing-card__title"} -->
<h3 class="wp-block-heading bz-card-issuing-card__title"><?php echo esc_html( $buckzy_card[2] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-card-issuing-card__text"} -->
<p class="bz-card-issuing-card__text"><?php echo esc_html( $buckzy_card[3] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
