<?php
/**
 * Theme setup, Industry Solutions page part (run by inc/theme-setup.php on
 * activation, and once after a theme update on sites that were set up before
 * this part existed).
 *
 * Same rules as the Products part (inc/product-setup.php), which is not
 * changed. Two steps:
 * 1. Page: creates a published "Industry Solutions" page (slug "industries")
 *    with the "Industry Solutions page" template, filled with the Industry
 *    patterns in the Figma order (the "Industry Solutions page: overview"
 *    pattern, expanded into blocks so every section is editable).
 * 2. Link: points the top-level "Industries" item of the header menu at that
 *    page, but only when the header menu was created by this theme's setup and
 *    the item has no link yet.
 *
 * Safeguards (see docs/THEME-SETUP.md):
 * - Never edits an existing page or its content. An existing published page
 *   called "Industry Solutions" (or slug "industries") that already uses the
 *   Industry template is reused as it is; any other is reported, not changed.
 * - Never edits a menu that this setup did not create, or a menu item that
 *   already has a link. Only the one "Industries" item can change.
 * - Runs at most once: a saved record and a marker on the created page prevent
 *   duplicates (the runner adds a lock and the administrator check).
 * - Creates nothing if any Industry pattern is missing.
 * - Creates no individual industry pages, dropdown items, footer links or URLs.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Option recording the outcome of both steps. */
const BUCKZY_INDUSTRY_SETUP_OPTION = 'buckzy_industry_setup';

/** Post meta that marks the page this setup created. */
const BUCKZY_INDUSTRY_SETUP_META = '_buckzy_generated_industries';

/** Template file the Industry Solutions page uses. */
const BUCKZY_INDUSTRY_SETUP_TEMPLATE = 'templates/template-industry.php';

/** Slug of the Industry Solutions page. */
const BUCKZY_INDUSTRY_SETUP_SLUG = 'industries';

/** Page outcomes that give the menu step a page to link to. */
const BUCKZY_INDUSTRY_SETUP_PAGE_READY = array( 'created', 'reused', 'done' );

/**
 * Setup record.
 *
 * @return array{page: string, page_id: int, link: string, version: string}
 */
function buckzy_industry_setup_record() {
	$record = get_option( BUCKZY_INDUSTRY_SETUP_OPTION );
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
function buckzy_industry_setup_record_set( $changes ) {
	$record            = array_merge( buckzy_industry_setup_record(), $changes );
	$record['version'] = (string) wp_get_theme( get_template() )->get( 'Version' );
	$record['time']    = time();
	update_option( BUCKZY_INDUSTRY_SETUP_OPTION, $record, false );
}

/**
 * Whether both steps have reached their final result.
 *
 * @return bool
 */
function buckzy_industry_setup_complete() {
	$record = buckzy_industry_setup_record();
	if ( ! in_array( $record['page'], BUCKZY_INDUSTRY_SETUP_PAGE_READY, true ) ) {
		return false;
	}
	// Linked, or deliberately left alone (a menu or item this setup must not change).
	return 'linked' === $record['link'] || 0 === strpos( $record['link'], 'kept-' );
}

/**
 * Page title (also used to find an existing page).
 *
 * @return string
 */
function buckzy_industry_setup_title() {
	return __( 'Industry Solutions', 'buckzy' );
}

/**
 * Pattern slugs referenced by the overview pattern, in page order.
 *
 * @return string[]
 */
function buckzy_industry_setup_patterns() {
	return array(
		'buckzy/industry-hero',
		'buckzy/industry-banks',
		'buckzy/industry-marketplaces',
		'buckzy/industry-gig',
		'buckzy/industry-corporates',
		'buckzy/industry-fintechs',
		'buckzy/industry-crypto',
		'buckzy/industry-trade',
		'buckzy/industry-remittances',
		'buckzy/industry-students',
		'buckzy/industry-why',
		'buckzy/stats-strip',
	);
}

/**
 * Build the page content: the overview pattern with each referenced section
 * pattern expanded into its blocks, so every section is editable.
 *
 * @return string|WP_Error Block markup, or an error naming the missing patterns.
 */
function buckzy_industry_setup_content() {
	$registry = WP_Block_Patterns_Registry::get_instance();
	$missing  = array();

	foreach ( array_merge( array( 'buckzy/industry-overview' ), buckzy_industry_setup_patterns() ) as $slug ) {
		$pattern = $registry->get_registered( $slug );
		if ( ! $pattern || '' === trim( (string) $pattern['content'] ) ) {
			$missing[] = $slug;
		}
	}
	if ( $missing ) {
		return new WP_Error(
			'buckzy_industry_setup_missing_patterns',
			sprintf(
				/* translators: %s: comma-separated pattern names. */
				__( 'These Industry Solutions patterns are not registered: %s', 'buckzy' ),
				implode( ', ', $missing )
			)
		);
	}

	$overview = $registry->get_registered( 'buckzy/industry-overview' );
	return preg_replace_callback(
		'/<!-- wp:pattern \{"slug":"([^"]+)"\} \/-->/',
		static function ( $match ) use ( $registry ) {
			$pattern = $registry->get_registered( $match[1] );
			return $pattern ? trim( $pattern['content'] ) : $match[0];
		},
		trim( $overview['content'] )
	);
}

/**
 * ID of a page this setup created earlier (any status except trash), or 0.
 *
 * @return int
 */
function buckzy_industry_setup_generated_page() {
	$ids = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'meta_key'         => BUCKZY_INDUSTRY_SETUP_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'fields'           => 'ids',
			'posts_per_page'   => 1,
			'no_found_rows'    => true,
			'suppress_filters' => true,
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * ID of an existing page with slug "industries" or title "Industry Solutions",
 * or 0. Trashed pages are ignored.
 *
 * @return int
 */
function buckzy_industry_setup_existing_page() {
	$statuses = array( 'publish', 'draft', 'pending', 'private', 'future' );

	foreach ( array( 'name' => BUCKZY_INDUSTRY_SETUP_SLUG, 'title' => buckzy_industry_setup_title() ) as $field => $value ) {
		$ids = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => $statuses,
				$field             => $value,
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
 * Step 1: create or reuse the Industry Solutions page (called by buckzy_setup_run()).
 *
 * @return string Outcome: done, created, reused, kept-conflict, missing-patterns, failed.
 */
function buckzy_industry_setup_page_run() {
	// 1. Already done and the page still exists.
	$record = buckzy_industry_setup_record();
	if ( $record['page_id'] && get_post( $record['page_id'] ) && 'trash' !== get_post_status( $record['page_id'] ) ) {
		return 'done';
	}
	$generated = buckzy_industry_setup_generated_page();
	if ( $generated ) {
		buckzy_industry_setup_record_set( array( 'page' => 'done', 'page_id' => $generated ) );
		return 'done';
	}

	// 2. An "Industry Solutions" or "industries" page exists: never edit it. Reuse
	//    it only when it is a published page that already uses the Industry template.
	$existing = buckzy_industry_setup_existing_page();
	if ( $existing ) {
		$template = get_page_template_slug( $existing );
		if ( 'publish' === get_post_status( $existing ) && BUCKZY_INDUSTRY_SETUP_TEMPLATE === $template ) {
			buckzy_industry_setup_record_set( array( 'page' => 'reused', 'page_id' => $existing ) );
			buckzy_setup_message(
				'skipped',
				sprintf(
					/* translators: %s: page title. */
					__( 'Industry Solutions page: the existing page "%s" already uses the Industry Solutions page template. It was kept unchanged and is used as the menu destination.', 'buckzy' ),
					esc_html( get_the_title( $existing ) )
				)
			);
			return 'reused';
		}

		buckzy_industry_setup_record_set( array( 'page' => 'kept-conflict', 'page_id' => 0 ) );
		buckzy_setup_message(
			'skipped',
			sprintf(
				/* translators: 1: page title, 2: page status, 3: edit link. */
				__( 'Industry Solutions page: an existing page "%1$s" (status: %2$s) does not use the Industry Solutions page template, so it was left unchanged and no page was created or linked. To use it, set Template to "Industry Solutions page", add the "Industry Solutions page: overview" pattern in the <a href="%3$s">editor</a>, publish it, then re-activate the theme.', 'buckzy' ),
				esc_html( get_the_title( $existing ) ),
				esc_html( get_post_status( $existing ) ),
				esc_url( get_edit_post_link( $existing, 'raw' ) )
			)
		);
		return 'kept-conflict';
	}

	// 3. Every pattern must be available, or nothing is created.
	$content = buckzy_industry_setup_content();
	if ( is_wp_error( $content ) ) {
		buckzy_industry_setup_record_set( array( 'page' => 'missing-patterns', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Industry Solutions page could not be created.', 'buckzy' ) . ' ' . esc_html( $content->get_error_message() ) );
		return 'missing-patterns';
	}

	// 4. Create the page. Content is theme markup, so slashes are added for wp_insert_post().
	$page_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_title'    => buckzy_industry_setup_title(),
				'post_name'     => BUCKZY_INDUSTRY_SETUP_SLUG,
				'post_content'  => $content,
				'post_author'   => get_current_user_id(),
				'page_template' => BUCKZY_INDUSTRY_SETUP_TEMPLATE,
				'meta_input'    => array( BUCKZY_INDUSTRY_SETUP_META => (string) wp_get_theme( get_template() )->get( 'Version' ) ),
			)
		),
		true
	);
	if ( is_wp_error( $page_id ) || ! $page_id ) {
		buckzy_industry_setup_record_set( array( 'page' => 'failed', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Industry Solutions page could not be created.', 'buckzy' ) . ( is_wp_error( $page_id ) ? ' ' . esc_html( $page_id->get_error_message() ) : '' ) );
		return 'failed';
	}

	buckzy_industry_setup_record_set( array( 'page' => 'created', 'page_id' => (int) $page_id ) );
	buckzy_setup_message(
		'created',
		sprintf(
			/* translators: 1: view link, 2: edit link. */
			__( 'Industry Solutions page created with the Industry Solutions page template and its sections. <a href="%1$s">View it</a> or <a href="%2$s">edit it</a>.', 'buckzy' ),
			esc_url( get_permalink( $page_id ) ),
			esc_url( get_edit_post_link( $page_id, 'raw' ) )
		)
	);
	return 'created';
}

/**
 * Step 2: link the header menu's "Industries" item to the page (called by
 * buckzy_setup_run() after the menus part, so a freshly created menu exists).
 *
 * @return string Outcome: linked, kept-*, no-page, failed.
 */
function buckzy_industry_setup_link_run() {
	$record = buckzy_industry_setup_record();
	if ( 'linked' === $record['link'] ) {
		return 'linked';
	}

	$page_id = $record['page_id'];
	if ( ! in_array( $record['page'], BUCKZY_INDUSTRY_SETUP_PAGE_READY, true ) || ! $page_id || 'publish' !== get_post_status( $page_id ) ) {
		return 'no-page';
	}

	$kept = static function ( $outcome, $message ) {
		buckzy_industry_setup_record_set( array( 'link' => $outcome ) );
		buckzy_setup_message( 'skipped', $message );
		return $outcome;
	};

	// Only the header menu that this theme's setup created.
	$locations = get_nav_menu_locations();
	$menu_id   = ! empty( $locations['primary'] ) ? (int) $locations['primary'] : 0;
	if ( ! $menu_id || ! wp_get_nav_menu_object( $menu_id ) ) {
		return $kept( 'kept-no-menu', esc_html__( 'Industries link: the header menu location has no menu, so nothing was linked. Add the Industry Solutions page to your header menu in Appearance → Menus.', 'buckzy' ) );
	}
	if ( 'primary' !== get_term_meta( $menu_id, BUCKZY_SETUP_MENU_META, true ) ) {
		return $kept( 'kept-manual-menu', esc_html__( 'Industries link: the header menu was not created by the theme setup, so it was left unchanged. Add the Industry Solutions page to it in Appearance → Menus if needed.', 'buckzy' ) );
	}

	// The top-level "Industries" item, as created by the setup (custom, no URL).
	$label = __( 'Industries', 'buckzy' );
	$item  = null;
	foreach ( (array) wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'publish' ) ) as $candidate ) {
		if ( 0 === (int) $candidate->menu_item_parent && $label === $candidate->title ) {
			$item = $candidate;
			break;
		}
	}
	if ( ! $item ) {
		return $kept( 'kept-no-item', esc_html__( 'Industries link: the header menu has no top-level "Industries" item, so nothing was changed.', 'buckzy' ) );
	}
	if ( 'custom' !== $item->type || '' !== trim( (string) $item->url ) ) {
		return $kept( 'kept-item-linked', esc_html__( 'Industries link: the "Industries" menu item already has a link, so it was left unchanged.', 'buckzy' ) );
	}

	// Change only this item: same ID, label, position, parent and settings.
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
		buckzy_setup_message( 'error', esc_html__( 'Industries link: the menu item could not be updated.', 'buckzy' ) . ' ' . esc_html( $result->get_error_message() ) );
		return 'failed';
	}
	// wp_update_nav_menu_item() can move an item when the position is not kept; restore it.
	if ( (int) get_post_field( 'menu_order', $item->ID, 'raw' ) !== $position ) {
		wp_update_post(
			array(
				'ID'         => $item->ID,
				'menu_order' => $position,
			)
		);
	}

	buckzy_industry_setup_record_set( array( 'link' => 'linked' ) );
	buckzy_setup_message( 'created', esc_html__( 'Header menu: "Industries" now links to the Industry Solutions page. The other items are unchanged.', 'buckzy' ) );
	return 'linked';
}

/**
 * Run the Industry part once after a theme update, on the next admin screen an
 * administrator opens, for sites whose setup ran before this part existed.
 *
 * Runs only the two Industry steps (never the homepage, Products, menus or
 * widgets), and only when they have not completed. After an incomplete attempt
 * it waits for the next theme version (or a re-activation) instead of retrying
 * on every screen.
 */
function buckzy_industry_setup_run_after_update() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	// The full setup is still pending: it includes this part.
	if ( get_option( BUCKZY_SETUP_PENDING ) ) {
		return;
	}
	if ( buckzy_industry_setup_complete() ) {
		return;
	}
	$record  = buckzy_industry_setup_record();
	$version = (string) wp_get_theme( get_template() )->get( 'Version' );
	if ( '' !== $record['page'] && $record['version'] === $version ) {
		return;
	}

	// Same lock as the full setup.
	$lock = get_option( BUCKZY_SETUP_LOCK );
	if ( $lock && ( time() - (int) $lock ) > MINUTE_IN_SECONDS ) {
		delete_option( BUCKZY_SETUP_LOCK );
	}
	if ( ! add_option( BUCKZY_SETUP_LOCK, time(), '', false ) ) {
		return;
	}

	$GLOBALS['buckzy_setup_messages'] = array();
	try {
		foreach ( array( 'buckzy_industry_setup_page_run', 'buckzy_industry_setup_link_run' ) as $part ) {
			try {
				call_user_func( $part );
			} catch ( Throwable $e ) {
				buckzy_setup_message( 'error', esc_html( $part . ': ' . $e->getMessage() ) );
			}
		}
	} finally {
		delete_option( BUCKZY_SETUP_LOCK );
	}

	// Record the attempt for this version even when nothing changed.
	buckzy_industry_setup_record_set( array() );

	if ( $GLOBALS['buckzy_setup_messages'] ) {
		$key      = BUCKZY_SETUP_NOTICE . '_' . get_current_user_id();
		$previous = get_transient( $key );
		// Keep a notice from the Products part that ran on the same screen.
		$messages = array_merge( is_array( $previous ) ? $previous : array(), $GLOBALS['buckzy_setup_messages'] );
		set_transient( $key, $messages, 10 * MINUTE_IN_SECONDS );
	}
}
// Priority 21: after a pending full setup (10) and the Products part (20).
add_action( 'admin_init', 'buckzy_industry_setup_run_after_update', 21 );
