<?php
/**
 * Template Name: Product page
 * Template Post Type: page
 *
 * Product overview page (Stage 3, Figma Final > "Product page" 1020:1047).
 * Sections are editable block patterns (patterns/product-*.php); the
 * "Product page: overview" pattern inserts all of them in the Figma order.
 * Section styles (assets/css/product.css) load only with this template.
 * The five product detail pages are a later stage (decision D3).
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
