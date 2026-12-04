<?php
/**
 * Template Name: About Us page
 * Template Post Type: page
 *
 * About Us page (Stage 5, Figma Final > "About Us" 1296:5370). Sections are
 * editable block patterns (patterns/about-*.php and the reusable
 * patterns/newsletter-band.php); the "About Us page: overview" pattern inserts
 * all of them in the Figma order. Section styles (assets/css/about.css and
 * assets/css/newsletter.css) load only with this template.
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
