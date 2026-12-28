<?php
/**
 * RouteMate GO: detalji porudžbine / plaćanje (raspored iz inc/email-layout.php).
 *
 * @package WooCommerce\Templates\Emails
 * @version 11.1.0
 */
defined( 'ABSPATH' ) || exit;
$number = $order->get_order_number();
$url = $order->get_customer_id() ? $order->get_view_order_url() : $order->get_checkout_order_received_url();
$pay = $order->needs_payment();
rmg_mail(
	array(
		'heading'       => $email_heading,
		'preheader'     => "Details for order #{$number}.",
		'name'          => $order->get_billing_first_name(),
		'intro'         => $pay ? array( "we've created order #{$number} for you.", 'You can pay for it with the button below.' ) : array( "here are the details of your order #{$number}." ),
		'order'         => $order,
		'status'        => $pay ? array( 'Awaiting payment', 'amber' ) : null,
		'button'        => $pay ? array( 'Pay now', $order->get_checkout_payment_url() ) : array( 'View order', $url ),
		'additional'    => $additional_content,
		'sent_to_admin' => $sent_to_admin,
		'email'         => $email,
	)
);
