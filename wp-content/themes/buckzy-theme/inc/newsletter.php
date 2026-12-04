<?php
/**
 * Newsletter sign-up form (newsletter band, pattern buckzy/newsletter-band).
 *
 * - Block "buckzy/newsletter-form" (dynamic, server-rendered): the white field
 *   with the email input and the Subscribe button, as a real form. It works on
 *   any page the band is placed on.
 * - The form posts to admin-post.php (action "buckzy_subscribe"), works for
 *   visitors who are not logged in, and redirects back to the same page with a
 *   status shown under the field (?bz_subscribe=...#bz-newsletter).
 * - Protection: WordPress nonce, hidden honeypot field, email validation, one
 *   entry per address (repeat sign-ups are reported as already subscribed).
 * - Subscribers are stored as the private post type "buckzy_subscriber"
 *   (dashboard menu: Subscribers), with the page they signed up on. Nothing
 *   is emailed to anyone; connect a mailing service separately if needed.
 *
 * Styles: assets/css/newsletter.css.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BUCKZY_SUBSCRIBER_POST_TYPE = 'buckzy_subscriber';
const BUCKZY_SUBSCRIBER_PAGE_META = '_buckzy_subscriber_page';
const BUCKZY_SUBSCRIBE_ACTION     = 'buckzy_subscribe';

/**
 * Register the subscriber post type (dashboard list only, never public).
 */
function buckzy_subscriber_register_post_type() {
	register_post_type(
		BUCKZY_SUBSCRIBER_POST_TYPE,
		array(
			'labels'              => array(
				'name'               => __( 'Subscribers', 'buckzy' ),
				'singular_name'      => __( 'Subscriber', 'buckzy' ),
				'menu_name'          => __( 'Subscribers', 'buckzy' ),
				'all_items'          => __( 'All Subscribers', 'buckzy' ),
				'add_new'            => __( 'Add Subscriber', 'buckzy' ),
				'add_new_item'       => __( 'Add Subscriber', 'buckzy' ),
				'edit_item'          => __( 'Edit Subscriber', 'buckzy' ),
				'search_items'       => __( 'Search Subscribers', 'buckzy' ),
				'not_found'          => __( 'No subscribers yet.', 'buckzy' ),
				'not_found_in_trash' => __( 'No subscribers in Trash.', 'buckzy' ),
			),
			'description'         => __( 'Email addresses from the newsletter sign-up form.', 'buckzy' ),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_position'       => 22,
			'menu_icon'           => 'dashicons-email-alt',
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'buckzy_subscriber_register_post_type' );

/**
 * "Email address" placeholder for the title field.
 *
 * @param string  $text Placeholder.
 * @param WP_Post $post Post.
 * @return string
 */
function buckzy_subscriber_title_placeholder( $text, $post ) {
	return BUCKZY_SUBSCRIBER_POST_TYPE === $post->post_type ? __( 'Email address', 'buckzy' ) : $text;
}
add_filter( 'enter_title_here', 'buckzy_subscriber_title_placeholder', 10, 2 );

/**
 * Admin list columns: email, sign-up page, date.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function buckzy_subscriber_columns( $columns ) {
	return array(
		'cb'          => $columns['cb'],
		'title'       => __( 'Email', 'buckzy' ),
		'buckzy_page' => __( 'Signed up on', 'buckzy' ),
		'date'        => __( 'Date', 'buckzy' ),
	);
}
add_filter( 'manage_' . BUCKZY_SUBSCRIBER_POST_TYPE . '_posts_columns', 'buckzy_subscriber_columns' );

/**
 * Admin list column values.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function buckzy_subscriber_column_value( $column, $post_id ) {
	if ( 'buckzy_page' !== $column ) {
		return;
	}
	$url = (string) get_post_meta( $post_id, BUCKZY_SUBSCRIBER_PAGE_META, true );
	echo $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( wp_parse_url( $url, PHP_URL_PATH ) ? wp_parse_url( $url, PHP_URL_PATH ) : $url ) . '</a>' : '&mdash;';
}
add_action( 'manage_' . BUCKZY_SUBSCRIBER_POST_TYPE . '_posts_custom_column', 'buckzy_subscriber_column_value', 10, 2 );

/**
 * Whether an address is already stored (any status except trash).
 *
 * @param string $email Email address (lower case).
 * @return bool
 */
function buckzy_subscriber_exists( $email ) {
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- One indexed lookup, no caching needed.
	return (bool) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_status <> 'trash' AND LOWER(post_title) = %s LIMIT 1",
			BUCKZY_SUBSCRIBER_POST_TYPE,
			$email
		)
	);
}

/**
 * Handle a form submission, then redirect back to the page with a status.
 */
function buckzy_subscribe_handle() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified below.
	$back = ! empty( $_POST['bz_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['bz_redirect'] ) ) : (string) wp_get_referer();
	$back = wp_validate_redirect( $back, home_url( '/' ) );
	$back = remove_query_arg( 'bz_subscribe', strtok( $back, '#' ) );

	$status = 'error';
	if ( ! isset( $_POST['bz_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bz_nonce'] ) ), BUCKZY_SUBSCRIBE_ACTION ) ) {
		$status = 'expired';
	} elseif ( ! empty( $_POST['bz_website'] ) ) {
		$status = 'success'; // Honeypot filled in: a bot. Pretend it worked, store nothing.
	} else {
		$email = isset( $_POST['bz_email'] ) ? strtolower( sanitize_email( wp_unslash( $_POST['bz_email'] ) ) ) : '';
		if ( '' === $email || ! is_email( $email ) ) {
			$status = 'invalid';
		} elseif ( buckzy_subscriber_exists( $email ) ) {
			$status = 'exists';
		} else {
			$id     = wp_insert_post(
				array(
					'post_type'   => BUCKZY_SUBSCRIBER_POST_TYPE,
					'post_status' => 'publish',
					'post_title'  => $email,
					'meta_input'  => array( BUCKZY_SUBSCRIBER_PAGE_META => $back ),
				),
				true
			);
			$status = ( $id && ! is_wp_error( $id ) ) ? 'success' : 'error';
			if ( 'success' === $status ) {
				/**
				 * Fires after a new newsletter subscriber is stored, for example
				 * to pass the address to a mailing service.
				 *
				 * @param string $email   Email address.
				 * @param int    $post_id Subscriber post ID.
				 */
				do_action( 'buckzy_newsletter_subscribed', $email, (int) $id );
			}
		}
	}
	// phpcs:enable

	wp_safe_redirect( add_query_arg( 'bz_subscribe', $status, $back ) . '#bz-newsletter', 303 );
	exit;
}
add_action( 'admin_post_nopriv_' . BUCKZY_SUBSCRIBE_ACTION, 'buckzy_subscribe_handle' );
add_action( 'admin_post_' . BUCKZY_SUBSCRIBE_ACTION, 'buckzy_subscribe_handle' );

/**
 * Status message for ?bz_subscribe=..., or '' when there is none.
 *
 * @return array{0: string, 1: string} Message and type (success / error), or two empty strings.
 */
function buckzy_subscribe_status() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
	$status   = isset( $_GET['bz_subscribe'] ) ? sanitize_key( wp_unslash( $_GET['bz_subscribe'] ) ) : '';
	$messages = array(
		'success' => array( __( 'Thank you for subscribing!', 'buckzy' ), 'success' ),
		'exists'  => array( __( 'This email address is already subscribed.', 'buckzy' ), 'success' ),
		'invalid' => array( __( 'Please enter a valid email address.', 'buckzy' ), 'error' ),
		'expired' => array( __( 'The form expired. Please try again.', 'buckzy' ), 'error' ),
		'error'   => array( __( 'Something went wrong. Please try again.', 'buckzy' ), 'error' ),
	);
	return isset( $messages[ $status ] ) ? $messages[ $status ] : array( '', '' );
}

/**
 * Render the form (block render callback).
 *
 * @return string
 */
function buckzy_newsletter_form_render() {
	list( $message, $type ) = buckzy_subscribe_status();

	$redirect = is_singular() ? get_permalink() : ''; // Elsewhere the handler falls back to the referrer.
	$invalid  = 'error' === $type ? ' aria-invalid="true"' : '';

	ob_start();
	?>
	<div class="wp-block-buckzy-newsletter-form bz-newsletter__signup" id="bz-newsletter">
		<?php // The admin-post action goes in the URL: a field named "action" would hide the form's own action property from scripts. ?>
		<form class="bz-newsletter__form" method="post" action="<?php echo esc_url( add_query_arg( 'action', BUCKZY_SUBSCRIBE_ACTION, admin_url( 'admin-post.php' ) ) ); ?>">
			<input type="hidden" name="bz_redirect" value="<?php echo esc_url( $redirect ); ?>">
			<?php wp_nonce_field( BUCKZY_SUBSCRIBE_ACTION, 'bz_nonce', false ); ?>
			<label class="screen-reader-text" for="bz-newsletter-email"><?php esc_html_e( 'Email address', 'buckzy' ); ?></label>
			<input class="bz-newsletter__input" type="email" id="bz-newsletter-email" name="bz_email" required autocomplete="email" inputmode="email" maxlength="190" placeholder="<?php esc_attr_e( 'Enter Your Email', 'buckzy' ); ?>"<?php echo $invalid; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed string. ?><?php echo $message ? ' aria-describedby="bz-newsletter-message"' : ''; ?>>
			<span class="bz-newsletter__hp" aria-hidden="true"><label for="bz-newsletter-website"><?php esc_html_e( 'Leave this field empty', 'buckzy' ); ?></label><input type="text" id="bz-newsletter-website" name="bz_website" tabindex="-1" autocomplete="off"></span>
			<div class="wp-block-buttons bz-newsletter__buttons"><div class="wp-block-button is-style-bz-primary"><button type="submit" class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Subscribe', 'buckzy' ); ?></button></div></div>
		</form>
		<p class="bz-newsletter__message<?php echo $type ? ' is-' . esc_attr( $type ) : ''; ?>" id="bz-newsletter-message" role="status"><?php echo esc_html( $message ); ?></p>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Register the dynamic block (editor preview through ServerSideRender,
 * script registered in inc/team.php).
 */
function buckzy_newsletter_register_block() {
	register_block_type(
		'buckzy/newsletter-form',
		array(
			'api_version'     => 3,
			'title'           => __( 'Buckzy newsletter form', 'buckzy' ),
			'category'        => 'widgets',
			'editor_script'   => 'buckzy-server-blocks-editor',
			'render_callback' => 'buckzy_newsletter_form_render',
			'supports'        => array( 'html' => false ),
		)
	);
}
add_action( 'init', 'buckzy_newsletter_register_block', 11 );
