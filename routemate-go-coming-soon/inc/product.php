<?php
/**
 * Stranice proizvoda po dizajnerovom fajlu (v216): vehicle, kids i pet tracker.
 * Tekst je u HTML-u (inc/product-view.php), galeriju i animacije dodaje product.js,
 * cene i paketi dolaze iz WooCommerce varijacija.
 */
defined( 'ABSPATH' ) || exit;

/* 0 vehicles, 1 kids, 2 pets; null = nije jedan od ova tri proizvoda. */
function rmg_product_index( $post = null ) {
	$post  = get_post( $post );
	$slugs = array( 'vehicle-gps-tracker' => 0, 'kids-gps-tracker' => 1, 'pet-gps-tracker' => 2 );
	return ( $post && 'product' === $post->post_type && isset( $slugs[ $post->post_name ] ) ) ? $slugs[ $post->post_name ] : null;
}

function rmg_product_plans( $product ) {
	$plans = array();
	if ( ! $product || ! $product->is_type( 'variable' ) ) {
		return $plans;
	}
	foreach ( $product->get_children() as $vid ) {
		$v = wc_get_product( $vid );
		if ( ! $v || 'publish' !== $v->get_status() || ! $v->is_purchasable() || ! $v->is_in_stock() ) {
			continue;
		}
		$value  = (string) ( $v->get_attributes()['pa_starter-package'] ?? '' );
		$months = preg_match( '/(\d+)[- ]months/i', $value, $m ) ? (int) $m[1] : 0;
		$price  = (float) wc_get_price_to_display( $v );
		$plans[ $months ] = array(
			'id'      => $vid,
			'value'   => $value,
			'price'   => $price,
			'regular' => max( $price, (float) $v->get_regular_price() ),
		);
	}
	ksort( $plans );
	return $plans;
}

function rmg_product_media( $i ) {
	$slug   = array( 'vehicles', 'kids', 'pets' )[ $i ];
	$photos = array(
		array( 'rmg-solutions-vehicles-driveway.webp', 'rmg-story-vehicles-road.webp' ),
		array( 'rmg-solutions-kids-practice.webp', 'rmg-story-kids-school.webp' ),
		array( 'rmg-solutions-pets-garden.webp', 'rmg-story-pets-run.webp' ),
	)[ $i ];
	$url = static function ( $file ) {
		return rmg_media( $file )[0];
	};
	$alt = static function ( $file ) {
		return rmg_media( $file )[1];
	};
	return array(
		'alt'      => array(
			'device'   => $alt( "rmg-device-$slug.webp" ),
			'photos'   => array_map( $alt, $photos ),
			'water'    => $alt( 'rmg-pets-water.webp' ),
			'sos'      => $alt( 'rmg-kids-sos-button.webp' ),
			'backpack' => $alt( 'rmg-kids-backpack.webp' ),
		),
		'slug'     => $slug,
		'device'   => $url( "rmg-device-$slug.webp" ),
		'poster'   => $url( 1 === $i ? 'rmg-kids-video-poster.webp' : "rmg-home-hero-$slug.webp" ),
		'video'    => $url( "rmg-video-$slug.mp4" ),
		'photos'   => array_map( $url, $photos ),
		'water'    => $url( 'rmg-pets-water.webp' ),
		'sos'      => $url( 'rmg-kids-sos-button.webp' ),
		'backpack' => $url( 'rmg-kids-backpack.webp' ),
	);
}

function rmg_product_render() {
	$i       = rmg_product_index();
	$product = wc_get_product( get_the_ID() );
	$all     = json_decode( file_get_contents( get_theme_file_path( 'inc/product-data.json' ) ), true ); // phpcs:ignore
	list( $c, $images ) = rmg_content_for( $i );
	$icons   = $all['icons'];
	$plans   = rmg_product_plans( $product );
	// Google "Product" podaci, koje inače dodaje WooCommerce šablon koji ovde preskačemo.
	WC()->structured_data->generate_product_data( $product );
	$default = preg_match( '/(\d+)[- ]months/i', (string) $product->get_variation_default_attribute( 'pa_starter-package' ), $m ) ? (int) $m[1] : 6;
	if ( $plans && ! isset( $plans[ $default ] ) ) {
		$default = array_key_first( $plans );
	}
	$d  = rmg_product_media( $i );
	// Galerija se uređuje u WooCommerce-u: "Product image" je uređaj, "Product gallery" su ostale fotografije.
	$pic = static function ( $id ) {
		return array( (string) wp_get_attachment_image_url( $id, 'full' ), (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	};
	$main = $product->get_image_id() ? $pic( $product->get_image_id() ) : array( '', '' );
	if ( $main[0] ) {
		list( $d['device'], $d['alt']['device'] ) = $main;
	}
	// "Product gallery" su slike galerije, redom kao u WooCommerce-u.
	$names   = require get_theme_file_path( 'inc/gallery-alt.php' );
	$gallery = array();
	foreach ( $product->get_gallery_image_ids() as $id ) {
		$item = $pic( $id );
		if ( ! $item[0] ) {
			continue;
		}
		// WordPress dodaje -1, -2 ili -scaled; za alt iz dizajna to se zanemaruje.
		$key       = preg_replace( '/(-scaled|-\d)?\.\w+$/', '', wp_basename( $item[0] ) );
		$gallery[] = array(
			'src'   => $item[0],
			'thumb' => (string) wp_get_attachment_image_url( $id, 'medium' ),
			'alt'   => '' !== $item[1] ? $item[1] : ( $names[ $key ] ?? '' ),
		);
	}
	$d['gallery'] = $gallery;
	$d['poster']        = $images['poster'][0];
	foreach ( array( 'water', 'sos', 'backpack' ) as $key ) {
		if ( isset( $images[ $key ] ) ) {
			$d[ $key ]        = $images[ $key ][0];
			$d['alt'][ $key ] = $images[ $key ][1];
		}
	}
	$ic = static function ( $key ) use ( $icons ) {
		return '<svg viewBox="0 0 24 24" class="icon" aria-hidden="true"><path d="' . esc_attr( $icons[ $key ] ) . '"/></svg>';
	};
	ob_start();
	include get_theme_file_path( 'inc/product-view.php' );
	$data = array(
		'id'     => $i,
		'app'    => get_theme_file_uri( 'assets/img/app' ),
		'plans'  => (object) $plans,
		'months' => $default,
		'data'   => $d,
		'copy'   => $c,
	);
	return ob_get_clean() . '<script type="application/json" id="rmg-product-data">' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
}

/* Ceo sadržaj <main> menjamo našim, bez WooCommerce omotača. */
add_filter( 'pre_render_block', function ( $pre, $block ) {
	if ( 'core/group' !== $block['blockName'] || is_admin() || null === rmg_product_index( get_queried_object_id() ) ) {
		return $pre;
	}
	if ( false === strpos( $block['attrs']['className'] ?? '', 'rm-product' ) || post_password_required() ) {
		return $pre;
	}
	return '<main class="rmh rmp-main">' . rmg_product_render() . '</main>';
}, 10, 2 );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() || null === rmg_product_index( get_queried_object_id() ) ) {
		return;
	}
	wp_enqueue_style( 'rmg-home', get_theme_file_uri( 'assets/css/home.css' ), array( 'rmg-header' ), RMG_VER );
	wp_enqueue_style( 'rmg-product', get_theme_file_uri( 'assets/css/product.css' ), array( 'rmg-home' ), RMG_VER );
	wp_enqueue_script( 'rmg-product', get_theme_file_uri( 'assets/js/product.js' ), array(), RMG_VER, true );
}, 30 );

/* "Add to cart" vodi u korpu (kao u dizajnu); "Buy now" na checkout rešava shop.php. */
add_filter( 'woocommerce_add_to_cart_redirect', function ( $url ) {
	// phpcs:ignore WordPress.Security.NonceVerification
	return ( isset( $_REQUEST['rmg_go'] ) && 'cart' === $_REQUEST['rmg_go'] ) ? wc_get_cart_url() : ( isset( $_REQUEST['rmg_go'] ) ? wc_get_checkout_url() : $url );
}, 20 );
