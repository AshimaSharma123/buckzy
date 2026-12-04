<?php
/**
 * Title: FX & Treasury page: Liquidity Services
 * Slug: buckzy/fx-treasury-liquidity
 * Categories: buckzy
 * Keywords: fx, treasury, liquidity, pooling, reporting, crypto
 * Block Types: core/group
 * Post Types: page
 * Description: Tinted full-width band: "Liquidity Services" eyebrow, "Maximize Working Capital Efficiency" and three icon items on the left; the "Treasury Overview" dashboard running to the right edge (Figma "FX and Treasury Services").
 *
 * "Unified fiat + c rypto treasury management" is written as in Figma (spacing
 * kept until the client confirms the text, D51). Icons and the dashboard are
 * not exported yet (labelled placeholder slots).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_fx_split_section(
	array(
		'modifier' => 'liquidity',
		'eyebrow'  => __( 'Liquidity Services', 'buckzy' ),
		'title'    => __( 'Maximize Working Capital Efficiency', 'buckzy' ),
		'items'    => array(
			array( 'fx-treasury-services/maximize-icon1.png', __( 'blue person with a red badge, about 24 x 24', 'buckzy' ), __( 'Unified fiat + c rypto treasury management', 'buckzy' ), __( 'Manage fiat and digital assets from a single treasury platform, improving visibility, liquidity, and operational efficiency.', 'buckzy' ) ),
			array( 'fx-treasury-services/maximize-icon2.png', __( 'blue building with red bars, about 24 x 24', 'buckzy' ), __( 'Intra-company automated pooling', 'buckzy' ), __( 'Automatically consolidate and optimize funds across subsidiaries and business entities to maximize liquidity.', 'buckzy' ) ),
			array( 'fx-treasury-services/maximize-icon3.png', __( 'blue report with a red badge, about 24 x 24', 'buckzy' ), __( 'Enterprise grade reporting & audit logs', 'buckzy' ), __( 'Generate comprehensive reports with detailed audit trails, giving finance teams complete transparency, compliance.', 'buckzy' ) ),
		),
		'image'    => array( 'fx-treasury-services/maximize-right-img.png', __( '"Treasury Overview" dashboard (total, fiat and crypto balances, Balance by Currency donut, Cash Flow (30 Days) chart, Recent Transactions), cropped at the right page edge, about 707 x 502 visible', 'buckzy' ), 'fx-liquidity' ),
	)
);
