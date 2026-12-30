<?php
/**
 * Pravne stranice (kao draft, objavljuje ih admin) i prekidač "Sajt je javan".
 */

defined( 'ABSPATH' ) || exit;

/* Stranice se prave jednom, kao draft. Postojeće se ne diraju. */
add_action( 'init', function () {
	if ( get_option( 'rmg_legal_pages' ) ) {
		return;
	}
	update_option( 'rmg_legal_pages', '1' );
	$pages = array(
		'terms-of-use'       => 'Terms of Service',
		'return-policy'      => 'Return and Refund Policy',
		'shipping-policy'    => 'Shipping Policy',
		'privacy-policy-new' => 'Privacy Policy (new)',
	);
	kses_remove_filters();
	foreach ( $pages as $slug => $title ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}
		wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'draft',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => wp_slash( file_get_contents( get_theme_file_path( "content/legal/$slug.html" ) ) ), // phpcs:ignore
		) );
	}
	kses_init();
}, 21 );

/* Adresa objavljene stranice ili prazan string. */
function rmg_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : '';
}

/* Saglasnost na checkoutu: WooCommerce je sam traži čim su uslovi objavljeni. */
add_filter( 'woocommerce_get_terms_page_id', function ( $id ) {
	$page = get_page_by_path( 'terms-of-use' );
	return $page && 'publish' === $page->post_status ? $page->ID : $id;
} );
/* Bez celog teksta uslova unutar checkout-a: link otvara stranicu. */
add_action( 'init', function () {
	remove_action( 'woocommerce_checkout_terms_and_conditions', 'wc_terms_and_conditions_page_content', 30 );
} );
add_filter( 'woocommerce_get_terms_and_conditions_checkbox_text', function () {
	$privacy = get_privacy_policy_url() ? ' and <a href="' . esc_url( get_privacy_policy_url() ) . '" target="_blank">Privacy Policy</a>' : '';
	return 'I agree to the [terms]' . $privacy;
} );

/* ---------------------------------------------------------
 * Sajt je javan: Settings → Reading. Isključeno = Coming Soon.
 * ------------------------------------------------------- */
function rmg_is_live() {
	return (bool) get_option( 'rmg_live' );
}

function rmg_is_coming_soon() {
	return is_front_page() && ! rmg_is_live();
}

add_filter( 'option_page_on_front', function ( $id ) {
	$home = get_page_by_path( 'home' );
	if ( ! $home ) {
		return $id;
	}
	if ( rmg_is_live() ) {
		return $home->ID;
	}
	return (int) $id === $home->ID ? (int) get_option( 'rmg_cs_page_id' ) : $id;
} );
add_filter( 'frontpage_template_hierarchy', function ( $templates ) {
	return rmg_is_live() ? array() : $templates;
} );
add_filter( 'rmg_coming_soon_redirect', function ( $on ) {
	return rmg_is_live() ? false : $on;
} );

add_action( 'admin_init', function () {
	register_setting( 'reading', 'rmg_live', array( 'sanitize_callback' => 'absint' ) );
	add_settings_field( 'rmg_live', 'Sajt je javan', function () {
		echo '<label><input type="checkbox" name="rmg_live" value="1"' . checked( rmg_is_live(), true, false ) . '> Ugasi Coming Soon, početna postaje Home</label>';
	}, 'reading' );
} );

/* Ko vidi sajt: svi kad je javan, a pre toga prijavljeni i oni sa preview linkom. */
function rmg_sees_site() {
	return rmg_is_live() || is_user_logged_in() || rmg_has_preview_access();
}

/* Njima nepostojeća adresa ne sme da prikaže Coming Soon. */
add_filter( '404_template_hierarchy', function ( $templates ) {
	return rmg_sees_site() ? array( '404-live.php' ) : $templates;
} );
add_action( 'template_redirect', function () {
	$shop = function_exists( 'is_woocommerce' ) && is_woocommerce();
	if ( rmg_sees_site() && ! $shop && ( is_search() || is_archive() || is_singular( 'post' ) || ( is_home() && ! is_front_page() ) ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
	}
} );
