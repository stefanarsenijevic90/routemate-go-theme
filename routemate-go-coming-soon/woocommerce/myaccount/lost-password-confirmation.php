<?php
/**
 * @version 3.9.0
 */
defined( 'ABSPATH' ) || exit;

rmg_auth_open( 'Check your email', "If an account exists for that email, we\xE2\x80\x99ve sent password reset instructions. Check your inbox and spam folder.", 'mail' );
?>
<div class="rm-auth__actions"><a class="rm-btn" href="<?php echo esc_url( rmg_account_url() ); ?>">Back to log in</a></div>
<p class="rm-auth__foot"><a class="rm-link" href="<?php echo esc_url( wc_lostpassword_url() ); ?>">Try another email</a></p>
<?php
rmg_auth_close();
