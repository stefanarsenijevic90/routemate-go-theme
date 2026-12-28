<?php
/**
 * RouteMate GO: čeka uplatu (raspored iz inc/email-layout.php).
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
		'preheader'     => "We received order #{$number} and we're waiting for payment.",
		'name'          => $order->get_billing_first_name(),
		'intro'         => array( "we've received your order and we're waiting for payment confirmation.", "We'll start processing it as soon as the payment is recorded." ),
		'order'         => $order,
		'status'        => array( 'Awaiting payment', 'amber' ),
		'button'        => array( 'View order', $url ),
		'additional'    => $additional_content,
		'sent_to_admin' => $sent_to_admin,
		'email'         => $email,
	)
);
