<?php
/**
 * Title: Industry: International Students
 * Slug: buckzy/industry-students
 * Categories: buckzy
 * Keywords: industry, international students, features
 * Description: International Students section: centred heading and intro; illustration left; four features and button right. White background. Anchor #international-student-payments. The button has no link until a destination is approved (D7). Figma Final > Industry Solutions 1743:1849, y 7303-8258.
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
		'anchor'   => 'international-student-payments',
		'key'      => 'students',
		'layout'   => 'centered',
		'tint'     => '',
		'label'    => __( 'International Students', 'buckzy' ),
		'title'    => __( 'Banking Ready Before Students Land', 'buckzy' ),
		'intro'    => __( 'Give international students a local account and the payment tools they need from day one. Buckzy powers education payment platforms, student-focused fintechs and institutions with named accounts, tuition and living-expense payments, and cards for students in the US, UK, Eurozone, Canada and a dozen other markets. All white-label, all via Buckzy\'s API, on a semi-reliance compliance model.', 'buckzy' ),
		'features' => array(
			array( __( 'Named Accounts for Non-Resident Students', 'buckzy' ), __( 'Open a named account in local currency before a student arrives, so they can receive funds from home, pay tuition and rent, and expenses when they arrive. All with access to local payment rails, SWIFT and Stablecoin on-ramp services.', 'buckzy' ) ),
			array( __( 'Tuition and Fee Payments', 'buckzy' ), __( 'Collect from students and their families in 50+ markets through local rails, SWIFT or Stablecoin, and settle to institutions in local currency with competitive real time FX rates and T+0 or T+1 settlement.', 'buckzy' ) ),
			array( __( 'Money From Home', 'buckzy' ), __( 'Let families send support in their own currency, converted at competitive real time rates and delivered straight into the student\'s named account.', 'buckzy' ) ),
			array( __( 'Student Cards', 'buckzy' ), __( 'Issue virtual cards instantly, ready for Apple Pay and Google Pay, with branded physical cards to follow and prepaid spend controls that help students manage their budget.', 'buckzy' ) ),
		),
		'button'   => __( 'Get in Touch', 'buckzy' ),
		'image'    => 'student-land.png',
		'icons'    => array( 'studentland-icon1.png', 'studentland-icon2.png', 'studentland-icon3.png', 'studentland-icon4.png' ),
		'media'    => __( 'International Students illustration, about 600 x 440 (size uncertain)', 'buckzy' ),
	)
);
