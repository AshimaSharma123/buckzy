<?php
/**
 * Title: FX & Treasury page: FX Forward Contracts
 * Slug: buckzy/fx-treasury-forward
 * Categories: buckzy
 * Keywords: fx, forward, contracts, fixed rates, fees
 * Block Types: core/group
 * Post Types: page
 * Description: "FX Forward Contracts" eyebrow, "Plan Ahead with Fixed Exchange Rates" and three icon items on the left; the "Forward Contract" card on the right (Figma "FX and Treasury Services").
 *
 * Icons and the card graphic are not exported yet (labelled placeholder slots).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_fx_split_section(
	array(
		'modifier' => 'forward',
		'eyebrow'  => __( 'FX Forward Contracts', 'buckzy' ),
		'title'    => __( 'Plan Ahead with Fixed Exchange Rates', 'buckzy' ),
		'items'    => array(
			array( 'fx-treasury-services/rates-icon1.png', __( 'red and blue padlock, about 24 x 24', 'buckzy' ), __( 'Lock rates for up to 5 year contracts', 'buckzy' ), __( 'Secure today exchange rates for future transactions with contracts extending up to five years, providing cost certainty.', 'buckzy' ) ),
			array( 'fx-treasury-services/rates-icon2.png', __( 'blue calendar with a red top, about 24 x 24', 'buckzy' ), __( 'Flexible draw down options', 'buckzy' ), __( 'Access your contracted funds when needed with flexible draw down options designed to support evolving payment schedules.', 'buckzy' ) ),
			array( 'fx-treasury-services/rates-icon3.png', __( 'blue card with a red badge, about 24 x 24', 'buckzy' ), __( 'Zero hidden transaction fees', 'buckzy' ), __( 'Trade with complete transparency through straightforward pricing and zero hidden fees, ensuring predictable costs on every transaction.', 'buckzy' ) ),
		),
		'image'    => array( 'fx-treasury-services/forward-contract.png', __( '"Forward Contract" card (Active; contract ID, EUR / USD, amount, forward rate, settlement and maturity dates, total USD amount), about 526 x 385', 'buckzy' ), 'fx-forward' ),
	)
);
