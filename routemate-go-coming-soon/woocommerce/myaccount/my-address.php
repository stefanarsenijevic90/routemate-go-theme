<?php
/**
 * Adrese kao dve kartice; izmena u prozoru šalje se WooCommerce-u.
 *
 * @version 9.3.0
 */
defined( 'ABSPATH' ) || exit;

$uid    = get_current_user_id();
$states = WC()->countries->get_states( 'US' );
$open   = isset( $rmg_open ) ? $rmg_open : '';
foreach ( array( 'billing' => 'Billing address', 'shipping' => 'Shipping address' ) as $type => $title ) {
	$v = array();
	foreach ( array( 'first_name', 'last_name', 'address_1', 'address_2', 'city', 'state', 'postcode' ) as $k ) {
		$v[ $k ] = $type === $open && isset( $_POST[ $type . '_' . $k ] ) // phpcs:ignore
			? sanitize_text_field( wp_unslash( $_POST[ $type . '_' . $k ] ) ) // phpcs:ignore
			: (string) get_user_meta( $uid, $type . '_' . $k, true );
	}
	$html = $v['address_1'] ? wc_get_account_formatted_address( $type ) : '';
	rmg_address_panel( $title, $html, rmg_dialog_button( 'address-' . $type, $html ? 'Edit' : 'Add address', $html ? 'm-link' : 'm-secondary' ) );

	$n    = $type . '_';
	$body = '';
	if ( 'shipping' === $type && get_user_meta( $uid, 'billing_address_1', true ) ) {
		$body .= '<label class="m-check"><input type="checkbox" data-same>Same as billing address</label>';
	}
	$options = '<option value="">Select</option>';
	foreach ( $states as $code => $name ) {
		$options .= '<option value="' . esc_attr( $code ) . '"' . selected( $v['state'], $code, false ) . '>' . esc_html( $name ) . '</option>';
	}
	$body .= '<div class="m-address">'
		. rmg_input( $n . 'first_name', 'First name', $v['first_name'], 'autocomplete="given-name"' )
		. rmg_input( $n . 'last_name', 'Last name', $v['last_name'], 'autocomplete="family-name"' )
		. rmg_input( $n . 'address_1', 'Street address', $v['address_1'], 'maxlength="80" autocomplete="address-line1" data-wide' )
		. rmg_input( $n . 'address_2', 'Apt / unit (optional)', $v['address_2'], 'maxlength="40" autocomplete="address-line2"', false )
		. rmg_input( $n . 'city', 'City', $v['city'], 'maxlength="60" autocomplete="address-level2"' )
		. '<label>State<span class="m-select"><select name="' . $n . 'state" required autocomplete="address-level1">' . $options . '</select>' . rmg_acc_icon( 'next' ) . '</span></label>'
		. rmg_input( $n . 'postcode', 'ZIP code', $v['postcode'], 'inputmode="numeric" pattern="[0-9]{5}(-[0-9]{4})?" maxlength="10" autocomplete="postal-code"' )
		. '</div>';

	$hidden = array(
		$n . 'country'                  => 'US',
		'action'                        => 'edit_address',
		'save_address'                  => 'Save address',
		'woocommerce-edit-address-nonce' => wp_create_nonce( 'woocommerce-edit_address' ),
	);
	if ( 'billing' === $type ) {
		$hidden['billing_email'] = wp_get_current_user()->user_email;
		$hidden['billing_phone'] = get_user_meta( $uid, 'billing_phone', true );
	}
	rmg_dialog( 'address-' . $type, $title, $body, 'Save changes', array( 'action' => wc_get_endpoint_url( 'edit-address', $type, wc_get_page_permalink( 'myaccount' ) ), 'hidden' => $hidden ), $type === $open );
}
