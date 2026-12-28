<?php
/**
 * "Added to cart" popup na stranici proizvoda (Figma 73:25681 desktop, 73:25719 mobilni).
 * Zamenjuje WooCommerce zelenu poruku. Greške (npr. nema na stanju) ostaju kao poruke.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'woocommerce_add_to_cart', function ( $key, $product_id, $quantity, $variation_id ) {
	$GLOBALS['rmg_added'] = array( 'id' => $variation_id ? $variation_id : $product_id, 'qty' => $quantity );
}, 10, 4 );

add_action( 'template_redirect', function () {
	if ( empty( $GLOBALS['rmg_added'] ) || ! is_product() ) {
		return;
	}
	$notices = wc_get_notices();
	unset( $notices['success'] );
	wc_set_notices( $notices );
} );

add_action( 'wp_footer', function () {
	if ( empty( $GLOBALS['rmg_added'] ) || ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	$added   = $GLOBALS['rmg_added'];
	$product = wc_get_product( $added['id'] );
	if ( ! $product ) {
		return;
	}
	$is_var  = $product->is_type( 'variation' );
	$name    = $is_var ? wc_get_product( $product->get_parent_id() )->get_name() : $product->get_name();
	$package = $is_var ? $product->get_attribute( 'pa_starter-package' ) : '';
	$plan    = preg_match( '/(\d+)\s*months/i', $package, $m ) ? "{$m[1]} months of service" : $package;
	?>
<dialog class="rm-added" aria-labelledby="rm-added-title">
	<div class="rm-added__head">
		<h2 id="rm-added-title">Added to cart</h2>
		<button type="button" class="rm-added__close" data-close aria-label="Close"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button>
	</div>
	<div class="rm-added__item">
		<span class="rm-added__img"><?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore ?></span>
		<div>
			<h3><?php echo esc_html( $name ); ?></h3>
			<?php if ( $plan ) : ?><p><?php echo esc_html( $plan ); ?></p><?php endif; ?>
			<div class="rm-added__price"><strong><?php echo wp_kses_post( wc_price( wc_get_price_to_display( $product ) ) ); ?> each</strong><span>Qty <?php echo (int) $added['qty']; ?></span></div>
		</div>
	</div>
	<button type="button" class="rm-added__go" data-close>Continue shopping</button>
</dialog>
<script>(function(){var d=document.querySelector('.rm-added');if(!d||!d.showModal)return;d.showModal();d.tabIndex=-1;d.focus();d.addEventListener('click',function(e){if(e.target===d||e.target.closest('[data-close]'))d.close();});})();</script>
	<?php
} );
