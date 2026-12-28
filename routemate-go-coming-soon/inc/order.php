<?php
/**
 * Kartica "Order details" (Figma 184:12289): prozor na potvrdi porudžbine i stranica porudžbine u nalogu.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	if ( function_exists( 'is_checkout' ) && ( is_checkout() || is_account_page() ) ) {
		wp_enqueue_style( 'rmg-order', get_theme_file_uri( 'assets/css/order.css' ), array( 'rmg-shop' ), RMG_VER );
	}
}, 101 );

function rmg_order_card( $order, $done ) {
	$minus = "\xE2\x88\x92";
	$money = function ( $n ) use ( $order ) {
		return wc_price( $n, array( 'currency' => $order->get_currency() ) );
	};
	$rows  = array( array( 'Subtotal', $money( $order->get_subtotal() ) ) );
	if ( $order->get_total_discount() > 0 ) {
		$codes  = strtoupper( implode( ', ', $order->get_coupon_codes() ) );
		$rows[] = array( $codes ? "Discount ($codes)" : 'Discount', $minus . $money( $order->get_total_discount() ) );
	}
	if ( $order->get_shipping_methods() ) {
		$rows[] = array( 'Shipping', $money( $order->get_shipping_total() ) );
	}
	foreach ( $order->get_fees() as $fee ) {
		$rows[] = array( $fee->get_name(), $money( $fee->get_total() ) );
	}
	if ( $order->get_total_tax() > 0 ) {
		$rows[] = array( 'Tax', $money( $order->get_total_tax() ) );
	}
	if ( $order->get_total_refunded() > 0 ) {
		$rows[] = array( 'Refunded', $minus . $money( $order->get_total_refunded() ) );
	}
	$next = $order->has_status( array( 'processing', 'on-hold' ) )
		? 'We’re getting your order ready. Look for a tracking link in your inbox once it ships.'
		: 'Order status: ' . wc_get_order_status_name( $order->get_status() ) . '.';
	?>
<div class="rm-ocard__head"><h2>Order details</h2><?php if ( 'dialog' === $done ) : ?><button type="button" class="rm-ocard__x" data-close aria-label="Close">×</button><?php endif; ?></div>
<p class="rm-ocard__no">Order #<?php echo esc_html( $order->get_order_number() ); ?></p>
<ul class="rm-ocard__items">
	<?php
	foreach ( $order->get_items() as $item ) :
		$p    = $item->get_product();
		$name = $p && $p->is_type( 'variation' ) ? wc_get_product( $p->get_parent_id() )->get_name() : $item->get_name();
		$m    = $p ? rmg_co_months( $p ) : 0;
		$plan = $m ? "Device + {$m}-month plan" : '';
		if ( $item->get_quantity() > 1 ) {
			$plan = trim( $plan . "\xC2\xA0×\xC2\xA0" . $item->get_quantity(), " " );
		}
		?>
	<li>
		<span class="rm-ocard__img"><?php echo $p ? $p->get_image( 'medium' ) : ''; // phpcs:ignore ?></span>
		<span class="rm-ocard__name"><b><?php echo esc_html( $name ); ?></b><span><?php echo esc_html( $plan ); ?></span></span>
		<b><?php echo wp_kses_post( $money( $item->get_subtotal() ) ); ?></b>
	</li>
	<?php endforeach; ?>
</ul>
<dl class="rm-ocard__totals">
	<?php foreach ( $rows as $r ) : ?><div><dt><?php echo esc_html( $r[0] ); ?></dt><dd><?php echo wp_kses_post( $r[1] ); ?></dd></div><?php endforeach; ?>
	<div class="rm-ocard__total"><dt><?php echo $order->is_paid() ? 'Total paid' : 'Total'; ?></dt><dd><?php echo wp_kses_post( $money( $order->get_total() ) ); ?></dd></div>
</dl>
<?php if ( 'dialog' !== $done ) : ?>
<dl class="rm-ocard__info">
	<?php
	// Kao na WooCommerce/Shopify strani porudžbine; adresa za naplatu samo ako se razlikuje.
	$ship = $order->get_formatted_shipping_address();
	$bill = $order->get_formatted_billing_address();
	$info = array(
		'Date'             => wc_format_datetime( $order->get_date_created() ),
		'Status'           => wc_get_order_status_name( $order->get_status() ),
		'Email'            => $order->get_billing_email(),
		'Shipping address' => $ship,
		'Shipping method'  => $order->get_shipping_method(),
		'Payment method'   => $order->get_payment_method_title(),
		'Billing address'  => $bill === $ship ? '' : $bill,
	);
	foreach ( array_filter( $info ) as $label => $value ) :
		?>
	<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo wp_kses( $value, array( 'br' => array() ) ); ?></dd></div>
	<?php endforeach; ?>
</dl>
<?php endif; ?>
<div class="rm-ocard__next"><b>What’s next?</b><p><?php echo esc_html( $next ); ?></p></div>
	<?php
	if ( 'dialog' === $done ) {
		echo '<button type="button" class="rm-ocard__btn" data-close>Done</button>';
	} elseif ( $order->needs_payment() ) {
		echo '<a class="rm-ocard__btn" href="' . esc_url( $order->get_checkout_payment_url() ) . '">Pay now</a>';
	} else {
		echo '<a class="rm-ocard__btn" href="' . esc_url( $done ) . '">Done</a>';
	}
}

/* Prozor "Order details" na potvrdi porudžbine, po dizajnerovom HTML fajlu (RouteMate GO Cart). */
function rmg_order_modal( $order ) {
	$minus = "\xE2\x88\x92";
	$money = function ( $n ) use ( $order ) {
		return wc_price( $n, array( 'currency' => $order->get_currency() ) );
	};
	$rows  = array( array( 'Subtotal', $money( $order->get_subtotal() ) ) );
	if ( $order->get_total_discount() > 0 ) {
		$codes  = strtoupper( implode( ', ', $order->get_coupon_codes() ) );
		$rows[] = array( $codes ? "Discount ($codes)" : 'Discount', $minus . $money( $order->get_total_discount() ) );
	}
	if ( $order->get_shipping_methods() ) {
		$rows[] = array( 'Shipping', $money( $order->get_shipping_total() ) );
	}
	foreach ( $order->get_fees() as $fee ) {
		$rows[] = array( $fee->get_name(), $money( $fee->get_total() ) );
	}
	if ( wc_tax_enabled() || $order->get_total_tax() > 0 ) {
		$rows[] = array( 'Tax', $money( $order->get_total_tax() ) );
	}
	$rows[] = array( $order->is_paid() ? 'Total paid' : 'Total', $money( $order->get_total() ) );
	$next   = $order->has_status( array( 'processing', 'on-hold' ) )
		? 'We’re getting your order ready. Look for a tracking link in your inbox once it ships.'
		: 'Order status: ' . wc_get_order_status_name( $order->get_status() ) . '.';
	$number = $order->get_order_number();
	?>
<dialog class="rm-order rm-om" aria-labelledby="rm-om-title">
	<div class="rm-om__head">
		<div class="rm-om__row">
			<h2 id="rm-om-title">Order details</h2>
			<button type="button" class="rm-om__x" data-close autofocus aria-label="Close"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
		</div>
		<button type="button" class="rm-om__copy" data-copy="<?php echo esc_attr( $number ); ?>" aria-live="polite">Order #<?php echo esc_html( $number ); ?> <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="8" y="8" width="12" height="13" rx="3"/><path d="M15 5v-.2A1.8 1.8 0 0 0 13.2 3H6a3 3 0 0 0-3 3v7a2 2 0 0 0 2 2"/></svg></button>
	</div>
	<div class="rm-om__scroll" role="region" aria-label="Products and payment summary">
		<ul class="rm-om__items">
			<?php
			foreach ( $order->get_items() as $item ) :
				$p    = $item->get_product();
				$name = $p && $p->is_type( 'variation' ) ? wc_get_product( $p->get_parent_id() )->get_name() : $item->get_name();
				$m    = $p ? rmg_co_months( $p ) : 0;
				$plan = $m ? "Device + {$m}-month plan" : '';
				if ( $item->get_quantity() > 1 ) {
					$plan = trim( $plan . ' × ' . $item->get_quantity() );
				}
				?>
			<li>
				<?php
				// 'medium' nije isečen u kvadrat; kids i pet su u dizajnu manji unutar pločice.
				$slug  = $p ? get_post_field( 'post_name', $p->get_parent_id() ? $p->get_parent_id() : $p->get_id() ) : '';
				$small = preg_match( '/^(kids|pet)-/', $slug ) ? 'is-small' : '';
				echo $p ? $p->get_image( 'medium', array( 'class' => $small ) ) : '<span></span>'; // phpcs:ignore
				?>
				<div><?php echo esc_html( $name ); ?><small><?php echo esc_html( $plan ); ?></small></div>
				<span><?php echo wp_kses_post( $money( $item->get_subtotal() ) ); ?></span>
			</li>
			<?php endforeach; ?>
		</ul>
		<div class="rm-om__costs">
			<?php foreach ( $rows as $r ) : ?><div class="rm-om__row"><span><?php echo esc_html( $r[0] ); ?></span><span><?php echo wp_kses_post( $r[1] ); ?></span></div><?php endforeach; ?>
		</div>
		<div class="rm-om__note">
			<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="5" width="19" height="14" rx="3"/><path d="m3.5 7 8.5 6 8.5-6"/></svg>
			<div><h3>What’s next?</h3><p><?php echo esc_html( $next ); ?></p></div>
		</div>
	</div>
	<button type="button" class="rm-om__done" data-close>Done</button>
</dialog>
	<?php
}
