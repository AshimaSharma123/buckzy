<?php
/**
 * Title: Industry: Remittances Companies
 * Slug: buckzy/industry-remittances
 * Categories: buckzy
 * Keywords: industry, remittances companies, features
 * Description: Remittances Companies section: heading, intro, four features and button left; illustration right. Tinted band (#f7fcff). Anchor #remittances-companies. The button has no link until a destination is approved (D7). Figma Final > Industry Solutions 1743:1849, y 6486-7303.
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
		'anchor'   => 'remittances-companies',
		'key'      => 'remittances',
		'layout'   => 'media-right',
		'tint'     => 'tint',
		'label'    => __( 'Remittances Companies', 'buckzy' ),
		'title'    => __( 'Real-Time Remittances, End to End', 'buckzy' ),
		'intro'    => __( 'Named account and sub-account infrastructure in major markets for payins, payouts and cross-border treasury movement.', 'buckzy' ),
		'features' => array(
			array( __( 'Collect in Local Currencies', 'buckzy' ), __( 'Collections in 50+ markets via local rails, SWIFT or Stablecoin on named or virtual accounts.', 'buckzy' ) ),
			array( __( 'Deliver in Real Time', 'buckzy' ), __( 'Payouts into bank accounts and mobile wallets in 150+ countries, instantly and securely.', 'buckzy' ) ),
			array( __( 'Treasury Across Corridors', 'buckzy' ), __( 'Manage balances across 40+ currencies with real time conversion and local settlement, and use Stablecoin rails for fast funds mobility.', 'buckzy' ) ),
			array( __( 'Compliance & Payee Verification', 'buckzy' ), __( 'KYC verification, sanctions screening, transaction monitoring and real time payee verification on every transfer.', 'buckzy' ) ),
		),
		'button'   => __( 'Get in Touch', 'buckzy' ),
		'image'    => 'real-time-remit.png',
		'icons'    => array( 'realtime-icon1.png', 'realtime-icon2.png', 'realtime-icon3.png', 'realtime-icon4.png' ),
		'media'    => __( 'Remittances illustration with its rounded background box, about 607 x 525', 'buckzy' ),
	)
);
