<?php
/**
 * Title: Home: API or Portal
 * Slug: buckzy/home-api-portal
 * Categories: buckzy
 * Keywords: home, api, portal, features
 * Description: Centered heading and two feature cards, API Integration and Web Portal (Figma 1832:1398 / 1832:1479 / 1832:3736).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"className":"bz-api-portal","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-api-portal"><!-- wp:group {"className":"bz-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-wrap">

<!-- wp:heading {"className":"bz-section-title bz-section-title--center"} -->
<h2 class="wp-block-heading bz-section-title bz-section-title--center"><?php echo esc_html__( 'One platform.', 'buckzy' ); ?> <span class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'Your choice', 'buckzy' ); ?></span><?php echo esc_html__( ': API or Portal.', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"bz-features","layout":{"type":"default"}} -->
<div class="wp-block-group bz-features">

<!-- wp:group {"className":"bz-feature bz-feature--api","layout":{"type":"default"}} -->
<div class="wp-block-group bz-feature bz-feature--api">

<!-- wp:heading {"level":3,"className":"bz-feature__title"} -->
<h3 class="wp-block-heading bz-feature__title"><?php echo esc_html__( 'API Integration', 'buckzy' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-feature__desc"} -->
<p class="bz-feature__desc"><?php echo esc_html__( 'Build financial experiences into your own products with flexible APIs. Connect payments, accounts and money movement to the systems your clients already use.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-slot bz-slot--feature-api","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--feature-api"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home/feature-api-integration.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-feature bz-feature--portal","layout":{"type":"default"}} -->
<div class="wp-block-group bz-feature bz-feature--portal">

<!-- wp:heading {"level":3,"className":"bz-feature__title"} -->
<h3 class="wp-block-heading bz-feature__title"><?php echo esc_html__( 'Web Portal', 'buckzy' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-feature__desc"} -->
<p class="bz-feature__desc"><?php echo esc_html__( 'Access and manage your financial operations through an intuitive portal. View accounts, track transactions and oversee payments in one place.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-slot bz-slot--feature-portal","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--feature-portal"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home/feature-web-portal.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
