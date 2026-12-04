<?php
/**
 * Template Name: Industry Solutions page
 * Template Post Type: page
 *
 * Industry Solutions overview page (Stage 4, Figma Final > "Industry Solutions"
 * 1743:1849). Sections are editable block patterns (patterns/industry-*.php);
 * the "Industry Solutions page: overview" pattern inserts all of them in the
 * Figma order. Section styles (assets/css/industry.css) load only with this
 * template. The Figma has no individual industry detail pages: the nine
 * industries are sections of this page, with anchors such as #banks.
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
