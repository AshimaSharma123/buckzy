<?php
/**
 * Template Name: Product detail page
 * Template Post Type: page
 *
 * Product detail pages (first: Clearing and Settlement, Figma Final >
 * "Clearing and Settlement"). Sections are editable block patterns
 * (patterns/clearing-*.php, global CTA band and stats strip); the
 * "Clearing and Settlement page: overview" pattern inserts them in the Figma
 * order. Styles (assets/css/product-detail.css) and the capability carousel
 * (assets/js/product-detail.js) load only with this template.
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
