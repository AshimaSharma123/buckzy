<?php
/**
 * Front-end assets.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get a file-based version string so browsers refetch changed assets.
 *
 * @param string $relative_path Path relative to the theme directory.
 * @return string
 */
function buckzy_asset_version( $relative_path ) {
	$file = BUCKZY_DIR . $relative_path;
	return file_exists( $file ) ? (string) filemtime( $file ) : BUCKZY_VERSION;
}

/**
 * Content column width in pixels.
 *
 * Default is 1300 (provisional, decision D10). Change it without editing CSS:
 *
 *     add_filter( 'buckzy_container_width', fn() => 1320 );
 *
 * or edit --bz-container in assets/css/tokens.css.
 *
 * @return int
 */
function buckzy_container_width() {
	$width = (int) apply_filters( 'buckzy_container_width', 1300 );
	return max( 960, min( 1600, $width ) );
}

/**
 * Enqueue theme styles.
 */
function buckzy_enqueue_assets() {
	wp_enqueue_style(
		'buckzy-tokens',
		BUCKZY_URI . '/assets/css/tokens.css',
		array(),
		buckzy_asset_version( '/assets/css/tokens.css' )
	);

	// Only output an override when the width differs from the CSS default.
	if ( 1300 !== buckzy_container_width() ) {
		wp_add_inline_style(
			'buckzy-tokens',
			':root{--bz-container:' . buckzy_container_width() . 'px;}'
		);
	}

	wp_enqueue_style(
		'buckzy-base',
		BUCKZY_URI . '/assets/css/base.css',
		array( 'buckzy-tokens' ),
		buckzy_asset_version( '/assets/css/base.css' )
	);

	wp_enqueue_style(
		'buckzy-components',
		BUCKZY_URI . '/assets/css/components.css',
		array( 'buckzy-base' ),
		buckzy_asset_version( '/assets/css/components.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_enqueue_assets' );

/**
 * Homepage section styles. Loaded on the front page only so other pages are
 * not affected.
 */
function buckzy_enqueue_home_assets() {
	if ( ! is_front_page() ) {
		return;
	}

	wp_enqueue_style(
		'buckzy-home',
		BUCKZY_URI . '/assets/css/home.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/home.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_enqueue_home_assets' );
