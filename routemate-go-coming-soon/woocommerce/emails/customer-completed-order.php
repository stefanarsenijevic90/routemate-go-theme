<?php
/**
 * RouteMate GO: porudžbina završena (raspored iz inc/email-layout.php).
 *
 * @package WooCommerce\Templates\Emails
 * @version 10.4.0
 */
defined( 'ABSPATH' ) || exit;
$number = $order->get_order_number();
$url = $order->get_customer_id() ? $order->get_view_order_url() : $order->get_checkout_order_received_url();
rmg_mail(
	array(
		'heading'       => $email_heading,
		'preheader'     => "Your order #{$number} is complete.",
		'name'          => $order->get_billing_first_name(),
		'intro'         => array( "your order #{$number} is complete and on its way." ),
		'order'         => $order,
		'status'        => null,
		'button'        => array( 'View order', $url ),
		'additional'    => $additional_content,
		'sent_to_admin' => $sent_to_admin,
		'email'         => $email,
	)
);
