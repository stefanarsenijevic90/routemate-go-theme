<?php
/**
 * Porudžbina u nalogu kao kartica "Order details" iz dizajna.
 *
 * @version 10.6.0
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="rm-ocard rm-ocard--page">
	<?php rmg_order_card( $order, wc_get_account_endpoint_url( 'orders' ) ); ?>
</div>
<?php $notes = $order->get_customer_order_notes(); ?>
<?php if ( $notes ) : ?>
<div class="rm-ocard__notes">
	<?php foreach ( $notes as $note ) : ?><p><?php echo wp_kses_post( wptexturize( $note->comment_content ) ); ?></p><?php endforeach; ?>
</div>
<?php endif; ?>
<?php
remove_action( 'woocommerce_view_order', 'woocommerce_order_details_table', 10 );
do_action( 'woocommerce_view_order', $order_id );
