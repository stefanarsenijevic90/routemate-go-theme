<?php
/**
 * Cloudflare Turnstile za prijavu, registraciju i reset lozinke.
 * Radi samo ako su u wp-config.php upisani RMG_TURNSTILE_SITE_KEY i RMG_TURNSTILE_SECRET_KEY.
 * Ako widget zaključa prijavu, dovoljno je obrisati te dve linije.
 */
defined( 'ABSPATH' ) || exit;

const RMG_TS_MSG = 'Security check failed. Please wait a moment and try again.';

function rmg_ts_on() {
	return defined( 'RMG_TURNSTILE_SITE_KEY' ) && RMG_TURNSTILE_SITE_KEY && defined( 'RMG_TURNSTILE_SECRET_KEY' ) && RMG_TURNSTILE_SECRET_KEY;
}

/* Forma ne ide na server bez tokena: sačeka ga, a ako ne stigne, pokaže widget i razlog. */
function rmg_ts_js() {
	return <<<'JS'
(function(){
var code='';
window.rmgTsShow=function(){document.querySelectorAll('.rm-turnstile').forEach(function(e){e.classList.add('is-on')})};
window.rmgTsError=function(c){code=c};
function token(f){var i=f.querySelector('[name="cf-turnstile-response"]');return i&&i.value}
document.addEventListener('submit',function(e){
var f=e.target,w=f.querySelector&&f.querySelector('.rm-turnstile');
if(!w||token(f)){return}
e.preventDefault();e.stopImmediatePropagation();
if(f.rmgWait){return}
var button=e.submitter,start=Date.now(),msg=f.querySelector('.rm-turnstile-msg');
msg.textContent='Checking your browser\u2026';
f.rmgWait=setInterval(function(){
var ok=token(f);
if(!ok&&Date.now()-start<10000){return}
clearInterval(f.rmgWait);f.rmgWait=null;
if(ok){msg.textContent='';f.requestSubmit(button||undefined);return}
w.classList.add('is-on');
msg.textContent='We could not verify your browser. Reload the page or try another browser.'+(code?' (Error '+code+')':'');
},250);
},true);
})();
JS;
}

/* Widget se vidi samo kad Cloudflare traži klik; inače ne zauzima mesto u formi. */
function rmg_ts_field( $action ) {
	if ( ! rmg_ts_on() ) {
		return '';
	}
	// Isti handle kao u CF7, da se skripta ne učita dvaput.
	wp_enqueue_script( 'cloudflare-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, array( 'strategy' => 'async', 'in_footer' => true ) ); // phpcs:ignore
	static $done = false;
	$css         = '';
	if ( ! $done ) {
		$done = true;
		$css  = '<style>.rm-turnstile:not(.is-on){position:absolute;width:300px;height:0;overflow:hidden}.rm-turnstile-msg{margin:8px 0 12px;font-size:13px;line-height:18px;color:#626267}.rm-turnstile-msg:empty{display:none}</style>'
			. '<script>' . rmg_ts_js() . '</script>';
	}
	return $css . '<div class="cf-turnstile rm-turnstile" data-sitekey="' . esc_attr( RMG_TURNSTILE_SITE_KEY ) . '" data-action="' . esc_attr( $action ) . '" data-appearance="interaction-only" data-size="flexible" data-theme="light" data-before-interactive-callback="rmgTsShow" data-error-callback="rmgTsError"></div><p class="rm-turnstile-msg" role="status"></p>';
}

/* Token važi jednom, pa se rezultat pamti za ceo zahtev. Ako Cloudflare ne odgovori, forma se odbija. */
function rmg_ts_ok() {
	static $ok = null;
	if ( ! rmg_ts_on() ) {
		return true;
	}
	if ( null !== $ok ) {
		return $ok;
	}
	$token = sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ?? '' ) ); // phpcs:ignore
	if ( '' === $token ) {
		return $ok = false;
	}
	$res  = wp_remote_post( 'https://challenges.cloudflare.com/turnstile/v0/siteverify', array(
		'timeout' => 10,
		'body'    => array( 'secret' => RMG_TURNSTILE_SECRET_KEY, 'response' => $token ),
	) );
	$body = is_wp_error( $res ) ? array() : json_decode( wp_remote_retrieve_body( $res ), true );
	return $ok = ! empty( $body['success'] );
}

/* Prijava na My account. */
add_filter( 'woocommerce_process_login_errors', function ( $errors ) {
	if ( ! rmg_ts_ok() ) {
		$errors->add( 'rmg_turnstile', RMG_TS_MSG );
	}
	return $errors;
} );

/* wp-login.php: prijava i zaboravljena lozinka. */
foreach ( array( 'login_form', 'lostpassword_form' ) as $rmg_hook ) {
	add_action( $rmg_hook, function () {
		echo rmg_ts_field( 'wp-login' ); // phpcs:ignore
	} );
}
add_filter( 'authenticate', function ( $user ) {
	if ( 'wp-login.php' === ( $GLOBALS['pagenow'] ?? '' ) && isset( $_POST['log'], $_POST['pwd'] ) && ! rmg_ts_ok() ) { // phpcs:ignore
		return new WP_Error( 'rmg_turnstile', RMG_TS_MSG );
	}
	return $user;
}, 30 );
add_action( 'lostpassword_post', function ( $errors ) {
	if ( 'wp-login.php' === ( $GLOBALS['pagenow'] ?? '' ) && ! is_admin() && ! rmg_ts_ok() ) {
		$errors->add( 'rmg_turnstile', RMG_TS_MSG );
	}
} );
