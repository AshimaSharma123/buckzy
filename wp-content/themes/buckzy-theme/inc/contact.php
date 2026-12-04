<?php
/**
 * Contact form (Contact Us page, Figma Final > "Contact Us").
 *
 * - Block "buckzy/contact-form" (dynamic, server-rendered): the form card.
 *   Fields as in Figma: First Name*, Last Name*, Company Name*, Country,
 *   Email Id*, Area of Interest*, What Best Describes your Company?*,
 *   Current Total Monthly Processing Volume?* (3 options), Which Currencies
 *   are you Interested in Exploring?*, Please Describe your Question or
 *   Concern*, "Submit Message".
 * - Submits to admin-post.php?action=buckzy_contact (works for visitors who
 *   are not logged in, and without JavaScript). Server-side: nonce, honeypot,
 *   minimum fill time (signed), rate limit per visitor, required fields,
 *   email format, allowed option values, length limits, sanitizing.
 *   Errors and the entered values come back next to the fields
 *   (Post/Redirect/Get through a short-lived transient); success and failure
 *   messages are shown above the form.
 * - Every valid message is saved in the dashboard (Contact Messages) and
 *   emailed with wp_mail() to the recipients set in Settings > Contact form
 *   (default: the site's Administration Email Address). The visitor's address
 *   is only used as Reply-To; nothing sensitive is output on the page.
 * - Two variants of the same form (block attribute "variant"): "contact"
 *   (Contact Us page) and "sales" (Contact Sales page, Figma "Contact Us for
 *   sales": no Area of Interest, sales wording for the last question). Each
 *   has its own recipients; messages show which form they came from.
 * - Dropdown options are edited in Settings > Contact form.
 *
 * Inline validation before sending: assets/js/contact.js (optional; the
 * server always validates). Styles: assets/css/contact.css.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BUCKZY_CONTACT_ACTION    = 'buckzy_contact';
const BUCKZY_CONTACT_OPTION    = 'buckzy_contact_settings';
const BUCKZY_CONTACT_POST_TYPE = 'buckzy_contact_msg';
const BUCKZY_CONTACT_MIN_SECS  = 3;   // Faster than this is treated as a bot.
const BUCKZY_CONTACT_RATE_MAX  = 5;   // Messages per visitor ...
const BUCKZY_CONTACT_RATE_SECS = 600; // ... per 10 minutes.

/*
 * ---------------------------------------------------------------------------
 * Settings (Settings > Contact form)
 * ---------------------------------------------------------------------------
 */

/**
 * Default settings. Options marked PROPOSAL are not listed in Figma (it only
 * shows the placeholder or one value) and must be confirmed by the client.
 *
 * @return array{recipients: string, areas: string, company_types: string, currencies: string}
 */
function buckzy_contact_defaults() {
	return array(
		'recipients'    => '',
		'sales_recipients' => '', // Empty: same as 'recipients'.
		// Figma shows "Sales/Partnership"; the others follow the page intro
		// ("Have a question, need support, or interested in partnering"). PROPOSAL.
		'areas'         => "Sales/Partnership\nCustomer Support\nGeneral Question",
		// The industries the site serves (Industry Solutions page). PROPOSAL.
		'company_types' => "Bank\nDigital Marketplace\nGig Economy Platform\nCorporate\nFintech\nCrypto Platform\nGlobal Trade Payment Platform\nRemittance Company\nInternational Student Payments\nOther",
		// Currencies of the licensed countries (About Us page) and the euro. PROPOSAL.
		'currencies'    => "USD - US Dollar\nCAD - Canadian Dollar\nEUR - Euro\nGBP - British Pound\nINR - Indian Rupee\nBRL - Brazilian Real\nAED - UAE Dirham\nOther",
	);
}

/**
 * Saved settings merged with the defaults.
 *
 * @return array{recipients: string, areas: string, company_types: string, currencies: string}
 */
function buckzy_contact_settings() {
	$saved = get_option( BUCKZY_CONTACT_OPTION );
	return array_merge( buckzy_contact_defaults(), is_array( $saved ) ? array_filter( $saved, 'is_string' ) : array() );
}

/**
 * One option per line.
 *
 * @param string $text Lines.
 * @return string[]
 */
function buckzy_contact_lines( $text ) {
	return array_values( array_unique( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) ) );
}

/**
 * Recipient addresses (valid ones only); the site's admin email when none are set.
 *
 * @return string[]
 */
function buckzy_contact_recipients( $variant = 'contact' ) {
	$parse = static function ( $text ) {
		return array_values( array_filter( array_map( 'sanitize_email', preg_split( '/[\s,;]+/', (string) $text ) ), 'is_email' ) );
	};
	$s     = buckzy_contact_settings();
	$list  = 'sales' === $variant ? $parse( $s['sales_recipients'] ) : array();
	if ( ! $list ) {
		$list = $parse( $s['recipients'] );
	}
	return $list ? $list : array( (string) get_option( 'admin_email' ) );
}

/**
 * Form variants: key => name shown in the dashboard.
 *
 * @return array<string,string>
 */
function buckzy_contact_variants() {
	return array(
		'contact' => __( 'Contact Us', 'buckzy' ),
		'sales'   => __( 'Contact Sales', 'buckzy' ),
	);
}

/**
 * A known variant key ("contact" when unknown).
 *
 * @param mixed $variant Raw value.
 * @return string
 */
function buckzy_contact_variant( $variant ) {
	return is_string( $variant ) && array_key_exists( $variant, buckzy_contact_variants() ) ? $variant : 'contact';
}

/**
 * Register the setting and the page.
 */
function buckzy_contact_register_settings() {
	register_setting(
		'buckzy_contact',
		BUCKZY_CONTACT_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'buckzy_contact_sanitize_settings',
			'default'           => buckzy_contact_defaults(),
		)
	);
}
add_action( 'admin_init', 'buckzy_contact_register_settings' );

/**
 * Sanitize the settings form.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function buckzy_contact_sanitize_settings( $input ) {
	$input = is_array( $input ) ? $input : array();
	$out   = buckzy_contact_defaults();

	$invalid = array();
	foreach ( array( 'recipients', 'sales_recipients' ) as $key ) {
		$valid = array();
		foreach ( array_filter( preg_split( '/[\s,;]+/', isset( $input[ $key ] ) ? (string) $input[ $key ] : '' ) ) as $email ) {
			$clean = sanitize_email( $email );
			if ( is_email( $clean ) ) {
				$valid[] = $clean;
			} else {
				$invalid[] = $email;
			}
		}
		$out[ $key ] = implode( ', ', array_unique( $valid ) );
	}
	if ( $invalid ) {
		add_settings_error( BUCKZY_CONTACT_OPTION, 'buckzy-contact-email', sprintf( /* translators: %s: addresses. */ __( 'Not saved (not valid email addresses): %s', 'buckzy' ), esc_html( implode( ', ', $invalid ) ) ) );
	}

	foreach ( array( 'areas', 'company_types', 'currencies' ) as $key ) {
		$lines = isset( $input[ $key ] ) ? array_map( 'sanitize_text_field', buckzy_contact_lines( wp_unslash( (string) $input[ $key ] ) ) ) : array();
		if ( $lines ) {
			$out[ $key ] = implode( "\n", $lines );
		}
	}
	return $out;
}

/**
 * Settings > Contact form.
 */
function buckzy_contact_settings_menu() {
	add_options_page( __( 'Contact form', 'buckzy' ), __( 'Contact form', 'buckzy' ), 'manage_options', 'buckzy-contact', 'buckzy_contact_settings_page' );
}
add_action( 'admin_menu', 'buckzy_contact_settings_menu' );

/**
 * Settings page.
 */
function buckzy_contact_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s = buckzy_contact_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Contact form', 'buckzy' ); ?></h1>
		<p><?php esc_html_e( 'Settings for the forms on the Contact Us and Contact Sales pages. Every message is also saved under Contact Messages.', 'buckzy' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'buckzy_contact' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="buckzy-contact-recipients"><?php esc_html_e( 'Send messages to', 'buckzy' ); ?></label></th>
					<td>
						<input type="text" class="regular-text" id="buckzy-contact-recipients" name="<?php echo esc_attr( BUCKZY_CONTACT_OPTION ); ?>[recipients]" value="<?php echo esc_attr( $s['recipients'] ); ?>" placeholder="<?php echo esc_attr( (string) get_option( 'admin_email' ) ); ?>">
						<p class="description">
							<?php
							printf(
								/* translators: %s: admin email. */
								esc_html__( 'One or more email addresses, separated by commas. Empty: the site\'s Administration Email Address (%s). Sending uses the site\'s normal WordPress email; on servers that cannot send mail, use an SMTP setup approved for the site.', 'buckzy' ),
								esc_html( (string) get_option( 'admin_email' ) )
							);
							?>
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="buckzy-contact-sales-recipients"><?php esc_html_e( 'Send sales enquiries to', 'buckzy' ); ?></label></th>
					<td>
						<input type="text" class="regular-text" id="buckzy-contact-sales-recipients" name="<?php echo esc_attr( BUCKZY_CONTACT_OPTION ); ?>[sales_recipients]" value="<?php echo esc_attr( $s['sales_recipients'] ); ?>">
						<p class="description"><?php esc_html_e( 'Messages from the Contact Sales page. One or more addresses, separated by commas. Empty: the addresses above.', 'buckzy' ); ?></p>
					</td>
				</tr>
				<?php
				$lists = array(
					'areas'         => __( 'Area of Interest options (Contact Us only)', 'buckzy' ),
					'company_types' => __( '"What Best Describes your Company?" options', 'buckzy' ),
					'currencies'    => __( '"Which Currencies…" options', 'buckzy' ),
				);
				foreach ( $lists as $key => $label ) :
					?>
					<tr>
						<th scope="row"><label for="buckzy-contact-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td>
							<textarea class="large-text" rows="6" id="buckzy-contact-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( BUCKZY_CONTACT_OPTION ); ?>[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $s[ $key ] ); ?></textarea>
							<p class="description"><?php esc_html_e( 'One option per line, in the order shown in the dropdown.', 'buckzy' ); ?><?php echo 'areas' === $key ? ' ' . esc_html__( 'The first one is selected by default (as in the design).', 'buckzy' ) : ''; ?></p>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/*
 * ---------------------------------------------------------------------------
 * Saved messages (dashboard: Contact Messages)
 * ---------------------------------------------------------------------------
 */

/**
 * Register the private post type for received messages.
 */
function buckzy_contact_register_post_type() {
	register_post_type(
		BUCKZY_CONTACT_POST_TYPE,
		array(
			'labels'              => array(
				'name'          => __( 'Contact Messages', 'buckzy' ),
				'singular_name' => __( 'Contact Message', 'buckzy' ),
				'menu_name'     => __( 'Contact Messages', 'buckzy' ),
				'all_items'     => __( 'All Messages', 'buckzy' ),
				'edit_item'     => __( 'Contact Message', 'buckzy' ),
				'search_items'  => __( 'Search Messages', 'buckzy' ),
				'not_found'     => __( 'No messages yet.', 'buckzy' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'rewrite'             => false,
			'menu_position'       => 23,
			'menu_icon'           => 'dashicons-email',
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ), // Messages come from the form only.
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'buckzy_contact_register_post_type' );

/**
 * Message details box (read-only).
 */
function buckzy_contact_message_box() {
	add_meta_box(
		'buckzy-contact-message',
		__( 'Message', 'buckzy' ),
		static function ( $post ) {
			$fields  = (array) get_post_meta( $post->ID, '_buckzy_contact_fields', true );
			$variant = buckzy_contact_variant( get_post_meta( $post->ID, '_buckzy_contact_form', true ) );
			$labels  = wp_list_pluck( buckzy_contact_fields( $variant ), 'label' );
			echo '<table class="widefat striped"><tbody>';
			echo '<tr><th style="width:30%">' . esc_html__( 'Form', 'buckzy' ) . '</th><td>' . esc_html( buckzy_contact_variants()[ $variant ] ) . '</td></tr>';
			foreach ( $labels as $key => $label ) {
				$value = isset( $fields[ $key ] ) ? (string) $fields[ $key ] : '';
				echo '<tr><th style="width:30%">' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( '' !== $value ? $value : '—' ) ) . '</td></tr>';
			}
			$mail = (string) get_post_meta( $post->ID, '_buckzy_contact_mail', true );
			echo '<tr><th>' . esc_html__( 'Email notification', 'buckzy' ) . '</th><td>' . esc_html( 'sent' === $mail ? __( 'Sent', 'buckzy' ) : __( 'Not sent (check the site\'s email setup)', 'buckzy' ) ) . '</td></tr>';
			echo '</tbody></table>';
		},
		BUCKZY_CONTACT_POST_TYPE,
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'buckzy_contact_message_box' );

/**
 * List columns.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function buckzy_contact_columns( $columns ) {
	return array(
		'cb'           => $columns['cb'],
		'title'        => __( 'From', 'buckzy' ),
		'buckzy_email' => __( 'Email', 'buckzy' ),
		'buckzy_form'  => __( 'Form', 'buckzy' ),
		'buckzy_area'  => __( 'Area of interest', 'buckzy' ),
		'buckzy_mail'  => __( 'Email sent', 'buckzy' ),
		'date'         => __( 'Date', 'buckzy' ),
	);
}
add_filter( 'manage_' . BUCKZY_CONTACT_POST_TYPE . '_posts_columns', 'buckzy_contact_columns' );

/**
 * List column values.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function buckzy_contact_column_value( $column, $post_id ) {
	$fields = (array) get_post_meta( $post_id, '_buckzy_contact_fields', true );
	if ( 'buckzy_email' === $column && ! empty( $fields['email'] ) ) {
		echo '<a href="' . esc_url( 'mailto:' . $fields['email'] ) . '">' . esc_html( $fields['email'] ) . '</a>';
	} elseif ( 'buckzy_form' === $column ) {
		echo esc_html( buckzy_contact_variants()[ buckzy_contact_variant( get_post_meta( $post_id, '_buckzy_contact_form', true ) ) ] );
	} elseif ( 'buckzy_area' === $column ) {
		echo esc_html( isset( $fields['area'] ) ? $fields['area'] : '' );
	} elseif ( 'buckzy_mail' === $column ) {
		echo 'sent' === get_post_meta( $post_id, '_buckzy_contact_mail', true ) ? esc_html__( 'Yes', 'buckzy' ) : '<strong>' . esc_html__( 'No', 'buckzy' ) . '</strong>';
	}
}
add_action( 'manage_' . BUCKZY_CONTACT_POST_TYPE . '_posts_custom_column', 'buckzy_contact_column_value', 10, 2 );

/*
 * ---------------------------------------------------------------------------
 * Fields and validation
 * ---------------------------------------------------------------------------
 */

/**
 * Field definitions, in form order.
 *
 * @param string $variant "contact" or "sales".
 * @return array<string, array{label: string, type: string, required: bool, placeholder?: string, options?: array<string,string>, max: int, autocomplete?: string, half?: bool}>
 */
function buckzy_contact_fields( $variant = 'contact' ) {
	$variant = buckzy_contact_variant( $variant );
	$s      = buckzy_contact_settings();
	$assoc  = static function ( $lines ) {
		$lines = buckzy_contact_lines( $lines );
		return array_combine( $lines, $lines );
	};
	$fields = array(
		'first_name'   => array( 'label' => __( 'First Name', 'buckzy' ), 'type' => 'text', 'required' => true, 'placeholder' => __( 'Enter First Name', 'buckzy' ), 'max' => 100, 'autocomplete' => 'given-name', 'half' => true ),
		'last_name'    => array( 'label' => __( 'Last Name', 'buckzy' ), 'type' => 'text', 'required' => true, 'placeholder' => __( 'Enter Last Name', 'buckzy' ), 'max' => 100, 'autocomplete' => 'family-name', 'half' => true ),
		'company'      => array( 'label' => __( 'Company Name', 'buckzy' ), 'type' => 'text', 'required' => true, 'placeholder' => __( 'Enter Company Name', 'buckzy' ), 'max' => 150, 'autocomplete' => 'organization', 'half' => true ),
		'country'      => array( 'label' => __( 'Country', 'buckzy' ), 'type' => 'text', 'required' => false, 'placeholder' => __( 'Enter Country', 'buckzy' ), 'max' => 100, 'autocomplete' => 'country-name', 'half' => true ),
		'email'        => array( 'label' => __( 'Email Id', 'buckzy' ), 'type' => 'email', 'required' => true, 'placeholder' => __( 'Enter Email Id', 'buckzy' ), 'max' => 190, 'autocomplete' => 'email' ),
		'area'         => array( 'label' => __( 'Area of Interest?', 'buckzy' ), 'type' => 'select', 'required' => true, 'options' => $assoc( $s['areas'] ), 'max' => 150 ),
		'company_type' => array( 'label' => __( 'What Best Describes your Company?', 'buckzy' ), 'type' => 'select', 'required' => true, 'placeholder' => __( 'Select Company Type', 'buckzy' ), 'options' => $assoc( $s['company_types'] ), 'max' => 150 ),
		'volume'       => array(
			'label'    => __( 'What is your Current Total Monthly Processing Volume?', 'buckzy' ),
			'type'     => 'radio',
			'required' => true,
			'options'  => array(
				'up-to-1m' => __( 'Up to $1 million/month', 'buckzy' ),
				'1m-10m'   => __( '$1 million to $10 million/month', 'buckzy' ),
				'over-10m' => __( 'Over $10 million/month', 'buckzy' ),
			),
			'max'      => 20,
		),
		'currency'     => array( 'label' => __( 'Which Currencies are you Interested in Exploring?', 'buckzy' ), 'type' => 'select', 'required' => true, 'placeholder' => __( 'Select Currencies', 'buckzy' ), 'options' => $assoc( $s['currencies'] ), 'max' => 150 ),
		'message'      => array( 'label' => __( 'Please Describe your Question or Concern', 'buckzy' ), 'type' => 'textarea', 'required' => true, 'placeholder' => __( 'Tell Us More About Your Requirements...', 'buckzy' ), 'max' => 5000, 'required_message' => __( 'Please tell us a little about your question or concern.', 'buckzy' ) ),
	);
	// Contact Sales (Figma "Contact Us for sales"): no Area of Interest; sales wording for the last question.
	if ( 'sales' === $variant ) {
		unset( $fields['area'] );
		$fields['message']['label']            = __( 'Please share anything else you think will make our call more productive.', 'buckzy' );
		$fields['message']['required_message'] = __( 'Please tell us a little about your requirements.', 'buckzy' );
	}
	return (array) apply_filters( 'buckzy_contact_fields', $fields, $variant );
}

/**
 * Values shown when the form first loads (as in the Figma frame: the first
 * Area of Interest and the middle volume option are shown selected; the
 * sales frame shows the same volume option selected).
 *
 * @param string $variant Variant.
 * @return array<string,string>
 */
function buckzy_contact_initial_values( $variant = 'contact' ) {
	$fields = buckzy_contact_fields( $variant );
	$values = array( 'volume' => '1m-10m' );
	if ( isset( $fields['area'] ) ) {
		$areas          = array_keys( $fields['area']['options'] );
		$values['area'] = $areas ? $areas[0] : '';
	}
	return $values;
}

/**
 * Validate submitted values.
 *
 * @param array<string,mixed> $raw     Unslashed $_POST values.
 * @param string              $variant Variant.
 * @return array{0: array<string,string>, 1: array<string,string>} Clean values, errors by field.
 */
function buckzy_contact_validate( $raw, $variant = 'contact' ) {
	$values = array();
	$errors = array();
	foreach ( buckzy_contact_fields( $variant ) as $key => $field ) {
		$value = isset( $raw[ $key ] ) && is_string( $raw[ $key ] ) ? $raw[ $key ] : '';
		$value = 'textarea' === $field['type'] ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
		$value = trim( $value );

		$typed = $value; // Shown again (escaped) when invalid, so the visitor can correct it.
		if ( 'email' === $field['type'] ) {
			$value = sanitize_email( $value );
		}
		$values[ $key ] = $value;

		if ( 'email' === $field['type'] && '' !== $typed && ! is_email( $value ) ) {
			$values[ $key ] = $typed;
			$errors[ $key ] = __( 'Please enter a valid email address, e.g. name@company.com.', 'buckzy' );
			continue;
		}

		if ( '' === $value ) {
			if ( $field['required'] ) {
				$errors[ $key ] = in_array( $field['type'], array( 'select', 'radio' ), true )
					? __( 'Please choose an option.', 'buckzy' )
					/* translators: %s: field label. */
					: sprintf( __( 'Please enter your %s.', 'buckzy' ), strtolower( rtrim( $field['label'], '?' ) ) );
			}
			continue;
		}
		if ( mb_strlen( $value ) > $field['max'] ) {
			/* translators: %d: maximum characters. */
			$errors[ $key ] = sprintf( __( 'Please keep this under %d characters.', 'buckzy' ), $field['max'] );
		} elseif ( 'email' === $field['type'] && ! is_email( $value ) ) {
			$errors[ $key ] = __( 'Please enter a valid email address, e.g. name@company.com.', 'buckzy' );
		} elseif ( ! empty( $field['options'] ) && ! array_key_exists( $value, $field['options'] ) ) {
			$errors[ $key ] = __( 'Please choose one of the listed options.', 'buckzy' );
		}
	}
	// Friendlier wording for the two most common messages.
	if ( isset( $errors['email'] ) && '' === $values['email'] && ! empty( $raw['email'] ) ) {
		$errors['email'] = __( 'Please enter a valid email address, e.g. name@company.com.', 'buckzy' );
	}
	if ( isset( $errors['email'] ) && '' === $values['email'] && empty( $raw['email'] ) ) {
		$errors['email'] = __( 'Please enter your email address.', 'buckzy' );
	}
	// Field-specific wording when a required field is empty (e.g. the message field).
	foreach ( buckzy_contact_fields( $variant ) as $key => $field ) {
		if ( isset( $errors[ $key ], $field['required_message'] ) && '' === $values[ $key ] ) {
			$errors[ $key ] = $field['required_message'];
		}
	}
	return array( $values, $errors );
}

/*
 * ---------------------------------------------------------------------------
 * Spam protection (no third-party service)
 * ---------------------------------------------------------------------------
 */

/**
 * Signed render time for the minimum-fill-time check.
 *
 * @return string "time.signature"
 */
function buckzy_contact_time_token() {
	$time = (string) time();
	return $time . '.' . substr( wp_hash( 'buckzy_contact|' . $time, 'nonce' ), 0, 20 );
}

/**
 * Whether the time token is genuine and old enough.
 *
 * @param string $token Token.
 * @return bool
 */
function buckzy_contact_time_ok( $token ) {
	$parts = explode( '.', (string) $token );
	if ( 2 !== count( $parts ) || ! ctype_digit( $parts[0] ) ) {
		return false;
	}
	$valid = hash_equals( substr( wp_hash( 'buckzy_contact|' . $parts[0], 'nonce' ), 0, 20 ), $parts[1] );
	return $valid && ( time() - (int) $parts[0] ) >= BUCKZY_CONTACT_MIN_SECS;
}

/**
 * Rate limit per visitor (hashed IP; the IP itself is never stored).
 *
 * @return bool True when the visitor may send another message.
 */
function buckzy_contact_rate_ok() {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'bz_contact_rate_' . substr( wp_hash( $ip, 'nonce' ), 0, 24 );
	$n   = (int) get_transient( $key );
	if ( $n >= BUCKZY_CONTACT_RATE_MAX ) {
		return false;
	}
	set_transient( $key, $n + 1, BUCKZY_CONTACT_RATE_SECS );
	return true;
}

/*
 * ---------------------------------------------------------------------------
 * Submission
 * ---------------------------------------------------------------------------
 */

/**
 * Redirect back to the form with a status (and, for errors, a token that
 * carries the entered values and messages for 10 minutes).
 *
 * @param string $back   Page URL.
 * @param string $status sent, invalid, error, expired, limit.
 * @param array  $state  Values and errors for "invalid".
 */
function buckzy_contact_redirect( $back, $status, $state = array() ) {
	$arg = $status;
	if ( $state ) {
		$token = wp_generate_password( 20, false );
		set_transient( 'bz_contact_state_' . $token, $state, 10 * MINUTE_IN_SECONDS );
		$arg = 'invalid-' . $token;
	}
	wp_safe_redirect( add_query_arg( 'bz_contact', $arg, $back ) . '#bz-contact', 303 );
	exit;
}

/**
 * Handle a submission.
 */
function buckzy_contact_handle() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified below.
	$back = ! empty( $_POST['bz_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['bz_redirect'] ) ) : (string) wp_get_referer();
	$back = remove_query_arg( 'bz_contact', strtok( wp_validate_redirect( $back, home_url( '/' ) ), '#' ) );
	$raw  = wp_unslash( $_POST );
	// phpcs:enable
	$variant = buckzy_contact_variant( isset( $raw['bz_variant'] ) ? $raw['bz_variant'] : '' );

	if ( ! isset( $raw['bz_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( (string) $raw['bz_contact_nonce'] ), BUCKZY_CONTACT_ACTION ) ) {
		buckzy_contact_redirect( $back, 'expired' );
	}
	// Spam traps: honeypot filled in, or sent faster than a person could. Pretend it worked.
	if ( ! empty( $raw['bz_website'] ) || ! buckzy_contact_time_ok( isset( $raw['bz_t'] ) ? (string) $raw['bz_t'] : '' ) ) {
		buckzy_contact_redirect( $back, 'sent' );
	}

	list( $values, $errors ) = buckzy_contact_validate( $raw, $variant );
	if ( $errors ) {
		buckzy_contact_redirect( $back, 'invalid', array( 'values' => $values, 'errors' => $errors ) );
	}
	if ( ! buckzy_contact_rate_ok() ) {
		buckzy_contact_redirect( $back, 'limit' );
	}

	$fields = buckzy_contact_fields( $variant );
	$name   = trim( preg_replace( '/[\r\n<>"]+/', ' ', $values['first_name'] . ' ' . $values['last_name'] ) );
	$labels = $values;
	$labels['volume'] = isset( $fields['volume']['options'][ $values['volume'] ] ) ? $fields['volume']['options'][ $values['volume'] ] : $values['volume'];

	// Plain-text body: one line per field.
	$body = sprintf( /* translators: %s: form name. */ __( 'Form: %s', 'buckzy' ), buckzy_contact_variants()[ $variant ] ) . "\n";
	foreach ( $fields as $key => $field ) {
		$body .= rtrim( $field['label'], '?.' ) . ': ' . ( 'message' === $key ? "\n" : '' ) . ( '' !== $labels[ $key ] ? $labels[ $key ] : '-' ) . "\n";
	}
	$body .= "\n" . sprintf( /* translators: %s: page URL. */ __( 'Sent from: %s', 'buckzy' ), $back ) . "\n";

	// 1. Save it (so nothing is lost if email fails).
	$post_id = wp_insert_post(
		array(
			'post_type'    => BUCKZY_CONTACT_POST_TYPE,
			'post_status'  => 'private',
			'post_title'   => $name . ( '' !== $values['company'] ? ' – ' . $values['company'] : '' ),
			'post_content' => $body,
			'meta_input'   => array(
				'_buckzy_contact_fields' => $labels,
				'_buckzy_contact_page'   => $back,
				'_buckzy_contact_form'   => $variant,
			),
		),
		true
	);
	$saved = $post_id && ! is_wp_error( $post_id );

	// 2. Email it. Sender details only in Reply-To; subject without line breaks.
	$site    = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$subject = 'sales' === $variant
		/* translators: 1: name, 2: company, 3: site name. */
		? sprintf( __( 'New sales enquiry from %1$s (%2$s) – %3$s', 'buckzy' ), $name, $values['company'], $site )
		/* translators: 1: area of interest, 2: name, 3: site name. */
		: sprintf( __( 'New contact request (%1$s) from %2$s – %3$s', 'buckzy' ), $values['area'], $name, $site );
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $values['email'] . '>',
	);
	$mailed  = wp_mail( buckzy_contact_recipients( $variant ), preg_replace( '/[\r\n]+/', ' ', $subject ), $body, $headers );
	if ( $saved ) {
		update_post_meta( $post_id, '_buckzy_contact_mail', $mailed ? 'sent' : 'failed' );
	}

	/**
	 * Fires after a contact message was received (saved and/or emailed).
	 *
	 * @param array $labels  Field values (volume as its label).
	 * @param int   $post_id Saved message ID (0 when saving failed).
	 * @param bool   $mailed  Whether the email was accepted for delivery.
	 * @param string $variant Form: "contact" or "sales".
	 */
	do_action( 'buckzy_contact_received', $labels, $saved ? (int) $post_id : 0, $mailed, $variant );

	buckzy_contact_redirect( $back, ( $saved || $mailed ) ? 'sent' : 'error' );
}
add_action( 'admin_post_nopriv_' . BUCKZY_CONTACT_ACTION, 'buckzy_contact_handle' );
add_action( 'admin_post_' . BUCKZY_CONTACT_ACTION, 'buckzy_contact_handle' );

/*
 * ---------------------------------------------------------------------------
 * Form block
 * ---------------------------------------------------------------------------
 */

/**
 * Current status and state from the query string.
 *
 * @param string $variant Variant.
 * @return array{status: string, values: array<string,string>, errors: array<string,string>}
 */
function buckzy_contact_state( $variant = 'contact' ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
	$arg   = isset( $_GET['bz_contact'] ) ? sanitize_key( wp_unslash( $_GET['bz_contact'] ) ) : '';
	$state = array( 'status' => '', 'values' => buckzy_contact_initial_values( $variant ), 'errors' => array() );
	if ( 0 === strpos( $arg, 'invalid-' ) ) {
		$saved = get_transient( 'bz_contact_state_' . substr( $arg, 8 ) );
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
 * Render the form (block render callback).
 *
 * @param array $attributes Block attributes (variant: "contact" or "sales").
 * @return string
 */
function buckzy_contact_form_render( $attributes = array() ) {
	$variant  = buckzy_contact_variant( isset( $attributes['variant'] ) ? $attributes['variant'] : 'contact' );
	$fields   = buckzy_contact_fields( $variant );
	$state    = buckzy_contact_state( $variant );
	$values   = $state['values'];
	$errors   = $state['errors'];
	$redirect = is_singular() ? get_permalink() : '';
	$messages = array(
		'sent'    => array( 'success', __( 'Thank you! Your message has been sent. Our team will get back to you shortly.', 'buckzy' ) ),
		'invalid' => array( 'error', __( 'Please check the highlighted fields and try again.', 'buckzy' ) ),
		'error'   => array( 'error', __( 'Sorry, your message could not be sent right now. Please try again in a few minutes or email us directly.', 'buckzy' ) ),
		'expired' => array( 'error', __( 'The form expired. Please check your details and send it again.', 'buckzy' ) ),
		'limit'   => array( 'error', __( 'You have sent several messages in a short time. Please wait a few minutes and try again.', 'buckzy' ) ),
	);

	ob_start();
	?>
	<div class="wp-block-buckzy-contact-form bz-contact-card bz-contact-card--<?php echo esc_attr( $variant ); ?>" id="bz-contact">
		<?php if ( $state['status'] && isset( $messages[ $state['status'] ] ) ) : ?>
			<div class="bz-contact-notice is-<?php echo esc_attr( $messages[ $state['status'] ][0] ); ?>" role="<?php echo 'success' === $messages[ $state['status'] ][0] ? 'status' : 'alert'; ?>" tabindex="-1">
				<p><?php echo esc_html( $messages[ $state['status'] ][1] ); ?></p>
				<?php if ( $errors ) : ?>
					<ul>
						<?php foreach ( $errors as $key => $error ) : ?>
							<li><a href="#bz-contact-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( rtrim( isset( $fields[ $key ] ) ? $fields[ $key ]['label'] : $key, '?.' ) . ': ' . $error ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( 'sent' !== $state['status'] ) : ?>
		<form class="bz-contact-form" method="post" action="<?php echo esc_url( add_query_arg( 'action', BUCKZY_CONTACT_ACTION, admin_url( 'admin-post.php' ) ) ); ?>" data-bz-contact>
			<input type="hidden" name="bz_redirect" value="<?php echo esc_url( $redirect ); ?>">
			<input type="hidden" name="bz_variant" value="<?php echo esc_attr( $variant ); ?>">
			<input type="hidden" name="bz_t" value="<?php echo esc_attr( buckzy_contact_time_token() ); ?>">
			<?php wp_nonce_field( BUCKZY_CONTACT_ACTION, 'bz_contact_nonce', false ); ?>
			<div class="bz-contact-hp" aria-hidden="true"><label for="bz-contact-website"><?php esc_html_e( 'Leave this field empty', 'buckzy' ); ?></label><input type="text" id="bz-contact-website" name="bz_website" tabindex="-1" autocomplete="off"></div>

			<div class="bz-contact-grid">
				<?php
				foreach ( $fields as $key => $field ) {
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
					echo buckzy_contact_field_html( $key, $field, isset( $values[ $key ] ) ? (string) $values[ $key ] : '', isset( $errors[ $key ] ) ? (string) $errors[ $key ] : '' );
				}
				?>
			</div>

			<div class="wp-block-buttons bz-contact-actions"><div class="wp-block-button is-style-bz-primary"><button type="submit" class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Submit Message', 'buckzy' ); ?></button></div></div>
		</form>
		<?php else : ?>
			<p class="bz-contact-again"><a href="<?php echo esc_url( remove_query_arg( 'bz_contact' ) ); ?>#bz-contact"><?php esc_html_e( 'Send another message', 'buckzy' ); ?></a></p>
		<?php endif; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * One field: label, control and its message slot.
 *
 * @param string $key   Field key.
 * @param array  $field Definition.
 * @param string $value Current value.
 * @param string $error Error message ('' when none).
 * @return string
 */
function buckzy_contact_field_html( $key, $field, $value, $error ) {
	$id       = 'bz-contact-' . $key;
	$err_id   = $id . '-error';
	$required = $field['required'];
	$star     = $required ? '<span class="bz-contact-star" aria-hidden="true">*</span>' : '';
	$aria     = ' aria-describedby="' . esc_attr( $err_id ) . '"' . ( $error ? ' aria-invalid="true"' : '' ) . ( $required ? ' required aria-required="true"' : '' ) . ( ! empty( $field['required_message'] ) ? ' data-required-message="' . esc_attr( $field['required_message'] ) . '"' : '' );
	$classes  = 'bz-contact-field bz-contact-field--' . $field['type'] . ( ! empty( $field['half'] ) ? ' is-half' : '' ) . ( $error ? ' has-error' : '' );
	$message  = '<p class="bz-contact-error" id="' . esc_attr( $err_id ) . '"' . ( $error ? '' : ' hidden' ) . '>' . esc_html( $error ) . '</p>';

	if ( 'radio' === $field['type'] ) {
		$out = '<fieldset class="' . esc_attr( $classes ) . '" id="' . esc_attr( $id ) . '" tabindex="-1"' . ( $error ? ' aria-invalid="true"' : '' ) . ' aria-describedby="' . esc_attr( $err_id ) . '">'
			. '<legend class="bz-contact-label">' . esc_html( $field['label'] ) . $star . '</legend><div class="bz-contact-options">';
		$n   = 0;
		foreach ( $field['options'] as $option_value => $option_label ) {
			$oid  = $id . '-' . ( ++$n );
			$out .= '<label class="bz-contact-option" for="' . esc_attr( $oid ) . '"><input type="radio" id="' . esc_attr( $oid ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $option_value ) . '"' . checked( $value, $option_value, false ) . ( $required ? ' required' : '' ) . '><span>' . esc_html( $option_label ) . '</span></label>';
		}
		return $out . '</div>' . $message . '</fieldset>';
	}

	$out = '<div class="' . esc_attr( $classes ) . '"><label class="bz-contact-label" for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . $star . '</label>';
	if ( 'select' === $field['type'] ) {
		$out .= '<select class="bz-contact-control" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '"' . $aria . '>';
		if ( ! empty( $field['placeholder'] ) ) {
			$out .= '<option value=""' . selected( $value, '', false ) . ' disabled>' . esc_html( $field['placeholder'] ) . '</option>';
		}
		foreach ( $field['options'] as $option_value => $option_label ) {
			$out .= '<option value="' . esc_attr( $option_value ) . '"' . selected( $value, (string) $option_value, false ) . '>' . esc_html( $option_label ) . '</option>';
		}
		$out .= '</select>';
	} elseif ( 'textarea' === $field['type'] ) {
		$out .= '<textarea class="bz-contact-control" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" rows="3" maxlength="' . (int) $field['max'] . '" placeholder="' . esc_attr( $field['placeholder'] ) . '"' . $aria . '>' . esc_textarea( $value ) . '</textarea>';
	} else {
		$out .= '<input class="bz-contact-control" type="' . esc_attr( $field['type'] ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" maxlength="' . (int) $field['max'] . '" placeholder="' . esc_attr( $field['placeholder'] ) . '"' . ( ! empty( $field['autocomplete'] ) ? ' autocomplete="' . esc_attr( $field['autocomplete'] ) . '"' : '' ) . ( 'email' === $field['type'] ? ' inputmode="email"' : '' ) . $aria . '>';
	}
	return $out . $message . '</div>';
}

/**
 * Register the dynamic block (editor preview via ServerSideRender, script
 * registered in inc/team.php).
 */
function buckzy_contact_register_block() {
	register_block_type(
		'buckzy/contact-form',
		array(
			'api_version'     => 3,
			'title'           => __( 'Buckzy contact form', 'buckzy' ),
			'category'        => 'widgets',
			'editor_script'   => 'buckzy-server-blocks-editor',
			'render_callback' => 'buckzy_contact_form_render',
			'attributes'      => array(
				'variant' => array(
					'type'    => 'string',
					'enum'    => array( 'contact', 'sales' ),
					'default' => 'contact',
				),
			),
			'supports'        => array( 'html' => false ),
		)
	);
}
add_action( 'init', 'buckzy_contact_register_block', 11 );

/**
 * Admin notice on the Contact Messages list when recent emails failed.
 */
function buckzy_contact_admin_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-' . BUCKZY_CONTACT_POST_TYPE !== $screen->id ) {
		return;
	}
	$failed = get_posts(
		array(
			'post_type'      => BUCKZY_CONTACT_POST_TYPE,
			'post_status'    => 'private',
			'meta_key'       => '_buckzy_contact_mail', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => 'failed', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( $failed ) {
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Some messages could not be emailed (they are saved here). Check the site\'s email setup and the recipients in Settings → Contact form.', 'buckzy' ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'buckzy_contact_admin_notice' );
