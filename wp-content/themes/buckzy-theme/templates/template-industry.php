<?php
/**
 * Template Name: Industry Solutions page
 * Template Post Type: page
 *
 * Skeleton only. One page with the approved Industry Solutions design; the
 * sections are built in Stage 4.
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
