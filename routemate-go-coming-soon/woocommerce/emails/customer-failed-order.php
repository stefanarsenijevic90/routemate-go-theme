<?php
/**
 * RouteMate GO: neuspelo plaćanje (raspored iz inc/email-layout.php).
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
		'preheader'     => "Payment for order #{$number} failed.",
		'name'          => $order->get_billing_first_name(),
		'intro'         => array( "unfortunately the payment for order #{$number} didn't go through.", 'You can try again or choose a different payment method.' ),
		'order'         => $order,
		'status'        => array( 'Payment failed', 'red' ),
		'button'        => array( 'Try again', $order->get_checkout_payment_url() ),
		'additional'    => $additional_content,
		'sent_to_admin' => $sent_to_admin,
		'email'         => $email,
	)
);
