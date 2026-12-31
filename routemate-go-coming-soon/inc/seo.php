<?php
/**
 * Sitne ispravke za Yoast.
 */
defined( 'ABSPATH' ) || exit;

/* Početna je "/". Yoast pamti stari permalink /home/ (iz vremena kad je početna bila Coming Soon). */
function rmg_seo_is_home() {
	return rmg_is_live() && is_front_page();
}

add_filter( 'wpseo_frontend_presentation', function ( $presentation ) {
	if ( rmg_seo_is_home() && isset( $presentation->model ) ) {
		$presentation->model->permalink = home_url( '/' ); // canonical, og:url i schema kreću odavde.
	}
	return $presentation;
} );

foreach ( array( 'wpseo_canonical', 'wpseo_opengraph_url' ) as $rmg_filter ) {
	add_filter( $rmg_filter, function ( $url ) {
		return rmg_seo_is_home() ? home_url( '/' ) : $url;
	} );
}

/* Korpa, checkout i nalog su noindex, pa ne idu ni u sitemap. */
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $ids ) {
	if ( function_exists( 'wc_get_page_id' ) ) {
		foreach ( array( 'cart', 'checkout', 'myaccount' ) as $page ) {
			$ids[] = wc_get_page_id( $page );
		}
	}
	return array_values( array_filter( array_map( 'intval', (array) $ids ), function ( $id ) {
		return $id > 0;
	} ) );
} );
