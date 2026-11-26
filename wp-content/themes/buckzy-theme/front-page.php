<?php
/**
 * Homepage template. All sections are editable block content (patterns); the
 * section patterns and styling are built in Stage 2.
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
