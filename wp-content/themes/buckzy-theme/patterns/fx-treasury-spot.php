<?php
/**
 * Title: FX & Treasury page: FX Spot Contracts
 * Slug: buckzy/fx-treasury-spot
 * Categories: buckzy
 * Keywords: fx, spot, currency conversion, rates, settlement, api
 * Block Types: core/group
 * Post Types: page
 * Description: "FX Spot Contracts" eyebrow, "Instant Currency Conversion For Global Businesses" and three icon items on the left; the "Live FX Rates" card on a world map on the right (Figma "FX and Treasury Services").
 *
 * The chart icon is the existing Industry Solutions export; the other icons and
 * the graphic are not exported yet (labelled placeholder slots).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_fx_split_section(
	array(
		'modifier' => 'spot',
		'eyebrow'  => __( 'FX Spot Contracts', 'buckzy' ),
		'title'    => __( 'Instant Currency Conversion For Global Businesses', 'buckzy' ),
		'items'    => array(
			array( 'fx-treasury-services/instant-icon1.png', __( 'blue bar chart with a red rising arrow', 'buckzy' ), __( 'Competitive real time market rates', 'buckzy' ), __( 'Access live FX pricing with transparent rates designed to optimize every currency conversion.', 'buckzy' ) ),
			array( 'fx-treasury-services/instant-icon2.png', __( 'blue storefront with a red awning, about 24 x 24', 'buckzy' ), __( 'Instant, T+0 or T+1 settlement', 'buckzy' ), __( 'Complete transactions quickly with flexible settlement options for faster global payments.', 'buckzy' ) ),
			array( 'fx-treasury-services/instant-icon3.png', __( 'blue "API" tile with a red top bar, about 24 x 24', 'buckzy' ), __( 'Direct API integration for automated trading', 'buckzy' ), __( 'Connect directly through APIs to automate FX workflows, improve efficiency, and manage currency transactions at scale.', 'buckzy' ) ),
		),
		'image'    => array( 'fx-treasury-services/instant-right-img.png', __( '"Live FX Rates" card (USD / EUR, GBP / USD, USD / JPY, AUD / USD with rate and 24h change) on a dotted world map, about 655 x 392', 'buckzy' ), 'fx-spot' ),
	)
);
