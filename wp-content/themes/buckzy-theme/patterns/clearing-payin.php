<?php
/**
 * Title: Clearing and Settlement: Pay-in Network
 * Slug: buckzy/clearing-payin
 * Categories: buckzy
 * Keywords: clearing, pay-in, network, globe, checklist
 * Description: Globe illustration on the left; heading "Buckzy Pay-in Network", seven check-mark items and a Get Started button (Contact Sales) on the right (Figma Final > Clearing and Settlement).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Text as in Figma (including "lower" in lower case and the double space after "Pre-built").
$buckzy_items = array(
	__( 'Pre-integrated access to 50+ alternate payment methods to collect worldwide', 'buckzy' ),
	__( 'Collect in domestic currency with faster settlement options', 'buckzy' ),
	__( 'lower the costs of cross currency conversions', 'buckzy' ),
	__( 'Integrated Fraud Prevention to decrease fraud and improve authorization rates', 'buckzy' ),
	__( 'Pre-built  and hosted checkout page for quick integration', 'buckzy' ),
	__( 'Manage your revenue in multiple currencies in virtual accounts', 'buckzy' ),
	__( 'AI powered payment processing optimizations to increase revenue and reduce fraud', 'buckzy' ),
);
?>
<!-- wp:group {"align":"full","className":"bz-pd-payin","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-pd-payin"><!-- wp:group {"className":"bz-pd-wrap bz-pd-payin__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap bz-pd-payin__inner"><?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_pd_image_block( 'clearing-settlement/pay-in-network.png', __( 'blue globe with bank, mail, send, wallet and card icons, 609 x 483', 'buckzy' ), 'globe' );
?>

<!-- wp:group {"className":"bz-pd-payin__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-payin__text"><!-- wp:heading {"className":"bz-pd-payin__title"} -->
<h2 class="wp-block-heading bz-pd-payin__title"><?php echo esc_html__( 'Buckzy Pay-in Network', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"bz-pd-checklist"} -->
<ul class="wp-block-list bz-pd-checklist"><?php foreach ( $buckzy_items as $buckzy_item ) : ?><!-- wp:list-item -->
<li><?php echo esc_html( $buckzy_item ); ?></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list -->

<?php echo buckzy_pd_button_block( __( 'Get Started', 'buckzy' ), 'contact-sales' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
