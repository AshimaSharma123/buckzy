<?php
/**
 * Site footer.
 *
 * Link columns come from three menus (the menu name is the column heading),
 * the social link from a fourth menu, and the legal text, award badges and
 * copyright bar from three block widget areas. Nothing is hardcoded.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="site-footer">
	<div class="site-footer__main">
		<div class="container">
			<div class="site-footer__columns">
				<?php
				buckzy_footer_column( 'footer-products', 'products' );
				buckzy_footer_column( 'footer-industries', 'industries' );
				buckzy_footer_column( 'footer-resources', 'resources' );
				?>
				<?php if ( has_nav_menu( 'footer-social' ) ) : ?>
					<nav class="footer-social" aria-label="<?php esc_attr_e( 'Social', 'buckzy' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer-social',
								'container'      => false,
								'menu_class'     => 'footer-social__list',
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
						?>
					</nav>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="site-footer__legal">
		<div class="container">
			<div class="site-footer__legal-grid">
				<div class="site-footer__legal-text">
					<?php dynamic_sidebar( 'footer-legal' ); ?>
				</div>
				<div class="site-footer__awards">
					<?php dynamic_sidebar( 'footer-awards' ); ?>
				</div>
			</div>
		</div>
	</div>

	<div class="site-footer__bar">
		<?php dynamic_sidebar( 'footer-copyright' ); ?>
	</div>
</footer>
