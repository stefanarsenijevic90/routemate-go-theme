<?php
/**
 * RouteMate GO: nova porudžbina (raspored iz inc/email-layout.php).
 *
 * @package WooCommerce\Templates\Emails
 * @version 10.4.0
 */
defined( 'ABSPATH' ) || exit;
$number = $order->get_order_number();
$customer = trim( $order->get_formatted_billing_full_name() );
$customer = $customer ? $customer : 'a customer';
rmg_mail(
	array(
		'heading'       => $email_heading,
		'preheader'     => "You've received a new order from {$customer}.",
		'name'          => '',
		'intro'         => array( "You've received a new order from {$customer}." ),
		'order'         => $order,
		'status'        => null,
		'button'        => array( 'Open order in admin', $order->get_edit_order_url() ),
		'additional'    => $additional_content,
		'sent_to_admin' => $sent_to_admin,
		'email'         => $email,
	)
);
