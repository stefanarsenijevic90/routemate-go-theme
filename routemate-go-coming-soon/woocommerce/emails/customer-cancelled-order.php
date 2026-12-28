<?php
/**
 * RouteMate GO: otkazana porudžbina (raspored iz inc/email-layout.php).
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
		'preheader'     => "Your order #{$number} has been cancelled.",
		'name'          => $order->get_billing_first_name(),
		'intro'         => array( "order #{$number} has been cancelled.", 'If this was a mistake or you have questions, please contact us.' ),
		'order'         => $order,
		'status'        => array( 'Cancelled', 'red' ),
		'button'        => array( 'View order', $url ),
		'additional'    => $additional_content,
		'sent_to_admin' => $sent_to_admin,
		'email'         => $email,
	)
);
