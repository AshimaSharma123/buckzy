<?php
/**
 * Blog listing body (home.php for the Posts page, archive.php for category,
 * tag, author and date archives). Figma Final > "Our Blogs".
 *
 * Sections: hero (H1 + subtitle), featured post (Posts page, first page only),
 * "Browse The Latest Blogs" grid (3 x 3), pagination. The Posts page's own
 * blocks (CTA band, stats strip) follow in home.php.
 *
 * Heading structure: one H1 (hero), H2 for the featured post title and the
 * grid heading, H3 for each card title.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$buckzy_hero     = buckzy_blog_hero();
$buckzy_featured = ( is_home() && ! is_paged() ) ? buckzy_blog_featured_id() : 0;
?>
<section class="bz-blog-hero">
	<div class="bz-blog-wrap">
		<h1 class="bz-blog-hero__title"><?php echo esc_html( $buckzy_hero['title'] ); ?></h1>
		<?php if ( '' !== $buckzy_hero['text'] ) : ?>
			<p class="bz-blog-hero__text"><?php echo esc_html( $buckzy_hero['text'] ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php if ( $buckzy_featured ) : ?>
	<?php
	$buckzy_featured_url     = get_permalink( $buckzy_featured );
	$buckzy_featured_excerpt = wp_trim_words( get_the_excerpt( $buckzy_featured ), 30, '…' );
	?>
	<section class="bz-blog-featured" aria-label="<?php esc_attr_e( 'Featured blog', 'buckzy' ); ?>">
		<div class="bz-blog-wrap bz-blog-featured__inner">
			<a class="bz-blog-media bz-blog-featured__media" href="<?php echo esc_url( $buckzy_featured_url ); ?>" tabindex="-1" aria-hidden="true">
				<?php
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts.
				echo buckzy_blog_image(
					$buckzy_featured,
					'buckzy-blog-featured',
					array(
						'loading'       => 'eager',
						'fetchpriority' => 'high',
						'sizes'         => '(min-width: 1280px) 654px, (min-width: 768px) 50vw, 100vw',
					)
				);
				?>
			</a>
			<div class="bz-blog-featured__body">
				<p class="bz-blog-label"><?php esc_html_e( 'Featured Blog', 'buckzy' ); ?></p>
				<p class="bz-blog-featured__date"><?php echo buckzy_blog_date( $buckzy_featured ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></p>
				<h2 class="bz-blog-featured__title"><a href="<?php echo esc_url( $buckzy_featured_url ); ?>"><?php echo esc_html( get_the_title( $buckzy_featured ) ); ?></a></h2>
				<?php if ( '' !== $buckzy_featured_excerpt ) : ?>
					<p class="bz-blog-featured__excerpt"><?php echo esc_html( $buckzy_featured_excerpt ); ?></p>
				<?php endif; ?>
				<a class="bz-blog-more" href="<?php echo esc_url( $buckzy_featured_url ); ?>">
					<?php esc_html_e( 'Read More', 'buckzy' ); ?><span class="screen-reader-text">: <?php echo esc_html( get_the_title( $buckzy_featured ) ); ?></span>
				</a>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
// Only a featured post and nothing else yet: no empty grid section.
if ( $buckzy_featured && ! have_posts() ) {
	return;
}
?>
<section class="bz-blog-latest<?php echo $buckzy_featured ? ' has-featured' : ''; ?>">
	<div class="bz-blog-wrap">
		<?php if ( is_home() ) : ?>
			<h2 class="bz-blog-heading"><?php esc_html_e( 'Browse The Latest', 'buckzy' ); ?> <span class="bz-blog-heading__accent"><?php esc_html_e( 'Blogs', 'buckzy' ); ?></span></h2>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="bz-blog-grid">
				<?php
				$buckzy_index = 0;
				while ( have_posts() ) {
					the_post();
					// First row (3 cards) is near the top of the page: no lazy loading.
					echo buckzy_blog_card( get_the_ID(), $buckzy_index >= 3 || (bool) $buckzy_featured ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
					++$buckzy_index;
				}
				?>
			</div>
			<?php echo buckzy_blog_pagination(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
		<?php elseif ( ! $buckzy_featured ) : ?>
			<p class="bz-blog-empty"><?php esc_html_e( 'No blog posts have been published yet. Please check back soon.', 'buckzy' ); ?></p>
		<?php endif; ?>
	</div>
</section>
