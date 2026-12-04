<?php
/**
 * Developer Information popup (Figma "Buckzy (Copy)" > "Developers page",
 * popup frame "Frame 1116607469", node 2095:8619).
 *
 * - Block "buckzy/developers-popup" (dynamic, server-rendered): a native
 *   <dialog> with the heading "Developer Information", four required fields
 *   (Company Name, Your Name, Email Address, Your Buckzy Contact), the
 *   "Submit Details" button and the close (x). Pattern: buckzy/developers-popup.
 * - Trigger (project team instruction, 2026-12-01; Figma shows none): a click on
 *   the header "Developers" menu item opens the popup on every page. The
 *   popup also opens from any link or button with href="#developer-information"
 *   or the attribute data-bz-developers-popup-open. Nothing opens automatically.
 *   The popup markup is printed in the footer of any page whose header menu
 *   has the trigger (and is not printed twice when the block is on the page).
 * - Submits to admin-post.php?action=buckzy_developer_info (also without
 *   JavaScript). Server side: nonce, honeypot, signed minimum fill time, rate
 *   limit per visitor, required fields, email format, length limits,
 *   sanitizing. Post/Redirect/Get: the popup reopens after the redirect with
 *   the result (errors next to the fields, or the success message).
 * - Every valid submission is saved as a private "Developer Requests" entry in
 *   the dashboard. Nothing is emailed or sent to an external service: where
 *   the details go is a client decision. Hook: buckzy_developer_info_received.
 *   The success message is only shown after the entry was really saved.
 *
 * Styles: assets/css/developers-popup.css. Script: assets/js/developers-popup.js.
 * Both load only on pages whose content contains the block.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BUCKZY_DEVINFO_ACTION    = 'buckzy_developer_info';
const BUCKZY_DEVINFO_POST_TYPE = 'buckzy_dev_request';
const BUCKZY_DEVINFO_MIN_SECS  = 3;   // Faster than this is treated as a bot.
const BUCKZY_DEVINFO_RATE_MAX  = 5;   // Submissions per visitor ...
const BUCKZY_DEVINFO_RATE_SECS = 600; // ... per 10 minutes.

/**
 * Register the private post type for received details.
 */
function buckzy_devinfo_register_post_type() {
	register_post_type(
		BUCKZY_DEVINFO_POST_TYPE,
		array(
			'labels'              => array(
				'name'          => __( 'Developer Requests', 'buckzy' ),
				'singular_name' => __( 'Developer Request', 'buckzy' ),
				'menu_name'     => __( 'Developer Requests', 'buckzy' ),
				'all_items'     => __( 'All Developer Requests', 'buckzy' ),
				'edit_item'     => __( 'Developer Request', 'buckzy' ),
				'search_items'  => __( 'Search Developer Requests', 'buckzy' ),
				'not_found'     => __( 'No developer requests yet.', 'buckzy' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'rewrite'             => false,
			'menu_position'       => 24,
			'menu_icon'           => 'dashicons-editor-code',
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ), // Entries come from the form only.
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'buckzy_devinfo_register_post_type' );

/**
 * Field definitions, in Figma order.
 *
 * @return array<string, array{label: string, type: string, placeholder: string, max: int, autocomplete: string, half: bool}>
 */
function buckzy_devinfo_fields() {
	return (array) apply_filters(
		'buckzy_developer_info_fields',
		array(
			'company' => array( 'label' => __( 'Company Name', 'buckzy' ), 'type' => 'text', 'placeholder' => __( 'Enter Company Name', 'buckzy' ), 'max' => 150, 'autocomplete' => 'organization', 'half' => true ),
			'name'    => array( 'label' => __( 'Your Name', 'buckzy' ), 'type' => 'text', 'placeholder' => __( 'Enter Name', 'buckzy' ), 'max' => 100, 'autocomplete' => 'name', 'half' => true ),
			'email'   => array( 'label' => __( 'Email Address', 'buckzy' ), 'type' => 'email', 'placeholder' => __( 'Enter Email Address', 'buckzy' ), 'max' => 190, 'autocomplete' => 'email', 'half' => false ),
			'contact' => array( 'label' => __( 'Your Buckzy Contact', 'buckzy' ), 'type' => 'text', 'placeholder' => __( 'Enter Contact', 'buckzy' ), 'max' => 150, 'autocomplete' => 'off', 'half' => false ),
		)
	);
}

/**
 * Validate submitted values (all fields are required in Figma).
 *
 * @param array<string,mixed> $raw Unslashed $_POST values.
 * @return array{0: array<string,string>, 1: array<string,string>} Clean values, errors by field.
 */
function buckzy_devinfo_validate( $raw ) {
	$values = array();
	$errors = array();
	foreach ( buckzy_devinfo_fields() as $key => $field ) {
		$value = isset( $raw[ $key ] ) && is_string( $raw[ $key ] ) ? trim( sanitize_text_field( $raw[ $key ] ) ) : '';
		$typed = $value;
		if ( 'email' === $field['type'] ) {
			$value = sanitize_email( $value );
		}
		$values[ $key ] = '' !== $value ? $value : $typed; // Shown again (escaped) so the visitor can correct it.

		if ( '' === $typed ) {
			/* translators: %s: field label. */
			$errors[ $key ] = 'email' === $field['type'] ? __( 'Please enter your email address.', 'buckzy' ) : sprintf( __( 'Please enter your %s.', 'buckzy' ), str_ireplace( 'buckzy', 'Buckzy', strtolower( preg_replace( '/^your\s+/i', '', $field['label'] ) ) ) );
		} elseif ( mb_strlen( $typed ) > $field['max'] ) {
			/* translators: %d: maximum characters. */
			$errors[ $key ] = sprintf( __( 'Please keep this under %d characters.', 'buckzy' ), $field['max'] );
		} elseif ( 'email' === $field['type'] && ! is_email( $value ) ) {
			$errors[ $key ] = __( 'Please enter a valid email address, e.g. name@company.com.', 'buckzy' );
		}
	}
	return array( $values, $errors );
}

/**
 * Signed render time for the minimum-fill-time check.
 *
 * @return string "time.signature"
 */
function buckzy_devinfo_time_token() {
	$time = (string) time();
	return $time . '.' . substr( wp_hash( 'buckzy_devinfo|' . $time, 'nonce' ), 0, 20 );
}

/**
 * Whether the time token is genuine and old enough.
 *
 * @param string $token Token.
 * @return bool
 */
function buckzy_devinfo_time_ok( $token ) {
	$parts = explode( '.', (string) $token );
	if ( 2 !== count( $parts ) || ! ctype_digit( $parts[0] ) ) {
		return false;
	}
	return hash_equals( substr( wp_hash( 'buckzy_devinfo|' . $parts[0], 'nonce' ), 0, 20 ), $parts[1] )
		&& ( time() - (int) $parts[0] ) >= BUCKZY_DEVINFO_MIN_SECS;
}

/**
 * Rate limit per visitor (hashed IP; the IP itself is never stored).
 *
 * @return bool True when the visitor may send another submission.
 */
function buckzy_devinfo_rate_ok() {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'bz_devinfo_rate_' . substr( wp_hash( $ip, 'nonce' ), 0, 24 );
	$n   = (int) get_transient( $key );
	if ( $n >= BUCKZY_DEVINFO_RATE_MAX ) {
		return false;
	}
	set_transient( $key, $n + 1, BUCKZY_DEVINFO_RATE_SECS );
	return true;
}

/**
 * Redirect back to the page with a status (errors travel in a 10-minute transient).
 *
 * @param string $back   Page URL.
 * @param string $status sent, invalid, error, expired, limit.
 * @param array  $state  Values and errors for "invalid".
 */
function buckzy_devinfo_redirect( $back, $status, $state = array() ) {
	$arg = $status;
	if ( $state ) {
		$token = wp_generate_password( 20, false );
		set_transient( 'bz_devinfo_state_' . $token, $state, 10 * MINUTE_IN_SECONDS );
		$arg = 'invalid-' . $token;
	}
	wp_safe_redirect( add_query_arg( 'bz_developer', $arg, $back ) . '#developer-information', 303 );
	exit;
}

/**
 * Handle a submission.
 */
function buckzy_devinfo_handle() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified below.
	$back = ! empty( $_POST['bz_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['bz_redirect'] ) ) : (string) wp_get_referer();
	$back = remove_query_arg( 'bz_developer', strtok( wp_validate_redirect( $back, home_url( '/' ) ), '#' ) );
	$raw  = wp_unslash( $_POST );
	// phpcs:enable

	if ( ! isset( $raw['bz_devinfo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( (string) $raw['bz_devinfo_nonce'] ), BUCKZY_DEVINFO_ACTION ) ) {
		buckzy_devinfo_redirect( $back, 'expired' );
	}
	// Spam traps: honeypot filled in, or sent faster than a person could. Pretend it worked (nothing is saved).
	if ( ! empty( $raw['bz_website'] ) || ! buckzy_devinfo_time_ok( isset( $raw['bz_t'] ) ? (string) $raw['bz_t'] : '' ) ) {
		buckzy_devinfo_redirect( $back, 'sent' );
	}

	list( $values, $errors ) = buckzy_devinfo_validate( $raw );
	if ( $errors ) {
		buckzy_devinfo_redirect( $back, 'invalid', array( 'values' => $values, 'errors' => $errors ) );
	}
	if ( ! buckzy_devinfo_rate_ok() ) {
		buckzy_devinfo_redirect( $back, 'limit' );
	}

	$body = '';
	foreach ( buckzy_devinfo_fields() as $key => $field ) {
		$body .= $field['label'] . ': ' . $values[ $key ] . "\n";
	}
	$body .= "\n" . sprintf( /* translators: %s: page URL. */ __( 'Sent from: %s', 'buckzy' ), $back ) . "\n";

	$post_id = wp_insert_post(
		array(
			'post_type'    => BUCKZY_DEVINFO_POST_TYPE,
			'post_status'  => 'private',
			'post_title'   => trim( preg_replace( '/[\r\n<>"]+/', ' ', $values['name'] ) ) . ' – ' . $values['company'],
			'post_content' => $body,
			'meta_input'   => array(
				'_buckzy_devinfo_fields' => $values,
				'_buckzy_devinfo_page'   => $back,
			),
		),
		true
	);
	$saved = $post_id && ! is_wp_error( $post_id );

	if ( $saved ) {
		/**
		 * Fires after Developer Information was received and saved.
		 *
		 * @param array<string,string> $values  Field values.
		 * @param int                  $post_id Saved entry ID.
		 */
		do_action( 'buckzy_developer_info_received', $values, (int) $post_id );
	}

	buckzy_devinfo_redirect( $back, $saved ? 'sent' : 'error' );
}
add_action( 'admin_post_nopriv_' . BUCKZY_DEVINFO_ACTION, 'buckzy_devinfo_handle' );
add_action( 'admin_post_' . BUCKZY_DEVINFO_ACTION, 'buckzy_devinfo_handle' );

/**
 * Whether the popup trigger was printed on this page (set by the menu filter,
 * read by the footer hook).
 *
 * @param bool $set Pass true when a trigger is output.
 * @return bool
 */
function buckzy_devinfo_trigger_used( $set = false ) {
	static $used = false;
	if ( $set ) {
		$used = true;
	}
	return $used;
}

/**
 * Header menu: the top-level "Developers" item opens the popup. The item is
 * matched by the CSS class bz-developers-popup-trigger (set it under
 * Appearance > Menus > CSS Classes, works in every language) or, without the
 * class, by the label "Developers". An item that already has a real address
 * keeps it. The dropdown chevron button next to it still opens the submenu.
 *
 * @param array<string,string> $atts  Link attributes.
 * @param WP_Post              $item  Menu item.
 * @param stdClass             $args  wp_nav_menu() arguments.
 * @param int                  $depth Depth (0 = top level).
 * @return array<string,string>
 */
function buckzy_devinfo_menu_trigger( $atts, $item, $args, $depth = 0 ) {
	if ( 0 !== (int) $depth || empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $atts;
	}
	$has_url = ! empty( $atts['href'] ) && '#' !== $atts['href'];
	$marked  = in_array( 'bz-developers-popup-trigger', (array) $item->classes, true )
		|| strtolower( trim( wp_strip_all_tags( $item->title ) ) ) === strtolower( __( 'Developers', 'buckzy' ) );
	if ( $has_url || ! $marked ) {
		return $atts;
	}
	$atts['href']          = '#developer-information';
	$atts['aria-haspopup'] = 'dialog';
	buckzy_devinfo_trigger_used( true );
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'buckzy_devinfo_menu_trigger', 10, 4 );

/**
 * Print the popup in the footer when the menu trigger is on the page.
 */
function buckzy_devinfo_footer() {
	if ( buckzy_devinfo_trigger_used() ) {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the renderer.
		echo buckzy_devinfo_render();
	}
}
add_action( 'wp_footer', 'buckzy_devinfo_footer', 5 );

/**
 * Details box on the entry screen (read-only).
 */
function buckzy_devinfo_details_box() {
	add_meta_box(
		'buckzy-devinfo-details',
		__( 'Details', 'buckzy' ),
		static function ( $post ) {
			$values = (array) get_post_meta( $post->ID, '_buckzy_devinfo_fields', true );
			echo '<table class="widefat striped"><tbody>';
			foreach ( buckzy_devinfo_fields() as $key => $field ) {
				echo '<tr><th style="width:30%">' . esc_html( $field['label'] ) . '</th><td>' . esc_html( isset( $values[ $key ] ) ? (string) $values[ $key ] : '—' ) . '</td></tr>';
			}
			echo '<tr><th>' . esc_html__( 'Sent from', 'buckzy' ) . '</th><td>' . esc_html( (string) get_post_meta( $post->ID, '_buckzy_devinfo_page', true ) ) . '</td></tr>';
			echo '</tbody></table>';
		},
		BUCKZY_DEVINFO_POST_TYPE,
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'buckzy_devinfo_details_box' );

/**
 * Current status and state from the query string.
 *
 * @return array{status: string, values: array<string,string>, errors: array<string,string>}
 */
function buckzy_devinfo_state() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
	$arg   = isset( $_GET['bz_developer'] ) ? sanitize_key( wp_unslash( $_GET['bz_developer'] ) ) : '';
	$state = array( 'status' => '', 'values' => array(), 'errors' => array() );
	if ( 0 === strpos( $arg, 'invalid-' ) ) {
		$saved = get_transient( 'bz_devinfo_state_' . substr( $arg, 8 ) );
		if ( is_array( $saved ) ) {
			$state['status'] = 'invalid';
			$state['values'] = (array) $saved['values'];
			$state['errors'] = (array) $saved['errors'];
		}
	} elseif ( in_array( $arg, array( 'sent', 'error', 'expired', 'limit' ), true ) ) {
		$state['status'] = $arg;
	}
	return $state;
}

/**
 * Render the popup (block render callback).
 *
 * @param array $attributes Block attributes: heading, headingAccent, submitLabel.
 * @return string
 */
function buckzy_devinfo_render( $attributes = array() ) {
	static $rendered = false; // One popup per page: ids and the trigger must stay unique.
	if ( $rendered ) {
		return '';
	}
	$rendered = true;

	wp_enqueue_style( 'buckzy-developers-popup', BUCKZY_URI . '/assets/css/developers-popup.css', array( 'buckzy-components' ), buckzy_asset_version( '/assets/css/developers-popup.css' ) );
	wp_enqueue_script(
		'buckzy-developers-popup',
		BUCKZY_URI . '/assets/js/developers-popup.js',
		array(),
		buckzy_asset_version( '/assets/js/developers-popup.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$heading = isset( $attributes['heading'] ) && '' !== trim( (string) $attributes['heading'] ) ? (string) $attributes['heading'] : __( 'Developer', 'buckzy' );
	$accent  = isset( $attributes['headingAccent'] ) ? (string) $attributes['headingAccent'] : __( 'Information', 'buckzy' );
	$submit  = isset( $attributes['submitLabel'] ) && '' !== trim( (string) $attributes['submitLabel'] ) ? (string) $attributes['submitLabel'] : __( 'Submit Details', 'buckzy' );

	$state    = buckzy_devinfo_state();
	$values   = $state['values'];
	$errors   = $state['errors'];
	$fields   = buckzy_devinfo_fields();
	$redirect = is_singular() ? get_permalink() : '';
	$messages = array(
		'sent'    => array( 'success', __( 'Thank you! Your details have been received.', 'buckzy' ) ),
		'invalid' => array( 'error', __( 'Please check the highlighted fields and try again.', 'buckzy' ) ),
		'error'   => array( 'error', __( 'Sorry, your details could not be saved right now. Please try again in a few minutes.', 'buckzy' ) ),
		'expired' => array( 'error', __( 'The form expired. Please check your details and send it again.', 'buckzy' ) ),
		'limit'   => array( 'error', __( 'You have sent several requests in a short time. Please wait a few minutes and try again.', 'buckzy' ) ),
	);

	ob_start();
	?>
	<dialog class="wp-block-buckzy-developers-popup bz-developers-popup" id="developer-information" aria-labelledby="bz-developers-popup-title"<?php echo $state['status'] ? ' data-bz-developers-popup-status="' . esc_attr( $state['status'] ) . '"' : ''; ?>>
		<div class="bz-developers-popup-card">
			<button type="button" class="bz-developers-popup-close" data-bz-developers-popup-close aria-label="<?php esc_attr_e( 'Close', 'buckzy' ); ?>"></button>
			<h2 class="bz-developers-popup-title" id="bz-developers-popup-title"><?php echo esc_html( $heading ); ?><?php echo '' !== trim( $accent ) ? ' <span>' . esc_html( $accent ) . '</span>' : ''; ?></h2>

			<?php if ( $state['status'] && isset( $messages[ $state['status'] ] ) ) : ?>
				<div class="bz-developers-popup-notice is-<?php echo esc_attr( $messages[ $state['status'] ][0] ); ?>" role="<?php echo 'success' === $messages[ $state['status'] ][0] ? 'status' : 'alert'; ?>" tabindex="-1">
					<p><?php echo esc_html( $messages[ $state['status'] ][1] ); ?></p>
				</div>
			<?php endif; ?>

			<?php if ( 'sent' !== $state['status'] ) : ?>
			<form class="bz-developers-popup-form" method="post" action="<?php echo esc_url( add_query_arg( 'action', BUCKZY_DEVINFO_ACTION, admin_url( 'admin-post.php' ) ) ); ?>" data-bz-developers-popup-form novalidate>
				<input type="hidden" name="bz_redirect" value="<?php echo esc_url( $redirect ); ?>">
				<input type="hidden" name="bz_t" value="<?php echo esc_attr( buckzy_devinfo_time_token() ); ?>">
				<?php wp_nonce_field( BUCKZY_DEVINFO_ACTION, 'bz_devinfo_nonce', false ); ?>
				<div class="bz-developers-popup-hp" aria-hidden="true"><label for="bz-developers-popup-website"><?php esc_html_e( 'Leave this field empty', 'buckzy' ); ?></label><input type="text" id="bz-developers-popup-website" name="bz_website" tabindex="-1" autocomplete="off"></div>

				<div class="bz-developers-popup-grid">
					<?php foreach ( $fields as $key => $field ) : ?>
						<?php
						$id    = 'bz-developers-popup-' . $key;
						$error = isset( $errors[ $key ] ) ? (string) $errors[ $key ] : '';
						?>
						<div class="bz-developers-popup-field<?php echo ! empty( $field['half'] ) ? ' is-half' : ''; ?><?php echo $error ? ' has-error' : ''; ?>">
							<label class="bz-developers-popup-label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?><span class="bz-developers-popup-star" aria-hidden="true">*</span></label>
							<input class="bz-developers-popup-control" type="<?php echo esc_attr( $field['type'] ); ?>" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( isset( $values[ $key ] ) ? (string) $values[ $key ] : '' ); ?>" maxlength="<?php echo (int) $field['max']; ?>" placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>" autocomplete="<?php echo esc_attr( $field['autocomplete'] ); ?>" required aria-required="true" aria-describedby="<?php echo esc_attr( $id ); ?>-error"<?php echo $error ? ' aria-invalid="true"' : ''; ?><?php echo 'email' === $field['type'] ? ' inputmode="email"' : ''; ?>>
							<p class="bz-developers-popup-error" id="<?php echo esc_attr( $id ); ?>-error"<?php echo $error ? '' : ' hidden'; ?>><?php echo esc_html( $error ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="wp-block-buttons bz-developers-popup-actions"><div class="wp-block-button is-style-bz-primary"><button type="submit" class="wp-block-button__link wp-element-button"><?php echo esc_html( $submit ); ?></button></div></div>
			</form>
			<?php endif; ?>
		</div>
	</dialog>
	<?php
	return (string) ob_get_clean();
}

/**
 * Register the dynamic block (editor preview via ServerSideRender, script
 * registered in inc/team.php).
 */
function buckzy_devinfo_register_block() {
	register_block_type(
		'buckzy/developers-popup',
		array(
			'api_version'     => 3,
			'title'           => __( 'Buckzy developer information popup', 'buckzy' ),
			'category'        => 'widgets',
			'editor_script'   => 'buckzy-server-blocks-editor',
			'render_callback' => 'buckzy_devinfo_render',
			'attributes'      => array(
				'heading'       => array( 'type' => 'string', 'default' => 'Developer' ),
				'headingAccent' => array( 'type' => 'string', 'default' => 'Information' ),
				'submitLabel'   => array( 'type' => 'string', 'default' => 'Submit Details' ),
			),
			'supports'        => array( 'html' => false ),
		)
	);
}
add_action( 'init', 'buckzy_devinfo_register_block', 11 );
