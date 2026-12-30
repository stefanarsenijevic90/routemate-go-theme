<?php
/**
 * Shop: header, footer, product page. Coming Soon (front page) ovaj fajl ne dira.
 *
 * Linkovi koji se podešavaju filterima:
 *   rmg_facebook_url, rmg_instagram_url, rmg_fleet_url, rmg_newsletter_action
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support( 'wc-product-gallery-lightbox' );
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( rmg_is_coming_soon() ) {
		return; // Coming Soon ostaje kakva je.
	}
	wp_enqueue_style( 'rmg-tokens', get_theme_file_uri( 'assets/css/tokens.css' ), array(), RMG_VER );
	wp_enqueue_style( 'rmg-shop', get_theme_file_uri( 'assets/css/shop.css' ), array( 'rmg-tokens' ), RMG_VER );
	wp_enqueue_script( 'rmg-shop', get_theme_file_uri( 'assets/js/shop.js' ), array( 'jquery' ), RMG_VER, true );
	wp_enqueue_style( 'rmg-header', get_theme_file_uri( 'assets/css/header.css' ), array( 'rmg-shop' ), RMG_VER );
	wp_enqueue_style( 'rmg-footer', get_theme_file_uri( 'assets/css/footer.css' ), array( 'rmg-shop' ), RMG_VER );
	wp_enqueue_script( 'rmg-header', get_theme_file_uri( 'assets/js/header.js' ), array(), RMG_VER, true );
}, 20 );

function rmg_img( $file, $alt = '', $class = '' ) {
	printf( '<img src="%s" alt="%s" class="%s">', esc_url( get_theme_file_uri( 'assets/img/' . $file ) ), esc_attr( $alt ), esc_attr( $class ) );
}

/* Ikonice inline da hover boja iz Figme (currentColor) radi. */
function rmg_icon( $file ) {
	$svg = file_get_contents( get_theme_file_path( 'assets/img/ui/' . $file . '.svg' ) ); // phpcs:ignore
	echo str_replace( array( '#111111', '<svg ' ), array( 'currentColor', '<svg aria-hidden="true" ' ), (string) $svg ); // phpcs:ignore
}

function rmg_wc_url( $page ) {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( $page ) : home_url( '/' );
}

function rmg_category_url( $slug ) {
	$link = taxonomy_exists( 'product_cat' ) ? get_term_link( $slug, 'product_cat' ) : null;
	return ( $link && ! is_wp_error( $link ) ) ? $link : rmg_wc_url( 'shop' );
}

function rmg_cart_count() {
	$n = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	return '<span class="badge rm-count"' . ( $n ? '' : ' hidden' ) . '>' . (int) $n . '</span>';
}

add_filter( 'woocommerce_add_to_cart_fragments', function ( $f ) {
	$f['span.rm-count'] = rmg_cart_count();
	return $f;
} );

/* Ikonice iz dizajnerovog fajla (home.js). */
function rmg_ic( $key ) {
	$paths = array(
		'user'  => 'M4.5 21v-1.5a7.5 7.5 0 0 1 15 0V21 M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0',
		'cart'  => 'M2 3h2l2.4 12h12.8L22 6H5M6.4 15Q4 15 4 17Q4 18.6 6.5 18.6H19M10.1 20.1a1.5 1.5 0 1 1-3 0 1.5 1.5 0 1 1 3 0 M19.9 20.1a1.5 1.5 0 1 1-3 0 1.5 1.5 0 1 1 3 0',
		'menu'  => 'M3 5h18M3 12h18M3 19h18',
		'close' => 'M5 5l14 14M19 5L5 19',
		'next'  => 'M9.5 5l7 7-7 7',
		'arrow' => 'M4 12h16m-7-7 7 7-7 7',
	);
	return '<svg viewBox="0 0 24 24" class="icon" aria-hidden="true"><path d="' . $paths[ $key ] . '"/></svg>';
}

/* Dok je početna Coming Soon, "Home" i logo vode na /home/ (ako je objavljena). */
function rmg_home_url() {
	$page = get_page_by_path( 'home' );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : home_url( '/' );
}

/* ---------- Product page ---------- */
add_action( 'wp', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
	$p = wc_get_product( get_queried_object_id() );
	if ( $p && $p->is_type( 'variable' ) ) {
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	}
} );

add_filter( 'woocommerce_single_product_carousel_options', function ( $o ) {
	$o['directionNav']  = true;
	$o['animationLoop'] = true;
	return $o;
} );

/* Naslov izbora paketa kao u Figmi. */
add_filter( 'woocommerce_attribute_label', function ( $label, $name ) {
	return ( 'pa_starter-package' === $name && ! is_admin() && function_exists( 'is_product' ) && is_product() ) ? 'Choose your starter package' : $label;
}, 10, 2 );

/* Thumbnail ne sme da se iseče na 100x100 (mutno i odsečeno). */
add_filter( 'woocommerce_gallery_thumbnail_size', function () {
	return 'medium';
} );

/* "What's included" */
add_action( 'woocommerce_before_single_variation', function () {
	echo '<div class="rm-included"><strong>What’s included</strong><ul>';
	foreach ( array( 'GPS tracker', 'SIM card', 'Subscription', 'Mobile app' ) as $item ) {
		$data = 'Subscription' === $item ? ' data-plan-only' : '';
		echo '<li' . $data . '>' . esc_html( $item ) . '</li>'; // phpcs:ignore
	}
	echo '</ul></div>';
} );

/* Cena po paketu: Woo je krije kad samo jedna varijacija ima cenu. */
add_filter( 'woocommerce_show_variation_price', '__return_true' );

add_filter( 'woocommerce_available_variation', function ( $data, $product, $variation ) {
	$regular = (float) $variation->get_regular_price();
	$price   = (float) $variation->get_price();
	if ( $regular > $price && $price > 0 ) {
		$data['price_html'] .= '<span class="rm-save">Save ' . round( 100 - $price / $regular * 100 ) . '%</span>';
	}
	$package = $variation->get_attribute( 'pa_starter-package' );
	if ( $package ) {
		$note = preg_match( '/(\d+)\s*months/i', $package, $m ) ? "Device + {$m[1]} months of service" : $package;
		$data['price_html'] .= '<small class="rm-note">' . esc_html( $note ) . '</small>';
	}
	return $data;
}, 10, 3 );

/* Buy now */
add_action( 'woocommerce_after_add_to_cart_button', function () {
	global $product;
	if ( $product && $product->is_type( 'variable' ) ) {
		echo '<button type="submit" name="rmg_buy_now" value="1" class="rm-buynow">Buy now</button>';
	}
} );

add_filter( 'woocommerce_add_to_cart_redirect', function ( $url ) {
	// phpcs:ignore WordPress.Security.NonceVerification
	return isset( $_REQUEST['rmg_buy_now'] ) ? wc_get_checkout_url() : $url;
} );

/* "How it works" = duži opis proizvoda (writer ga menja u proizvodu). */
add_action( 'woocommerce_after_single_product_summary', function () {
	global $product;
	if ( ! $product || ! $product->get_description() ) {
		return;
	}
	echo '<section class="rm-how"><div class="rm-how__text"><h2>How it works</h2>' . wp_kses_post( wpautop( $product->get_description() ) ) . '</div></section>';
}, 10 );
