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
