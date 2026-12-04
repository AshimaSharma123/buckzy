<?php
/**
 * Title: Home: Industries
 * Slug: buckzy/home-industries
 * Categories: buckzy
 * Keywords: home, industries, solutions, dark band
 * Description: Dark industries band: heading, nine industry items (Corporates shown highlighted as in Figma) and large illustration placeholder (Figma 1415:763).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"className":"bz-industries","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-industries"><!-- wp:group {"className":"bz-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-wrap">

<!-- wp:heading {"className":"bz-section-title bz-section-title--light"} -->
<h2 class="wp-block-heading bz-section-title bz-section-title--light"><?php echo esc_html__( 'Powering the Future of Modern Money Movement', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"bz-ind-grid","layout":{"type":"default"}} -->
<div class="wp-block-group bz-ind-grid">

<!-- wp:group {"className":"bz-ind-item","layout":{"type":"default"}} -->
<div class="wp-block-group bz-ind-item">

<!-- wp:group {"className":"bz-slot bz-slot--ind-icon-banks","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--ind-icon-banks"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icons/icon-bank.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"bz-ind-item__title"} -->
<h3 class="wp-block-heading bz-ind-item__title"><?php echo buckzy_pattern_link( __( 'Banks', 'buckzy' ), 'industries', 'banks' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-ind-item__desc"} -->
<p class="bz-ind-item__desc"><?php echo esc_html__( 'Named accounts for your non-resident clients in the US, Canada, Europe, the UK and and a dozen other markets.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-ind-item","layout":{"type":"default"}} -->
<div class="wp-block-group bz-ind-item">

<!-- wp:group {"className":"bz-slot bz-slot--ind-icon-marketplaces","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--ind-icon-marketplaces"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icons/digital-marketplace.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"bz-ind-item__title"} -->
<h3 class="wp-block-heading bz-ind-item__title"><?php echo buckzy_pattern_link( __( 'Digital Marketplaces', 'buckzy' ), 'industries', 'digital-marketplaces' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-ind-item__desc"} -->
<p class="bz-ind-item__desc"><?php echo esc_html__( 'FBO accounts and segregated sub-accounts for processing settlement with access to local rails, Swift and Stablecoin.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-ind-item","layout":{"type":"default"}} -->
<div class="wp-block-group bz-ind-item">

<!-- wp:group {"className":"bz-slot bz-slot--ind-icon-gig","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--ind-icon-gig"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icons/gig-economy.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"bz-ind-item__title"} -->
<h3 class="wp-block-heading bz-ind-item__title"><?php echo buckzy_pattern_link( __( 'Gig Economy', 'buckzy' ), 'industries', 'gig-economy' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-ind-item__desc"} -->
<p class="bz-ind-item__desc"><?php echo esc_html__( 'Named accounts and fast, flexible payouts for gig workers and digital platforms worldwide.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-ind-item bz-ind-item--active","layout":{"type":"default"}} -->
<div class="wp-block-group bz-ind-item bz-ind-item--active">

<!-- wp:group {"className":"bz-slot bz-slot--ind-icon-corporates","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--ind-icon-corporates"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icons/corporates.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"bz-ind-item__title"} -->
<h3 class="wp-block-heading bz-ind-item__title"><?php echo buckzy_pattern_link( __( 'Corporates', 'buckzy' ), 'industries', 'corporates' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-ind-item__desc"} -->
<p class="bz-ind-item__desc"><?php echo esc_html__( 'Real-time visibility, transaction and FX execution and control across global balances and markets', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-ind-item","layout":{"type":"default"}} -->
<div class="wp-block-group bz-ind-item">

<!-- wp:group {"className":"bz-slot bz-slot--ind-icon-fintechs","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--ind-icon-fintechs"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icons/Fintechs.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"bz-ind-item__title"} -->
<h3 class="wp-block-heading bz-ind-item__title"><?php echo buckzy_pattern_link( __( 'Fintechs', 'buckzy' ), 'industries', 'fintechs' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-ind-item__desc"} -->
<p class="bz-ind-item__desc"><?php echo esc_html__( 'Named Accounts, FBO accounts and API-first solutions to build and scale financial products.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-ind-item","layout":{"type":"default"}} -->
<div class="wp-block-group bz-ind-item">

<!-- wp:group {"className":"bz-slot bz-slot--ind-icon-crypto","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--ind-icon-crypto"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icons/icon-crypto.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"bz-ind-item__title"} -->
<h3 class="wp-block-heading bz-ind-item__title"><?php echo buckzy_pattern_link( __( 'Crypto Platforms', 'buckzy' ), 'industries', 'crypto-platforms' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-ind-item__desc"} -->
<p class="bz-ind-item__desc"><?php echo esc_html__( 'Named fiat accounts for regulated entities and their clients, with access to local rails and SWIFT for secure on/off-ramps and Stablecoin powered transactions.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-ind-item","layout":{"type":"default"}} -->
<div class="wp-block-group bz-ind-item">

<!-- wp:group {"className":"bz-slot bz-slot--ind-icon-trade","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--ind-icon-trade"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icons/global-trade-icon.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"bz-ind-item__title"} -->
<h3 class="wp-block-heading bz-ind-item__title"><?php echo buckzy_pattern_link( __( 'Global Trade Payment Platforms', 'buckzy' ), 'industries', 'global-trade-payment-platforms' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-ind-item__desc"} -->
<p class="bz-ind-item__desc"><?php echo esc_html__( 'API-first platform with access to named accounts, local rails, SWIFT and Stablecoin.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-ind-item","layout":{"type":"default"}} -->
<div class="wp-block-group bz-ind-item">

<!-- wp:group {"className":"bz-slot bz-slot--ind-icon-remittances","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--ind-icon-remittances"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icons/icon-remit.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"bz-ind-item__title"} -->
<h3 class="wp-block-heading bz-ind-item__title"><?php echo buckzy_pattern_link( __( 'Remittances Companies', 'buckzy' ), 'industries', 'remittances-companies' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-ind-item__desc"} -->
<p class="bz-ind-item__desc"><?php echo esc_html__( 'Named account and sub-accounts infrastructure in major markets for payins, payouts and cross-border treasury movement.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-ind-item","layout":{"type":"default"}} -->
<div class="wp-block-group bz-ind-item">

<!-- wp:group {"className":"bz-slot bz-slot--ind-icon-students","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--ind-icon-students"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icons/icon-studen.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"bz-ind-item__title"} -->
<h3 class="wp-block-heading bz-ind-item__title"><?php echo buckzy_pattern_link( __( 'International Student Payments', 'buckzy' ), 'industries', 'international-student-payments' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-ind-item__desc"} -->
<p class="bz-ind-item__desc"><?php echo esc_html__( 'Named accounts with access to Stablecoin, SWIFT, local rails and card for tuition, room & board and other expenses in 20+ currencies and markets.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-slot bz-slot--ind-vector","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--ind-vector"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home/blue-bg-map.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
