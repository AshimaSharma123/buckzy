<?php
/**
 * Theme setup: supports, text domain, menu locations and widget areas.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and the translation text domain.
 */
function buckzy_setup() {
	load_theme_textdomain( 'buckzy', BUCKZY_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 49,
			'width'       => 113,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	add_editor_style(
		array(
			'assets/css/tokens.css',
			'assets/css/base.css',
			'assets/css/components.css',
			'assets/css/home.css',
			'assets/css/product.css',
			'assets/css/industry.css',
			'assets/css/about.css',
			'assets/css/newsletter.css',
			'assets/css/contact.css',
			'assets/css/product-detail.css',
			'assets/css/global-accounts.css',
			'assets/css/stablecoins.css',
			'assets/css/fx-treasury.css',
			'assets/css/card-issuing.css',
			'assets/css/faq.css',
		)
	);
}
add_action( 'after_setup_theme', 'buckzy_setup' );

/**
 * Register menu locations.
 *
 * Locations only: every menu item is created in WordPress, because the menu
 * structure is a pending client decision (D1).
 */
function buckzy_register_menus() {
	register_nav_menus(
		array(
			'primary'           => __( 'Primary menu (header)', 'buckzy' ),
			'header-actions'    => __( 'Header buttons (Sign in, Contact)', 'buckzy' ),
			'footer-products'   => __( 'Footer: Products column', 'buckzy' ),
			'footer-industries' => __( 'Footer: Industry Solutions column', 'buckzy' ),
			'footer-resources'  => __( 'Footer: Resources column', 'buckzy' ),
			'footer-social'     => __( 'Footer: Social links', 'buckzy' ),
		)
	);
}
add_action( 'after_setup_theme', 'buckzy_register_menus' );

/**
 * Register footer widget areas (block editor widgets).
 */
function buckzy_register_sidebars() {
	$areas = array(
		'footer-legal'     => __( 'Footer: Legal text', 'buckzy' ),
		'footer-awards'    => __( 'Footer: Award badges', 'buckzy' ),
		'footer-copyright' => __( 'Footer: Copyright bar', 'buckzy' ),
	);

	foreach ( $areas as $id => $name ) {
		register_sidebar(
			array(
				'id'            => $id,
				'name'          => $name,
				'before_widget' => '<div class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h2 class="screen-reader-text">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'buckzy_register_sidebars' );
