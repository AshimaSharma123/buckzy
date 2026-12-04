<?php
/**
 * Title: About Us: Our Vision
 * Slug: buckzy/about-vision
 * Categories: buckzy
 * Keywords: about, vision, story
 * Description: Light-blue band (#f3f6ff): "OUR VISION" label, heading and text on the left, globe photo on the right (Figma Final > About Us 1296:5370, y 1126-1752). Followed by "Our Mission" in the same band.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup, escaped in the builder.
echo buckzy_about_story_block(
	'media-right',
	'about-us/our-vision.png',
	__( 'glass globe over a city skyline at sunset, 646 x 516', 'buckzy' ),
	__( 'OUR VISION', 'buckzy' ),
	__( 'Transform the global money movement experience.', 'buckzy' ),
	__( 'Our vision is to transform the global money movement experience through the creation of a real-time payments ecosystem.', 'buckzy' )
);
