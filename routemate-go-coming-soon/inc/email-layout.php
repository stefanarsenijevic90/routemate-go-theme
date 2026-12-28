<?php
/**
 * RouteMate GO mejlovi: raspored i razmaci po Sovinim šablonima, naše boje i logo.
 * Šabloni u woocommerce/emails/ pozivaju rmg_mail(). Stilovi su u elementima zbog mejl klijenata.
 */
defined( 'ABSPATH' ) || exit;

const RMG_MAIL_FF    = 'font-family:Arial,Helvetica,sans-serif;';
const RMG_MAIL_TEXT  = '#18181a';
const RMG_MAIL_MUTED = '#626267';
const RMG_MAIL_LINE  = '#e8e8eb';
const RMG_MAIL_CARD  = '#f5f5f9';
const RMG_MAIL_BRAND = '#006bff';

/* Dugme od 56 px; $outline za sporedno. */
function rmg_mail_button( $url, $label, $outline = false, $top = 24 ) {
	$bg = $outline ? '' : 'background:' . RMG_MAIL_BRAND . ';';
	echo '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:' . (int) $top . 'px;border-collapse:separate"><tr><td align="center"' . ( $outline ? '' : ' bgcolor="' . esc_attr( RMG_MAIL_BRAND ) . '"' ) . ' style="' . esc_attr( $bg . 'border:2px solid ' . RMG_MAIL_BRAND ) . ';border-radius:99px">';
	echo '<a href="' . esc_url( $url ) . '" target="_blank" style="display:block;padding:14px 32px;' . esc_attr( RMG_MAIL_FF ) . 'font-size:18px;line-height:24px;font-weight:bold;text-decoration:none;text-align:center;color:' . esc_attr( $outline ? RMG_MAIL_BRAND : '#ffffff' ) . '">' . esc_html( $label ) . '</a></td></tr></table>';
}

/* Oznaka (broj porudžbine, status, popust). */
function rmg_mail_pill( $text, $tone = 'plain' ) {
	$c = array(
		'plain' => array( '#e6e6ec', RMG_MAIL_TEXT ),
		'blue'  => array( '#e2eeff', '#0050c2' ),
		'red'   => array( '#fde8e8', '#c62828' ),
		'amber' => array( '#fff4e0', '#8a5200' ),
	)[ $tone ];
	return '<span style="' . esc_attr( RMG_MAIL_FF ) . 'display:inline-block;background:' . $c[0] . ';color:' . $c[1] . ';font-size:14px;line-height:16px;font-weight:bold;padding:8px 14px;border-radius:99px;white-space:nowrap;margin-left:6px">' . esc_html( $text ) . '</span>';
}

/* Kartica sa sivom pozadinom (otvaranje i zatvaranje reda). */
function rmg_mail_card_open() {
	echo '<tr><td class="rm-px" style="padding:0 32px"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:' . esc_attr( RMG_MAIL_CARD ) . ';border-radius:32px;border-collapse:separate"><tr><td class="rm-card" style="padding:32px">';
}
function rmg_mail_card_close() {
	echo '</td></tr></table></td></tr>';
}

/*
 * PNG sličica uređaja: Outlook ne prikazuje WebP, a ovako su svi uređaji iste veličine.
 * Pravi se jednom po slici u uploads/rmg-mail/.
 */
function rmg_mail_thumb( $product ) {
	$id       = $product ? $product->get_image_id() : 0;
	$fallback = $id ? (string) wp_get_attachment_image_url( $id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src( 'woocommerce_thumbnail' );
	$box      = $id ? rmg_image_box( $id ) : null;
	if ( ! $box || ! function_exists( 'imagepng' ) ) {
		return $fallback;
	}
	$file = get_attached_file( $id );
	$dir  = wp_upload_dir();
	$name = 'rmg-mail/' . $id . '-' . filemtime( $file ) . '.png';
	$path = trailingslashit( $dir['basedir'] ) . $name;
	if ( ! file_exists( $path ) ) {
		$src = @imagecreatefromstring( (string) file_get_contents( $file ) ); // phpcs:ignore
		if ( ! $src || ! wp_mkdir_p( dirname( $path ) ) ) {
			return $fallback;
		}
		list( $x, $y, $w, $h ) = $box;
		$sw  = $w * imagesx( $src );
		$sh  = $h * imagesy( $src );
		$k   = 156 / max( $sw, $sh );
		$out = imagecreatetruecolor( 192, 192 );
		imagefill( $out, 0, 0, imagecolorallocate( $out, 255, 255, 255 ) );
		imagecopyresampled( $out, $src, (int) round( ( 192 - $sw * $k ) / 2 ), (int) round( ( 192 - $sh * $k ) / 2 ), (int) ( $x * imagesx( $src ) ), (int) ( $y * imagesy( $src ) ), (int) round( $sw * $k ), (int) round( $sh * $k ), (int) $sw, (int) $sh );
		if ( ! imagepng( $out, $path ) ) {
			return $fallback;
		}
	}
	return trailingslashit( $dir['baseurl'] ) . $name;
}

/* Stavke, iznosi i napomena porudžbine. */
function rmg_mail_order_card( $order, $a ) {
	$currency = array( 'currency' => $order->get_currency() );
	$incl     = 'incl' === get_option( 'woocommerce_tax_display_cart' );
	$row      = function ( $label, $value, $top = false, $strong = false ) {
		$line = $top ? 'border-top:1px solid ' . RMG_MAIL_LINE . ';padding:12px 0 6px;' : 'padding:6px 0;';
		echo '<tr><td class="rm-row" style="' . esc_attr( RMG_MAIL_FF . $line ) . 'font-size:18px;line-height:28px;color:#4d4d52' . ( $strong ? ';font-weight:bold' : '' ) . '">' . wp_kses_post( $label ) . '</td><td class="rm-row" align="right" style="' . esc_attr( RMG_MAIL_FF . $line ) . 'font-size:' . ( $strong ? '20' : '18' ) . 'px;line-height:28px;font-weight:bold;color:' . esc_attr( RMG_MAIL_TEXT ) . '">' . wp_kses_post( $value ) . '</td></tr>';
	};
	rmg_mail_card_open();
	do_action( 'woocommerce_email_before_order_table', $order, $a['sent_to_admin'], false, $a['email'] );
	echo '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="' . esc_attr( RMG_MAIL_FF ) . 'font-size:24px;line-height:32px;font-weight:bold;color:' . esc_attr( RMG_MAIL_TEXT ) . '">Order details</td><td align="right">';
	echo rmg_mail_pill( '#' . $order->get_order_number() ) . ( empty( $a['status'] ) ? '' : rmg_mail_pill( $a['status'][0], $a['status'][1] ) ); // phpcs:ignore
	echo '</td></tr></table><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:16px">';
	$border = 'border-bottom:1px solid ' . RMG_MAIL_LINE . ';';
	foreach ( $order->get_items() as $item ) {
		if ( ! apply_filters( 'woocommerce_order_item_visible', true, $item ) ) {
			continue;
		}
		$product = $item->get_product();
		$name    = $item->get_name();
		$sub     = '';
		if ( $product && $product->is_type( 'variation' ) ) {
			$parent = wc_get_product( $product->get_parent_id() );
			$name   = $parent ? $parent->get_name() : $name;
			$sub    = rmg_plan_text( $product, 1 );
		}
		echo '<tr><td class="rm-thumb" width="80" valign="middle" style="width:80px;padding:16px 0;' . esc_attr( $border ) . '"><img src="' . esc_url( rmg_mail_thumb( $product ) ) . '" width="64" height="64" alt="' . esc_attr( $name ) . '" style="display:block;width:64px;height:64px;margin:0;border:1px solid ' . esc_attr( RMG_MAIL_LINE ) . ';border-radius:16px;background:#ffffff"></td>';
		echo '<td valign="middle" style="padding:16px 12px 16px 0;' . esc_attr( $border . RMG_MAIL_FF ) . 'font-size:16px;line-height:24px;font-weight:bold;color:' . esc_attr( RMG_MAIL_TEXT ) . '">' . esc_html( wp_strip_all_tags( $name ) ) . ' <span style="font-weight:normal;color:' . esc_attr( RMG_MAIL_MUTED ) . '">&times; ' . esc_html( $item->get_quantity() ) . '</span>';
		if ( $sub ) {
			echo '<span style="display:block;font-weight:normal;font-size:14px;line-height:20px;color:' . esc_attr( RMG_MAIL_MUTED ) . '">' . esc_html( $sub ) . '</span>';
		}
		echo '</td><td align="right" valign="middle" style="padding:16px 0;white-space:nowrap;' . esc_attr( $border . RMG_MAIL_FF ) . 'font-size:16px;line-height:24px;font-weight:bold;color:' . esc_attr( RMG_MAIL_TEXT ) . '">' . wp_kses_post( wc_price( $order->get_line_subtotal( $item, $incl ), $currency ) ) . '</td></tr>';
	}
	echo '</table><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:12px">';
	$row( 'Items', esc_html( $order->get_item_count() ) );
	if ( $order->get_payment_method_title() ) {
		$row( 'Payment method', esc_html( wp_strip_all_tags( $order->get_payment_method_title() ) ) );
	}
	$row( 'Subtotal', wc_price( $order->get_subtotal(), $currency ), true );
	$discount = (float) $order->get_total_discount( ! $incl );
	if ( $discount > 0 ) {
		$pills = implode( '', array_map( function ( $code ) { return rmg_mail_pill( strtoupper( $code ), 'blue' ); }, $order->get_coupon_codes() ) );
		$row( 'Discount' . $pills, '&minus;' . wc_price( $discount, $currency ) );
	}
	if ( $order->get_shipping_methods() ) {
		$ship = (float) $order->get_shipping_total() + ( $incl ? (float) $order->get_shipping_tax() : 0 );
		$row( 'Shipping', $ship > 0 ? wc_price( $ship, $currency ) : 'Free' );
	}
	foreach ( $order->get_fees() as $fee ) {
		$row( esc_html( $fee->get_name() ), wc_price( $fee->get_total(), $currency ) );
	}
	if ( ! $incl ) {
		foreach ( $order->get_tax_totals() as $tax ) {
			$row( esc_html( $tax->label ), $tax->formatted_amount );
		}
	}
	$refunded = (float) $order->get_total_refunded();
	$row( 'Total', wc_price( $order->get_total(), $currency ), true, true );
	if ( $refunded > 0 ) {
		$row( 'Refunded', '&minus;' . wc_price( $refunded, $currency ) );
	}
	echo '</table>';
	if ( $order->get_customer_note() ) {
		rmg_mail_box( 'Order note', nl2br( esc_html( $order->get_customer_note() ) ) );
	}
	if ( ! empty( $a['button'] ) ) {
		rmg_mail_button( $a['button'][1], $a['button'][0], false, 40 );
	}
	do_action( 'woocommerce_email_after_order_table', $order, $a['sent_to_admin'], false, $a['email'] );
	rmg_mail_card_close();
}

/* Bela kutija unutar kartice. $html je već escapovan. */
function rmg_mail_box( $title, $html ) {
	echo '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:20px;border-collapse:separate"><tr><td style="background:#ffffff;border-radius:16px;padding:16px 20px;' . esc_attr( RMG_MAIL_FF ) . 'font-size:14px;line-height:20px;color:#4d4d52"><strong style="display:block;margin:0 0 4px;color:' . esc_attr( RMG_MAIL_TEXT ) . '">' . esc_html( $title ) . '</strong>' . wp_kses_post( $html ) . '</td></tr></table>';
}

/* Dve adrese jedna pored druge, na telefonu jedna ispod druge. */
function rmg_mail_addresses( $order ) {
	$billing  = $order->get_formatted_billing_address( 'N/A' );
	$shipping = $order->get_formatted_shipping_address();
	$phone    = $order->get_billing_phone();
	$shipto   = $order->get_shipping_phone() ? $order->get_shipping_phone() : $phone;
	$same     = function ( $html ) { return strtolower( preg_replace( '/\s+/', ' ', trim( wp_strip_all_tags( str_replace( '<br/>', ' ', $html ) ) ) ) ); };
	if ( ! $shipping || $same( $shipping ) === $same( $billing ) ) {
		// Iste adrese: jedna kartica preko cele širine.
		$cards = array( array( $shipping ? 'Shipping & billing address' : 'Billing address', $billing, array( $phone, $order->get_billing_email() ), '', '' ) );
	} else {
		$cards = array(
			array( 'Billing address', $billing, array( $phone, $order->get_billing_email() ), 'padding-right:8px', '' ),
			array( 'Shipping address', $shipping, array( $shipto ), 'padding-left:8px', ' rm-addr-2' ),
		);
	}
	echo '<tr><td class="rm-px" style="padding:16px 32px 0"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>';
	foreach ( $cards as $c ) {
		echo '<td class="rm-addr' . esc_attr( $c[4] ) . '" width="' . ( 2 === count( $cards ) ? '50%' : '100%' ) . '" valign="top" style="' . esc_attr( $c[3] ) . '"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:' . esc_attr( RMG_MAIL_CARD ) . ';border-radius:24px;border-collapse:separate"><tr><td style="padding:24px;' . esc_attr( RMG_MAIL_FF ) . 'font-size:15px;line-height:24px;color:#4d4d52;word-break:break-word"><strong style="display:block;margin:0 0 12px;font-size:18px;line-height:28px;color:' . esc_attr( RMG_MAIL_TEXT ) . '">' . esc_html( $c[0] ) . '</strong>' . wp_kses_post( $c[1] );
		foreach ( array_filter( $c[2] ) as $extra ) {
			echo '<br>' . esc_html( $extra );
		}
		echo '</td></tr></table></td>';
	}
	echo '</tr></table></td></tr>';
}

/* Sadržaj koji dodaju drugi pluginovi, bez WooCommerce tabela koje smo već iscrtali. */
function rmg_mail_extras( $order, $a ) {
	$mailer  = WC()->mailer();
	$removed = array();
	foreach ( array(
		array( 'woocommerce_email_order_details', 'order_downloads', 10, 4 ),
		array( 'woocommerce_email_order_details', 'order_details', 10, 4 ),
		array( 'woocommerce_email_customer_details', 'customer_details', 10, 3 ),
		array( 'woocommerce_email_customer_details', 'email_addresses', 20, 3 ),
	) as $h ) {
		if ( has_action( $h[0], array( $mailer, $h[1] ) ) === $h[2] ) {
			remove_action( $h[0], array( $mailer, $h[1] ), $h[2] );
			$removed[] = $h;
		}
	}
	ob_start();
	do_action( 'woocommerce_email_order_details', $order, $a['sent_to_admin'], false, $a['email'] );
	do_action( 'woocommerce_email_order_meta', $order, $a['sent_to_admin'], false, $a['email'] );
	do_action( 'woocommerce_email_customer_details', $order, $a['sent_to_admin'], false, $a['email'] );
	$extra = trim( ob_get_clean() );
	foreach ( $removed as $h ) {
		add_action( $h[0], array( $mailer, $h[1] ), $h[2], $h[3] );
	}
	if ( $extra ) {
		$visible = '' !== trim( wp_strip_all_tags( preg_replace( '#<script\b[^>]*>.*?</script>#is', '', $extra ) ) );
		echo '<tr><td class="rm-px" style="padding:' . ( $visible ? '24px 32px 0' : '0' ) . ';' . esc_attr( RMG_MAIL_FF ) . 'font-size:15px;line-height:24px">' . $extra . '</td></tr>'; // phpcs:ignore
	}
}

/**
 * Ceo mejl. $a: heading, preheader, intro (niz redova), name, order, status, button, body (callable), additional.
 */
function rmg_mail( $a ) {
	$a    += array( 'preheader' => '', 'intro' => array(), 'name' => '', 'order' => null, 'status' => null, 'button' => null, 'body' => null, 'additional' => '', 'sent_to_admin' => false, 'email' => null );
	$order = $a['order'];
	$muted = esc_attr( RMG_MAIL_FF . 'color:' . RMG_MAIL_MUTED );
	?><!DOCTYPE html>
<html lang="en-US">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>RouteMate GO</title>
<style type="text/css">
body{margin:0;padding:0}
table{border-collapse:collapse}
@media only screen and (max-width:620px){
.rm-wrap{width:100% !important}
.rm-px{padding-left:16px !important;padding-right:16px !important}
.rm-card{padding:24px 20px !important}
.rm-h1{font-size:28px !important;line-height:36px !important}
.rm-row{font-size:16px !important;line-height:24px !important}
.rm-thumb{width:64px !important}
.rm-thumb img{width:56px !important;height:56px !important}
.rm-addr{display:block !important;width:100% !important;padding:0 !important}
.rm-addr-2{padding-top:12px !important}
}
</style>
</head>
<body style="margin:0;padding:0;background:#ffffff">
<div style="display:none;max-height:0;overflow:hidden;opacity:0"><?php echo esc_html( $a['preheader'] ); ?></div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff"><tr><td align="center" style="padding:48px 0">
<table role="presentation" class="rm-wrap" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px">
<tr><td align="center" class="rm-px" style="padding:0 32px 56px"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" style="display:inline-block;text-decoration:none"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-email.png' ) ); ?>" width="185" height="32" alt="RouteMate GO" style="display:block;width:185px;height:32px;margin:0 auto;border:0"></a></td></tr>
<tr><td align="center" class="rm-px rm-intro" style="padding:0 32px 48px">
<h1 class="rm-h1" style="<?php echo esc_attr( RMG_MAIL_FF ); ?>margin:0;font-size:32px;line-height:40px;font-weight:bold;letter-spacing:-0.4px;color:<?php echo esc_attr( RMG_MAIL_TEXT ); ?>;text-align:center;text-shadow:none"><?php echo esc_html( $a['heading'] ); ?></h1>
<p style="<?php echo $muted; // phpcs:ignore ?>;margin:16px 0 0;font-size:18px;line-height:26px;text-align:center">
	<?php
	echo $a['name'] ? 'Hi ' . esc_html( $a['name'] ) . ',' : 'Hi,';
	foreach ( (array) $a['intro'] as $line ) {
		echo '<br>' . esc_html( $line );
	}
	?>
</p>
</td></tr>
	<?php
	if ( $order ) {
		rmg_mail_order_card( $order, $a );
		rmg_mail_addresses( $order );
		rmg_mail_extras( $order, $a );
	}
	if ( $a['body'] ) {
		rmg_mail_card_open();
		call_user_func( $a['body'] );
		rmg_mail_card_close();
	}
	if ( $a['additional'] ) {
		$text = str_replace( '<p>', '<p style="' . $muted . ';margin:0;font-size:16px;line-height:24px;text-align:center">', wp_kses_post( wpautop( wptexturize( $a['additional'] ) ) ) );
		echo '<tr><td align="center" class="rm-px rm-extra" style="padding:40px 48px 0;' . $muted . ';font-size:16px;line-height:24px;text-align:center">' . $text . '</td></tr>'; // phpcs:ignore
	}
	?>
<tr><td align="center" class="rm-px" style="padding:48px 32px 0">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid <?php echo esc_attr( RMG_MAIL_LINE ); ?>"><tr><td align="center" style="<?php echo $muted; // phpcs:ignore ?>;padding-top:24px;font-size:14px;line-height:22px;text-align:center">
<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" style="color:<?php echo esc_attr( RMG_MAIL_BRAND ); ?>;font-weight:bold;text-decoration:none">Contact us</a> &nbsp;&middot;&nbsp; <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:<?php echo esc_attr( RMG_MAIL_BRAND ); ?>;font-weight:bold;text-decoration:none"><?php echo esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ); ?></a>
<br>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> RouteMate GO. All rights reserved.
</td></tr></table>
</td></tr>
</table>
</td></tr></table>
</body>
</html>
	<?php
}

function rmg_mail_login_row( $login ) {
	$s = RMG_MAIL_FF . 'padding:0 0 16px;font-size:18px;line-height:28px;border-bottom:1px solid ' . RMG_MAIL_LINE . ';color:';
	echo '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="' . esc_attr( $s . '#4d4d52' ) . '">Username</td><td align="right" style="' . esc_attr( $s . RMG_MAIL_TEXT ) . ';font-weight:bold;word-break:break-all">' . esc_html( $login ) . '</td></tr></table>';
}

/* Link kao tekst, ako dugme ne radi. */
function rmg_mail_fallback_link( $url ) {
	echo '<p style="' . esc_attr( RMG_MAIL_FF ) . 'margin:24px 0 0;font-size:13px;line-height:20px;word-break:break-all;color:' . esc_attr( RMG_MAIL_MUTED ) . '">If the button doesn&rsquo;t work, copy this link into your browser:<br><a href="' . esc_url( $url ) . '" style="color:' . esc_attr( RMG_MAIL_BRAND ) . '">' . esc_html( $url ) . '</a></p>';
}
