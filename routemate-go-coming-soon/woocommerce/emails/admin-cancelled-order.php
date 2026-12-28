<?php
/**
 * RouteMate GO: otkazana porudžbina (admin) (raspored iz inc/email-layout.php).
 *
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */
defined( 'ABSPATH' ) || exit;
$number = $order->get_order_number();
$customer = trim( $order->get_formatted_billing_full_name() );
$customer = $customer ? $customer : 'a customer';
rmg_mail(
	array(
		'heading'       => $email_heading,
		'preheader'     => "Order #{$number} from {$customer} has been cancelled.",
		'name'          => '',
		'intro'         => array( "Order #{$number} from {$customer} has been cancelled." ),
		'order'         => $order,
		'status'        => array( 'Cancelled', 'red' ),
		'button'        => array( 'Open order in admin', $order->get_edit_order_url() ),
		'additional'    => $additional_content,
		'sent_to_admin' => $sent_to_admin,
		'email'         => $email,
	)
);
