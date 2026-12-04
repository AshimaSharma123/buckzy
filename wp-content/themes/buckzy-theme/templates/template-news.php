<?php
/**
 * Template Name: News page
 * Template Post Type: page
 *
 * News listing ("In the news"). No Figma frame exists, so it reuses the Blog
 * listing's look. Hero: page title (H1) + page excerpt. Then the page content
 * (editable intro), the grid of News items (Dashboard > News) and numbered
 * pagination. Styles: blog.css (reused) + news.css. See inc/news.php.
 *
 * Headings: one H1 (hero), H2 intro (page content), H3 per card.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) {
	the_post();
	$buckzy_news_intro = trim( (string) get_the_content() );
	?>
	<section class="bz-blog-hero">
		<div class="bz-blog-wrap">
			<h1 class="bz-blog-hero__title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="bz-blog-hero__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php
	$buckzy_news_query = buckzy_news_query();
	?>
	<section class="bz-blog-latest bz-news-latest">
		<div class="bz-blog-wrap">
			<?php if ( '' !== $buckzy_news_intro ) : ?>
				<div class="bz-news-intro"><?php the_content(); ?></div>
			<?php endif; ?>

			<?php if ( $buckzy_news_query->have_posts() ) : ?>
				<div class="bz-blog-grid">
					<?php
					$buckzy_index = 0;
					foreach ( $buckzy_news_query->posts as $buckzy_item ) {
						// First row (3 cards) is near the top of the page: no lazy loading.
						echo buckzy_news_card( $buckzy_item->ID, $buckzy_index >= 3 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
						++$buckzy_index;
					}
					?>
				</div>
				<?php echo buckzy_news_pagination( $buckzy_news_query ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
			<?php else : ?>
				<p class="bz-blog-empty"><?php esc_html_e( 'No news items have been published yet. Please check back soon.', 'buckzy' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
	wp_reset_postdata();
}

get_footer();
