<?php
/**
 * Language switcher (globe, current language code, chevron, language list).
 *
 * The languages come from WPML at render time (buckzy_get_languages(), the
 * `wpml_active_languages` filter): names, order, URLs and the current language
 * are never kept in the theme. Each link goes to the translated version of the
 * current page; for a page without a translation WPML supplies the URL
 * according to its "language switcher options" (home page of that language, or
 * the language is left out).
 *
 * The closed state is the Figma indicator (globe, code, chevron). The open
 * list is a PROPOSAL built from the header dropdown look (decision D12).
 * Without WPML, or with one language, the indicator is shown without a list.
 * Open/close: assets/js/header.js.
 *
 * @package Buckzy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$buckzy_languages = buckzy_get_languages();

if ( empty( $buckzy_languages ) ) {
	?>
<div class="lang-indicator">
	<span class="lang-indicator__icon" aria-hidden="true"></span>
	<span class="lang-indicator__code"><?php echo esc_html( buckzy_language_code() ); ?></span>
</div>
	<?php
	return;
}

$buckzy_current = $buckzy_languages[0];
foreach ( $buckzy_languages as $buckzy_language ) {
	if ( ! empty( $buckzy_language['active'] ) ) {
		$buckzy_current = $buckzy_language;
		break;
	}
}
?>
<div class="lang-indicator lang-switcher">
	<button class="lang-switcher__toggle" type="button" aria-expanded="false" aria-controls="lang-switcher-list" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: current language name. */ __( 'Language: %s', 'buckzy' ), $buckzy_current['native_name'] ) ); ?>">
		<span class="lang-indicator__icon" aria-hidden="true"></span>
		<span class="lang-indicator__code"><?php echo esc_html( strtoupper( substr( $buckzy_current['language_code'], 0, 2 ) ) ); ?></span>
	</button>
	<ul id="lang-switcher-list" class="lang-switcher__list">
		<?php foreach ( $buckzy_languages as $buckzy_language ) : ?>
			<?php $buckzy_is_current = ! empty( $buckzy_language['active'] ); ?>
			<li class="lang-switcher__item<?php echo $buckzy_is_current ? ' is-current' : ''; ?>">
				<a href="<?php echo esc_url( $buckzy_language['url'] ); ?>" lang="<?php echo esc_attr( $buckzy_language['language_code'] ); ?>" hreflang="<?php echo esc_attr( $buckzy_language['language_code'] ); ?>"<?php echo $buckzy_is_current ? ' aria-current="true"' : ''; ?>>
					<span class="lang-switcher__name"><?php echo esc_html( $buckzy_language['native_name'] ); ?></span>
					<span class="lang-switcher__code" aria-hidden="true"><?php echo esc_html( strtoupper( substr( $buckzy_language['language_code'], 0, 2 ) ) ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
