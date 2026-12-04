<?php
/**
 * Title: Industry: Digital Marketplaces
 * Slug: buckzy/industry-marketplaces
 * Categories: buckzy
 * Keywords: industry, digital marketplaces, features
 * Description: Digital Marketplaces section: heading, intro, four features and button left; illustration right. Tinted band (#f7fcff). Anchor #digital-marketplaces. The button has no link until a destination is approved (D7). Figma Final > Industry Solutions 1743:1849, y 1375-2271.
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
		'anchor'   => 'digital-marketplaces',
		'key'      => 'marketplaces',
		'layout'   => 'media-right',
		'tint'     => 'tint',
		'label'    => __( 'Digital Marketplaces', 'buckzy' ),
		'title'    => __( 'Pay In and Pay Out at Marketplace Scale', 'buckzy' ),
		'intro'    => __( 'Run buyer collections and seller payouts globally with FBO accounts, segregated sub-accounts and access to local rails, SWIFT and Stablecoin.', 'buckzy' ),
		'features' => array(
			array( __( 'FBO Accounts & Segregated Sub-Accounts', 'buckzy' ), __( 'Hold and segregate funds for every seller, and provision virtual IBANs linked to your master FBO account to identify inbound payments and automate reconciliation.', 'buckzy' ) ),
			array( __( 'Mass Payouts to 150+ Countries', 'buckzy' ), __( 'Send individual or bulk payouts through Buckzy APIs or portal to bank accounts, digital wallets and cards.', 'buckzy' ) ),
			array( __( 'Global Collections', 'buckzy' ), __( 'Collect in 150+ countries with pre integrated access to 50+ alternate payment methods and a pre built, hosted checkout page.', 'buckzy' ) ),
			array( __( 'Fraud Prevention', 'buckzy' ), __( 'Integrated fraud prevention and AI powered payment processing optimizations to decrease fraud and improve authorization rates.', 'buckzy' ) ),
		),
		'button'   => __( 'Schedule a Demo', 'buckzy' ),
		'image'    => 'payin-payout.png',
		'icons'    => array( 'payin-payout-icon1.png', 'payin-payout-icon2.png', 'payin-payout-icon3.png', 'payin-payout-icon4.png' ),
		'media'    => __( 'Digital Marketplaces illustration with its rounded background box, about 607 x 525', 'buckzy' ),
	)
);
