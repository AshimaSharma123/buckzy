<?php
/**
 * Theme setup, Contact Us part (run by inc/theme-setup.php on activation, and
 * once after a theme update on sites that were set up before it existed).
 *
 * Same rules as the About Us and Blog parts, which are not changed:
 * 1. Page: creates a published "Contact Us" page (slug "contact-us") with the
 *    "Contact Us page" template, filled with the Contact Us patterns
 *    (expanded into editable blocks) and its SEO title and description.
 * 2. Links: points the header button "Contact" (Header buttons menu) and the
 *    footer item "Contact Us" (Resources menu) at the page, but only in menus
 *    this theme's setup created, and only items that have no link yet.
 *
 * Safeguards: never edits an existing page (an existing "Contact Us" /
 * "contact-us" page that already uses the template is reused; any other is
 * reported); never edits a menu this setup did not create or an item that
 * already has a link; runs at most once (record, page marker, the runner's
 * lock and administrator check); creates nothing if a pattern is missing.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BUCKZY_CONTACT_SETUP_OPTION   = 'buckzy_contact_setup';
const BUCKZY_CONTACT_SETUP_META     = '_buckzy_generated_contact';
const BUCKZY_CONTACT_SETUP_TEMPLATE = 'templates/template-contact.php';
const BUCKZY_CONTACT_SETUP_SLUG     = 'contact-us';
const BUCKZY_CONTACT_SETUP_READY    = array( 'created', 'reused', 'done' );

/**
 * Setup record.
 *
 * @return array{page: string, page_id: int, link: string, version: string}
 */
function buckzy_contact_setup_record() {
	$record = get_option( BUCKZY_CONTACT_SETUP_OPTION );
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
 * @param array $changes Keys to update.
 */
function buckzy_contact_setup_record_set( $changes ) {
	$record            = array_merge( buckzy_contact_setup_record(), $changes );
	$record['version'] = (string) wp_get_theme( get_template() )->get( 'Version' );
	$record['time']    = time();
	update_option( BUCKZY_CONTACT_SETUP_OPTION, $record, false );
}

/**
 * Whether both steps reached their final result.
 *
 * @return bool
 */
function buckzy_contact_setup_complete() {
	$record = buckzy_contact_setup_record();
	return in_array( $record['page'], BUCKZY_CONTACT_SETUP_READY, true ) && '' !== $record['link'];
}

/**
 * Page content: the overview pattern with each section pattern expanded.
 *
 * @return string|WP_Error
 */
function buckzy_contact_setup_content() {
	$registry = WP_Block_Patterns_Registry::get_instance();
	foreach ( array( 'buckzy/contact-overview', 'buckzy/contact-hero', 'buckzy/stats-strip' ) as $slug ) {
		$pattern = $registry->get_registered( $slug );
		if ( ! $pattern || '' === trim( (string) $pattern['content'] ) ) {
			/* translators: %s: pattern name. */
			return new WP_Error( 'buckzy_contact_setup_missing', sprintf( __( 'The pattern %s is not registered.', 'buckzy' ), $slug ) );
		}
	}
	return preg_replace_callback(
		'/<!-- wp:pattern \{"slug":"([^"]+)"\} \/-->/',
		static function ( $match ) use ( $registry ) {
			$pattern = $registry->get_registered( $match[1] );
			return $pattern ? trim( $pattern['content'] ) : $match[0];
		},
		trim( $registry->get_registered( 'buckzy/contact-overview' )['content'] )
	);
}

/**
 * Step 1: create or reuse the Contact Us page.
 *
 * @return string Outcome.
 */
function buckzy_contact_setup_page_run() {
	$record = buckzy_contact_setup_record();
	if ( $record['page_id'] && get_post( $record['page_id'] ) && 'trash' !== get_post_status( $record['page_id'] ) ) {
		return 'done';
	}

	$statuses = array( 'publish', 'draft', 'pending', 'private', 'future' );
	$existing = 0;
	foreach ( array( 'name' => BUCKZY_CONTACT_SETUP_SLUG, 'title' => __( 'Contact Us', 'buckzy' ) ) as $field => $value ) {
		$ids = get_posts( array( 'post_type' => 'page', 'post_status' => $statuses, $field => $value, 'fields' => 'ids', 'posts_per_page' => 1, 'no_found_rows' => true, 'suppress_filters' => true ) );
		if ( $ids ) {
			$existing = (int) $ids[0];
			break;
		}
	}
	if ( $existing ) {
		if ( 'publish' === get_post_status( $existing ) && BUCKZY_CONTACT_SETUP_TEMPLATE === get_page_template_slug( $existing ) ) {
			buckzy_contact_setup_record_set( array( 'page' => 'reused', 'page_id' => $existing ) );
			buckzy_setup_message( 'skipped', esc_html__( 'Contact Us page: the existing page already uses the Contact Us page template and was kept unchanged.', 'buckzy' ) );
			return 'reused';
		}
		buckzy_contact_setup_record_set( array( 'page' => 'kept-conflict', 'page_id' => 0 ) );
		buckzy_setup_message(
			'skipped',
			sprintf(
				/* translators: 1: page title, 2: edit link. */
				__( 'Contact Us page: an existing page "%1$s" does not use the Contact Us page template, so it was left unchanged and nothing was created. To use it, set Template to "Contact Us page", add the "Contact Us page: overview" pattern in the <a href="%2$s">editor</a>, publish it and re-activate the theme.', 'buckzy' ),
				esc_html( get_the_title( $existing ) ),
				esc_url( get_edit_post_link( $existing, 'raw' ) )
			)
		);
		return 'kept-conflict';
	}

	$content = buckzy_contact_setup_content();
	if ( is_wp_error( $content ) ) {
		buckzy_contact_setup_record_set( array( 'page' => 'missing-patterns', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Contact Us page could not be created.', 'buckzy' ) . ' ' . esc_html( $content->get_error_message() ) );
		return 'missing-patterns';
	}

	$meta     = array( BUCKZY_CONTACT_SETUP_META => (string) wp_get_theme( get_template() )->get( 'Version' ) );
	$defaults = function_exists( 'buckzy_setup_seo_defaults' ) ? buckzy_setup_seo_defaults() : array();
	if ( ! empty( $defaults['contact'] ) && function_exists( 'buckzy_seo_enabled' ) && buckzy_seo_enabled() ) {
		$meta[ BUCKZY_SEO_TITLE_META ]       = buckzy_seo_clean( $defaults['contact']['title'] );
		$meta[ BUCKZY_SEO_DESCRIPTION_META ] = buckzy_seo_clean( $defaults['contact']['description'] );
	}

	$page_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_title'    => __( 'Contact Us', 'buckzy' ),
				'post_name'     => BUCKZY_CONTACT_SETUP_SLUG,
				'post_content'  => $content,
				'post_author'   => get_current_user_id(),
				'page_template' => BUCKZY_CONTACT_SETUP_TEMPLATE,
				'meta_input'    => $meta,
			)
		),
		true
	);
	if ( is_wp_error( $page_id ) || ! $page_id ) {
		buckzy_contact_setup_record_set( array( 'page' => 'failed', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Contact Us page could not be created.', 'buckzy' ) );
		return 'failed';
	}

	buckzy_contact_setup_record_set( array( 'page' => 'created', 'page_id' => (int) $page_id ) );
	buckzy_setup_message(
		'created',
		sprintf(
			/* translators: 1: view link, 2: settings link. */
			__( 'Contact Us page created. <a href="%1$s">View it</a>. Choose who receives the messages in <a href="%2$s">Settings → Contact form</a> (default: the site\'s admin email).', 'buckzy' ),
			esc_url( get_permalink( $page_id ) ),
			esc_url( admin_url( 'options-general.php?page=buckzy-contact' ) )
		)
	);
	return 'created';
}

/**
 * Point one unlinked custom item of a theme-created menu at a page.
 *
 * @param string $location Menu location.
 * @param string $label    Top-level item label.
 * @param int    $page_id  Page ID.
 * @return string linked, kept-no-menu, kept-manual-menu, kept-no-item, kept-item-linked, failed.
 */
function buckzy_contact_setup_link_item( $location, $label, $page_id ) {
	$locations = get_nav_menu_locations();
	$menu_id   = ! empty( $locations[ $location ] ) ? (int) $locations[ $location ] : 0;
	if ( ! $menu_id || ! wp_get_nav_menu_object( $menu_id ) ) {
		return 'kept-no-menu';
	}
	if ( $location !== get_term_meta( $menu_id, BUCKZY_SETUP_MENU_META, true ) ) {
		return 'kept-manual-menu';
	}
	$item = null;
	foreach ( (array) wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'publish' ) ) as $candidate ) {
		if ( 0 === (int) $candidate->menu_item_parent && $label === $candidate->title ) {
			$item = $candidate;
			break;
		}
	}
	if ( ! $item ) {
		return 'kept-no-item';
	}
	if ( 'custom' !== $item->type || '' !== trim( (string) $item->url ) ) {
		return 'kept-item-linked';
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
		return 'failed';
	}
	if ( (int) get_post_field( 'menu_order', $item->ID, 'raw' ) !== $position ) {
		wp_update_post( array( 'ID' => $item->ID, 'menu_order' => $position ) );
	}
	return 'linked';
}

/**
 * Step 2: link the header "Contact" button and the footer "Contact Us" item.
 *
 * @return string Outcomes, e.g. "header:linked,footer:kept-manual-menu".
 */
function buckzy_contact_setup_link_run() {
	$record = buckzy_contact_setup_record();
	if ( '' !== $record['link'] ) {
		return $record['link'];
	}
	if ( ! in_array( $record['page'], BUCKZY_CONTACT_SETUP_READY, true ) || 'publish' !== get_post_status( $record['page_id'] ) ) {
		return 'no-page';
	}
	$header  = buckzy_contact_setup_link_item( 'header-actions', __( 'Contact', 'buckzy' ), $record['page_id'] );
	$footer  = buckzy_contact_setup_link_item( 'footer-resources', __( 'Contact Us', 'buckzy' ), $record['page_id'] );
	$outcome = 'header:' . $header . ',footer:' . $footer;
	buckzy_contact_setup_record_set( array( 'link' => $outcome ) );

	$labels = array(
		'linked'           => __( 'now links to the Contact Us page', 'buckzy' ),
		'kept-manual-menu' => __( 'left unchanged (the menu was not created by the theme setup; link it in Appearance → Menus)', 'buckzy' ),
		'kept-no-menu'     => __( 'left unchanged (no menu in that location)', 'buckzy' ),
		'kept-no-item'     => __( 'left unchanged (item not found)', 'buckzy' ),
		'kept-item-linked' => __( 'left unchanged (it already has a link)', 'buckzy' ),
		'failed'           => __( 'could not be updated', 'buckzy' ),
	);
	foreach ( array( __( 'Header "Contact" button', 'buckzy' ) => $header, __( 'Footer "Contact Us" item', 'buckzy' ) => $footer ) as $what => $result ) {
		buckzy_setup_message( 'linked' === $result ? 'created' : ( 'failed' === $result ? 'error' : 'skipped' ), esc_html( $what . ': ' . ( isset( $labels[ $result ] ) ? $labels[ $result ] : $result ) . '.' ) );
	}
	return $outcome;
}

/**
 * Run the Contact Us part once after a theme update (same rules as the Blog part).
 */
function buckzy_contact_setup_run_after_update() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( BUCKZY_SETUP_PENDING ) || buckzy_contact_setup_complete() ) {
		return;
	}
	$record  = buckzy_contact_setup_record();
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
		foreach ( array( 'buckzy_contact_setup_page_run', 'buckzy_contact_setup_link_run' ) as $part ) {
			try {
				call_user_func( $part );
			} catch ( Throwable $e ) {
				buckzy_setup_message( 'error', esc_html( $part . ': ' . $e->getMessage() ) );
			}
		}
	} finally {
		delete_option( BUCKZY_SETUP_LOCK );
	}
	buckzy_contact_setup_record_set( array() );
	if ( $GLOBALS['buckzy_setup_messages'] ) {
		$key      = BUCKZY_SETUP_NOTICE . '_' . get_current_user_id();
		$previous = get_transient( $key );
		set_transient( $key, array_merge( is_array( $previous ) ? $previous : array(), $GLOBALS['buckzy_setup_messages'] ), 10 * MINUTE_IN_SECONDS );
	}
}
// Priority 25: after the Blog part (24).
add_action( 'admin_init', 'buckzy_contact_setup_run_after_update', 25 );

/*
 * ---------------------------------------------------------------------------
 * Contact Sales page (theme 0.11.0). Same rules as the Contact Us page step;
 * no menu link (there is no menu item for it in Figma or the theme menus).
 * ---------------------------------------------------------------------------
 */

const BUCKZY_CONTACT_SALES_SETUP_OPTION = 'buckzy_contact_sales_setup';
const BUCKZY_CONTACT_SALES_SETUP_META   = '_buckzy_generated_contact_sales';
const BUCKZY_CONTACT_SALES_SETUP_SLUG   = 'contact-sales';

/**
 * Contact Sales setup record.
 *
 * @return array{page: string, page_id: int, version: string}
 */
function buckzy_contact_sales_setup_record() {
	$record = get_option( BUCKZY_CONTACT_SALES_SETUP_OPTION );
	$record = is_array( $record ) ? $record : array();
	return array(
		'page'    => isset( $record['page'] ) ? (string) $record['page'] : '',
		'page_id' => isset( $record['page_id'] ) ? (int) $record['page_id'] : 0,
		'version' => isset( $record['version'] ) ? (string) $record['version'] : '',
	);
}

/**
 * Save the Contact Sales record.
 *
 * @param array $changes Keys to update.
 */
function buckzy_contact_sales_setup_record_set( $changes ) {
	$record            = array_merge( buckzy_contact_sales_setup_record(), $changes );
	$record['version'] = (string) wp_get_theme( get_template() )->get( 'Version' );
	$record['time']    = time();
	update_option( BUCKZY_CONTACT_SALES_SETUP_OPTION, $record, false );
}

/**
 * Page content: the sales overview pattern with each section expanded.
 *
 * @return string|WP_Error
 */
function buckzy_contact_sales_setup_content() {
	$registry = WP_Block_Patterns_Registry::get_instance();
	foreach ( array( 'buckzy/contact-sales-overview', 'buckzy/contact-sales-hero', 'buckzy/stats-strip' ) as $slug ) {
		$pattern = $registry->get_registered( $slug );
		if ( ! $pattern || '' === trim( (string) $pattern['content'] ) ) {
			/* translators: %s: pattern name. */
			return new WP_Error( 'buckzy_contact_sales_setup_missing', sprintf( __( 'The pattern %s is not registered.', 'buckzy' ), $slug ) );
		}
	}
	return preg_replace_callback(
		'/<!-- wp:pattern \{"slug":"([^"]+)"\} \/-->/',
		static function ( $match ) use ( $registry ) {
			$pattern = $registry->get_registered( $match[1] );
			return $pattern ? trim( $pattern['content'] ) : $match[0];
		},
		trim( $registry->get_registered( 'buckzy/contact-sales-overview' )['content'] )
	);
}

/**
 * Create (or keep) the Contact Sales page. Never edits an existing page.
 *
 * @return string Outcome: done, created, reused, kept-conflict, missing-patterns, failed.
 */
function buckzy_contact_sales_setup_page_run() {
	$record = buckzy_contact_sales_setup_record();
	if ( $record['page_id'] && get_post( $record['page_id'] ) && 'trash' !== get_post_status( $record['page_id'] ) ) {
		return 'done';
	}

	$statuses = array( 'publish', 'draft', 'pending', 'private', 'future' );
	$existing = 0;
	foreach ( array( 'name' => BUCKZY_CONTACT_SALES_SETUP_SLUG, 'title' => __( 'Contact Sales', 'buckzy' ) ) as $field => $value ) {
		$ids = get_posts( array( 'post_type' => 'page', 'post_status' => $statuses, $field => $value, 'fields' => 'ids', 'posts_per_page' => 1, 'no_found_rows' => true, 'suppress_filters' => true ) );
		if ( $ids ) {
			$existing = (int) $ids[0];
			break;
		}
	}
	if ( $existing ) {
		if ( 'publish' === get_post_status( $existing ) && BUCKZY_CONTACT_SETUP_TEMPLATE === get_page_template_slug( $existing ) ) {
			buckzy_contact_sales_setup_record_set( array( 'page' => 'reused', 'page_id' => $existing ) );
			return 'reused';
		}
		buckzy_contact_sales_setup_record_set( array( 'page' => 'kept-conflict', 'page_id' => 0 ) );
		buckzy_setup_message(
			'skipped',
			sprintf(
				/* translators: %s: page title. */
				__( 'Contact Sales page: an existing page "%s" does not use the Contact Us page template, so it was left unchanged and nothing was created.', 'buckzy' ),
				esc_html( get_the_title( $existing ) )
			)
		);
		return 'kept-conflict';
	}

	$content = buckzy_contact_sales_setup_content();
	if ( is_wp_error( $content ) ) {
		buckzy_contact_sales_setup_record_set( array( 'page' => 'missing-patterns', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Contact Sales page could not be created.', 'buckzy' ) . ' ' . esc_html( $content->get_error_message() ) );
		return 'missing-patterns';
	}

	$meta     = array( BUCKZY_CONTACT_SALES_SETUP_META => (string) wp_get_theme( get_template() )->get( 'Version' ) );
	$defaults = function_exists( 'buckzy_setup_seo_defaults' ) ? buckzy_setup_seo_defaults() : array();
	if ( ! empty( $defaults['contact_sales'] ) && function_exists( 'buckzy_seo_enabled' ) && buckzy_seo_enabled() ) {
		$meta[ BUCKZY_SEO_TITLE_META ]       = buckzy_seo_clean( $defaults['contact_sales']['title'] );
		$meta[ BUCKZY_SEO_DESCRIPTION_META ] = buckzy_seo_clean( $defaults['contact_sales']['description'] );
	}

	$page_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_title'    => __( 'Contact Sales', 'buckzy' ),
				'post_name'     => BUCKZY_CONTACT_SALES_SETUP_SLUG,
				'post_content'  => $content,
				'post_author'   => get_current_user_id(),
				'page_template' => BUCKZY_CONTACT_SETUP_TEMPLATE,
				'meta_input'    => $meta,
			)
		),
		true
	);
	if ( is_wp_error( $page_id ) || ! $page_id ) {
		buckzy_contact_sales_setup_record_set( array( 'page' => 'failed', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Contact Sales page could not be created.', 'buckzy' ) );
		return 'failed';
	}

	buckzy_contact_sales_setup_record_set( array( 'page' => 'created', 'page_id' => (int) $page_id ) );
	buckzy_setup_message(
		'created',
		sprintf(
			/* translators: 1: view link, 2: settings link. */
			__( 'Contact Sales page created (not added to any menu). <a href="%1$s">View it</a>. Choose who receives sales enquiries in <a href="%2$s">Settings → Contact form</a>.', 'buckzy' ),
			esc_url( get_permalink( $page_id ) ),
			esc_url( admin_url( 'options-general.php?page=buckzy-contact' ) )
		)
	);
	return 'created';
}

/**
 * Run the Contact Sales step once after a theme update (same rules as the
 * other parts).
 */
function buckzy_contact_sales_setup_run_after_update() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( BUCKZY_SETUP_PENDING ) ) {
		return;
	}
	$record  = buckzy_contact_sales_setup_record();
	$version = (string) wp_get_theme( get_template() )->get( 'Version' );
	if ( in_array( $record['page'], BUCKZY_CONTACT_SETUP_READY, true ) || ( '' !== $record['page'] && $record['version'] === $version ) ) {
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
		buckzy_contact_sales_setup_page_run();
	} catch ( Throwable $e ) {
		buckzy_setup_message( 'error', esc_html( 'buckzy_contact_sales_setup_page_run: ' . $e->getMessage() ) );
	} finally {
		delete_option( BUCKZY_SETUP_LOCK );
	}
	buckzy_contact_sales_setup_record_set( array() );
	if ( $GLOBALS['buckzy_setup_messages'] ) {
		$key      = BUCKZY_SETUP_NOTICE . '_' . get_current_user_id();
		$previous = get_transient( $key );
		set_transient( $key, array_merge( is_array( $previous ) ? $previous : array(), $GLOBALS['buckzy_setup_messages'] ), 10 * MINUTE_IN_SECONDS );
	}
}
// Priority 26: after the Contact Us part (25).
add_action( 'admin_init', 'buckzy_contact_sales_setup_run_after_update', 26 );
