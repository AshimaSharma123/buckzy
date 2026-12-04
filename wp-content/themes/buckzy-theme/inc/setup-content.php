<?php
/**
 * Content the theme setup creates on a fresh site (see inc/theme-setup.php).
 *
 * Menu labels and order, footer text and badge alt texts are copied from the
 * approved development site, which follows the Figma "Final" design. Nothing
 * here is new business content. Edit this file to change what a fresh install
 * receives; it never changes a site that already has these elements.
 *
 * Menu items deliberately have no link: destinations are an open client
 * decision (D7). Items render as unlinked labels until a URL is added in
 * Appearance > Menus.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Menus to create, keyed by menu location, in display order.
 *
 * The menu name of the three footer columns is shown as the column heading.
 *
 * @return array<string, array{name: string, items: string[]}>
 */
function buckzy_setup_menus() {
	return array(
		'primary'           => array(
			'name'  => __( 'Primary navigation', 'buckzy' ),
			'items' => array(
				__( 'Products', 'buckzy' ),
				__( 'Industries', 'buckzy' ),
				__( 'Developers', 'buckzy' ),
				__( 'About Us', 'buckzy' ),
				__( 'Blogs', 'buckzy' ),
				__( 'Resources', 'buckzy' ),
			),
		),
		'header-actions'    => array(
			'name'  => __( 'Header buttons', 'buckzy' ),
			'items' => array(
				__( 'Sign in', 'buckzy' ),
				__( 'Contact', 'buckzy' ), // Last item: navy button with arrow.
			),
		),
		'footer-products'   => array(
			'name'  => __( 'Products', 'buckzy' ),
			'items' => array(
				__( 'Global Clearing & Settlement', 'buckzy' ),
				__( 'Embedded Banking', 'buckzy' ),
				__( 'Stablecoins & Digital Assets', 'buckzy' ),
				__( 'FX and Treasury Management', 'buckzy' ),
				__( 'Card Issuing Solutions', 'buckzy' ),
			),
		),
		'footer-industries' => array(
			'name'  => __( 'Industry Solutions', 'buckzy' ),
			'items' => array(
				__( 'Banks', 'buckzy' ),
				__( 'Digital Marketplaces', 'buckzy' ),
				__( 'Gig Economy', 'buckzy' ),
				__( 'Corporates', 'buckzy' ),
				__( 'Fintechs', 'buckzy' ),
				__( 'Crypto Platforms', 'buckzy' ),
				__( 'Global Trade Payment Platforms', 'buckzy' ),
				__( 'Remittances Companies', 'buckzy' ),
				__( 'International Student Payments', 'buckzy' ),
			),
		),
		'footer-resources'  => array(
			'name'  => __( 'Resources', 'buckzy' ),
			'items' => array(
				__( 'Company', 'buckzy' ),
				__( 'Developers', 'buckzy' ),
				__( 'Platform Login', 'buckzy' ),
				__( 'Risk Appetite Statement', 'buckzy' ),
				__( 'Contact Us', 'buckzy' ),
			),
		),
		'footer-social'     => array(
			'name'  => __( 'Footer social', 'buckzy' ),
			'items' => array(
				'LinkedIn', // Shown as an icon (assets/img/icons/, inc/template-tags.php); URLs: buckzy_setup_social_urls().
				'Facebook',
				'Twitter',
			),
		),
	);
}

/**
 * Social profile URLs for the footer social menu, as on https://buckzy.net/.
 * These are the only menu items created with a link (the rest wait for D7).
 *
 * @return array<string, string>
 */
function buckzy_setup_social_urls() {
	return array(
		'LinkedIn' => 'https://www.linkedin.com/company/buckzypayments/',
		'Facebook' => 'https://www.facebook.com/BuckzyPaymentsInc/',
		'Twitter'  => 'https://twitter.com/BuckzyPayments',
	);
}

/**
 * Header dropdown items, keyed by the top-level item label of the primary menu.
 *
 * Content is the client menu document (2026-11-27). Industries follow the nine
 * sections of the Industry Solutions page. Link values:
 * - 'products': the Products page created by the setup (unlinked if none),
 * - 'industries#anchor': that section of the Industry Solutions page,
 * - '': no link yet (D7); the item renders as an unlinked label.
 * 'class' adds CSS classes to the top-level item ("bz-mega" = wide panel).
 *
 * @return array<string, array{class?: string, items: array}>
 */
function buckzy_setup_menu_children() {
	$industry = static function ( $title, $anchor ) {
		return array(
			'title' => $title,
			'link'  => 'industries#' . $anchor,
		);
	};
	$label    = static function ( $title, $children = array() ) {
		return array(
			'title'    => $title,
			'link'     => '',
			'children' => $children,
		);
	};

	return array(
		__( 'Products', 'buckzy' )   => array(
			'class' => 'bz-mega',
			'items' => array(
				array(
					'title'    => __( 'Global Clearing & Settlement Network', 'buckzy' ),
					'link'     => 'products',
					'children' => array( $label( __( 'Local Pay-out', 'buckzy' ) ), $label( __( 'Local Pay-in', 'buckzy' ) ), $label( __( 'SWIFT Wires', 'buckzy' ) ) ),
				),
				array(
					'title'    => __( 'Embedded Banking', 'buckzy' ),
					'link'     => 'products',
					'children' => array( $label( __( 'Multi-currency Accounts', 'buckzy' ) ), $label( __( 'FX & Treasury Management', 'buckzy' ) ) ),
				),
				array(
					'title'    => __( 'Stablecoins', 'buckzy' ),
					'link'     => 'products',
					'children' => array( $label( __( 'on/off-ramp services', 'buckzy' ) ), $label( __( 'Custodial services', 'buckzy' ) ), $label( __( 'Staking', 'buckzy' ) ), $label( __( 'Swaps', 'buckzy' ) ) ),
				),
				array(
					'title'    => __( 'Card Issuing Solutions', 'buckzy' ),
					'link'     => 'products',
					'children' => array( $label( __( 'Prepaid Debit', 'buckzy' ) ), $label( __( 'Secured Credit', 'buckzy' ) ) ),
				),
			),
		),
		__( 'Industries', 'buckzy' ) => array(
			'items' => array(
				$industry( __( 'Banks', 'buckzy' ), 'banks' ),
				$industry( __( 'Digital Marketplaces', 'buckzy' ), 'digital-marketplaces' ),
				$industry( __( 'Gig Economy', 'buckzy' ), 'gig-economy' ),
				$industry( __( 'Corporates', 'buckzy' ), 'corporates' ),
				$industry( __( 'Fintechs', 'buckzy' ), 'fintechs' ),
				$industry( __( 'Crypto Platforms', 'buckzy' ), 'crypto-platforms' ),
				$industry( __( 'Global Trade Platforms', 'buckzy' ), 'global-trade-payment-platforms' ),
				$industry( __( 'Remittances Companies', 'buckzy' ), 'remittances-companies' ),
				$industry( __( 'International Students', 'buckzy' ), 'international-student-payments' ),
			),
		),
		__( 'Developers', 'buckzy' ) => array(
			'items' => array( $label( __( 'Payment APIs', 'buckzy' ) ), $label( __( 'Embedded Banking APIs', 'buckzy' ) ), $label( __( 'Stablecoin API\'s', 'buckzy' ) ) ),
		),
		__( 'Resources', 'buckzy' )  => array(
			'items' => array(
				$label( __( 'Company', 'buckzy' ) ),
				$label( __( 'Pricing', 'buckzy' ), array( $label( __( 'Startup', 'buckzy' ) ), $label( __( 'Enterprise', 'buckzy' ) ), $label( __( 'Custom', 'buckzy' ) ) ) ),
				$label( __( 'Buckzy in the News', 'buckzy' ) ),
				$label( __( 'Become a partner', 'buckzy' ) ),
				$label( __( 'Contact Sales', 'buckzy' ) ),
			),
		),
	);
}

/**
 * SEO titles and meta descriptions for the theme's main pages, keyed by page
 * (home = the static front page; products, industries, about = the pages the
 * setup created or chose). Translatable; with WPML each language's page keeps
 * its own values (wpml-config.xml).
 *
 * @return array<string, array{title: string, description: string}>
 */
function buckzy_setup_seo_defaults() {
	// Approved 2026-11-30 (docs/SEO-METADATA.md). Written only into empty fields;
	// afterwards edit them per page in "SEO title and description".
	return array(
		'home'       => array(
			'title'       => __( 'Buckzy | Global Banking, Payments & Digital Assets', 'buckzy' ),
			'description' => __( 'Enterprise-grade banking and faster payments from Buckzy: named accounts, 150+ payout corridors, 50+ collection markets and digital assets via API or portal.', 'buckzy' ),
		),
		'products'   => array(
			'title'       => __( 'Buckzy Products: Global Clearing, Embedded Banking & FX', 'buckzy' ),
			'description' => __( 'Explore Buckzy\'s global clearing and settlement network, embedded banking, stablecoins and digital assets, FX and treasury services and card issuing platform.', 'buckzy' ),
		),
		'industries' => array(
			'title'       => __( 'Industry Solutions: Financial Infrastructure | Buckzy', 'buckzy' ),
			'description' => __( 'Buckzy\'s white-label financial infrastructure for banks, marketplaces, fintechs, crypto platforms, corporates, remittances, global trade and student payments.', 'buckzy' ),
		),
		'about'      => array(
			'title'       => __( 'About Buckzy | Real-Time Payments & Embedded Finance', 'buckzy' ),
			'description' => __( 'Founded in 2019, Buckzy is a regulated financial services institution for real-time cross-border payments, embedded finance and digital asset infrastructure.', 'buckzy' ),
		),
		// Blog listing (Posts page). From the Figma listing hero text.
		'blog'       => array(
			'title'       => __( 'Our Blogs | Buckzy Insights and Industry Updates', 'buckzy' ),
			'description' => __( 'Stay informed with expert insights, industry updates, and perspectives on the evolving world of payments from Buckzy.', 'buckzy' ),
		),
		// Contact Us page. From the Figma page text.
		'contact'    => array(
			'title'       => __( 'Contact Buckzy | Sales, Support and Partnerships', 'buckzy' ),
			'description' => __( 'Have a question, need support, or interested in partnering with Buckzy? Send us a message or email customersupport@buckzy.net. We\'d love to hear from you.', 'buckzy' ),
		),
		// Contact Sales page. From the Figma "Contact Us for sales" text.
		'contact_sales' => array(
			'title'       => __( 'Contact Buckzy Sales | Let\'s Build Something Great', 'buckzy' ),
			'description' => __( 'Talk to the Buckzy team about your company, payment volume and the currencies you want to explore. Share your details and we\'ll make our chat productive.', 'buckzy' ),
		),
		// Clearing and Settlement page. From the Figma page text.
		'clearing'      => array(
			'title'       => __( 'Global Clearing and Settlement Network | Buckzy', 'buckzy' ),
			'description' => __( 'Connect to Buckzy\'s secure, scalable payment infrastructure for faster settlements, seamless cross border transactions and payouts in 150+ countries.', 'buckzy' ),
		),
		// Global Accounts page. From the Figma page text.
		'global_accounts' => array(
			'title'       => __( 'Global Named and Virtual Accounts | Buckzy', 'buckzy' ),
			'description' => __( 'Named accounts for non-resident regulated entities, corporates and individuals, supporting first and third-party payments in 20+ supported currencies.', 'buckzy' ),
		),
		// Stablecoins & Digital Assets page. From the Figma page text.
		'stablecoins'   => array(
			'title'       => __( 'Stablecoins & Digital Assets Infrastructure | Buckzy', 'buckzy' ),
			'description' => __( 'Enterprise-grade integrated banking, payments and digital asset wallet infrastructure with high security, scalability and reliability for banks and fintechs.', 'buckzy' ),
		),
	);
}

/**
 * Add a page's default SEO title and description (key from buckzy_setup_seo_defaults())
 * to the post meta a setup is about to save. Does nothing when an SEO plugin is active.
 *
 * @param array<string, string> $meta Post meta so far.
 * @param string                $key  Defaults key.
 * @return array<string, string>
 */
function buckzy_setup_seo_meta( $meta, $key ) {
	$defaults = buckzy_setup_seo_defaults();
	if ( ! empty( $defaults[ $key ] ) && function_exists( 'buckzy_seo_enabled' ) && buckzy_seo_enabled() ) {
		$meta[ BUCKZY_SEO_TITLE_META ]       = buckzy_seo_clean( $defaults[ $key ]['title'] );
		$meta[ BUCKZY_SEO_DESCRIPTION_META ] = buckzy_seo_clean( $defaults[ $key ]['description'] );
	}
	return $meta;
}

/**
 * Block widget content to place, keyed by widget area.
 *
 * Image URLs are built for the current site, so they never point at a
 * development host.
 *
 * @return array<string, string|string[]> Block markup per widget area; a list
 *                                         makes one widget per item.
 */
function buckzy_setup_widgets() {
	$badge = static function ( $file, $width, $alt ) {
		return sprintf(
			'<!-- wp:image {"width":"%1$dpx","sizeSlug":"full","linkDestination":"none"} -->' . "\n"
			. '<figure class="wp-block-image size-full is-resized"><img src="%2$s" alt="%3$s" style="width:%1$dpx"/></figure>' . "\n"
			. '<!-- /wp:image -->',
			$width,
			esc_url( get_theme_file_uri( 'assets/img/global/' . $file ) ),
			esc_attr( $alt )
		);
	};

	return array(
		'footer-legal'     => "<!-- wp:paragraph -->\n<p>"
			. esc_html__( 'Buckzy Payments Inc. is a cross-border payments network and embedded finance platform, registered with FINTRAC (No. M18404307). Buckzy Payments Limited is authorized by the FCA in the UK (No. 925620).', 'buckzy' )
			. "</p>\n<!-- /wp:paragraph -->",
		// One widget per badge: the Widgets screen and the Customizer show only
		// the first block of a block widget, so four blocks in one widget would
		// hide three of them (and drop them on save).
		'footer-awards'    => array(
			$badge( 'footer-image-1.png', 169, __( 'CX Top 20 Early Companies of 2021', 'buckzy' ) ),
			$badge( 'footer-image-2.png', 164, __( 'The Financial Technology Report: Top 50 FinancialTechnology CEOs of 2022', 'buckzy' ) ),
			$badge( 'footer-image-3.png', 164, __( 'Payments Reloaded: Best Cross-Border Payments Service of the Year 2021', 'buckzy' ) ),
			$badge( 'footer-image-4.png', 155, __( 'The Silicon Review: 50 Most Trustworthy Companies of 2022', 'buckzy' ) ),
		),
		'footer-copyright' => "<!-- wp:paragraph -->\n<p>"
			. esc_html__( '© 2026 Buckzy Payments, Inc. All rights reserved.', 'buckzy' )
			. "</p>\n<!-- /wp:paragraph -->",
	);
}
