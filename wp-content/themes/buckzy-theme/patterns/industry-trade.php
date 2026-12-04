<?php
/**
 * Title: Industry: Global Trade Platforms
 * Slug: buckzy/industry-trade
 * Categories: buckzy
 * Keywords: industry, global trade platforms, features
 * Description: Global Trade Platforms section: heading, intro and illustration left; four features and button right. White background. Anchor #global-trade-payment-platforms. The button has no link until a destination is approved (D7). Figma Final > Industry Solutions 1743:1849, y 5688-6486.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Markup builder: inc/industry-patterns.php. Text is copied word for word from Figma.
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup, escaped in the builder.
echo buckzy_industry_section_markup(
	array(
		'anchor'   => 'global-trade-payment-platforms',
		'key'      => 'trade',
		'layout'   => 'media-left',
		'tint'     => '',
		'label'    => __( 'Global Trade Platforms', 'buckzy' ),
		'title'    => __( 'Move Trade Payments Across Borders With Confidence', 'buckzy' ),
		'intro'    => __( 'An API-first platform with access to named accounts, local rails, SWIFT and Stablecoin, so trade platforms can collect, convert and settle in the currencies their customers use.', 'buckzy' ),
		'features' => array(
			array( __( 'Named Accounts in Major Markets', 'buckzy' ), __( 'Collect from buyers in their local currency into named or virtual accounts.', 'buckzy' ) ),
			array( __( 'FX Forward Contracts', 'buckzy' ), __( 'Lock rates for up to five years for cost certainty on future settlements, with flexible draw down options.', 'buckzy' ) ),
			array( __( 'Local Rails and SWIFT', 'buckzy' ), __( 'Settle into 150+ countries over local payment rails, with SWIFT integrated into the same network.', 'buckzy' ) ),
			array( __( 'Custom Payment Workflows', 'buckzy' ), __( 'Build flexible payment workflows with intelligent routing, compliance controls and automated processes.', 'buckzy' ) ),
		),
		'button'   => __( 'Schedule a Demo', 'buckzy' ),
		'image'    => 'borders-img.png',
		'icons'    => array( 'borders-icon1.png', 'borders-icon2.png', 'borders-icon3.png', 'borders-icon4.png' ),
		'media'    => __( 'Global Trade illustration with its background box, about 600 x 375 (size uncertain)', 'buckzy' ),
	)
);
