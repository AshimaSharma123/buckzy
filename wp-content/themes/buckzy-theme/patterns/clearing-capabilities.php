<?php
/**
 * Title: Clearing and Settlement: Advanced Payment Capabilities
 * Slug: buckzy/clearing-capabilities
 * Categories: buckzy
 * Keywords: clearing, capabilities, carousel, cards
 * Description: Heading and a horizontal carousel of capability cards (illustration, title, text) with previous / next arrows (Figma Final > Clearing and Settlement).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Figma shows three cards in full and a fourth one cut off by the frame
 * ("Self Se… Manag…", "Allow bus… and upda…"), so its full text cannot be
 * read in the view-only file: it is a labelled placeholder to confirm. More
 * cards can be added in the editor (duplicate a card); the arrows scroll
 * through all of them (assets/js/product-detail.js).
 */
$buckzy_cards = array(
	array( 'clearing-settlement/tokenized-img.png', __( 'cards with a padlock shield, 331 x 294', 'buckzy' ), __( 'Tokenized & Stablecoin Payments', 'buckzy' ), __( 'Enable modern payment flows with pre built fiat, tokenized, and Stablecoin infrastructure.', 'buckzy' ) ),
	array( 'clearing-settlement/global-acc-img.png', __( 'accounts panel with currency icons, 305 x 292', 'buckzy' ), __( 'Global Account Transfers', 'buckzy' ), __( 'Move funds globally through domestic and internal account to account transfers.', 'buckzy' ) ),
	array( 'routing', __( 'globe with a "Make Payment" card', 'buckzy' ), __( 'Intelligent Payment Routing', 'buckzy' ), __( 'Optimize settlement decisions based on customer preferences for lower cost or faster delivery.', 'buckzy' ) ),
	array( 'clearing/capability-4.png', __( 'payee list screen, about 311 x 260', 'buckzy' ), __( 'PLACEHOLDER: fourth card title (cut off in Figma: "Self Se… Manag…")', 'buckzy' ), __( 'PLACEHOLDER: fourth card text (cut off in Figma: "Allow bus… and upda…").', 'buckzy' ) ),
);
?>
<!-- wp:group {"align":"full","className":"bz-pd-capabilities","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-pd-capabilities"><!-- wp:group {"className":"bz-pd-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap"><!-- wp:heading {"className":"bz-pd-title"} -->
<h2 class="wp-block-heading bz-pd-title"><?php echo esc_html__( 'Advanced Payment Capabilities', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"bz-pd-carousel","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-carousel"><!-- wp:group {"className":"bz-pd-carousel__arrow bz-pd-carousel__arrow--prev","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-carousel__arrow bz-pd-carousel__arrow--prev"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-pd-carousel__track","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-carousel__track"><?php foreach ( $buckzy_cards as $buckzy_card ) : ?><!-- wp:group {"className":"bz-pd-cap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-cap"><?php
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helpers.
	echo 'routing' === $buckzy_card[0] ? buckzy_pd_routing_block() : buckzy_pd_image_block( $buckzy_card[0], $buckzy_card[1], 'cap' );
	?>

<!-- wp:heading {"level":3,"className":"bz-pd-cap__title"} -->
<h3 class="wp-block-heading bz-pd-cap__title"><?php echo esc_html( $buckzy_card[2] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-pd-cap__text"} -->
<p class="bz-pd-cap__text"><?php echo esc_html( $buckzy_card[3] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-pd-carousel__arrow bz-pd-carousel__arrow--next","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-carousel__arrow bz-pd-carousel__arrow--next"></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
