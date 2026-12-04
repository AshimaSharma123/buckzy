<?php
/**
 * Title: FAQ page: all sections
 * Slug: buckzy/faq-overview
 * Categories: buckzy
 * Keywords: faq, faqs, questions, answers, accordion, help
 * Block Types: core/post-content
 * Post Types: page
 * Description: FAQ page: heading and intro, category list, five categories of expandable questions (13 questions) and the Contact Us heading with the three office cards. Use it with the "FAQ page" template.
 *
 * Source (no Figma frame exists for this page): the live page https://buckzy.net/faqs/
 * (read 2026-12-03). Questions and answers keep the source wording; only
 * punctuation and layout (lists) were tidied. Wording that needs client
 * confirmation is listed in docs/FAQ-IMPLEMENTATION.md. Every string uses the
 * theme text domain, so the page works with the existing WPML workflow; after
 * the page is created, the text is edited in the block editor.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bz_mail = static function ( $address ) {
	return '<a href="mailto:' . esc_attr( $address ) . '">' . esc_html( $address ) . '</a>';
};

/* Block builders (one place for the markup, so the content below stays readable). */
$bz_p = static function ( $html ) {
	return "<!-- wp:paragraph -->\n<p>" . $html . "</p>\n<!-- /wp:paragraph -->\n\n";
};

$bz_h4 = static function ( $text ) {
	return "<!-- wp:heading {\"level\":4,\"className\":\"bz-faq-item__sub\"} -->\n<h4 class=\"wp-block-heading bz-faq-item__sub\">" . esc_html( $text ) . "</h4>\n<!-- /wp:heading -->\n\n";
};

$bz_ul = static function ( $items, $class = '' ) {
	$attrs = $class ? ' {"className":"' . $class . '"}' : '';
	$out   = '<!-- wp:list' . $attrs . " -->\n<ul class=\"wp-block-list" . ( $class ? ' ' . $class : '' ) . "\">";
	foreach ( $items as $item ) {
		$out .= "<!-- wp:list-item -->\n<li>" . esc_html( $item ) . "</li>\n<!-- /wp:list-item -->";
	}
	return $out . "</ul>\n<!-- /wp:list -->\n\n";
};

/*
 * Content, in the order of the source page. Each answer is a list of
 * ready-made blocks.
 */
$bz_support = $bz_mail( 'customer.support@buckzy.net' );

$bz_categories = array(
	array(
		'id'    => 'registration',
		'title' => esc_html__( 'Registration', 'buckzy' ),
		'items' => array(
			array(
				'q' => esc_html__( 'How can I sign up?', 'buckzy' ),
				'a' => $bz_p( esc_html__( 'If you have relevant documents such as a passport, driving license, etc., you can register for Buckzy service. There is no registration fee.', 'buckzy' ) )
					. $bz_p( esc_html__( 'Create a profile, answer a few easy questions and then you will be able to send money in real-time to anyone in the countries we have enabled. You will also be able to see the foreign exchange rates right upfront before your money is sent.', 'buckzy' ) ),
			),
			array(
				'q' => esc_html__( 'Can I send money internationally from my existing chequing account?', 'buckzy' ),
				'a' => $bz_p( esc_html__( 'Yes. After registering, you can initiate an international transaction by providing senders’ information, your information and confirming the FX rate and fees provided on the platform. The funds for this transaction can be sent to the collection account from your cheque-in account by using a local payment scheme.', 'buckzy' ) ),
			),
		),
	),
	array(
		'id'    => 'sending-receiving-money',
		'title' => esc_html__( 'Sending & Receiving Money', 'buckzy' ),
		'items' => array(
			array(
				'q' => esc_html__( 'Will I be charged a fee?', 'buckzy' ),
				'a' => $bz_p( esc_html__( 'Buckzy does not charge a destination fee for the beneficiary and our foreign exchange fees are competitive.', 'buckzy' ) ),
			),
			array(
				'q' => esc_html__( 'Has my payment been sent to the receiver?', 'buckzy' ),
				'a' => $bz_p( esc_html__( 'If you have completed an email transfer you will receive a payment receipt stating that your transfer has been sent. You can check the status of your transaction using our payment tracker functionality. You can also contact the recipient to do so and follow the instructions within the confirmation email they received.', 'buckzy' ) )
					. $bz_p( sprintf( /* translators: %s: support email link. */ esc_html__( 'In case of a failed transaction, you will receive an email notification alerting you of the transfer status. If you have any additional questions please contact us at %s.', 'buckzy' ), $bz_support ) ),
			),
			array(
				'q' => esc_html__( 'Why have my funds been returned?', 'buckzy' ),
				'a' => $bz_p( esc_html__( 'Your funds may be returned due to various reasons, such as:', 'buckzy' ) )
					. $bz_ul(
						array(
							esc_html__( 'The recipient bank account information isn’t correct/active.', 'buckzy' ),
							esc_html__( 'The transaction may not fulfill the international transfer screening requirements, etc.', 'buckzy' ),
						)
					),
			),
			array(
				'q' => esc_html__( 'What happens if my money transfer failed?', 'buckzy' ),
				'a' => $bz_p( esc_html__( 'Your money will be returned to your account and you will receive an email explaining the reason why the transaction was unsuccessful.', 'buckzy' ) ),
			),
			array(
				'q' => esc_html__( 'I’ve realized that the beneficiary details are wrong. What do I do?', 'buckzy' ),
				'a' => $bz_p( esc_html__( 'You can change your recipient details or cancel the transaction if the transfer is not already completed by the receiver. To do this, go to your dashboard, select the transaction and change and/or cancel the transfer from there.', 'buckzy' ) ),
			),
			array(
				'q' => esc_html__( 'When will my funds arrive?', 'buckzy' ),
				'a' => $bz_p( esc_html__( 'Buckzy initiates the transaction as soon as the funds are collected in the sending country. Transfer time is governed by the payment scheme in the beneficiary country.', 'buckzy' ) ),
			),
			array(
				'q' => esc_html__( 'Why was my transaction rejected? And then what happens next? Will my transaction be delayed?', 'buckzy' ),
				'a' => $bz_p( esc_html__( 'Occasionally a transaction may be rejected. This could mean that additional information about the recipient is required to confirm their identity and banking details. You will receive an email with detailed information as to what next steps would be.', 'buckzy' ) ),
			),
			array(
				'q' => esc_html__( 'Are there limits on how much I can send?', 'buckzy' ),
				'a' => $bz_p( esc_html__( 'Limits vary based on the regulations of the sending and receiving country.', 'buckzy' ) ),
			),
		),
	),
	array(
		'id'    => 'account-maintenance',
		'title' => esc_html__( 'Account Maintenance', 'buckzy' ),
		'items' => array(
			array(
				'q' => esc_html__( 'How do I manage my Buckzy account?', 'buckzy' ),
				'a' => $bz_p( esc_html__( 'You can make changes to your password, address, phone number and email address by logging into your Buckzy account. To make changes to your account information, first go to Settings, then “Log in to Your Account”. Next, select “Your Name” and complete your changes from there. Be sure to save your changes.', 'buckzy' ) )
					. $bz_h4( __( 'To change your password', 'buckzy' ) )
					. $bz_p( esc_html__( 'After logging into your account, select “Change Password”. Enter your current password. Enter your new password twice. Select “Change Password” to complete and save your changes.', 'buckzy' ) )
					. $bz_h4( __( 'To change your address', 'buckzy' ) )
					. $bz_p( esc_html__( 'Select “Profile Setting”. Enter your new address. Select “Save details” to complete and save your changes.', 'buckzy' ) )
					. $bz_h4( __( 'To change your phone number and email address', 'buckzy' ) )
					. $bz_p( sprintf( /* translators: %s: support email link. */ esc_html__( 'Please contact us at %s.', 'buckzy' ), $bz_support ) ),
			),
		),
	),
	array(
		'id'    => 'errors',
		'title' => esc_html__( 'Errors', 'buckzy' ),
		'items' => array(
			array(
				'q' => esc_html__( 'I can’t log in?', 'buckzy' ),
				'a' => $bz_p( sprintf( /* translators: %s: support email link. */ esc_html__( 'If you have forgotten your password, please click on the “Forgot Password” button and reset your password using the link sent to your email address. If you are still having issues logging in, please contact us at %s.', 'buckzy' ), $bz_support ) ),
			),
		),
	),
	array(
		'id'    => 'restricted-purpose-of-transaction',
		'title' => esc_html__( 'Restricted Purpose of Transaction', 'buckzy' ),
		'items' => array(
			array(
				'q' => esc_html__( 'Does Buckzy Payments have a non-permitted activities policy?', 'buckzy' ),
				'a' => $bz_p( esc_html__( 'Yes. Prohibited Industries and types of businesses that Buckzy does not engage with directly or indirectly are:', 'buckzy' ) )
					. $bz_ul(
						array(
							esc_html__( 'Crypto currencies & Digital stored value*', 'buckzy' ),
							esc_html__( 'Counterfeit or unauthorized goods', 'buckzy' ),
							esc_html__( 'Illegal products or services', 'buckzy' ),
							esc_html__( 'Adult content and services', 'buckzy' ),
							esc_html__( 'Get rich quick schemes', 'buckzy' ),
							esc_html__( 'Companies that facilitate the aggregation of funds', 'buckzy' ),
							esc_html__( 'Drug paraphernalia', 'buckzy' ),
							esc_html__( 'Pseudo pharmaceuticals', 'buckzy' ),
							esc_html__( 'Substances designed to mimic illegal drugs', 'buckzy' ),
							esc_html__( 'Online gambling', 'buckzy' ),
							esc_html__( 'Online weapon sales', 'buckzy' ),
							esc_html__( 'Marijuana business', 'buckzy' ),
							esc_html__( 'Licensed 3rd party Money Service Business*', 'buckzy' ),
							esc_html__( 'Sanctioned businesses & individuals', 'buckzy' ),
							esc_html__( 'Investment & credit services', 'buckzy' ),
							esc_html__( 'Pirated software, DVD or video or item(s) otherwise infringing copyrighted works', 'buckzy' ),
							esc_html__( 'Goods or services that infringe on the intellectual property rights of a third party', 'buckzy' ),
							esc_html__( 'Multi-level marketing', 'buckzy' ),
							esc_html__( 'Social media activity related', 'buckzy' ),
							esc_html__( 'Collection agencies', 'buckzy' ),
							esc_html__( 'Payday loan companies', 'buckzy' ),
							esc_html__( 'Time-sharing and travel tour package services', 'buckzy' ),
							esc_html__( 'Cigarettes, tobacco or e-cigarettes', 'buckzy' ),
							esc_html__( 'Anonymous or numbered accounts or customers seeking to maintain an account in an obviously fictitious name', 'buckzy' ),
							esc_html__( 'New bearer share issuance or issued bearer shares that have not been immobilized or are not with an approved custodian', 'buckzy' ),
							esc_html__( 'Shell banks – i.e. an entity that has no physical existence in the country in which it is incorporated and licensed, and which is unaffiliated with a regulated financial group that is subject to effect consolidated supervision', 'buckzy' ),
							esc_html__( 'Unlicensed or unregistered Money Service Businesses – i.e. companies offering services involving money/currency exchange, money transfer, cheque cashing, and issuing or selling', 'buckzy' ),
							esc_html__( 'Any other category or payor that Buckzy decides to prohibit, in its sole discretion', 'buckzy' ),
						),
						'bz-faq-item__list'
					)
					. $bz_p( esc_html__( '*Notwithstanding the above, the Supplier may consider these industry and business types on a case by case exception basis.', 'buckzy' ) ),
			),
		),
	),
);

/* Category list (left column). */
$bz_nav = '';
foreach ( $bz_categories as $bz_cat ) {
	$bz_nav .= '<!-- wp:list-item -->' . "\n" . '<li><a href="#' . esc_attr( $bz_cat['id'] ) . '">' . $bz_cat['title'] . '</a></li>' . "\n" . '<!-- /wp:list-item -->';
}

/* Question groups (right column). */
$bz_main = '';
foreach ( $bz_categories as $bz_cat ) {
	$bz_main .= '<!-- wp:group {"anchor":"' . $bz_cat['id'] . '","className":"bz-faq-cat","layout":{"type":"default"}} -->' . "\n"
		. '<div id="' . esc_attr( $bz_cat['id'] ) . '" class="wp-block-group bz-faq-cat">'
		. '<!-- wp:heading {"className":"bz-faq-cat__title"} -->' . "\n"
		. '<h2 class="wp-block-heading bz-faq-cat__title">' . $bz_cat['title'] . '</h2>' . "\n"
		. '<!-- /wp:heading -->' . "\n\n";
	foreach ( $bz_cat['items'] as $bz_i => $bz_item ) {
		$bz_item_id = 'faq-' . $bz_cat['id'] . '-' . ( $bz_i + 1 );
		$bz_main   .= '<!-- wp:group {"anchor":"' . $bz_item_id . '","className":"bz-faq-item","layout":{"type":"default"}} -->' . "\n"
			. '<div id="' . esc_attr( $bz_item_id ) . '" class="wp-block-group bz-faq-item">'
			. '<!-- wp:heading {"level":3,"className":"bz-faq-item__q"} -->' . "\n"
			. '<h3 class="wp-block-heading bz-faq-item__q">' . $bz_item['q'] . '</h3>' . "\n"
			. '<!-- /wp:heading -->' . "\n\n"
			. '<!-- wp:group {"className":"bz-faq-item__a","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group bz-faq-item__a">' . $bz_item['a'] . '</div>' . "\n"
			. '<!-- /wp:group --></div>' . "\n"
			. '<!-- /wp:group -->' . "\n\n";
	}
	$bz_main .= '</div>' . "\n" . '<!-- /wp:group -->' . "\n\n";
}

/* Contact Us block: the three offices of the source page. */
$bz_offices = array(
	array(
		esc_html__( 'Canada', 'buckzy' ),
		'about-us/canada-img.png',
		array( 'Buckzy Payments, Inc.', '40 University Avenue, Suite 201', 'Toronto, Ontario M5J 1T1' ),
	),
	array(
		esc_html__( 'USA', 'buckzy' ),
		'about-us/united-states.png',
		array( 'Buckzy Payments, Inc.', '16192 Coastal Highway', 'Lewes, Delaware 19958' ),
	),
	array(
		esc_html__( 'India', 'buckzy' ),
		'about-us/india.png',
		array( 'Buckzy Payments Pvt. Ltd.', 'Ground Floor Geo Infopark Building', 'Kusamagiri P.O.', 'Kakkanad, Cochin, PIN: 682030' ),
	),
);
$bz_offices_html = '';
foreach ( $bz_offices as $bz_office ) {
	$bz_offices_html .= '<!-- wp:group {"className":"bz-faq-office","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bz-faq-office">'
		. '<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"bz-faq-office__flag"} -->' . "
"
		. '<figure class="wp-block-image size-full bz-faq-office__flag"><img src="' . esc_url( get_theme_file_uri( 'assets/img/' . $bz_office[1] ) ) . '" alt=""/></figure>' . "
"
		. '<!-- /wp:image -->' . "

"
		. '<!-- wp:heading {"level":3,"className":"bz-faq-office__country"} -->' . "\n"
		. '<h3 class="wp-block-heading bz-faq-office__country">' . $bz_office[0] . '</h3>' . "\n"
		. '<!-- /wp:heading -->' . "\n\n"
		. '<!-- wp:paragraph {"className":"bz-faq-office__address"} -->' . "\n"
		. '<p class="bz-faq-office__address">' . implode( '<br>', array_map( 'esc_html', $bz_office[2] ) ) . '</p>' . "\n"
		. '<!-- /wp:paragraph -->' . "\n\n"
		. '<!-- wp:paragraph {"className":"bz-faq-office__mail"} -->' . "\n"
		. '<p class="bz-faq-office__mail">' . $bz_mail( 'customersupport@buckzy.net' ) . '</p>' . "\n"
		. '<!-- /wp:paragraph --></div>' . "\n"
		. '<!-- /wp:group -->' . "\n\n";
}
?>
<!-- wp:group {"align":"full","className":"bz-faq","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-faq"><!-- wp:group {"className":"bz-faq-wrap bz-faq__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-faq-wrap bz-faq__inner"><!-- wp:group {"className":"bz-faq__intro","layout":{"type":"default"}} -->
<div class="wp-block-group bz-faq__intro"><!-- wp:heading {"level":1,"className":"bz-faq__title"} -->
<h1 class="wp-block-heading bz-faq__title"><?php echo esc_html__( 'FAQ’s', 'buckzy' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-faq__text"} -->
<p class="bz-faq__text"><?php echo esc_html__( 'Buckzy’s solutions can help you get started in cross-border offerings to support your growth strategy today and over the long term.', 'buckzy' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-faq__layout","layout":{"type":"default"}} -->
<div class="wp-block-group bz-faq__layout"><!-- wp:group {"tagName":"nav","className":"bz-faq-nav","layout":{"type":"default"}} -->
<nav class="wp-block-group bz-faq-nav"><!-- wp:paragraph {"anchor":"faq-categories-label","className":"bz-faq-nav__label"} -->
<p id="faq-categories-label" class="bz-faq-nav__label"><?php echo esc_html__( 'Categories', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"bz-faq-nav__list"} -->
<ul class="wp-block-list bz-faq-nav__list"><?php echo $bz_nav; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped strings. ?></ul>
<!-- /wp:list --></nav>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-faq__main","layout":{"type":"default"}} -->
<div class="wp-block-group bz-faq__main">
<?php echo $bz_main; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped strings. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"bz-faq-contact","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-faq-contact"><!-- wp:group {"className":"bz-faq-wrap bz-faq-contact__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bz-faq-wrap bz-faq-contact__inner"><!-- wp:heading {"className":"bz-faq-contact__title"} -->
<h2 class="wp-block-heading bz-faq-contact__title"><?php echo esc_html__( 'Contact Us', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"bz-faq-offices","layout":{"type":"default"}} -->
<div class="wp-block-group bz-faq-offices">
<?php echo $bz_offices_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped strings. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
