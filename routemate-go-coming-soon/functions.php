<?php
/**
 * RoutemateGO Coming Soon – block tema.
 *
 * Writer (uloga Editor) klikne na tekst/logo/dugme i menja ih, ali ne može da menja
 * dizajn, da pomera, briše ili dodaje blokove. Admin (edit_theme_options) ima pun editor.
 *
 * Slojevi zaštite (isto kao AAA Freight tema):
 *  1. Pattern: templateLock "contentOnly" + lock move/remove.
 *  2. Editor (ne-admin): bez otključavanja, bez Code editora, bez custom CSS-a,
 *     bez boja/markera u tekstu, templateLock "all" na stranicama.
 *  3. Server: ako ne-admin ipak pošalje promenu strukture/dizajna, snimanje se odbija.
 */

defined( 'ABSPATH' ) || exit;

// Vreme fajla u verziji: posle svakog uploada teme browser uzima nov CSS/JS (server ga kešira 4 sata).
define( 'RMG_VER', wp_get_theme()->get( 'Version' ) . '.' . filemtime( __FILE__ ) );

/* ---------------------------------------------------------
 * Osnovno
 * ------------------------------------------------------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	remove_theme_support( 'core-block-patterns' );
} );

add_filter( 'should_load_remote_block_patterns', '__return_false' );

add_action( 'init', function () {
	register_block_pattern_category( 'routemate-go-cs', array( 'label' => 'RoutemateGO' ) );
} );

/* Samo jedan CSS fajl, bez JS-a na frontu. Font se preload-uje (theme.json ga već registruje). */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'rmg-theme', get_theme_file_uri( 'assets/css/theme.css' ), array(), RMG_VER );
} );

add_action( 'wp_head', function () {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_theme_file_uri( 'assets/fonts/geist-400.woff2' ) )
	);
}, 1 );

/* ---------------------------------------------------------
 * Aktivacija: napravi stranicu "Coming Soon" sa zaključanim patternom
 * i postavi je kao početnu (Settings → Reading). Ne dira postojeću ako već postoji.
 * ------------------------------------------------------- */
function rmg_pattern_content() {
	ob_start();
	include get_theme_file_path( 'patterns/coming-soon.php' );
	$html = ob_get_clean();
	return trim( preg_replace( '#^<\?php.*?\?>\s*#s', '', $html ) );
}

function rmg_setup_front_page() {
	$page_id = (int) get_option( 'rmg_cs_page_id' );
	$page    = $page_id ? get_post( $page_id ) : null;

	if ( ! $page || 'trash' === $page->post_status ) {
		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Coming Soon',
				'post_name'    => 'coming-soon',
				'post_content' => rmg_pattern_content(),
			)
		);
		if ( is_wp_error( $page_id ) || ! $page_id ) {
			return;
		}
		update_option( 'rmg_cs_page_id', (int) $page_id, false );
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', (int) $page_id );
}
add_action( 'after_switch_theme', 'rmg_setup_front_page' );

/* ---------------------------------------------------------
 * Coming soon režim: posetioci (ne ulogovani) sa bilo koje stranice idu na početnu.
 * Isključi u child temi ili pluginu: add_filter( 'rmg_coming_soon_redirect', '__return_false' );
 * ------------------------------------------------------- */
add_action( 'template_redirect', function () {
	if ( ! apply_filters( 'rmg_coming_soon_redirect', true ) || is_user_logged_in() || rmg_has_preview_access() ) {
		return;
	}
	if ( is_front_page() || is_robots() || is_favicon() || get_query_var( 'sitemap' ) || get_query_var( 'sitemap-stylesheet' ) ) {
		return;
	}
	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( $privacy && is_page( $privacy ) ) {
		return;
	}
	wp_safe_redirect( home_url( '/' ), 302 );
	exit;
} );

/* ---------------------------------------------------------
 * Preview link: ?rm_preview=KLJUC otvara shop bez prijave (kolačić, 7 dana).
 * Link i gašenje starog linka: Settings → Reading.
 * ------------------------------------------------------- */
define( 'RMG_PREVIEW_COOKIE', 'wp_rmg_preview' );

function rmg_preview_key() {
	$key = (string) get_option( 'rmg_preview_key' );
	if ( '' === $key ) {
		$key = wp_generate_password( 24, false );
		update_option( 'rmg_preview_key', $key, false );
	}
	return $key;
}

/* U kolačiću je hash, pa novi ključ gasi i već otvorene sesije. */
function rmg_preview_token() {
	return hash_hmac( 'sha256', rmg_preview_key(), wp_salt( 'auth' ) );
}

function rmg_has_preview_access() {
	$cookie = isset( $_COOKIE[ RMG_PREVIEW_COOKIE ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ RMG_PREVIEW_COOKIE ] ) ) : '';
	return '' !== $cookie && hash_equals( rmg_preview_token(), $cookie );
}

/* Pre redirecta: ispravan ključ postavlja kolačić i sklanja ključ iz adrese. */
add_action( 'template_redirect', function () {
	// phpcs:ignore WordPress.Security.NonceVerification
	$given = isset( $_GET['rm_preview'] ) ? sanitize_text_field( wp_unslash( $_GET['rm_preview'] ) ) : '';
	if ( '' !== $given && hash_equals( rmg_preview_key(), $given ) ) {
		nocache_headers();
		setcookie( RMG_PREVIEW_COOKIE, rmg_preview_token(), time() + WEEK_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
		wp_safe_redirect( remove_query_arg( 'rm_preview' ) );
		exit;
	}
	if ( ! is_user_logged_in() && rmg_has_preview_access() ) {
		defined( 'DONOTCACHEPAGE' ) || define( 'DONOTCACHEPAGE', true );
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow' );
	}
}, 1 );

add_action( 'admin_init', function () {
	register_setting( 'reading', 'rmg_preview_reset', array( 'sanitize_callback' => function ( $on ) {
		if ( $on ) {
			delete_option( 'rmg_preview_key' );
		}
		return '';
	} ) );
	add_settings_field( 'rmg_preview_link', 'Preview link za shop', function () {
		$id   = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
		$base = $id > 0 ? get_permalink( $id ) : home_url( '/shop/' );
		printf( '<input type="url" class="large-text code" readonly onfocus="this.select()" value="%s">', esc_url( add_query_arg( 'rm_preview', rmg_preview_key(), $base ) ) );
		echo '<p class="description">Ko otvori link vidi shop 7 dana, bez prijave. Ostali vide Coming Soon. Link radi i na adresi proizvoda (dodaj isti <code>?rm_preview=…</code>).</p>';
		echo '<label><input type="checkbox" name="rmg_preview_reset" value="1"> Napravi novi link (stari prestaje da radi)</label>';
	}, 'reading' );
} );

require get_theme_file_path( 'inc/legal.php' );
require get_theme_file_path( 'inc/order-number.php' );
require get_theme_file_path( 'inc/comments.php' );

/* ---------------------------------------------------------
 * Zaključavanje za sve koji NISU admin
 * ------------------------------------------------------- */
function rmg_is_restricted_user() {
	return ! current_user_can( 'edit_theme_options' );
}

add_filter( 'block_editor_settings_all', function ( $settings, $context ) {
	if ( ! rmg_is_restricted_user() ) {
		return $settings;
	}

	$settings['canLockBlocks']                         = false; // ne može da otključa sekcije
	$settings['codeEditingEnabled']                    = false; // nema "Code editor"
	$settings['enableOpenverseMediaCategory']          = false;
	$settings['disableContentOnlyForUnsyncedPatterns'] = false; // WP 7.0: contentOnly ostaje uključen

	if ( ! empty( $context->post ) && 'page' === $context->post->post_type ) {
		$settings['templateLock'] = 'all';
	}

	return $settings;
}, 10, 2 );

/* WP 7.0: custom CSS po bloku – samo admin. Editor inače ima unfiltered_html → edit_css. */
add_filter( 'map_meta_cap', function ( $caps, $cap ) {
	if ( 'edit_css' === $cap && ! current_user_can( 'edit_theme_options' ) ) {
		return array( 'do_not_allow' );
	}
	return $caps;
}, 10, 2 );

/* Bez Block Directory-ja i bez boja/markera u tekstu za writere */
add_action( 'enqueue_block_editor_assets', function () {
	if ( ! rmg_is_restricted_user() ) {
		return;
	}
	remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );

	wp_add_inline_script(
		'wp-format-library',
		"['core/text-color','core/highlight','core/image','core/language','core/keyboard','core/code','core/strikethrough','core/subscript','core/superscript'].forEach(function(f){try{wp.richText.unregisterFormatType(f);}catch(e){}});"
	);
}, 1 );

/* Revizije: stranice uvek čuvaju istoriju */
add_filter( 'wp_revisions_to_keep', function ( $num, $post ) {
	if ( 'page' === $post->post_type && 0 === (int) $num ) {
		return 30;
	}
	return $num;
}, 10, 2 );

/* ---------------------------------------------------------
 * Server guard: writer sme da promeni samo tekst, linkove i slike.
 * Ako se struktura ili dizajn zaključane stranice razlikuju → snimanje se odbija.
 * ------------------------------------------------------- */
function rmg_content_attr_keys() {
	return array( 'content', 'text', 'url', 'alt', 'id', 'caption', 'href', 'title', 'linkTarget', 'rel', 'citation', 'value', 'label', 'linkDestination', 'mediaId', 'mediaUrl', 'metadata', 'placeholder', 'width', 'height' );
}

function rmg_block_fingerprint( $blocks ) {
	$out  = array();
	$skip = array_flip( rmg_content_attr_keys() );
	foreach ( $blocks as $b ) {
		if ( empty( $b['blockName'] ) ) {
			continue;
		}
		$attrs = array_diff_key( (array) $b['attrs'], $skip );
		ksort( $attrs );
		$out[] = array(
			'n' => $b['blockName'],
			'a' => $attrs,
			'c' => 'core/list' === $b['blockName'] ? array() : rmg_block_fingerprint( $b['innerBlocks'] ),
		);
	}
	return $out;
}

/** Inline stilovi / markeri u tekstu = promena dizajna kroz tekst. */
function rmg_inline_design_count( $html ) {
	return substr_count( $html, 'style=' ) + substr_count( $html, '<mark' ) + substr_count( $html, '<span' );
}

function rmg_guard_locked( $prepared ) {
	if ( ! rmg_is_restricted_user() || empty( $prepared->ID ) || ! isset( $prepared->post_content ) ) {
		return $prepared;
	}
	$old = get_post( $prepared->ID );
	if ( ! $old || false === strpos( $old->post_content, '"templateLock":"contentOnly"' ) ) {
		return $prepared;
	}

	$new_content = $prepared->post_content; // REST sadržaj nije "slashed"; unslash bi pokvario \u002d u klasama

	$same_structure = rmg_block_fingerprint( parse_blocks( $old->post_content ) ) === rmg_block_fingerprint( parse_blocks( $new_content ) );
	$no_new_styling = rmg_inline_design_count( $new_content ) <= rmg_inline_design_count( $old->post_content );

	if ( $same_structure && $no_new_styling ) {
		return $prepared;
	}

	return new WP_Error(
		'rmg_design_locked',
		'Dizajn i raspored ove stranice su zaključani. Možeš da menjaš samo tekst, linkove i logo. Osveži stranicu ili javi administratoru.',
		array( 'status' => 403 )
	);
}
add_filter( 'rest_pre_insert_page', 'rmg_guard_locked' );
add_filter( 'rest_pre_insert_rmg_content', 'rmg_guard_locked' );

require get_theme_file_path( 'inc/media.php' );
require get_theme_file_path( 'inc/shop.php' );
require get_theme_file_path( 'inc/chrome.php' );
require get_theme_file_path( 'inc/contact.php' );
require get_theme_file_path( 'inc/catalog.php' );
require get_theme_file_path( 'inc/cart.php' );
require get_theme_file_path( 'inc/added.php' );
require get_theme_file_path( 'inc/checkout.php' );
require get_theme_file_path( 'inc/order.php' );
require get_theme_file_path( 'inc/turnstile.php' );
require get_theme_file_path( 'inc/account.php' );
require get_theme_file_path( 'inc/emails.php' );
require get_theme_file_path( 'inc/email-layout.php' );
require get_theme_file_path( 'inc/google.php' );
require get_theme_file_path( 'inc/account-area.php' );
require get_theme_file_path( 'inc/home.php' );
require get_theme_file_path( 'inc/product.php' );
require get_theme_file_path( 'inc/product-content.php' );
require get_theme_file_path( 'inc/app.php' );
require get_theme_file_path( 'inc/seo.php' );
