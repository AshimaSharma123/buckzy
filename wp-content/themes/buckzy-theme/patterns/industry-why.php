<?php
/**
 * Title: Industry: Why Buckzy
 * Slug: buckzy/industry-why
 * Categories: buckzy
 * Keywords: industry, why, stats, compliance
 * Description: Blue-tinted band (#f3f6ff): "Why Buckzy" heading and registration text over a faint dotted world map on the left, six stat cards (2 x 3) on the right (Figma Final > Industry Solutions 1743:1849, y 8258-8752).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Figma order, row by row: icon file (assets/img/industries/), value, caption.
$buckzy_cards = array(
	array( 'payout-countries-icon.png', __( '150+', 'buckzy' ), __( 'Payout countries', 'buckzy' ) ),
	array( 'iban-currencies.png', __( '20+', 'buckzy' ), __( 'IBAN currencies', 'buckzy' ) ),
	array( 'collection-markets.png', __( '50+', 'buckzy' ), __( 'Collection markets', 'buckzy' ) ),
	array( 'api-endpoints.png', __( '100+', 'buckzy' ), __( 'API endpoints', 'buckzy' ) ),
	array( 'complaint.png', __( 'ISO20022', 'buckzy' ), __( 'Compliant', 'buckzy' ) ),
	array( 'level1-card-security.png', __( 'PCI DSS', 'buckzy' ), __( 'Level 1 card security', 'buckzy' ) ),
);
?>
<!-- wp:group {"align":"full","className":"bz-industry-why","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-industry-why"><!-- wp:group {"className":"bz-industry-wrap bz-industry-why__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-industry-wrap bz-industry-why__inner"><!-- wp:group {"className":"bz-industry-why__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-industry-why__text"><?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup, escaped in the builder.
echo buckzy_industry_image_block( 'whyBuckzy-map.png', __( 'faint dotted world map behind the text, about 485 x 287', 'buckzy' ), 'map' );
?>

<!-- wp:paragraph {"className":"bz-industry-label"} -->
<p class="bz-industry-label"><?php echo esc_html__( 'Why Buckzy', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"bz-industry-title"} -->
<h2 class="wp-block-heading bz-industry-title"><?php echo esc_html__( 'One Platform for Every', 'buckzy' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'Industry', 'buckzy' ); ?></mark></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-industry-lead"} -->
<p class="bz-industry-lead"><?php
echo wp_kses(
	sprintf(
		/* translators: 1: FINTRAC, 2: FCA (shown in bold). */
		__( 'Registered with %1$s in Canada and authorized by the %2$s in the UK.', 'buckzy' ),
		'<strong>FINTRAC</strong>',
		'<strong>FCA</strong>'
	),
	array( 'strong' => array() )
);
?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-industry-why__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bz-industry-why__grid"><?php foreach ( $buckzy_cards as $buckzy_card ) : ?><!-- wp:group {"className":"bz-industry-why__card","layout":{"type":"default"}} -->
<div class="wp-block-group bz-industry-why__card"><?php
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup, escaped in the builder.
	echo buckzy_industry_image_block( $buckzy_card[0], __( 'stat icon, 24 x 24 inside the 46px tile', 'buckzy' ), 'tile' );
	?>

<!-- wp:paragraph {"className":"bz-industry-why__value"} -->
<p class="bz-industry-why__value"><?php echo esc_html( $buckzy_card[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bz-industry-why__caption"} -->
<p class="bz-industry-why__caption"><?php echo esc_html( $buckzy_card[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
