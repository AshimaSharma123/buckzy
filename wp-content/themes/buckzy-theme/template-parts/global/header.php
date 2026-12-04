<?php
/**
 * Site header.
 *
 * Structure follows the Figma Final header (89px bar): logo, primary menu,
 * language indicator, then the two button links. All links come from WordPress
 * menus. Primary menu items with child items open a dropdown (up to three
 * levels); an item with the CSS class "bz-mega" (Appearance > Menus > Screen
 * Options > CSS Classes) opens a wide multi-column panel instead. The dropdown
 * look is a PROPOSAL: Figma has no dropdown design (decisions D4, D13, D34).
 * Toggle buttons and keyboard handling: inc/template-tags.php, assets/js/header.js.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<header class="site-header">
	<div class="site-header__inner">
		<div class="site-header__brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php elseif ( file_exists( BUCKZY_DIR . '/assets/img/global/logo.svg' ) ) : ?>
				<?php /* Theme logo (Figma export, 113x49). A logo set in Customizer > Site Identity takes priority. */ ?>
				<a class="custom-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<img class="custom-logo" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/global/logo.svg' ) ); ?>" width="113" height="49" alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>">
				</a>
			<?php else : ?>
				<a class="site-header__title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<?php endif; ?>
		</div>

		<?php /* Shown below 1280px only (components.css); assets/js/header.js opens the menu panel. */ ?>
		<button class="site-header__toggle" type="button" aria-expanded="false" aria-controls="site-nav site-actions" aria-label="<?php esc_attr_e( 'Menu', 'buckzy' ); ?>">
			<span class="site-header__toggle-bar" aria-hidden="true"></span>
			<span class="site-header__toggle-bar" aria-hidden="true"></span>
			<span class="site-header__toggle-bar" aria-hidden="true"></span>
		</button>

		<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'buckzy' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'site-nav__list',
					'depth'          => 3,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<div class="site-header__tools">
			<?php get_template_part( 'template-parts/global/language-switcher' ); ?>
			<nav id="site-actions" class="site-actions" aria-label="<?php esc_attr_e( 'Account and contact', 'buckzy' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'header-actions',
						'container'      => false,
						'menu_class'     => 'site-actions__list',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		</div>
	</div>
</header>
