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
 * Mark primary menu items that have children, even though only the top level is
 * output (depth 1). The class drives the chevron shown in the Figma design.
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
