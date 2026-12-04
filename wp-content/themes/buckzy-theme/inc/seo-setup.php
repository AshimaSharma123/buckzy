<?php
/**
 * Theme setup, SEO metadata part: fills the SEO title and meta description of
 * the four main pages with the approved defaults (buckzy_setup_seo_defaults()
 * in inc/setup-content.php).
 *
 * Runs with the full setup on activation (after the page parts), and once after
 * updating to a theme version that has it, on the next admin screen an
 * administrator opens.
 *
 * Safeguards (see docs/SEO-METADATA.md):
 * - Writes only into EMPTY fields. A title or description already set (by an
 *   editor, a translator or an earlier run) is never changed.
 * - Only these pages: the static front page (Settings → Reading) and the
 *   Products, Industry Solutions and About Us pages that the setup created or
 *   chose (their setup records). Pages are never looked up by title.
 * - Changes no page content, title, slug, template or status.
 * - Does nothing while an SEO plugin is active (it owns the metadata).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Option recording the outcome per page and the theme version. */
const BUCKZY_SEO_SETUP_OPTION = 'buckzy_seo_setup';

/**
 * Published page ID for each key of buckzy_setup_seo_defaults(), or 0.
 *
 * @return array<string, int>
 */
function buckzy_seo_setup_pages() {
	$records = array(
		'products'   => 'buckzy_product_setup',
		'industries' => 'buckzy_industry_setup',
		'about'      => 'buckzy_about_setup',
		'blog'       => 'buckzy_blog_setup',
		'contact'    => 'buckzy_contact_setup',
		'contact_sales' => 'buckzy_contact_sales_setup',
		'clearing'   => 'buckzy_clearing_setup',
	);

	$pages = array(
		'home' => 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0,
	);
	foreach ( $records as $key => $option ) {
		$record        = get_option( $option );
		$pages[ $key ] = is_array( $record ) && ! empty( $record['page_id'] ) ? (int) $record['page_id'] : 0;
	}

	foreach ( $pages as $key => $id ) {
		if ( $id && ( 'page' !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) ) {
			$pages[ $key ] = 0;
		}
	}
	return $pages;
}

/**
 * Fill empty SEO fields of the main pages (called by buckzy_setup_run() and
 * after an update).
 *
 * @return string Outcome: done, partial, plugin-active.
 */
function buckzy_seo_setup_run() {
	if ( ! buckzy_seo_enabled() ) {
		update_option( BUCKZY_SEO_SETUP_OPTION, array( 'pages' => array(), 'outcome' => 'plugin-active', 'version' => (string) wp_get_theme( get_template() )->get( 'Version' ), 'time' => time() ), false );
		buckzy_setup_message( 'skipped', esc_html__( 'SEO titles and descriptions: an SEO plugin is active, so the theme left page metadata to it.', 'buckzy' ) );
		return 'plugin-active';
	}

	$defaults = buckzy_setup_seo_defaults();
	$outcomes = array();
	$filled   = array();
	$kept     = array();
	$missing  = array();

	foreach ( buckzy_seo_setup_pages() as $key => $page_id ) {
		if ( ! $page_id || empty( $defaults[ $key ] ) ) {
			$outcomes[ $key ] = 'no-page';
			$missing[]        = $key;
			continue;
		}

		$changed = false;
		foreach ( array( BUCKZY_SEO_TITLE_META => 'title', BUCKZY_SEO_DESCRIPTION_META => 'description' ) as $meta => $field ) {
			if ( '' === trim( (string) get_post_meta( $page_id, $meta, true ) ) ) {
				update_post_meta( $page_id, $meta, buckzy_seo_clean( $defaults[ $key ][ $field ] ) );
				$changed = true;
			}
		}
		$outcomes[ $key ] = $changed ? 'filled' : 'kept';
		if ( $changed ) {
			$filled[] = get_the_title( $page_id );
		} else {
			$kept[] = get_the_title( $page_id );
		}
	}

	$outcome = $missing ? 'partial' : 'done';
	update_option(
		BUCKZY_SEO_SETUP_OPTION,
		array(
			'pages'   => $outcomes,
			'outcome' => $outcome,
			'version' => (string) wp_get_theme( get_template() )->get( 'Version' ),
			'time'    => time(),
		),
		false
	);

	if ( $filled ) {
		buckzy_setup_message(
			'created',
			sprintf(
				/* translators: %s: comma-separated page titles. */
				esc_html__( 'SEO titles and descriptions added to empty fields of: %s. Edit them in "SEO title and description" on each page.', 'buckzy' ),
				esc_html( implode( ', ', $filled ) )
			)
		);
	}
	if ( $kept ) {
		buckzy_setup_message(
			'skipped',
			sprintf(
				/* translators: %s: comma-separated page titles. */
				esc_html__( 'SEO titles and descriptions already set, kept unchanged: %s.', 'buckzy' ),
				esc_html( implode( ', ', $kept ) )
			)
		);
	}
	return $outcome;
}

/**
 * Run the SEO part once after a theme update, for sites set up before it
 * existed. Retries only on a later theme version (for example once a missing
 * page exists), never on every screen.
 */
function buckzy_seo_setup_run_after_update() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( BUCKZY_SETUP_PENDING ) ) {
		return;
	}
	$record  = get_option( BUCKZY_SEO_SETUP_OPTION );
	$version = (string) wp_get_theme( get_template() )->get( 'Version' );
	if ( is_array( $record ) && ( 'done' === ( $record['outcome'] ?? '' ) || ( $record['version'] ?? '' ) === $version ) ) {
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
		buckzy_seo_setup_run();
	} catch ( Throwable $e ) {
		buckzy_setup_message( 'error', esc_html( 'buckzy_seo_setup_run: ' . $e->getMessage() ) );
	} finally {
		delete_option( BUCKZY_SETUP_LOCK );
	}

	if ( $GLOBALS['buckzy_setup_messages'] ) {
		$key      = BUCKZY_SETUP_NOTICE . '_' . get_current_user_id();
		$previous = get_transient( $key );
		set_transient( $key, array_merge( is_array( $previous ) ? $previous : array(), $GLOBALS['buckzy_setup_messages'] ), 10 * MINUTE_IN_SECONDS );
	}
}
// Priority 23: after a pending full setup (10) and the Products (20), Industry (21) and About Us (22) parts.
add_action( 'admin_init', 'buckzy_seo_setup_run_after_update', 23 );
