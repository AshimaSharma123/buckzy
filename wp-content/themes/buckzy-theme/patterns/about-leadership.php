<?php
/**
 * Title: About Us: Our Leadership Team
 * Slug: buckzy/about-leadership
 * Categories: buckzy
 * Keywords: about, leadership, team, people
 * Description: White section: "Our Leadership Team" heading with slider arrows and the team member cards (managed under Team Members in the dashboard) (Figma Final > About Us 1296:5370, y 2376-2952).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * The member cards come from the "buckzy/team-members" block (inc/team.php):
 * people are added, edited, reordered and deleted under Team Members in the
 * dashboard. The two arrows drive the slider (assets/js/about.js).
 */
?>
<!-- wp:group {"align":"full","className":"bz-about-leaders","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-about-leaders"><!-- wp:group {"className":"bz-about-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-wrap"><!-- wp:group {"className":"bz-about-leaders__head","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-leaders__head"><!-- wp:heading {"className":"bz-about-title"} -->
<h2 class="wp-block-heading bz-about-title"><?php echo esc_html__( 'Our Leadership', 'buckzy' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-accent-color"><?php echo esc_html__( 'Team', 'buckzy' ); ?></mark></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"bz-about-arrows","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-arrows"><!-- wp:group {"className":"bz-about-arrow bz-about-arrow--prev","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-arrow bz-about-arrow--prev"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-about-arrow bz-about-arrow--next","layout":{"type":"default"}} -->
<div class="wp-block-group bz-about-arrow bz-about-arrow--next"></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:buckzy/team-members /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
