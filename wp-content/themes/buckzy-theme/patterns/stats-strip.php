<?php
/**
 * Title: Stats strip
 * Slug: buckzy/stats-strip
 * Categories: buckzy
 * Keywords: stats, numbers, metrics
 * Description: Three-card statistics strip (Figma: 150+ / 50+ / 20+).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"bz-stats","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-stats"><!-- wp:group {"className":"bz-stats__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bz-stats__grid"><!-- wp:group {"className":"bz-stat","layout":{"type":"default"}} -->
<div class="wp-block-group bz-stat"><!-- wp:paragraph {"align":"center","className":"bz-stat__value"} -->
<p class="has-text-align-center bz-stat__value">150+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","className":"bz-stat__label"} -->
<p class="has-text-align-center bz-stat__label"><?php echo esc_html__( 'PAY-OUT Countries', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-stat","layout":{"type":"default"}} -->
<div class="wp-block-group bz-stat"><!-- wp:paragraph {"align":"center","className":"bz-stat__value"} -->
<p class="has-text-align-center bz-stat__value">50+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","className":"bz-stat__label"} -->
<p class="has-text-align-center bz-stat__label"><?php echo esc_html__( 'Collections', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-stat","layout":{"type":"default"}} -->
<div class="wp-block-group bz-stat"><!-- wp:paragraph {"align":"center","className":"bz-stat__value"} -->
<p class="has-text-align-center bz-stat__value">20+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","className":"bz-stat__label"} -->
<p class="has-text-align-center bz-stat__label"><?php echo esc_html__( 'IBAN Currencies', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
