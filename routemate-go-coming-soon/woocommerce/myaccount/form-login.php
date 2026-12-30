<?php
/**
 * Prijava, registracija, verifikacija mejla i "Password updated".
 *
 * @version 9.9.0
 */
defined( 'ABSPATH' ) || exit;

$screen = isset( $_GET['rm'] ) ? sanitize_key( $_GET['rm'] ) : ''; // phpcs:ignore
$data   = rmg_reg_get();
$post   = function ( $k ) use ( $data ) {
	if ( isset( $_POST[ $k ] ) ) { // phpcs:ignore
		return sanitize_text_field( wp_unslash( $_POST[ $k ] ) ); // phpcs:ignore
	}
	return $data[ $k ] ?? '';
};

if ( isset( $_GET['password-reset'] ) ) { // phpcs:ignore
	wc_clear_notices();
	rmg_auth_open( 'Password updated', 'Your password has been changed. You can now log in using your new password.', 'check' );
	echo '<div class="rm-auth__actions"><a class="rm-btn" href="' . esc_url( rmg_account_url() ) . '">Log in</a></div>';

} elseif ( 'verify' === $screen && $data ) {
	rmg_auth_open( 'Verify your email', 'Enter the 6-digit verification code we sent to ' . $data['email'] . '.', 'mail' );
	?>
<form method="post" class="rm-auth__form">
	<?php rmg_field( 'code', 'Verification code', 'text', 'inputmode="numeric" autocomplete="one-time-code" maxlength="6" required' ); ?>
	<input type="hidden" name="rmg_auth" value="verify"><?php wp_nonce_field( 'rmg_auth', '_rmg', false ); ?>
	<button type="submit" class="rm-btn">Verify email</button>
</form>
<form method="post" class="rm-auth__foot"><span>Didn't receive a code?</span><?php echo rmg_ts_field( 'resend' ); // phpcs:ignore ?><input type="hidden" name="rmg_auth" value="resend"><?php wp_nonce_field( 'rmg_auth', '_rmg', false ); ?><button type="submit" class="rm-link">Resend code</button></form>
<p class="rm-auth__foot"><a class="rm-link" href="<?php echo esc_url( rmg_account_url( 'register' ) ); ?>">Change email address</a></p>
	<?php

} elseif ( 'register' === $screen || 'verify' === $screen ) {
	rmg_auth_open( 'Create an account', 'Create an account to manage your devices, orders and subscriptions.', '', true );
	?>
<form method="post" class="rm-auth__form" action="<?php echo esc_url( rmg_account_url( 'register' ) ); ?>">
	<div class="rm-auth__row">
		<?php rmg_field( 'first_name', 'First name', 'text', 'autocomplete="given-name" required', $post( 'first_name' ) ); ?>
		<?php rmg_field( 'last_name', 'Last name', 'text', 'autocomplete="family-name" required', $post( 'last_name' ) ); ?>
	</div>
	<?php rmg_field( 'email', 'Email address', 'email', 'autocomplete="email" required', $post( 'email' ) ); ?>
	<?php rmg_field( 'password', 'Password', 'password', 'autocomplete="new-password" minlength="8" required' ); ?>
	<p class="rm-auth__hint">Use at least 8 characters.</p>
	<?php rmg_field( 'password_confirm', 'Confirm password', 'password', 'autocomplete="new-password" minlength="8" required' ); ?>
	<p class="rm-auth__legal">By creating an account, you agree to our <a href="<?php echo esc_url( home_url( '/terms-of-use/' ) ); ?>">Terms of Use</a> and <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>.</p>
	<?php echo rmg_ts_field( 'register' ); // phpcs:ignore ?>
	<input type="hidden" name="rmg_auth" value="register"><?php wp_nonce_field( 'rmg_auth', '_rmg', false ); ?>
	<button type="submit" class="rm-btn">Create account</button>
</form>
<?php rmg_social( 'Sign up with Google' ); ?>
<p class="rm-auth__foot"><span>Already have an account?</span><a class="rm-link" href="<?php echo esc_url( rmg_account_url() ); ?>">Log in</a></p>
	<?php

} else {
	rmg_auth_open( 'Log in', 'Welcome back. Log in to manage your account.', '', true );
	?>
<form method="post" class="rm-auth__form">
	<?php rmg_field( 'username', 'Email address', 'text', 'autocomplete="username" required', $post( 'username' ) ); ?>
	<?php rmg_field( 'password', 'Password', 'password', 'autocomplete="current-password" required' ); ?>
	<div class="rm-auth__opts">
		<label class="rm-auth__check"><input type="checkbox" name="rememberme" value="forever"> Remember me</label>
		<a class="rm-link" href="<?php echo esc_url( wc_lostpassword_url() ); ?>">Forgot password?</a>
	</div>
	<?php echo rmg_ts_field( 'login' ); // phpcs:ignore ?>
	<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
	<button type="submit" class="rm-btn" name="login" value="Log in">Log in</button>
</form>
<?php rmg_social(); ?>
<p class="rm-auth__foot"><span>New to RouteMate GO?</span><a class="rm-link" href="<?php echo esc_url( rmg_account_url( 'register' ) ); ?>">Create an account</a></p>
	<?php
}
rmg_auth_close();
