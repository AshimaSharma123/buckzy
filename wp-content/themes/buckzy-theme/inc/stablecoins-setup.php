<?php
/**
 * Theme setup: Stablecoins & Digital Assets page (theme 0.14.0). Run by inc/theme-setup.php
 * on activation, and once after a theme update.
 *
 * Creates a published "Stablecoins & Digital Assets" page (slug
 * "stablecoins-digital-assets", template "Stablecoins page"), filled with the
 * Stablecoins patterns expanded
 * into editable blocks. Same safeguards as the other parts: never edits an
 * existing page (one with that title/slug is reused only if it already uses
 * the template, otherwise reported), runs at most once, creates nothing if a
 * pattern is missing. No menu changes (menus are edited by hand) and the SEO
 * title/description comes from buckzy_setup_seo_defaults().
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BUCKZY_SC_SETUP_OPTION   = 'buckzy_stablecoins_setup';
const BUCKZY_SC_SETUP_META     = '_buckzy_generated_stablecoins';
const BUCKZY_SC_SETUP_SLUG     = 'stablecoins-digital-assets';
const BUCKZY_SC_SETUP_TEMPLATE = 'templates/template-stablecoins.php';

/**
 * Setup record.
 *
 * @return array{page: string, page_id: int, version: string}
 */
function buckzy_sc_setup_record() {
	$record = get_option( BUCKZY_SC_SETUP_OPTION );
	$record = is_array( $record ) ? $record : array();
	return array(
		'page'    => isset( $record['page'] ) ? (string) $record['page'] : '',
		'page_id' => isset( $record['page_id'] ) ? (int) $record['page_id'] : 0,
		'version' => isset( $record['version'] ) ? (string) $record['version'] : '',
	);
}

/**
 * Save the record.
 *
 * @param array $changes Keys to update.
 */
function buckzy_sc_setup_record_set( $changes ) {
	$record            = array_merge( buckzy_sc_setup_record(), $changes );
	$record['version'] = (string) wp_get_theme( get_template() )->get( 'Version' );
	$record['time']    = time();
	update_option( BUCKZY_SC_SETUP_OPTION, $record, false );
}

/**
 * Page content: the overview pattern with each section pattern expanded.
 *
 * @return string|WP_Error
 */
function buckzy_sc_setup_content() {
	$registry = WP_Block_Patterns_Registry::get_instance();
	$slugs    = array( 'buckzy/stablecoins-overview', 'buckzy/stablecoins-hero', 'buckzy/stablecoins-infrastructure', 'buckzy/stablecoins-traditional', 'buckzy/stats-strip' );
	foreach ( $slugs as $slug ) {
		$pattern = $registry->get_registered( $slug );
		if ( ! $pattern || '' === trim( (string) $pattern['content'] ) ) {
			/* translators: %s: pattern name. */
			return new WP_Error( 'buckzy_sc_setup_missing', sprintf( __( 'The pattern %s is not registered.', 'buckzy' ), $slug ) );
		}
	}
	return preg_replace_callback(
		'/<!-- wp:pattern \{"slug":"([^"]+)"\} \/-->/',
		static function ( $match ) use ( $registry ) {
			$pattern = $registry->get_registered( $match[1] );
			return $pattern ? trim( $pattern['content'] ) : $match[0];
		},
		trim( $registry->get_registered( 'buckzy/stablecoins-overview' )['content'] )
	);
}

/**
 * Create (or keep) the page.
 *
 * @return string Outcome: done, created, reused, kept-conflict, missing-patterns, failed.
 */
function buckzy_sc_setup_page_run() {
	$record = buckzy_sc_setup_record();
	if ( $record['page_id'] && get_post( $record['page_id'] ) && 'trash' !== get_post_status( $record['page_id'] ) ) {
		return 'done';
	}

	$statuses = array( 'publish', 'draft', 'pending', 'private', 'future' );
	$existing = 0;
	foreach ( array( 'name' => BUCKZY_SC_SETUP_SLUG, 'title' => __( 'Stablecoins & Digital Assets', 'buckzy' ) ) as $field => $value ) {
		$ids = get_posts( array( 'post_type' => 'page', 'post_status' => $statuses, $field => $value, 'fields' => 'ids', 'posts_per_page' => 1, 'no_found_rows' => true, 'suppress_filters' => true ) );
		if ( $ids ) {
			$existing = (int) $ids[0];
			break;
		}
	}
	if ( $existing ) {
		if ( 'publish' === get_post_status( $existing ) && BUCKZY_SC_SETUP_TEMPLATE === get_page_template_slug( $existing ) ) {
			buckzy_sc_setup_record_set( array( 'page' => 'reused', 'page_id' => $existing ) );
			return 'reused';
		}
		buckzy_sc_setup_record_set( array( 'page' => 'kept-conflict', 'page_id' => 0 ) );
		buckzy_setup_message(
			'skipped',
			sprintf(
				/* translators: %s: page title. */
				__( 'Stablecoins & Digital Assets page: an existing page "%s" does not use the Stablecoins page template, so it was left unchanged and nothing was created.', 'buckzy' ),
				esc_html( get_the_title( $existing ) )
			)
		);
		return 'kept-conflict';
	}

	$content = buckzy_sc_setup_content();
	if ( is_wp_error( $content ) ) {
		buckzy_sc_setup_record_set( array( 'page' => 'missing-patterns', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Stablecoins & Digital Assets page could not be created.', 'buckzy' ) . ' ' . esc_html( $content->get_error_message() ) );
		return 'missing-patterns';
	}

	$page_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_title'    => __( 'Stablecoins & Digital Assets', 'buckzy' ),
				'post_name'     => BUCKZY_SC_SETUP_SLUG,
				'post_content'  => $content,
				'post_author'   => get_current_user_id(),
				'page_template' => BUCKZY_SC_SETUP_TEMPLATE,
				'meta_input'    => buckzy_setup_seo_meta( array( BUCKZY_SC_SETUP_META => (string) wp_get_theme( get_template() )->get( 'Version' ) ), 'stablecoins' ),
			)
		),
		true
	);
	if ( is_wp_error( $page_id ) || ! $page_id ) {
		buckzy_sc_setup_record_set( array( 'page' => 'failed', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Stablecoins & Digital Assets page could not be created.', 'buckzy' ) );
		return 'failed';
	}

	buckzy_sc_setup_record_set( array( 'page' => 'created', 'page_id' => (int) $page_id ) );
	buckzy_setup_message(
		'created',
		sprintf(
			/* translators: %s: view link. */
			__( 'Stablecoins & Digital Assets page created (not added to any menu). <a href="%s">View it</a>.', 'buckzy' ),
			esc_url( get_permalink( $page_id ) )
		)
	);
	return 'created';
}

/**
 * Run once after a theme update (same rules as the other parts).
 */
function buckzy_sc_setup_run_after_update() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( BUCKZY_SETUP_PENDING ) ) {
		return;
	}
	$record  = buckzy_sc_setup_record();
	$version = (string) wp_get_theme( get_template() )->get( 'Version' );
	if ( in_array( $record['page'], array( 'created', 'reused', 'done' ), true ) || ( '' !== $record['page'] && $record['version'] === $version ) ) {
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
		buckzy_sc_setup_page_run();
	} catch ( Throwable $e ) {
		buckzy_setup_message( 'error', esc_html( 'buckzy_sc_setup_page_run: ' . $e->getMessage() ) );
	} finally {
		delete_option( BUCKZY_SETUP_LOCK );
	}
	buckzy_sc_setup_record_set( array() );
	if ( $GLOBALS['buckzy_setup_messages'] ) {
		$key      = BUCKZY_SETUP_NOTICE . '_' . get_current_user_id();
		$previous = get_transient( $key );
		set_transient( $key, array_merge( is_array( $previous ) ? $previous : array(), $GLOBALS['buckzy_setup_messages'] ), 10 * MINUTE_IN_SECONDS );
	}
}
// Priority 29: after the Global Accounts part (28).
add_action( 'admin_init', 'buckzy_sc_setup_run_after_update', 29 );
