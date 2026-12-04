<?php
/**
 * Title: Card Issuing page: Flexible Card Programs For Every Business Model
 * Slug: buckzy/card-issuing-programs
 * Categories: buckzy
 * Keywords: card issuing, secured credit, prepaid, programs
 * Block Types: core/group
 * Post Types: page
 * Description: Centred heading and intro, then two tinted cards (Secured Credit Card Programs, Prepaid Card Programs), each with its interface graphic (Figma "Card Issuing Solutions").
 *
 * Both graphics are not exported yet (labelled placeholder slots).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$buckzy_programs = array(
	array( __( 'Secured Credit Card Programs', 'buckzy' ), __( 'Build modern credit experiences with real time underwriting and dynamic credit limits.', 'buckzy' ), 'card-issuing-solutions/secured-credit-card.png', __( '"Credit Overview" (available credit, credit limit), Recent Activity list, dark blue VISA business card and Card Controls toggles, about 468 x 342', 'buckzy' ), 'ci-secured' ),
	array( __( 'Prepaid Card Programs', 'buckzy' ), __( 'Launch flexible prepaid programs for corporate expenses, payroll, or customer rewards.', 'buckzy' ), 'card-issuing-solutions/prepaid-card.png', __( '"Prepaid Balance" ($2,450.00) with a blue card, Recent Transactions list and the front and back of a white prepaid card, about 430 x 340', 'buckzy' ), 'ci-prepaid' ),
);
?>
<!-- wp:group {"align":"full","className":"bz-card-issuing-programs","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-card-issuing-programs"><!-- wp:group {"className":"bz-pd-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap"><!-- wp:heading {"textAlign":"center","className":"bz-pd-title bz-card-issuing-heading"} -->
<h2 class="wp-block-heading has-text-align-center bz-pd-title bz-card-issuing-heading"><?php echo esc_html__( 'Flexible Card Programs For Every Business Model', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"bz-card-issuing-intro"} -->
<p class="has-text-align-center bz-card-issuing-intro"><?php echo esc_html__( 'Build modern payment experiences with flexible card infrastructure designed for businesses of every size and industry.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-card-issuing-programs__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bz-card-issuing-programs__grid"><?php foreach ( $buckzy_programs as $buckzy_program ) : ?><!-- wp:group {"className":"bz-card-issuing-program","layout":{"type":"default"}} -->
<div class="wp-block-group bz-card-issuing-program"><!-- wp:heading {"level":3,"className":"bz-card-issuing-program__title"} -->
<h3 class="wp-block-heading bz-card-issuing-program__title"><?php echo esc_html( $buckzy_program[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-card-issuing-program__text"} -->
<p class="bz-card-issuing-program__text"><?php echo esc_html( $buckzy_program[1] ); ?></p>
<!-- /wp:paragraph -->

<?php
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	echo buckzy_pd_image_block( $buckzy_program[2], $buckzy_program[3], $buckzy_program[4] );
	?></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
