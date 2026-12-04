<?php
/**
 * Title: Industry: Fintechs
 * Slug: buckzy/industry-fintechs
 * Categories: buckzy
 * Keywords: industry, fintechs, features
 * Description: Fintechs section: heading, intro, four features and button left; illustration right. White background. Anchor #fintechs. The button has no link until a destination is approved (D7). Figma Final > Industry Solutions 1743:1849, y 3898-4847.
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
		'anchor'   => 'fintechs',
		'key'      => 'fintechs',
		'layout'   => 'media-right',
		'tint'     => '',
		'label'    => __( 'Fintechs', 'buckzy' ),
		'title'    => __( 'Build and Scale Financial Products on Buckzy', 'buckzy' ),
		'intro'    => __( 'Named accounts, FBO accounts and API-first infrastructure to launch payments, banking and card products, and scale them across markets.', 'buckzy' ),
		'features' => array(
			array( __( '100+ API Endpoints', 'buckzy' ), __( 'Designed to support diverse transaction banking use cases and customer journeys.', 'buckzy' ) ),
			array( __( 'Collection and Payouts', 'buckzy' ), __( 'Buckzy\'s network expands over 150 countries for payouts and 50+ markets for collections. All markets can be accessed via local rails, SWIFT and Stablecoin.', 'buckzy' ) ),
			array( __( 'Compliance-first Approach', 'buckzy' ), __( 'Buckzy\'s highly skilled compliance team is trained in understanding more complex use cases and allows us to frequently find solutions to some of the most interesting opportunities.', 'buckzy' ) ),
			array( __( 'Semi-reliance model', 'buckzy' ), __( 'Buckzy works on a semi-reliance model. Our team works closely with our partners\' compliance teams to ensure we meet our regulatory obligations, while preserving the white-label nature of our partnerships.', 'buckzy' ) ),
		),
		'button'   => __( 'Get in Touch', 'buckzy' ),
		'image'    => 'buckzy.png',
		'icons'    => array( 'buckzy-icon1.png', 'buckzy-icon2.png', 'buckzy-icon3.png', 'buckzy-icon4.png' ),
		'media'    => __( 'Fintechs illustration with its rounded background box, about 607 x 527', 'buckzy' ),
	)
);
