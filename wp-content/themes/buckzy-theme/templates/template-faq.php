<?php
/**
 * Template Name: FAQ page
 * Template Post Type: page
 *
 * FAQ page. No Figma frame exists, so it reuses the look of the other pages.
 * The sections are editable block patterns (patterns/faq-overview.php); the
 * "FAQ page: all sections" pattern inserts them. Styles (assets/css/faq.css)
 * and the accordion script (assets/js/faq.js) load only with this template.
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
