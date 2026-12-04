<?php
/**
 * Product detail pages (template "Product detail page",
 * templates/template-product-detail.php). First page: Clearing and Settlement
 * (Figma Final > "Clearing and Settlement"); the other product frames
 * (Global Accounts, Stablecoins, FX and Treasury, Card Issuing) use the same
 * layout and can reuse the template, styles and helpers.
 *
 * Helpers used by the patterns (patterns/clearing-*.php). Styles:
 * assets/css/product-detail.css. Capability carousel: assets/js/product-detail.js.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Image slot: an Image block when the file exists in the theme, otherwise a
 * labelled placeholder at the Figma size (never stock or unrelated artwork).
 *
 * @param string $file     Path relative to assets/img/ (e.g. clearing/hero-dashboard.png).
 * @param string $label    What the export shows and its Figma size (placeholder text).
 * @param string $modifier Slot modifier class (bz-pd-slot--{modifier}).
 * @param string $alt      Alt text when the image exists ('' = decorative).
 * @return string Block markup.
 */
function buckzy_pd_image_block( $file, $label, $modifier, $alt = '' ) {
	$class = 'bz-pd-slot bz-pd-slot--' . sanitize_html_class( $modifier );
	$open  = '<!-- wp:group {"className":"' . $class . '","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group ' . $class . '">';
	$close = '</div>' . "\n" . '<!-- /wp:group -->';

	$relative = 'assets/img/' . ltrim( $file, '/' );
	if ( file_exists( get_theme_file_path( $relative ) ) ) {
		$inner = '<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->' . "\n"
			. '<figure class="wp-block-image size-full"><img src="' . esc_url( get_theme_file_uri( $relative ) ) . '" alt="' . esc_attr( $alt ) . '"/></figure>' . "\n"
			. '<!-- /wp:image -->';
	} else {
		$inner = '<!-- wp:paragraph {"className":"bz-pd-slot__label"} -->' . "\n"
			. '<p class="bz-pd-slot__label">' . esc_html(
				sprintf(
					/* translators: 1: file name, 2: description of the export. */
					__( 'PLACEHOLDER: %1$s (%2$s)', 'buckzy' ),
					$file,
					$label
				)
			) . '</p>' . "\n"
			. '<!-- /wp:paragraph -->';
	}
	return $open . $inner . $close;
}

/**
 * "Intelligent Payment Routing" card illustration: three Figma layers stacked
 * in the card's 374 x 330 image area (globe, "Make Payment" card, connector
 * lines; positions in product-detail.css). Each layer is a normal Image block.
 * Until all three files exist, the labelled placeholder is shown instead.
 *
 * @return string Block markup.
 */
function buckzy_pd_routing_block() {
	$layers = array(
		'globe' => 'clearing-settlement/payment-routing-img-3.png',
		'card'  => 'clearing-settlement/payment-routing-img-2.png',
		'lines' => 'clearing-settlement/payment-routing-img-1.png',
	);
	foreach ( $layers as $file ) {
		if ( ! file_exists( get_theme_file_path( 'assets/img/' . $file ) ) ) {
			return buckzy_pd_image_block( $file, __( 'globe with a "Make Payment" card (3 layers: payment-routing-img-1/2/3.png)', 'buckzy' ), 'cap' );
		}
	}
	$inner = '';
	foreach ( $layers as $part => $file ) {
		$inner .= '<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"bz-pd-routing__' . $part . '"} -->' . "\n"
			. '<figure class="wp-block-image size-full bz-pd-routing__' . $part . '"><img src="' . esc_url( get_theme_file_uri( 'assets/img/' . $file ) ) . '" alt=""/></figure>' . "\n"
			. '<!-- /wp:image -->' . "\n\n";
	}
	return '<!-- wp:group {"className":"bz-pd-slot bz-pd-slot--cap bz-pd-slot--routing","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bz-pd-slot bz-pd-slot--cap bz-pd-slot--routing"><!-- wp:group {"className":"bz-pd-routing","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bz-pd-routing">' . $inner . '</div>' . "\n"
		. '<!-- /wp:group --></div>' . "\n"
		. '<!-- /wp:group -->';
}

/**
 * Button block (theme button style) linking to a developed page. Without a
 * published page the button keeps no link (same rule as the other pages, D7).
 *
 * @param string $text  Button text (translated).
 * @param string $path  Page path for buckzy_page_url() (e.g. contact-sales).
 * @param string $style Block style: bz-primary or bz-white.
 * @return string Block markup.
 */
function buckzy_pd_button_block( $text, $path, $style = 'bz-primary' ) {
	$url  = buckzy_page_url( $path );
	$href = '' !== $url ? ' href="' . esc_url( $url ) . '"' : '';
	return '<!-- wp:buttons -->' . "\n"
		. '<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-' . esc_attr( $style ) . '"} -->' . "\n"
		. '<div class="wp-block-button is-style-' . esc_attr( $style ) . '"><a class="wp-block-button__link wp-element-button"' . $href . '>' . esc_html( $text ) . '</a></div>' . "\n"
		. '<!-- /wp:button --></div>' . "\n"
		. '<!-- /wp:buttons -->';
}

/**
 * Styles and the carousel script, only with the Product detail template.
 */
function buckzy_pd_enqueue_assets() {
	if ( ! is_page_template( 'templates/template-product-detail.php' ) ) {
		return;
	}
	wp_enqueue_style(
		'buckzy-product-detail',
		BUCKZY_URI . '/assets/css/product-detail.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/product-detail.css' )
	);
	wp_enqueue_script(
		'buckzy-product-detail',
		BUCKZY_URI . '/assets/js/product-detail.js',
		array(),
		buckzy_asset_version( '/assets/js/product-detail.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_pd_enqueue_assets' );
