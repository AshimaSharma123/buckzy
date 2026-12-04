<?php
/**
 * Global Accounts page (theme 0.13.0): assets and pattern helpers.
 *
 * Template "Global Accounts page" (templates/template-global-accounts.php).
 * Reuses the product detail styles (hero panel, image slots, type) and adds
 * assets/css/global-accounts.css. No script: the small interface drawings in
 * the "Powerful Financial Capabilities" cards are illustrations (Figma shows
 * no interaction), so they are not focusable and do not look clickable.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Small icon inside a card illustration: the exported image when it exists in
 * assets/img/global-acc/, otherwise an empty, labelled placeholder box
 * (title attribute names the missing file). Decorative, so alt is empty.
 * The <img> gets the icon's Figma size as width/height: SVGs carry it in their
 * own width/height attributes, PNGs are Figma exports at 2x (pixels / 2).
 *
 * @param string $file     File name inside assets/img/global-acc/.
 * @param string $modifier Class modifier (size).
 * @return string HTML.
 */
function buckzy_ga_icon( $file, $modifier = 'sm' ) {
	$relative = 'assets/img/global-acc/' . $file;
	$class    = 'bz-global-accounts-icon bz-global-accounts-icon--' . sanitize_html_class( $modifier );
	$path = get_theme_file_path( $relative );
	if ( file_exists( $path ) ) {
		$size = '';
		$url  = get_theme_file_uri( $relative );
		if ( '.svg' === substr( $file, -4 ) ) {
			if ( preg_match( '/<svg\b[^>]*\bwidth="([\d.]+)"[^>]*\bheight="([\d.]+)"/', (string) file_get_contents( $path, false, null, 0, 600 ), $m ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
				$size = sprintf( ' width="%d" height="%d"', round( (float) $m[1] ), round( (float) $m[2] ) );
			}
		} else {
			$info = getimagesize( $path );
			if ( $info ) {
				// srcset "2x" makes the browser show the 2x export at its Figma size.
				$size = sprintf( ' srcset="%s 2x" width="%d" height="%d"', esc_url( $url ), round( $info[0] / 2 ), round( $info[1] / 2 ) );
			}
		}
		return '<img class="' . esc_attr( $class ) . '" src="' . esc_url( $url ) . '"' . $size . ' alt="">';
	}
	return '<span class="' . esc_attr( $class ) . ' bz-global-accounts-icon--missing" title="' . esc_attr( sprintf( /* translators: %s: file name. */ __( 'PLACEHOLDER: global-acc/%s', 'buckzy' ), $file ) ) . '"></span>';
}

/**
 * Styles for the Global Accounts template only.
 */
function buckzy_ga_enqueue_assets() {
	if ( ! is_page_template( 'templates/template-global-accounts.php' ) ) {
		return;
	}
	wp_enqueue_style(
		'buckzy-product-detail',
		BUCKZY_URI . '/assets/css/product-detail.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/product-detail.css' )
	);
	wp_enqueue_style(
		'buckzy-global-accounts',
		BUCKZY_URI . '/assets/css/global-accounts.css',
		array( 'buckzy-product-detail' ),
		buckzy_asset_version( '/assets/css/global-accounts.css' )
	);
	wp_enqueue_script(
		'buckzy-global-accounts',
		BUCKZY_URI . '/assets/js/global-accounts.js',
		array(),
		buckzy_asset_version( '/assets/js/global-accounts.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_ga_enqueue_assets' );
