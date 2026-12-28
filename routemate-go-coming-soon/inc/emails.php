<?php
/**
 * WooCommerce mejlovi u stilu sajta (isti okvir kao contact mejl).
 * Okvir: woocommerce/emails/email-header.php i email-footer.php. Sadržaj ostaje WooCommerce.
 */
defined( 'ABSPATH' ) || exit;

/* Mala plava oznaka iznad naslova. wrap_message() (kod za registraciju) nema $email objekat. */
add_action( 'woocommerce_email_header', function ( $heading, $email = null ) {
	$id = is_object( $email ) ? (string) $email->id : '';
	$GLOBALS['rmg_mail_label'] = ( '' === $id || false !== strpos( $id, 'account' ) || false !== strpos( $id, 'password' ) ) ? 'Account' : 'Order';
}, 1, 2 );

add_filter( 'woocommerce_email_styles', function ( $css ) {
	return $css . '
body,#outer_wrapper{background-color:#fff !important}
#wrapper{box-sizing:border-box;padding:48px 0 !important;max-width:600px !important}
#inner_wrapper{background-color:transparent !important}
#body_content,#template_body{background-color:#fff !important}
#body_content table{background-color:transparent}
#body_content table td#body_content_inner_cell{padding:32px !important}
#body_content_inner,#body_content_inner p,#body_content_inner td,#body_content_inner th,#body_content_inner address,#body_content_inner li{font-family:Arial,Helvetica,sans-serif !important;color:#18181a;font-size:15px;line-height:23px}
#body_content_inner p{margin:0 0 14px}
#body_content_inner a,.link{color:#006bff;font-weight:bold;text-decoration:none}
h2,h2.email-order-detail-heading{font-family:Arial,Helvetica,sans-serif !important;color:#18181a !important;font-size:18px !important;line-height:26px !important;margin:24px 0 12px !important}
h2.email-order-detail-heading span{font-size:13px !important;line-height:20px !important;color:#676767 !important;font-weight:normal !important}
#body_content .email-order-details th,#body_content .email-order-details td{border:0 !important;padding:8px 0 !important}
#body_content .email-order-details thead th{font-size:12px !important;color:#676767 !important;text-transform:uppercase;letter-spacing:.6px;border-bottom:1px solid #e8e8e8 !important}
#body_content .email-order-details td.email-order-item-thumbnail{padding:0 14px 0 0 !important;width:64px !important}
#body_content .order-item-data td{padding:4px 0 !important;vertical-align:middle}
.email-order-item-thumbnail img{width:64px !important;height:64px !important;object-fit:contain;border:1px solid #e8e8e8;border-radius:12px;background:#fff;margin:0 !important}
.wc-product-name{margin:0 !important;font-size:15px !important;font-weight:bold !important;color:#18181a !important;font-family:Arial,Helvetica,sans-serif !important}
.email-order-item-meta{color:#676767;font-size:13px !important;line-height:20px !important}
#body_content .email-order-details tr.order-totals th,#body_content .email-order-details tr.order-totals td{padding:4px 0 !important;font-weight:normal !important}
#body_content .email-order-details tr.order-totals-total th,#body_content .email-order-details tr.order-totals-total td{border-top:1px solid #e8e8e8 !important;padding-top:14px !important;font-size:20px !important;line-height:28px !important;font-weight:bold !important}
#body_content_inner hr{border:0 !important;border-top:1px solid #e8e8e8 !important;margin:20px 0 !important}
#addresses td{padding:0 16px 0 0 !important}
.address-title{display:block;margin:0 0 6px;font-size:12px;letter-spacing:.6px;text-transform:uppercase;color:#676767}
.address{border:0 !important;padding:0 !important;font-style:normal;color:#18181a}
.email-additional-content{padding:16px 0 0 !important}
#body_content .email-order-details tbody tr td+td+td{padding-left:14px !important}
#body_content .email-additional-content p{text-align:left}
.email-introduction{padding-bottom:0 !important}
@media screen and (max-width:600px){
#body_content table td#body_content_inner_cell{padding:24px 20px !important}
.rm-pad{padding-left:20px !important;padding-right:20px !important}
#body_content .email-order-details td.email-order-item-thumbnail{width:56px !important;padding-right:10px !important}
.email-order-item-thumbnail img{width:56px !important;height:56px !important}
#body_content .email-order-details tr.order-totals-total th,#body_content .email-order-details tr.order-totals-total td{font-size:20px !important;line-height:28px !important}
}
';
}, 99 );

/* U mejlu i nazivi kao na sajtu: "Pet GPS Tracker" + "Device + 6-month plan", bez internog naziva varijacije. */
add_filter( 'woocommerce_order_item_name', function ( $name, $item ) {
	$p = empty( $GLOBALS['rmg_mail_label'] ) || ! is_callable( array( $item, 'get_product' ) ) ? null : $item->get_product();
	if ( ! $p || ! $p->is_type( 'variation' ) ) {
		return $name;
	}
	$parent = wc_get_product( $p->get_parent_id() );
	$plan   = rmg_plan_text( $p, 1 );
	return $parent ? esc_html( $parent->get_name() ) . ( $plan ? '<span style="display:block;font-weight:normal;font-size:13px;line-height:20px;color:#676767">' . esc_html( $plan ) . '</span>' : '' ) : $name;
}, 20, 2 );
