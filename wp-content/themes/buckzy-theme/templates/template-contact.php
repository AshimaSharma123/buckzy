<?php
/**
 * Template Name: Contact Us page
 * Template Post Type: page
 *
 * Contact Us page (Figma Final > "Contact Us"). The sections are editable
 * block patterns (patterns/contact-hero.php with the contact form block, and
 * the global stats strip); the "Contact Us page: overview" pattern inserts
 * them in the Figma order. Styles (assets/css/contact.css) and the optional
 * inline validation (assets/js/contact.js) load only with this template.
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
