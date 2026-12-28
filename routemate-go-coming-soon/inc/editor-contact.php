<?php
/**
 * Editor za Contact stranicu: izgleda kao na sajtu (header, forma, footer), a menja se samo tekst.
 * Važi samo za tu stranicu; Coming Soon editor ostaje kakav je.
 */
defined( 'ABSPATH' ) || exit;

function rmg_is_contact_post( $post ) {
	return $post instanceof WP_Post && 'page' === $post->post_type && 'contact' === $post->post_name;
}

add_filter( 'block_editor_settings_all', function ( $settings, $context ) {
	if ( empty( $context->post ) || ! rmg_is_contact_post( $context->post ) ) {
		return $settings;
	}
	foreach ( array( 'tokens', 'shop', 'header', 'footer', 'contact' ) as $file ) {
		$settings['styles'][] = array(
			'css'     => file_get_contents( get_theme_file_path( "assets/css/$file.css" ) ), // phpcs:ignore
			'baseURL' => get_theme_file_uri( "assets/css/$file.css" ),
		);
	}
	$settings['styles'][] = array( 'css' => '.rm-editor-preview{pointer-events:none;user-select:none}.rm-editor-preview :is(.hidden-fields-container,.screen-reader-response,.wpcf7-response-output,.wpcf7-spinner){display:none!important}.rm-contact>*{margin-block-start:0;margin-block-end:0}' );
	$settings['defaultRenderingMode'] = 'template-locked'; // prikaži i header/footer iz šablona
	return $settings;
}, 20, 2 );

/* Statičan prikaz forme za editor (select izgleda kao na sajtu). */
function rmg_editor_form_preview() {
	$html = do_shortcode( '[contact-form-7 title="' . RMG_FORM_TITLE . '" html_class="rm-form"]' );
	return preg_replace(
		'#<select\b.*?</select>#s',
		'<div class="rm-select"><button type="button" class="rm-select__button" tabindex="-1">&nbsp;</button><span class="rm-field__label">Reason for contact</span><svg class="rm-select__chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5"/></svg></div>',
		$html
	);
}

add_action( 'enqueue_block_editor_assets', function () {
	if ( ! rmg_is_contact_post( get_post() ) ) {
		return;
	}
	wp_enqueue_script( 'rmg-editor-contact', get_theme_file_uri( 'assets/js/editor-contact.js' ), array( 'wp-hooks', 'wp-element', 'wp-compose', 'wp-block-editor' ), RMG_VER, true );
	wp_localize_script( 'rmg-editor-contact', 'rmgEditor', array( 'form' => rmg_editor_form_preview() ) );
} );
