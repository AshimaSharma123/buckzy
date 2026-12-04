<?php
/**
 * Title: Clearing and Settlement: Everything You Need for Global Payouts
 * Slug: buckzy/clearing-features
 * Categories: buckzy
 * Keywords: clearing, payouts, features, icons
 * Description: Centred two-tone heading and six features (icon, title, text) in a 3 x 2 grid (Figma Final > Clearing and Settlement).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Five icons are the same Figma exports already used on the Industry
 * Solutions page (red and blue icon set); the clock icon is not exported yet.
 */
$buckzy_features = array(
	array( 'industries/studentland-icon4.png', __( 'blue card with red stripe', 'buckzy' ), __( 'Single & Mass Payouts', 'buckzy' ), __( 'Send individual or bulk payments seamlessly through Buckzy APIs or portal with fast and secure processing.', 'buckzy' ) ),
	array( 'clearing-settlement/real-time-icon.png', __( 'blue clock with red check, 32 x 32', 'buckzy' ), __( 'Real Time Settlement Rails', 'buckzy' ), __( 'Connect with 50+ domestic payment rails to enable faster global settlements and reliable fund transfers.', 'buckzy' ) ),
	array( 'industries/payin-payout-icon1.png', __( 'person with red check', 'buckzy' ), __( 'Real Time Payee Verification', 'buckzy' ), __( 'Instantly verify beneficiary account details to reduce payment errors, failures, and fraud risks.', 'buckzy' ) ),
	array( 'industries/borders-icon2.png', __( 'dollar coin with red arrows', 'buckzy' ), __( 'Multi Channel Transfers', 'buckzy' ), __( 'Transfer funds effortlessly to bank accounts, digital wallets, and cards through one unified network.', 'buckzy' ) ),
	array( 'industries/borders-icon3.png', __( 'network of blue nodes with a red centre', 'buckzy' ), __( 'SWIFT Network Integration', 'buckzy' ), __( 'Support traditional SWIFT wire transfers with seamless integration into Buckzy\'s global payment network.', 'buckzy' ) ),
	array( 'industries/borders-icon4.png', __( 'workflow of red squares and blue arrows', 'buckzy' ), __( 'Custom Payment Workflows', 'buckzy' ), __( 'Build flexible payment workflows with intelligent routing, compliance controls, and automated processes.', 'buckzy' ) ),
);
?>
<!-- wp:group {"align":"full","className":"bz-pd-features","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-pd-features"><!-- wp:group {"className":"bz-pd-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap"><!-- wp:heading {"textAlign":"center","className":"bz-pd-title bz-pd-features__title"} -->
<h2 class="wp-block-heading has-text-align-center bz-pd-title bz-pd-features__title"><?php echo esc_html__( 'Everything You Need for', 'buckzy' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'Global Payouts', 'buckzy' ); ?></mark></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"bz-pd-features__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-features__grid"><?php foreach ( $buckzy_features as $buckzy_feature ) : ?><!-- wp:group {"className":"bz-pd-feature","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-feature"><?php
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	echo buckzy_pd_image_block( $buckzy_feature[0], $buckzy_feature[1], 'icon' );
	?>

<!-- wp:heading {"level":3,"className":"bz-pd-feature__title"} -->
<h3 class="wp-block-heading bz-pd-feature__title"><?php echo esc_html( $buckzy_feature[2] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-pd-feature__text"} -->
<p class="bz-pd-feature__text"><?php echo esc_html( $buckzy_feature[3] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
