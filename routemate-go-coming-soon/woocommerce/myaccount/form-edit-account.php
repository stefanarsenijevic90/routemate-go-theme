<?php
/**
 * Settings po dizajnu panela. Obrada je u inc/account-area.php.
 *
 * @version 9.7.0
 */
defined( 'ABSPATH' ) || exit;

$uid   = get_current_user_id();
$phone = (string) get_user_meta( $uid, 'billing_phone', true );
$open  = isset( $_GET['dialog'] ) ? sanitize_key( $_GET['dialog'] ) : ''; // phpcs:ignore
$row   = function ( $title, $value, $button ) {
	return '<div class="m-row m-profile">' . rmg_label( esc_html( $title ), esc_html( $value ) ) . $button . '</div>';
};
rmg_panel( 'Profile',
	$row( 'Display name', $user->display_name, rmg_dialog_button( 'profile', 'Edit profile' ) )
	. $row( 'Login email', $user->user_email, rmg_dialog_button( 'email', 'Change email' ) )
	. $row( 'Phone', $phone ? $phone : 'Not set', rmg_dialog_button( 'phone', $phone ? 'Edit phone' : 'Add phone' ) )
);
rmg_panel( 'Account access', '<div class="m-actions">' . rmg_dialog_button( 'password', 'Change password', 'm-secondary' ) . rmg_dialog_button( 'sessions', 'Log out of all devices' ) . '</div>' );
rmg_panel( 'Privacy', '<div class="m-actions">' . rmg_dialog_button( 'export', 'Request my data' ) . rmg_dialog_button( 'erase', 'Delete account', 'm-danger' ) . '</div>' );

$form = function ( $action ) {
	return array(
		'action' => wc_get_account_endpoint_url( 'edit-account' ),
		'hidden' => array( 'rmg_acc' => $action, '_rmg' => wp_create_nonce( 'rmg_acc' ) ),
	);
};
$dialog = function ( $id, $title, $body, $submit ) use ( $form, $open ) {
	rmg_dialog( $id, $title, $body, $submit, $form( $id ), $id === $open );
};
$dialog( 'profile', 'Edit profile', rmg_input( 'first_name', 'First name', $user->first_name ) . rmg_input( 'last_name', 'Last name', $user->last_name ) . rmg_input( 'display_name', 'Display name', $user->display_name ), 'Save changes' );
$dialog( 'email', 'Change email', '<p>Current email: ' . esc_html( $user->user_email ) . '</p>' . rmg_input( 'email', 'New email address', '', 'type="email" maxlength="100" autocomplete="off"' ) . rmg_ts_field( 'email' ), 'Continue' );
$pending = get_transient( 'rmg_email_' . $uid );
if ( $pending ) {
	$dialog( 'code', 'Verify your email', '<p>Enter the 6-digit code we sent to ' . esc_html( $pending['email'] ) . '.</p>' . rmg_input( 'code', 'Verification code', '', 'inputmode="numeric" maxlength="6" pattern="[0-9]{6}" autocomplete="one-time-code"' ), 'Verify email' );
}
$dialog( 'phone', 'Phone number', rmg_input( 'phone', 'Phone number', $phone, 'type="tel" maxlength="20" autocomplete="tel"', false ), 'Save changes' );
$pw = function ( $name, $label, $auto ) {
	return rmg_input( $name, $label, '', 'type="password" autocomplete="' . $auto . '"' );
};
$dialog( 'password', 'Change password',
	$pw( 'current', 'Current password', 'current-password' ) . $pw( 'next', 'New password', 'new-password' ) . '<p>Use at least 8 characters.</p>' . $pw( 'confirm', 'Confirm new password', 'new-password' )
	. '<p>Signed up with Google, or forgot it? <a class="m-link" href="' . esc_url( wp_logout_url( wc_lostpassword_url() ) ) . '">Log out and set a new password</a></p>',
	'Save changes' );
$dialog( 'sessions', 'Log out of all devices?', '<p>You will be signed out here and everywhere else.</p>', 'Log out' );
$dialog( 'export', 'Request my data', '<p>We’ll email you a link to confirm. After that we prepare a copy of your account data and send it to you.</p>', 'Send request' );
$dialog( 'erase', 'Delete account?', '<p>We’ll email you a link to confirm. This does not cancel subscriptions made in the app.</p>' . rmg_input( 'word', 'Type DELETE to confirm', '', 'maxlength="6" autocomplete="off"' ), 'Send request' );
