<?php
/**
 * Blog listing: the Posts page (Settings > Reading > Posts page, created by
 * inc/blog-setup.php). Figma Final > "Our Blogs".
 *
 * The hero shows the Posts page's title (H1) and excerpt (subtitle). After the
 * listing, the Posts page's own blocks are shown (CTA band and stats strip in
 * the Figma design), so they are edited on that page in the block editor.
 * Posts themselves are managed in Posts. See inc/blog.php.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/blog/listing' );

// The Posts page's own content (CTA band, stats strip), on every page of the listing.
wp_reset_postdata();
$buckzy_posts_page = (int) get_option( 'page_for_posts' );
if ( $buckzy_posts_page ) {
	$buckzy_page_content = (string) get_post_field( 'post_content', $buckzy_posts_page );
	if ( '' !== trim( $buckzy_page_content ) ) {
		echo '<div class="bz-blog-after">';
		echo apply_filters( 'the_content', $buckzy_page_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core content filters.
		echo '</div>';
	}
}

get_footer();
