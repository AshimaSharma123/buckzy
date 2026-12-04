<?php
/**
 * Template Name: FX & Treasury page
 * Template Post Type: page
 *
 * FX & Treasury Services (Figma "Buckzy (Copy)" > Final > "FX and Treasury
 * Services", node 1065:695, 1440px). Sections are editable block patterns
 * (patterns/fx-treasury-*.php, CTA band and stats strip); the "FX & Treasury
 * page: overview" pattern inserts them in the Figma order. Shares the product
 * detail styles (assets/css/product-detail.css) and adds its own sections in
 * assets/css/fx-treasury.css (prefix bz-fx-treasury-). Both load only with this
 * template (inc/fx-treasury.php) and in the editor.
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
