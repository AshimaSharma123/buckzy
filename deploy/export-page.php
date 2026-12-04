<?php
/**
 * Export one local page's block content, ready to paste into another site
 * (e.g. the development server), with every local address rewritten.
 *
 * Not part of the theme. Run from the WordPress root on the local machine:
 *
 *   C:\xampp1\php\php.exe deploy\export-page.php <page-id|slug|front> [target-base-url] [--index-php]
 *
 * Examples:
 *   php deploy/export-page.php front https://development.brstdev.com/buckzy/ --index-php
 *   php deploy/export-page.php about-us https://development.brstdev.com/buckzy/
 *
 * --index-php  page links get "/index.php/" (needed while the target site has no
 *              working pretty permalinks; still fine afterwards, it redirects).
 *
 * Output: deploy/out/<slug>.html (the raw block markup) plus a short report:
 * number of links, images, any remaining "localhost" addresses, and links to
 * pages that must exist on the target (check they do before pasting).
 * Read-only on the local site: nothing in the database is changed.
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( "Run from the command line.\n" );
}

$which  = $argv[1] ?? '';
$target = rtrim( $argv[2] ?? 'https://development.brstdev.com/buckzy/', '/' ) . '/';
$index  = in_array( '--index-php', $argv, true );
if ( '' === $which ) {
	exit( "Usage: php deploy/export-page.php <page-id|slug|front> [target-base-url] [--index-php]\n" );
}

define( 'WP_USE_THEMES', false );
$_SERVER['HTTP_HOST']   = 'localhost';
$_SERVER['REQUEST_URI'] = '/';
require dirname( __DIR__ ) . '/wp-load.php';

if ( 'front' === $which ) {
	$page_id = (int) get_option( 'page_on_front' );
} elseif ( ctype_digit( $which ) ) {
	$page_id = (int) $which;
} else {
	$page    = get_page_by_path( $which );
	$page_id = $page ? (int) $page->ID : 0;
}
$post = $page_id ? get_post( $page_id ) : null;
if ( ! $post ) {
	exit( "Page not found: $which\n" );
}

$local   = trailingslashit( home_url() );
$content = (string) $post->post_content;
// Files keep their path; page links optionally get /index.php/.
$content = str_replace( $local . 'wp-content/', $target . 'wp-content/', $content );
$content = preg_replace( '#' . preg_quote( $local, '#' ) . '(?!wp-content/)#', $target . ( $index ? 'index.php/' : '' ), $content );

$dir = __DIR__ . '/out';
if ( ! is_dir( $dir ) ) {
	mkdir( $dir );
}
$file = $dir . '/' . ( $post->post_name ? $post->post_name : 'page-' . $page_id ) . '.html';
file_put_contents( $file, $content );

preg_match_all( '#href="([^"]+)"#', $content, $links );
preg_match_all( '#src="([^"]+)"#', $content, $images );
$pages = array_unique( array_filter( $links[1], static function ( $u ) use ( $target ) {
	return 0 === strpos( $u, $target ) && false === strpos( $u, 'wp-content/' );
} ) );

echo "Page {$post->ID} \"{$post->post_title}\" (template: " . ( get_page_template_slug( $post ) ? get_page_template_slug( $post ) : 'default' ) . ", modified {$post->post_modified})\n";
echo "Written: $file (" . strlen( $content ) . " bytes)\n";
echo 'Links: ' . count( $links[1] ) . ' | Images: ' . count( $images[1] ) . ' | "localhost" left: ' . substr_count( $content, 'localhost' ) . "\n";
echo "Target pages linked (must exist on the target):\n";
foreach ( $pages as $url ) {
	echo "  - $url\n";
}
