<?php
/**
 * RouteMate GO: poruka uz porudžbinu (raspored iz inc/email-layout.php).
 *
 * @package WooCommerce\Templates\Emails
 * @version 10.4.0
 */
defined( 'ABSPATH' ) || exit;
$number = $order->get_order_number();
$url    = $order->get_customer_id() ? $order->get_view_order_url() : $order->get_checkout_order_received_url();
rmg_mail(
	array(
		'heading'       => $email_heading,
		'preheader'     => wp_html_excerpt( wp_strip_all_tags( $customer_note ), 120, '…' ),
		'name'          => $order->get_billing_first_name(),
		'intro'         => array( "we've added a note to your order #{$number}:", wp_strip_all_tags( $customer_note ) ),
		'order'         => $order,
		'button'        => array( 'View order', $url ),
		'additional'    => $additional_content,
		'sent_to_admin' => $sent_to_admin,
		'email'         => $email,
	)
);
