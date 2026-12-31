<?php
/**
 * Checkout u jednom koraku i neuspelo plaćanje po dizajnerovom HTML fajlu
 * (RouteMate GO Cart); potvrda porudžbine po fajlu za Order confirmed. Shortcode [rmg_checkout] u templates/page-checkout.html.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() ) {
		return;
	}
	wp_enqueue_style( 'rmg-cart', get_theme_file_uri( 'assets/css/cart.css' ), array( 'rmg-shop' ), RMG_VER );
	wp_enqueue_style( 'rmg-checkout', get_theme_file_uri( 'assets/css/checkout.css' ), array( 'rmg-cart' ), RMG_VER );
	wp_enqueue_style( 'rmg-purchase', get_theme_file_uri( 'assets/css/purchase.css' ), array( 'rmg-checkout' ), RMG_VER );
	wp_enqueue_script( 'rmg-checkout', get_theme_file_uri( 'assets/js/checkout.js' ), array( 'jquery' ), RMG_VER, true );
	// Obični select umesto select2, da liči na polja iz dizajna.
	wp_dequeue_script( 'selectWoo' );
	wp_dequeue_style( 'select2' );
}, 100 );

/* Uređaji u orbiti na potvrdi; bez prepoznatog uređaja ostaje slika iz dizajna. */
function rmg_orbit( $order ) {
	$names  = array( 'vehicle' => 'car', 'kids' => 'kids', 'pet' => 'pet' );
	$bought = array();
	foreach ( $order->get_items() as $item ) {
		$p    = $item->get_product();
		$slug = $p ? get_post_field( 'post_name', $p->get_parent_id() ? $p->get_parent_id() : $p->get_id() ) : '';
		if ( preg_match( '/(^|-)(vehicle|kids|pet)(-|$)/', $slug, $m ) ) {
			$bought[ $names[ $m[2] ] ] = ucfirst( $m[2] );
		}
	}
	if ( ! $bought ) {
		echo '<img class="rm-result__art" src="' . esc_url( add_query_arg( 'v', RMG_VER, get_theme_file_uri( 'assets/img/order-confirmed.webp' ) ) ) . '" alt="" width="1210" height="371">';
		return;
	}
	wp_enqueue_script( 'rmg-orbit', get_theme_file_uri( 'assets/js/orbit.js' ), array(), RMG_VER, true );
	?>
	<div class="rm-orbit" data-bought="<?php echo esc_attr( implode( ' ', array_keys( $bought ) ) ); ?>" role="img" aria-label="<?php echo esc_attr( implode( ', ', $bought ) . ' GPS Tracker' ); ?>">
		<canvas aria-hidden="true"></canvas>
		<?php foreach ( array( 'car', 'kids', 'pet' ) as $d ) : ?>
			<div class="rm-orbit__item" data-d="<?php echo esc_attr( $d ); ?>"><img src="<?php echo esc_url( add_query_arg( 'v', RMG_VER, get_theme_file_uri( "assets/img/orbit/$d.webp" ) ) ); ?>" alt=""></div>
		<?php endforeach; ?>
	</div>
	<?php
}

/* Redosled i tekstovi polja po dizajnu. */
add_filter( 'woocommerce_default_address_fields', function ( $f ) {
	$set = array(
		'country'    => array( 10, 'Country / Region' ),
		'first_name' => array( 20, 'First name' ),
		'last_name'  => array( 30, 'Last name' ),
		'address_1'  => array( 40, 'Street address' ),
		'address_2'  => array( 50, 'Apartment, suite, etc. (optional)' ),
		'city'       => array( 60, 'City' ),
		'state'      => array( 70, 'State' ),
		'postcode'   => array( 80, 'ZIP code' ),
	);
	foreach ( $set as $key => $v ) {
		if ( isset( $f[ $key ] ) ) {
			$f[ $key ]['priority']    = $v[0];
			$f[ $key ]['label']       = $v[1];
			$f[ $key ]['placeholder'] = '';
			$f[ $key ]['label_class'] = array();
		}
	}
	return $f;
}, 20 );

add_filter( 'woocommerce_checkout_fields', function ( $f ) {
	unset( $f['billing']['billing_company'], $f['shipping']['shipping_company'], $f['shipping']['shipping_phone'] ); // Telefon je jedan: billing_phone.
	if ( isset( $f['billing']['billing_email'] ) ) {
		$f['billing']['billing_email']['label']    = 'Email address';
		$f['billing']['billing_email']['priority'] = 5;
	}
	if ( isset( $f['billing']['billing_phone'] ) ) {
		$f['billing']['billing_phone']['label']    = 'Phone (optional)';
		$f['billing']['billing_phone']['priority'] = 90;
		$f['billing']['billing_phone']['required'] = false;
	}
	return $f;
}, 20 );

/* Rok isporuke ispod naziva načina dostave: polje u podešavanju Flat rate. */
add_action( 'woocommerce_init', function () {
	add_filter( 'woocommerce_shipping_instance_form_fields_flat_rate', function ( $fields ) {
		$fields['rm_window'] = array(
			'title'       => 'Rok isporuke',
			'type'        => 'text',
			'default'     => '',
			'description' => 'Npr. "3–5 business days". Prikazuje se na checkout-u.',
		);
		return $fields;
	} );
} );

/* Stripe polja u stilu dizajna (Stripe Appearance API). */
function rmg_stripe_appearance() {
	$input = array( 'border' => '1px solid #dddddd', 'boxShadow' => 'none', 'padding' => '8px 19px' );
	return array(
		'theme'     => 'stripe',
		'labels'    => 'floating',
		'variables' => array(
			'colorPrimary'       => '#006bff',
			'colorText'          => '#18181a',
			'colorTextPlaceholder' => 'rgba(24,24,26,0.6)',
			'colorBackground'    => '#ffffff',
			'fontFamily'         => 'Geist, -apple-system, "Segoe UI", sans-serif',
			'fontSizeBase'       => '16px',
			'borderRadius'       => '14px',
			'gridRowSpacing'     => '16px',
			'gridColumnSpacing'  => '16px',
		),
		'rules'     => array(
			'.Input'        => $input,
			'.Input:hover'  => array( 'border' => '1px solid #a6a6a6' ),
			'.Input:focus'  => array( 'border' => '1px solid #006bff', 'boxShadow' => '0 0 0 1px #006bff', 'outline' => 'none' ),
			'.Input--invalid' => array( 'border' => '1px solid #c72626', 'boxShadow' => 'none' ),
			'.Input--invalid:focus' => array( 'border' => '1px solid #c72626', 'boxShadow' => '0 0 0 1px #c72626' ),
			'.Label'        => array( 'color' => 'rgba(24,24,26,0.6)' ),
			'.Label--floating' => array( 'fontSize' => '12px' ),
			'.Label--focused' => array( 'color' => '#006bff' ),
		),
	);
}
/*
 * Stripe polja su u iframe-u i ne vide fontove teme. Stripe prihvata font samo sa dozvoljenih
 * adresa (Google Fonts), pa se Geist učitava odatle, samo na checkoutu i plaćanju porudžbine.
 */
add_action( 'wp_enqueue_scripts', function () {
	if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url( 'order-received' ) ) {
		wp_enqueue_style( 'rmg-stripe-font', 'https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&display=swap', array(), null ); // phpcs:ignore
	}
}, 5 );

add_filter( 'wc_stripe_upe_params', function ( $p ) {
	$p['appearance']       = rmg_stripe_appearance();
	$p['blocksAppearance'] = rmg_stripe_appearance();
	return $p;
} );

/* Dugme za porudžbinu je u kartici "Your order". */
/*
 * Odbijena kartica: Stripe na checkoutu vraća samo poruku, a dizajn ima ekran "Payment failed".
 * Uz poruku šaljemo adresu tog ekrana, a checkout.js na nju preusmeri.
 */
add_action( 'wc_gateway_stripe_process_payment_error', function ( $e, $order ) {
	$card = $e instanceof Exception && preg_match( '/card_error|card_declined/', $e->getMessage() );
	if ( $card && wp_doing_ajax() && $order instanceof WC_Order && function_exists( 'wc_add_notice' ) ) {
		wc_add_notice( '<span data-rm-failed="' . esc_url( add_query_arg( 'payment', 'failed', wc_get_checkout_url() ) ) . '"></span>', 'error' );
	}
}, 10, 2 );

add_filter( 'woocommerce_order_button_html', '__return_empty_string' );

/* Količina i brisanje u kartici idu kroz WooCommerce update_order_review. */
add_action( 'woocommerce_checkout_update_order_review', function ( $post_data ) {
	parse_str( $post_data, $data );
	if ( empty( $data['rm_qty'] ) || ! is_array( $data['rm_qty'] ) ) {
		return;
	}
	foreach ( $data['rm_qty'] as $key => $qty ) {
		$key = sanitize_key( $key );
		if ( WC()->cart->get_cart_item( $key ) ) {
			WC()->cart->set_quantity( $key, max( 0, (int) $qty ), false );
		}
	}
} );

add_filter( 'woocommerce_update_order_review_fragments', function ( $f ) {
	ob_start();
	rmg_co_summary();
	$f['#rm-summary-body'] = ob_get_clean();
	ob_start();
	rmg_co_shipping();
	$f['#rm-ship'] = ob_get_clean();
	return $f;
} );

function rmg_co_months( $product ) {
	if ( $product->is_type( 'variation' ) && preg_match( '/(\d+)[\s-]*months?/i', $product->get_attribute( 'pa_starter-package' ), $m ) ) {
		return (int) $m[1];
	}
	return 0;
}

function rmg_co_summary() {
	$cart = WC()->cart;
	echo '<div id="rm-summary-body" data-total="' . esc_attr( html_entity_decode( wp_strip_all_tags( wc_price( $cart->get_total( 'edit' ) ) ) ) ) . '" data-count="' . (int) $cart->get_cart_contents_count() . '"><ul class="rm-co-items">';
	foreach ( $cart->get_cart() as $item ) {
		$p = $item['data'];
		if ( ! $p || ! $p->exists() || $item['quantity'] <= 0 ) {
			continue;
		}
		$qty  = (int) $item['quantity'];
		$name = $p->is_type( 'variation' ) ? wc_get_product( $p->get_parent_id() )->get_name() : $p->get_name();
		echo '<li class="rm-line">';
		echo '<span class="rm-line__img">' . rmg_line_image( $p ) . '</span>'; // phpcs:ignore
		echo '<div class="rm-line__name">' . esc_html( $name ) . '<small>' . esc_html( rmg_plan_text( $p, $qty ) ) . '</small></div>';
		echo '<span class="rm-line__price">' . $cart->get_product_subtotal( $p, $qty ) . '</span></li>'; // phpcs:ignore
	}
	echo '</ul>';
	rmg_buy_totals();
	echo '</div>';
}

function rmg_co_shipping() {
	echo '<div id="rm-ship">';
	if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) {
		$chosen = WC()->session->get( 'chosen_shipping_methods', array() );
		foreach ( WC()->shipping()->get_packages() as $i => $package ) {
			echo '<h2>Shipping method</h2>';
			if ( empty( $package['rates'] ) ) {
				echo '<p class="rm-co-note">Enter your address to see shipping options.</p>';
				continue;
			}
			echo '<ul class="rm-options">';
			foreach ( $package['rates'] as $rate ) {
				$id = 'shipping_method_' . $i . '_' . sanitize_title( $rate->get_id() );
				echo '<li><label class="rm-choice" for="' . esc_attr( $id ) . '"><input type="radio" name="shipping_method[' . (int) $i . ']" data-index="' . (int) $i . '" id="' . esc_attr( $id ) . '" value="' . esc_attr( $rate->get_id() ) . '" class="shipping_method"' . checked( $rate->get_id(), $chosen[ $i ] ?? '', false ) . '>';
				echo esc_html( $rate->get_label() ) . '<small>' . wc_price( $rate->get_cost() ) . '</small></label></li>'; // phpcs:ignore
			}
			echo '</ul>';
		}
	}
	echo '</div>';
}

function rmg_co_fields( $group, $only = array(), $skip = array() ) {
	$checkout = WC()->checkout();
	$wrapper  = $only ? 'rm-contact' : 'woocommerce-' . $group . '-fields__field-wrapper';
	echo '<div class="rm-fields ' . esc_attr( $wrapper ) . '">';
	foreach ( $checkout->get_checkout_fields( $group ) as $key => $field ) {
		if ( ( $only && ! in_array( $key, $only, true ) ) || in_array( $key, $skip, true ) ) {
			continue;
		}
		$field['return'] = false;
		woocommerce_form_field( $key, $field, $checkout->get_value( $key ) );
	}
	echo '</div>';
}

/*
 * Adresa za isporuku je glavna forma; adresa za naplatu se prikazuje tek kad kupac to izabere.
 * Koriste se izvorna WooCommerce polja (shipping_* i billing_*), jer Stripe proverava karticu
 * prema poljima #billing_*. Dok izbor nije uključen, billing polja su skrivena kopija adrese za isporuku.
 */
function rmg_co_split_keys() {
	return array( 'first_name', 'last_name', 'address_1', 'address_2', 'city', 'state', 'postcode', 'country' );
}

function rmg_co_addresses( $checkout ) {
	if ( ! WC()->cart->needs_shipping_address() ) {
		echo '<h2>Billing address</h2><div class="woocommerce-billing-fields">';
		do_action( 'woocommerce_before_checkout_billing_form', $checkout );
		rmg_co_fields( 'billing', array(), array( 'billing_email' ) );
		do_action( 'woocommerce_after_checkout_billing_form', $checkout );
		echo '</div>';
		return;
	}
	$c    = WC()->customer;
	$diff = $c && '' !== $c->get_shipping_address_1() && '' !== $c->get_billing_address_1()
		&& ( $c->get_shipping_address_1() !== $c->get_billing_address_1() || $c->get_shipping_postcode() !== $c->get_billing_postcode() );
	echo '<h3 id="ship-to-different-address" hidden><input type="checkbox" name="ship_to_different_address" value="1" checked></h3><input type="hidden" name="rm_co_split" value="1">';
	echo '<h2>Shipping address</h2><div class="woocommerce-shipping-fields">';
	do_action( 'woocommerce_before_checkout_shipping_form', $checkout );
	rmg_co_fields( 'shipping' );
	do_action( 'woocommerce_after_checkout_shipping_form', $checkout );
	echo '</div>';
	rmg_co_fields( 'billing', array( 'billing_phone' ) );
	echo '<label class="rm-diff"><input type="checkbox" id="rm-diff-billing" name="rm_diff_billing" value="1"' . checked( $diff, true, false ) . '><span>Use a different billing address</span></label>';
	echo '<div class="rm-billing"' . ( $diff ? '' : ' hidden' ) . '><h2>Billing address</h2><div class="woocommerce-billing-fields">';
	do_action( 'woocommerce_before_checkout_billing_form', $checkout );
	rmg_co_fields( 'billing', array(), array( 'billing_email', 'billing_phone' ) );
	do_action( 'woocommerce_after_checkout_billing_form', $checkout );
	echo '</div></div>';
}

/* Stari nalozi imaju samo billing adresu: njome se popunjava adresa za isporuku. */
add_filter( 'woocommerce_checkout_get_value', function ( $value, $key ) {
	if ( 0 === strpos( $key, 'shipping_' ) && WC()->customer && '' === WC()->customer->get_shipping_address_1() ) {
		$get = 'get_billing_' . substr( $key, 9 );
		if ( is_callable( array( WC()->customer, $get ) ) ) {
			$billing = WC()->customer->$get();
			return '' !== $billing ? $billing : $value;
		}
	}
	return $value;
}, 10, 2 );

/* Bez posebne adrese za naplatu billing je isti kao shipping, i kad skripta nije stigla da prekopira. */
add_filter( 'woocommerce_checkout_posted_data', function ( $data ) {
	if ( empty( $_POST['rm_co_split'] ) || ! empty( $_POST['rm_diff_billing'] ) ) { // phpcs:ignore
		return $data;
	}
	foreach ( rmg_co_split_keys() as $k ) {
		if ( isset( $data[ 'shipping_' . $k ] ) ) {
			$data[ 'billing_' . $k ] = $data[ 'shipping_' . $k ];
		}
	}
	return $data;
} );

function rmg_co_form() {
	$checkout = WC()->checkout();
	WC()->cart->calculate_totals();
	?>
<div class="rm-buy">
<div class="rm-wrap">
<h1>Checkout</h1>
<div class="woocommerce-notices-wrapper"><?php wc_print_notices(); ?></div>
<?php if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) : ?>
	<p>You must be logged in to checkout.</p></div></div>
	<?php return; endif; ?>
<?php do_action( 'woocommerce_before_checkout_form', $checkout ); // Stripe po ovome učitava skripte za karticu. ?>
<form name="checkout" method="post" class="checkout woocommerce-checkout rm-co-form rm-layout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" novalidate="novalidate">
	<div class="rm-co-main">
		<div class="rm-xco">
			<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
			<p class="rm-or"><span>Or</span></p>
			<?php rmg_express_wait(); ?>
		</div>
		<h2>Contact</h2>
		<?php rmg_co_fields( 'billing', array( 'billing_email' ) ); ?>
		<?php rmg_co_addresses( $checkout ); ?>
		<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
		<?php rmg_co_shipping(); ?>
		<h2>Payment</h2>
		<div class="rm-co-payment"><?php woocommerce_checkout_payment(); ?></div>
	</div>
	<aside class="rm-sum rm-co-sum">
		<h2>Order summary</h2>
		<?php rmg_co_summary(); ?>
		<button type="submit" class="rm-pill" name="woocommerce_checkout_place_order" id="place_order" value="Place order" data-value="Place order">Place order</button>
		<a class="rm-link rm-link--m" href="<?php echo esc_url( wc_get_cart_url() ); ?>">Return to cart</a>
	</aside>
</form>
<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
</div>
</div>
	<?php
}

function rmg_co_failed() {
	?>
<div class="rm-buy rm-buy--center">
	<div class="rm-center rm-center--failed">
		<div class="rm-status"><?php echo rmg_buy_icon( 'close' ); // phpcs:ignore ?></div>
		<div><h1>Payment failed</h1><p>Your card was declined. Try again or choose a different payment method.</p></div>
		<a class="rm-pill" href="<?php echo esc_url( wc_get_checkout_url() ); ?>">Try again</a>
		<a class="rm-link" href="<?php echo esc_url( wc_get_checkout_url() ); ?>">Change payment method</a>
	</div>
</div>
	<?php
}

function rmg_co_result( $order_id ) {
	$order = wc_get_order( $order_id );
	$key   = isset( $_GET['key'] ) ? wc_clean( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore
	if ( ! $order || ! hash_equals( $order->get_order_key(), $key ) ) {
		echo '<div class="rm-result"><h1>Thank you</h1><p>Your order has been received.</p></div>';
		return;
	}
	if ( $order->has_status( 'failed' ) ) {
		rmg_co_failed();
		return;
	}
	?>
<div class="rm-result rm-result--ok">
	<span class="rm-result__check" aria-hidden="true"><svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="20.5" fill="currentColor"/><path d="m14.5 24 6.4 6.6L34 17.5" fill="none" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
	<h1>Order confirmed</h1>
	<p class="rm-result__lead">Thank you for trusting us with what matters most.</p>
	<?php rmg_orbit( $order ); ?>
	<p class="rm-result__receipt"><b>Order #<?php echo esc_html( $order->get_order_number() ); ?></b><i></i><span><?php echo (int) $order->get_item_count(); ?> <?php echo 1 === (int) $order->get_item_count() ? 'item' : 'items'; ?></span><i></i><b><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></b></p>
	<p class="rm-result__note">We’ll email you a tracking link as soon as your order ships.</p>
	<button type="button" class="rm-btn" data-open-order>View order details</button>
</div>
<?php rmg_order_modal( $order ); ?>
<div hidden><?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); do_action( 'woocommerce_thankyou', $order->get_id() ); ?></div>
	<?php
}

add_shortcode( 'rmg_checkout', function () {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return ''; // Editor / REST.
	}
	global $wp;
	ob_start();
	if ( is_wc_endpoint_url( 'order-received' ) ) {
		rmg_co_result( absint( $wp->query_vars['order-received'] ?? 0 ) );
	} elseif ( isset( $_GET['payment'] ) && 'failed' === $_GET['payment'] && ! WC()->cart->is_empty() ) { // phpcs:ignore
		rmg_co_failed(); // Korpa ostaje, "Try again" vraća na checkout.
	} elseif ( is_wc_endpoint_url( 'order-pay' ) ) {
		echo '<div class="rm-buy rm-buy--pay"><div class="rm-wrap"><h1>Complete your payment</h1>' . do_shortcode( '[woocommerce_checkout]' ) . '</div></div>';
	} elseif ( ! WC()->cart->is_empty() ) {
		rmg_co_form();
	}
	return rmg_flat( ob_get_clean() );
} );

/*
 * Stranice Cart i Checkout u bazi još imaju WooCommerce blok, a tema crta svoj izgled.
 * Stripe po sadržaju stranice bira koje skripte učitava, pa mu se ovde prijavljuje klasična verzija.
 */
add_action( 'wp', function () {
	global $post;
	if ( ! $post || ! function_exists( 'is_checkout' ) ) {
		return;
	}
	if ( (int) wc_get_page_id( 'checkout' ) === $post->ID ) {
		$post->post_content = '[rmg_checkout]';
	} elseif ( (int) wc_get_page_id( 'cart' ) === $post->ID ) {
		$post->post_content = '[rmg_cart]';
	}
} );

/* Kupon i prijava na vrhu forme nisu u dizajnu. */
add_action( 'init', function () {
	remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
	remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form', 10 );
} );

/* Sva polja iz dizajna su uključena, bez obzira na podešavanja u adminu. */
foreach ( array( 'address_2', 'phone' ) as $rmg_field ) {
	add_filter( "pre_option_woocommerce_checkout_{$rmg_field}_field", function () {
		return 'optional';
	} );
}
add_filter( 'woocommerce_countries', function ( $c ) {
	$c['US'] = 'United States';
	return $c;
} );
/* Skripta za adrese prepisuje labele po državi, pa se i tu postavljaju tekstovi iz dizajna. */
add_filter( 'woocommerce_get_country_locale', function ( $l ) {
	$l['US']['postcode']['label'] = 'ZIP code';
	$l['US']['state']['label']    = 'State';
	$l['US']['phone']['label']    = 'Phone (optional)';
	return $l;
}, 20 );
add_filter( 'woocommerce_get_country_locale_default', function ( $l ) {
	if ( isset( $l['phone'] ) ) {
		$l['phone']['label'] = 'Phone (optional)';
	}
	return $l;
} );
/* Napomena o privatnosti ispod plaćanja nije u dizajnu. */
add_action( 'init', function () {
	remove_action( 'woocommerce_checkout_terms_and_conditions', 'wc_checkout_privacy_policy_text', 20 );
} );

// Po dizajnu je "State" prazan dok ga kupac sam ne izabere (WooCommerce inače upiše državu prodavnice).
add_filter( 'woocommerce_customer_default_location_array', function ( $location ) {
	$location['state'] = '';
	return $location;
} );

/* Apple Pay / Google Pay stižu iz Stripe-a sa zakašnjenjem. Do tada na njihovom mestu stoje
   dugmad iz dizajna, preko kojih prava meko izrone. Uređaj na kom se nisu pojavila ih više ne vidi. */
function rmg_express_wait() {
	$icons = get_template_directory_uri() . '/assets/img/pay/express-';
	?>
<div class="rm-xco__wait" aria-hidden="true" data-icons="<?php echo esc_url( $icons ); ?>"></div>
<script>
(function(){
var box=document.currentScript.parentNode,wait=box.querySelector('.rm-xco__wait'),key='rmgWallets',saved=null,start=Date.now(),first=0;
try{saved=localStorage.getItem(key)}catch(e){}
var list=(saved===null||+saved>0)?['apple','google']:String(saved).split(',').filter(function(w){return w==='apple'||w==='google'});
function save(v){try{localStorage.setItem(key,v)}catch(e){}}
list.forEach(function(w){
var i=document.createElement('i'),img=new Image();
i.className='is-'+w;img.src=wait.getAttribute('data-icons')+w+'.svg?v=2';img.alt='';
i.appendChild(img);wait.appendChild(i);
});
if(list.length){box.classList.add('is-wait')}
var timer=setInterval(function(){
var el=box.querySelector('#wc-stripe-express-checkout-element'),shown=[],time=Date.now()-start;
if(el&&el.style.display!=='none'){shown=[].filter.call(el.children,function(c){return c.getBoundingClientRect().height>20})}
var n=shown.length;
if(n&&!first){first=Date.now()}
if(n&&((list.length&&n>=list.length)||Date.now()-first>1500)){
clearInterval(timer);
save(shown.map(function(c){return /applePay$/.test(c.id)?'apple':/googlePay$/.test(c.id)?'google':''}).filter(Boolean).join(',')||'0');
box.classList.add('is-in');setTimeout(function(){box.classList.remove('is-wait','is-in')},300);return;
}
if(!n&&time>6000){box.classList.remove('is-wait')}
if(!n&&time>20000){clearInterval(timer);save('0')}
},100);
})();
</script>
	<?php
}

// Apple Pay / Google Pay: zaobljenje kao u dizajnu (Stripe podešavanje nudi najviše 6px).
add_action( 'wp_print_footer_scripts', function () {
	if ( wp_script_is( 'wc_stripe_express_checkout', 'enqueued' ) ) {
		wp_add_inline_script( 'wc_stripe_express_checkout', "if(window.wc_stripe_express_checkout_params&&wc_stripe_express_checkout_params.button){wc_stripe_express_checkout_params.button.radius='24';wc_stripe_express_checkout_params.button.height='48';}", 'before' );
	}
}, 1 );
