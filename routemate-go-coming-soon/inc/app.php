<?php
/**
 * /app/ (QR kod i linkovi za aplikaciju): telefon ide pravo u prodavnicu,
 * računar dobija stranicu sa oba linka. Radi i dok je sajt "coming soon".
 */
defined( 'ABSPATH' ) || exit;

define( 'RMG_APP_IOS', 'https://apps.apple.com/us/app/routemate-go/id6760760393' );
define( 'RMG_APP_ANDROID', 'https://play.google.com/store/apps/details?id=routemate.go' );

/* Prioritet 0: pre coming soon preusmeravanja. */
add_action( 'template_redirect', function () {
	if ( ! is_page( 'app' ) ) {
		return;
	}
	nocache_headers();
	defined( 'DONOTCACHEPAGE' ) || define( 'DONOTCACHEPAGE', true );
	header( 'Vary: User-Agent', false );
	header( 'X-Robots-Tag: noindex, follow' );

	$agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
	$store = preg_match( '/iPhone|iPad|iPod/i', $agent ) ? RMG_APP_IOS : ( preg_match( '/Android/i', $agent ) ? RMG_APP_ANDROID : '' );
	if ( $store ) {
		// phpcs:ignore WordPress.Security.SafeRedirect -- fiksne adrese prodavnica.
		wp_redirect( $store, 302 );
		exit;
	}
}, 0 );

add_filter( 'rmg_coming_soon_redirect', function ( $on ) {
	return $on && ! is_page( 'app' );
} );

add_filter( 'page_template_hierarchy', function ( $templates ) {
	return is_page( 'app' ) ? array( 'app-live.html' ) : $templates;
} );

add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $ids ) {
	$page = get_page_by_path( 'app' );
	if ( $page ) {
		$ids[] = $page->ID;
	}
	return $ids;
} );

add_shortcode( 'rmg_get_app', function () {
	ob_start();
	?>
<div class="rm-buy rm-buy--center">
	<div class="rm-center">
		<div><h1>Get the RouteMate GO app</h1><p>Open this page on your phone, or choose your store below.</p></div>
		<a class="rm-pill" href="<?php echo esc_url( RMG_APP_IOS ); ?>">Download on the App Store</a>
		<a class="rm-pill" href="<?php echo esc_url( RMG_APP_ANDROID ); ?>">Get it on Google Play</a>
	</div>
</div>
	<?php
	return ob_get_clean();
} );
