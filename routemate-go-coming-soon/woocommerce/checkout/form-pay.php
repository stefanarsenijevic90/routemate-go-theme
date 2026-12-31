<?php
/**
 * Plaćanje postojeće porudžbine, u istom rasporedu kao checkout. Osnova: WooCommerce checkout/form-pay.php.
 *
 * @version 11.4.0
 */
defined( 'ABSPATH' ) || exit;
$rm_minus = "\xE2\x88\x92";
$rm_row   = function ( $label, $value ) {
	echo '<div><span>' . esc_html( $label ) . '</span><span>' . wp_kses_post( $value ) . '</span></div>';
};
$rm_money = function ( $amount ) use ( $order ) {
	return wc_price( $amount, array( 'currency' => $order->get_currency() ) );
};
$rm_total = html_entity_decode( wp_strip_all_tags( $rm_money( $order->get_total() ) ) );
$rm_label = 'Pay ' . $rm_total;
$rm_back  = is_user_logged_in() && (int) $order->get_customer_id() === get_current_user_id() ? $order->get_view_order_url() : wc_get_page_permalink( 'shop' );
?>
<form id="order_review" method="post" class="rm-co-form rm-layout">
	<div class="rm-co-main">
		<div class="rm-xco">
			<?php do_action( 'woocommerce_pay_order_before_payment' ); // Apple Pay i Google Pay. ?>
			<p class="rm-or"><span>Or</span></p>
			<?php rmg_express_wait(); ?>
		</div>
		<h2>Payment</h2>
		<div class="rm-co-payment">
			<div id="payment">
				<?php if ( $order->needs_payment() ) : ?>
					<ul class="wc_payment_methods payment_methods methods" aria-label="Payment methods" data-preselected="<?php echo esc_attr( ( $has_chosen_gateway ?? true ) ? 'yes' : 'no' ); ?>">
						<?php
						if ( ! empty( $available_gateways ) ) {
							foreach ( $available_gateways as $gateway ) {
								wc_get_template( 'checkout/payment-method.php', array( 'gateway' => $gateway ) );
							}
						} else {
							echo '<li>';
							wc_print_notice( apply_filters( 'woocommerce_no_available_payment_methods_message', 'Sorry, it seems that there are no available payment methods. Please contact us if you require assistance.' ), 'notice' );
							echo '</li>';
						}
						?>
					</ul>
				<?php endif; ?>
				<div class="form-row">
					<input type="hidden" name="woocommerce_pay" value="1" />
					<?php wc_get_template( 'checkout/terms.php' ); ?>
					<?php do_action( 'woocommerce_pay_order_before_submit' ); ?>
					<?php do_action( 'woocommerce_pay_order_after_submit' ); ?>
					<?php wp_nonce_field( 'woocommerce-pay', 'woocommerce-pay-nonce' ); ?>
				</div>
			</div>
		</div>
	</div>
	<aside class="rm-sum rm-co-sum">
		<h2>Order summary</h2>
		<div id="rm-summary-body" data-total="<?php echo esc_attr( $rm_total ); ?>">
		<ul class="rm-co-items">
			<?php
			foreach ( $order->get_items() as $item ) {
				$p    = $item->get_product();
				$qty  = (int) $item->get_quantity();
				$name = $p && $p->is_type( 'variation' ) ? wc_get_product( $p->get_parent_id() )->get_name() : $item->get_name();
				echo '<li class="rm-line">';
				echo '<span class="rm-line__img">' . ( $p ? rmg_line_image( $p ) : '' ) . '</span>'; // phpcs:ignore
				echo '<div class="rm-line__name">' . esc_html( $name ) . '<small>' . esc_html( $p ? rmg_plan_text( $p, $qty ) : '' ) . '</small></div>';
				echo '<span class="rm-line__price">' . wp_kses_post( $rm_money( $item->get_subtotal() ) ) . '</span></li>';
			}
			?>
		</ul>
		<div class="rm-sum__rows">
			<?php
			$rm_row( 'Subtotal', $rm_money( $order->get_subtotal() ) );
			if ( $order->get_total_discount() > 0 ) {
				$rm_row( 'Discount', $rm_minus . $rm_money( $order->get_total_discount() ) );
			}
			foreach ( $order->get_fees() as $fee ) {
				$rm_row( $fee->get_name(), $rm_money( $fee->get_total() ) );
			}
			if ( $order->get_shipping_method() ) {
				$rm_row( 'Shipping', $rm_money( $order->get_shipping_total() ) );
			}
			if ( $order->get_total_tax() > 0 ) {
				$rm_row( 'Tax', $rm_money( $order->get_total_tax() ) );
			}
			$rm_row( 'Total', $rm_money( $order->get_total() ) );
			?>
		</div>
		</div>
		<button type="submit" class="rm-pill" id="place_order" value="<?php echo esc_attr( $rm_label ); ?>" data-value="<?php echo esc_attr( $rm_label ); ?>"><?php echo esc_html( $rm_label ); ?></button>
		<a class="rm-link rm-link--m" href="<?php echo esc_url( $rm_back ); ?>">Back to order</a>
	</aside>
</form>
