<?php
/**
 * Title: About Us: Our Mission
 * Slug: buckzy/about-mission
 * Categories: buckzy
 * Keywords: about, mission, story
 * Description: Light-blue band (#f3f6ff): photo of a Tether (USDT) payment on the left, "OUR MISSION" label, heading and text on the right (Figma Final > About Us 1296:5370, y 1752-2376). Placed after "Our Vision", they share one band.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup, escaped in the builder.
echo buckzy_about_story_block(
	'media-left',
	'about-us/our-mission.png',
	__( 'customer paying with a phone QR code at a Tether (USDT) card terminal, 645 x 515', 'buckzy' ),
	__( 'OUR MISSION', 'buckzy' ),
	__( 'Make sending money globally feel immediate and dependable.', 'buckzy' ),
	__( 'Our mission is to enable customers to send money globally, in real time, and through a safe, secure and convenient payments ecosystem.', 'buckzy' )
);
