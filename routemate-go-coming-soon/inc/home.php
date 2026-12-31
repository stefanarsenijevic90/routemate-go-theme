<?php
/**
 * Homepage (dizajnerov fajl RouteMate-GO-Home). Za sada na /home/; Coming Soon ostaje početna.
 * Tekst i slike su obični blokovi u zaključanom patternu; kontrole i animacije dodaje home.js.
 */
defined( 'ABSPATH' ) || exit;

const RMG_HOME_REV = '2';

/* Polja iz blokova: blok sa klasom f-<ključ> daje tekst ili sliku; ako ga nema, ostaje tekst iz dizajna. */
function rmg_home_collect( $blocks, &$found ) {
	foreach ( $blocks as $block ) {
		if ( ! empty( $block['attrs']['className'] ) && preg_match( '/(?:^|\s)f-([\w-]+)/', $block['attrs']['className'], $m ) ) {
			$html = trim( $block['innerHTML'] );
			if ( 'core/image' === $block['blockName'] ) {
				$tag = new WP_HTML_Tag_Processor( $html );
				if ( $tag->next_tag( 'img' ) ) {
					$found[ $m[1] ] = array( (string) $tag->get_attribute( 'src' ), (string) $tag->get_attribute( 'alt' ) );
				}
			} else {
				$found[ $m[1] ] = preg_replace( '#^<(p|h[1-6])\b[^>]*>(.*)</\1>$#s', '$2', $html );
			}
		}
		rmg_home_collect( $block['innerBlocks'], $found );
	}
}

/* Podaci za prozor proizvoda (v250): 6-mesečni paket iz iste varijacije koja ide u korpu. */
function rmg_home_quick( $slug ) {
	$desc    = array(
		'vehicles' => 'Track your vehicle in real time and get an alert when it leaves a zone you set. A strong magnet keeps the tracker in place, with no wiring required.',
		'kids'     => 'See your child’s location in the app and get alerts when they arrive at school or come home.',
		'pets'     => 'Follow your pet’s location in real time and get an alert if they leave a zone you set.',
	);
	$out     = array( 'desc' => $desc[ $slug ], 'plan' => null );
	$names   = array( 'vehicles' => 'vehicle-gps-tracker', 'kids' => 'kids-gps-tracker', 'pets' => 'pet-gps-tracker' );
	$post    = get_page_by_path( $names[ $slug ], OBJECT, 'product' );
	$product = $post && 'publish' === $post->post_status && function_exists( 'wc_get_product' ) ? wc_get_product( $post->ID ) : null;
	$plans   = $product && function_exists( 'rmg_product_plans' ) ? rmg_product_plans( $product ) : array();
	if ( isset( $plans[6] ) ) {
		$out['plan'] = array(
			'product'   => $product->get_id(),
			'variation' => $plans[6]['id'],
			'value'     => $plans[6]['value'],
			'price'     => '$' . number_format( $plans[6]['price'], 2, '.', ',' ),
		);
	}
	return $out;
}

/* Cela stranica se ispisuje dizajnerovim HTML-om (inc/home-view.php). */
function rmg_home_render( $found ) {
	$fields = require get_theme_file_path( 'inc/home-fields.php' );
	$t      = static function ( $key ) use ( $found, $fields ) {
		return wp_kses_post( isset( $found[ $key ] ) ? $found[ $key ] : $fields[ $key ] );
	};
	// Slike zamenjene u v252: sačuvani blokovi još pamte staro ime. Ako je urednik stavio svoju sliku, ostaje njegova.
	$replaced = array(
		'stage-kids'    => 'rmg-home-stage-kids.webp',
		'story-2-image' => 'rmg-story-pets-run.webp',
		'case-1-image'  => 'rmg-solutions-vehicles-driveway.webp',
	);
	$pic    = static function ( $key ) use ( $found, $fields, $replaced ) {
		$old = isset( $replaced[ $key ] ) && ! empty( $found[ $key ][0] ) && wp_basename( strtok( $found[ $key ][0], '?' ) ) === $replaced[ $key ];
		if ( ! $old && ! empty( $found[ $key ][0] ) ) {
			return rmg_block_img( $found[ $key ][0], $found[ $key ][1] );
		}
		return rmg_media( $fields[ $key ][0], $fields[ $key ][1] );
	};
	$src = static function ( $key ) use ( $pic ) {
		return $pic( $key )[0];
	};
	$alt = static function ( $key ) use ( $pic ) {
		return $pic( $key )[1];
	};
	$h1  = static function ( $title ) {
		$lines = preg_split( '#<br\s*/?>#', $title );
		return '<span>' . implode( '</span> <span>', $lines ) . '</span>';
	};
	$app     = get_theme_file_uri( 'assets/img/app' );
	$shop    = rmg_wc_url( 'shop' );
	$fleet   = apply_filters( 'rmg_fleet_url', 'https://routemate.us/' );
	$poster  = rmg_media( 'rmg-video-fleet-poster.webp' )[0];
	$video   = rmg_media( 'rmg-video-fleet.mp4' )[0];
	$video_m = rmg_media( 'rmg-video-fleet-mobile.mp4' )[0];
	ob_start();
	include get_theme_file_path( 'inc/home-view.php' );
	$html = ob_get_clean();
	// Apostrofi ostaju kao u dizajnu (bez WordPress pretvaranja u tipografske).
	$html = preg_replace_callback( '/>[^<]+</', static function ( $m ) {
		return str_replace( "'", '&#39;', $m[0] );
	}, $html );

	$products = array();
	foreach ( array( 'vehicles', 'kids', 'pets' ) as $slug ) {
		$products[] = array(
			'slug'   => $slug,
			'title'  => wp_strip_all_tags( $t( "name-$slug" ) ),
			'hero'   => $src( "hero-$slug" ),
			'stage'  => $src( "stage-$slug" ),
			'device' => $src( "device-$slug" ),
			'heroAlt'  => $alt( "hero-$slug" ),
			'stageAlt' => $alt( "stage-$slug" ),
			'url'    => rmg_product_url( $slug ),
		) + rmg_home_quick( $slug );
	}
	$data = array( 'app' => $app, 'data' => $products );
	return $html . '<script type="application/json" id="rmg-home-data">' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
}

add_filter( 'render_block', function ( $content, $block ) {
	if ( 'core/group' !== $block['blockName'] || is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $content;
	}
	if ( empty( $block['attrs']['className'] ) || ! in_array( 'rmh-home', explode( ' ', $block['attrs']['className'] ), true ) ) {
		return $content;
	}
	$found = array();
	rmg_home_collect( $block['innerBlocks'], $found );
	return rmg_home_render( $found );
}, 10, 2 );

function rmg_is_home_post( $post ) {
	return $post instanceof WP_Post && 'page' === $post->post_type && 'home' === $post->post_name;
}

add_action( 'wp_enqueue_scripts', function () {
	if ( rmg_is_coming_soon() || ! is_page( 'home' ) ) {
		return;
	}
	wp_enqueue_style( 'rmg-home', get_theme_file_uri( 'assets/css/home.css' ), array( 'rmg-header' ), RMG_VER );
	wp_enqueue_script( 'rmg-home', get_theme_file_uri( 'assets/js/home.js' ), array(), RMG_VER, true );
}, 30 );

/* Dok je stranica u izradi, pretraživači je ne indeksiraju. */
add_filter( 'wp_robots', function ( $robots ) {
	if ( is_page( 'home' ) && ! rmg_is_live() ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
} );

function rmg_create_home_page() {
	$page = get_page_by_path( 'home' );
	// Stranicu diramo samo ako je nema ili ima stari (v56) raspored; stara verzija ostaje u Revizijama.
	if ( $page && false !== strpos( $page->post_content, 'rmh-home' ) ) {
		return;
	}
	ob_start();
	include get_theme_file_path( 'patterns/home.php' );
	$content = wp_slash( trim( ob_get_clean() ) );
	if ( $page ) {
		wp_save_post_revision( $page->ID );
		wp_update_post( array( 'ID' => $page->ID, 'post_content' => $content ) );
		return;
	}
	wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Home',
		'post_name'    => 'home',
		'post_content' => $content,
	) );
}

/* Ažuriranje sadržaja posle nove verzije teme: na prvoj poseti, ne čeka da neko otvori wp-admin. */
add_action( 'init', function () {
	// phpcs:ignore WordPress.Security.NonceVerification
	$forced = isset( $_GET['rm_create_pages'] ) && current_user_can( 'edit_theme_options' );
	if ( get_option( 'rmg_home_rev' ) === RMG_HOME_REV && ! $forced ) {
		return;
	}
	update_option( 'rmg_home_rev', RMG_HOME_REV );
	// Sadržaj je iz same teme, pa ga filter za posetioce ne sme menjati.
	kses_remove_filters();
	rmg_create_home_page();
	kses_init();
}, 20 );

/* Editor: isti stilovi kao na sajtu + header i footer iz šablona. */
add_filter( 'block_editor_settings_all', function ( $settings, $context ) {
	if ( empty( $context->post ) || ! rmg_is_home_post( $context->post ) ) {
		return $settings;
	}
	foreach ( array( 'tokens', 'shop', 'header', 'home', 'home-editor' ) as $file ) {
		$settings['styles'][] = array(
			'css'     => file_get_contents( get_theme_file_path( "assets/css/$file.css" ) ), // phpcs:ignore
			'baseURL' => get_theme_file_uri( "assets/css/$file.css" ),
		);
	}
	$settings['defaultRenderingMode'] = 'template-locked';
	return $settings;
}, 20, 2 );

add_action( 'enqueue_block_editor_assets', function () {
	if ( ! rmg_is_home_post( get_post() ) ) {
		return;
	}
	wp_enqueue_script( 'rmg-editor-contact', get_theme_file_uri( 'assets/js/editor-contact.js' ), array( 'wp-hooks', 'wp-element', 'wp-compose', 'wp-block-editor' ), RMG_VER, true );
	wp_localize_script( 'rmg-editor-contact', 'rmgEditor', array( 'form' => '', 'phone' => '' ) );
} );
