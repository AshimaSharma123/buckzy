<?php
/**
 * Single blog post. Figma Final > "Our Blogs" (article frame).
 *
 * Sections: category pills, title (the one H1), date and reading time, author
 * (photo, name, role) with share links, featured image (only when the post
 * has one), the post content from the block editor, "Related Blogs" (3 cards),
 * stats strip. Other post types keep the fallback layout in index.php.
 * See inc/blog.php.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'post' !== get_post_type() ) {
	require get_template_directory() . '/index.php';
	return;
}

get_header();

while ( have_posts() ) {
	the_post();
	$buckzy_post_id = get_the_ID();
	$buckzy_author  = buckzy_blog_author( $buckzy_post_id );
	$buckzy_minutes = buckzy_blog_reading_minutes( $buckzy_post_id );
	?>
	<article <?php post_class( 'bz-blog-article' ); ?>>
		<header class="bz-blog-article__head bz-blog-narrow">
			<?php echo buckzy_blog_pills( $buckzy_post_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
			<h1 class="bz-blog-article__title"><?php the_title(); ?></h1>
			<p class="bz-blog-article__meta">
				<?php echo buckzy_blog_date( $buckzy_post_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
				<span aria-hidden="true">-</span>
				<?php
				/* translators: %d: minutes. */
				echo esc_html( sprintf( _n( '%d min read', '%d min read', $buckzy_minutes, 'buckzy' ), $buckzy_minutes ) );
				?>
			</p>
			<div class="bz-blog-article__byline">
				<div class="bz-blog-author">
					<?php echo $buckzy_author['photo']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core image markup. ?>
					<div class="bz-blog-author__text">
						<p class="bz-blog-author__name"><?php echo esc_html( $buckzy_author['name'] ); ?></p>
						<?php if ( '' !== $buckzy_author['role'] ) : ?>
							<p class="bz-blog-author__role"><?php echo esc_html( $buckzy_author['role'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
				<?php echo buckzy_blog_share_links( $buckzy_post_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
			</div>
		</header>

		<?php
		// The top image is the post's Featured image (Post settings > Featured image).
		// Without one, nothing is shown here, so the only images are the ones placed in the content.
		if ( has_post_thumbnail( $buckzy_post_id ) ) :
			?>
		<figure class="bz-blog-media bz-blog-article__media bz-blog-narrow">
			<?php
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts.
			echo buckzy_blog_image(
				$buckzy_post_id,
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
			<?php
			the_content();
			wp_link_pages(
				array(
					'before' => '<nav class="bz-blog-content__pages" aria-label="' . esc_attr__( 'Post pages', 'buckzy' ) . '">',
					'after'  => '</nav>',
				)
			);
			?>
		</div>
	</article>
	<?php

	$buckzy_related = buckzy_blog_related_ids( $buckzy_post_id );
	if ( $buckzy_related ) :
		?>
		<section class="bz-blog-related">
			<div class="bz-blog-wrap">
				<h2 class="bz-blog-heading"><?php esc_html_e( 'Related', 'buckzy' ); ?> <span class="bz-blog-heading__accent"><?php esc_html_e( 'Blogs', 'buckzy' ); ?></span></h2>
				<div class="bz-blog-grid">
					<?php
					foreach ( $buckzy_related as $buckzy_related_id ) {
						echo buckzy_blog_card( $buckzy_related_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
					}
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
}

// Stats strip, as at the end of the article in the design.
echo do_blocks( '<!-- wp:pattern {"slug":"buckzy/stats-strip"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme pattern markup.

get_footer();
