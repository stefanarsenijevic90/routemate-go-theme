<?php
/**
 * Prijava preko Google naloga (OAuth 2.0 / OpenID Connect, server strana).
 * Podaci se čitaju iz wp-config.php:
 *   define( 'RMG_GOOGLE_CLIENT_ID', '...' );
 *   define( 'RMG_GOOGLE_CLIENT_SECRET', '...' );
 * Redirect URI u Google konzoli: https://<domen>/my-account/?rm=google
 */
defined( 'ABSPATH' ) || exit;

const RMG_G_COOKIE = 'rmg_google';

function rmg_google_ready() {
	return defined( 'RMG_GOOGLE_CLIENT_ID' ) && RMG_GOOGLE_CLIENT_ID && defined( 'RMG_GOOGLE_CLIENT_SECRET' ) && RMG_GOOGLE_CLIENT_SECRET;
}

function rmg_google_cookie( $value ) {
	setcookie( RMG_G_COOKIE, $value, array(
		'expires'  => $value ? time() + 600 : time() - DAY_IN_SECONDS,
		'path'     => COOKIEPATH ? COOKIEPATH : '/',
		'domain'   => COOKIE_DOMAIN ? COOKIE_DOMAIN : '',
		'secure'   => is_ssl(),
		'httponly' => true,
		'samesite' => 'Lax',
	) );
}

/* $code je kratka oznaka koraka koji nije prošao (bez ikakvih podataka), radi dijagnostike. */
function rmg_google_fail( $message = 'Google sign-in did not complete. Please try again.', $code = '' ) {
	if ( $code ) {
		$message .= ' (' . sanitize_key( $code ) . ')';
		error_log( 'RouteMate Google sign-in: ' . sanitize_key( $code ) ); // phpcs:ignore
	}
	if ( WC()->session && ! WC()->session->has_session() ) {
		WC()->session->set_customer_session_cookie( true );
	}
	wc_add_notice( $message, 'error' );
	wp_safe_redirect( rmg_account_url() );
	exit;
}

add_action( 'wp_loaded', function () {
	$screen = isset( $_GET['rm'] ) ? sanitize_key( $_GET['rm'] ) : ''; // phpcs:ignore
	if ( ( 'google' !== $screen && 'google-start' !== $screen ) || ! rmg_google_ready() || is_admin() ) {
		return;
	}
	nocache_headers();
	if ( is_user_logged_in() ) {
		wp_safe_redirect( rmg_account_url() );
		exit;
	}

	if ( 'google-start' === $screen ) {
		$state = wp_generate_password( 32, false );
		$nonce = wp_generate_password( 32, false );
		rmg_google_cookie( $state . '.' . $nonce );
		wp_redirect( 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query( array( // phpcs:ignore
			'client_id'     => RMG_GOOGLE_CLIENT_ID,
			'redirect_uri'  => rmg_account_url( 'google' ),
			'response_type' => 'code',
			'scope'         => 'openid email profile',
			'state'         => $state,
			'nonce'         => $nonce,
			'prompt'        => 'select_account',
		) ) );
		exit;
	}

	// Direktno otvorena adresa ili odustajanje na Google ekranu: nazad na prijavu, bez poruke o grešci.
	$denied = 'access_denied' === sanitize_key( $_GET['error'] ?? '' ); // phpcs:ignore
	if ( $denied || ( empty( $_GET['code'] ) && empty( $_GET['state'] ) && empty( $_GET['error'] ) ) ) { // phpcs:ignore
		wp_safe_redirect( rmg_account_url() );
		exit;
	}

	$saved = explode( '.', sanitize_text_field( wp_unslash( $_COOKIE[ RMG_G_COOKIE ] ?? '' ) ) );
	$state = sanitize_text_field( wp_unslash( $_GET['state'] ?? '' ) ); // phpcs:ignore
	$code  = sanitize_text_field( wp_unslash( $_GET['code'] ?? '' ) ); // phpcs:ignore
	rmg_google_cookie( '' );
	$generic = 'Google sign-in did not complete. Please try again.';
	if ( 2 !== count( $saved ) || ! $saved[0] ) {
		rmg_google_fail( $generic, 'no-cookie' );
	}
	if ( ! hash_equals( $saved[0], $state ) ) {
		rmg_google_fail( $generic, 'state' );
	}
	if ( ! $code ) {
		rmg_google_fail( $generic, 'no-code-' . sanitize_key( $_GET['error'] ?? '' ) ); // phpcs:ignore
	}

	// Token stiže direktno od Google-a preko HTTPS-a, pa je dovoljna provera polja u id_token.
	$res   = wp_remote_post( 'https://oauth2.googleapis.com/token', array(
		'timeout' => 15,
		'body'    => array(
			'code'          => $code,
			'client_id'     => RMG_GOOGLE_CLIENT_ID,
			'client_secret' => RMG_GOOGLE_CLIENT_SECRET,
			'redirect_uri'  => rmg_account_url( 'google' ),
			'grant_type'    => 'authorization_code',
		),
	) );
	$body  = is_wp_error( $res ) ? array() : json_decode( wp_remote_retrieve_body( $res ), true );
	$parts = explode( '.', (string) ( $body['id_token'] ?? '' ) );
	$claim = 3 === count( $parts ) ? json_decode( base64_decode( strtr( $parts[1], '-_', '+/' ) ), true ) : null; // phpcs:ignore

	if ( is_wp_error( $res ) ) {
		rmg_google_fail( $generic, 'network' );
	}
	if ( ! is_array( $claim ) ) {
		// Npr. token-invalid_client = pogrešan Client ID ili Secret.
		rmg_google_fail( $generic, 'token-' . sanitize_key( $body['error'] ?? wp_remote_retrieve_response_code( $res ) ) );
	}
	$bad = '';
	if ( ! in_array( $claim['iss'] ?? '', array( 'accounts.google.com', 'https://accounts.google.com' ), true ) || RMG_GOOGLE_CLIENT_ID !== ( $claim['aud'] ?? '' ) ) {
		$bad = 'audience';
	} elseif ( time() >= (int) ( $claim['exp'] ?? 0 ) ) {
		$bad = 'expired';
	} elseif ( ! hash_equals( $saved[1], (string) ( $claim['nonce'] ?? '' ) ) ) {
		$bad = 'nonce';
	} elseif ( empty( $claim['sub'] ) || empty( $claim['email'] ) || true !== filter_var( $claim['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN ) ) {
		$bad = 'email';
	}
	if ( $bad ) {
		rmg_google_fail( $generic, $bad );
	}

	$sub   = sanitize_text_field( $claim['sub'] );
	$email = sanitize_email( $claim['email'] );
	// Google garantuje vlasništvo adrese samo za Gmail i Google Workspace domene.
	$owns  = preg_match( '/@gmail\.com$/i', $email ) || ! empty( $claim['hd'] );
	$found = get_users( array( 'meta_key' => '_rmg_google_sub', 'meta_value' => $sub, 'number' => 1 ) ); // phpcs:ignore
	$user  = $found ? $found[0] : get_user_by( 'email', $email );
	$new   = false;

	if ( $user ) {
		// Nalozi sa pristupom administraciji se prijavljuju samo lozinkom.
		if ( user_can( $user, 'edit_posts' ) || user_can( $user, 'manage_woocommerce' ) ) {
			rmg_google_fail( 'Please log in with your password.' );
		}
		if ( ! $found && ! $owns ) {
			rmg_google_fail( 'An account with this email already exists. Please log in with your password.' );
		}
		$id = $user->ID;
	} else {
		$id = wc_create_new_customer( $email, '', wp_generate_password( 24 ), array(
			'first_name' => sanitize_text_field( $claim['given_name'] ?? '' ),
			'last_name'  => sanitize_text_field( $claim['family_name'] ?? '' ),
		) );
		if ( is_wp_error( $id ) ) {
			rmg_google_fail();
		}
		$new = true;
		if ( $owns ) {
			wc_update_new_customer_past_orders( $id );
		}
	}
	update_user_meta( $id, '_rmg_google_sub', $sub );
	wc_set_customer_auth_cookie( $id );
	wp_safe_redirect( rmg_account_url( $new ? 'welcome' : '' ) );
	exit;
}, 16 );
