<?php
/**
 * Title: Industry: Hero
 * Slug: buckzy/industry-hero
 * Categories: buckzy
 * Keywords: industry, hero, solutions
 * Description: Rounded tinted hero card with centred label, page heading, intro and Schedule a Demo button (Figma Final > Industry Solutions 1743:1849, y 112-596). The button has no link until a destination is approved (D7).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"bz-industry-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-industry-hero"><!-- wp:group {"className":"bz-industry-wrap bz-industry-hero__card","layout":{"type":"default"}} -->
<div class="wp-block-group bz-industry-wrap bz-industry-hero__card"><?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup, escaped in the builder.
echo buckzy_industry_head_block(
	__( 'Industry Solutions', 'buckzy' ),
	__( 'Financial Infrastructure Built for Your Industry', 'buckzy' ),
	__( 'From banks and marketplaces to crypto platforms and remittance companies, Buckzy gives every business the white-label financial infrastructure they need to provide their clients with the ideal customer experience.', 'buckzy' ),
	1,
	'bz-industry-head--center bz-industry-hero__head'
);
?>

<?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup, escaped in the builder.
echo buckzy_industry_button_block( __( 'Schedule a Demo', 'buckzy' ), 'center' );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
