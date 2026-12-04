<?php
/**
 * Title: Global Accounts page: Fiat Named Accounts
 * Slug: buckzy/global-accounts-fiat
 * Categories: buckzy
 * Keywords: global accounts, fiat, named accounts, checklist
 * Block Types: core/group
 * Post Types: page
 * Description: Bank illustration on the left; "Fiat Named Accounts" heading, text and a four-item checklist on the right (Figma "Global Accounts").
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"bz-global-accounts-fiat","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-global-accounts-fiat"><!-- wp:group {"className":"bz-pd-wrap bz-global-accounts-fiat__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap bz-global-accounts-fiat__inner"><?php
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
echo buckzy_pd_image_block( 'global-acc/fiat-img.png', __( 'blue bank building on a platform with globe, shield, card and person icons, about 674 x 537', 'buckzy' ), 'ga-fiat' );
?>

<!-- wp:group {"className":"bz-global-accounts-fiat__text","layout":{"type":"default"}} -->
<div class="wp-block-group bz-global-accounts-fiat__text"><!-- wp:heading {"className":"bz-global-accounts-title"} -->
<h2 class="wp-block-heading bz-global-accounts-title"><?php echo esc_html__( 'Fiat Named Accounts', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-pd-text"} -->
<p class="bz-pd-text"><?php echo esc_html__( 'Buckzy customers can offer fiat named accounts to their clients in strategic jurisdictions around the world, with access to local payment rails, SWIFT and Stablecoin on-ramp services for first and third-party payments.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"bz-pd-checklist bz-global-accounts-checklist"} -->
<ul class="wp-block-list bz-pd-checklist bz-global-accounts-checklist"><!-- wp:list-item -->
<li><?php echo esc_html__( 'Regulated Entities', 'buckzy' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Corporates', 'buckzy' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Individuals', 'buckzy' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( '20+ Supported Currencies', 'buckzy' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
