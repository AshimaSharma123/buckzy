<?php
/**
 * Fallback template: single posts, the blog index, archives and search.
 *
 * Heading structure (core SEO maintenance): exactly one H1 per page. A single
 * post uses its title as the H1. Lists (blog index, category, tag, author,
 * date and search results) use the list title as the H1, and each entry is an
 * H2 that links to the entry, with its excerpt, plus pagination links.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( is_singular() ) {
	while ( have_posts() ) {
		the_post();
		?>
		<article <?php post_class( 'entry' ); ?>>
			<div class="container">
				<h1 class="entry-title"><?php the_title(); ?></h1>
				<div class="entry-content"><?php the_content(); ?></div>
			</div>
		</article>
		<?php
	}
} else {
	if ( is_home() ) {
		$buckzy_list_title = get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : get_bloginfo( 'name' );
	} elseif ( is_search() ) {
		/* translators: %s: search query. */
		$buckzy_list_title = sprintf( __( 'Search results for "%s"', 'buckzy' ), get_search_query() );
	} else {
		$buckzy_list_title = wp_strip_all_tags( get_the_archive_title() );
	}
	?>
	<div class="container entry-list">
		<header class="entry-list__header">
			<h1 class="entry-list__title"><?php echo esc_html( $buckzy_list_title ); ?></h1>
		</header>
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'entry entry--summary' ); ?>>
					<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="entry-summary"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing was found.', 'buckzy' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

get_footer();
