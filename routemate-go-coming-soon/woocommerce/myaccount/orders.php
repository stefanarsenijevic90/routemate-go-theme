<?php
/**
 * @version 9.5.0
 */
defined( 'ABSPATH' ) || exit;
do_action( 'woocommerce_before_account_orders', $has_orders );
?>
<section class="m-panel">
	<div class="m-bar"><h2>Order history</h2></div>
	<?php
	if ( $has_orders ) {
		foreach ( $customer_orders->orders as $o ) {
			rmg_order_row( wc_get_order( $o ) );
		}
	} else {
		echo rmg_empty_orders(); // phpcs:ignore
	}
	?>
	<?php if ( $has_orders && 1 < $customer_orders->max_num_pages ) : ?>
		<div class="m-actions">
			<?php if ( 1 !== $current_page ) : ?><a class="m-secondary" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page - 1 ) ); ?>">Previous</a><?php endif; ?>
			<?php if ( intval( $customer_orders->max_num_pages ) !== $current_page ) : ?><a class="m-secondary" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page + 1 ) ); ?>">Next</a><?php endif; ?>
		</div>
	<?php endif; ?>
</section>
<?php
if ( $has_orders ) {
	foreach ( $customer_orders->orders as $o ) {
		rmg_cancel_dialog( wc_get_order( $o ) );
	}
}
do_action( 'woocommerce_after_account_orders', $has_orders );
