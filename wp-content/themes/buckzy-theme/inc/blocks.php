<?php
/**
 * Block styles used by the section patterns.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the three button styles seen in the Figma design.
 */
function buckzy_register_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'  => 'bz-primary',
			'label' => __( 'Buckzy primary (navy, arrow)', 'buckzy' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'bz-white',
			'label' => __( 'Buckzy white (arrow)', 'buckzy' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'bz-outline',
			'label' => __( 'Buckzy outline', 'buckzy' ),
		)
	);
}
add_action( 'init', 'buckzy_register_block_styles' );

/**
 * Theme-relative path of an image URL inside this theme's assets/img folder.
 *
 * @param string $url Image URL.
 * @return string Path such as "/assets/img/home/x.png", or '' when the URL is not a theme image.
 */
function buckzy_theme_image_path( $url ) {
	$theme_path = (string) wp_parse_url( BUCKZY_URI, PHP_URL_PATH );
	$path       = (string) wp_parse_url( $url, PHP_URL_PATH );

	if ( '' === $theme_path || 0 !== strpos( $path, $theme_path . '/assets/img/' ) ) {
		return '';
	}
	return substr( $path, strlen( $theme_path ) );
}

/**
 * URL of the 2x version of a theme image ("name@2x.ext" next to the 1x file),
 * or '' when that file does not exist.
 *
 * @param string $relative_path Path relative to the theme directory.
 * @return string
 */
function buckzy_theme_image_2x_url( $relative_path ) {
	$info = pathinfo( $relative_path );
	if ( empty( $info['extension'] ) ) {
		return '';
	}
	$path_2x = $info['dirname'] . '/' . $info['filename'] . '@2x.' . $info['extension'];

	return file_exists( BUCKZY_DIR . $path_2x ) ? BUCKZY_URI . $path_2x : '';
}

/**
 * URL of an SVG version of a theme PNG/JPG ("name.svg" in the same folder),
 * or '' when that file does not exist.
 *
 * @param string $relative_path Path relative to the theme directory.
 * @return string
 */
function buckzy_theme_image_svg_url( $relative_path ) {
	$info = pathinfo( $relative_path );
	if ( empty( $info['extension'] ) || 'svg' === strtolower( $info['extension'] ) ) {
		return '';
	}
	$path_svg = $info['dirname'] . '/' . $info['filename'] . '.svg';

	return file_exists( BUCKZY_DIR . $path_svg ) ? BUCKZY_URI . $path_svg : '';
}

/**
 * Serve sharp images on high-density screens (Windows 125%+ scaling, Retina).
 *
 * Theme images such as assets/img/home/hero-hex-graphic.png are exported at 1x.
 * When a "name@2x.png" file sits next to the 1x file, add a 1x/2x srcset to the
 * Image block. The 1x file stays the src and sets the layout size, so placement
 * is unchanged. Without a 2x file the markup is left untouched.
 *
 * @param string $block_content Rendered block HTML.
 * @return string
 */
function buckzy_add_2x_srcset( $block_content ) {
	if ( false === strpos( $block_content, '/assets/img/' ) ) {
		return $block_content;
	}

	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( ! $tags->next_tag( 'img' ) || $tags->get_attribute( 'srcset' ) ) {
		return $block_content;
	}

	$src      = (string) $tags->get_attribute( 'src' );
	$relative = buckzy_theme_image_path( $src );

	// A vector version ("name.svg" next to "name.png") wins: it is sharp at any
	// screen density, so no srcset is needed.
	$url_svg = $relative ? buckzy_theme_image_svg_url( $relative ) : '';
	if ( '' !== $url_svg ) {
		$tags->set_attribute( 'src', esc_url_raw( $url_svg ) );
		return $tags->get_updated_html();
	}

	$url_2x = $relative ? buckzy_theme_image_2x_url( $relative ) : '';
	if ( '' === $url_2x ) {
		return $block_content;
	}

	// The tag processor escapes attribute values itself.
	$tags->set_attribute( 'srcset', esc_url_raw( $src ) . ' 1x, ' . esc_url_raw( $url_2x ) . ' 2x' );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', 'buckzy_add_2x_srcset' );
