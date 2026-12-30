<?php
/**
 * Redni brojevi porudžbina od 1001, za porudžbine napravljene dok je sajt javan.
 * Ranije (testne) porudžbine zadržavaju svoj ID.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'woocommerce_new_order', function ( $id ) {
	global $wpdb;
	$order = wc_get_order( $id );
	if ( ! rmg_is_live() || ! $order || 'shop_order' !== $order->get_type() || $order->get_meta( '_rmg_order_number' ) ) {
		return;
	}
	$n = max( 1001, (int) get_option( 'rmg_order_next' ) );
	// Jedinstveno ime opcije: dve istovremene porudžbine ne mogu dobiti isti broj.
	while ( ! $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, '1', 'no')", 'rmg_order_no_' . $n ) ) ) { // phpcs:ignore
		$n++;
	}
	update_option( 'rmg_order_next', $n + 1, false );
	$order->update_meta_data( '_rmg_order_number', $n );
	$order->save_meta_data();
} );

add_filter( 'woocommerce_order_number', function ( $number, $order ) {
	$own = $order->get_meta( '_rmg_order_number' );
	return $own ? $own : $number;
}, 10, 2 );

/* Pretraga po broju u wp-admin (HPOS i stara tabela). */
foreach ( array( 'woocommerce_order_table_search_query_meta_keys', 'woocommerce_shop_order_search_fields' ) as $rmg_hook ) {
	add_filter( $rmg_hook, function ( $keys ) {
		$keys[] = '_rmg_order_number';
		return $keys;
	} );
}
