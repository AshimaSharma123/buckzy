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
require_once BUCKZY_DIR . '/inc/patterns.php';
require_once BUCKZY_DIR . '/inc/blocks.php';
