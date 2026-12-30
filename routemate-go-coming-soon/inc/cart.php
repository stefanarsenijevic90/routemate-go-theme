<?php
/**
 * Korpa i prazna korpa po dizajnerovom HTML fajlu (RouteMate GO Cart).
 * Koristi standardne WooCommerce form handlere (update_cart, apply_coupon, remove),
 * pa nema kopija WooCommerce šablona koje bi zastarevale.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	if ( function_exists( 'is_cart' ) && ( is_cart() || ( is_404() && rmg_sees_site() ) || is_page( 'app' ) ) ) {
		wp_enqueue_style( 'rmg-cart', get_theme_file_uri( 'assets/css/cart.css' ), array( 'rmg-shop' ), RMG_VER );
		wp_enqueue_style( 'rmg-purchase', get_theme_file_uri( 'assets/css/purchase.css' ), array( 'rmg-cart' ), RMG_VER );
		wp_enqueue_script( 'rmg-cart', get_theme_file_uri( 'assets/js/cart.js' ), array(), RMG_VER, true );
	}
}, 30 );


/* Ikonice iz dizajnerovog fajla (korpa i checkout). */
function rmg_buy_icon( $name ) {
	$d = array(
		'minus' => 'M5 12h14',
		'plus'  => 'M5 12h14M12 5v14',
		'close' => 'M5 5l14 14M19 5L5 19',
		'cart'  => 'M2 3h2l2.4 12h12.8L22 6H5M6.4 15Q4 15 4 17Q4 18.6 6.5 18.6H19M10.1 20.1a1.5 1.5 0 1 1-3 0 1.5 1.5 0 1 1 3 0 M19.9 20.1a1.5 1.5 0 1 1-3 0 1.5 1.5 0 1 1 3 0',
		'trash' => 'M3 6h18M8.5 6V4.5A2.5 2.5 0 0 1 11 2h2a2.5 2.5 0 0 1 2.5 2.5V6M5 9l1.5 11a2 2 0 0 0 2 1.7h7a2 2 0 0 0 2-1.7L19 9',
		'down'  => 'm6 9 6 6 6-6',
	);
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . $d[ $name ] . '"/></svg>';
}

function rmg_plan_text( $product, $qty ) {
	$plan = '';
	if ( $product->is_type( 'variation' ) ) {
		$months = rmg_co_months( $product );
		$plan   = $months ? "Device + {$months}-month plan" : wc_get_formatted_variation( $product, true, false );
	}
	if ( $qty > 1 ) {
		$plan = trim( $plan . ' × ' . $qty );
	}
	return $plan;
}

/* Kupon i iznosi: isti blok u korpi i na checkout-u. */
function rmg_buy_totals() {
	$cart  = WC()->cart;
	$minus = "\xE2\x88\x92";
	$row   = function ( $label, $value ) {
		echo '<div><span>' . $label . '</span><span>' . wp_kses_post( $value ) . '</span></div>'; // phpcs:ignore
	};
	if ( wc_coupons_enabled() ) {
		$codes = $cart->get_applied_coupons();
		echo '<div class="rm-coupon"><div class="rm-voucher"><input type="text" name="coupon_code" id="rm-code" value="' . esc_attr( $codes ? strtoupper( end( $codes ) ) : '' ) . '" placeholder="Discount code" aria-label="Discount code" autocomplete="off" spellcheck="false"><button type="submit" class="rm-apply" name="apply_coupon" value="Apply">Apply</button></div><small class="rm-coupon__msg" role="status"></small></div>';
	}
	echo '<div class="rm-sum__rows" aria-live="polite">';
	$row( 'Subtotal', wc_price( $cart->get_displayed_subtotal() ) );
	foreach ( $cart->get_coupons() as $code => $coupon ) {
		$pct  = 'percent' === $coupon->get_discount_type() ? ' · ' . (float) $coupon->get_amount() . '%' : '';
		$chip = '<a class="rm-badge" data-code="' . esc_attr( $code ) . '" aria-label="' . esc_attr( 'Remove discount code ' . strtoupper( $code ) ) . '" href="' . esc_url( add_query_arg( 'remove_coupon', rawurlencode( $code ), wc_get_cart_url() ) ) . '">' . esc_html( strtoupper( $code ) . $pct ) . rmg_buy_icon( 'close' ) . '</a>';
		$row( 'Discount ' . $chip, $minus . wc_price( $cart->get_coupon_discount_amount( $code, ! $cart->display_prices_including_tax() ) ) );
	}
	foreach ( $cart->get_fees() as $fee ) {
		$row( esc_html( $fee->name ), wc_price( $fee->total ) );
	}
	if ( $cart->needs_shipping() && $cart->show_shipping() ) {
		$row( 'Shipping', wc_price( $cart->get_shipping_total() ) );
	}
	if ( wc_tax_enabled() && ! $cart->display_prices_including_tax() ) {
		$row( 'Tax', wc_price( $cart->get_total_tax() ) );
	}
	$row( 'Total', wc_price( $cart->get_total( 'edit' ) ) );
	echo '</div>';
}

/* Po dizajnu u korpi i na checkout-u nema zelene poruke "added to cart". */
add_filter( 'wc_add_to_cart_message_html', '__return_empty_string' );

/* Tekst iz dizajna za nepostojeći kod; ostale poruke o kuponu ostaju od WooCommerce-a. */
add_filter( 'woocommerce_coupon_error', function ( $message, $code ) {
	return WC_Coupon::E_WC_COUPON_NOT_EXIST === (int) $code ? 'Invalid discount code.' : $message;
}, 10, 2 );

function rmg_cart_empty() {
	?>
<div class="rm-buy rm-buy--center">
	<div class="rm-center">
		<div class="rm-status"><?php echo rmg_buy_icon( 'cart' ); // phpcs:ignore ?></div>
		<div><h1>Your cart is empty</h1><p>Choose a GPS tracker to get started.</p></div>
		<a class="rm-pill" href="<?php echo esc_url( rmg_wc_url( 'shop' ) ); ?>">Continue shopping</a>
	</div>
</div>
	<?php
}

function rmg_cart_item( $key, $item ) {
	$product = $item['data'];
	if ( ! $product || ! $product->exists() || $item['quantity'] <= 0 ) {
		return;
	}
	$name = $product->is_type( 'variation' ) ? wc_get_product( $product->get_parent_id() )->get_name() : $product->get_name();
	$max  = $product->get_max_purchase_quantity();
	$qty  = (int) $item['quantity'];
	$url  = $product->get_permalink( $item );
	?>
<li class="rm-line" data-planned="<?php echo $product->is_type( 'variation' ) && rmg_co_months( $product ) ? '1' : '0'; ?>">
	<a class="rm-line__img" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><?php echo rmg_line_image( $product ); // phpcs:ignore ?></a>
	<div class="rm-line__name"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a><small><?php echo esc_html( rmg_plan_text( $product, $qty ) ); ?></small></div>
	<span class="rm-line__price"><?php echo WC()->cart->get_product_subtotal( $product, $qty ); // phpcs:ignore ?></span>
	<div class="rm-line__tools">
		<div class="rm-qty">
			<button type="button" data-step="-1" aria-label="<?php echo esc_attr( "Decrease $name" ); ?>"><?php echo rmg_buy_icon( 'minus' ); // phpcs:ignore ?></button>
			<input type="number" min="1"<?php echo $max > 0 ? ' max="' . (int) $max . '"' : ''; ?> step="1" inputmode="numeric" name="cart[<?php echo esc_attr( $key ); ?>][qty]" value="<?php echo (int) $qty; ?>" aria-label="<?php echo esc_attr( "Quantity for $name" ); ?>">
			<button type="button" data-step="1" aria-label="<?php echo esc_attr( "Increase $name" ); ?>"<?php disabled( $max > 0 && $qty >= $max ); ?>><?php echo rmg_buy_icon( 'plus' ); // phpcs:ignore ?></button>
		</div>
		<a class="rm-line__remove" href="<?php echo esc_url( wc_get_cart_remove_url( $key ) ); ?>" aria-label="<?php echo esc_attr( "Remove $name" ); ?>">Remove</a>
	</div>
</li>
	<?php
}

function rmg_cart_summary() {
	?>
<aside class="rm-sum">
	<h2>Order summary</h2>
	<?php rmg_buy_totals(); ?>
	<a class="rm-pill" href="<?php echo esc_url( wc_get_checkout_url() ); ?>">Checkout</a>
	<div class="rm-express">
		<?php
		// Stripe (Apple Pay / Google Pay) se kači na ovaj hook. Podrazumevano WooCommerce dugme se sklanja da ne bude duplo.
		remove_action( 'woocommerce_proceed_to_checkout', 'woocommerce_button_proceed_to_checkout', 20 );
		do_action( 'woocommerce_proceed_to_checkout' );
		do_action( 'woocommerce_after_cart' );
		?>
	</div>
	<a class="rm-link rm-link--m" href="<?php echo esc_url( rmg_wc_url( 'shop' ) ); ?>">Continue shopping</a>
</aside>
	<?php
}

/* Potvrda brisanja stavke (dizajn v216). */
function rmg_remove_dialog() {
	?>
<dialog id="rm-remove" aria-labelledby="rm-remove-title" aria-describedby="rm-remove-copy">
	<div class="rm-remove__head"><span><?php echo rmg_buy_icon( 'trash' ); // phpcs:ignore ?></span><button type="button" data-close aria-label="Close"><?php echo rmg_buy_icon( 'close' ); // phpcs:ignore ?></button></div>
	<h2 id="rm-remove-title">Remove this tracker?</h2>
	<p id="rm-remove-copy"></p>
	<div class="rm-remove__actions"><button type="button" data-close autofocus>Keep item</button><button type="button" data-confirm>Remove</button></div>
</dialog>
	<?php
}

/* Shortcode blok pušta wpautop preko izlaza, pa se uklanjaju prelomi redova. */
function rmg_flat( $html ) {
	return preg_replace( '/\s*\n\s*/', '', $html );
}

add_shortcode( 'rmg_cart', function () {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return ''; // Editor / REST.
	}
	ob_start();
	wc_print_notices();
	do_action( 'woocommerce_check_cart_items' );
	if ( WC()->cart->is_empty() ) {
		rmg_cart_empty();
		return rmg_flat( ob_get_clean() );
	}
	WC()->cart->calculate_totals();
	?>
<div class="rm-buy">
<div class="rm-wrap">
<h1>Your cart</h1>
<form class="rm-cart__form rm-layout" method="post" action="<?php echo esc_url( wc_get_cart_url() ); ?>">
	<div>
		<ul class="rm-lines">
			<?php
			foreach ( WC()->cart->get_cart() as $key => $item ) {
				rmg_cart_item( $key, $item );
			}
			?>
		</ul>
	</div>
	<?php rmg_cart_summary(); ?>
	<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
</form>
<?php rmg_remove_dialog(); ?>
</div>
</div>
	<?php
	return rmg_flat( ob_get_clean() );
} );

/**
 * Gde se uređaj nalazi na slici (udeli 0–1), bez providne i bele ivice. Pamti se uz prilog.
 */
function rmg_image_box( $id ) {
	$file = $id ? get_attached_file( $id ) : '';
	if ( ! $file || ! is_readable( $file ) || ! function_exists( 'imagecreatefromstring' ) ) {
		return null;
	}
	$key   = wp_basename( $file ) . ':' . filemtime( $file );
	$saved = get_post_meta( $id, '_rmg_box', true );
	if ( is_array( $saved ) && $saved['key'] === $key ) {
		return $saved['box'];
	}
	$box  = null;
	$size = wp_getimagesize( $file );
	// Ogromne slike se ne dekodiraju, da ne potroše memoriju.
	$src = $size && $size[0] * $size[1] < 25000000 ? @imagecreatefromstring( (string) file_get_contents( $file ) ) : false; // phpcs:ignore
	if ( $src ) {
		$w     = imagesx( $src );
		$h     = imagesy( $src );
		$tw    = max( 1, (int) round( 240 * $w / max( $w, $h ) ) );
		$th    = max( 1, (int) round( 240 * $h / max( $w, $h ) ) );
		$small = imagecreatetruecolor( $tw, $th );
		imagefill( $small, 0, 0, imagecolorallocate( $small, 255, 255, 255 ) );
		imagecopyresampled( $small, $src, 0, 0, 0, 0, $tw, $th, $w, $h );
		$x0 = $tw;
		$y0 = $th;
		$x1 = -1;
		$y1 = -1;
		for ( $y = 0; $y < $th; $y++ ) {
			for ( $x = 0; $x < $tw; $x++ ) {
				$c = imagecolorat( $small, $x, $y );
				if ( min( ( $c >> 16 ) & 255, ( $c >> 8 ) & 255, $c & 255 ) < 237 ) {
					$x0 = min( $x0, $x );
					$y0 = min( $y0, $y );
					$x1 = max( $x1, $x );
					$y1 = max( $y1, $y );
				}
			}
		}
		if ( $x1 >= 0 ) {
			$box = array( $x0 / $tw, $y0 / $th, ( $x1 - $x0 + 1 ) / $tw, ( $y1 - $y0 + 1 ) / $th, $w / $h );
		}
	}
	update_post_meta( $id, '_rmg_box', array( 'key' => $key, 'box' => $box ) );
	return $box;
}

/**
 * Slika u pločici korpe: uređaj iste veličine i položaja kao na slikama iz dizajna,
 * bez obzira na to koliko praznog prostora ima slika iz WooCommerce-a.
 */
function rmg_line_image( $product ) {
	$box = rmg_image_box( $product->get_image_id() );
	if ( ! $box ) {
		return $product->get_image( 'medium' );
	}
	list( $x, $y, $w, $h, $ratio ) = $box;
	$parent = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
	$target = false !== strpos( $parent->get_slug(), 'vehicle' ) ? 0.79 : 0.58;
	// Dimenzije slike u udelima stranice pločice.
	$iw = $ratio >= 1 ? 1 : $ratio;
	$ih = $ratio >= 1 ? 1 / $ratio : 1;
	$k  = $target / max( $w * $iw, $h * $ih );
	$style = sprintf(
		'width:%.2F%%;height:%.2F%%;left:%.2F%%;top:%.2F%%',
		100 * $k * $iw,
		100 * $k * $ih,
		100 * ( 0.505 - $k * $iw * ( $x + $w / 2 ) ),
		100 * ( 0.52 - $k * $ih * ( $y + $h / 2 ) )
	);
	return $product->get_image( 'medium', array( 'class' => 'rm-fit', 'style' => $style ) );
}

/* 404 kad je sajt javan: raspored kao prazna korpa. */
add_shortcode( 'rmg_not_found', function () {
	ob_start();
	?>
<div class="rm-buy rm-buy--center">
	<div class="rm-center rm-center--failed">
		<div class="rm-status"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 1 1 13 0M15.2 15.2 20 20"/></svg></div>
		<div><h1>Page not found</h1><p>The page you are looking for does not exist or has moved.</p></div>
		<a class="rm-pill" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Go to the shop</a>
		<a class="rm-link rm-link--m" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to home page</a>
	</div>
</div>
	<?php
	return ob_get_clean();
} );
