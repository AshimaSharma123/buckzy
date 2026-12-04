<?php
/**
 * Theme setup, homepage part (run by inc/theme-setup.php on activation).
 *
 * When Buckzy is activated on a site that has no homepage yet, this creates a
 * "Home" page from the seven homepage patterns (in the order of the designed
 * homepage) and sets it as the static front page in Settings > Reading.
 *
 * Safeguards (see docs/THEME-SETUP.md):
 * - Never edits an existing page.
 * - Does nothing when a static front page is already configured.
 * - Does nothing when a page called "Home" (slug "home") already exists.
 * - Runs at most once: a saved record and a marker on the created page prevent
 *   duplicate pages on repeated activations (the runner adds a lock and the
 *   administrator check).
 * - Creates nothing if any of the seven patterns is missing.
 *
 * Image URLs come from the pattern files (get_theme_file_uri()), so they point
 * at the site where the theme is activated.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Option that records the setup outcome once a Home page was created. */
const BUCKZY_HOME_SETUP_OPTION = 'buckzy_home_setup';

/** Post meta that marks the page this setup created. */
const BUCKZY_HOME_SETUP_META = '_buckzy_generated_home';

/**
 * Homepage pattern slugs, in page order.
 *
 * @return string[]
 */
function buckzy_home_setup_patterns() {
	return array(
		'buckzy/home-hero',
		'buckzy/home-payments-network',
		'buckzy/home-product-tiles',
		'buckzy/home-api-portal',
		'buckzy/home-industries',
		'buckzy/cta-band',
		'buckzy/stats-strip',
	);
}

/**
 * Build the Home page content from the registered patterns.
 *
 * @return string|WP_Error Block markup, or an error naming the missing patterns.
 */
function buckzy_home_setup_content() {
	$registry = WP_Block_Patterns_Registry::get_instance();
	$parts    = array();
	$missing  = array();

	foreach ( buckzy_home_setup_patterns() as $slug ) {
		$pattern = $registry->get_registered( $slug );
		if ( ! $pattern || '' === trim( (string) $pattern['content'] ) ) {
			$missing[] = $slug;
			continue;
		}
		$parts[] = trim( $pattern['content'] );
	}

	if ( $missing ) {
		return new WP_Error(
			'buckzy_home_setup_missing_patterns',
			sprintf(
				/* translators: %s: comma-separated pattern names. */
				__( 'These homepage patterns are not registered: %s', 'buckzy' ),
				implode( ', ', $missing )
			)
		);
	}

	return implode( "\n\n", $parts );
}

/**
 * ID of a page this setup created earlier (any status except trash), or 0.
 *
 * @return int
 */
function buckzy_home_setup_generated_page() {
	$ids = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'meta_key'         => BUCKZY_HOME_SETUP_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'fields'           => 'ids',
			'posts_per_page'   => 1,
			'no_found_rows'    => true,
			'suppress_filters' => true,
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * ID of an existing page called "Home" (slug "home" or title "Home"), or 0.
 * Trashed pages are ignored.
 *
 * @return int
 */
function buckzy_home_setup_existing_home() {
	$statuses = array( 'publish', 'draft', 'pending', 'private', 'future' );

	$by_slug = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => $statuses,
			'name'             => 'home',
			'fields'           => 'ids',
			'posts_per_page'   => 1,
			'no_found_rows'    => true,
			'suppress_filters' => true,
		)
	);
	if ( $by_slug ) {
		return (int) $by_slug[0];
	}

	$by_title = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => $statuses,
			'title'            => 'Home',
			'fields'           => 'ids',
			'posts_per_page'   => 1,
			'no_found_rows'    => true,
			'suppress_filters' => true,
		)
	);
	return $by_title ? (int) $by_title[0] : 0;
}

/**
 * ID of the configured static front page when it is a published page, or 0.
 *
 * @return int
 */
function buckzy_home_setup_static_front_page() {
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		return 0;
	}
	$id = (int) get_option( 'page_on_front' );
	return ( $id && 'publish' === get_post_status( $id ) ) ? $id : 0;
}

/**
 * Run the homepage part of the theme setup (called by buckzy_setup_run()).
 *
 * @return string Outcome code (also used by tests): done, created, kept-front-page,
 *                kept-home-page, missing-patterns, failed.
 */
function buckzy_home_setup_run() {
	// 1. Already done and the page still exists.
	$record = get_option( BUCKZY_HOME_SETUP_OPTION );
	if ( is_array( $record ) && ! empty( $record['page_id'] ) && get_post( (int) $record['page_id'] ) && 'trash' !== get_post_status( (int) $record['page_id'] ) ) {
		return 'done';
	}
	$generated = buckzy_home_setup_generated_page();
	if ( $generated ) {
		update_option( BUCKZY_HOME_SETUP_OPTION, array( 'page_id' => $generated, 'version' => BUCKZY_VERSION, 'time' => time() ), false );
		return 'done';
	}

	// 2. A static front page is already configured: keep it.
	$front = buckzy_home_setup_static_front_page();
	if ( $front ) {
		buckzy_setup_message(
			'skipped',
			sprintf(
				/* translators: %s: page title. */
				__( 'Homepage: your existing homepage "%s" was kept; no page was created. To use the Buckzy sections, insert the patterns from the "Buckzy sections" category.', 'buckzy' ),
				esc_html( get_the_title( $front ) )
			)
		);
		return 'kept-front-page';
	}

	// 3. A page called "Home" exists: never edit it.
	$home = buckzy_home_setup_existing_home();
	if ( $home ) {
		buckzy_setup_message(
			'skipped',
			sprintf(
				/* translators: 1: edit link, 2: Reading settings link. */
				__( 'Homepage: an existing page called "Home" was left unchanged. To use it, add the "Buckzy sections" patterns in the <a href="%1$s">editor</a> and select it in <a href="%2$s">Settings &rarr; Reading</a>.', 'buckzy' ),
				esc_url( get_edit_post_link( $home, 'raw' ) ),
				esc_url( admin_url( 'options-reading.php' ) )
			)
		);
		return 'kept-home-page';
	}

	// 4. Every pattern must be available, or nothing is created.
	$content = buckzy_home_setup_content();
	if ( is_wp_error( $content ) ) {
		buckzy_setup_message( 'error', esc_html__( 'Homepage could not be created.', 'buckzy' ) . ' ' . esc_html( $content->get_error_message() ) );
		return 'missing-patterns';
	}

	// 5. Create the page. Content is theme markup, so slashes are added for wp_insert_post().
	$page_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => __( 'Home', 'buckzy' ),
				'post_name'    => 'home',
				'post_content' => $content,
				'post_author'  => get_current_user_id(),
				'meta_input'   => array( BUCKZY_HOME_SETUP_META => BUCKZY_VERSION ),
			)
		),
		true
	);
	if ( is_wp_error( $page_id ) || ! $page_id ) {
		buckzy_setup_message( 'error', esc_html__( 'Homepage could not be created.', 'buckzy' ) . ( is_wp_error( $page_id ) ? ' ' . esc_html( $page_id->get_error_message() ) : '' ) );
		return 'failed';
	}

	// Only set the front page when none was configured (checked above).
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', (int) $page_id );

	update_option( BUCKZY_HOME_SETUP_OPTION, array( 'page_id' => (int) $page_id, 'version' => BUCKZY_VERSION, 'time' => time() ), false );

	buckzy_setup_message(
		'created',
		sprintf(
			/* translators: 1: view link, 2: edit link. */
			__( 'Homepage created with the seven sections and set as the front page. <a href="%1$s">View it</a> or <a href="%2$s">edit it</a>.', 'buckzy' ),
			esc_url( get_permalink( $page_id ) ),
			esc_url( get_edit_post_link( $page_id, 'raw' ) )
		)
	);
	return 'created';
}
