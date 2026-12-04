<?php
/**
 * Title: Global Accounts page: hero
 * Slug: buckzy/global-accounts-hero
 * Categories: buckzy
 * Keywords: global accounts, named accounts, virtual accounts, hero
 * Block Types: core/group
 * Post Types: page
 * Description: Tinted panel with the "Embedded Banking – Named Accounts" eyebrow, the page H1, intro text, a Get Started button and the account dashboard image (Figma "Global Accounts").
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"bz-pd-hero bz-global-accounts-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-pd-hero bz-global-accounts-hero"><!-- wp:group {"className":"bz-pd-wrap bz-pd-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap bz-pd-hero__panel"><!-- wp:group {"className":"bz-pd-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-hero__text"><!-- wp:paragraph {"className":"bz-pd-eyebrow"} -->
<p class="bz-pd-eyebrow"><?php echo esc_html__( 'Embedded Banking – Named Accounts', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"bz-pd-hero__title"} -->
<h1 class="wp-block-heading bz-pd-hero__title"><?php echo esc_html__( 'Global Named and Virtual Accounts', 'buckzy' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-pd-text"} -->
<p class="bz-pd-text"><?php echo esc_html__( 'Named accounts for non-resident regulated entities, corporates and individuals, supporting first and third-party payments.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<?php echo buckzy_pd_button_block( __( 'Get Started', 'buckzy' ), 'contact-sales' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></div>
<!-- /wp:group -->

<?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_pd_image_block( 'global-acc/global-img.png', __( '"ABC Company LLC" account dashboard with balances, quick actions, FX card and globe badge, about 585 x 418', 'buckzy' ), 'ga-hero' );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
