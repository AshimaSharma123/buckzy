<?php
/**
 * Site header.
 *
 * Structure follows the Figma Final header (89px bar): logo, primary menu,
 * language indicator, then the two button links. All links come from WordPress
 * menus. Dropdown or mega-menu panels are NOT built: the design for them does
 * not exist yet (decision D4), so only top-level items render.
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
			<?php else : ?>
				<?php /* Placeholder until the logo is set in Customizer > Site Identity. */ ?>
				<a class="site-header__title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<?php endif; ?>
		</div>

		<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'buckzy' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'site-nav__list',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<div class="site-header__tools">
			<?php get_template_part( 'template-parts/global/language-switcher' ); ?>
			<nav class="site-actions" aria-label="<?php esc_attr_e( 'Account and contact', 'buckzy' ); ?>">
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
