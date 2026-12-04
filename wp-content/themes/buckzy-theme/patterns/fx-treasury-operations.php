<?php
/**
 * Title: FX & Treasury page: Simplify Global Financial Operations
 * Slug: buckzy/fx-treasury-operations
 * Categories: buckzy
 * Keywords: fx, treasury, multi currency, liquidity, risk
 * Block Types: core/group
 * Post Types: page
 * Description: Centred heading and intro, then three features (icon, title, text) in a row: Multi Currency Management, Liquidity Intelligence, Risk Management (Figma "FX and Treasury Services").
 *
 * The three icons are not exported yet (labelled placeholder slots).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$buckzy_features = array(
	array( 'fx-treasury-services/operations-1.png', __( 'blue bank and coin with a red grid badge, about 40 x 40', 'buckzy' ), __( 'Multi Currency Management', 'buckzy' ), __( 'Centralize your global balances across 20+ currencies with real time conversion and local settlement capabilities.', 'buckzy' ) ),
	array( 'fx-treasury-services/operations-2.png', __( 'blue brain with a red "AI" badge, about 40 x 40', 'buckzy' ), __( 'Liquidity Intelligence', 'buckzy' ), __( 'Harness AI driven insights to predict cash flow gaps and optimize capital allocation across global entities.', 'buckzy' ) ),
	array( 'fx-treasury-services/operations-3.png', __( 'blue document with a red warning badge, about 40 x 40', 'buckzy' ), __( 'Risk Management', 'buckzy' ), __( 'Mitigate FX volatility with automated hedging strategies and enterprise grade compliance monitoring.', 'buckzy' ) ),
);
?>
<!-- wp:group {"align":"full","className":"bz-fx-treasury-ops","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-fx-treasury-ops"><!-- wp:group {"className":"bz-pd-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap"><!-- wp:heading {"textAlign":"center","className":"bz-pd-title bz-fx-treasury-ops__title"} -->
<h2 class="wp-block-heading has-text-align-center bz-pd-title bz-fx-treasury-ops__title"><?php echo esc_html__( 'Simplify Global Financial Operations', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"bz-fx-treasury-ops__intro"} -->
<p class="has-text-align-center bz-fx-treasury-ops__intro"><?php echo esc_html__( 'Seamlessly integrate complex financial workflows into a single, unified command center.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-fx-treasury-ops__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bz-fx-treasury-ops__grid"><?php foreach ( $buckzy_features as $buckzy_feature ) : ?><!-- wp:group {"className":"bz-fx-treasury-feature","layout":{"type":"default"}} -->
<div class="wp-block-group bz-fx-treasury-feature"><?php
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	echo buckzy_pd_image_block( $buckzy_feature[0], $buckzy_feature[1], 'fx-feature-icon' );
	?>

<!-- wp:heading {"level":3,"className":"bz-fx-treasury-feature__title"} -->
<h3 class="wp-block-heading bz-fx-treasury-feature__title"><?php echo esc_html( $buckzy_feature[2] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-fx-treasury-feature__text"} -->
<p class="bz-fx-treasury-feature__text"><?php echo esc_html( $buckzy_feature[3] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
