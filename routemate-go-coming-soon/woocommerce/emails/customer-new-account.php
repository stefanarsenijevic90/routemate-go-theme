<?php
/**
 * RouteMate GO: novi nalog (raspored iz inc/email-layout.php).
 *
 * @package WooCommerce\Templates\Emails
 * @version 10.9.0
 */
defined( 'ABSPATH' ) || exit;
$account = wc_get_page_permalink( 'myaccount' );
$set     = ! empty( $password_generated ) && ! empty( $set_password_url );
rmg_mail(
	array(
		'heading'    => $email_heading,
		'preheader'  => 'Your RouteMate GO account is ready.',
		'name'       => empty( $user_display_name ) ? $user_login : $user_display_name,
		'intro'      => array( 'thanks for creating a RouteMate GO account.' ),
		'additional' => $additional_content,
		'body'       => function () use ( $user_login, $set, $set_password_url, $account ) {
			rmg_mail_login_row( $user_login );
			echo '<p style="' . esc_attr( RMG_MAIL_FF ) . 'margin:24px 0 0;font-size:16px;line-height:24px;color:#4d4d52">' . esc_html( $set ? 'Set your password to sign in and follow your orders.' : 'In your account you can follow orders, change your password and update your details.' ) . '</p>';
			if ( $set ) {
				rmg_mail_button( $set_password_url, 'Set password' );
				rmg_mail_button( $account, 'My account', true, 12 );
				rmg_mail_fallback_link( $set_password_url );
			} else {
				rmg_mail_button( $account, 'My account' );
			}
		},
	)
);
