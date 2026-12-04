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

	// Stats strip counter (every page with the strip; nothing happens elsewhere).
	wp_enqueue_script(
		'buckzy-stats',
		BUCKZY_URI . '/assets/js/stats.js',
		array(),
		buckzy_asset_version( '/assets/js/stats.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	// Header menu button (small screens).
	wp_enqueue_script(
		'buckzy-header',
		BUCKZY_URI . '/assets/js/header.js',
		array(),
		buckzy_asset_version( '/assets/js/header.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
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

	// Hero image slider (no dependencies, deferred). The stats counter is in stats.js (all pages).
	wp_enqueue_script(
		'buckzy-home',
		BUCKZY_URI . '/assets/js/home.js',
		array(),
		buckzy_asset_version( '/assets/js/home.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	// Hero background is a CSS image. Use the 2x export on high-density
	// screens once assets/img/home/hero-background@2x.png exists.
	$hero_2x = buckzy_theme_image_2x_url( '/assets/img/home/hero-background.png' );
	if ( $hero_2x ) {
		$hero_1x = BUCKZY_URI . '/assets/img/home/hero-background.png';
		wp_add_inline_style(
			'buckzy-home',
			sprintf(
				':is(.home,.editor-styles-wrapper) .bz-hero{background-image:image-set(url("%1$s") 1x,url("%2$s") 2x),linear-gradient(90deg,#fff 0,#fff 24%%,#dfe3ec 40%%,#a4b0c8 62%%,#5d7aa3 80%%,#35568a 100%%);}',
				esc_url_raw( $hero_1x ),
				esc_url_raw( $hero_2x )
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'buckzy_enqueue_home_assets' );

/**
 * Product page section styles. Loaded only on pages that use the
 * "Product page" template, so the homepage and other pages are not affected.
 */
function buckzy_enqueue_product_assets() {
	if ( ! is_page_template( 'templates/template-product.php' ) ) {
		return;
	}

	wp_enqueue_style(
		'buckzy-product',
		BUCKZY_URI . '/assets/css/product.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/product.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_enqueue_product_assets' );

/**
 * Industry Solutions page section styles. Loaded only on pages that use the
 * "Industry Solutions page" template, so the homepage, the Product page and
 * other pages are not affected.
 */
function buckzy_enqueue_industry_assets() {
	if ( ! is_page_template( 'templates/template-industry.php' ) ) {
		return;
	}

	wp_enqueue_style(
		'buckzy-industry',
		BUCKZY_URI . '/assets/css/industry.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/industry.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_enqueue_industry_assets' );

/**
 * About Us page section styles. Loaded only on pages that use the "About Us
 * page" template, so the homepage, the Product and Industry pages and other
 * pages are not affected.
 */
function buckzy_enqueue_about_assets() {
	if ( ! is_page_template( 'templates/template-about.php' ) ) {
		return;
	}

	wp_enqueue_style(
		'buckzy-about',
		BUCKZY_URI . '/assets/css/about.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/about.css' )
	);

	// Leadership team slider (no dependencies, deferred).
	wp_enqueue_script(
		'buckzy-about',
		BUCKZY_URI . '/assets/js/about.js',
		array(),
		buckzy_asset_version( '/assets/js/about.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_enqueue_about_assets' );

/**
 * Contact Us page styles and the optional inline form validation. Loaded only
 * with the "Contact Us page" template.
 */
function buckzy_enqueue_contact_assets() {
	if ( ! is_page_template( 'templates/template-contact.php' ) ) {
		return;
	}

	wp_enqueue_style(
		'buckzy-contact',
		BUCKZY_URI . '/assets/css/contact.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/contact.css' )
	);

	wp_enqueue_script(
		'buckzy-contact',
		BUCKZY_URI . '/assets/js/contact.js',
		array(),
		buckzy_asset_version( '/assets/js/contact.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_enqueue_contact_assets' );

/**
 * FAQ page styles and the accordion script. Loaded only with the "FAQ page"
 * template.
 */
function buckzy_enqueue_faq_assets() {
	if ( ! is_page_template( 'templates/template-faq.php' ) ) {
		return;
	}

	wp_enqueue_style(
		'buckzy-faq',
		BUCKZY_URI . '/assets/css/faq.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/faq.css' )
	);

	wp_enqueue_script(
		'buckzy-faq',
		BUCKZY_URI . '/assets/js/faq.js',
		array(),
		buckzy_asset_version( '/assets/js/faq.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_enqueue_faq_assets' );

/**
 * Newsletter band styles (reusable pattern buckzy/newsletter-band). Loaded on
 * the About Us template, and on any other single page or post whose content
 * contains the band (for example a future Blogs page), so pages without the
 * band are not affected.
 */
function buckzy_enqueue_newsletter_assets() {
	$load = is_page_template( 'templates/template-about.php' );
	if ( ! $load && is_singular() ) {
		$post = get_queried_object();
		$load = $post instanceof WP_Post && false !== strpos( (string) $post->post_content, 'bz-newsletter' );
	}
	if ( ! $load ) {
		return;
	}

	wp_enqueue_style(
		'buckzy-newsletter',
		BUCKZY_URI . '/assets/css/newsletter.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/newsletter.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_enqueue_newsletter_assets' );
