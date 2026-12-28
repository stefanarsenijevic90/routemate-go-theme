<?php
/**
 * @version 9.2.0
 */
defined( 'ABSPATH' ) || exit;

rmg_auth_open( 'Reset your password', 'Choose a new password for your RouteMate GO account.', 'lock' );
?>
<form method="post" class="rm-auth__form">
	<?php rmg_field( 'password_1', 'New password', 'password', 'autocomplete="new-password" minlength="8" required' ); ?>
	<p class="rm-auth__hint">Use at least 8 characters.</p>
	<?php rmg_field( 'password_2', 'Confirm new password', 'password', 'autocomplete="new-password" minlength="8" required' ); ?>
	<input type="hidden" name="reset_key" value="<?php echo esc_attr( $args['key'] ); ?>">
	<input type="hidden" name="reset_login" value="<?php echo esc_attr( $args['login'] ); ?>">
	<input type="hidden" name="wc_reset_password" value="true">
	<?php wp_nonce_field( 'reset_password', 'woocommerce-reset-password-nonce' ); ?>
	<button type="submit" class="rm-btn">Reset password</button>
</form>
<p class="rm-auth__foot"><a class="rm-link" href="<?php echo esc_url( rmg_account_url() ); ?>">Back to log in</a></p>
<?php
rmg_auth_close();
