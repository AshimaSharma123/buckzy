<?php
/**
 * One-time theme setup on activation: homepage, menus and footer widgets.
 *
 * Runs after the theme is activated and sets up only what is missing. Each part
 * is independent: one part being skipped or failing never blocks another, and
 * a part that has run once is not run again. Full rules, the manual steps that
 * remain, and recovery: docs/THEME-SETUP.md.
 *
 * Parts:
 * - Homepage: inc/home-setup.php.
 * - Products page and its header menu link: inc/product-setup.php (also runs
 *   once after a theme update on sites set up before it existed).
 * - Industry Solutions page and its header menu link: inc/industry-setup.php
 *   (same rules, also runs once after a theme update).
 * - About Us page and its header menu link: inc/about-setup.php (same rules,
 *   also runs once after a theme update).
 * - Blog page (Posts page) and its header menu link: inc/blog-setup.php
 *   (same rules, also runs once after a theme update).
 * - Contact Us page and its header/footer links: inc/contact-setup.php (same
 *   rules, also runs once after a theme update).
 * - SEO titles and descriptions of those four pages, empty fields only:
 *   inc/seo-setup.php (also runs once after a theme update).
 * - Menus: one menu per location, created only when the location has no menu.
 * - Footer widgets: block widgets added only when the area is empty (one per
 *   award badge, one for each other area).
 *
 * Content (labels, footer text, badges) lives in inc/setup-content.php.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Option recording which menu locations and widget areas were set up. */
const BUCKZY_SETUP_OPTION = 'buckzy_setup';

/** Set when activation happened without an administrator in the request. */
const BUCKZY_SETUP_PENDING = 'buckzy_setup_pending';

/** Short-lived lock against two requests running the setup at once. */
const BUCKZY_SETUP_LOCK = 'buckzy_setup_lock';

/** Term meta marking a menu this setup created (value: its menu location). */
const BUCKZY_SETUP_MENU_META = '_buckzy_setup_location';

/** Transient holding the admin notice for the current user. */
const BUCKZY_SETUP_NOTICE = 'buckzy_setup_notice';

/**
 * Collect a line for the admin notice shown after setup.
 *
 * @param string $type    "created", "skipped" or "error".
 * @param string $message Text; may contain links built with esc_url().
 */
function buckzy_setup_message( $type, $message ) {
	$GLOBALS['buckzy_setup_messages'][] = array(
		'type'    => $type,
		'message' => $message,
	);
}

/**
 * Setup record (which parts already ran).
 *
 * @return array{menus: array<string,int>, widgets: array<string,string>}
 */
function buckzy_setup_record() {
	$record = get_option( BUCKZY_SETUP_OPTION );
	$record = is_array( $record ) ? $record : array();
	return array(
		'menus'   => isset( $record['menus'] ) && is_array( $record['menus'] ) ? $record['menus'] : array(),
		'widgets' => isset( $record['widgets'] ) && is_array( $record['widgets'] ) ? $record['widgets'] : array(),
	);
}

/**
 * Save one part of the setup record.
 *
 * @param string     $group "menus" or "widgets".
 * @param string     $key   Menu location or widget area.
 * @param int|string $value Created menu ID or widget ID.
 */
function buckzy_setup_record_set( $group, $key, $value ) {
	$record                   = buckzy_setup_record();
	$record[ $group ][ $key ] = $value;
	update_option( BUCKZY_SETUP_OPTION, $record, false );
}

/*
 * ---------------------------------------------------------------------------
 * Menus
 * ---------------------------------------------------------------------------
 */

/**
 * ID of a menu this setup created for a location, or 0.
 *
 * @param string $location Menu location.
 * @return int
 */
function buckzy_setup_generated_menu( $location ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'nav_menu',
			'hide_empty' => false,
			'fields'     => 'ids',
			'meta_key'   => BUCKZY_SETUP_MENU_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value' => $location, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	return ( ! is_wp_error( $terms ) && $terms ) ? (int) $terms[0] : 0;
}

/**
 * Destination of a header dropdown item (see buckzy_setup_menu_children()).
 * Only pages this setup created or chose are linked; everything else stays an
 * unlinked label (D7).
 *
 * @param string $link "products", "industries#anchor" or "".
 * @return array Menu item fields for wp_update_nav_menu_item().
 */
function buckzy_setup_menu_child_target( $link ) {
	if ( 'products' === $link && function_exists( 'buckzy_product_setup_record' ) ) {
		$page = buckzy_product_setup_record()['page_id'];
		if ( $page && 'publish' === get_post_status( $page ) ) {
			return array(
				'menu-item-type'      => 'post_type',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page,
			);
		}
	}
	if ( 0 === strpos( $link, 'industries#' ) && function_exists( 'buckzy_industry_setup_record' ) ) {
		$page = buckzy_industry_setup_record()['page_id'];
		if ( $page && 'publish' === get_post_status( $page ) ) {
			return array(
				'menu-item-type' => 'custom',
				'menu-item-url'  => get_permalink( $page ) . '#' . substr( $link, strlen( 'industries#' ) ),
			);
		}
	}
	return array(
		'menu-item-type' => 'custom',
		'menu-item-url'  => '',
	);
}

/**
 * Add dropdown items under a header menu item, recursively, in order.
 *
 * @param int   $menu_id   Menu ID.
 * @param int   $parent_id Parent menu item ID.
 * @param array $items     Items from buckzy_setup_menu_children().
 * @param int   $position  Running menu order (updated).
 */
function buckzy_setup_add_menu_children( $menu_id, $parent_id, $items, &$position ) {
	foreach ( $items as $child ) {
		$item = wp_update_nav_menu_item(
			$menu_id,
			0,
			array_merge(
				array(
					'menu-item-title'     => $child['title'],
					'menu-item-parent-id' => $parent_id,
					'menu-item-position'  => ++$position,
					'menu-item-status'    => 'publish',
				),
				buckzy_setup_menu_child_target( isset( $child['link'] ) ? $child['link'] : '' )
			)
		);
		if ( is_wp_error( $item ) ) {
			buckzy_setup_message( 'error', sprintf( /* translators: %s: item. */ __( 'Dropdown item "%s" could not be added to the header menu.', 'buckzy' ), esc_html( $child['title'] ) ) );
			continue;
		}
		if ( ! empty( $child['children'] ) ) {
			buckzy_setup_add_menu_children( $menu_id, (int) $item, $child['children'], $position );
		}
	}
}

/**
 * Create and assign the menus that are missing.
 */
function buckzy_setup_menus_run() {
	$record    = buckzy_setup_record();
	$locations = get_nav_menu_locations();
	$assigned  = false;

	foreach ( buckzy_setup_menus() as $location => $menu ) {
		$label = $menu['name'];

		// Already done once (even if the menu was later removed on purpose).
		if ( ! empty( $record['menus'][ $location ] ) ) {
			continue;
		}

		// Location already has a menu: keep it.
		if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( (int) $locations[ $location ] ) ) {
			buckzy_setup_record_set( 'menus', $location, (int) $locations[ $location ] );
			buckzy_setup_message( 'skipped', sprintf( /* translators: %s: menu name. */ __( 'Menu "%s": the location already has a menu, kept as it is.', 'buckzy' ), esc_html( $label ) ) );
			continue;
		}

		// A menu created by an earlier run that lost its assignment: reuse it.
		$menu_id = buckzy_setup_generated_menu( $location );

		if ( ! $menu_id ) {
			// A menu with the same name exists (not ours): leave it and the location alone.
			if ( wp_get_nav_menu_object( $label ) ) {
				buckzy_setup_message( 'skipped', sprintf( /* translators: %s: menu name. */ __( 'Menu "%s": a menu with this name already exists. Nothing was created; assign a menu to this location in Appearance &rarr; Menus.', 'buckzy' ), esc_html( $label ) ) );
				continue;
			}

			$menu_id = wp_create_nav_menu( $label );
			if ( is_wp_error( $menu_id ) ) {
				buckzy_setup_message( 'error', sprintf( /* translators: 1: menu name, 2: error. */ __( 'Menu "%1$s" could not be created: %2$s', 'buckzy' ), esc_html( $label ), esc_html( $menu_id->get_error_message() ) ) );
				continue;
			}
			update_term_meta( $menu_id, BUCKZY_SETUP_MENU_META, $location );

			$children = 'primary' === $location ? buckzy_setup_menu_children() : array();
			$socials  = 'footer-social' === $location ? buckzy_setup_social_urls() : array();
			$position = 0;
			foreach ( $menu['items'] as $title ) {
				// No URL: destinations are not decided yet (D7). The item renders
				// as an unlinked label until a URL is added in Appearance > Menus.
				$item = wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'    => $title,
						'menu-item-type'     => 'custom',
						'menu-item-url'      => isset( $socials[ $title ] ) ? $socials[ $title ] : '',
						'menu-item-status'   => 'publish',
						'menu-item-position' => ++$position,
						'menu-item-classes'  => isset( $children[ $title ]['class'] ) ? $children[ $title ]['class'] : '',
					)
				);
				if ( is_wp_error( $item ) ) {
					buckzy_setup_message( 'error', sprintf( /* translators: 1: item, 2: menu name. */ __( 'Item "%1$s" could not be added to menu "%2$s".', 'buckzy' ), esc_html( $title ), esc_html( $label ) ) );
					continue;
				}
				// Header dropdown items (primary menu only).
				if ( ! empty( $children[ $title ]['items'] ) ) {
					buckzy_setup_add_menu_children( $menu_id, (int) $item, $children[ $title ]['items'], $position );
				}
			}
		}

		$locations[ $location ] = (int) $menu_id;
		$assigned               = true;
		buckzy_setup_record_set( 'menus', $location, (int) $menu_id );
		buckzy_setup_message( 'created', sprintf( /* translators: %s: menu name. */ __( 'Menu "%s" created and assigned (items have no links yet).', 'buckzy' ), esc_html( $label ) ) );
	}

	if ( $assigned ) {
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}

/*
 * ---------------------------------------------------------------------------
 * Footer widgets
 * ---------------------------------------------------------------------------
 */

/**
 * Whether a block widget is one of the starter widgets WordPress adds on
 * install (Search, Recent Posts, Recent Comments, Archives, Categories).
 *
 * @param string $widget_id Widget ID such as "block-2".
 * @return bool
 */
function buckzy_setup_is_core_default_widget( $widget_id ) {
	if ( ! preg_match( '/^block-(\d+)$/', (string) $widget_id, $m ) ) {
		return false;
	}
	$blocks  = get_option( 'widget_block', array() );
	$content = isset( $blocks[ (int) $m[1] ]['content'] ) ? trim( $blocks[ (int) $m[1] ]['content'] ) : '';

	$defaults = array(
		'<!-- wp:search /-->',
		'<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2>' . __( 'Recent Posts' ) . '</h2><!-- /wp:heading --><!-- wp:latest-posts /--></div><!-- /wp:group -->',
		'<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2>' . __( 'Recent Comments' ) . '</h2><!-- /wp:heading --><!-- wp:latest-comments {"displayAvatar":false,"displayDate":false,"displayExcerpt":false} /--></div><!-- /wp:group -->',
		'<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2>' . __( 'Archives' ) . '</h2><!-- /wp:heading --><!-- wp:archives /--></div><!-- /wp:group -->',
		'<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2>' . __( 'Categories' ) . '</h2><!-- /wp:heading --><!-- wp:categories /--></div><!-- /wp:group -->',
	);
	return in_array( $content, $defaults, true );
}

/**
 * Whether a widget ID is still placed anywhere (an area or Inactive widgets).
 *
 * @param array  $sidebars  Sidebars widgets map.
 * @param string $widget_id Widget ID.
 * @return bool
 */
function buckzy_setup_widget_exists( $sidebars, $widget_id ) {
	foreach ( $sidebars as $area => $widgets ) {
		if ( 'array_version' !== $area && is_array( $widgets ) && in_array( $widget_id, $widgets, true ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Store new block widgets, one per content string.
 *
 * @param string[] $contents Block markup, one widget each.
 * @return string[] New widget IDs such as "block-7", in the same order.
 */
function buckzy_setup_add_block_widgets( $contents ) {
	$blocks = get_option( 'widget_block', array() );
	$blocks = is_array( $blocks ) ? $blocks : array();
	$ids    = array_filter( array_keys( $blocks ), 'is_int' );
	$next   = $ids ? max( max( $ids ) + 1, 2 ) : 2;
	$added  = array();

	foreach ( $contents as $content ) {
		$blocks[ $next ] = array( 'content' => $content );
		$added[]         = 'block-' . $next;
		++$next;
	}
	$blocks['_multiwidget'] = 1;
	update_option( 'widget_block', $blocks );

	return $added;
}

/**
 * Split block widgets in the award badges area that hold more than one block.
 *
 * The Widgets screen and the Customizer only show (and save) the first block
 * of a block widget, so a widget with all four badges can only edit the first
 * one. Each extra block becomes its own widget right after the original, in
 * the same order; nothing is removed. Runs once per site.
 */
function buckzy_setup_split_award_widgets() {
	if ( get_option( 'buckzy_awards_split' ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$sidebars = wp_get_sidebars_widgets();
	$current  = isset( $sidebars['footer-awards'] ) && is_array( $sidebars['footer-awards'] ) ? $sidebars['footer-awards'] : array();
	$result   = array();
	$changed  = false;

	foreach ( $current as $widget_id ) {
		$result[] = $widget_id;
		if ( ! preg_match( '/^block-(\d+)$/', (string) $widget_id, $m ) ) {
			continue;
		}
		$blocks  = get_option( 'widget_block', array() );
		$content = isset( $blocks[ (int) $m[1] ]['content'] ) ? $blocks[ (int) $m[1] ]['content'] : '';
		$parts   = array_values(
			array_filter(
				parse_blocks( $content ),
				static function ( $block ) {
					return ! empty( $block['blockName'] );
				}
			)
		);
		if ( count( $parts ) < 2 ) {
			continue;
		}

		$markup = array_map( 'serialize_block', $parts );

		// The original widget keeps the first block.
		$blocks[ (int) $m[1] ]['content'] = array_shift( $markup );
		update_option( 'widget_block', $blocks );

		$result  = array_merge( $result, buckzy_setup_add_block_widgets( $markup ) );
		$changed = true;
	}

	if ( $changed ) {
		$sidebars['footer-awards'] = $result;
		wp_set_sidebars_widgets( $sidebars );
	}
	update_option( 'buckzy_awards_split', 1, false );
}
add_action( 'admin_init', 'buckzy_setup_split_award_widgets' );

/**
 * Fill the footer widget areas that are empty.
 */
function buckzy_setup_widgets_run() {
	$record   = buckzy_setup_record();
	$sidebars = wp_get_sidebars_widgets();
	$changed  = false;
	$names    = array(
		'footer-legal'     => __( 'Footer: Legal text', 'buckzy' ),
		'footer-awards'    => __( 'Footer: Award badges', 'buckzy' ),
		'footer-copyright' => __( 'Footer: Copyright bar', 'buckzy' ),
	);

	foreach ( buckzy_setup_widgets() as $area => $content ) {
		$label   = isset( $names[ $area ] ) ? $names[ $area ] : $area;
		$current = isset( $sidebars[ $area ] ) && is_array( $sidebars[ $area ] ) ? $sidebars[ $area ] : array();

		// WordPress starter widgets (exact install defaults) do not belong in the
		// footer. WordPress puts them back into the theme's areas when a site
		// switches to another theme and back. Move them to Inactive widgets (never
		// deleted) when the rest of the area is empty or only this setup's widget.
		// An area with any other widget is left exactly as it is.
		$starters = array_values( array_filter( $current, 'buckzy_setup_is_core_default_widget' ) );
		$others   = array_values( array_diff( $current, $starters ) );
		$ours     = isset( $record['widgets'][ $area ] ) ? explode( ',', $record['widgets'][ $area ] ) : array();
		if ( $starters && ! array_diff( $others, $ours ) ) {
			$inactive                        = isset( $sidebars['wp_inactive_widgets'] ) && is_array( $sidebars['wp_inactive_widgets'] ) ? $sidebars['wp_inactive_widgets'] : array();
			$sidebars['wp_inactive_widgets'] = array_values( array_unique( array_merge( $inactive, $starters ) ) );
			$sidebars[ $area ]               = $others;
			$current                         = $others;
			$changed                         = true;
		}

		// Already done once (even if the widget was later removed on purpose).
		if ( ! empty( $record['widgets'][ $area ] ) ) {
			continue;
		}

		// The area has content: keep it.
		if ( $current ) {
			buckzy_setup_record_set( 'widgets', $area, 'kept' );
			buckzy_setup_message( 'skipped', sprintf( /* translators: %s: widget area. */ __( '%s: the area already has widgets, kept as they are.', 'buckzy' ), esc_html( $label ) ) );
			continue;
		}

		$widget_ids = buckzy_setup_add_block_widgets( (array) $content );

		$sidebars[ $area ] = $widget_ids;
		$changed           = true;
		buckzy_setup_record_set( 'widgets', $area, implode( ',', $widget_ids ) );
		buckzy_setup_message( 'created', sprintf( /* translators: %s: widget area. */ __( '%s: content added.', 'buckzy' ), esc_html( $label ) ) );
	}

	if ( $changed ) {
		wp_set_sidebars_widgets( $sidebars );
	}
}

/*
 * ---------------------------------------------------------------------------
 * Runner
 * ---------------------------------------------------------------------------
 */

/**
 * Run every setup part. Hooked to after_switch_theme.
 *
 * @return string "ran", "deferred" or "locked".
 */
function buckzy_setup_run() {
	// WordPress fires after_switch_theme on the next request, which may be a
	// visitor or WP-CLI. Only an administrator may create content, so otherwise
	// the run waits for the next admin screen an administrator opens.
	if ( ! current_user_can( 'manage_options' ) ) {
		update_option( BUCKZY_SETUP_PENDING, 1, false );
		return 'deferred';
	}
	delete_option( BUCKZY_SETUP_PENDING );

	// Lock: add_option() fails when the option already exists.
	$lock = get_option( BUCKZY_SETUP_LOCK );
	if ( $lock && ( time() - (int) $lock ) > MINUTE_IN_SECONDS ) {
		delete_option( BUCKZY_SETUP_LOCK );
	}
	if ( ! add_option( BUCKZY_SETUP_LOCK, time(), '', false ) ) {
		return 'locked';
	}

	$GLOBALS['buckzy_setup_messages'] = array();
	try {
		// Each part is isolated so one failure never stops the others.
		// Products, Industry Solutions and About Us: the page before the menus,
		// the link after them (so a menu the setup has just created can be linked).
		foreach ( array( 'buckzy_home_setup_run', 'buckzy_product_setup_page_run', 'buckzy_industry_setup_page_run', 'buckzy_about_setup_page_run', 'buckzy_blog_setup_page_run', 'buckzy_contact_setup_page_run', 'buckzy_contact_sales_setup_page_run', 'buckzy_clearing_setup_page_run', 'buckzy_ga_setup_page_run', 'buckzy_sc_setup_page_run', 'buckzy_fx_setup_page_run', 'buckzy_ci_setup_page_run', 'buckzy_faq_setup_page_run', 'buckzy_seo_setup_run', 'buckzy_setup_menus_run', 'buckzy_product_setup_link_run', 'buckzy_industry_setup_link_run', 'buckzy_about_setup_link_run', 'buckzy_blog_setup_link_run', 'buckzy_contact_setup_link_run', 'buckzy_setup_widgets_run' ) as $part ) {
			try {
				call_user_func( $part );
			} catch ( Throwable $e ) {
				buckzy_setup_message( 'error', esc_html( $part . ': ' . $e->getMessage() ) );
			}
		}
	} finally {
		delete_option( BUCKZY_SETUP_LOCK );
	}

	if ( $GLOBALS['buckzy_setup_messages'] ) {
		set_transient( BUCKZY_SETUP_NOTICE . '_' . get_current_user_id(), $GLOBALS['buckzy_setup_messages'], 10 * MINUTE_IN_SECONDS );
	}
	return 'ran';
}
// Priority 20: after WordPress has mapped menus and widgets for the new theme.
add_action( 'after_switch_theme', 'buckzy_setup_run', 20 );

/**
 * Finish a deferred setup on the next admin screen an administrator opens.
 */
function buckzy_setup_run_pending() {
	if ( get_option( BUCKZY_SETUP_PENDING ) && current_user_can( 'manage_options' ) && ! wp_doing_ajax() ) {
		buckzy_setup_run();
	}
}
add_action( 'admin_init', 'buckzy_setup_run_pending' );

/**
 * Show the setup summary once, to the administrator who ran it.
 */
function buckzy_setup_admin_notice() {
	$key      = BUCKZY_SETUP_NOTICE . '_' . get_current_user_id();
	$messages = get_transient( $key );
	if ( ! is_array( $messages ) || ! $messages ) {
		return;
	}
	delete_transient( $key );

	$has_error = in_array( 'error', wp_list_pluck( $messages, 'type' ), true );
	$groups    = array(
		'created' => __( 'Set up', 'buckzy' ),
		'skipped' => __( 'Kept (already present)', 'buckzy' ),
		'error'   => __( 'Problems', 'buckzy' ),
	);

	echo '<div class="notice notice-' . ( $has_error ? 'warning' : 'success' ) . ' is-dismissible"><p><strong>' . esc_html__( 'Buckzy theme setup', 'buckzy' ) . '</strong></p>';
	foreach ( $groups as $type => $heading ) {
		$lines = wp_list_filter( $messages, array( 'type' => $type ) );
		if ( ! $lines ) {
			continue;
		}
		echo '<p>' . esc_html( $heading ) . ':</p><ul style="list-style:disc;margin-left:2em">';
		foreach ( $lines as $line ) {
			echo '<li>' . wp_kses( $line['message'], array( 'a' => array( 'href' => array() ) ) ) . '</li>';
		}
		echo '</ul>';
	}
	echo '<p>' . esc_html__( 'Still to do by hand: add link URLs to the menu items (Appearance → Menus) and to the homepage buttons. See docs/THEME-SETUP.md in the theme folder.', 'buckzy' ) . '</p></div>';
}
add_action( 'admin_notices', 'buckzy_setup_admin_notice' );
