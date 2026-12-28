<?php
/**
 * My account za prijavljene (nema dizajna u Figmi; privremeno u stilu account ekrana).
 */
defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	unset( $items['downloads'], $items['payment-methods'] );
	return $items;
}, 20 );

add_action( 'wp_enqueue_scripts', function () {
	if ( function_exists( 'is_account_page' ) && is_account_page() && is_user_logged_in() && ! isset( $_GET['rm'] ) ) { // phpcs:ignore
		wp_enqueue_style( 'rmg-account-area', get_theme_file_uri( 'assets/css/account-area.css' ), array( 'rmg-shop' ), RMG_VER );
	}
}, 103 );
