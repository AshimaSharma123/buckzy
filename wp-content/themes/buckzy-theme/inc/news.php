<?php
/**
 * News page ("In the news", source: https://buckzy.net/news/).
 *
 * No Figma frame exists, so the page reuses the Blog listing's look (hero, card
 * grid, numbered pagination; assets/css/blog.css, scoped by body class
 * bz-blog-screen) plus a few News-only rules (assets/css/news.css).
 *
 * - Post type "buckzy_news" (admin menu: News). Each item: title, excerpt,
 *   featured image, "Original article URL" (meta box) and order (Page
 *   Attributes > Order, lowest first; new items have order 0, so they come
 *   first), article text (editor) and date (Publish box).
 * - Template "News page" (templates/template-news.php): hero = page title and
 *   page excerpt, then the page content (editable intro), then the grid of 15
 *   per page with numbered pagination (/news/page/2/).
 * - Each item has its own page (/news/item-name/, template single-buckzy_news.php) with the
 *   article text from the source, the publication date and the image. Cards lead there.
 * - One-time seed (admin only): the 27 items found on the source (inc/news-data.json,
 *   images in assets/img/news/) and the "In the News" page. Never edits an
 *   existing page, never re-runs, never overwrites items an editor has changed.
 * - WPML: the post type is translatable (wpml-config.xml); the page is
 *   translated like any page. Nothing is translated automatically.
 *
 * Docs: docs/NEWS-IMPLEMENTATION.md.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BUCKZY_NEWS_POST_TYPE = 'buckzy_news';
const BUCKZY_NEWS_URL_META  = '_buckzy_news_url';
const BUCKZY_NEWS_TEMPLATE  = 'templates/template-news.php';
const BUCKZY_NEWS_SLUG      = 'news';
const BUCKZY_NEWS_SEEDED    = 'buckzy_news_seeded';
const BUCKZY_NEWS_PAGE_META = '_buckzy_generated_news';
const BUCKZY_NEWS_PER_PAGE  = 15;

/** Bump to flush the rewrite rules once after the item permalinks changed. */
const BUCKZY_NEWS_REWRITE_VERSION = '1';

/** Post meta: the item's own heading, only when the article's H1 differs from the listing title. */
const BUCKZY_NEWS_HEADING_META = '_buckzy_news_heading';

/**
 * Register the post type.
 */
function buckzy_news_register_post_type() {
	register_post_type(
		BUCKZY_NEWS_POST_TYPE,
		array(
			'labels'              => array(
				'name'               => __( 'News', 'buckzy' ),
				'singular_name'      => __( 'News item', 'buckzy' ),
				'menu_name'          => __( 'News', 'buckzy' ),
				'add_new'            => __( 'Add News item', 'buckzy' ),
				'add_new_item'       => __( 'Add News item', 'buckzy' ),
				'edit_item'          => __( 'Edit News item', 'buckzy' ),
				'new_item'           => __( 'New News item', 'buckzy' ),
				'view_item'          => __( 'View News item', 'buckzy' ),
				'search_items'       => __( 'Search News', 'buckzy' ),
				'not_found'          => __( 'No news items found.', 'buckzy' ),
				'not_found_in_trash' => __( 'No news items found in Trash.', 'buckzy' ),
				'all_items'          => __( 'All News', 'buckzy' ),
			),
			'description'         => __( 'Items shown on the News page. Each links to the original article.', 'buckzy' ),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => true, // Block editor for the article text.
			'exclude_from_search' => true,
			'publicly_queryable'  => true, // Each item has its own page: /news/item-name/.
			'has_archive'         => false, // The listing is the "In the News" page.
			'rewrite'             => array( 'slug' => BUCKZY_NEWS_SLUG, 'with_front' => false ),
			'menu_position'       => 22,
			'menu_icon'           => 'dashicons-megaphone',
			'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);

	// /news/page/2/ is the listing's pagination, not an item called "page".
	add_rewrite_rule( '^' . BUCKZY_NEWS_SLUG . '/page/([0-9]{1,})/?$', 'index.php?pagename=' . BUCKZY_NEWS_SLUG . '&paged=$matches[1]', 'top' );
	if ( BUCKZY_NEWS_REWRITE_VERSION !== get_option( 'buckzy_news_rewrite' ) ) {
		flush_rewrite_rules( false );
		update_option( 'buckzy_news_rewrite', BUCKZY_NEWS_REWRITE_VERSION, false );
	}
}
add_action( 'init', 'buckzy_news_register_post_type' );

/**
 * Meta box: original article URL.
 */
function buckzy_news_add_meta_box() {
	add_meta_box( 'buckzy-news-details', __( 'News details', 'buckzy' ), 'buckzy_news_meta_box', BUCKZY_NEWS_POST_TYPE, 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'buckzy_news_add_meta_box' );

/**
 * Meta box output.
 *
 * @param WP_Post $post Post.
 */
function buckzy_news_meta_box( $post ) {
	wp_nonce_field( 'buckzy_news_save', 'buckzy_news_nonce' );
	$url     = (string) get_post_meta( $post->ID, BUCKZY_NEWS_URL_META, true );
	$heading = (string) get_post_meta( $post->ID, BUCKZY_NEWS_HEADING_META, true );
	?>
	<p>
		<label for="buckzy-news-heading"><strong><?php esc_html_e( 'Article heading (optional)', 'buckzy' ); ?></strong></label><br>
		<input type="text" id="buckzy-news-heading" name="buckzy_news_heading" class="widefat" value="<?php echo esc_attr( $heading ); ?>">
		<span class="description"><?php esc_html_e( 'Only when the heading on the article page should differ from the title shown on the News list. Leave empty to use the title.', 'buckzy' ); ?></span>
	</p>
	<p>
		<label for="buckzy-news-url"><strong><?php esc_html_e( 'Original article URL (optional)', 'buckzy' ); ?></strong></label><br>
		<input type="url" id="buckzy-news-url" name="buckzy_news_url" class="widefat" value="<?php echo esc_attr( $url ); ?>" placeholder="https://...">
		<span class="description"><?php esc_html_e( 'For reference. It is used as the card link (new tab) only when the item has no article text of its own.', 'buckzy' ); ?></span>
	</p>
	<p class="description">
		<?php esc_html_e( 'Article text: the editor above. Date: Publish > date. Image: "Featured image" in the sidebar (shown 2:1, cropped to fill). List text: the Excerpt box. Order on the list: Page Attributes > Order, lowest first.', 'buckzy' ); ?>
	</p>
	<?php
}

/**
 * Save the URL.
 *
 * @param int $post_id Post ID.
 */
function buckzy_news_save_meta( $post_id ) {
	if ( ! isset( $_POST['buckzy_news_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['buckzy_news_nonce'] ) ), 'buckzy_news_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$url = isset( $_POST['buckzy_news_url'] ) ? esc_url_raw( trim( wp_unslash( $_POST['buckzy_news_url'] ) ), array( 'https', 'http' ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- esc_url_raw().
	update_post_meta( $post_id, BUCKZY_NEWS_URL_META, $url );
	$heading = isset( $_POST['buckzy_news_heading'] ) ? sanitize_text_field( wp_unslash( $_POST['buckzy_news_heading'] ) ) : '';
	update_post_meta( $post_id, BUCKZY_NEWS_HEADING_META, $heading );
}
add_action( 'save_post_' . BUCKZY_NEWS_POST_TYPE, 'buckzy_news_save_meta' );

/**
 * Admin list: sorted by Order (same order as the page).
 *
 * @param WP_Query $query Query.
 */
function buckzy_news_admin_order( $query ) {
	if ( is_admin() && $query->is_main_query() && BUCKZY_NEWS_POST_TYPE === $query->get( 'post_type' ) && ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
}
add_action( 'pre_get_posts', 'buckzy_news_admin_order' );

/**
 * Whether the current screen is the News listing page.
 *
 * @return bool
 */
function buckzy_is_news_listing() {
	return is_page_template( BUCKZY_NEWS_TEMPLATE );
}

/**
 * Whether the current screen is a News listing or a single News item (both
 * use the Blog styles).
 *
 * @return bool
 */
function buckzy_is_news_screen() {
	return buckzy_is_news_listing() || is_singular( BUCKZY_NEWS_POST_TYPE );
}

/**
 * The News page reuses the Blog listing styles (scoped by this body class).
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function buckzy_news_body_class( $classes ) {
	if ( buckzy_is_news_screen() ) {
		$classes[] = 'bz-blog-screen';
		$classes[] = 'bz-news-screen';
	}
	return $classes;
}
add_filter( 'body_class', 'buckzy_news_body_class' );

/**
 * Blog styles (reused) and News styles, only on the News page.
 */
function buckzy_news_enqueue_assets() {
	if ( ! buckzy_is_news_screen() ) {
		return;
	}
	wp_enqueue_style(
		'buckzy-blog',
		BUCKZY_URI . '/assets/css/blog.css',
		array( 'buckzy-components' ),
		buckzy_asset_version( '/assets/css/blog.css' )
	);
	wp_enqueue_style(
		'buckzy-news',
		BUCKZY_URI . '/assets/css/news.css',
		array( 'buckzy-blog' ),
		buckzy_asset_version( '/assets/css/news.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'buckzy_news_enqueue_assets' );

/**
 * Current page number of the listing (pretty permalinks use "paged", plain use "page").
 *
 * @return int
 */
function buckzy_news_current_page() {
	return max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
}

/**
 * The News query for the current page (current language with WPML).
 *
 * @return WP_Query
 */
function buckzy_news_query() {
	return new WP_Query(
		array(
			'post_type'           => BUCKZY_NEWS_POST_TYPE,
			'post_status'         => 'publish',
			'posts_per_page'      => BUCKZY_NEWS_PER_PAGE,
			'paged'               => buckzy_news_current_page(),
			'orderby'             => array( 'menu_order' => 'ASC', 'date' => 'DESC', 'ID' => 'DESC' ),
			'ignore_sticky_posts' => true,
		)
	);
}

/**
 * Pages past the end of the listing return 404 (like the Blog).
 */
function buckzy_news_past_end_404() {
	if ( ! buckzy_is_news_listing() || buckzy_news_current_page() < 2 ) {
		return;
	}
	if ( ! buckzy_news_query()->have_posts() ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'buckzy_news_past_end_404' );

/**
 * Where a card leads: the item's own page when it has article text, else the
 * original article (new tab), else nowhere.
 *
 * @param int $post_id Post ID.
 * @return array{url: string, external: bool}
 */
function buckzy_news_link( $post_id ) {
	if ( '' !== trim( (string) get_post_field( 'post_content', $post_id ) ) ) {
		return array( 'url' => get_permalink( $post_id ), 'external' => false );
	}
	$url = (string) get_post_meta( $post_id, BUCKZY_NEWS_URL_META, true );
	return array( 'url' => $url, 'external' => '' !== $url );
}

/**
 * One card: image, date, title, excerpt, "Read More". Image, title and link
 * open the item's page (or the original article in a new tab when the item
 * has no text of its own); without either the card is plain text.
 *
 * @param int  $post_id Post ID.
 * @param bool $lazy    Lazy-load the image (false for the first row).
 * @return string
 */
function buckzy_news_card( $post_id, $lazy = true ) {
	$link    = buckzy_news_link( $post_id );
	$url     = $link['url'];
	$title   = get_the_title( $post_id );
	$excerpt = trim( wp_strip_all_tags( get_the_excerpt( $post_id ) ) );
	$image   = buckzy_blog_image(
		$post_id,
		'buckzy-blog-card',
		array(
			'loading' => $lazy ? 'lazy' : 'eager',
			'sizes'   => '(min-width: 1280px) 422px, (min-width: 768px) 50vw, 100vw',
		)
	);
	$attrs   = ' href="' . esc_url( $url ) . '"' . ( $link['external'] ? ' target="_blank" rel="noopener noreferrer"' : '' );
	$date    = '<p class="bz-blog-card__date bz-news-card__date">' . esc_html( get_the_date( '', $post_id ) ) . '</p>';

	$html = '<article class="bz-blog-card bz-news-card">';
	if ( '' !== $url ) {
		$html .= '<a class="bz-blog-media bz-blog-card__media"' . $attrs . ' tabindex="-1" aria-hidden="true">' . $image . '</a>'
			. '<h3 class="bz-blog-card__title"><a' . $attrs . '>' . esc_html( $title ) . '</a></h3>'
			. $date;
	} else {
		$html .= '<div class="bz-blog-media bz-blog-card__media">' . $image . '</div>'
			. '<h3 class="bz-blog-card__title">' . esc_html( $title ) . '</h3>'
			. $date;
	}
	if ( '' !== $excerpt ) {
		$html .= '<p class="bz-news-card__excerpt">' . esc_html( $excerpt ) . '</p>';
	}
	if ( '' !== $url ) {
		$html .= '<a class="bz-blog-more bz-news-card__more"' . $attrs . '>' . esc_html__( 'Read More', 'buckzy' )
			. '<span class="screen-reader-text">: ' . esc_html( $title ) . ( $link['external'] ? ' ' . esc_html__( '(opens in a new tab)', 'buckzy' ) : '' ) . '</span></a>';
	}
	return $html . '</article>';
}

/**
 * Items shown under an article ("Related News"): the next items in list
 * order after this one, wrapping around, never the item itself.
 *
 * @param int $post_id Post ID.
 * @param int $count   Number of items.
 * @return int[]
 */
function buckzy_news_related_ids( $post_id, $count = 3 ) {
	$all = get_posts(
		array(
			'post_type'      => BUCKZY_NEWS_POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC', 'ID' => 'DESC' ),
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	$all = array_map( 'intval', $all );
	$pos = array_search( (int) $post_id, $all, true );
	if ( false === $pos ) {
		return array_slice( $all, 0, $count );
	}
	$rotated = array_merge( array_slice( $all, $pos + 1 ), array_slice( $all, 0, $pos ) );
	return array_slice( $rotated, 0, $count );
}

/**
 * Numbered pagination: the Blog markup and styles, with a News label.
 *
 * @param WP_Query $query News query.
 * @return string
 */
function buckzy_news_pagination( $query ) {
	return str_replace(
		esc_attr__( 'Blog pages', 'buckzy' ),
		esc_attr__( 'News pages', 'buckzy' ),
		buckzy_blog_pagination( $query )
	);
}

/**
 * Seed items from inc/news-data.json.
 *
 * @return array<int,array<string,mixed>>
 */
function buckzy_news_seed_items() {
	$file = BUCKZY_DIR . '/inc/news-data.json';
	$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	return is_array( $data ) ? $data : array();
}

/**
 * Import one item's image into the Media Library.
 *
 * @param int    $post_id Item ID.
 * @param string $file    File name in assets/img/news/.
 * @param string $alt     Alt text from the source.
 * @param string $title   Attachment title.
 */
function buckzy_news_seed_image( $post_id, $file, $alt, $title ) {
	$source = get_theme_file_path( 'assets/img/news/' . $file );
	if ( '' === $file || ! file_exists( $source ) ) {
		return;
	}
	$upload = wp_upload_bits( 'news-' . basename( $source ), null, (string) file_get_contents( $source ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		return;
	}
	$type          = wp_check_filetype( $upload['file'] );
	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$upload['file'],
		$post_id
	);
	if ( $attachment_id && ! is_wp_error( $attachment_id ) ) {
		wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
		if ( '' !== $alt ) {
			update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );
		}
		set_post_thumbnail( $post_id, $attachment_id );
	}
}

/**
 * One-time seed of the 27 source items. Runs once, only when no News item
 * exists (any status), for a user who can upload files.
 *
 * @return string Outcome: done, skipped, created, failed.
 */
function buckzy_news_seed() {
	if ( get_option( BUCKZY_NEWS_SEEDED ) ) {
		return 'done';
	}
	$existing = get_posts(
		array(
			'post_type'        => BUCKZY_NEWS_POST_TYPE,
			'post_status'      => 'any',
			'posts_per_page'   => 1,
			'fields'           => 'ids',
			'no_found_rows'    => true,
			'suppress_filters' => true,
		)
	);
	if ( $existing ) {
		update_option( BUCKZY_NEWS_SEEDED, 'skipped-existing', false );
		return 'skipped';
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';

	$created = 0;
	foreach ( buckzy_news_seed_items() as $item ) {
		$post_id = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => BUCKZY_NEWS_POST_TYPE,
					'post_status'  => 'publish',
					'post_title'   => (string) $item['title'],
					'post_excerpt' => (string) $item['excerpt'],
					'post_content' => (string) ( $item['content'] ?? '' ),
					'post_date'    => ! empty( $item['date'] ) ? (string) $item['date'] : current_time( 'mysql' ),
					'menu_order'   => (int) $item['order'],
					'meta_input'   => array(
						BUCKZY_NEWS_URL_META     => esc_url_raw( (string) $item['url'] ),
						BUCKZY_NEWS_HEADING_META => (string) ( $item['heading'] ?? '' ),
					),
				)
			),
			true
		);
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}
		++$created;
		buckzy_news_seed_image( (int) $post_id, (string) $item['image'], (string) $item['alt'], (string) $item['title'] );
	}

	update_option( BUCKZY_NEWS_SEEDED, $created ? 'created' : 'failed', false );
	return $created ? 'created' : 'failed';
}

/**
 * Add article text, publication date and article heading to the items that
 * were imported before the item pages existed. Matches items by their
 * original URL and only fills items whose text is still empty, so nothing an
 * editor wrote is overwritten. Runs once.
 */
function buckzy_news_backfill_details() {
	if ( get_option( 'buckzy_news_details' ) ) {
		return;
	}
	$done = 0;
	foreach ( buckzy_news_seed_items() as $item ) {
		if ( empty( $item['content'] ) ) {
			continue;
		}
		$ids = get_posts(
			array(
				'post_type'        => BUCKZY_NEWS_POST_TYPE,
				'post_status'      => 'any',
				'posts_per_page'   => 1,
				'fields'           => 'ids',
				'no_found_rows'    => true,
				'suppress_filters' => true,
				'meta_key'         => BUCKZY_NEWS_URL_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'       => esc_url_raw( (string) $item['url'] ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		if ( ! $ids || '' !== trim( (string) get_post_field( 'post_content', $ids[0] ) ) ) {
			continue;
		}
		wp_update_post(
			wp_slash(
				array(
					'ID'            => (int) $ids[0],
					'post_content'  => (string) $item['content'],
					'post_date'     => (string) $item['date'],
					'post_date_gmt' => get_gmt_from_date( (string) $item['date'] ),
				)
			)
		);
		if ( '' !== (string) $item['heading'] ) {
			update_post_meta( (int) $ids[0], BUCKZY_NEWS_HEADING_META, (string) $item['heading'] );
		}
		++$done;
	}
	update_option( 'buckzy_news_details', 'filled:' . $done, false );
}

/**
 * Create the "In the News" page (slug "news", News page template) unless a
 * page with that slug or title already exists, which is never edited.
 */
function buckzy_news_create_page() {
	if ( get_option( 'buckzy_news_page' ) ) {
		return;
	}
	$statuses = array( 'publish', 'draft', 'pending', 'private', 'future' );
	foreach ( array( 'name' => BUCKZY_NEWS_SLUG, 'title' => __( 'In the News', 'buckzy' ) ) as $field => $value ) {
		$ids = get_posts( array( 'post_type' => 'page', 'post_status' => $statuses, $field => $value, 'fields' => 'ids', 'posts_per_page' => 1, 'no_found_rows' => true, 'suppress_filters' => true ) );
		if ( $ids ) {
			update_option( 'buckzy_news_page', 'kept-existing:' . (int) $ids[0], false );
			return;
		}
	}
	$content = '<!-- wp:heading {"className":"bz-news-intro__title"} -->' . "\n"
		. '<h2 class="wp-block-heading bz-news-intro__title">' . esc_html__( 'Innovation, Insights and Ideas Worth Sharing', 'buckzy' ) . '</h2>' . "\n"
		. '<!-- /wp:heading -->' . "\n\n"
		. '<!-- wp:paragraph -->' . "\n"
		. '<p>' . esc_html__( 'Learn more about what we\'ve been up to, what we\'re thinking about and how we\'re working to make real-time cross border payments available across the globe.', 'buckzy' ) . '</p>' . "\n"
		. '<!-- /wp:paragraph -->';
	$page_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_title'    => __( 'In the News', 'buckzy' ),
				'post_name'     => BUCKZY_NEWS_SLUG,
				'post_excerpt'  => __( 'Catch up on the latest news and updates on all that Buckzy is bringing to market.', 'buckzy' ),
				'post_content'  => $content,
				'post_author'   => get_current_user_id(),
				'page_template' => BUCKZY_NEWS_TEMPLATE,
				'meta_input'    => array( BUCKZY_NEWS_PAGE_META => (string) wp_get_theme( get_template() )->get( 'Version' ) ),
			)
		),
		true
	);
	update_option( 'buckzy_news_page', ( $page_id && ! is_wp_error( $page_id ) ) ? 'created:' . (int) $page_id : 'failed', false );
}

/**
 * Run the page + seed once, on the first admin load by a user who can upload.
 * Not added to any menu (the "Buckzy in the News" menu item has no agreed target).
 */
function buckzy_news_maybe_setup() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || ! current_user_can( 'upload_files' ) ) {
		return;
	}
	if ( ! get_option( 'buckzy_news_page' ) ) {
		buckzy_news_create_page();
	}
	if ( ! get_option( BUCKZY_NEWS_SEEDED ) ) {
		buckzy_news_seed();
	}
	buckzy_news_backfill_details();
}
add_action( 'admin_init', 'buckzy_news_maybe_setup', 36 );
