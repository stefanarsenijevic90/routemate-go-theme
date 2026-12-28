<?php
/**
 * Tekst i slike stranica proizvoda: po jedan zaključani blok-sadržaj za svaki od tri proizvoda.
 * Cena, paketi i ime u korpi ostaju u WooCommerce proizvodu.
 */
defined( 'ABSPATH' ) || exit;

const RMG_CONTENT     = 'rmg_content';
const RMG_CONTENT_REV = '2';

function rmg_content_slugs() {
	return array( 'vehicle-gps-tracker', 'kids-gps-tracker', 'pet-gps-tracker' );
}

add_action( 'init', function () {
	register_post_type( RMG_CONTENT, array(
		'labels'              => array(
			'name'      => 'Product pages',
			'menu_name' => 'Product pages',
			'all_items' => 'All product pages',
			'edit_item' => 'Edit page content',
		),
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'menu_position'       => 21,
		'menu_icon'           => 'dashicons-align-full-width',
		'show_in_rest'        => true,
		'exclude_from_search' => true,
		'supports'            => array( 'title', 'editor', 'revisions' ),
		'capability_type'     => 'page',
		'map_meta_cap'        => true,
		'capabilities'        => array( 'create_posts' => 'do_not_allow', 'delete_posts' => 'do_not_allow', 'delete_published_posts' => 'do_not_allow' ),
	) );
} );

/* ---------- Podrazumevani tekst (iz dizajna) ---------- */
function rmg_content_defaults( $i ) {
	$all = json_decode( file_get_contents( get_theme_file_path( 'inc/product-data.json' ) ), true ); // phpcs:ignore
	$c   = $all['copy'][ $i ];
	$c['how_title']   = 'How it works';
	$c['steps']       = array(
		'Activate your tracker to start service.',
		array( 'Place the tracker in your vehicle.', 'Put the tracker in your child’s backpack.', 'Attach the tracker to your pet’s collar.' )[ $i ],
		array( 'Check the map to find your car.', 'Set a safe zone around school or home.', 'Check the map to see where they go.' )[ $i ],
	);
	$c['explorer']    = array( 'On the road', 'On the go', 'Out exploring' )[ $i ];
	$c['cases_title'] = array( 'Behind the wheel', 'Growing up', 'Life with pets' )[ $i ];
	return $c;
}

/* Slike koje urednik može da zameni: ključ => naziv fajla u Media Library. */
function rmg_content_images( $i ) {
	return array(
		array(
			'photo-0' => 'rmg-solutions-vehicles-driveway.webp',
			'photo-1' => 'rmg-story-vehicles-road.webp',
			'poster'  => 'rmg-home-hero-vehicles.webp',
			'case-0'  => 'rmg-vehicles-airport-traveler.webp',
			'case-1'  => 'rmg-vehicles-teen-drivers.webp',
		),
		array(
			'photo-0'  => 'rmg-solutions-kids-practice.webp',
			'photo-1'  => 'rmg-story-kids-school.webp',
			'poster'   => 'rmg-kids-video-poster.webp',
			'case-0'   => 'rmg-kids-walk-home.webp',
			'case-1'   => 'rmg-story-kids-school.webp',
			'sos'      => 'rmg-kids-sos-button.webp',
			'backpack' => 'rmg-kids-backpack.webp',
		),
		array(
			'photo-0' => 'rmg-solutions-pets-garden.webp',
			'photo-1' => 'rmg-story-pets-run.webp',
			'poster'  => 'rmg-home-hero-pets.webp',
			'case-0'  => 'rmg-solutions-pets-garden.webp',
			'case-1'  => 'rmg-pets-everyday.webp',
			'water'   => 'rmg-pets-water.webp',
		),
	)[ $i ];
}

/* ---------- Blokovi ---------- */
function rmg_block( $name, $attrs, $html ) {
	return "<!-- wp:$name" . ( $attrs ? ' ' . serialize_block_attributes( $attrs ) : '' ) . " -->\n$html\n<!-- /wp:$name -->\n";
}
function rmg_b_p( $key, $text ) {
	return rmg_block( 'paragraph', array( 'className' => "f-$key" ), '<p class="f-' . $key . '">' . esc_html( $text ) . '</p>' );
}
function rmg_b_h( $key, $text, $level ) {
	$attrs = array( 'className' => "f-$key" );
	if ( 2 !== $level ) {
		$attrs = array( 'level' => $level ) + $attrs;
	}
	return rmg_block( 'heading', $attrs, "<h$level class=\"wp-block-heading f-$key\">" . esc_html( $text ) . "</h$level>" );
}
function rmg_b_list( $key, $rows ) {
	$items = '';
	foreach ( $rows as $row ) {
		$items .= rmg_block( 'list-item', array(), '<li>' . esc_html( $row[0] . ': ' . $row[1] ) . '</li>' );
	}
	return rmg_block( 'list', array( 'className' => "f-$key" ), '<ul class="wp-block-list f-' . $key . '">' . rtrim( $items ) . '</ul>' );
}
function rmg_b_img( $key, $file ) {
	list( $url, $alt ) = rmg_media( $file );
	return rmg_block( 'image', array( 'className' => "f-$key" ), '<figure class="wp-block-image f-' . $key . '"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"/></figure>' );
}
function rmg_b_group( $name, $class, $inner, $extra = array() ) {
	$attrs = $extra + array( 'metadata' => array( 'name' => $name ), 'className' => $class, 'layout' => array( 'type' => 'default' ) );
	return rmg_block( 'group', $attrs, '<div class="wp-block-group ' . $class . '">' . rtrim( $inner ) . '</div>' );
}

function rmg_content_markup( $i ) {
	$c   = rmg_content_defaults( $i );
	$img = rmg_content_images( $i );
	$sec = static function ( $name, $slug, $inner ) {
		return rmg_b_group( $name, "rmpe rmpe--$slug", $inner );
	};
	$out  = $sec( 'Top', 'top', rmg_b_h( 'title', $c['title'], 1 ) . rmg_b_p( 'description', $c['description'] ) );
	$x    = rmg_b_h( 'how-title', $c['how_title'], 2 );
	foreach ( $c['steps'] as $n => $s ) {
		$x .= rmg_b_p( "step-$n", $s );
	}
	$out .= $sec( 'How it works', 'how', $x );
	$x    = '';
	foreach ( $c['highlights'] as $n => $s ) {
		$x .= rmg_b_p( "highlight-$n", $s );
	}
	$out .= $sec( 'Highlights', 'highlights', $x );
	$x    = rmg_b_h( 'explorer', $c['explorer'], 2 );
	foreach ( $c['features'] as $n => $f ) {
		$x .= rmg_b_group( 'Feature ' . ( $n + 1 ), 'rmpe-card', rmg_b_h( "feature-$n-title", $f[0], 3 ) . rmg_b_p( "feature-$n-text", $f[1] ) );
	}
	foreach ( array( 'sos', 'backpack', 'water' ) as $k ) {
		if ( isset( $img[ $k ] ) ) {
			$x .= rmg_b_img( $k, $img[ $k ] );
		}
	}
	$out .= $sec( 'Features', 'features', $x );
	$out .= $sec( 'Video cover', 'video', rmg_b_img( 'poster', $img['poster'] ) );
	$x    = rmg_b_h( 'cases-title', $c['cases_title'], 2 );
	foreach ( $c['cases'] as $n => $case ) {
		$y = rmg_b_img( "case-$n", $img[ "case-$n" ] ) . rmg_b_p( "case-$n-tag", $case[0] ) . rmg_b_h( "case-$n-title", $case[1], 3 )
			. rmg_b_p( "case-$n-text", $case[2] ) . rmg_b_p( "case-$n-more", $case[3] );
		foreach ( array_slice( $case, 4 ) as $k => $point ) {
			$y .= rmg_b_p( "case-$n-point-$k", $point );
		}
		$x .= rmg_b_group( 'Story ' . ( $n + 1 ), 'rmpe-card', $y );
	}
	$out .= $sec( 'Stories', 'cases', $x );
	$x    = '';
	foreach ( $c['specs'] as $n => $g ) {
		$x .= rmg_b_group( $g[0], 'rmpe-card', rmg_b_h( "spec-$n-title", $g[0], 3 ) . rmg_b_list( "spec-$n-rows", $g[1] ) );
	}
	$out .= $sec( 'Device specifications', 'specs', $x );
	$x    = '';
	foreach ( $c['faq'] as $n => $q ) {
		$x .= rmg_b_group( 'Question ' . ( $n + 1 ), 'rmpe-card', rmg_b_h( "faq-$n-q", $q[0], 3 ) . rmg_b_p( "faq-$n-a", $q[1] ) );
	}
	$out .= $sec( 'FAQ', 'faq', $x );
	return rmg_block(
		'group',
		array( 'templateLock' => 'contentOnly', 'lock' => array( 'move' => true, 'remove' => true ), 'className' => 'rmpe-root', 'layout' => array( 'type' => 'default' ) ),
		'<div class="wp-block-group rmpe-root">' . rtrim( $out ) . '</div>'
	);
}

/* ---------- Pravljenje sadržaja (samo ako ne postoji; postojeći se nikad ne prepisuje) ---------- */
function rmg_content_post( $slug ) {
	$found = get_posts( array( 'post_type' => RMG_CONTENT, 'name' => $slug, 'post_status' => 'publish', 'numberposts' => 1 ) );
	return $found ? $found[0] : null;
}

add_action( 'init', function () {
	if ( get_option( 'rmg_content_rev' ) === RMG_CONTENT_REV ) {
		return;
	}
	update_option( 'rmg_content_rev', RMG_CONTENT_REV );
	$titles = array( 'Vehicle GPS Tracker', 'Kids GPS Tracker', 'Pet GPS Tracker' );
	kses_remove_filters();
	foreach ( rmg_content_slugs() as $i => $slug ) {
		$old = rmg_content_post( $slug );
		// Rev 2: fotografije galerije se uređuju u samom proizvodu, pa sekcija ovde više ne postoji.
		if ( $old && false !== strpos( $old->post_content, '"name":"Gallery photos"' ) ) {
			$new = preg_replace( '#<!-- wp:group \{[^\n]*"name":"Gallery photos"[^\n]*-->.*?<!-- /wp:group -->\s*#s', '', $old->post_content );
			if ( $new ) {
				wp_update_post( array( 'ID' => $old->ID, 'post_content' => wp_slash( $new ) ) );
			}
		}
		if ( ! $old ) {
			wp_insert_post( array(
				'post_type'    => RMG_CONTENT,
				'post_status'  => 'publish',
				'post_title'   => $titles[ $i ] . ' page',
				'post_name'    => $slug,
				'post_content' => wp_slash( rmg_content_markup( $i ) ),
			) );
		}
	}
	kses_init();
}, 30 );

/* ---------- Čitanje ---------- */
function rmg_plain( $html ) {
	$html = preg_replace( '#<br\s*/?>#', ' ', (string) $html );
	return trim( html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
}

function rmg_content_collect( $blocks, &$found ) {
	foreach ( $blocks as $block ) {
		if ( ! empty( $block['attrs']['className'] ) && preg_match( '/(?:^|\s)f-([\w-]+)/', $block['attrs']['className'], $m ) ) {
			if ( 'core/image' === $block['blockName'] ) {
				$tag = new WP_HTML_Tag_Processor( $block['innerHTML'] );
				if ( $tag->next_tag( 'img' ) && $tag->get_attribute( 'src' ) ) {
					$found[ $m[1] ] = array( (string) $tag->get_attribute( 'src' ), (string) $tag->get_attribute( 'alt' ) );
				}
				continue;
			}
			if ( 'core/list' === $block['blockName'] ) {
				$found[ $m[1] ] = array();
				foreach ( $block['innerBlocks'] as $li ) {
					$parts = array_map( 'trim', explode( ':', rmg_plain( $li['innerHTML'] ), 2 ) );
					if ( '' !== $parts[0] ) {
						$found[ $m[1] ][] = array( $parts[0], $parts[1] ?? '' );
					}
				}
				continue;
			}
			$found[ $m[1] ] = rmg_plain( $block['innerHTML'] );
		}
		rmg_content_collect( $block['innerBlocks'], $found );
	}
}

/* array( tekstovi, slike[ključ] => array( url, alt ) ) */
function rmg_content_for( $i ) {
	$c     = rmg_content_defaults( $i );
	$found = array();
	$post  = rmg_content_post( rmg_content_slugs()[ $i ] );
	if ( $post ) {
		rmg_content_collect( parse_blocks( $post->post_content ), $found );
	}
	$get = static function ( &$value, $key ) use ( $found ) {
		if ( isset( $found[ $key ] ) ) {
			$value = $found[ $key ];
		}
	};
	$get( $c['title'], 'title' );
	$get( $c['description'], 'description' );
	$get( $c['how_title'], 'how-title' );
	$get( $c['explorer'], 'explorer' );
	$get( $c['cases_title'], 'cases-title' );
	foreach ( $c['steps'] as $n => $v ) {
		$get( $c['steps'][ $n ], "step-$n" );
	}
	foreach ( $c['highlights'] as $n => $v ) {
		$get( $c['highlights'][ $n ], "highlight-$n" );
	}
	foreach ( $c['features'] as $n => $v ) {
		$get( $c['features'][ $n ][0], "feature-$n-title" );
		$get( $c['features'][ $n ][1], "feature-$n-text" );
	}
	foreach ( $c['cases'] as $n => $case ) {
		foreach ( array( 'tag', 'title', 'text', 'more' ) as $k => $name ) {
			$get( $c['cases'][ $n ][ $k ], "case-$n-$name" );
		}
		foreach ( array_slice( $case, 4 ) as $k => $v ) {
			$get( $c['cases'][ $n ][ 4 + $k ], "case-$n-point-$k" );
		}
	}
	foreach ( $c['specs'] as $n => $v ) {
		$get( $c['specs'][ $n ][0], "spec-$n-title" );
		$get( $c['specs'][ $n ][1], "spec-$n-rows" );
	}
	foreach ( $c['faq'] as $n => $v ) {
		$get( $c['faq'][ $n ][0], "faq-$n-q" );
		$get( $c['faq'][ $n ][1], "faq-$n-a" );
	}
	$images = array();
	foreach ( rmg_content_images( $i ) as $key => $file ) {
		$images[ $key ] = empty( $found[ $key ] ) ? rmg_media( $file ) : rmg_block_img( $found[ $key ][0], $found[ $key ][1] );
	}
	return array( $c, $images );
}

/* ---------- wp-admin: dugme na proizvodu ---------- */
add_action( 'add_meta_boxes_product', function ( $product ) {
	if ( ! in_array( $product->post_name, rmg_content_slugs(), true ) ) {
		return;
	}
	add_meta_box( 'rmg-content', 'Page content', function () use ( $product ) {
		$content = rmg_content_post( $product->post_name );
		if ( $content ) {
			printf( '<p>Tekstovi i slike na stranici ovog proizvoda.</p><p><a class="button button-primary" href="%s">Edit page content</a></p>', esc_url( get_edit_post_link( $content->ID ) ) );
		}
	}, 'product', 'side', 'high' );
} );

/* ---------- Editor ---------- */
add_filter( 'block_editor_settings_all', function ( $settings, $context ) {
	if ( empty( $context->post ) || RMG_CONTENT !== $context->post->post_type ) {
		return $settings;
	}
	foreach ( array( 'tokens', 'product-editor' ) as $file ) {
		$settings['styles'][] = array(
			'css'     => file_get_contents( get_theme_file_path( "assets/css/$file.css" ) ), // phpcs:ignore
			'baseURL' => get_theme_file_uri( "assets/css/$file.css" ),
		);
	}
	if ( rmg_is_restricted_user() ) {
		$settings['templateLock'] = 'all';
	}
	return $settings;
}, 20, 2 );
