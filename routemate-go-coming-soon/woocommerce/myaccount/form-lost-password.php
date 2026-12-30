<?php
/**
 * @version 9.2.0
 */
defined( 'ABSPATH' ) || exit;

rmg_auth_open( 'Forgot your password?', "Enter the email address associated with your account. We'll send you a link to reset your password.", 'lock' );
?>
<form method="post" class="rm-auth__form">
	<?php rmg_field( 'user_login', 'Email address', 'email', 'autocomplete="email" required' ); ?>
	<input type="hidden" name="wc_reset_password" value="true">
	<?php wp_nonce_field( 'lost_password', 'woocommerce-lost-password-nonce' ); ?>
	<?php echo rmg_ts_field( 'lostpassword' ); // phpcs:ignore ?>
	<button type="submit" class="rm-btn">Send reset link</button>
</form>
<p class="rm-auth__foot"><a class="rm-link" href="<?php echo esc_url( rmg_account_url() ); ?>">Back to log in</a></p>
<?php
rmg_auth_close();
