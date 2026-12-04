<?php
/**
 * Team members (About Us > Our Leadership Team).
 *
 * - Post type "buckzy_team" (admin menu: Team Members). Each member: name
 *   (title), photo (featured image), role and LinkedIn URL (meta box), order
 *   (Page Attributes > Order, lowest first). Only published members are shown.
 * - Block "buckzy/team-members" (dynamic, server-rendered): outputs the
 *   member cards of the leadership slider. The About Us leadership pattern uses
 *   it, so adding, editing, reordering or deleting a member updates the page
 *   without editing the page itself.
 * - One-time seed: the four leaders from the Figma design, with their photos
 *   imported into the Media Library, created when no member exists yet.
 *
 * Slider behaviour: assets/js/about.js. Styles: assets/css/about.css.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BUCKZY_TEAM_POST_TYPE = 'buckzy_team';
const BUCKZY_TEAM_ROLE_META = '_buckzy_team_role';
const BUCKZY_TEAM_LINK_META = '_buckzy_team_linkedin';
const BUCKZY_TEAM_SEEDED    = 'buckzy_team_seeded';

/**
 * Register the post type.
 */
function buckzy_team_register_post_type() {
	register_post_type(
		BUCKZY_TEAM_POST_TYPE,
		array(
			'labels'              => array(
				'name'                  => __( 'Team Members', 'buckzy' ),
				'singular_name'         => __( 'Team Member', 'buckzy' ),
				'menu_name'             => __( 'Team Members', 'buckzy' ),
				'add_new'               => __( 'Add Member', 'buckzy' ),
				'add_new_item'          => __( 'Add Team Member', 'buckzy' ),
				'edit_item'             => __( 'Edit Team Member', 'buckzy' ),
				'new_item'              => __( 'New Team Member', 'buckzy' ),
				'view_item'             => __( 'View Team Member', 'buckzy' ),
				'search_items'          => __( 'Search Team Members', 'buckzy' ),
				'not_found'             => __( 'No team members found.', 'buckzy' ),
				'not_found_in_trash'    => __( 'No team members found in Trash.', 'buckzy' ),
				'all_items'             => __( 'All Team Members', 'buckzy' ),
				'featured_image'        => __( 'Photo', 'buckzy' ),
				'set_featured_image'    => __( 'Set photo', 'buckzy' ),
				'remove_featured_image' => __( 'Remove photo', 'buckzy' ),
				'use_featured_image'    => __( 'Use as photo', 'buckzy' ),
			),
			'description'         => __( 'People shown in the "Our Leadership Team" slider on the About Us page.', 'buckzy' ),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => false, // Classic edit screen: name, photo, role, LinkedIn, order.
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-groups',
			'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'buckzy_team_register_post_type' );

/**
 * "Full name" placeholder for the title field.
 *
 * @param string  $text Placeholder.
 * @param WP_Post $post Post.
 * @return string
 */
function buckzy_team_title_placeholder( $text, $post ) {
	return BUCKZY_TEAM_POST_TYPE === $post->post_type ? __( 'Full name', 'buckzy' ) : $text;
}
add_filter( 'enter_title_here', 'buckzy_team_title_placeholder', 10, 2 );

/**
 * Meta box: role and LinkedIn URL.
 */
function buckzy_team_add_meta_box() {
	add_meta_box( 'buckzy-team-details', __( 'Member details', 'buckzy' ), 'buckzy_team_meta_box', BUCKZY_TEAM_POST_TYPE, 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'buckzy_team_add_meta_box' );

/**
 * Meta box output.
 *
 * @param WP_Post $post Post.
 */
function buckzy_team_meta_box( $post ) {
	wp_nonce_field( 'buckzy_team_save', 'buckzy_team_nonce' );
	$role = (string) get_post_meta( $post->ID, BUCKZY_TEAM_ROLE_META, true );
	$link = (string) get_post_meta( $post->ID, BUCKZY_TEAM_LINK_META, true );
	?>
	<p>
		<label for="buckzy-team-role"><strong><?php esc_html_e( 'Role / job title', 'buckzy' ); ?></strong></label><br>
		<input type="text" id="buckzy-team-role" name="buckzy_team_role" class="widefat" value="<?php echo esc_attr( $role ); ?>" placeholder="<?php esc_attr_e( 'e.g. Chief Operating Officer', 'buckzy' ); ?>">
	</p>
	<p>
		<label for="buckzy-team-linkedin"><strong><?php esc_html_e( 'LinkedIn profile URL', 'buckzy' ); ?></strong></label><br>
		<input type="url" id="buckzy-team-linkedin" name="buckzy_team_linkedin" class="widefat" value="<?php echo esc_attr( $link ); ?>" placeholder="https://www.linkedin.com/in/...">
		<span class="description"><?php esc_html_e( 'When filled in, the LinkedIn icon links to this profile (opens in a new tab). When empty, the icon is shown without a link.', 'buckzy' ); ?></span>
	</p>
	<p class="description">
		<?php esc_html_e( 'Photo: use "Set photo" in the sidebar (shown 306 x 248, cropped to fill; upload at least 612 x 496). Order: Page Attributes > Order, lowest first.', 'buckzy' ); ?>
	</p>
	<?php
}

/**
 * Save role and LinkedIn URL.
 *
 * @param int $post_id Post ID.
 */
function buckzy_team_save_meta( $post_id ) {
	if ( ! isset( $_POST['buckzy_team_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['buckzy_team_nonce'] ) ), 'buckzy_team_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$role = isset( $_POST['buckzy_team_role'] ) ? sanitize_text_field( wp_unslash( $_POST['buckzy_team_role'] ) ) : '';
	$link = isset( $_POST['buckzy_team_linkedin'] ) ? esc_url_raw( trim( wp_unslash( $_POST['buckzy_team_linkedin'] ) ), array( 'https', 'http' ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- esc_url_raw().
	update_post_meta( $post_id, BUCKZY_TEAM_ROLE_META, $role );
	update_post_meta( $post_id, BUCKZY_TEAM_LINK_META, $link );
}
add_action( 'save_post_' . BUCKZY_TEAM_POST_TYPE, 'buckzy_team_save_meta' );

/**
 * Admin list columns: photo, role, LinkedIn, order.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function buckzy_team_columns( $columns ) {
	return array(
		'cb'              => $columns['cb'],
		'buckzy_photo'    => __( 'Photo', 'buckzy' ),
		'title'           => __( 'Name', 'buckzy' ),
		'buckzy_role'     => __( 'Role', 'buckzy' ),
		'buckzy_linkedin' => __( 'LinkedIn', 'buckzy' ),
		'buckzy_order'    => __( 'Order', 'buckzy' ),
		'date'            => $columns['date'],
	);
}
add_filter( 'manage_' . BUCKZY_TEAM_POST_TYPE . '_posts_columns', 'buckzy_team_columns' );

/**
 * Admin list column values.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function buckzy_team_column_value( $column, $post_id ) {
	if ( 'buckzy_photo' === $column ) {
		echo get_the_post_thumbnail( $post_id, array( 60, 60 ), array( 'style' => 'width:60px;height:48px;object-fit:cover;border-radius:3px' ) );
	} elseif ( 'buckzy_role' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, BUCKZY_TEAM_ROLE_META, true ) );
	} elseif ( 'buckzy_linkedin' === $column ) {
		$link = (string) get_post_meta( $post_id, BUCKZY_TEAM_LINK_META, true );
		echo $link ? '<a href="' . esc_url( $link ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Profile', 'buckzy' ) . '</a>' : '&mdash;';
	} elseif ( 'buckzy_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_' . BUCKZY_TEAM_POST_TYPE . '_posts_custom_column', 'buckzy_team_column_value', 10, 2 );

/**
 * Admin list: sorted by Order, then name (same order as the page).
 *
 * @param WP_Query $query Query.
 */
function buckzy_team_admin_order( $query ) {
	if ( is_admin() && $query->is_main_query() && BUCKZY_TEAM_POST_TYPE === $query->get( 'post_type' ) && ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
}
add_action( 'pre_get_posts', 'buckzy_team_admin_order' );

/**
 * Published members in display order.
 *
 * @return WP_Post[]
 */
function buckzy_team_members() {
	return get_posts(
		array(
			'post_type'      => BUCKZY_TEAM_POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			'no_found_rows'  => true,
		)
	);
}

/**
 * Render the member cards (block render callback).
 *
 * @return string
 */
function buckzy_team_render() {
	$members = buckzy_team_members();
	if ( ! $members ) {
		if ( current_user_can( 'edit_posts' ) && ( is_admin() || wp_is_serving_rest_request() ) ) {
			return '<p class="bz-about-leaders__empty">' . esc_html__( 'No published team members yet. Add them under Team Members in the dashboard.', 'buckzy' ) . '</p>';
		}
		return '';
	}

	$cards = '';
	foreach ( $members as $member ) {
		$name  = get_the_title( $member );
		$role  = (string) get_post_meta( $member->ID, BUCKZY_TEAM_ROLE_META, true );
		$link  = (string) get_post_meta( $member->ID, BUCKZY_TEAM_LINK_META, true );
		$photo = get_the_post_thumbnail(
			$member,
			'medium_large',
			array(
				'alt'     => '',
				'loading' => 'lazy',
				'sizes'   => '(min-width: 1280px) 306px, (min-width: 768px) 50vw, 100vw',
			)
		);

		if ( $link ) {
			$icon = sprintf(
				'<a class="bz-about-leader__linkedin" href="%1$s" target="_blank" rel="noopener noreferrer"><span class="screen-reader-text">%2$s</span></a>',
				esc_url( $link ),
				/* translators: %s: person's name. */
				esc_html( sprintf( __( '%s on LinkedIn (opens in a new tab)', 'buckzy' ), $name ) )
			);
		} else {
			$icon = '<span class="bz-about-leader__linkedin" aria-hidden="true"></span>';
		}

		$cards .= '<div class="bz-about-leader">'
			. '<div class="bz-about-slot bz-about-slot--photo">' . ( $photo ? $photo : '' ) . '</div>'
			. '<div class="bz-about-leader__meta"><div class="bz-about-leader__text">'
			. '<h3 class="bz-about-leader__name">' . esc_html( $name ) . '</h3>'
			. ( '' !== $role ? '<p class="bz-about-leader__role">' . esc_html( $role ) . '</p>' : '' )
			. '</div>' . $icon . '</div>'
			. '</div>';
	}

	return '<div class="wp-block-buckzy-team-members bz-about-leaders__viewport">'
		. '<div class="bz-about-leaders__grid">' . $cards . '</div>'
		. '</div>';
}

/**
 * Register the dynamic block (editor preview through ServerSideRender).
 */
function buckzy_team_register_block() {
	// Editor previews of the theme's server-rendered blocks (team members, newsletter form).
	wp_register_script(
		'buckzy-server-blocks-editor',
		BUCKZY_URI . '/assets/js/server-blocks-editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-i18n', 'wp-block-editor', 'wp-components' ),
		buckzy_asset_version( '/assets/js/server-blocks-editor.js' ),
		true
	);
	register_block_type(
		'buckzy/team-members',
		array(
			'api_version'     => 3,
			'title'           => __( 'Buckzy team members', 'buckzy' ),
			'category'        => 'widgets',
			'editor_script'   => 'buckzy-server-blocks-editor',
			'render_callback' => 'buckzy_team_render',
			'supports'        => array( 'html' => false ),
		)
	);
}
add_action( 'init', 'buckzy_team_register_block' );

/**
 * One-time seed: the four leaders from the design, with photos imported into
 * the Media Library. Runs once, only when no team member exists (any status),
 * for a user who can upload files.
 *
 * @return string Outcome: done, created, skipped, failed.
 */
function buckzy_team_seed() {
	if ( get_option( BUCKZY_TEAM_SEEDED ) ) {
		return 'done';
	}
	$existing = get_posts(
		array(
			'post_type'      => BUCKZY_TEAM_POST_TYPE,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	if ( $existing ) {
		update_option( BUCKZY_TEAM_SEEDED, 'skipped-existing', false );
		return 'skipped';
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';

	$people = array(
		array( 'Abdul K Naushad', 'President and CEO', 'abdul-k-naushad' ),
		array( 'Marcelo Bernal', 'President/CRO', 'marcelo' ),
		array( 'Carlos Garcia', 'Chief Operating Officer', 'carlos' ),
		array( 'Sha Kader', 'Chief Product Officer', 'sha-kader' ),
	);
	$created = 0;
	foreach ( $people as $index => $person ) {
		$post_id = wp_insert_post(
			array(
				'post_type'   => BUCKZY_TEAM_POST_TYPE,
				'post_status' => 'publish',
				'post_title'  => $person[0],
				'menu_order'  => ( $index + 1 ) * 10,
				'meta_input'  => array(
					BUCKZY_TEAM_ROLE_META => $person[1],
					BUCKZY_TEAM_LINK_META => '',
				),
			),
			true
		);
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}
		++$created;

		// Smallest good copy: the optimized WebP (2x the shown size), else the PNG export.
		$source = get_theme_file_path( 'assets/img/optimized/about-us/' . $person[2] . '.webp' );
		if ( ! file_exists( $source ) ) {
			$source = get_theme_file_path( 'assets/img/about-us/' . $person[2] . '.png' );
		}
		if ( ! file_exists( $source ) ) {
			continue;
		}
		$upload = wp_upload_bits( 'team-' . basename( $source ), null, (string) file_get_contents( $source ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		if ( ! empty( $upload['error'] ) ) {
			continue;
		}
		$type          = wp_check_filetype( $upload['file'] );
		$attachment_id = wp_insert_attachment(
			array(
				'post_mime_type' => $type['type'],
				'post_title'     => $person[0],
				'post_status'    => 'inherit',
			),
			$upload['file'],
			$post_id
		);
		if ( $attachment_id && ! is_wp_error( $attachment_id ) ) {
			wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
			set_post_thumbnail( $post_id, $attachment_id );
		}
	}

	update_option( BUCKZY_TEAM_SEEDED, $created ? 'created' : 'failed', false );
	return $created ? 'created' : 'failed';
}

/**
 * Run the seed on the first admin page load by a user who can upload files.
 */
function buckzy_team_maybe_seed() {
	if ( ! get_option( BUCKZY_TEAM_SEEDED ) && current_user_can( 'upload_files' ) && current_user_can( 'publish_posts' ) ) {
		buckzy_team_seed();
	}
}
add_action( 'admin_init', 'buckzy_team_maybe_seed' );
