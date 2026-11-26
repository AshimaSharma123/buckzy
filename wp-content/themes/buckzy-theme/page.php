<?php
/**
 * Default page template. Content comes from the block editor.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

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

get_footer();
