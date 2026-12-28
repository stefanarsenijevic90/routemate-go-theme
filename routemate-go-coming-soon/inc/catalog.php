<?php
/**
 * Shop i kategorije (Figma 39:11754, sekcije Grid i List). Quick view još nije urađen.
 */
defined( 'ABSPATH' ) || exit;

function rmg_is_catalog() {
	return function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() );
}

add_action( 'wp_enqueue_scripts', function () {
	if ( ! rmg_is_catalog() ) {
		return;
	}
	wp_enqueue_style( 'rmg-catalog', get_theme_file_uri( 'assets/css/catalog.css' ), array( 'rmg-shop' ), RMG_VER );
	wp_enqueue_script( 'rmg-catalog', get_theme_file_uri( 'assets/js/catalog.js' ), array(), RMG_VER, true );
}, 30 );

/* Kratak tekst na kartici; ako je polje prazno, prva rečenica kratkog opisa. */
function rmg_card_text( $product ) {
	$text = trim( (string) $product->get_meta( '_rmg_card_text' ) );
	if ( '' !== $text ) {
		return $text;
	}
	$short = trim( wp_strip_all_tags( $product->get_short_description() ) );
	$parts = preg_split( '/(?<=[.!?])\s+/', $short );
	return $parts[0];
}

/* Redosled kao u dizajnu (Vehicle, Kids, Pet); "Menu order" u proizvodu ima prednost. */
function rmg_listing_products() {
	$args = array( 'status' => 'publish', 'limit' => -1, 'visibility' => 'catalog' );
	if ( is_product_category() ) {
		$args['category'] = array( get_queried_object()->slug );
	}
	$items = wc_get_products( $args );
	$rank  = function ( $p ) {
		foreach ( array( 'vehicle', 'kids', 'pet' ) as $i => $key ) {
			if ( false !== strpos( $p->get_slug(), $key ) ) {
				return $i;
			}
		}
		return 9;
	};
	usort( $items, function ( $a, $b ) use ( $rank ) {
		return array( $a->get_menu_order(), $rank( $a ), $a->get_name() ) <=> array( $b->get_menu_order(), $rank( $b ), $b->get_name() );
	} );
	return $items;
}

/* Cena paketa sa 6 meseci (dizajn: "6 months of service included"); ako ga nema, najniža cena. */
function rmg_listing_price( $product ) {
	if ( ! $product->is_type( 'variable' ) ) {
		return '' === $product->get_price() ? '' : wc_get_price_to_display( $product );
	}
	foreach ( $product->get_available_variations( 'objects' ) as $variation ) {
		if ( preg_match( '/(^|\D)6[\s-]*months?/i', $variation->get_attribute( 'pa_starter-package' ) ) && '' !== $variation->get_price() ) {
			return wc_get_price_to_display( $variation );
		}
	}
	return $product->get_variation_price( 'min', true );
}

add_action( 'init', function () {
	register_block_type( 'rmg/listing', array( 'render_callback' => 'rmg_listing_render', 'supports' => array( 'inserter' => false ) ) );
} );

function rmg_listing_render() {
	if ( ! rmg_is_catalog() ) {
		return '';
	}
	$title = is_product_category() ? 'GPS for ' . single_term_title( '', false ) : 'GPS trackers';
	ob_start();
	?>
<main id="tracker-list" aria-labelledby="listing-title"><div class="wrap">
<div class="listing-head"><h1 id="listing-title"><?php echo esc_html( $title ); ?></h1>
<div class="listing-switch" role="group" aria-label="Product layout">
<button type="button" aria-label="Grid view" aria-pressed="true" data-view="grid"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/></svg></button>
<button type="button" aria-label="List view" aria-pressed="false" data-view="list"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M3 5h1m4 0h13M3 12h1m4 0h13M3 19h1m4 0h13"/></svg></button>
</div></div>
<div class="listing-items" data-view="grid">
<?php
foreach ( rmg_listing_products() as $product ) :
	$name  = $product->get_name();
	$price = rmg_listing_price( $product );
	?><a class="listing-item" href="<?php echo esc_url( $product->get_permalink() ); ?>" aria-label="<?php echo esc_attr( "View details for $name" ); ?>"><div class="listing-image"><?php echo $product->get_image( 'large', array( 'alt' => '' ) ); // phpcs:ignore ?></div><div class="listing-copy"><h2><?php echo esc_html( $name ); ?></h2><p><?php echo esc_html( rmg_card_text( $product ) ); ?></p></div><div class="listing-action"><strong><?php echo '' === $price ? '' : wp_kses_post( wc_price( $price ) ); ?></strong><span class="pill">View details</span></div></a><?php
endforeach;
?>
</div>
<section class="listing-plan"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/listing-route.svg' ) ); ?>" alt=""><div><h2>6 months of service included</h2><p>Your plan starts when you activate your tracker.</p></div></section>
</div></main>
	<?php
	return preg_replace( '/>\s*\n\s*</', '><', ob_get_clean() );
}

/* Polje "Tekst na kartici" (Product data → Advanced; General je skriven kod varijabilnih proizvoda). */
add_action( 'woocommerce_product_options_advanced', function () {
	woocommerce_wp_text_input( array(
		'id'          => '_rmg_card_text',
		'label'       => 'Tekst na kartici',
		'desc_tip'    => true,
		'description' => 'Jedna kratka rečenica ispod naziva na Shop stranici.',
	) );
} );
add_action( 'woocommerce_admin_process_product_object', function ( $product ) {
	// phpcs:ignore WordPress.Security.NonceVerification
	if ( isset( $_POST['_rmg_card_text'] ) ) {
		$product->update_meta_data( '_rmg_card_text', sanitize_text_field( wp_unslash( $_POST['_rmg_card_text'] ) ) );
	}
} );
