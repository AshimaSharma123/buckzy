<?php
/**
 * Title: Industry: Corporates
 * Slug: buckzy/industry-corporates
 * Categories: buckzy
 * Keywords: industry, corporates, features
 * Description: Corporates section: heading, intro and illustration left; four features and button right. Blue-tinted band (#f3f6ff). Anchor #corporates. The button has no link until a destination is approved (D7). Figma Final > Industry Solutions 1743:1849, y 3108-3898.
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
		'anchor'   => 'corporates',
		'key'      => 'corporates',
		'layout'   => 'media-left',
		'tint'     => 'tint-blue',
		'label'    => __( 'Corporates', 'buckzy' ),
		'title'    => __( 'One Treasury View Across Every Market', 'buckzy' ),
		'intro'    => __( 'Get real-time visibility and control across global balances, payments, receipts and settlements from a single Global Treasury Management Dashboard.', 'buckzy' ),
		'features' => array(
			array( __( 'Multi Currency Bank Accounts', 'buckzy' ), __( 'Unified visibility into global balances via a single IBAN interface. Streamline treasury management without multiple bank relationships.', 'buckzy' ) ),
			array( __( 'FX Spot & Forward Contracts', 'buckzy' ), __( 'Competitive real time rates with instant T+0 or T+1 settlement, plus forward contracts of up to five years with flexible draw down options and zero hidden fees.', 'buckzy' ) ),
			array( __( 'Intra Company Automated Pooling', 'buckzy' ), __( 'Automatically consolidate and optimize funds across subsidiaries and business entities to maximize liquidity.', 'buckzy' ) ),
			array( __( 'Corporate Expense Cards', 'buckzy' ), __( 'Launch prepaid or secured card programs for corporate expenses and payroll, with granular spend controls.', 'buckzy' ) ),
		),
		'button'   => __( 'Get in Touch', 'buckzy' ),
		'image'    => 'treasury.png',
		'icons'    => array( 'treasury-icon1.png', 'treasury-icon2.png', 'treasury-icon3.png', 'treasury-icon4.png' ),
		'media'    => __( 'Corporates illustration with its rounded gradient box, about 600 x 387', 'buckzy' ),
	)
);
