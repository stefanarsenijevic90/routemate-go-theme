<?php
/**
 * @version 9.3.0
 */
defined( 'ABSPATH' ) || exit;
$user     = wp_get_current_user();
$items    = wc_get_account_menu_items();
$active   = 'dashboard';
foreach ( array( 'orders', 'view-order', 'plans', 'edit-address', 'edit-account', 'help' ) as $e ) {
	if ( is_wc_endpoint_url( $e ) || ( in_array( $e, array( 'help', 'plans' ), true ) && isset( $GLOBALS['wp']->query_vars[ $e ] ) ) ) {
		$active = 'view-order' === $e ? 'orders' : $e;
	}
}
$initials = '';
foreach ( array_slice( preg_split( '/\s+/', trim( $user->display_name ) ), 0, 2 ) as $w ) {
	$initials .= mb_strtoupper( mb_substr( $w, 0, 1 ) );
}
do_action( 'woocommerce_before_account_navigation' );
?>
<aside class="m-side">
	<div class="m-user"><span><?php echo esc_html( $initials ); ?></span><?php echo rmg_label( esc_html( $user->display_name ), esc_html( $user->user_email ) ); // phpcs:ignore ?></div>
	<button type="button" class="m-menu" aria-expanded="false" aria-controls="m-nav"><?php echo rmg_acc_icon( $active ) . esc_html( $items[ $active ] ) . rmg_acc_icon( 'next' ); // phpcs:ignore ?></button>
	<nav id="m-nav" aria-label="Account">
		<?php
		foreach ( $items as $key => $label ) {
			if ( 'customer-logout' === $key ) {
				echo '<button type="button" data-dialog="logout">' . rmg_acc_icon( $key ) . esc_html( $label ) . '</button>'; // phpcs:ignore
				continue;
			}
			$url = 'dashboard' === $key ? wc_get_page_permalink( 'myaccount' ) : wc_get_account_endpoint_url( $key );
			echo '<a href="' . esc_url( $url ) . '"' . ( $key === $active ? ' aria-current="page"' : '' ) . '>' . rmg_acc_icon( $key ) . esc_html( $label ) . '</a>'; // phpcs:ignore
		}
		?>
	</nav>
</aside>
<?php
rmg_dialog( 'logout', 'Log out?', '<p>Are you sure you want to log out of your RouteMate GO account?</p>', 'Log out', array( 'href' => wc_logout_url() ) );
if ( 'dashboard' !== $active && ! is_wc_endpoint_url( 'view-order' ) ) {
	// Naslov ide u desnu kolonu.
	add_action( 'woocommerce_account_content', function () use ( $items, $active ) {
		echo '<h1 id="account-title">' . esc_html( $items[ $active ] ) . '</h1>';
	}, 1 );
}
do_action( 'woocommerce_after_account_navigation' );
