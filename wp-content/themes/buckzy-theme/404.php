<?php
/**
 * Page not found. WordPress sends the 404 status and (core) robots handling;
 * this template only gives the page its single H1 and a link back home.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="container entry-list">
	<h1 class="entry-list__title"><?php esc_html_e( 'Page not found', 'buckzy' ); ?></h1>
	<p><?php esc_html_e( 'The page you are looking for does not exist or has moved.', 'buckzy' ); ?></p>
	<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the homepage', 'buckzy' ); ?></a></p>
</div>
<?php
get_footer();
