<?php
/**
 * Template Name: Product page
 * Template Post Type: page
 *
 * Skeleton only. Scope (overview versus detail template) awaits client
 * decision D3; sections are built in Stage 3.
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
