<?php
/**
 * Title: Global Accounts page: Powerful Financial Capabilities
 * Slug: buckzy/global-accounts-capabilities
 * Categories: buckzy
 * Keywords: global accounts, capabilities, segregated, multi-currency, viban, stablecoin
 * Block Types: core/group
 * Post Types: page
 * Description: Centered heading and intro, then five cards (Customer Segregated Bank Accounts, Multi-Currency Bank Account, Operating Bank Accounts, Virtual IBAN, Stablecoin Wallets), each with its small interface illustration (Figma "Global Accounts").
 *
 * The illustrations are Custom HTML blocks drawn in CSS (aria-hidden, not
 * interactive, as in Figma). Their icons come from assets/img/global-accounts/
 * when exported; until then they are empty labelled boxes (buckzy_ga_icon()).
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$buckzy_bars = '';
foreach ( array( array( 'USD', 'usd.png', 1, '72 %' ), array( 'EUR', 'eur.png', 2, '18 %' ), array( 'SGD', 'sgd.png', 3, '6 %' ), array( 'GBP', 'gbp.png', 4, '4 %' ) ) as $buckzy_row ) {
	// Bar lengths are set per row in global-accounts.css and follow the Figma drawing.
	$buckzy_bars .= '<div class="bz-global-accounts-bars__row">' . buckzy_ga_icon( $buckzy_row[1], 'flag' )
		. '<span class="bz-global-accounts-bars__code">' . esc_html( $buckzy_row[0] ) . '</span>'
		. '<span class="bz-global-accounts-bars__track"><span class="bz-global-accounts-bars__fill bz-global-accounts-bars__fill--' . (int) $buckzy_row[2] . '"></span></span>'
		. '<span class="bz-global-accounts-bars__pct">' . esc_html( $buckzy_row[3] ) . '</span></div>';
}

$buckzy_checks = '';
foreach ( array( __( 'Single IBAN Management Interface', 'buckzy' ), __( 'Real Time FX Rates & Conversion', 'buckzy' ) ) as $buckzy_label ) {
	$buckzy_checks .= '<div class="bz-global-accounts-ui-row"><span class="bz-global-accounts-checkbox"></span>'
		. '<span class="bz-global-accounts-ui-row__label">' . esc_html( $buckzy_label ) . '</span>'
		. '<span class="bz-global-accounts-ui-row__end">' . buckzy_ga_icon( 'thumb-up.png' ) . buckzy_ga_icon( 'thumb-down.png' ) . '</span></div>';
}

$buckzy_coins = '';
foreach ( array( 'stablecoin-1.png', 'stablecoin-2.png', 'stablecoin-3.png', 'stablecoin-4.png', 'stablecoin-5.png' ) as $buckzy_coin ) {
	$buckzy_coins .= '<span class="bz-global-accounts-coins__item">' . buckzy_ga_icon( $buckzy_coin, 'coin' ) . '</span>';
}
?>
<!-- wp:group {"align":"full","className":"bz-global-accounts-caps","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bz-global-accounts-caps"><!-- wp:group {"className":"bz-pd-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group bz-pd-wrap"><!-- wp:heading {"textAlign":"center","className":"bz-global-accounts-title"} -->
<h2 class="wp-block-heading has-text-align-center bz-global-accounts-title"><?php echo esc_html__( 'Powerful Financial Capabilities', 'buckzy' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"bz-global-accounts-caps__intro"} -->
<p class="has-text-align-center bz-global-accounts-caps__intro"><?php echo esc_html__( 'A comprehensive suite of tools designed to handle complex financial operations with enterprise grade reliability.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"bz-global-accounts-card bz-global-accounts-card--wide","layout":{"type":"default"}} -->
<div class="wp-block-group bz-global-accounts-card bz-global-accounts-card--wide"><!-- wp:heading {"level":3,"className":"bz-global-accounts-card__title bz-global-accounts-card__title--lg"} -->
<h3 class="wp-block-heading bz-global-accounts-card__title bz-global-accounts-card__title--lg"><?php echo esc_html__( 'Customer Segregated Bank Accounts', 'buckzy' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"bz-global-accounts-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group bz-global-accounts-card__body"><!-- wp:paragraph {"className":"bz-global-accounts-card__text"} -->
<p class="bz-global-accounts-card__text"><?php echo esc_html__( 'Ensure regulatory compliance and safety by maintaining segregated accounts for your clients across major global currencies.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="bz-global-accounts-bars" aria-hidden="true"><?php echo $buckzy_bars; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts above. ?></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"multi-currency","className":"bz-global-accounts-row bz-global-accounts-row--a","layout":{"type":"default"}} -->
<div id="multi-currency" class="wp-block-group bz-global-accounts-row bz-global-accounts-row--a"><!-- wp:group {"className":"bz-global-accounts-card","layout":{"type":"default"}} -->
<div class="wp-block-group bz-global-accounts-card"><!-- wp:heading {"level":3,"className":"bz-global-accounts-card__title"} -->
<h3 class="wp-block-heading bz-global-accounts-card__title"><?php echo esc_html__( 'Multi-Currency Bank Account', 'buckzy' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-global-accounts-card__text"} -->
<p class="bz-global-accounts-card__text"><?php echo esc_html__( 'Unified visibility into global balances via a single IBAN interface. Streamline your treasury management without multiple bank relationships.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="bz-global-accounts-ui bz-global-accounts-ui--checks" aria-hidden="true"><?php echo $buckzy_checks; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts above. ?></div>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-global-accounts-card","layout":{"type":"default"}} -->
<div class="wp-block-group bz-global-accounts-card"><!-- wp:heading {"level":3,"className":"bz-global-accounts-card__title"} -->
<h3 class="wp-block-heading bz-global-accounts-card__title"><?php echo esc_html__( 'Operating Bank Accounts', 'buckzy' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-global-accounts-card__text"} -->
<p class="bz-global-accounts-card__text"><?php echo esc_html__( 'Manage operational funds and revenue collection with ease. Fully integrated with automated reconciliation and reporting tools.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="bz-global-accounts-ui bz-global-accounts-ui--toggle" aria-hidden="true"><div class="bz-global-accounts-ui-row"><?php echo buckzy_ga_icon( 'optimized-icon.png' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?><span class="bz-global-accounts-ui-row__label"><?php echo esc_html__( 'Optimized for Revenue Ops', 'buckzy' ); ?></span><span class="bz-global-accounts-ui-row__end"><span class="bz-global-accounts-toggle"></span></span></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-global-accounts-row bz-global-accounts-row--b","layout":{"type":"default"}} -->
<div class="wp-block-group bz-global-accounts-row bz-global-accounts-row--b"><!-- wp:group {"className":"bz-global-accounts-card","layout":{"type":"default"}} -->
<div class="wp-block-group bz-global-accounts-card"><!-- wp:heading {"level":3,"className":"bz-global-accounts-card__title"} -->
<h3 class="wp-block-heading bz-global-accounts-card__title"><?php echo esc_html__( 'Virtual IBAN (vIBAN)', 'buckzy' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-global-accounts-card__text"} -->
<p class="bz-global-accounts-card__text"><?php echo esc_html__( 'Instantly provision virtual IBANs linked to your master FBO account. Perfect for identifying inbound payments and automating reconciliation.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="bz-global-accounts-ui bz-global-accounts-ui--viban"><span class="bz-global-accounts-linktile" aria-hidden="true"><?php echo buckzy_ga_icon( 'virtual-img.png', 'md' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></span><div class="bz-global-accounts-field" data-bz-copy><input class="bz-global-accounts-field__value" type="text" readonly value="<?php echo esc_attr__( 'GB34 BUKZ 908...', 'buckzy' ); ?>" aria-label="<?php echo esc_attr__( 'Virtual IBAN', 'buckzy' ); ?>"><button class="bz-global-accounts-field__copy" type="button" aria-label="<?php echo esc_attr__( 'Copy IBAN', 'buckzy' ); ?>"><?php echo buckzy_ga_icon( 'copy-icon.png', 'copy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></button><span class="screen-reader-text" role="status" aria-live="polite"></span></div></div>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bz-global-accounts-card","layout":{"type":"default"}} -->
<div class="wp-block-group bz-global-accounts-card"><!-- wp:heading {"level":3,"className":"bz-global-accounts-card__title"} -->
<h3 class="wp-block-heading bz-global-accounts-card__title"><?php echo esc_html__( 'Stablecoin Wallets', 'buckzy' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bz-global-accounts-card__text"} -->
<p class="bz-global-accounts-card__text"><?php echo esc_html__( 'Bridge traditional finance with digital assets. High security MPC wallets with granular policy controls and multi chain support.', 'buckzy' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="bz-global-accounts-ui bz-global-accounts-ui--coins" aria-hidden="true"><div class="bz-global-accounts-chips"><span class="bz-global-accounts-chip"><?php echo esc_html__( 'MPC Security', 'buckzy' ); ?></span><span class="bz-global-accounts-chip"><?php echo esc_html__( 'Multi chain', 'buckzy' ); ?></span></div><div class="bz-global-accounts-coins"><?php echo $buckzy_coins; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts above. ?></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
