<?php
/**
 * Buckzy theme bootstrap.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BUCKZY_VERSION', '0.3.0' );
define( 'BUCKZY_DIR', get_template_directory() );
define( 'BUCKZY_URI', get_template_directory_uri() );

require_once BUCKZY_DIR . '/inc/setup.php';
require_once BUCKZY_DIR . '/inc/enqueue.php';
require_once BUCKZY_DIR . '/inc/template-tags.php';
require_once BUCKZY_DIR . '/inc/images.php';
require_once BUCKZY_DIR . '/inc/patterns.php';
require_once BUCKZY_DIR . '/inc/blocks.php';
require_once BUCKZY_DIR . '/inc/setup-content.php';
require_once BUCKZY_DIR . '/inc/home-setup.php';
require_once BUCKZY_DIR . '/inc/product-setup.php';
require_once BUCKZY_DIR . '/inc/industry-patterns.php';
require_once BUCKZY_DIR . '/inc/industry-setup.php';
require_once BUCKZY_DIR . '/inc/about-patterns.php';
require_once BUCKZY_DIR . '/inc/about-setup.php';
require_once BUCKZY_DIR . '/inc/team.php';
require_once BUCKZY_DIR . '/inc/newsletter.php';
require_once BUCKZY_DIR . '/inc/blog.php';
require_once BUCKZY_DIR . '/inc/blog-setup.php';
require_once BUCKZY_DIR . '/inc/news.php';
require_once BUCKZY_DIR . '/inc/contact.php';
require_once BUCKZY_DIR . '/inc/contact-setup.php';
require_once BUCKZY_DIR . '/inc/product-detail.php';
require_once BUCKZY_DIR . '/inc/product-detail-setup.php';
require_once BUCKZY_DIR . '/inc/global-accounts.php';
require_once BUCKZY_DIR . '/inc/global-accounts-setup.php';
require_once BUCKZY_DIR . '/inc/stablecoins.php';
require_once BUCKZY_DIR . '/inc/stablecoins-setup.php';
require_once BUCKZY_DIR . '/inc/faq-setup.php';
require_once BUCKZY_DIR . '/inc/fx-treasury.php';
require_once BUCKZY_DIR . '/inc/fx-treasury-setup.php';
require_once BUCKZY_DIR . '/inc/card-issuing.php';
require_once BUCKZY_DIR . '/inc/card-issuing-setup.php';
require_once BUCKZY_DIR . '/inc/developers-popup.php';
require_once BUCKZY_DIR . '/inc/seo.php';
require_once BUCKZY_DIR . '/inc/seo-setup.php';
require_once BUCKZY_DIR . '/inc/theme-setup.php';
