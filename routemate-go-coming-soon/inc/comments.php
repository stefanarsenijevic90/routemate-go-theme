<?php
/**
 * Comments are off everywhere. Product reviews are left to the WooCommerce settings.
 *
 * @package RouteMateGO
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	foreach ( get_post_types() as $type ) {
		if ( 'product' !== $type && post_type_supports( $type, 'comments' ) && 0 !== strpos( $type, 'shop_' ) ) {
			remove_post_type_support( $type, 'comments' );
			remove_post_type_support( $type, 'trackbacks' );
		}
	}
}, 100 );

function rmg_comments_open( $open, $post_id ) {
	return 'product' === get_post_type( $post_id ) ? $open : false;
}
add_filter( 'comments_open', 'rmg_comments_open', 20, 2 );
add_filter( 'pings_open', '__return_false', 20 );

add_filter( 'comments_array', function ( $comments, $post_id ) {
	return 'product' === get_post_type( $post_id ) ? $comments : array();
}, 20, 2 );

add_action( 'admin_menu', function () {
	remove_menu_page( 'edit-comments.php' );
	remove_submenu_page( 'options-general.php', 'options-discussion.php' );
} );
add_action( 'admin_bar_menu', function ( $bar ) {
	$bar->remove_node( 'comments' );
}, 100 );
