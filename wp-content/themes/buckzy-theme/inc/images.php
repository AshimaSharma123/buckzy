<?php
/**
 * Front-end image delivery for the theme's own images (assets/img/).
 *
 * Page content and patterns keep pointing at the original exports, so the
 * block editor and the files themselves are unchanged. When a page is shown:
 * - the image is served from its optimized copy (assets/img/optimized/*.webp,
 *   at most 2x its displayed size) when one exists;
 * - width and height attributes are added (displayed size at 1440px, the
 *   image's own proportions), so the browser reserves the space before the
 *   image loads (no layout shift). CSS still sets the shown size.
 * Runs before WordPress's own image handling (priority 12), which then adds
 * loading="lazy" to images below the first screen and keeps the first ones
 * eager (fetchpriority / decoding as WordPress decides).
 *
 * The copies and assets/img/optimized/manifest.json are generated from the
 * originals; see docs/IMAGES.md for how to regenerate them after an export
 * changes. Images that are not in the manifest are left exactly as they are.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Optimized image manifest: original path (relative to the theme) =>
 * array{src: string, w: int, h: int}. src is empty when the original is kept.
 *
 * @return array<string, array{src: string, w: int, h: int}>
 */
function buckzy_image_manifest() {
	static $manifest = null;
	if ( null === $manifest ) {
		$file     = get_theme_file_path( 'assets/img/optimized/manifest.json' );
		$manifest = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$manifest = is_array( $manifest ) ? $manifest : array();
	}
	return $manifest;
}

/**
 * Rewrite one <img> tag that points at a theme image.
 *
 * @param string $tag <img> tag.
 * @return string
 */
function buckzy_theme_image_tag( $tag ) {
	if ( ! preg_match( '/\ssrc="([^"]+)"/i', $tag, $src ) ) {
		return $tag;
	}
	$marker = '/themes/' . get_stylesheet() . '/';
	$pos    = strpos( $src[1], $marker );
	if ( false === $pos ) {
		return $tag;
	}
	$relative = strtok( substr( $src[1], $pos + strlen( $marker ) ), '?#' );
	$manifest = buckzy_image_manifest();
	if ( empty( $manifest[ $relative ] ) ) {
		return $tag;
	}
	$entry = $manifest[ $relative ];

	if ( ! empty( $entry['src'] ) && file_exists( get_theme_file_path( $entry['src'] ) ) ) {
		$tag = str_replace( $src[0], ' src="' . esc_url( get_theme_file_uri( $entry['src'] ) ) . '"', $tag );
	}
	// Only when the tag has neither attribute (an editor may have set them).
	if ( ! preg_match( '/\s(width|height)=/i', $tag ) && ! empty( $entry['w'] ) && ! empty( $entry['h'] ) ) {
		$tag = preg_replace( '/^<img\b/i', sprintf( '<img width="%d" height="%d"', (int) $entry['w'], (int) $entry['h'] ), $tag );
	}
	return $tag;
}

/**
 * Apply buckzy_theme_image_tag() to every <img> in rendered content.
 *
 * @param string $content Rendered HTML.
 * @return string
 */
function buckzy_theme_images_in_content( $content ) {
	if ( is_admin() || false === stripos( (string) $content, '<img' ) || false === strpos( (string) $content, '/themes/' . get_stylesheet() . '/' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'/<img\b[^>]*>/i',
		static function ( $match ) {
			return buckzy_theme_image_tag( $match[0] );
		},
		$content
	);
}
// Priority 11: before wp_filter_content_tags() (12), which adds the lazy-loading attributes.
add_filter( 'the_content', 'buckzy_theme_images_in_content', 11 );
add_filter( 'widget_block_content', 'buckzy_theme_images_in_content', 11 );

/**
 * Hero slider images (.bz-hero-slide, homepage): the first slide is the
 * visible hero image, so it is never lazy-loaded and gets high fetch priority
 * (LCP). Later slides are hidden until the slider reaches them, so they are
 * lazy-loaded with low priority and do not compete with the first screen.
 * WordPress keeps loading / fetchpriority attributes that are already set.
 *
 * @param string $content Rendered HTML.
 * @return string
 */
function buckzy_hero_slider_image_priority( $content ) {
	if ( is_admin() || false === strpos( (string) $content, 'bz-hero-slide' ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $content;
	}
	$tags    = new WP_HTML_Tag_Processor( $content );
	$slide   = 0;
	$pending = false;
	while ( $tags->next_tag() ) {
		if ( $tags->has_class( 'bz-hero-slide' ) ) {
			++$slide;
			$pending = true; // The next <img> belongs to this slide.
			continue;
		}
		if ( ! $pending || 'IMG' !== $tags->get_tag() ) {
			continue;
		}
		$pending = false;
		if ( 1 === $slide ) {
			$tags->remove_attribute( 'loading' );
			$tags->set_attribute( 'fetchpriority', 'high' );
		} else {
			$tags->set_attribute( 'loading', 'lazy' );
			$tags->set_attribute( 'fetchpriority', 'low' );
		}
		$tags->set_attribute( 'decoding', 'async' );
	}
	return $tags->get_updated_html();
}
// Same priority as above, added later, so it runs after the optimized-copy swap.
add_filter( 'the_content', 'buckzy_hero_slider_image_priority', 11 );
