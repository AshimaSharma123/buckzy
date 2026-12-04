<?php
/**
 * Title: Home: Product tiles
 * Slug: buckzy/home-product-tiles
 * Categories: buckzy
 * Keywords: home, tiles, products, cards
 * Description: Five product tiles (Clearing, Embedded Banking, Stablecoin, FX, Card) on the tinted section (Figma 1415:323 / 291 / 341 / 301 / 1548:201).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"className":"bz-band bz-band--bottom","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-band bz-band--bottom"><!-- wp:group {"className":"bz-wrap bz-tiles","layout":{"type":"default"}} -->
<div class="wp-block-group bz-wrap bz-tiles">

<!-- wp:group {"className":"bz-tiles__row bz-tiles__row--two","layout":{"type":"default"}} -->
<div class="wp-block-group bz-tiles__row bz-tiles__row--two">

<!-- wp:group {"className":"bz-tile bz-tile--clearing","layout":{"type":"default"}} -->
<div class="wp-block-group bz-tile bz-tile--clearing">

<!-- wp:group {"className":"bz-tile__body","layout":{"type":"default"}} -->
<div class="wp-block-group bz-tile__body">

<!-- wp:heading {"level":3,"className":"bz-tile__title"} -->
<h3 class="wp-block-heading bz-tile__title"><?php echo buckzy_pattern_link( __( 'Global Clearing, and Settlement', 'buckzy' ), 'products' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-tile__desc"} -->
<p class="bz-tile__desc"><?php echo esc_html__( 'Cross-border and domestic clearing multi-currency settlement, and fast funds mobility.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-slot bz-slot--tile-clearing","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--tile-clearing"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home/tile-global-clearing.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-chip bz-chip--arrow","layout":{"type":"default"}} -->
<div class="wp-block-group bz-chip bz-chip--arrow"></div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-tile bz-tile--embedded","layout":{"type":"default"}} -->
<div class="wp-block-group bz-tile bz-tile--embedded">

<!-- wp:group {"className":"bz-tile__body","layout":{"type":"default"}} -->
<div class="wp-block-group bz-tile__body">

<!-- wp:heading {"level":3,"className":"bz-tile__title"} -->
<h3 class="wp-block-heading bz-tile__title"><?php echo buckzy_pattern_link( __( 'Embedded Banking', 'buckzy' ), 'products' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-tile__desc"} -->
<p class="bz-tile__desc"><?php echo esc_html__( 'Named fiat accounts for non-resident regulated entities, corporates and individuals for first and third-party collections and payouts.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-slot bz-slot--tile-embedded","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--tile-embedded"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home/tile-embedded-banking.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-chip bz-chip--arrow","layout":{"type":"default"}} -->
<div class="wp-block-group bz-chip bz-chip--arrow"></div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-tiles__row bz-tiles__row--three","layout":{"type":"default"}} -->
<div class="wp-block-group bz-tiles__row bz-tiles__row--three">

<!-- wp:group {"className":"bz-tile bz-tile--stable","layout":{"type":"default"}} -->
<div class="wp-block-group bz-tile bz-tile--stable">

<!-- wp:group {"className":"bz-tile__body","layout":{"type":"default"}} -->
<div class="wp-block-group bz-tile__body">

<!-- wp:heading {"level":3,"className":"bz-tile__title"} -->
<h3 class="wp-block-heading bz-tile__title"><?php echo buckzy_pattern_link( __( 'Stablecoin Infrastructure', 'buckzy' ), 'products' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-tile__desc"} -->
<p class="bz-tile__desc"><?php echo esc_html__( 'Stablecoin on/off-ramps, custody, staking, and swaps. All in one place.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-slot bz-slot--tile-stable","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--tile-stable"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home/tile-stablecoins.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-chip bz-chip--arrow","layout":{"type":"default"}} -->
<div class="wp-block-group bz-chip bz-chip--arrow"></div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-tile bz-tile--fx","layout":{"type":"default"}} -->
<div class="wp-block-group bz-tile bz-tile--fx">

<!-- wp:group {"className":"bz-tile__body","layout":{"type":"default"}} -->
<div class="wp-block-group bz-tile__body">

<!-- wp:heading {"level":3,"className":"bz-tile__title"} -->
<h3 class="wp-block-heading bz-tile__title"><?php echo buckzy_pattern_link( __( 'FX and Treasury', 'buckzy' ), 'products' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-tile__desc"} -->
<p class="bz-tile__desc"><?php echo esc_html__( 'Global treasury management dashboard and real-time live quotes for all major currency pairs.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-slot bz-slot--tile-fx","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--tile-fx"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home/tile-fx-treasury.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-chip bz-chip--arrow","layout":{"type":"default"}} -->
<div class="wp-block-group bz-chip bz-chip--arrow"></div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-tile bz-tile--card","layout":{"type":"default"}} -->
<div class="wp-block-group bz-tile bz-tile--card">

<!-- wp:group {"className":"bz-tile__body","layout":{"type":"default"}} -->
<div class="wp-block-group bz-tile__body">

<!-- wp:heading {"level":3,"className":"bz-tile__title"} -->
<h3 class="wp-block-heading bz-tile__title"><?php echo buckzy_pattern_link( __( 'Card Issuing Solutions', 'buckzy' ), 'products' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-tile__desc"} -->
<p class="bz-tile__desc"><?php echo esc_html__( 'Prepaid & Secured credit, fiat and stablecoin-based cards.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-slot bz-slot--tile-card","layout":{"type":"default"}} -->
<div class="wp-block-group bz-slot bz-slot--tile-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home/tile-card-issuing.png' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-chip bz-chip--arrow","layout":{"type":"default"}} -->
<div class="wp-block-group bz-chip bz-chip--arrow"></div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
