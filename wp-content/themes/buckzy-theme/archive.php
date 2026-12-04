<?php
/**
 * Blog archives (category, tag, author, date): the same hero and grid as the
 * Posts page, with the archive name as the H1 and its description (e.g. the
 * category description) as the subtitle. No featured post. See inc/blog.php.
 *
 * Other archives (custom post types) keep the fallback layout in index.php.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! buckzy_is_blog_screen() ) {
	require get_template_directory() . '/index.php';
	return;
}

get_header();

get_template_part( 'template-parts/blog/listing' );

// Same closing section as the posts in the design (stats strip).
echo do_blocks( '<!-- wp:pattern {"slug":"buckzy/stats-strip"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme pattern markup.

get_footer();
