<?php
/**
 * RouteMate GO: nova lozinka (raspored iz inc/email-layout.php).
 *
 * @package WooCommerce\Templates\Emails
 * @version 10.9.0
 */
defined( 'ABSPATH' ) || exit;
$url = add_query_arg( array( 'key' => $reset_key, 'id' => $user_id, 'login' => rawurlencode( $user_login ) ), wc_get_endpoint_url( 'lost-password', '', wc_get_page_permalink( 'myaccount' ) ) );
rmg_mail(
	array(
		'heading'    => $email_heading,
		'preheader'  => 'Link to reset your RouteMate GO password.',
		'name'       => empty( $user_display_name ) ? $user_login : $user_display_name,
		'intro'      => array( 'we received a request to reset the password for your account.' ),
		'additional' => $additional_content,
		'body'       => function () use ( $user_login, $url ) {
			rmg_mail_login_row( $user_login );
			echo '<p style="' . esc_attr( RMG_MAIL_FF ) . 'margin:24px 0 0;font-size:16px;line-height:24px;color:#4d4d52">Click the button below to choose a new password.</p>';
			rmg_mail_button( $url, 'Reset password' );
			rmg_mail_box( "Didn't request this?", 'You can ignore this email. Your password stays the same.' );
			rmg_mail_fallback_link( $url );
		},
	)
);
