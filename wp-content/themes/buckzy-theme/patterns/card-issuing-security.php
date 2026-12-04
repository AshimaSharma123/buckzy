<?php
/**
 * Title: Card Issuing page: Secure Transactions Built Into Every Payment
 * Slug: buckzy/card-issuing-security
 * Categories: buckzy
 * Keywords: card issuing, security, pci dss, tokenization, fraud
 * Block Types: core/group
 * Post Types: page
 * Description: Heading and three boxed items (PCI DSS Level 1, Dynamic Tokenization, AI Fraud Protection) on the left; the shield and padlock illustration on the right (Figma "Card Issuing Solutions").
 *
 * The three small line icons and the illustration are not exported yet
 * (labelled placeholder slots).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$buckzy_items = array(
	array( 'card-issuing-solutions/PCI-icon.png', __( 'outline shield with a check, about 18 x 18', 'buckzy' ), __( 'PCI DSS Level 1', 'buckzy' ), __( 'Adhering to the highest industry security standards for payment data protection.', 'buckzy' ) ),
	array( 'card-issuing-solutions/dynamic-tokenization.png', __( 'outline padlock, about 18 x 18', 'buckzy' ), __( 'Dynamic Tokenization', 'buckzy' ), __( 'Replacing sensitive card data with secure tokens for mobile and online use.', 'buckzy' ) ),
	array( 'card-issuing-solutions/AI-fraud.png', __( 'outline rising trend line, about 18 x 18', 'buckzy' ), __( 'AI Fraud Protection', 'buckzy' ), __( 'Real time fraud monitoring and customizable transaction controls.', 'buckzy' ) ),
);
?>
<!-- wp:group {"align":"full","className":"bz-card-issuing-security","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-card-issuing-security"><!-- wp:group {"className":"bz-pd-wrap bz-card-issuing-security__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap bz-card-issuing-security__inner"><!-- wp:group {"className":"bz-card-issuing-security__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-card-issuing-security__text"><!-- wp:heading {"className":"bz-card-issuing-security__title"} -->
<h2 class="wp-block-heading bz-card-issuing-security__title"><?php echo esc_html__( 'Secure Transactions Built Into Every Payment', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"bz-card-issuing-security__items","layout":{"type":"default"}} -->
<div class="wp-block-group bz-card-issuing-security__items"><?php foreach ( $buckzy_items as $buckzy_item ) : ?><!-- wp:group {"className":"bz-card-issuing-check","layout":{"type":"default"}} -->
<div class="wp-block-group bz-card-issuing-check"><?php
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	echo buckzy_pd_image_block( $buckzy_item[0], $buckzy_item[1], 'ci-line-icon' );
	?>

<!-- wp:heading {"level":3,"className":"bz-card-issuing-check__title"} -->
<h3 class="wp-block-heading bz-card-issuing-check__title"><?php echo esc_html( $buckzy_item[2] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-card-issuing-check__text"} -->
<p class="bz-card-issuing-check__text"><?php echo esc_html( $buckzy_item[3] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_pd_image_block( 'card-issuing-solutions/secured-transactions-rightimg.png', __( 'blue shield with a white padlock on a platform, with user, wallet, padlock and bank icon tiles, on a light grey panel, about 673 x 538', 'buckzy' ), 'ci-security' );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
