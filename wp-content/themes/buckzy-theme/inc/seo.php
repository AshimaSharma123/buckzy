<?php
/**
 * SEO title and meta description per page or post (WordPress-native).
 *
 * - Storage: two post meta fields, `_buckzy_seo_title` and
 *   `_buckzy_seo_description`, edited in the "SEO title and description" box
 *   on the page/post edit screen. Empty fields fall back to WordPress core
 *   (title "Page – Site title", no description), exactly as before.
 * - Title: core's `title-tag` support stays in charge of the single <title>
 *   element; the theme only supplies its text through `pre_get_document_title`.
 * - Description: one <meta name="description"> in wp_head, only on a single
 *   page or post that has a description. Blog posts without one use their
 *   excerpt. The blog listing (Posts page) uses the Posts page's fields.
 * - SEO plugins: when Yoast, Rank Math, All in One SEO, SEOPress, The SEO
 *   Framework, Squirrly or Slim SEO is active (or the `buckzy_seo_enabled`
 *   filter returns false), the theme outputs nothing and hides its box, so the
 *   plugin's own titles and descriptions are never duplicated or overridden.
 * - WPML: both fields are marked "translate" in wpml-config.xml, so every
 *   language version of a page has its own title and description.
 *
 * Nothing here adds canonical, robots, Open Graph, hreflang or schema tags.
 * See docs/SEO-METADATA.md.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Post meta key: SEO title (the full <title> text). */
const BUCKZY_SEO_TITLE_META = '_buckzy_seo_title';

/** Post meta key: meta description. */
const BUCKZY_SEO_DESCRIPTION_META = '_buckzy_seo_description';

/**
 * Post types that get the fields.
 *
 * @return string[]
 */
function buckzy_seo_post_types() {
	return (array) apply_filters( 'buckzy_seo_post_types', array( 'page', 'post' ) );
}

/**
 * Whether a dedicated SEO plugin is active (it then owns titles and descriptions).
 *
 * @return bool
 */
function buckzy_seo_plugin_active() {
	$constants = array(
		'WPSEO_VERSION',              // Yoast SEO.
		'RANK_MATH_VERSION',          // Rank Math.
		'AIOSEO_VERSION',             // All in One SEO.
		'SEOPRESS_VERSION',           // SEOPress.
		'THE_SEO_FRAMEWORK_VERSION',  // The SEO Framework.
		'SQ_VERSION',                 // Squirrly SEO.
		'SLIM_SEO_VER',               // Slim SEO.
	);
	foreach ( $constants as $constant ) {
		if ( defined( $constant ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Whether the theme should manage titles and descriptions.
 *
 * Filter `buckzy_seo_enabled` to switch it off (for example when another tool
 * manages metadata).
 *
 * @return bool
 */
function buckzy_seo_enabled() {
	return (bool) apply_filters( 'buckzy_seo_enabled', ! buckzy_seo_plugin_active() );
}

/**
 * Clean a value to one line of plain text.
 *
 * @param string $value Raw value.
 * @return string
 */
function buckzy_seo_clean( $value ) {
	$value = wp_strip_all_tags( (string) $value, true );
	return trim( preg_replace( '/\s+/u', ' ', $value ) );
}

/**
 * Register the meta fields (also exposed to the REST API for editors and
 * translation tools; only users who can edit the post may change them).
 */
function buckzy_seo_register_meta() {
	foreach ( buckzy_seo_post_types() as $post_type ) {
		foreach ( array( BUCKZY_SEO_TITLE_META, BUCKZY_SEO_DESCRIPTION_META ) as $key ) {
			register_post_meta(
				$post_type,
				$key,
				array(
					'type'              => 'string',
					'single'            => true,
					'default'           => '',
					'show_in_rest'      => true,
					'sanitize_callback' => 'buckzy_seo_clean',
					'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
						return current_user_can( 'edit_post', $post_id );
					},
				)
			);
		}
	}
}
add_action( 'init', 'buckzy_seo_register_meta' );

/**
 * The SEO value of the current singular page or post, or ''.
 *
 * @param string $key Meta key.
 * @return string
 */
function buckzy_seo_current_value( $key ) {
	if ( ! buckzy_seo_enabled() ) {
		return '';
	}
	// The blog listing (Settings > Reading > Posts page) uses that page's fields,
	// on every page of the listing.
	if ( is_home() && get_option( 'page_for_posts' ) ) {
		return buckzy_seo_clean( get_post_meta( (int) get_option( 'page_for_posts' ), $key, true ) );
	}
	if ( ! is_singular( buckzy_seo_post_types() ) ) {
		return '';
	}
	$post_id = (int) get_queried_object_id();
	if ( ! $post_id ) {
		return '';
	}
	$value = buckzy_seo_clean( get_post_meta( $post_id, $key, true ) );
	// Blog posts without a description: the excerpt (written or automatic), max ~155 characters.
	if ( '' === $value && BUCKZY_SEO_DESCRIPTION_META === $key && 'post' === get_post_type( $post_id ) ) {
		$value = buckzy_seo_clean( get_the_excerpt( $post_id ) );
		if ( mb_strlen( $value ) > 155 ) {
			$value = rtrim( mb_substr( $value, 0, 154 ), " ,.;:-" ) . '…';
		}
	}
	return $value;
}

/**
 * Title: replace core's generated text when the page has an SEO title.
 * Core still prints the one <title> element (title-tag support).
 *
 * @param string $title Title from earlier filters ('' = core builds it).
 * @return string
 */
function buckzy_seo_document_title( $title ) {
	if ( '' !== (string) $title ) {
		return $title; // Something else already supplied a title.
	}
	$custom = buckzy_seo_current_value( BUCKZY_SEO_TITLE_META );
	// A returned title skips core's own formatting, so escape it here as core does.
	return '' !== $custom ? esc_html( $custom ) : $title;
}
add_filter( 'pre_get_document_title', 'buckzy_seo_document_title', 20 );

/**
 * Description: one meta tag, only when the page has a description.
 */
function buckzy_seo_meta_description() {
	$description = buckzy_seo_current_value( BUCKZY_SEO_DESCRIPTION_META );
	if ( '' === $description ) {
		return;
	}
	printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $description ) );
}
// Priority 1: next to core's title (priority 1) at the top of <head>.
add_action( 'wp_head', 'buckzy_seo_meta_description', 1 );

/*
 * ---------------------------------------------------------------------------
 * Edit screen box
 * ---------------------------------------------------------------------------
 */

/**
 * Add the "SEO title and description" box (works in the block editor as a
 * meta box below the content).
 */
function buckzy_seo_add_meta_box() {
	if ( ! buckzy_seo_enabled() ) {
		return;
	}
	add_meta_box(
		'buckzy-seo',
		__( 'SEO title and description', 'buckzy' ),
		'buckzy_seo_render_meta_box',
		buckzy_seo_post_types(),
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'buckzy_seo_add_meta_box' );

/**
 * Box content.
 *
 * @param WP_Post $post Post being edited.
 */
function buckzy_seo_render_meta_box( $post ) {
	wp_nonce_field( 'buckzy_seo_save', 'buckzy_seo_nonce' );
	$title       = (string) get_post_meta( $post->ID, BUCKZY_SEO_TITLE_META, true );
	$description = (string) get_post_meta( $post->ID, BUCKZY_SEO_DESCRIPTION_META, true );
	?>
	<p>
		<label for="buckzy-seo-title"><strong><?php esc_html_e( 'SEO title', 'buckzy' ); ?></strong></label><br />
		<input type="text" id="buckzy-seo-title" name="buckzy_seo_title" class="widefat" value="<?php echo esc_attr( $title ); ?>" maxlength="120" />
		<span class="description">
			<?php
			printf(
				/* translators: %d: current number of characters. */
				esc_html__( 'The full browser and search result title, including "Buckzy". Aim for 50-60 characters (now %d). Leave empty to use "Page title – Site title".', 'buckzy' ),
				(int) mb_strlen( $title )
			);
			?>
		</span>
	</p>
	<p>
		<label for="buckzy-seo-description"><strong><?php esc_html_e( 'Meta description', 'buckzy' ); ?></strong></label><br />
		<textarea id="buckzy-seo-description" name="buckzy_seo_description" class="widefat" rows="3" maxlength="320"><?php echo esc_textarea( $description ); ?></textarea>
		<span class="description">
			<?php
			printf(
				/* translators: %d: current number of characters. */
				esc_html__( 'Shown under the title in search results. Aim for 140-160 characters (now %d). Leave empty for no description.', 'buckzy' ),
				(int) mb_strlen( $description )
			);
			?>
		</span>
	</p>
	<?php
}

/**
 * Save the box. Empty fields are removed so core's defaults apply.
 *
 * @param int $post_id Post ID.
 */
function buckzy_seo_save_meta_box( $post_id ) {
	if ( ! isset( $_POST['buckzy_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['buckzy_seo_nonce'] ) ), 'buckzy_seo_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! in_array( get_post_type( $post_id ), buckzy_seo_post_types(), true ) ) {
		return;
	}

	$fields = array(
		BUCKZY_SEO_TITLE_META       => 'buckzy_seo_title',
		BUCKZY_SEO_DESCRIPTION_META => 'buckzy_seo_description',
	);
	foreach ( $fields as $key => $field ) {
		if ( ! isset( $_POST[ $field ] ) ) {
			continue;
		}
		$value = buckzy_seo_clean( wp_unslash( $_POST[ $field ] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Cleaned by buckzy_seo_clean().
		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post', 'buckzy_seo_save_meta_box' );
