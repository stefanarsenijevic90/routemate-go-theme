<?php
/**
 * RouteMate GO: zaglavlje WooCommerce mejlova.
 *
 * @package WooCommerce\Templates\Emails
 * @version 10.7.0
 */
defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=<?php bloginfo( 'charset' ); ?>" />
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<title>RouteMate GO</title>
</head>
<body style="margin:0;padding:0;background:#ffffff">
<table width="100%" id="outer_wrapper" role="presentation" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff"><tr><td align="center">
<div id="wrapper" dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>" style="max-width:600px;margin:0 auto;padding:48px 0">
<table id="template_container" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;background:#ffffff;border:0;text-align:left">
<tr><td class="rm-pad" align="center" style="padding:0 32px 56px"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-email.png' ) ); ?>" width="185" height="32" alt="RouteMate GO" style="display:block;border:0;margin:0 auto"></a></td></tr>
<tr><td class="rm-pad" align="center" style="padding:0 32px 40px;font-family:Arial,Helvetica,sans-serif">
	<h1 style="margin:0;padding:0;font-family:Arial,Helvetica,sans-serif;font-size:32px;line-height:40px;font-weight:bold;color:#18181a;text-align:center;text-shadow:none"><?php echo esc_html( $email_heading ); ?></h1>
</td></tr>
<tr><td id="body_content" style="padding:0 16px">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f5f5f9;border-radius:32px"><tr><td id="body_content_inner_cell" style="padding:32px">
<div id="body_content_inner">
