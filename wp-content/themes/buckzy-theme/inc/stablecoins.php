<?php
/**
 * Stablecoins & Digital Assets page (theme 0.14.0): assets.
 *
 * Template "Stablecoins page" (templates/template-stablecoins.php). Reuses the
 * product detail styles (hero panel, image slots, type) and adds
 * assets/css/stablecoins.css. No script: Figma shows no interaction on this
 * page beyond the buttons (global button styles handle hover and focus).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Styles for the Stablecoins template only.
 */
function buckzy_sc_enqueue_assets() {
	if ( ! is_page_template( 'templates/template-stablecoins.php' ) ) {
		return;
	}
	wp_enqueue_style(
		'buckzy-product-detail',
		BUCKZY_URI . '/assets/css/product-detail.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/product-detail.css' )
	);
	wp_enqueue_style(
		'buckzy-stablecoins',
		BUCKZY_URI . '/assets/css/stablecoins.css',
		array( 'buckzy-product-detail' ),
		buckzy_asset_version( '/assets/css/stablecoins.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_sc_enqueue_assets' );
