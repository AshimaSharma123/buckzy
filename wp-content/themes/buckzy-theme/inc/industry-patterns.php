<?php
/**
 * Block markup helpers for the Industry Solutions patterns (patterns/industry-*.php).
 *
 * The nine industry sections share three layouts, so their markup is built
 * here once and each pattern file only holds its own Figma text. The output is
 * ordinary block markup (groups, headings, paragraphs, images, buttons): once
 * a pattern is inserted, every part is edited in the block editor as usual.
 *
 * Images: the Figma exports are in assets/img/industries/ (file names are
 * set in each pattern). When the file exists an Image block is output; when it
 * does not, a labelled placeholder group is output instead (same convention as
 * the Product page). To use an export later on an existing page:
 * delete the PLACEHOLDER paragraph and add an Image block inside the same group.
 *
 * See docs/INDUSTRY-IMPLEMENTATION.md.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Image or labelled placeholder inside a sizing group.
 *
 * @param string $file     File name in assets/img/industries/.
 * @param string $label    Placeholder text (what the export is and its Figma size).
 * @param string $modifier Slot modifier, e.g. "media" or "icon".
 * @return string Block markup.
 */
function buckzy_industry_image_block( $file, $label, $modifier ) {
	$class = 'bz-industry-slot bz-industry-slot--' . sanitize_html_class( $modifier );
	$open  = '<!-- wp:group {"className":"' . $class . '","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group ' . $class . '">';
	$close = '</div>' . "\n" . '<!-- /wp:group -->';

	$relative = 'assets/img/industries/' . $file;
	if ( file_exists( get_theme_file_path( $relative ) ) ) {
		$inner = '<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->' . "\n"
			. '<figure class="wp-block-image size-full"><img src="' . esc_url( get_theme_file_uri( $relative ) ) . '" alt=""/></figure>' . "\n"
			. '<!-- /wp:image -->';
	} else {
		$inner = '<!-- wp:paragraph {"className":"bz-industry-slot__label"} -->' . "\n"
			. '<p class="bz-industry-slot__label">' . esc_html(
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
 * Button without a destination (decision D7): looks as designed, not a link.
 *
 * @param string $label   Button text.
 * @param string $justify Flex justification, "left" or "center".
 * @return string Block markup.
 */
function buckzy_industry_button_block( $label, $justify = 'left' ) {
	$layout = 'center' === $justify ? '{"layout":{"type":"flex","justifyContent":"center"}}' : '';
	return '<!-- wp:buttons ' . ( $layout ? $layout . ' ' : '' ) . '-->' . "\n"
		. '<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-bz-primary"} -->' . "\n"
		. '<div class="wp-block-button is-style-bz-primary"><a class="wp-block-button__link wp-element-button">' . esc_html( $label ) . '</a></div>' . "\n"
		. '<!-- /wp:button --></div>' . "\n"
		. '<!-- /wp:buttons -->';
}

/**
 * Section label, heading and intro.
 *
 * @param string $label Small label above the heading.
 * @param string $title Heading text.
 * @param string $intro Intro paragraph.
 * @param int    $level Heading level.
 * @param string $extra Extra class for the group (e.g. alignment).
 * @return string Block markup.
 */
function buckzy_industry_head_block( $label, $title, $intro, $level = 2, $extra = '' ) {
	$class   = trim( 'bz-industry-head ' . $extra );
	$heading = 2 === $level ? '{"className":"bz-industry-title"}' : '{"level":' . (int) $level . ',"className":"bz-industry-title"}';
	$tag     = 'h' . (int) $level;

	return '<!-- wp:group {"className":"' . $class . '","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group ' . $class . '"><!-- wp:paragraph {"className":"bz-industry-label"} -->' . "\n"
		. '<p class="bz-industry-label">' . esc_html( $label ) . '</p>' . "\n"
		. '<!-- /wp:paragraph -->' . "\n\n"
		. '<!-- wp:heading ' . $heading . ' -->' . "\n"
		. '<' . $tag . ' class="wp-block-heading bz-industry-title">' . esc_html( $title ) . '</' . $tag . '>' . "\n"
		. '<!-- /wp:heading -->' . "\n\n"
		. '<!-- wp:paragraph {"className":"bz-industry-lead"} -->' . "\n"
		. '<p class="bz-industry-lead">' . esc_html( $intro ) . '</p>' . "\n"
		. '<!-- /wp:paragraph --></div>' . "\n"
		. '<!-- /wp:group -->';
}

/**
 * One industry section (Figma Final > Industry Solutions 1743:1849).
 *
 * Layouts (DOM order is also the stacked order on small screens):
 * - media-left:  label, heading, intro and illustration on the left; features and button on the right.
 * - media-right: label, heading, intro, features and button on the left; illustration on the right.
 * - centered:    centred label, heading and intro; illustration left, features and button right.
 *
 * @param array $args {
 *     @type string $anchor   Section id (approved anchor).
 *     @type string $key      CSS modifier (bz-industry--{key}).
 *     @type string $layout   media-left, media-right or centered.
 *     @type string $tint     "", "tint" (#f7fcff) or "tint-blue" (#f3f6ff).
 *     @type string $label    Label above the heading.
 *     @type string $title    Heading.
 *     @type string $intro    Intro paragraph.
 *     @type array  $features Four arrays of [ title, text ].
 *     @type string $button   Button text.
 *     @type string $media    Placeholder description of the illustration export.
 *     @type string $image    Illustration file in assets/img/industries/.
 *     @type array  $icons    Four feature icon files in assets/img/industries/, in feature order.
 * }
 * @return string Block markup.
 */
function buckzy_industry_section_markup( $args ) {
	$key     = sanitize_html_class( $args['key'] );
	$layout  = sanitize_html_class( $args['layout'] );
	$classes = 'bz-industry-section bz-industry-section--' . $layout . ' bz-industry--' . $key;
	if ( ! empty( $args['tint'] ) ) {
		$classes .= ' bz-industry-section--' . sanitize_html_class( $args['tint'] );
	}

	$head = buckzy_industry_head_block(
		$args['label'],
		$args['title'],
		$args['intro'],
		2,
		'centered' === $args['layout'] ? 'bz-industry-head--center' : ''
	);

	$media = '<!-- wp:group {"className":"bz-industry-section__media","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bz-industry-section__media">'
		. buckzy_industry_image_block( $args['image'], $args['media'], 'media' )
		. '</div>' . "\n"
		. '<!-- /wp:group -->';

	$features = '';
	foreach ( array_values( $args['features'] ) as $index => $feature ) {
		$features .= '<!-- wp:group {"className":"bz-industry-feature","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group bz-industry-feature">'
			. buckzy_industry_image_block(
				$args['icons'][ $index ],
				sprintf(
					/* translators: %s: feature title. */
					__( 'icon for "%s", 24 x 24', 'buckzy' ),
					$feature[0]
				),
				'icon'
			) . "\n\n"
			. '<!-- wp:heading {"level":3,"className":"bz-industry-feature__title"} -->' . "\n"
			. '<h3 class="wp-block-heading bz-industry-feature__title">' . esc_html( $feature[0] ) . '</h3>' . "\n"
			. '<!-- /wp:heading -->' . "\n\n"
			. '<!-- wp:paragraph {"className":"bz-industry-feature__text"} -->' . "\n"
			. '<p class="bz-industry-feature__text">' . esc_html( $feature[1] ) . '</p>' . "\n"
			. '<!-- /wp:paragraph --></div>' . "\n"
			. '<!-- /wp:group -->' . "\n\n";
	}

	$body = '<!-- wp:group {"className":"bz-industry-section__body","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bz-industry-section__body"><!-- wp:group {"className":"bz-industry-features","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bz-industry-features">' . $features . '</div>' . "\n"
		. '<!-- /wp:group -->' . "\n\n"
		. buckzy_industry_button_block( $args['button'] )
		. '</div>' . "\n"
		. '<!-- /wp:group -->';

	// DOM order = reading order when the columns stack.
	$parts = 'media-right' === $args['layout']
		? array( $head, $body, $media )
		: array( $head, $media, $body );

	return '<!-- wp:group {"anchor":"' . esc_attr( $args['anchor'] ) . '","align":"full","className":"' . $classes . '","layout":{"type":"default"}} -->' . "\n"
		. '<div id="' . esc_attr( $args['anchor'] ) . '" class="wp-block-group alignfull ' . $classes . '"><!-- wp:group {"className":"bz-industry-wrap bz-industry-section__inner","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bz-industry-wrap bz-industry-section__inner">'
		. implode( "\n\n", $parts )
		. '</div>' . "\n"
		. '<!-- /wp:group --></div>' . "\n"
		. '<!-- /wp:group -->';
}
