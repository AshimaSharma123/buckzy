<?php
/**
 * Small helpers used by template parts.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Two-letter code for the current language, upper case (for example EN).
 *
 * Uses WPML's current language when WPML is active, otherwise the site locale.
 *
 * @return string
 */
function buckzy_language_code() {
	if ( defined( 'ICL_LANGUAGE_CODE' ) && ICL_LANGUAGE_CODE ) {
		return strtoupper( substr( ICL_LANGUAGE_CODE, 0, 2 ) );
	}
	return strtoupper( substr( get_locale(), 0, 2 ) );
}

/**
 * Languages for the header language switcher, straight from WPML.
 *
 * Uses WPML's supported `wpml_active_languages` filter, so the list (names,
 * order, URLs, current language) always mirrors WPML > Languages: add or remove a
 * language there and the switcher follows. Nothing is stored in the theme.
 *
 * `skip_missing` is left out on purpose: WPML then applies the choice made in
 * WPML > Languages > Language switcher options for pages without a translation
 * (link to that language's home page, or leave the language out).
 *
 * Returns an empty array when WPML is not active or has fewer than two active
 * languages; the header then shows the plain, non-interactive indicator.
 *
 * @return array[] Items as returned by WPML (code, native_name, url, active, ...).
 */
function buckzy_get_languages() {
	if ( ! has_filter( 'wpml_active_languages' ) ) {
		return array();
	}

	$languages = apply_filters(
		'wpml_active_languages',
		null,
		array(
			'orderby' => 'id',
			'order'   => 'asc',
		)
	);

	if ( ! is_array( $languages ) || count( $languages ) < 2 ) {
		return array();
	}

	return array_values( $languages );
}

/**
 * Mark primary menu items that have children. The class drives the chevron
 * shown in the Figma design (the header outputs three levels, see header.php).
 *
 * @param WP_Post[] $items Sorted menu items.
 * @param stdClass  $args  wp_nav_menu() arguments.
 * @return WP_Post[]
 */
function buckzy_mark_parent_items( $items, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $items;
	}

	$parents = array();
	foreach ( $items as $item ) {
		if ( (int) $item->menu_item_parent > 0 ) {
			$parents[ (int) $item->menu_item_parent ] = true;
		}
	}
	foreach ( $items as $item ) {
		if ( isset( $parents[ (int) $item->ID ] ) ) {
			$item->classes[] = 'bz-has-children';
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'buckzy_mark_parent_items', 10, 2 );

/**
 * Primary menu: add a toggle button after each top-level item that has a
 * dropdown, so the dropdown opens by keyboard and touch as well as on hover
 * (assets/js/header.js). The button draws the chevron; the item's own link (or
 * unlinked label) is unchanged.
 *
 * @param string   $item_output Item HTML.
 * @param WP_Post  $item        Menu item.
 * @param int      $depth       Depth (0 = top level).
 * @param stdClass $args        wp_nav_menu() arguments.
 * @return string
 */
function buckzy_primary_submenu_toggle( $item_output, $item, $depth, $args ) {
	if ( 0 !== (int) $depth || empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $item_output;
	}
	if ( ! in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		return $item_output;
	}
	return $item_output . sprintf(
		'<button class="site-nav__sub-toggle" type="button" aria-expanded="false"><span class="screen-reader-text">%s</span></button>',
		/* translators: %s: menu item label. */
		esc_html( sprintf( __( 'Show %s menu', 'buckzy' ), wp_strip_all_tags( $item->title ) ) )
	);
}
add_filter( 'walker_nav_menu_start_el', 'buckzy_primary_submenu_toggle', 10, 4 );

/**
 * Footer social menu: show the network's icon instead of its text label.
 *
 * The link itself stays a normal menu item (Appearance > Menus), so editors
 * change the URL there. An item is matched to an icon by its URL or label, and
 * the label is kept for screen readers.
 *
 * @param string   $title     Menu item title.
 * @param WP_Post  $menu_item Menu item.
 * @param stdClass $args      wp_nav_menu() arguments.
 * @return string
 */
function buckzy_social_menu_icons( $title, $menu_item, $args ) {
	if ( empty( $args->theme_location ) || 'footer-social' !== $args->theme_location ) {
		return $title;
	}

	$icons = array(
		'linkedin' => array( 'file' => 'linkedin.svg', 'width' => 20, 'height' => 19 ),
		'facebook' => array( 'file' => 'facebook.svg', 'width' => 20, 'height' => 20 ),
		'twitter'  => array( 'file' => 'twitter.svg', 'width' => 20, 'height' => 16 ),
	);
	$haystack = strtolower( $title . ' ' . $menu_item->url );

	foreach ( $icons as $network => $icon ) {
		if ( false === strpos( $haystack, $network ) || ! file_exists( BUCKZY_DIR . '/assets/img/icons/' . $icon['file'] ) ) {
			continue;
		}
		return sprintf(
			'<img class="footer-social__icon" src="%1$s" width="%2$d" height="%3$d" alt="" aria-hidden="true"><span class="screen-reader-text">%4$s</span>',
			esc_url( get_theme_file_uri( 'assets/img/icons/' . $icon['file'] ) ),
			$icon['width'],
			$icon['height'],
			esc_html( wp_strip_all_tags( $title ) )
		);
	}
	return $title;
}
add_filter( 'nav_menu_item_title', 'buckzy_social_menu_icons', 10, 3 );

/**
 * Name of the menu assigned to a location, or an empty string.
 *
 * Footer column headings come from the menu name, so editors change them in
 * Appearance > Menus and WPML can translate them with the menu.
 *
 * @param string $location Registered menu location.
 * @return string
 */
function buckzy_menu_name( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return '';
	}
	$menu = wp_get_nav_menu_object( $locations[ $location ] );
	return $menu ? $menu->name : '';
}

/**
 * Output one footer link column (heading from the menu name, links from the menu).
 *
 * @param string $location Registered menu location.
 * @param string $modifier CSS modifier for column-specific spacing.
 */
function buckzy_footer_column( $location, $modifier ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}
	?>
	<nav class="footer-col footer-col--<?php echo esc_attr( $modifier ); ?>" aria-label="<?php echo esc_attr( buckzy_menu_name( $location ) ); ?>">
		<h2 class="footer-col__title"><?php echo esc_html( buckzy_menu_name( $location ) ); ?></h2>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'footer-col__list',
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		?>
	</nav>
	<?php
}

/**
 * Permalink of a developed page, looked up by its slug (path), so links follow
 * the site's own URL and permalink settings instead of a hard-coded domain.
 *
 * @param string $path     Page path, e.g. 'products', 'industries', 'about-us'.
 * @param string $fragment Optional anchor on that page, without '#'.
 * @return string URL, or '' when the page does not exist or is not published.
 */
function buckzy_page_url( $path, $fragment = '' ) {
	$page = get_page_by_path( $path );
	if ( ! $page || 'publish' !== get_post_status( $page ) ) {
		return '';
	}
	return get_permalink( $page ) . ( '' !== $fragment ? '#' . rawurlencode( $fragment ) : '' );
}

/**
 * Pattern helper: link text to a developed page, or plain text when that page
 * is not published (never a "#" placeholder link). Output is escaped.
 *
 * @param string $text     Link text (already translated).
 * @param string $path     Page path (see buckzy_page_url()).
 * @param string $fragment Optional anchor on that page.
 * @return string
 */
function buckzy_pattern_link( $text, $path, $fragment = '' ) {
	$url = buckzy_page_url( $path, $fragment );
	if ( '' === $url ) {
		return esc_html( $text );
	}
	return '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
}
