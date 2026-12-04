<?php
/**
 * Title: Industry: Gig Economy
 * Slug: buckzy/industry-gig
 * Categories: buckzy
 * Keywords: industry, gig economy, features
 * Description: Gig Economy section: centred heading and intro; illustration left; four features and button right. White background. Anchor #gig-economy. The button has no link until a destination is approved (D7). Figma Final > Industry Solutions 1743:1849, y 2271-3108.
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
		'anchor'   => 'gig-economy',
		'key'      => 'gig',
		'layout'   => 'centered',
		'tint'     => '',
		'label'    => __( 'Gig Economy', 'buckzy' ),
		'title'    => __( 'Fast, Flexible Payouts for a Global Workforce', 'buckzy' ),
		'intro'    => __( 'Pay gig workers, creators and contractors wherever they are, with named accounts and real-time payouts to bank accounts, mobile wallets and cards.', 'buckzy' ),
		'features' => array(
			array( __( 'Real-Time Payouts', 'buckzy' ), __( 'Realtime local payout rails into bank accounts and mobile wallets in 150+ countries, instantly and securely.', 'buckzy' ) ),
			array( __( 'Push to Card', 'buckzy' ), __( 'Pay workers directly to their cards through one unified network.', 'buckzy' ) ),
			array( __( 'Self Service Payee Management', 'buckzy' ), __( 'Let your platform onboard, manage and update payees easily, with real time payee verification to reduce payment errors and failures.', 'buckzy' ) ),
			array( __( 'Worker Cards', 'buckzy' ), __( 'Issue virtual or physical prepaid cards so workers can spend earned funds or stablecoin balances immediately.', 'buckzy' ) ),
		),
		'button'   => __( 'Schedule a Demo', 'buckzy' ),
		'image'    => 'global-workforce.png',
		'icons'    => array( 'workforce-icon1.png', 'workforce-icon2.png', 'workforce-icon3.png', 'workforce-icon4.png' ),
		'media'    => __( 'Gig Economy illustration with its background box, about 600 x 450', 'buckzy' ),
	)
);
