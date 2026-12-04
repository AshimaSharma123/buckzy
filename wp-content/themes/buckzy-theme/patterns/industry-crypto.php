<?php
/**
 * Title: Industry: Crypto Platforms
 * Slug: buckzy/industry-crypto
 * Categories: buckzy
 * Keywords: industry, crypto platforms, features
 * Description: Crypto Platforms section: centred heading and intro; illustration left; four features and button right. Tinted band (#f7fcff). Anchor #crypto-platforms. The button has no link until a destination is approved (D7). Figma Final > Industry Solutions 1743:1849, y 4847-5688.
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
		'anchor'   => 'crypto-platforms',
		'key'      => 'crypto',
		'layout'   => 'centered',
		'tint'     => 'tint',
		'label'    => __( 'Crypto Platforms', 'buckzy' ),
		'title'    => __( 'The Bridge Between Fiat and Digital Assets', 'buckzy' ),
		'intro'    => __( 'Named fiat accounts for regulated entities and their clients, with access to local rails and SWIFT for secure on/off-ramps and stablecoin powered transactions.', 'buckzy' ),
		'features' => array(
			array( __( 'Instant On/Off-Ramp', 'buckzy' ), __( 'Seamless conversions between fiat and crypto, and between different coins, through an integrated API-first platform.', 'buckzy' ) ),
			array( __( 'Global Liquidity & OTC', 'buckzy' ), __( 'Competitive liquidity rates for major traded cryptocurrencies through flexible APIs, or work directly with our OTC desk for larger transaction sizes.', 'buckzy' ) ),
			array( __( 'Wallet-as-a-Service & Custody', 'buckzy' ), __( 'High security MPC wallets with granular policy controls and multi chain support, from thousands to millions of users.', 'buckzy' ) ),
			array( __( 'Stablecoin Enabled Cards', 'buckzy' ), __( 'Enable modern spending by linking card balances to digital asset and stablecoin wallets.', 'buckzy' ) ),
		),
		'button'   => __( 'Get in Touch', 'buckzy' ),
		'image'    => 'bridge-img.png',
		'icons'    => array( 'bridge-icon1.png', 'bridge-icon2.png', 'bridge-icon3.png', 'bridge-icon4.png' ),
		'media'    => __( 'Crypto Platforms illustration, about 600 x 440 (size uncertain)', 'buckzy' ),
	)
);
