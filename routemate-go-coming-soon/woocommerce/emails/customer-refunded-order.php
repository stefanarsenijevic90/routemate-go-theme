<?php
/**
 * RouteMate GO: povraćaj novca (raspored iz inc/email-layout.php).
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
		'preheader'     => "Refund for order #{$number}.",
		'name'          => $order->get_billing_first_name(),
		'intro'         => array( $partial_refund ? "we've issued a partial refund for order #{$number}." : "we've refunded order #{$number}.", 'If you have questions about the refund, please contact us.' ),
		'order'         => $order,
		'status'        => array( $partial_refund ? 'Partially refunded' : 'Refunded', 'blue' ),
		'button'        => array( 'View order', $url ),
		'additional'    => $additional_content,
		'sent_to_admin' => $sent_to_admin,
		'email'         => $email,
	)
);
