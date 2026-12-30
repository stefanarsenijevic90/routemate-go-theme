<?php
/**
 * Header i footer po dizajnerovom fajlu (RouteMate-GO v216).
 */
defined( 'ABSPATH' ) || exit;

function rmg_svg( $path, $extra = '' ) {
	return '<svg viewBox="0 0 24 24" class="icon" aria-hidden="true"' . $extra . '><path d="' . $path . '"/></svg>';
}

function rmg_product_url( $key ) {
	$slugs = array( 'vehicles' => 'vehicle-gps-tracker', 'kids' => 'kids-gps-tracker', 'pets' => 'pet-gps-tracker' );
	$p     = get_page_by_path( $slugs[ $key ], OBJECT, 'product' );
	return ( $p && 'publish' === $p->post_status ) ? get_permalink( $p ) : rmg_category_url( $key );
}

function rmg_menu_cards( $mobile ) {
	$cards = array(
		'vehicles' => array( 'Vehicles', 'See where your car is and get alerts if it moves unexpectedly.' ),
		'kids'     => array( 'Kids', 'Get alerts when your child arrives at school or comes home.' ),
		'pets'     => array( 'Pets', 'Get an alert if your pet leaves the yard and see where they go.' ),
	);
	$i = 0;
	foreach ( $cards as $slug => $c ) {
		$img = ( $mobile && 'kids' === $slug ) ? 'kids-mobile' : $slug;
		echo '<a class="tracker" data-index="' . (int) $i++ . '" href="' . esc_url( rmg_product_url( $slug ) ) . '"><img alt="" loading="lazy" src="' . esc_url( get_theme_file_uri( "assets/img/menu/$img.webp" ) ) . '?v=216">'
			. '<span class="tracker-copy"><span class="tracker-title">GPS for ' . esc_html( $c[0] ) . rmg_svg( 'M4 12h16m-7-7 7 7-7 7' ) . '</span>' // phpcs:ignore
			. '<span class="tracker-description">' . esc_html( $c[1] ) . '</span></span></a>';
	}
}

/* U editoru header i footer stižu preko REST-a, pa se stranica prepoznaje po adresi editora. */
function rmg_is_view( $slug ) {
	if ( is_page( $slug ) ) {
		return true;
	}
	if ( ! defined( 'REST_REQUEST' ) || ! REST_REQUEST || empty( $_SERVER['HTTP_REFERER'] ) ) {
		return false;
	}
	parse_str( (string) wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ), PHP_URL_QUERY ), $query );
	$post = empty( $query['post'] ) ? null : get_post( (int) $query['post'] );
	return $post && $slug === $post->post_name;
}

function rmg_render_header( $dark = false ) {
	$is_contact = rmg_is_view( 'contact' );
	$is_home    = is_page( 'home' ) || ( ! $is_contact && defined( 'REST_REQUEST' ) && REST_REQUEST );
	$is_shop    = function_exists( 'is_woocommerce' ) && is_woocommerce();
	$shop       = rmg_wc_url( 'shop' );
	$links      = function ( $id, $mobile ) use ( $is_home, $is_contact, $is_shop, $shop ) {
		echo '<a href="' . esc_url( rmg_home_url() ) . '"' . ( $is_home ? ' aria-current="page"' : '' ) . '>Home</a>';
		echo '<button type="button" class="catalog-toggle" aria-expanded="false" aria-controls="' . esc_attr( $id ) . '" data-href="' . esc_url( $shop ) . '"' . ( $is_shop ? ' aria-current="page"' : '' ) . '>Products' . rmg_svg( 'M9.5 5l7 7-7 7' ) . '</button>'; // phpcs:ignore
		echo '<div class="catalog" id="' . esc_attr( $id ) . '" inert><div class="catalog-grid">';
		rmg_menu_cards( $mobile );
		echo '</div></div>';
		echo '<a href="' . esc_url( home_url( '/contact/' ) ) . '"' . ( $is_contact ? ' aria-current="page"' : '' ) . '>Contact</a>';
	};
	?>
<div class="rm-hd flat nav-right" data-theme="<?php echo ( $dark || $is_home ) ? 'OnDark' : 'OnLight'; ?>">
	<div class="nav wrap">
		<a class="logo" aria-label="RouteMate GO home" href="<?php echo esc_url( rmg_home_url() ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home/routemate-go.svg' ) ); ?>" alt="" width="209" height="36"></a>
		<div class="right">
			<nav class="links" aria-label="Main"><?php $links( 'nav-products', false ); ?></nav>
			<div class="actions">
				<a class="round" aria-label="Account"<?php echo ( function_exists( 'is_account_page' ) && is_account_page() ) ? ' aria-current="page"' : ''; ?> href="<?php echo esc_url( rmg_wc_url( 'myaccount' ) ); ?>"><?php echo rmg_svg( 'M4.5 21v-1.5a7.5 7.5 0 0 1 15 0V21 M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0' ); // phpcs:ignore ?></a>
				<a class="round" aria-label="Cart" href="<?php echo esc_url( rmg_wc_url( 'cart' ) ); ?>"><?php echo rmg_svg( 'M2 3h2l2.4 12h12.8L22 6H5M6.4 15Q4 15 4 17Q4 18.6 6.5 18.6H19M10.1 20.1a1.5 1.5 0 1 1-3 0 1.5 1.5 0 1 1 3 0 M19.9 20.1a1.5 1.5 0 1 1-3 0 1.5 1.5 0 1 1 3 0' ) . rmg_cart_count(); // phpcs:ignore ?></a>
				<button type="button" class="round burger" aria-expanded="false" aria-label="Open menu" aria-controls="mobilemenu"><?php echo rmg_svg( 'M3 5h18M3 12h18M3 19h18' ); // phpcs:ignore ?></button>
			</div>
		</div>
	</div>
	<nav class="mobilemenu" id="mobilemenu" aria-label="Mobile" hidden><?php $links( 'mobile-products', true ); ?></nav>
</div>
	<?php
}

function rmg_render_footer( $light = false ) {
	$img     = function ( $path ) {
		return esc_url( get_theme_file_uri( "assets/img/$path" ) );
	};
	$action  = apply_filters( 'rmg_newsletter_action', '' );
	$socials = array(
		'Facebook'  => array( apply_filters( 'rmg_facebook_url', '' ), '<svg viewBox="0 0 32 32" aria-hidden="true"><circle cx="16" cy="16" r="12.5" fill="white"/><path fill="#111" d="M14 29V18h-3v-3.7h3v-2c0-3.4 1.7-5.2 5-5.2h2.5v3.7h-1.8c-1.3 0-1.7.6-1.7 1.8v1.7h3.4L21 18h-3v11"/></svg>' ),
		'Instagram' => array( apply_filters( 'rmg_instagram_url', '' ), '<svg viewBox="0 0 32 32" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.3"><rect x="4.5" y="4.5" width="23" height="23" rx="6.5"/><circle cx="16" cy="16" r="5.5"/><circle cx="23" cy="9" r="1.2" fill="currentColor" stroke="none"/></svg>' ),
	);
	$links   = function ( $list ) {
		foreach ( $list as $label => $url ) {
			$extra = 'Plans' === $label ? ' data-plans aria-haspopup="dialog"' : '';
			echo '<a href="' . esc_url( $url ) . '"' . $extra . '>' . esc_html( $label ) . '</a>'; // phpcs:ignore
		}
	};
	?>
<div class="rm-ft">
	<dialog class="rm-plans" aria-labelledby="rm-plans-title">
		<button type="button" class="rm-plans__close" aria-label="Close"><?php echo rmg_svg( 'M5 5l14 14M19 5L5 19' ); // phpcs:ignore ?></button>
		<div class="rm-plans__body">
			<h2 id="rm-plans-title">Plans</h2>
			<p>Your purchase includes the GPS tracker, SIM card, subscription, and mobile app.</p>
			<a class="rm-plans__cta" href="<?php echo esc_url( rmg_wc_url( 'shop' ) ); ?>">Choose your tracker</a>
		</div>
	</dialog>
	<div class="footer-inner">
		<div class="footer-nav">
			<div class="brand-info">
				<a href="<?php echo esc_url( rmg_home_url() ); ?>"><img width="209" height="36" alt="RouteMate GO" src="<?php echo $img( 'home/routemate-go.svg' ); // phpcs:ignore ?>"></a>
				<p>GPS tracking for vehicles, kids, pets, and fleets.</p>
				<div class="social">
					<?php foreach ( $socials as $name => $s ) : ?>
						<a href="<?php echo esc_url( $s[0] ? $s[0] : '#' ); ?>" aria-label="<?php echo esc_attr( $name ); ?>"><?php echo $s[1]; // phpcs:ignore ?></a>
					<?php endforeach; ?>
				</div>
			</div>
			<nav class="footer-links" aria-label="Footer">
				<div><h3>Products</h3><?php $links( array( 'Vehicles' => rmg_product_url( 'vehicles' ), 'Kids' => rmg_product_url( 'kids' ), 'Pets' => rmg_product_url( 'pets' ), 'Plans' => rmg_wc_url( 'shop' ) ) ); ?></div>
				<div><h3>Business</h3><?php $links( array( 'Fleet tracking' => rmg_home_url() . '#fleet' ) ); ?></div>
				<div><h3>RouteMate GO</h3><?php $links( array( 'Home' => rmg_home_url(), 'Contact' => home_url( '/contact/' ), 'Support' => home_url( '/contact/#support' ) ) ); ?></div>
			</nav>
		</div>
		<div class="newsletter">
			<div><h3>Newsletter</h3><p><?php echo rmg_is_view( 'contact' ) ? 'Get product updates and exclusive offers.' : 'Get product updates and RouteMate GO news.'; ?></p></div>
			<form class="signup" aria-label="Newsletter" method="post" action="<?php echo esc_url( $action ); ?>"<?php echo $action ? '' : ' onsubmit="return false"'; ?>>
				<?php echo rmg_svg( 'M5 5h14q2 0 2 2v10q0 2-2 2H5q-2 0-2-2V7q0-2 2-2Zm-2 2 9 6 9-6' ); // phpcs:ignore ?>
				<input type="email" name="email" placeholder="Email address" aria-label="Email address" required autocomplete="email">
				<button type="submit" class="round" aria-label="Subscribe"><?php echo rmg_svg( 'M6 12h12m-6-6 6 6-6 6' ); // phpcs:ignore ?></button>
				<output role="status"></output>
			</form>
		</div>
		<?php
		/* Red sa pravilima (dizajn v243): link se vidi tek kad je stranica objavljena. */
		$store = array_filter( array(
			'Shipping Policy'    => rmg_page_url( 'shipping-policy' ),
			'Return Policy'      => rmg_page_url( 'return-policy' ),
			'Warranty'           => rmg_page_url( 'warranty' ),
			'Subscription Terms' => rmg_page_url( 'subscription-terms' ),
		) );
		if ( $store ) :
			?>
		<nav class="store-policies" aria-label="Store policies"><?php $links( $store ); ?></nav>
		<?php endif; ?>
		<div class="footer-end">
			<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> RouteMate GO. All rights reserved.</p>
			<div class="payments" role="group" aria-label="Payment methods">
				<?php foreach ( array( 'apple-pay' => 'Apple Pay', 'google-pay' => 'Google Pay', 'mastercard' => 'Mastercard', 'visa' => 'Visa', 'american-express' => 'American Express', 'discover' => 'Discover' ) as $k => $v ) : ?>
					<img width="36" height="24" src="<?php echo $img( "payments/$k.svg" ); // phpcs:ignore ?>" alt="<?php echo esc_attr( $v ); ?>">
				<?php endforeach; ?>
			</div>
			<div class="policies">
				<?php if ( rmg_page_url( 'terms-of-use' ) ) : ?><a href="<?php echo esc_url( rmg_page_url( 'terms-of-use' ) ); ?>">Terms of Use</a><?php endif; ?>
				<a href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>
			</div>
		</div>
	</div>
</div>
	<?php
}
