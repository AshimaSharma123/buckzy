<?php
/**
 * Theme setup: Card Issuing Solutions page (theme 0.16.0). Run by inc/theme-setup.php
 * on activation, and once after a theme update.
 *
 * Creates a published "Card Issuing Solutions" page (slug
 * "card-issuing-solutions", template "Card Issuing page"), filled with the
 * Card Issuing patterns expanded
 * into editable blocks. Same safeguards as the other parts: never edits an
 * existing page (one with that title/slug is reused only if it already uses
 * the template, otherwise reported), runs at most once, creates nothing if a
 * pattern is missing. No menu changes (menus are edited by hand) and no SEO
 * title/description is written (core SEO only; WordPress's own title is used).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BUCKZY_CI_SETUP_OPTION   = 'buckzy_card_issuing_setup';
const BUCKZY_CI_SETUP_META     = '_buckzy_generated_card_issuing';
const BUCKZY_CI_SETUP_SLUG     = 'card-issuing-solutions';
const BUCKZY_CI_SETUP_TEMPLATE = 'templates/template-card-issuing.php';

/**
 * Setup record.
 *
 * @return array{page: string, page_id: int, version: string}
 */
function buckzy_ci_setup_record() {
	$record = get_option( BUCKZY_CI_SETUP_OPTION );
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
function buckzy_ci_setup_record_set( $changes ) {
	$record            = array_merge( buckzy_ci_setup_record(), $changes );
	$record['version'] = (string) wp_get_theme( get_template() )->get( 'Version' );
	$record['time']    = time();
	update_option( BUCKZY_CI_SETUP_OPTION, $record, false );
}

/**
 * Page content: the overview pattern with each section pattern expanded.
 *
 * @return string|WP_Error
 */
function buckzy_ci_setup_content() {
	$registry = WP_Block_Patterns_Registry::get_instance();
	$slugs    = array( 'buckzy/card-issuing-overview', 'buckzy/card-issuing-hero', 'buckzy/card-issuing-platform', 'buckzy/card-issuing-programs', 'buckzy/card-issuing-grow', 'buckzy/card-issuing-security', 'buckzy/stats-strip' );
	foreach ( $slugs as $slug ) {
		$pattern = $registry->get_registered( $slug );
		if ( ! $pattern || '' === trim( (string) $pattern['content'] ) ) {
			/* translators: %s: pattern name. */
			return new WP_Error( 'buckzy_ci_setup_missing', sprintf( __( 'The pattern %s is not registered.', 'buckzy' ), $slug ) );
		}
	}
	return preg_replace_callback(
		'/<!-- wp:pattern \{"slug":"([^"]+)"\} \/-->/',
		static function ( $match ) use ( $registry ) {
			$pattern = $registry->get_registered( $match[1] );
			return $pattern ? trim( $pattern['content'] ) : $match[0];
		},
		trim( $registry->get_registered( 'buckzy/card-issuing-overview' )['content'] )
	);
}

/**
 * Create (or keep) the page.
 *
 * @return string Outcome: done, created, reused, kept-conflict, missing-patterns, failed.
 */
function buckzy_ci_setup_page_run() {
	$record = buckzy_ci_setup_record();
	if ( $record['page_id'] && get_post( $record['page_id'] ) && 'trash' !== get_post_status( $record['page_id'] ) ) {
		return 'done';
	}

	$statuses = array( 'publish', 'draft', 'pending', 'private', 'future' );
	$existing = 0;
	foreach ( array( 'name' => BUCKZY_CI_SETUP_SLUG, 'title' => __( 'Card Issuing Solutions', 'buckzy' ) ) as $field => $value ) {
		$ids = get_posts( array( 'post_type' => 'page', 'post_status' => $statuses, $field => $value, 'fields' => 'ids', 'posts_per_page' => 1, 'no_found_rows' => true, 'suppress_filters' => true ) );
		if ( $ids ) {
			$existing = (int) $ids[0];
			break;
		}
	}
	if ( $existing ) {
		if ( 'publish' === get_post_status( $existing ) && BUCKZY_CI_SETUP_TEMPLATE === get_page_template_slug( $existing ) ) {
			buckzy_ci_setup_record_set( array( 'page' => 'reused', 'page_id' => $existing ) );
			return 'reused';
		}
		buckzy_ci_setup_record_set( array( 'page' => 'kept-conflict', 'page_id' => 0 ) );
		buckzy_setup_message(
			'skipped',
			sprintf(
				/* translators: %s: page title. */
				__( 'Card Issuing Solutions page: an existing page "%s" does not use the Card Issuing page template, so it was left unchanged and nothing was created.', 'buckzy' ),
				esc_html( get_the_title( $existing ) )
			)
		);
		return 'kept-conflict';
	}

	$content = buckzy_ci_setup_content();
	if ( is_wp_error( $content ) ) {
		buckzy_ci_setup_record_set( array( 'page' => 'missing-patterns', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Card Issuing Solutions page could not be created.', 'buckzy' ) . ' ' . esc_html( $content->get_error_message() ) );
		return 'missing-patterns';
	}

	$page_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_title'    => __( 'Card Issuing Solutions', 'buckzy' ),
				'post_name'     => BUCKZY_CI_SETUP_SLUG,
				'post_content'  => $content,
				'post_author'   => get_current_user_id(),
				'page_template' => BUCKZY_CI_SETUP_TEMPLATE,
				'meta_input'    => array( BUCKZY_CI_SETUP_META => (string) wp_get_theme( get_template() )->get( 'Version' ) ),
			)
		),
		true
	);
	if ( is_wp_error( $page_id ) || ! $page_id ) {
		buckzy_ci_setup_record_set( array( 'page' => 'failed', 'page_id' => 0 ) );
		buckzy_setup_message( 'error', esc_html__( 'Card Issuing Solutions page could not be created.', 'buckzy' ) );
		return 'failed';
	}

	buckzy_ci_setup_record_set( array( 'page' => 'created', 'page_id' => (int) $page_id ) );
	buckzy_setup_message(
		'created',
		sprintf(
			/* translators: %s: view link. */
			__( 'Card Issuing Solutions page created (not added to any menu). <a href="%s">View it</a>.', 'buckzy' ),
			esc_url( get_permalink( $page_id ) )
		)
	);
	return 'created';
}

/**
 * Run once after a theme update (same rules as the other parts).
 */
function buckzy_ci_setup_run_after_update() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( BUCKZY_SETUP_PENDING ) ) {
		return;
	}
	$record  = buckzy_ci_setup_record();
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
		buckzy_ci_setup_page_run();
	} catch ( Throwable $e ) {
		buckzy_setup_message( 'error', esc_html( 'buckzy_ci_setup_page_run: ' . $e->getMessage() ) );
	} finally {
		delete_option( BUCKZY_SETUP_LOCK );
	}
	buckzy_ci_setup_record_set( array() );
	if ( $GLOBALS['buckzy_setup_messages'] ) {
		$key      = BUCKZY_SETUP_NOTICE . '_' . get_current_user_id();
		$previous = get_transient( $key );
		set_transient( $key, array_merge( is_array( $previous ) ? $previous : array(), $GLOBALS['buckzy_setup_messages'] ), 10 * MINUTE_IN_SECONDS );
	}
}
// Priority 31: after the FX & Treasury part (30).
add_action( 'admin_init', 'buckzy_ci_setup_run_after_update', 31 );
