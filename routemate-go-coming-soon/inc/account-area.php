<?php
/**
 * Korisnički panel (prijavljen), 1:1 po dizajnerovom RouteMate-GO-Account-UI, na WooCommerce podacima.
 * Namerno izostavljeno: pretplate (samo prazan prikaz), sačuvane kartice, povraćaji, PDF faktura,
 * 2FA i podešavanja mejlova.
 */
defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_account_menu_items', function () {
	return array(
		'dashboard'       => 'Dashboard',
		'orders'          => 'Orders',
		'plans'           => 'Subscriptions',
		'edit-address'    => 'Addresses',
		'edit-account'    => 'Settings',
		'help'            => 'Help & support',
		'customer-logout' => 'Log out',
	);
}, 20 );

add_filter( 'woocommerce_get_query_vars', function ( $vars ) {
	$vars['help']  = 'help';
	$vars['plans'] = 'plans';
	return $vars;
} );
add_action( 'init', function () {
	add_rewrite_endpoint( 'help', EP_ROOT | EP_PAGES );
	add_rewrite_endpoint( 'plans', EP_ROOT | EP_PAGES );
	if ( '2' !== get_option( 'rmg_rewrite' ) ) {
		flush_rewrite_rules( false );
		update_option( 'rmg_rewrite', '2' );
	}
}, 20 );

add_action( 'wp_enqueue_scripts', function () {
	if ( function_exists( 'is_account_page' ) && is_account_page() && is_user_logged_in() && ! isset( $_GET['rm'] ) ) { // phpcs:ignore
		wp_enqueue_style( 'rmg-account-area', get_theme_file_uri( 'assets/css/account-area.css' ), array( 'rmg-shop' ), RMG_VER );
		wp_enqueue_script( 'rmg-account-area', get_theme_file_uri( 'assets/js/account-area.js' ), array(), RMG_VER, true );
	}
}, 103 );

/* Adrese: bez firme; telefon nije obavezan; mejl za naplatu je mejl naloga (nema polje u dizajnu). */
add_filter( 'woocommerce_default_address_fields', function ( $f ) {
	unset( $f['company'] );
	return $f;
} );
add_filter( 'woocommerce_billing_fields', function ( $f ) {
	if ( isset( $f['billing_phone'] ) ) {
		$f['billing_phone']['required'] = false;
	}
	return $f;
} );

/* WooCommerce poruka o potvrdi mejla nije u dizajnu; tema mejl potvrđuje kodom. */
add_filter( 'woocommerce_customer_email_verification_should_show_prompt', '__return_false' );

/* "Buy again" dodaje u postojeću korpu. */
add_filter( 'woocommerce_valid_order_statuses_for_order_again', function () {
	return array( 'completed', 'refunded', 'cancelled' );
} );
add_filter( 'woocommerce_empty_cart_when_order_again', '__return_false' );

/* ---------- Delovi ekrana ---------- */

function rmg_acc_icon( $key ) {
	$paths = array(
		'dashboard'       => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
		'orders'          => 'M3 7l9-5 9 5v10l-9 5-9-5z M3 7l9 5 9-5M12 12v10M7.5 4.5l9 5',
		'edit-address'    => 'M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11zm2.5-11a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0',
		'edit-account'    => 'M4 7h5m5 0h6M4 17h9m5 0h2M14 7a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0M18 17a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0',
		'plans'           => 'M3 10a9 9 0 0 1 16-4l2 3m0-5v5h-5M21 14a9 9 0 0 1-16 4l-2-3m0 5v-5h5',
		'help'            => 'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0M9 9a3 3 0 1 1 4 3q-1 .4-1 2M12 17h.1',
		'customer-logout' => 'M10 3H4v18h6M9 12h13m-5-5 5 5-5 5',
		'next'            => 'm9 6 6 6-6 6',
		'close'           => 'M6 6l12 12M6 18 18 6',
		'car'             => 'M4 10l2-5h12l2 5 2 2v6H2v-6l2-2h16M5 18v2m14-2v2M6 14h2m8 0h2',
		'bag'             => 'M4 21V10a8 6 0 0 1 16 0v11z M9 4V2h6v2M8 21v-7h8v7M10 9h4',
		'pet'             => 'M6 16q6-11 12 0t-6 4Q2 24 6 16M5 10a1.7 2.3 0 1 1-3 0 1.7 2.3 0 1 1 3 0M11 6a1.7 2.5 0 1 1-3 0 1.7 2.5 0 1 1 3 0M17 6a1.7 2.5 0 1 1-3 0 1.7 2.5 0 1 1 3 0M22 10a1.7 2.3 0 1 1-3 0 1.7 2.3 0 1 1 3 0',
	);
	return '<svg aria-hidden="true" class="icon" viewBox="0 0 24 24"><path d="' . $paths[ $key ] . '"/></svg>';
}

function rmg_panel( $title, $content, $action = '' ) {
	echo '<section class="m-panel"><div class="m-bar"><h2>' . esc_html( $title ) . '</h2>' . $action . '</div>' . $content . '</section>'; // phpcs:ignore
}

function rmg_line( $left, $right ) {
	return '<div class="m-row"><span>' . $left . '</span>' . $right . '</div>';
}

function rmg_label( $top, $small ) {
	return '<span class="m-label">' . $top . '<small>' . $small . '</small></span>';
}

function rmg_dialog_button( $id, $text, $class = 'm-link' ) {
	return '<button type="button" class="' . esc_attr( $class ) . '" data-dialog="' . esc_attr( $id ) . '">' . esc_html( $text ) . '</button>';
}

/** Prozor. $form = array( 'action' => url, 'hidden' => array ) ili array( 'href' => url ) za potvrdu linkom. */
function rmg_dialog( $id, $title, $body, $submit, $form, $open = false ) {
	$close = '<button class="round" type="button" data-close aria-label="Close">' . rmg_acc_icon( 'close' ) . '</button>';
	echo '<dialog class="member m-dialog" id="' . esc_attr( $id ) . '" aria-labelledby="' . esc_attr( $id ) . '-t"' . ( $open ? ' data-auto' : '' ) . '>';
	$link = isset( $form['href'] );
	echo $link ? '<div class="m-form">' : '<form class="m-form" method="post" action="' . esc_url( $form['action'] ) . '">';
	echo '<div class="m-bar"><h2 id="' . esc_attr( $id ) . '-t">' . esc_html( $title ) . '</h2>' . $close . '</div>' . $body; // phpcs:ignore
	if ( ! $link ) {
		foreach ( $form['hidden'] as $k => $v ) {
			echo '<input type="hidden" name="' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '">';
		}
	}
	echo '<div class="m-actions"><button class="m-secondary" type="button" data-close>Cancel</button>';
	echo $link
		? '<a class="pill" href="' . esc_url( $form['href'] ) . '">' . esc_html( $submit ) . '</a>'
		: '<button class="pill" type="submit">' . esc_html( $submit ) . '</button>';
	echo '</div>' . ( $link ? '</div>' : '</form>' ) . '</dialog>';
}

function rmg_input( $name, $label, $value = '', $attr = 'maxlength="60"', $required = true ) {
	return '<label>' . esc_html( $label ) . '<input name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"' . ( $required ? ' required' : '' ) . ' ' . $attr . '></label>';
}

function rmg_contact_url() {
	$page = get_page_by_path( 'contact' );
	return ( $page ? get_permalink( $page ) : home_url( '/contact/' ) ) . '#support';
}

/* Brojevi za praćenje koje upisuje servis za slanje (format "Shipment Tracking"). */
function rmg_tracking( $order ) {
	$out = array();
	foreach ( (array) $order->get_meta( '_wc_shipment_tracking_items' ) as $t ) {
		if ( is_array( $t ) && ! empty( $t['tracking_number'] ) ) {
			$carrier = ! empty( $t['custom_tracking_provider'] ) ? $t['custom_tracking_provider'] : ( $t['tracking_provider'] ?? '' );
			$out[]   = array(
				'carrier' => in_array( strtolower( $carrier ), array( 'ups', 'usps', 'dhl' ), true ) ? strtoupper( $carrier ) : ucwords( str_replace( '-', ' ', $carrier ) ),
				'number'  => $t['tracking_number'],
				'url'     => $t['custom_tracking_link'] ?? '',
			);
		}
	}
	return $out;
}

function rmg_order_stage( $order ) {
	if ( $order->get_total_refunded() > 0 && ! $order->has_status( 'refunded' ) ) {
		return 'Partially refunded';
	}
	return wc_get_order_status_name( $order->get_status() );
}

function rmg_status( $order ) {
	$s = rmg_order_stage( $order );
	return '<span class="m-status" data-stage="' . esc_attr( $s ) . '">' . esc_html( $s ) . '</span>';
}

/* Pay za neplaćene, Cancel samo dok plaćanje nije ni probano (Pending). */
function rmg_order_actions( $order ) {
	$out = '';
	if ( $order->needs_payment() ) {
		$out .= '<a class="m-link" href="' . esc_url( $order->get_checkout_payment_url() ) . '">Pay</a>';
	}
	if ( $order->has_status( 'pending' ) ) {
		$out .= rmg_dialog_button( 'cancel-' . $order->get_id(), 'Cancel', 'm-danger' );
	}
	return $out;
}

function rmg_cancel_dialog( $order ) {
	if ( $order->has_status( 'pending' ) ) {
		rmg_dialog( 'cancel-' . $order->get_id(), 'Cancel order #' . $order->get_order_number() . '?', '<p>No payment has been taken.</p>', 'Cancel order', array( 'href' => $order->get_cancel_order_url( wc_get_account_endpoint_url( 'orders' ) ) ) );
	}
}

function rmg_order_row( $order ) {
	$view = $order->get_view_order_url();
	echo '<div class="m-order"><a class="m-row" href="' . esc_url( $view ) . '">' . rmg_acc_icon( 'orders' ) // phpcs:ignore
		. rmg_label( '#' . esc_html( $order->get_order_number() ), esc_html( wc_format_datetime( $order->get_date_created(), 'M j, Y' ) ) ) // phpcs:ignore
		. '<span>' . wp_kses_post( wc_price( $order->get_total(), array( 'currency' => $order->get_currency() ) ) ) . '</span>'
		. '<span class="m-link">View ' . rmg_acc_icon( 'next' ) . '</span></a>'; // phpcs:ignore
	echo '<div class="m-progress">' . rmg_status( $order ); // phpcs:ignore
	echo rmg_tracking( $order ) ? '<a class="m-link m-track" href="' . esc_url( $view . '#tracking' ) . '">Track package</a>' : rmg_order_actions( $order ); // phpcs:ignore
	echo '</div></div>';
}

function rmg_empty_orders() {
	return '<div class="m-empty">' . rmg_acc_icon( 'orders' ) . 'No orders yet<a class="m-secondary" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">Shop trackers</a></div>';
}

function rmg_address_panel( $title, $html, $action = '' ) {
	if ( $html ) {
		// WooCommerce ne ispisuje zemlju prodavnice; dizajn je prikazuje.
		if ( false === strpos( $html, 'United States' ) ) {
			$html .= '<br>United States';
		}
		rmg_panel( $title, '<p>' . wp_kses( $html, array( 'br' => array() ) ) . '</p>', $action );
	} else {
		rmg_panel( $title, '<div class="m-empty">' . rmg_acc_icon( 'edit-address' ) . 'No saved address' . $action . '</div>' );
	}
}

/* ---------- Help ---------- */

/* Pretplate su za sada samo vizuelne (prazno stanje iz dizajna). Ukloniti ako se pretplate ne uvedu do puštanja shopa. */
add_action( 'woocommerce_account_plans_endpoint', function () {
	rmg_panel( 'Tracker plans', '<div class="m-empty">' . rmg_acc_icon( 'plans' ) . 'No active subscriptions<span>Device plans are activated in the app.</span><a class="m-secondary" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">Shop trackers</a></div>' );
	rmg_panel( 'Billing history', '<div class="m-empty">' . rmg_acc_icon( 'orders' ) . 'No billing history</div>' );
} );
add_action( 'woocommerce_account_help_endpoint', function () {
	// Nacrt tekstova: potvrditi pre puštanja.
	$faq = array(
		'How do I return an item?'            => 'Contact support with your order number and we’ll reply with the next steps.',
		'How do I track a package?'           => 'Once your order ships, the tracking number appears in your order details.',
		'How do I update a shipping address?' => 'Update it under Addresses for future orders. To change an order that hasn’t shipped yet, contact support with your order number.',
		'Where can I find my receipt?'        => 'Open Orders, choose a purchase and select Print receipt. You can also save it as a PDF from the print dialog.',
		'When does my included plan start?'   => 'Your plan starts when you activate the tracker in the RouteMate GO app.',
		'How do I manage or stop renewals?'   => 'Subscriptions are managed in the RouteMate GO app.',
	);
	$out = '';
	$i   = 0;
	foreach ( $faq as $q => $a ) {
		++$i;
		$out .= '<div class="pd-question"><button type="button" aria-expanded="false" aria-controls="faq-' . $i . '">' . esc_html( $q ) . rmg_acc_icon( 'next' ) . '</button><div class="pd-answer" id="faq-' . $i . '" aria-hidden="true"><div><p>' . esc_html( $a ) . '</p></div></div></div>';
	}
	rmg_panel( 'Frequently asked questions', $out );
	rmg_panel( 'Need more help?', '<a class="pill" href="' . esc_url( rmg_contact_url() ) . '">Contact support</a>' );
} );

/* ---------- Settings: čuvanje ---------- */

add_action( 'template_redirect', function () {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['rmg_acc'] ) || ! is_user_logged_in() ) { // phpcs:ignore
		return;
	}
	check_admin_referer( 'rmg_acc', '_rmg' );
	$action = sanitize_key( $_POST['rmg_acc'] );
	$user   = wp_get_current_user();
	$back   = wc_get_account_endpoint_url( 'edit-account' );
	$post   = function ( $k ) {
		return sanitize_text_field( wp_unslash( $_POST[ $k ] ?? '' ) ); // phpcs:ignore
	};
	$fail   = function ( $msg, $dialog ) use ( $back ) {
		wc_add_notice( $msg, 'error' );
		wp_safe_redirect( add_query_arg( 'dialog', $dialog, $back ) );
		exit;
	};
	$done   = function ( $msg ) use ( $back ) {
		wc_add_notice( $msg, 'success' );
		wp_safe_redirect( $back );
		exit;
	};

	if ( 'profile' === $action ) {
		$first = $post( 'first_name' );
		$last  = $post( 'last_name' );
		$name  = $post( 'display_name' );
		if ( '' === $first || '' === $last || '' === $name ) {
			$fail( 'Please complete all fields.', 'profile' );
		}
		if ( is_email( $name ) ) {
			$fail( 'Display name cannot be an email address.', 'profile' );
		}
		wp_update_user( array( 'ID' => $user->ID, 'first_name' => $first, 'last_name' => $last, 'display_name' => $name ) );
		$done( 'Profile updated.' );
	}
	if ( 'phone' === $action ) {
		$phone = $post( 'phone' );
		if ( $phone && ( preg_match( '/[a-z]/i', $phone ) || ! preg_match( '/^1?\d{10}$/', preg_replace( '/\D/', '', $phone ) ) ) ) {
			$fail( 'Enter a US phone number with area code.', 'phone' );
		}
		update_user_meta( $user->ID, 'billing_phone', $phone );
		$done( 'Phone updated.' );
	}
	if ( 'password' === $action ) {
		// Bez wp_unslash: isto kao pri prijavi.
		$current = (string) ( $_POST['current'] ?? '' ); // phpcs:ignore
		$next    = (string) ( $_POST['next'] ?? '' ); // phpcs:ignore
		$again   = (string) ( $_POST['confirm'] ?? '' ); // phpcs:ignore
		if ( rmg_throttled() ) {
			$fail( 'Too many attempts. Please try again in an hour.', 'password' );
		}
		if ( ! wp_check_password( $current, $user->user_pass, $user->ID ) ) {
			$fail( 'The current password is incorrect.', 'password' );
		}
		if ( strlen( $next ) < 8 ) {
			$fail( 'Use at least 8 characters.', 'password' );
		}
		if ( $next !== $again ) {
			$fail( 'Passwords do not match.', 'password' );
		}
		wp_update_user( array( 'ID' => $user->ID, 'user_pass' => $next ) );
		$done( 'Password changed.' );
	}
	$key = 'rmg_email_' . $user->ID;
	if ( 'email' === $action ) {
		$email = sanitize_email( $post( 'email' ) );
		if ( ! is_email( $email ) || strtolower( $email ) === strtolower( $user->user_email ) ) {
			$fail( 'Enter a different, valid email address.', 'email' );
		}
		if ( ! rmg_ts_ok() ) {
			$fail( RMG_TS_MSG, 'email' );
		}
		if ( rmg_throttled( $email ) ) {
			$fail( 'Too many attempts. Please try again in an hour.', 'email' );
		}
		$data = array( 'email' => $email );
		if ( ! rmg_send_code( $data ) ) {
			$fail( 'We could not send the email. Please try again.', 'email' );
		}
		set_transient( $key, $data, RMG_REG_TTL );
		wp_safe_redirect( add_query_arg( 'dialog', 'code', $back ) );
		exit;
	}
	if ( 'code' === $action ) {
		$data = get_transient( $key );
		if ( ! $data || $data['tries'] >= 5 || time() > $data['expires'] ) {
			$fail( 'This code has expired. Request a new one.', 'email' );
		}
		++$data['tries'];
		set_transient( $key, $data, RMG_REG_TTL );
		if ( ! $data['code'] || ! wp_check_password( preg_replace( '/\D/', '', $post( 'code' ) ), $data['code'] ) || email_exists( $data['email'] ) ) {
			$fail( 'That code is not correct.', 'code' );
		}
		delete_transient( $key );
		wp_update_user( array( 'ID' => $user->ID, 'user_email' => $data['email'] ) );
		update_user_meta( $user->ID, 'billing_email', $data['email'] );
		$done( 'Login email updated.' );
	}
	if ( 'sessions' === $action ) {
		WP_Session_Tokens::get_instance( $user->ID )->destroy_all();
		wp_clear_auth_cookie();
		wp_safe_redirect( wc_get_page_permalink( 'myaccount' ) );
		exit;
	}
	if ( 'export' === $action || 'erase' === $action ) {
		if ( 'erase' === $action && 'DELETE' !== $post( 'word' ) ) {
			$fail( 'Type DELETE to confirm.', 'erase' );
		}
		$id = wp_create_user_request( $user->user_email, 'export' === $action ? 'export_personal_data' : 'remove_personal_data' );
		if ( is_wp_error( $id ) ) {
			wc_add_notice( 'You already have a pending request. Check your email.', 'notice' );
			wp_safe_redirect( $back );
			exit;
		}
		wp_send_user_request( $id );
		$done( 'Check your email to confirm the request.' );
	}
} );

/* Polje za firmu ne postoji u prodavnici, pa se ne ispisuje ni kod starih adresa (nalog, porudžbine, mejlovi). */
add_filter( 'woocommerce_formatted_address_replacements', function ( $replace ) {
	$replace['{company}']       = '';
	$replace['{company_upper}'] = '';
	return $replace;
} );

/* Potvrda o otkazivanju ide kao i ostale poruke o uspehu. */
add_filter( 'woocommerce_order_cancelled_notice_type', function () {
	return 'success';
} );
