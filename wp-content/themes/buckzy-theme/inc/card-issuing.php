<?php
/**
 * Card Issuing Solutions page (theme 0.16.0): assets.
 *
 * Template "Card Issuing page" (templates/template-card-issuing.php). Reuses
 * the product detail styles (hero panel, image slots, type) and adds
 * assets/css/card-issuing.css. No script: Figma shows no interaction on this
 * page beyond the buttons (global button styles handle hover and focus).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Styles for the Card Issuing template only.
 */
function buckzy_ci_enqueue_assets() {
	if ( ! is_page_template( 'templates/template-card-issuing.php' ) ) {
		return;
	}
	wp_enqueue_style(
		'buckzy-product-detail',
		BUCKZY_URI . '/assets/css/product-detail.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/product-detail.css' )
	);
	wp_enqueue_style(
		'buckzy-card-issuing',
		BUCKZY_URI . '/assets/css/card-issuing.css',
		array( 'buckzy-product-detail' ),
		buckzy_asset_version( '/assets/css/card-issuing.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_ci_enqueue_assets' );
