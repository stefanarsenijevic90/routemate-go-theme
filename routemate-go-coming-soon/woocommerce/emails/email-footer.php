<?php
/**
 * RouteMate GO: podnožje WooCommerce mejlova.
 *
 * @package WooCommerce\Templates\Emails
 * @version 10.4.0
 */
defined( 'ABSPATH' ) || exit;
$link = 'color:#006bff;font-weight:bold;text-decoration:none';
?>
</div>
</td></tr></table>
</td></tr>
<tr><td class="rm-pad" align="center" style="padding:48px 32px 0">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #e8e8eb"><tr><td align="center" style="padding-top:24px;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:22px;color:#626267;text-align:center">
	<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" style="<?php echo esc_attr( $link ); ?>">Contact us</a> &nbsp;&middot;&nbsp; <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="<?php echo esc_attr( $link ); ?>"><?php echo esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ); ?></a>
	<br>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> RouteMate GO. All rights reserved.
</td></tr></table>
</td></tr>
</table>
</div>
</td></tr></table>
</body>
</html>
