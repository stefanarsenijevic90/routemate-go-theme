<?php
/**
 * Nalog: prijava, registracija sa kodom iz mejla i lozinke (Figma 2063:7647).
 * Prijavu i lozinke obrađuje WooCommerce; tema menja izgled i dodaje verifikaciju mejla.
 */
defined( 'ABSPATH' ) || exit;

const RMG_REG_COOKIE = 'rmg_register';
const RMG_REG_TTL    = 900; // Kod važi 15 minuta.

add_action( 'wp_enqueue_scripts', function () {
	if ( function_exists( 'is_account_page' ) && is_account_page() && ( ! is_user_logged_in() || isset( $_GET['rm'] ) ) ) { // phpcs:ignore
		wp_enqueue_style( 'rmg-account', get_theme_file_uri( 'assets/css/account.css' ), array( 'rmg-shop' ), RMG_VER );
		wp_enqueue_script( 'rmg-account', get_theme_file_uri( 'assets/js/account.js' ), array(), RMG_VER, true );
	}
}, 102 );

function rmg_account_url( $screen = '' ) {
	$url = wc_get_page_permalink( 'myaccount' );
	return $screen ? add_query_arg( 'rm', $screen, $url ) : $url;
}

/* ---------- Delovi kartice ---------- */

function rmg_auth_open( $title, $text, $icon = '', $social = false ) {
	$icons = array(
		'lock'  => 'M7 10V6a5 5 0 0 1 10 0v4M6 10h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2Zm6 5v2',
		'mail'  => 'M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Zm-2 2 9 6 9-6',
		'check' => 'm5 12 4 4L19 6',
	);
	echo '<div class="rm-auth' . ( $social ? ' rm-auth--social' : '' ) . '"><div class="rm-auth__card">';
	echo '<div class="rm-auth__head">';
	if ( $icon ) {
		echo '<span class="rm-auth__icon' . ( 'check' === $icon ? ' is-success' : '' ) . '" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="' . esc_attr( $icons[ $icon ] ) . '"/></svg></span>';
	}
	echo '<div class="rm-auth__text"><h1>' . esc_html( $title ) . '</h1><p>' . esc_html( $text ) . '</p></div></div>';
	wc_print_notices();
}

function rmg_auth_close() {
	echo '</div></div>';
}

function rmg_field( $name, $label, $type = 'text', $attr = '', $value = '' ) {
	$id  = 'rm-' . $name;
	$eye = 'password' === $type ? '<button type="button" class="rm-field__eye" aria-label="Show password" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12ZM15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg></button>' : '';
	printf(
		'<div class="rm-field"><input type="%1$s" id="%2$s" name="%3$s" value="%4$s" placeholder=" " %5$s><label for="%2$s">%6$s</label>%7$s</div>',
		esc_attr( $type ),
		esc_attr( $id ),
		esc_attr( $name ),
		esc_attr( $value ),
		$attr, // phpcs:ignore
		esc_html( $label ),
		$eye // phpcs:ignore
	);
}

/* Google dugme po dizajnu; bez podataka u wp-config.php stoji, ali ne radi ništa (inc/google.php). */
function rmg_social( $label = 'Log in with Google' ) {
	$ready = rmg_google_ready();
	?>
<div class="rm-auth__social">
	<div class="rm-auth__or">or</div>
	<?php if ( $ready ) : ?><a class="rm-social" href="<?php echo esc_url( rmg_account_url( 'google-start' ) ); ?>"><?php else : ?><button type="button" class="rm-social"><?php endif; ?>
	<svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><path fill="#4285F4" d="M19.211 10.191c0-.675-.057-1.328-.165-1.951H9.983v3.697h5.191a4.45 4.45 0 0 1-1.92 2.917v2.4h3.099c1.814-1.671 2.858-4.143 2.858-7.063Z"/><path fill="#34A853" d="M9.983 19.571c2.594 0 4.777-.85 6.37-2.315l-3.099-2.402c-.861.58-1.971.919-3.271.919-2.506 0-4.635-1.689-5.395-3.963H1.397v2.473a9.6 9.6 0 0 0 8.586 5.29Z"/><path fill="#FABB05" d="M4.589 11.81a5.76 5.76 0 0 1 0-3.674V5.663H1.397a9.6 9.6 0 0 0 0 8.618l3.192-2.472Z"/><path fill="#E94235" d="M9.983 4.173c1.417 0 2.686.486 3.686 1.44l2.743-2.74A9.58 9.58 0 0 0 9.984.374 9.6 9.6 0 0 0 1.399 5.663L4.59 8.136c.76-2.275 2.889-3.963 5.394-3.963Z"/></svg><span><?php echo esc_html( $label ); ?></span>
	<?php echo $ready ? '</a>' : '</button>'; ?>
</div>
	<?php
}

/* ---------- Registracija i kod ---------- */

function rmg_reg_token() {
	return isset( $_COOKIE[ RMG_REG_COOKIE ] ) ? preg_replace( '/[^a-zA-Z0-9]/', '', wp_unslash( $_COOKIE[ RMG_REG_COOKIE ] ) ) : ''; // phpcs:ignore
}

function rmg_reg_get() {
	$token = rmg_reg_token();
	$data  = $token ? get_transient( 'rmg_reg_' . $token ) : false;
	return is_array( $data ) ? $data : null;
}

function rmg_reg_save( $data, $token ) {
	set_transient( 'rmg_reg_' . $token, $data, HOUR_IN_SECONDS );
}

function rmg_reg_cookie( $token ) {
	setcookie( RMG_REG_COOKIE, $token, $token ? time() + HOUR_IN_SECONDS : time() - DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
	$_COOKIE[ RMG_REG_COOKIE ] = $token;
}

/* Ograničenje po IP adresi i po primaocu, da forma ne može da se zloupotrebi za slanje mejlova.
   IP adresa može da se lažira zaglavljem, pa ograničenje po primaocu štiti pojedinačnu adresu. */
function rmg_throttled( $email = '' ) {
	$limits = array( 'rmg_ip_' . md5( WC_Geolocation::get_ip_address() ) => 12 );
	if ( '' !== $email ) {
		$limits[ 'rmg_to_' . md5( strtolower( $email ) ) ] = 6;
	}
	foreach ( $limits as $key => $max ) {
		if ( (int) get_transient( $key ) >= $max ) {
			return true;
		}
	}
	foreach ( $limits as $key => $max ) {
		set_transient( $key, (int) get_transient( $key ) + 1, HOUR_IN_SECONDS );
	}
	return false;
}

function rmg_send_code( &$data ) {
	$mailer = WC()->mailer();
	if ( email_exists( $data['email'] ) ) {
		// Isti ekran i za postojeći mejl, da se ne otkriva ko ima nalog.
		$subject = 'You already have a RouteMate GO account';
		$body    = '<p>Someone tried to create an account with this email address. You already have one.</p><p><a href="' . esc_url( rmg_account_url() ) . '">Log in</a> or <a href="' . esc_url( wc_lostpassword_url() ) . '">reset your password</a>.</p>';
		$data['code'] = '';
	} else {
		$code         = (string) random_int( 100000, 999999 );
		$data['code'] = wp_hash_password( $code );
		$subject      = 'Your RouteMate GO verification code';
		$body         = '<p>Enter this code to verify your email address:</p><p style="font-size:32px;font-weight:700;letter-spacing:6px">' . $code . '</p><p>The code expires in 15 minutes. If you did not request it, ignore this email.</p>';
	}
	$data['sent']    = time();
	$data['expires'] = time() + RMG_REG_TTL;
	$data['tries']   = 0;
	$data['sends']   = isset( $data['sends'] ) ? $data['sends'] + 1 : 1;
	$mail             = new WC_Email(); // wrap_message() sam ne primenjuje stilove.
	$mail->email_type = 'html';
	return $mailer->send( $data['email'], $subject, $mail->style_inline( $mailer->wrap_message( 'Verify your email', $body ) ) );
}

add_action( 'wp_loaded', function () {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['rmg_auth'] ) || is_user_logged_in() ) { // phpcs:ignore
		return;
	}
	$action = sanitize_key( $_POST['rmg_auth'] );
	if ( ! isset( $_POST['_rmg'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_rmg'] ) ), 'rmg_auth' ) ) {
		wc_add_notice( 'Your session expired. Please try again.', 'error' );
		return;
	}
	if ( ( 'register' === $action || 'resend' === $action ) && ! rmg_ts_ok() ) {
		wc_add_notice( RMG_TS_MSG, 'error' );
		return;
	}
	if ( 'register' === $action ) {
		$in    = array();
		foreach ( array( 'first_name', 'last_name', 'email' ) as $k ) {
			$in[ $k ] = sanitize_text_field( wp_unslash( $_POST[ $k ] ?? '' ) );
		}
		$pass  = (string) ( $_POST['password'] ?? '' ); // phpcs:ignore
		$again = (string) ( $_POST['password_confirm'] ?? '' ); // phpcs:ignore
		if ( '' === $in['first_name'] || '' === $in['last_name'] ) {
			wc_add_notice( 'Enter your first and last name.', 'error' );
		} elseif ( ! is_email( $in['email'] ) ) {
			wc_add_notice( 'Enter a valid email address.', 'error' );
		} elseif ( strlen( $pass ) < 8 ) {
			wc_add_notice( 'Use at least 8 characters.', 'error' );
		} elseif ( $pass !== $again ) {
			wc_add_notice( 'Passwords do not match.', 'error' );
		} elseif ( rmg_throttled( $in['email'] ) ) {
			wc_add_notice( 'Too many attempts. Please try again in an hour.', 'error' );
		}
		if ( wc_notice_count( 'error' ) ) {
			return;
		}
		$token        = wp_generate_password( 32, false );
		$in['hash']   = wp_hash_password( $pass );
		if ( ! rmg_send_code( $in ) ) {
			wc_add_notice( 'We could not send the email. Please try again.', 'error' );
			return;
		}
		rmg_reg_cookie( $token );
		rmg_reg_save( $in, $token );
		wp_safe_redirect( rmg_account_url( 'verify' ) );
		exit;
	}

	$data  = rmg_reg_get();
	$token = rmg_reg_token();
	if ( ! $data ) {
		wc_add_notice( 'Your verification expired. Please create the account again.', 'error' );
		wp_safe_redirect( rmg_account_url( 'register' ) );
		exit;
	}
	if ( 'resend' === $action ) {
		if ( time() - $data['sent'] < 60 ) {
			wc_add_notice( 'Please wait a minute before asking for a new code.', 'error' );
		} elseif ( $data['sends'] >= 5 || rmg_throttled( $data['email'] ) ) {
			wc_add_notice( 'Too many attempts. Please try again in an hour.', 'error' );
		} elseif ( rmg_send_code( $data ) ) {
			rmg_reg_save( $data, $token );
			wc_add_notice( 'We sent you a new code.', 'success' );
		}
		wp_safe_redirect( rmg_account_url( 'verify' ) );
		exit;
	}
	if ( 'verify' === $action ) {
		$code = preg_replace( '/\D/', '', (string) wp_unslash( $_POST['code'] ?? '' ) ); // phpcs:ignore
		if ( $data['tries'] >= 5 || time() > $data['expires'] ) {
			wc_add_notice( 'This code has expired. Request a new one.', 'error' );
			return;
		}
		++$data['tries'];
		rmg_reg_save( $data, $token );
		if ( ! $data['code'] || ! wp_check_password( $code, $data['code'] ) ) {
			wc_add_notice( 'That code is not correct.', 'error' );
			return;
		}
		$id = wc_create_new_customer( $data['email'], '', wp_generate_password( 24 ), array( 'first_name' => $data['first_name'], 'last_name' => $data['last_name'] ) );
		if ( is_wp_error( $id ) ) {
			wc_add_notice( $id->get_error_message(), 'error' );
			return;
		}
		// Lozinka je sačuvana samo kao heš, pa se upisuje direktno.
		global $wpdb;
		$wpdb->update( $wpdb->users, array( 'user_pass' => $data['hash'] ), array( 'ID' => $id ) ); // phpcs:ignore
		clean_user_cache( $id );
		delete_transient( 'rmg_reg_' . $token );
		rmg_reg_cookie( '' );
		wc_update_new_customer_past_orders( $id ); // Mejl je potvrđen, pa se vezuju ranije porudžbine.
		wc_set_customer_auth_cookie( $id );
		wp_safe_redirect( rmg_account_url( 'welcome' ) );
		exit;
	}
}, 15 );

/* ---------- Lozinke i prijava ---------- */

/* Ne otkrivamo da li nalog postoji: uvek "Check your email". */
add_action( 'wp_loaded', function () {
	if ( ! isset( $_POST['wc_reset_password'], $_POST['user_login'], $_POST['woocommerce-lost-password-nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['woocommerce-lost-password-nonce'] ) ), 'lost_password' ) ) {
		return;
	}
	if ( ! rmg_ts_ok() ) {
		// Preusmerenje, da WooCommerce posle ovoga ne bi ipak poslao mejl.
		// Gost bez sesije bi izgubio poruku pri preusmerenju.
		if ( WC()->session && ! WC()->session->has_session() ) {
			WC()->session->set_customer_session_cookie( true );
		}
		wc_add_notice( RMG_TS_MSG, 'error' );
		wp_safe_redirect( wc_lostpassword_url() );
		exit;
	}
	if ( ! rmg_throttled( sanitize_text_field( wp_unslash( $_POST['user_login'] ) ) ) ) {
		WC_Shortcode_My_Account::retrieve_password();
	}
	wc_clear_notices();
	wp_safe_redirect( add_query_arg( 'reset-link-sent', 'true', wc_lostpassword_url() ) );
	exit;
}, 10 );

add_action( 'validate_password_reset', function ( $errors ) {
	if ( isset( $_POST['password_1'] ) && '' !== $_POST['password_1'] && strlen( (string) $_POST['password_1'] ) < 8 ) { // phpcs:ignore
		$errors->add( 'rmg_short', 'Use at least 8 characters.' );
	}
} );

add_filter( 'login_errors', function ( $message ) {
	if ( isset( $_POST['woocommerce-login-nonce'] ) ) { // phpcs:ignore
		return false !== strpos( $message, RMG_TS_MSG ) ? RMG_TS_MSG : 'Incorrect email or password.';
	}
	return $message;
} );

/* "You're all set!" posle potvrde mejla. */
add_filter( 'pre_do_shortcode_tag', function ( $out, $tag ) {
	if ( 'woocommerce_my_account' !== $tag || ! is_user_logged_in() || 'welcome' !== ( $_GET['rm'] ?? '' ) ) { // phpcs:ignore
		return $out;
	}
	ob_start();
	rmg_auth_open( "You're all set!", 'Your RouteMate GO account is ready. Start exploring or manage your devices.', 'check' );
	echo '<div class="rm-auth__actions"><a class="rm-btn" href="' . esc_url( rmg_account_url() ) . '">Go to my account</a><a class="rm-btn rm-btn--line" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">Continue shopping</a></div>';
	rmg_auth_close();
	return rmg_flat( ob_get_clean() );
}, 10, 2 );
