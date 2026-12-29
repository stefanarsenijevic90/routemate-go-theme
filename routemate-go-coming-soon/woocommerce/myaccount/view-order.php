<?php
/**
 * Detalji porudžbine po dizajnu panela.
 *
 * @version 10.6.0
 */
defined( 'ABSPATH' ) || exit;

$money = function ( $n ) use ( $order ) {
	return wp_kses_post( wc_price( $n, array( 'currency' => $order->get_currency() ) ) );
};
$items = '';
foreach ( $order->get_items() as $item ) {
	$p     = $item->get_product();
	$name  = $p && $p->is_type( 'variation' ) ? wc_get_product( $p->get_parent_id() )->get_name() : $item->get_name();
	$m     = $p ? rmg_co_months( $p ) : 0;
	$img   = $p ? '<span class="m-device">' . rmg_line_image( $p ) . '</span>' : '';
	$term  = $m ? "Device + {$m}-month plan" : 'Device only';
	$items .= '<div class="m-row">' . $img . rmg_label( esc_html( $name ), esc_html( $term ) ) . ' × ' . (int) $item->get_quantity() . '</div>';
}
$rows = array( array( 'Subtotal', $money( $order->get_subtotal() ) ) );
if ( $order->get_total_discount() > 0 ) {
	$codes  = strtoupper( implode( ', ', $order->get_coupon_codes() ) );
	$rows[] = array( $codes ? "Discount ($codes)" : 'Discount', "\xE2\x88\x92" . $money( $order->get_total_discount() ) );
}
if ( $order->get_shipping_methods() ) {
	$rows[] = array( 'Shipping', $money( $order->get_shipping_total() ) );
}
foreach ( $order->get_fees() as $fee ) {
	$rows[] = array( esc_html( $fee->get_name() ), $money( $fee->get_total() ) );
}
if ( $order->get_total_tax() > 0 ) {
	$rows[] = array( 'Tax', $money( $order->get_total_tax() ) );
}
$rows[] = array( $order->needs_payment() ? 'Amount due' : ( $order->is_paid() ? 'Total paid' : 'Total' ), $money( $order->get_total() ) );
?>
<a class="m-link m-back" href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">← Orders</a>
<h1 id="account-title">Order details</h1>
<section class="m-panel">
	<div class="m-bar"><h2>Order #<?php echo esc_html( $order->get_order_number() ); ?></h2></div>
	<?php
	echo rmg_line( esc_html( wc_format_datetime( $order->get_date_created(), 'M j, Y' ) ), rmg_status( $order ) ); // phpcs:ignore
	if ( $order->has_status( array( 'processing', 'on-hold' ) ) && ! rmg_tracking( $order ) ) {
		echo '<p>Tracking will be available once your order ships.</p>';
	}
	echo $items; // phpcs:ignore
	if ( preg_match( '/-month plan/', $items ) ) {
		echo '<p class="m-note">Your included plan starts when you activate the tracker in the RouteMate GO app.</p>';
	}
	if ( $order->get_payment_method_title() ) {
		echo rmg_line( 'Payment method', esc_html( $order->get_payment_method_title() ) ); // phpcs:ignore
	}
	foreach ( $rows as $r ) {
		echo rmg_line( $r[0], '<span>' . $r[1] . '</span>' ); // phpcs:ignore
	}
	$actions = rmg_order_actions( $order );
	if ( $order->has_status( apply_filters( 'woocommerce_valid_order_statuses_for_order_again', array( 'completed' ) ) ) ) {
		$actions .= rmg_dialog_button( 'reorder', 'Buy again', 'm-secondary' );
	}
	if ( $order->has_status( 'completed' ) ) {
		$actions .= '<a class="m-link" href="' . esc_url( rmg_contact_url() ) . '">Request a return</a>';
	}
	if ( $order->is_paid() || $order->has_status( 'refunded' ) ) {
		$actions .= '<button type="button" class="m-link" data-print>Print receipt</button>';
	}
	if ( $actions ) {
		echo '<div class="m-actions">' . $actions . '</div>'; // phpcs:ignore
	}
	?>
</section>
<?php
$tracking = rmg_tracking( $order );
if ( $tracking ) {
	$out = '';
	foreach ( $tracking as $t ) {
		$out .= rmg_line( 'Carrier', '<span>' . esc_html( $t['carrier'] ) . '</span>' );
		$out .= rmg_line( 'Tracking number', $t['url'] ? '<a class="m-link" target="_blank" rel="noopener" href="' . esc_url( $t['url'] ) . '">' . esc_html( $t['number'] ) . '</a>' : '<span>' . esc_html( $t['number'] ) . '</span>' );
	}
	echo '<div id="tracking">';
	rmg_panel( 'Shipment details', $out );
	echo '</div>';
}
if ( $order->get_total_refunded() > 0 ) {
	rmg_panel( 'Refund details', rmg_line( 'Refunded', '<span>' . $money( $order->get_total_refunded() ) . '</span>' ) . rmg_line( 'Net paid', '<span>' . $money( $order->get_total() - $order->get_total_refunded() ) . '</span>' ) );
}
$notes = $order->get_customer_order_notes();
if ( $notes ) {
	$out = '';
	foreach ( $notes as $note ) {
		$out .= '<p>' . wp_kses_post( wptexturize( $note->comment_content ) ) . '</p>';
	}
	rmg_panel( 'Updates', $out );
}
?>
<div class="m-order-addresses">
	<?php
	rmg_address_panel( 'Shipping address', $order->get_formatted_shipping_address() );
	rmg_address_panel( 'Billing address', $order->get_formatted_billing_address() );
	?>
</div>
<?php
rmg_cancel_dialog( $order );
rmg_dialog( 'reorder', 'Add items to cart?', '<p>All items from this order will be added to your cart. Current prices apply.</p>', 'Add to cart', array( 'href' => wp_nonce_url( add_query_arg( 'order_again', $order->get_id(), wc_get_cart_url() ), 'woocommerce-order_again' ) ) );
remove_action( 'woocommerce_view_order', 'woocommerce_order_details_table', 10 );
do_action( 'woocommerce_view_order', $order_id );
