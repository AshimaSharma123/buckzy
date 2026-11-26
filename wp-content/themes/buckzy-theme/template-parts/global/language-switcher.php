<?php
/**
 * Language indicator (globe, current language code, chevron).
 *
 * Display only. The dropdown that lists languages is not designed yet
 * (decision D12) and WPML is not installed, so no switching behavior is
 * implemented here. The language list is wired in Stage 5 once the design
 * for the open state is approved.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="lang-indicator">
	<span class="lang-indicator__icon" aria-hidden="true"></span>
	<span class="lang-indicator__code"><?php echo esc_html( buckzy_language_code() ); ?></span>
</div>
