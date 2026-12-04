<?php
/**
 * Template Name: Stablecoins page
 * Template Post Type: page
 *
 * Stablecoins & Digital Assets (Figma "Buckzy (Copy)" > Final > "Stablecoins &
 * Digital Assets", node 1555:233, 1440px). Sections are editable block patterns
 * (patterns/stablecoins-*.php, CTA band and stats strip); the "Stablecoins page:
 * overview" pattern inserts them in the Figma order. Shares the product detail
 * styles (assets/css/product-detail.css: hero panel, image slots, type) and adds
 * its own sections in assets/css/stablecoins.css (prefix bz-stablecoins-). Both
 * load only with this template (inc/stablecoins.php) and in the editor.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) {
	the_post();
	the_content();
}

get_footer();
