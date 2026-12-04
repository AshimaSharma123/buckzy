<?php
/**
 * Theme setup: Clearing and Settlement page (theme 0.12.0). Run by
 * inc/theme-setup.php on activation, and once after a theme update.
 *
 * Creates a published "Clearing and Settlement" page (slug
 * "clearing-and-settlement", template "Product detail page"), filled with the
 * Clearing and Settlement patterns expanded into editable blocks, with its SEO
 * title and description. Same safeguards as the other parts: never edits an
 * existing page (one with that title/slug is reused only if it already uses
 * the template, otherwise reported), runs at most once, creates nothing if a
 * pattern is missing. No menu changes (the header "Products" items are
 * hand-made on the local site; link them in Appearance → Menus).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BUCKZY_CLEARING_SETUP_OPTION   = 'buckzy_clearing_setup';
const BUCKZY_CLEARING_SETUP_META     = '_buckzy_generated_clearing';
const BUCKZY_CLEARING_SETUP_SLUG     = 'clearing-and-settlement';
const BUCKZY_CLEARING_SETUP_TEMPLATE = 'templates/template-product-detail.php';

/**
 * Setup record.
 *
 * @return array{page: string, page_id: int, version: string}
 */
function buckzy_clearing_setup_record() {
	$record = get_option( BUCKZY_CLEARING_SETUP_OPTION );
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
function buckzy_clearing_setup_record_set( $changes ) {
	$record            = array_merge( buckzy_clearing_setup_record(), $changes );
	$record['version'] = (string) wp_get_theme( get_template() )->get( 'Version' );
	$record['time']    = time();
	update_option( BUCKZY_CLEARING_SETUP_OPTION, $record, false );
}

/**
 * Page content: the overview pattern with each section pattern expanded.
 *
 * @return string|WP_Error
 */
function buckzy_clearing_setup_content() {
	$registry = WP_Block_Patterns_Registry::get_instance();
	$slugs    = array( 'buckzy/clearing-overview', 'buckzy/clearing-hero', 'buckzy/clearing-payout-network', 'buckzy/clearing-features', 'buckzy/clearing-capabilities', 'buckzy/clearing-payin', 'buckzy/stats-strip' );
	foreach ( $slugs as $slug ) {
		$pattern = $registry->get_registered( $slug );
		if ( ! $pattern || '' === trim( (string) $pattern['content'] ) ) {
			/* translators: %s: pattern name. */
			return new WP_Error( 'buckzy_clearing_setup_missing', sprintf( __( 'The pattern %s is not registered.', 'buckzy' ), $slug ) );
		}
	}
	return preg_replace_callback(
		'/<!-- wp:pattern \{"slug":"([^"]+)"\} \/-->/',
		static function ( $match ) use ( $registry ) {
			$pattern = $registry->get_registered( $match[1] );
			return $pattern ? trim( $pattern['content'] ) : $match[0];
		},
		trim( $registry->get_registered( 'buckzy/clearing-overview' )['content'] )
	);
}

/**
 * Create (or keep) the page.
 *
 * @return string Outcome: done, created, reused, kept-conflict, missing-patterns, failed.
 */
function buckzy_clearing_setup_page_run() {
	$record = buckzy_clearing_setup_record();
	if ( $record['page_id'] && get_post( $record['page_id'] ) && 'trash' !== get_post_status( $record['page_id'] ) ) {
		return 'done';
	}

	$statuses = array( 'publish', 'draft', 'pending', 'private', 'future' );
	$existing = 0;
	foreach ( array( 'name' => BUCKZY_CLEARING_SETUP_SLUG, 'title' => __( 'Clearing and Settlement', 'buckzy' ) ) as $field => $value ) {
		$ids = get_posts( array( 'post_type' => 'page', 'post_status' => $statuses, $field => $value, 'fields' => 'ids', 'posts_per_page' => 1, 'no_found_rows' => true, 'suppress_filters' => true ) );
		if ( $ids ) {
			$existing = (int) $ids[0];
			break;
		}
	}
	if ( $existing ) {
		if ( 'publish' === get_post_status( $existing ) && BUCKZY_CLEARING_SETUP_TEMPLATE === get_page_template_slug( $existing ) ) {
			buckzy_clearing_setup_record_set( array( 'page' => 'reused', 'page_id' => $existing ) );
			return 'reused';
		}
		buckzy_clearing_setup_record_set( array( 'page' => 'kept-conflict', 'page_id' => 0 ) );
		buckzy_setup_message(
			'skipped',
			sprintf(
				/* translators: %s: page title. */
				__( 'Clearing and Settlement page: an existing page "%s" does not use the Product detail page template, so it was left unchanged and nothing was created.', 'buckzy' ),
				esc_html( get_the_title( $existing ) )
			)
		);
		return 'kept-conflict';
	}

	$content = buckzy_clearing_setup_content();
	if ( is_wp_error( $content ) ) {
		buckzy_clearing_setup_record_set( array( 'page' => 'missing-patterns', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Clearing and Settlement page could not be created.', 'buckzy' ) . ' ' . esc_html( $content->get_error_message() ) );
		return 'missing-patterns';
	}

	$meta     = array( BUCKZY_CLEARING_SETUP_META => (string) wp_get_theme( get_template() )->get( 'Version' ) );
	$defaults = function_exists( 'buckzy_setup_seo_defaults' ) ? buckzy_setup_seo_defaults() : array();
	if ( ! empty( $defaults['clearing'] ) && function_exists( 'buckzy_seo_enabled' ) && buckzy_seo_enabled() ) {
		$meta[ BUCKZY_SEO_TITLE_META ]       = buckzy_seo_clean( $defaults['clearing']['title'] );
		$meta[ BUCKZY_SEO_DESCRIPTION_META ] = buckzy_seo_clean( $defaults['clearing']['description'] );
	}

	$page_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_title'    => __( 'Clearing and Settlement', 'buckzy' ),
				'post_name'     => BUCKZY_CLEARING_SETUP_SLUG,
				'post_content'  => $content,
				'post_author'   => get_current_user_id(),
				'page_template' => BUCKZY_CLEARING_SETUP_TEMPLATE,
				'meta_input'    => $meta,
			)
		),
		true
	);
	if ( is_wp_error( $page_id ) || ! $page_id ) {
		buckzy_clearing_setup_record_set( array( 'page' => 'failed', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Clearing and Settlement page could not be created.', 'buckzy' ) );
		return 'failed';
	}

	buckzy_clearing_setup_record_set( array( 'page' => 'created', 'page_id' => (int) $page_id ) );
	buckzy_setup_message(
		'created',
		sprintf(
			/* translators: %s: view link. */
			__( 'Clearing and Settlement page created (not added to any menu). <a href="%s">View it</a>.', 'buckzy' ),
			esc_url( get_permalink( $page_id ) )
		)
	);
	return 'created';
}

/**
 * Run once after a theme update (same rules as the other parts).
 */
function buckzy_clearing_setup_run_after_update() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( BUCKZY_SETUP_PENDING ) ) {
		return;
	}
	$record  = buckzy_clearing_setup_record();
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
		buckzy_clearing_setup_page_run();
	} catch ( Throwable $e ) {
		buckzy_setup_message( 'error', esc_html( 'buckzy_clearing_setup_page_run: ' . $e->getMessage() ) );
	} finally {
		delete_option( BUCKZY_SETUP_LOCK );
	}
	buckzy_clearing_setup_record_set( array() );
	if ( $GLOBALS['buckzy_setup_messages'] ) {
		$key      = BUCKZY_SETUP_NOTICE . '_' . get_current_user_id();
		$previous = get_transient( $key );
		set_transient( $key, array_merge( is_array( $previous ) ? $previous : array(), $GLOBALS['buckzy_setup_messages'] ), 10 * MINUTE_IN_SECONDS );
	}
}
// Priority 27: after the Contact Sales part (26).
add_action( 'admin_init', 'buckzy_clearing_setup_run_after_update', 27 );
