<?php
/**
 * Blog (Figma Final > "Our Blogs" listing and single article frames).
 *
 * Uses WordPress's own Posts: posts are written, scheduled, previewed and
 * deleted in Posts, with categories, tags, featured images, excerpts and the
 * block editor. The theme only displays them:
 * - home.php: the Posts page (Settings > Reading > Posts page; created by
 *   inc/blog-setup.php). Hero (page title + page excerpt), featured post,
 *   "Browse The Latest Blogs" grid of 9, numbered pagination, then the Posts
 *   page's own blocks (CTA band and stats strip, editable).
 * - archive.php: category, tag, author and date archives, same grid.
 * - single.php: one post (pills, title, date, reading time, author, share
 *   links, featured image, content, related posts, stats strip).
 *
 * Shared helpers for those templates live here. Styles: assets/css/blog.css,
 * loaded only on blog screens. Docs: docs/BLOG-IMPLEMENTATION.md.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Posts per page in the grid (3 x 3, Figma). */
const BUCKZY_BLOG_PER_PAGE = 9;

/** User meta: job title shown under the author name. */
const BUCKZY_BLOG_JOB_META = 'buckzy_job_title';

/** User meta: Team Member whose photo and role represent the author. */
const BUCKZY_BLOG_TEAM_META = 'buckzy_team_member';

/** Post meta: Team Member shown as this post's author (overrides the WordPress author's details). */
const BUCKZY_BLOG_POST_AUTHOR_META = '_buckzy_blog_author_member';

/**
 * "Show as author" box on posts (sidebar): pick a Team Member to credit the
 * post to (name, role and photo), e.g. when the writer has no user account.
 */
function buckzy_blog_add_author_box() {
	if ( ! defined( 'BUCKZY_TEAM_POST_TYPE' ) ) {
		return;
	}
	add_meta_box( 'buckzy-blog-author', __( 'Show as author', 'buckzy' ), 'buckzy_blog_author_box', 'post', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'buckzy_blog_add_author_box' );

/**
 * Box content.
 *
 * @param WP_Post $post Post.
 */
function buckzy_blog_author_box( $post ) {
	wp_nonce_field( 'buckzy_blog_author_save', 'buckzy_blog_author_nonce' );
	$current = (int) get_post_meta( $post->ID, BUCKZY_BLOG_POST_AUTHOR_META, true );
	$members = get_posts(
		array(
			'post_type'      => BUCKZY_TEAM_POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	?>
	<label class="screen-reader-text" for="buckzy-blog-author-member"><?php esc_html_e( 'Team member', 'buckzy' ); ?></label>
	<select name="buckzy_blog_author_member" id="buckzy-blog-author-member" style="width:100%">
		<option value="0"><?php esc_html_e( 'The post author (default)', 'buckzy' ); ?></option>
		<?php foreach ( $members as $member ) : ?>
			<option value="<?php echo (int) $member->ID; ?>" <?php selected( $current, $member->ID ); ?>><?php echo esc_html( get_the_title( $member ) ); ?></option>
		<?php endforeach; ?>
	</select>
	<p class="description"><?php esc_html_e( 'Shows this Team Member\'s name, role and photo on the post instead of the WordPress author.', 'buckzy' ); ?></p>
	<?php
}

/**
 * Save the box.
 *
 * @param int $post_id Post ID.
 */
function buckzy_blog_save_author_box( $post_id ) {
	if ( ! isset( $_POST['buckzy_blog_author_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['buckzy_blog_author_nonce'] ) ), 'buckzy_blog_author_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$member = isset( $_POST['buckzy_blog_author_member'] ) ? absint( $_POST['buckzy_blog_author_member'] ) : 0;
	if ( $member ) {
		update_post_meta( $post_id, BUCKZY_BLOG_POST_AUTHOR_META, $member );
	} else {
		delete_post_meta( $post_id, BUCKZY_BLOG_POST_AUTHOR_META );
	}
}
add_action( 'save_post_post', 'buckzy_blog_save_author_box' );

/**
 * Image sizes (cropped to the Figma proportions; 1x and 2x so srcset works).
 */
function buckzy_blog_image_sizes() {
	add_image_size( 'buckzy-blog-card', 422, 254, true );        // Grid and related cards (422 x 254).
	add_image_size( 'buckzy-blog-card-2x', 844, 508, true );
	add_image_size( 'buckzy-blog-featured', 654, 410, true );    // Listing featured post (654 x 410).
	add_image_size( 'buckzy-blog-featured-2x', 1308, 820, true );
	add_image_size( 'buckzy-blog-hero', 920, 458, true );        // Single post image (920 x 458).
	add_image_size( 'buckzy-blog-hero-2x', 1840, 916, true );
}
add_action( 'after_setup_theme', 'buckzy_blog_image_sizes' );

/**
 * Pages can have an excerpt: the Posts page uses it as the hero subtitle.
 */
function buckzy_blog_page_excerpt_support() {
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'buckzy_blog_page_excerpt_support' );

/**
 * Whether the current screen is a blog screen (listing, archive or post).
 *
 * @return bool
 */
function buckzy_is_blog_screen() {
	if ( is_singular( 'post' ) || is_home() ) {
		return true;
	}
	return ( is_category() || is_tag() || is_author() || is_date() ) && ! is_post_type_archive();
}

/**
 * Body class for blog screens (styles are scoped to it).
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function buckzy_blog_body_class( $classes ) {
	if ( buckzy_is_blog_screen() ) {
		$classes[] = 'bz-blog-screen';
	}
	return $classes;
}
add_filter( 'body_class', 'buckzy_blog_body_class' );

/**
 * Blog styles, only on blog screens.
 */
function buckzy_blog_enqueue_assets() {
	if ( ! buckzy_is_blog_screen() ) {
		return;
	}
	wp_enqueue_style(
		'buckzy-blog',
		BUCKZY_URI . '/assets/css/blog.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/blog.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_blog_enqueue_assets' );

/**
 * The featured post on the listing: the newest published sticky post
 * ("Stick to the top of the blog" in the post settings), otherwise the newest
 * published post. 0 when there are no posts.
 *
 * @return int
 */
function buckzy_blog_featured_id() {
	static $id = null;
	if ( null !== $id ) {
		return $id;
	}
	$args   = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 1,
		'fields'              => 'ids',
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
		'suppress_filters'    => false, // WPML: current language only.
	);
	$sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts', array() ) ) );
	$ids    = $sticky ? get_posts( $args + array( 'post__in' => $sticky ) ) : array();
	if ( ! $ids ) {
		$ids = get_posts( $args );
	}
	$id = $ids ? (int) $ids[0] : 0;
	return $id;
}

/**
 * Listing queries: 9 posts per page; on the Posts page the featured post is
 * shown above the grid, so it is left out of the grid on every page.
 *
 * @param WP_Query $query Query.
 */
function buckzy_blog_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() ) {
		$query->set( 'posts_per_page', BUCKZY_BLOG_PER_PAGE );
		$query->set( 'ignore_sticky_posts', true );
		$featured = buckzy_blog_featured_id();
		if ( $featured ) {
			$query->set( 'post__not_in', array( $featured ) );
		}
	} elseif ( ( $query->is_category() || $query->is_tag() || $query->is_author() || $query->is_date() ) && ! $query->is_post_type_archive() ) {
		$query->set( 'posts_per_page', BUCKZY_BLOG_PER_PAGE );
	}
}
add_action( 'pre_get_posts', 'buckzy_blog_pre_get_posts' );

/**
 * Categories shown as pills (default "Uncategorized" left out), at most $max.
 *
 * @param int $post_id Post ID.
 * @param int $max     Maximum.
 * @return WP_Term[]
 */
function buckzy_blog_terms( $post_id, $max = 2 ) {
	$default = (int) get_option( 'default_category' );
	$terms   = array();
	foreach ( (array) get_the_category( $post_id ) as $term ) {
		if ( (int) $term->term_id !== $default ) {
			$terms[] = $term;
		}
	}
	return array_slice( $terms, 0, $max );
}

/**
 * Category pills (links to the category archives).
 *
 * @param int $post_id Post ID.
 * @param int $max     Maximum.
 * @return string
 */
function buckzy_blog_pills( $post_id, $max = 2 ) {
	$terms = buckzy_blog_terms( $post_id, $max );
	if ( ! $terms ) {
		return '';
	}
	$out = '';
	foreach ( $terms as $term ) {
		$out .= '<a class="bz-blog-pill" href="' . esc_url( get_category_link( $term ) ) . '">' . esc_html( $term->name ) . '</a>';
	}
	return '<div class="bz-blog-pills">' . $out . '</div>';
}

/**
 * Reading time in minutes (200 words a minute, rounded, at least 1).
 *
 * @param int $post_id Post ID.
 * @return int
 */
function buckzy_blog_reading_minutes( $post_id ) {
	$text  = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post_id ) ) );
	$words = count( preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY ) );
	return max( 1, (int) round( $words / 200 ) ); // Rounded, as the Figma article (~460 words) reads "2 min read".
}

/**
 * Publication date as a <time> element (site date format, e.g. "December 1, 2022").
 *
 * @param int $post_id Post ID.
 * @return string
 */
function buckzy_blog_date( $post_id ) {
	return '<time datetime="' . esc_attr( get_the_date( DATE_W3C, $post_id ) ) . '">' . esc_html( get_the_date( '', $post_id ) ) . '</time>';
}

/**
 * Featured image, or the fallback (light panel with the Buckzy logo) when the
 * post has none. The box keeps its ratio either way (no layout shift).
 *
 * @param int    $post_id Post ID.
 * @param string $size    Base image size (buckzy-blog-card, -featured or -hero).
 * @param array  $attr    Extra <img> attributes (loading, fetchpriority, sizes).
 * @param bool   $alt     True: alt from the Media Library, else the post title
 *                        (single post). False: Media Library alt or empty
 *                        (cards, where the linked title follows the image).
 * @return string
 */
function buckzy_blog_image( $post_id, $size, $attr = array(), $alt = false ) {
	$thumb = (int) get_post_thumbnail_id( $post_id );
	if ( $thumb ) {
		$alt_text = trim( (string) get_post_meta( $thumb, '_wp_attachment_image_alt', true ) );
		if ( '' === $alt_text && $alt ) {
			$alt_text = wp_strip_all_tags( get_the_title( $post_id ) );
		}
		// The cropped size when it exists (images uploaded after the theme added
		// the sizes); otherwise WordPress falls back to the closest size and CSS
		// crops it to the same ratio.
		$html = wp_get_attachment_image( $thumb, $size . '-2x', false, array_merge( array( 'alt' => $alt_text, 'class' => 'bz-blog-media__img' ), $attr ) );
		if ( $html ) {
			return $html;
		}
	}
	return '<span class="bz-blog-media__fallback"><img src="' . esc_url( BUCKZY_URI . '/assets/img/global/logo.svg' ) . '" alt="" width="120" height="40" loading="lazy" decoding="async"></span>';
}

/**
 * One grid card (listing grid and related posts). The image and the title
 * link to the post; the category pills link to their archives.
 *
 * @param int  $post_id Post ID.
 * @param bool $lazy    Lazy-load the image (false for the first row).
 * @return string
 */
function buckzy_blog_card( $post_id, $lazy = true ) {
	$url   = get_permalink( $post_id );
	$title = get_the_title( $post_id );
	$image = buckzy_blog_image(
		$post_id,
		'buckzy-blog-card',
		array(
			'loading' => $lazy ? 'lazy' : 'eager',
			'sizes'   => '(min-width: 1280px) 422px, (min-width: 768px) 50vw, 100vw',
		)
	);

	return '<article class="bz-blog-card">'
		. '<a class="bz-blog-media bz-blog-card__media" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . $image . '</a>'
		. buckzy_blog_pills( $post_id )
		. '<h3 class="bz-blog-card__title"><a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a></h3>'
		. '<p class="bz-blog-card__date">' . buckzy_blog_date( $post_id ) . '</p>'
		. '</article>';
}

/**
 * Numbered pagination (‹ 1 2 3 … 10 ›). Previous / next show as disabled on
 * the first / last page. '' when there is only one page.
 *
 * @param WP_Query|null $query Query (default: main query).
 * @return string
 */
function buckzy_blog_pagination( $query = null ) {
	$query = $query ? $query : $GLOBALS['wp_query'];
	$total = (int) $query->max_num_pages;
	if ( $total < 2 ) {
		return '';
	}
	$current = max( 1, (int) get_query_var( 'paged' ) );
	$links   = paginate_links(
		array(
			'total'     => $total,
			'current'   => $current,
			'type'      => 'array',
			'mid_size'  => 2, // Figma, page 1 of 10: ‹ 1 2 3 … 10 ›.
			'end_size'  => 1,
			'prev_next' => false,
		)
	);
	$prev    = $current > 1
		? '<a class="bz-blog-page bz-blog-page--prev" href="' . esc_url( get_pagenum_link( $current - 1 ) ) . '" rel="prev"><span class="screen-reader-text">' . esc_html__( 'Previous page', 'buckzy' ) . '</span></a>'
		: '<span class="bz-blog-page bz-blog-page--prev is-disabled" aria-hidden="true"></span>';
	$next    = $current < $total
		? '<a class="bz-blog-page bz-blog-page--next" href="' . esc_url( get_pagenum_link( $current + 1 ) ) . '" rel="next"><span class="screen-reader-text">' . esc_html__( 'Next page', 'buckzy' ) . '</span></a>'
		: '<span class="bz-blog-page bz-blog-page--next is-disabled" aria-hidden="true"></span>';

	$items = '';
	foreach ( (array) $links as $link ) {
		$link   = str_replace( 'page-numbers', 'page-numbers bz-blog-page', $link );
		$items .= $link;
	}
	return '<nav class="bz-blog-pagination" aria-label="' . esc_attr__( 'Blog pages', 'buckzy' ) . '">' . $prev . $items . $next . '</nav>';
}

/**
 * Related posts: same categories first, then the newest posts (current
 * language with WPML), never the post itself.
 *
 * @param int $post_id Post ID.
 * @param int $count   Number of posts.
 * @return int[]
 */
function buckzy_blog_related_ids( $post_id, $count = 3 ) {
	$base = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'fields'              => 'ids',
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
		'suppress_filters'    => false,
	);
	$ids  = array();
	$cats = wp_list_pluck( buckzy_blog_terms( $post_id, 10 ), 'term_id' );
	if ( $cats ) {
		$ids = get_posts( $base + array( 'posts_per_page' => $count, 'category__in' => $cats, 'post__not_in' => array( $post_id ) ) );
	}
	if ( count( $ids ) < $count ) {
		$more = get_posts( $base + array( 'posts_per_page' => $count - count( $ids ), 'post__not_in' => array_merge( array( $post_id ), $ids ) ) );
		$ids  = array_merge( $ids, $more );
	}
	return array_map( 'intval', $ids );
}

/**
 * Share links (Facebook, X, LinkedIn): plain share URLs that open in a new
 * tab. No third-party scripts, nothing loads until a link is clicked.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function buckzy_blog_share_links( $post_id ) {
	$url   = rawurlencode( get_permalink( $post_id ) );
	$title = rawurlencode( wp_strip_all_tags( get_the_title( $post_id ) ) );
	$links = array(
		'facebook' => array( 'https://www.facebook.com/sharer/sharer.php?u=' . $url, __( 'Share on Facebook', 'buckzy' ) ),
		'x'        => array( 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title, __( 'Share on X', 'buckzy' ) ),
		'linkedin' => array( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url, __( 'Share on LinkedIn', 'buckzy' ) ),
	);
	$out   = '';
	foreach ( $links as $key => $link ) {
		$out .= sprintf(
			'<li><a class="bz-blog-share__link bz-blog-share__link--%1$s" href="%2$s" target="_blank" rel="noopener noreferrer"><span class="screen-reader-text">%3$s</span></a></li>',
			esc_attr( $key ),
			esc_url( $link[0] ),
			/* translators: hidden text after the share label. */
			esc_html( $link[1] . ' ' . __( '(opens in a new tab)', 'buckzy' ) )
		);
	}
	return '<ul class="bz-blog-share">' . $out . '</ul>';
}

/**
 * Author block data: name, role and photo. When the author's profile is
 * linked to a Team Member (Users > Profile > "Team member"), that member's
 * photo and role are used; otherwise the profile's "Job title" and the
 * WordPress avatar.
 *
 * @param int $post_id Post ID.
 * @return array{name: string, role: string, photo: string}
 */
function buckzy_blog_author( $post_id ) {
	// Per-post choice ("Show as author" box on the post): a Team Member's name, role and photo.
	$shown = (int) get_post_meta( $post_id, BUCKZY_BLOG_POST_AUTHOR_META, true );
	if ( $shown && defined( 'BUCKZY_TEAM_POST_TYPE' ) && BUCKZY_TEAM_POST_TYPE === get_post_type( $shown ) && 'publish' === get_post_status( $shown ) ) {
		$photo = get_the_post_thumbnail( $shown, 'thumbnail', array( 'class' => 'bz-blog-author__photo', 'alt' => '', 'loading' => 'lazy' ) );
		return array(
			'name'  => get_the_title( $shown ),
			'role'  => trim( (string) get_post_meta( $shown, BUCKZY_TEAM_ROLE_META, true ) ),
			'photo' => $photo ? $photo : (string) get_avatar( 0, 80, '', '', array( 'class' => 'bz-blog-author__photo', 'loading' => 'lazy' ) ),
		);
	}

	$user_id = (int) get_post_field( 'post_author', $post_id );
	$name    = get_the_author_meta( 'display_name', $user_id );
	$role    = trim( (string) get_user_meta( $user_id, BUCKZY_BLOG_JOB_META, true ) );
	$photo   = '';

	$member = (int) get_user_meta( $user_id, BUCKZY_BLOG_TEAM_META, true );
	if ( $member && defined( 'BUCKZY_TEAM_POST_TYPE' ) && BUCKZY_TEAM_POST_TYPE === get_post_type( $member ) && 'publish' === get_post_status( $member ) ) {
		$member_role = trim( (string) get_post_meta( $member, BUCKZY_TEAM_ROLE_META, true ) );
		$role        = '' !== $role ? $role : $member_role;
		$photo       = get_the_post_thumbnail( $member, 'thumbnail', array( 'class' => 'bz-blog-author__photo', 'alt' => '', 'loading' => 'lazy' ) );
	}
	if ( '' === $photo ) {
		$photo = get_avatar( $user_id, 80, '', '', array( 'class' => 'bz-blog-author__photo', 'loading' => 'lazy' ) );
	}
	return array(
		'name'  => (string) $name,
		'role'  => $role,
		'photo' => (string) $photo,
	);
}

/**
 * Profile fields: job title and linked Team Member (Users > Profile).
 *
 * @param WP_User $user User.
 */
function buckzy_blog_profile_fields( $user ) {
	if ( ! current_user_can( 'edit_user', $user->ID ) ) {
		return;
	}
	$job     = (string) get_user_meta( $user->ID, BUCKZY_BLOG_JOB_META, true );
	$current = (int) get_user_meta( $user->ID, BUCKZY_BLOG_TEAM_META, true );
	$members = defined( 'BUCKZY_TEAM_POST_TYPE' ) ? get_posts(
		array(
			'post_type'      => BUCKZY_TEAM_POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	) : array();
	wp_nonce_field( 'buckzy_blog_profile', 'buckzy_blog_profile_nonce' );
	?>
	<h2><?php esc_html_e( 'Blog author details', 'buckzy' ); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="buckzy-job-title"><?php esc_html_e( 'Job title', 'buckzy' ); ?></label></th>
			<td>
				<input type="text" name="buckzy_job_title" id="buckzy-job-title" value="<?php echo esc_attr( $job ); ?>" class="regular-text">
				<p class="description"><?php esc_html_e( 'Shown under your name on blog posts (e.g. Chief Operating Officer).', 'buckzy' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="buckzy-team-member"><?php esc_html_e( 'Team member', 'buckzy' ); ?></label></th>
			<td>
				<select name="buckzy_team_member" id="buckzy-team-member">
					<option value="0"><?php esc_html_e( 'None (use the profile picture)', 'buckzy' ); ?></option>
					<?php foreach ( $members as $member ) : ?>
						<option value="<?php echo (int) $member->ID; ?>" <?php selected( $current, $member->ID ); ?>><?php echo esc_html( get_the_title( $member ) ); ?></option>
					<?php endforeach; ?>
				</select>
				<p class="description"><?php esc_html_e( 'Optional: use this Team Member\'s photo (and role, when Job title is empty) on your blog posts.', 'buckzy' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
}
add_action( 'show_user_profile', 'buckzy_blog_profile_fields' );
add_action( 'edit_user_profile', 'buckzy_blog_profile_fields' );

/**
 * Save the profile fields.
 *
 * @param int $user_id User ID.
 */
function buckzy_blog_save_profile_fields( $user_id ) {
	if ( ! isset( $_POST['buckzy_blog_profile_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['buckzy_blog_profile_nonce'] ) ), 'buckzy_blog_profile' ) || ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}
	$job    = isset( $_POST['buckzy_job_title'] ) ? sanitize_text_field( wp_unslash( $_POST['buckzy_job_title'] ) ) : '';
	$member = isset( $_POST['buckzy_team_member'] ) ? absint( $_POST['buckzy_team_member'] ) : 0;
	update_user_meta( $user_id, BUCKZY_BLOG_JOB_META, $job );
	update_user_meta( $user_id, BUCKZY_BLOG_TEAM_META, $member );
}
add_action( 'personal_options_update', 'buckzy_blog_save_profile_fields' );
add_action( 'edit_user_profile_update', 'buckzy_blog_save_profile_fields' );

/**
 * Hero for the listing and archives: H1 and subtitle.
 *
 * @return array{title: string, text: string}
 */
function buckzy_blog_hero() {
	if ( is_home() ) {
		$page = (int) get_option( 'page_for_posts' );
		return array(
			'title' => $page ? get_the_title( $page ) : __( 'Our Blogs', 'buckzy' ),
			'text'  => $page && has_excerpt( $page ) ? get_the_excerpt( $page ) : '',
		);
	}
	return array(
		'title' => wp_strip_all_tags( get_the_archive_title() ),
		'text'  => wp_strip_all_tags( get_the_archive_description() ),
	);
}

/**
 * Archive titles without the "Category:" / "Tag:" prefix (the hero shows the name).
 *
 * @param string $prefix Prefix.
 * @return string
 */
function buckzy_blog_archive_prefix( $prefix ) {
	return buckzy_is_blog_screen() ? '' : $prefix;
}
add_filter( 'get_the_archive_title_prefix', 'buckzy_blog_archive_prefix' );

/**
 * Canonical link for the Posts page (core prints canonicals only on single
 * pages and posts). Self-referencing on each page of the listing. Skipped
 * when an SEO plugin is active (it prints its own).
 */
function buckzy_blog_canonical() {
	if ( ! is_home() || ! get_option( 'page_for_posts' ) || ( function_exists( 'buckzy_seo_enabled' ) && ! buckzy_seo_enabled() ) ) {
		return;
	}
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	$url   = $paged > 1 ? get_pagenum_link( $paged ) : get_permalink( (int) get_option( 'page_for_posts' ) );
	printf( '<link rel="canonical" href="%s" />' . "\n", esc_url( $url ) );
}
add_action( 'wp_head', 'buckzy_blog_canonical', 2 );
