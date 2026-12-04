<?php
/**
 * Title: About Us: Licensed for Global Payments
 * Slug: buckzy/about-licensed
 * Categories: buckzy
 * Keywords: about, licensed, licences, countries, regulation
 * Description: White section below a divider: heading, intro with bold phrases, six countries in a 3 x 2 grid (flag, name, text); Canada carries a "Head Quarters" badge (Figma Final > About Us 1296:5370, y 2952-3626).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Figma order, row by row: flag file (relative to assets/img/), flag description, country, text, badge.
$buckzy_countries = array(
	array( 'about-us/canada-img.png', __( 'round Canada flag, about 30 x 30', 'buckzy' ), __( 'Canada', 'buckzy' ), __( 'Global headquarters and business operations', 'buckzy' ), __( 'Head Quarters', 'buckzy' ) ),
	array( 'about-us/united-states.png', __( 'round United States flag, about 30 x 30', 'buckzy' ), __( 'United States', 'buckzy' ), __( 'Supporting clients and growth across North America', 'buckzy' ), '' ),
	array( 'about-us/united-kindom.png', __( 'round United Kingdom flag, about 30 x 30', 'buckzy' ), __( 'United Kingdom', 'buckzy' ), __( 'Supporting broader European markets and partnerships', 'buckzy' ), '' ),
	array( 'about-us/brazil.png', __( 'round Brazil flag, about 30 x 30', 'buckzy' ), __( 'Brazil', 'buckzy' ), __( 'Supporting payments across Latin America', 'buckzy' ), '' ),
	array( 'about-us/india.png', __( 'round India flag, about 30 x 30', 'buckzy' ), __( 'India', 'buckzy' ), __( 'Full AD2 and AD1 infrastructure for domestic and cross-border payments', 'buckzy' ), '' ),
	array( 'about-us/united-arab.png', __( 'round United Arab Emirates flag, about 30 x 30', 'buckzy' ), __( 'United Arab Emirates', 'buckzy' ), __( 'Regional hub for key Middle East markets', 'buckzy' ), '' ),
);
?>
<!-- wp:group {"align":"full","className":"bz-about-licensed","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-about-licensed"><!-- wp:group {"className":"bz-about-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-wrap"><!-- wp:heading {"className":"bz-about-title"} -->
<h2 class="wp-block-heading bz-about-title"><?php echo esc_html__( 'Licensed for Global Payments', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-about-licensed__intro"} -->
<p class="bz-about-licensed__intro"><?php
echo wp_kses(
	sprintf(
		/* translators: 1: "regulated financial services institution", 2: "cross-border payments" (both shown in bold). */
		__( 'We are a %1$s, with licenses across different jurisdictions, supporting global businesses with %2$s, banking services and digital assets infrastructure.', 'buckzy' ),
		'<strong>' . esc_html__( 'regulated financial services institution', 'buckzy' ) . '</strong>',
		'<strong>' . esc_html__( 'cross-border payments', 'buckzy' ) . '</strong>'
	),
	array( 'strong' => array() )
);
?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-about-licensed__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-licensed__grid"><?php foreach ( $buckzy_countries as $buckzy_country ) : ?><!-- wp:group {"className":"bz-about-country","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-country"><?php
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup, escaped in the builder.
	echo buckzy_about_image_block( $buckzy_country[0], $buckzy_country[1], 'flag' );
	?>

<!-- wp:group {"className":"bz-about-country__head","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-country__head"><!-- wp:heading {"level":3,"className":"bz-about-country__name"} -->
<h3 class="wp-block-heading bz-about-country__name"><?php echo esc_html( $buckzy_country[2] ); ?></h3>
<!-- /wp:heading --><?php if ( '' !== $buckzy_country[4] ) : ?>

<!-- wp:paragraph {"className":"bz-about-badge"} -->
<p class="bz-about-badge"><?php echo esc_html( $buckzy_country[4] ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"bz-about-country__text"} -->
<p class="bz-about-country__text"><?php echo esc_html( $buckzy_country[3] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
