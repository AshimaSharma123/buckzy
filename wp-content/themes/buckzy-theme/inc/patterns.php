<?php
/**
 * Block pattern registration.
 *
 * Pattern files in /patterns are registered by WordPress automatically. This
 * file registers their category first.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Buckzy pattern category.
 */
function buckzy_register_pattern_category() {
	register_block_pattern_category(
		'buckzy',
		array( 'label' => __( 'Buckzy sections', 'buckzy' ) )
	);
}
add_action( 'init', 'buckzy_register_pattern_category', 5 );
