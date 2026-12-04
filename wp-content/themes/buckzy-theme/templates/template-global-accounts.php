<?php
/**
 * Template Name: Global Accounts page
 * Template Post Type: page
 *
 * Global Accounts (Figma "Buckzy (Copy)" > Final > "Global Accounts", 1440px).
 * Sections are editable block patterns (patterns/global-accounts-*.php, global
 * CTA band and stats strip); the "Global Accounts page: overview" pattern
 * inserts them in the Figma order. Shares the product detail styles
 * (assets/css/product-detail.css: hero panel, image slots, type) and adds its
 * own sections in assets/css/global-accounts.css (prefix bz-global-accounts-).
 * Both load only with this template (inc/global-accounts.php) and in the editor.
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
