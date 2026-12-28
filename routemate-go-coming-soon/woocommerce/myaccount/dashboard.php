<?php
/**
 * Početni ekran naloga.
 *
 * @version 4.4.0
 */
defined( 'ABSPATH' ) || exit;
$name  = $current_user->first_name ? $current_user->first_name : $current_user->display_name;
$cards = array(
	'orders'       => array( 'Orders', 'Track and review your purchases.' ),
	'edit-address' => array( 'Addresses', 'Billing and shipping details.' ),
	'edit-account' => array( 'Account details', 'Name, email and password.' ),
);
?>
<div class="rm-dash">
	<h2>Hello, <?php echo esc_html( $name ); ?></h2>
	<p><?php echo esc_html( $current_user->user_email ); ?></p>
	<ul>
		<?php foreach ( $cards as $key => $card ) : ?>
			<li><a href="<?php echo esc_url( wc_get_account_endpoint_url( $key ) ); ?>"><strong><?php echo esc_html( $card[0] ); ?></strong><span><?php echo esc_html( $card[1] ); ?></span></a></li>
		<?php endforeach; ?>
	</ul>
</div>
<?php
do_action( 'woocommerce_account_dashboard' );
