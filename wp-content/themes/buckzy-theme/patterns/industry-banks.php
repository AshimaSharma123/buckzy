<?php
/**
 * Title: Industry: Banks
 * Slug: buckzy/industry-banks
 * Categories: buckzy
 * Keywords: industry, banks, features
 * Description: Banks section: heading, intro and illustration left; four features and button right. White background. Anchor #banks. The button has no link until a destination is approved (D7). Figma Final > Industry Solutions 1743:1849, y 596-1375.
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
		'anchor'   => 'banks',
		'key'      => 'banks',
		'layout'   => 'media-left',
		'tint'     => '',
		'label'    => __( 'Banks', 'buckzy' ),
		'title'    => __( 'Extend Your Global Reach Without Extending Your Infrastructure', 'buckzy' ),
		'intro'    => __( 'Offer named accounts to your non-resident clients in the US, Canada, Europe, the UK and a dozen other currencies, and settle cross-border payments through Buckzy\'s ISO20022 compliant network.', 'buckzy' ),
		'features' => array(
			array( __( 'Named Accounts for Non-Resident Clients', 'buckzy' ), __( 'Open fiat named accounts for regulated entities, corporates and individuals, with access to local payment rails, SWIFT and Stablecoin on-ramp services for first- and third-party payments.', 'buckzy' ) ),
			array( __( 'Global Clearing & Settlement', 'buckzy' ), __( 'Faster clearing and settlement into 150+ countries using local payment rails, built on ISO20022 standards.', 'buckzy' ) ),
			array( __( 'Compliance on a semi-reliance model', 'buckzy' ), __( 'We never contact your client. We work with your team on any RFIs so your solution remains white-label.', 'buckzy' ) ),
			array( __( 'Digital Asset Readiness', 'buckzy' ), __( 'Offer clients wallets, secure custody and instant on/off-ramps through Buckzy\'s Wallet-as-a-Service and MPC security.', 'buckzy' ) ),
		),
		'button'   => __( 'Get in Touch', 'buckzy' ),
		'image'    => 'infra-img.png',
		'icons'    => array( 'infra-icon1.png', 'infra-icon2.png', 'infra-icon3.png', 'infra-icon4.png' ),
		'media'    => __( 'Banks illustration with its background box, about 510 x 375', 'buckzy' ),
	)
);
