<?php
/**
 * Single News item (opened from a card on the News page).
 *
 * No Figma frame exists for News; it follows the Blog article layout
 * (single.php, Figma "Our Blogs" article frame): title (the one H1), date,
 * featured image (only when the item has one), article text, "Related News"
 * (3 cards), stats strip. No author or share links: the source articles show
 * neither. See inc/news.php and docs/NEWS-IMPLEMENTATION.md.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) {
	the_post();
	$buckzy_news_id      = get_the_ID();
	$buckzy_news_heading = trim( (string) get_post_meta( $buckzy_news_id, BUCKZY_NEWS_HEADING_META, true ) );
	?>
	<article <?php post_class( 'bz-blog-article bz-news-article' ); ?>>
		<header class="bz-blog-article__head bz-blog-narrow">
			<h1 class="bz-blog-article__title"><?php echo esc_html( '' !== $buckzy_news_heading ? $buckzy_news_heading : get_the_title() ); ?></h1>
			<p class="bz-blog-article__meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			</p>
		</header>

		<?php if ( has_post_thumbnail( $buckzy_news_id ) ) : ?>
		<figure class="bz-blog-media bz-blog-article__media bz-blog-narrow">
			<?php
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts.
			echo buckzy_blog_image(
				$buckzy_news_id,
				'buckzy-blog-hero',
				array(
					'loading'       => 'eager',
					'fetchpriority' => 'high',
					'sizes'         => '(min-width: 1000px) 920px, 100vw',
				),
				true
			);
			?>
		</figure>
		<?php endif; ?>

		<div class="bz-blog-content bz-blog-narrow">
			<?php the_content(); ?>
		</div>
	</article>
	<?php

	$buckzy_related = buckzy_news_related_ids( $buckzy_news_id );
	if ( $buckzy_related ) :
		?>
		<section class="bz-blog-related bz-news-related">
			<div class="bz-blog-wrap">
				<h2 class="bz-blog-heading"><?php esc_html_e( 'Related', 'buckzy' ); ?> <span class="bz-blog-heading__accent"><?php esc_html_e( 'News', 'buckzy' ); ?></span></h2>
				<div class="bz-blog-grid">
					<?php
					foreach ( $buckzy_related as $buckzy_related_id ) {
						echo buckzy_news_card( $buckzy_related_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
					}
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
}

// Stats strip, as at the end of the Blog article.
echo do_blocks( '<!-- wp:pattern {"slug":"buckzy/stats-strip"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme pattern markup.

get_footer();
