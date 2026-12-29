<?php
/**
 * @version 4.4.0
 */
defined( 'ABSPATH' ) || exit;
$name   = $current_user->first_name ? $current_user->first_name : $current_user->display_name;
$latest = wc_get_orders( array( 'customer' => get_current_user_id(), 'limit' => 1, 'type' => 'shop_order' ) );
?>
<div class="m-hero">
	<div><small><?php echo esc_html( wp_date( 'M j, Y' ) ); ?></small><h1 id="account-title">Welcome back, <?php echo esc_html( $name ); ?></h1></div>
	<div class="m-map" aria-hidden="true"><?php echo rmg_acc_icon( 'car' ) . rmg_acc_icon( 'bag' ) . rmg_acc_icon( 'pet' ); // phpcs:ignore ?></div>
</div>
<section class="m-panel">
	<div class="m-bar"><h2>Latest order</h2><a class="m-link" href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">View all orders</a></div>
	<?php
	if ( $latest ) {
		rmg_order_row( $latest[0] );
	} else {
		echo rmg_empty_orders(); // phpcs:ignore
	}
	?>
</section>
<?php
if ( $latest ) {
	rmg_cancel_dialog( $latest[0] );
}
do_action( 'woocommerce_account_dashboard' );
