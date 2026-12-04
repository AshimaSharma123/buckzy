<?php
/**
 * About Us page pattern helpers (Stage 5).
 *
 * The About patterns (patterns/about-*.php) call these to output ordinary
 * core block markup. Once a pattern is inserted, everything is edited in the
 * block editor; nothing here runs on the front end.
 *
 * Images: each slot names its file relative to assets/img/ (the About Us
 * exports are in assets/img/about-us/; the Join Buckzy icons reuse the Product
 * page's identical Frontier card icons). When the file exists an Image block is
 * output; otherwise a labelled placeholder (dashed, hatched box at the Figma
 * size). On the front end inc/images.php serves the WebP copy from
 * assets/img/optimized/ when one is listed in the manifest.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Image slot: an Image block when the export exists, otherwise a labelled placeholder.
 *
 * @param string $file     File path relative to assets/img/ (e.g. about-us/our-vision.png).
 * @param string $label    What the export shows and its Figma size (placeholder text).
 * @param string $modifier Slot modifier class (bz-about-slot--{modifier}).
 * @return string Block markup.
 */
function buckzy_about_image_block( $file, $label, $modifier ) {
	$class = 'bz-about-slot bz-about-slot--' . sanitize_html_class( $modifier );
	$open  = '<!-- wp:group {"className":"' . $class . '","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group ' . $class . '">';
	$close = '</div>' . "\n" . '<!-- /wp:group -->';

	$relative = 'assets/img/' . ltrim( $file, '/' );
	if ( file_exists( get_theme_file_path( $relative ) ) ) {
		$inner = '<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->' . "\n"
			. '<figure class="wp-block-image size-full"><img src="' . esc_url( get_theme_file_uri( $relative ) ) . '" alt=""/></figure>' . "\n"
			. '<!-- /wp:image -->';
	} else {
		$inner = '<!-- wp:paragraph {"className":"bz-about-slot__label"} -->' . "\n"
			. '<p class="bz-about-slot__label">' . esc_html(
				sprintf(
					/* translators: 1: file name, 2: description of the export. */
					__( 'PLACEHOLDER: %1$s (%2$s)', 'buckzy' ),
					$file,
					$label
				)
			) . '</p>' . "\n"
			. '<!-- /wp:paragraph -->';
	}

	return $open . $inner . $close;
}

/**
 * Feature card: icon slot, title and text (Powering and Join Buckzy sections).
 *
 * @param string $file  Icon path relative to assets/img/.
 * @param string $label Icon description for the placeholder.
 * @param string $title Card title.
 * @param string $text  Card text.
 * @return string Block markup.
 */
function buckzy_about_card_block( $file, $label, $title, $text ) {
	return '<!-- wp:group {"className":"bz-about-card","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bz-about-card">'
		. buckzy_about_image_block( $file, $label, 'icon' ) . "\n\n"
		. '<!-- wp:heading {"level":3,"className":"bz-about-card__title"} -->' . "\n"
		. '<h3 class="wp-block-heading bz-about-card__title">' . esc_html( $title ) . '</h3>' . "\n"
		. '<!-- /wp:heading -->' . "\n\n"
		. '<!-- wp:paragraph {"className":"bz-about-card__text"} -->' . "\n"
		. '<p class="bz-about-card__text">' . esc_html( $text ) . '</p>' . "\n"
		. '<!-- /wp:paragraph --></div>' . "\n"
		. '<!-- /wp:group -->';
}

/**
 * Vision or Mission block: small label, heading and text beside a photo.
 *
 * @param string $side  "media-right" (Vision) or "media-left" (Mission).
 * @param string $file  Photo path relative to assets/img/.
 * @param string $alt   Photo description for the placeholder.
 * @param string $label Small label above the heading.
 * @param string $title Heading.
 * @param string $text  Paragraph.
 * @return string Block markup.
 */
function buckzy_about_story_block( $side, $file, $alt, $label, $title, $text ) {
	$class = 'bz-about-story bz-about-story--' . sanitize_html_class( $side );
	$media = buckzy_about_image_block( $file, $alt, 'story' );
	$copy  = '<!-- wp:group {"className":"bz-about-story__text","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bz-about-story__text"><!-- wp:paragraph {"className":"bz-about-eyebrow"} -->' . "\n"
		. '<p class="bz-about-eyebrow">' . esc_html( $label ) . '</p>' . "\n"
		. '<!-- /wp:paragraph -->' . "\n\n"
		. '<!-- wp:heading {"className":"bz-about-story__title"} -->' . "\n"
		. '<h2 class="wp-block-heading bz-about-story__title">' . esc_html( $title ) . '</h2>' . "\n"
		. '<!-- /wp:heading -->' . "\n\n"
		. '<!-- wp:paragraph {"className":"bz-about-text"} -->' . "\n"
		. '<p class="bz-about-text">' . esc_html( $text ) . '</p>' . "\n"
		. '<!-- /wp:paragraph --></div>' . "\n"
		. '<!-- /wp:group -->';

	// Source order follows the Figma reading order (left column first).
	$columns = 'media-left' === $side ? $media . "\n\n" . $copy : $copy . "\n\n" . $media;

	return '<!-- wp:group {"align":"full","className":"' . $class . '","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group alignfull ' . $class . '"><!-- wp:group {"className":"bz-about-wrap bz-about-story__inner","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bz-about-wrap bz-about-story__inner">' . $columns . '</div>' . "\n"
		. '<!-- /wp:group --></div>' . "\n"
		. '<!-- /wp:group -->';
}
