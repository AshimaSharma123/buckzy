<?php
/**
 * Theme setup, Blog part (run by inc/theme-setup.php on activation, and once
 * after a theme update on sites that were set up before this part existed).
 *
 * Same rules as the Products, Industry Solutions and About Us parts, which are
 * not changed. Two steps:
 * 1. Page: creates a published "Our Blogs" page (slug "blogs") and makes it
 *    the Posts page (Settings > Reading), so the blog listing (home.php) is
 *    shown there. Its excerpt is the hero subtitle and its content holds the
 *    CTA band and stats strip shown below the listing; its SEO title and
 *    description are filled in.
 * 2. Link: points the top-level "Blogs" item of the header menu at that page,
 *    but only when the header menu was created by this theme's setup and the
 *    item has no link yet.
 *
 * Safeguards (see docs/THEME-SETUP.md):
 * - A Posts page that is already set is kept (and linked) as it is.
 * - Never edits an existing page: an existing "Our Blogs" / "Blogs" page or
 *   slug "blogs" that is not the Posts page is reported, not changed.
 * - Sets the Posts page only when the site shows a static front page (the
 *   theme's Home); never changes the front page setting.
 * - Never edits a menu this setup did not create, or an item that already has
 *   a link. Only the one "Blogs" item can change.
 * - Runs at most once (saved record, marker on the created page, the runner's
 *   lock and administrator check).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Option recording the outcome of both steps. */
const BUCKZY_BLOG_SETUP_OPTION = 'buckzy_blog_setup';

/** Post meta that marks the page this setup created. */
const BUCKZY_BLOG_SETUP_META = '_buckzy_generated_blog';

/** Slug of the blog page. */
const BUCKZY_BLOG_SETUP_SLUG = 'blogs';

/** Page outcomes that give the menu step a page to link to. */
const BUCKZY_BLOG_SETUP_PAGE_READY = array( 'created', 'reused', 'done' );

/**
 * Setup record.
 *
 * @return array{page: string, page_id: int, link: string, version: string}
 */
function buckzy_blog_setup_record() {
	$record = get_option( BUCKZY_BLOG_SETUP_OPTION );
	$record = is_array( $record ) ? $record : array();
	return array(
		'page'    => isset( $record['page'] ) ? (string) $record['page'] : '',
		'page_id' => isset( $record['page_id'] ) ? (int) $record['page_id'] : 0,
		'link'    => isset( $record['link'] ) ? (string) $record['link'] : '',
		'version' => isset( $record['version'] ) ? (string) $record['version'] : '',
	);
}

/**
 * Save the record.
 *
 * @param array $changes Keys to update (page, page_id, link).
 */
function buckzy_blog_setup_record_set( $changes ) {
	$record            = array_merge( buckzy_blog_setup_record(), $changes );
	$record['version'] = (string) wp_get_theme( get_template() )->get( 'Version' );
	$record['time']    = time();
	update_option( BUCKZY_BLOG_SETUP_OPTION, $record, false );
}

/**
 * Whether both steps have reached their final result.
 *
 * @return bool
 */
function buckzy_blog_setup_complete() {
	$record = buckzy_blog_setup_record();
	if ( ! in_array( $record['page'], BUCKZY_BLOG_SETUP_PAGE_READY, true ) ) {
		return false;
	}
	return 'linked' === $record['link'] || 0 === strpos( $record['link'], 'kept-' );
}

/**
 * Page title (the listing H1, Figma "Our Blogs").
 *
 * @return string
 */
function buckzy_blog_setup_title() {
	return __( 'Our Blogs', 'buckzy' );
}

/**
 * Hero subtitle (page excerpt), from the Figma listing frame.
 *
 * @return string
 */
function buckzy_blog_setup_excerpt() {
	return __( 'Stay informed with expert insights, industry updates, and perspectives on the evolving world of payments.', 'buckzy' );
}

/**
 * Page content: CTA band ("Get Started", as in the Figma listing) and the
 * stats strip, as editable blocks.
 *
 * @return string|WP_Error
 */
function buckzy_blog_setup_content() {
	$stats = WP_Block_Patterns_Registry::get_instance()->get_registered( 'buckzy/stats-strip' );
	if ( ! $stats || '' === trim( (string) $stats['content'] ) ) {
		return new WP_Error( 'buckzy_blog_setup_missing_patterns', __( 'The Stats strip pattern is not registered.', 'buckzy' ) );
	}
	$cta = '<!-- wp:group {"className":"bz-cta","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group bz-cta"><!-- wp:heading {"textAlign":"center","className":"bz-cta__title"} -->' . "\n"
		. '<h2 class="wp-block-heading has-text-align-center bz-cta__title">' . esc_html__( 'Ready to Expand your Global Reach?', 'buckzy' ) . '</h2>' . "\n"
		. '<!-- /wp:heading -->' . "\n\n"
		. '<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->' . "\n"
		. '<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-bz-white"} -->' . "\n"
		. '<div class="wp-block-button is-style-bz-white"><a class="wp-block-button__link wp-element-button">' . esc_html__( 'Get Started', 'buckzy' ) . '</a></div>' . "\n"
		. '<!-- /wp:button --></div>' . "\n"
		. '<!-- /wp:buttons --></div>' . "\n"
		. '<!-- /wp:group -->';
	return $cta . "\n\n" . trim( $stats['content'] );
}

/**
 * Existing page with slug "blogs" or title "Our Blogs" / "Blogs", or 0.
 *
 * @return int
 */
function buckzy_blog_setup_existing_page() {
	$statuses = array( 'publish', 'draft', 'pending', 'private', 'future' );
	$checks   = array(
		array( 'name', BUCKZY_BLOG_SETUP_SLUG ),
		array( 'title', buckzy_blog_setup_title() ),
		array( 'title', __( 'Blogs', 'buckzy' ) ),
	);
	foreach ( $checks as $check ) {
		$ids = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => $statuses,
				$check[0]          => $check[1],
				'fields'           => 'ids',
				'posts_per_page'   => 1,
				'no_found_rows'    => true,
				'suppress_filters' => true,
			)
		);
		if ( $ids ) {
			return (int) $ids[0];
		}
	}
	return 0;
}

/**
 * Step 1: create (or keep) the blog page and make it the Posts page.
 *
 * @return string Outcome: done, created, reused, kept-conflict, kept-front, missing-patterns, failed.
 */
function buckzy_blog_setup_page_run() {
	$record = buckzy_blog_setup_record();
	if ( $record['page_id'] && 'publish' === get_post_status( $record['page_id'] ) && (int) get_option( 'page_for_posts' ) === $record['page_id'] ) {
		return 'done';
	}

	// 1. A Posts page is already chosen: keep it.
	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page && 'publish' === get_post_status( $posts_page ) ) {
		buckzy_blog_setup_record_set( array( 'page' => 'reused', 'page_id' => $posts_page ) );
		buckzy_setup_message(
			'skipped',
			sprintf(
				/* translators: %s: page title. */
				__( 'Blog page: "%s" is already the Posts page. It was kept unchanged and now shows the blog listing.', 'buckzy' ),
				esc_html( get_the_title( $posts_page ) )
			)
		);
		return 'reused';
	}

	// 2. The listing needs a static front page (the theme's Home).
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		buckzy_blog_setup_record_set( array( 'page' => 'kept-front', 'page_id' => 0 ) );
		buckzy_setup_message( 'skipped', esc_html__( 'Blog page: the site shows its latest posts on the front page, so no Posts page was set. Choose a static homepage and a Posts page in Settings → Reading.', 'buckzy' ) );
		return 'kept-front';
	}

	// 3. A page with the same name or slug exists: never edit it.
	$existing = buckzy_blog_setup_existing_page();
	if ( $existing ) {
		buckzy_blog_setup_record_set( array( 'page' => 'kept-conflict', 'page_id' => 0 ) );
		buckzy_setup_message(
			'skipped',
			sprintf(
				/* translators: 1: page title, 2: Reading settings link. */
				__( 'Blog page: a page "%1$s" already exists, so it was left unchanged and nothing was created. To use it for the blog, publish it and choose it as the Posts page in <a href="%2$s">Settings → Reading</a>.', 'buckzy' ),
				esc_html( get_the_title( $existing ) ),
				esc_url( admin_url( 'options-reading.php' ) )
			)
		);
		return 'kept-conflict';
	}

	$content = buckzy_blog_setup_content();
	if ( is_wp_error( $content ) ) {
		buckzy_blog_setup_record_set( array( 'page' => 'missing-patterns', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Blog page could not be created.', 'buckzy' ) . ' ' . esc_html( $content->get_error_message() ) );
		return 'missing-patterns';
	}

	$meta     = array( BUCKZY_BLOG_SETUP_META => (string) wp_get_theme( get_template() )->get( 'Version' ) );
	$defaults = function_exists( 'buckzy_setup_seo_defaults' ) ? buckzy_setup_seo_defaults() : array();
	if ( ! empty( $defaults['blog'] ) && function_exists( 'buckzy_seo_enabled' ) && buckzy_seo_enabled() ) {
		$meta[ BUCKZY_SEO_TITLE_META ]       = buckzy_seo_clean( $defaults['blog']['title'] );
		$meta[ BUCKZY_SEO_DESCRIPTION_META ] = buckzy_seo_clean( $defaults['blog']['description'] );
	}

	$page_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => buckzy_blog_setup_title(),
				'post_name'    => BUCKZY_BLOG_SETUP_SLUG,
				'post_excerpt' => buckzy_blog_setup_excerpt(),
				'post_content' => $content,
				'post_author'  => get_current_user_id(),
				'meta_input'   => $meta,
			)
		),
		true
	);
	if ( is_wp_error( $page_id ) || ! $page_id ) {
		buckzy_blog_setup_record_set( array( 'page' => 'failed', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Blog page could not be created.', 'buckzy' ) . ( is_wp_error( $page_id ) ? ' ' . esc_html( $page_id->get_error_message() ) : '' ) );
		return 'failed';
	}

	update_option( 'page_for_posts', (int) $page_id );
	buckzy_blog_setup_record_set( array( 'page' => 'created', 'page_id' => (int) $page_id ) );
	buckzy_setup_message(
		'created',
		sprintf(
			/* translators: 1: view link, 2: edit link. */
			__( 'Blog page "Our Blogs" created and set as the Posts page; published posts now appear there automatically. <a href="%1$s">View it</a> or <a href="%2$s">edit its subtitle, CTA and stats</a>.', 'buckzy' ),
			esc_url( get_permalink( $page_id ) ),
			esc_url( get_edit_post_link( $page_id, 'raw' ) )
		)
	);
	return 'created';
}

/**
 * Step 2: link the header menu's "Blogs" item to the page.
 *
 * @return string Outcome: linked, kept-*, no-page, failed.
 */
function buckzy_blog_setup_link_run() {
	$record = buckzy_blog_setup_record();
	if ( 'linked' === $record['link'] ) {
		return 'linked';
	}
	$page_id = $record['page_id'];
	if ( ! in_array( $record['page'], BUCKZY_BLOG_SETUP_PAGE_READY, true ) || ! $page_id || 'publish' !== get_post_status( $page_id ) ) {
		return 'no-page';
	}

	$kept = static function ( $outcome, $message ) {
		buckzy_blog_setup_record_set( array( 'link' => $outcome ) );
		buckzy_setup_message( 'skipped', $message );
		return $outcome;
	};

	$locations = get_nav_menu_locations();
	$menu_id   = ! empty( $locations['primary'] ) ? (int) $locations['primary'] : 0;
	if ( ! $menu_id || ! wp_get_nav_menu_object( $menu_id ) ) {
		return $kept( 'kept-no-menu', esc_html__( 'Blogs link: the header menu location has no menu, so nothing was linked. Add the blog page to your header menu in Appearance → Menus.', 'buckzy' ) );
	}
	if ( 'primary' !== get_term_meta( $menu_id, BUCKZY_SETUP_MENU_META, true ) ) {
		return $kept( 'kept-manual-menu', esc_html__( 'Blogs link: the header menu was not created by the theme setup, so it was left unchanged. Point its "Blogs" item at the blog page in Appearance → Menus if needed.', 'buckzy' ) );
	}

	$label = __( 'Blogs', 'buckzy' );
	$item  = null;
	foreach ( (array) wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'publish' ) ) as $candidate ) {
		if ( 0 === (int) $candidate->menu_item_parent && $label === $candidate->title ) {
			$item = $candidate;
			break;
		}
	}
	if ( ! $item ) {
		return $kept( 'kept-no-item', esc_html__( 'Blogs link: the header menu has no top-level "Blogs" item, so nothing was changed.', 'buckzy' ) );
	}
	if ( 'custom' !== $item->type || '' !== trim( (string) $item->url ) ) {
		return $kept( 'kept-item-linked', esc_html__( 'Blogs link: the "Blogs" menu item already has a link, so it was left unchanged.', 'buckzy' ) );
	}

	$position = (int) get_post_field( 'menu_order', $item->ID, 'raw' );
	$result   = wp_update_nav_menu_item(
		$menu_id,
		$item->ID,
		array(
			'menu-item-object-id'   => $page_id,
			'menu-item-object'      => 'page',
			'menu-item-type'        => 'post_type',
			'menu-item-title'       => $item->title,
			'menu-item-url'         => '',
			'menu-item-position'    => $position,
			'menu-item-parent-id'   => 0,
			'menu-item-classes'     => implode( ' ', array_filter( (array) $item->classes ) ),
			'menu-item-target'      => $item->target,
			'menu-item-xfn'         => $item->xfn,
			'menu-item-attr-title'  => $item->attr_title,
			'menu-item-description' => $item->description,
			'menu-item-status'      => 'publish',
		)
	);
	if ( is_wp_error( $result ) ) {
		buckzy_setup_message( 'error', esc_html__( 'Blogs link: the menu item could not be updated.', 'buckzy' ) . ' ' . esc_html( $result->get_error_message() ) );
		return 'failed';
	}
	if ( (int) get_post_field( 'menu_order', $item->ID, 'raw' ) !== $position ) {
		wp_update_post(
			array(
				'ID'         => $item->ID,
				'menu_order' => $position,
			)
		);
	}

	buckzy_blog_setup_record_set( array( 'link' => 'linked' ) );
	buckzy_setup_message( 'created', esc_html__( 'Header menu: "Blogs" now links to the blog page. The other items are unchanged.', 'buckzy' ) );
	return 'linked';
}

/**
 * Run the Blog part once after a theme update, on the next admin screen an
 * administrator opens (same rules as the About Us part).
 */
function buckzy_blog_setup_run_after_update() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( get_option( BUCKZY_SETUP_PENDING ) || buckzy_blog_setup_complete() ) {
		return;
	}
	$record  = buckzy_blog_setup_record();
	$version = (string) wp_get_theme( get_template() )->get( 'Version' );
	if ( '' !== $record['page'] && $record['version'] === $version ) {
		return;
	}

	$lock = get_option( BUCKZY_SETUP_LOCK );
	if ( $lock && ( time() - (int) $lock ) > MINUTE_IN_SECONDS ) {
		delete_option( BUCKZY_SETUP_LOCK );
	}
	if ( ! add_option( BUCKZY_SETUP_LOCK, time(), '', false ) ) {
		return;
	}

	$GLOBALS['buckzy_setup_messages'] = array();
	try {
		foreach ( array( 'buckzy_blog_setup_page_run', 'buckzy_blog_setup_link_run' ) as $part ) {
			try {
				call_user_func( $part );
			} catch ( Throwable $e ) {
				buckzy_setup_message( 'error', esc_html( $part . ': ' . $e->getMessage() ) );
			}
		}
	} finally {
		delete_option( BUCKZY_SETUP_LOCK );
	}

	buckzy_blog_setup_record_set( array() );

	if ( $GLOBALS['buckzy_setup_messages'] ) {
		$key      = BUCKZY_SETUP_NOTICE . '_' . get_current_user_id();
		$previous = get_transient( $key );
		$messages = array_merge( is_array( $previous ) ? $previous : array(), $GLOBALS['buckzy_setup_messages'] );
		set_transient( $key, $messages, 10 * MINUTE_IN_SECONDS );
	}
}
// Priority 24: after the About Us (22) and SEO (23) parts.
add_action( 'admin_init', 'buckzy_blog_setup_run_after_update', 24 );
