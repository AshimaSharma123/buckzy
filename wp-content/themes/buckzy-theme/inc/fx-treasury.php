<?php
/**
 * FX & Treasury Services page (theme 0.15.0): assets and pattern helpers.
 *
 * Template "FX & Treasury page" (templates/template-fx-treasury.php). Reuses
 * the product detail styles (hero panel, image slots, type) and adds
 * assets/css/fx-treasury.css. No script: Figma shows no interaction on this
 * page beyond the buttons (global button styles handle hover and focus).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Split section used three times (FX Spot Contracts, Liquidity Services, FX
 * Forward Contracts): eyebrow, heading and three icon items on the left, an
 * image slot on the right. Every part is a normal editable block.
 *
 * @param array $args {
 *     @type string $modifier Section modifier (bz-fx-treasury-split--{modifier}).
 *     @type string $eyebrow  Eyebrow text (translated).
 *     @type string $title    Heading text (translated).
 *     @type array  $items    Items: array( icon file, icon label, title, text ).
 *     @type array  $image    Image slot: array( file, label, slot modifier ).
 * }
 * @return string Block markup.
 */
function buckzy_fx_split_section( $args ) {
	$modifier = sanitize_html_class( $args['modifier'] );
	$class    = 'bz-fx-treasury-split bz-fx-treasury-split--' . $modifier;

	$items = '';
	foreach ( $args['items'] as $item ) {
		$items .= '<!-- wp:group {"className":"bz-fx-treasury-item","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group bz-fx-treasury-item">'
			. buckzy_pd_image_block( $item[0], $item[1], 'fx-icon' ) . "\n\n"
			. '<!-- wp:heading {"level":3,"className":"bz-fx-treasury-item__title"} -->' . "\n"
			. '<h3 class="wp-block-heading bz-fx-treasury-item__title">' . esc_html( $item[2] ) . '</h3>' . "\n"
			. '<!-- /wp:heading -->' . "\n\n"
			. '<!-- wp:paragraph {"className":"bz-fx-treasury-item__text"} -->' . "\n"
			. '<p class="bz-fx-treasury-item__text">' . esc_html( $item[3] ) . '</p>' . "\n"
			. '<!-- /wp:paragraph --></div>' . "\n"
			. '<!-- /wp:group -->' . "\n\n";
	}

	return '<!-- wp:group {"align":"full","className":"' . esc_attr( $class ) . '","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group alignfull ' . esc_attr( $class ) . '"><!-- wp:group {"className":"bz-pd-wrap bz-fx-treasury-split__inner","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bz-pd-wrap bz-fx-treasury-split__inner"><!-- wp:group {"className":"bz-fx-treasury-split__text","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bz-fx-treasury-split__text"><!-- wp:paragraph {"className":"bz-pd-eyebrow"} -->' . "\n"
		. '<p class="bz-pd-eyebrow">' . esc_html( $args['eyebrow'] ) . '</p>' . "\n"
		. '<!-- /wp:paragraph -->' . "\n\n"
		. '<!-- wp:heading {"className":"bz-fx-treasury-title"} -->' . "\n"
		. '<h2 class="wp-block-heading bz-fx-treasury-title">' . esc_html( $args['title'] ) . '</h2>' . "\n"
		. '<!-- /wp:heading -->' . "\n\n"
		. '<!-- wp:group {"className":"bz-fx-treasury-items","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bz-fx-treasury-items">' . $items . '</div>' . "\n"
		. '<!-- /wp:group --></div>' . "\n"
		. '<!-- /wp:group -->' . "\n\n"
		. buckzy_pd_image_block( $args['image'][0], $args['image'][1], $args['image'][2] )
		. '</div>' . "\n"
		. '<!-- /wp:group --></div>' . "\n"
		. '<!-- /wp:group -->';
}

/**
 * Styles for the FX & Treasury template only.
 */
function buckzy_fx_enqueue_assets() {
	if ( ! is_page_template( 'templates/template-fx-treasury.php' ) ) {
		return;
	}
	wp_enqueue_style(
		'buckzy-product-detail',
		BUCKZY_URI . '/assets/css/product-detail.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/product-detail.css' )
	);
	wp_enqueue_style(
		'buckzy-fx-treasury',
		BUCKZY_URI . '/assets/css/fx-treasury.css',
		array( 'buckzy-product-detail' ),
		buckzy_asset_version( '/assets/css/fx-treasury.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_fx_enqueue_assets' );
