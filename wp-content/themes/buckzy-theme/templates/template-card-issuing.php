<?php
/**
 * Template Name: Card Issuing page
 * Template Post Type: page
 *
 * Card Issuing Solutions (Figma "Buckzy (Copy)" > Final > "Card Issuing
 * Solutions", node 1024:4367, 1440px). Sections are editable block patterns
 * (patterns/card-issuing-*.php, CTA band and stats strip); the "Card Issuing
 * page: overview" pattern inserts them in the Figma order. Shares the product
 * detail styles (assets/css/product-detail.css) and adds its own sections in
 * assets/css/card-issuing.css (prefix bz-card-issuing-). Both load only with
 * this template (inc/card-issuing.php) and in the editor.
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
