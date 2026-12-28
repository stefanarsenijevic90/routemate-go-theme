<?php
/**
 * Način plaćanja kao red sa radio dugmetom po dizajnu. Osnova: WooCommerce checkout/payment-method.php.
 *
 * @version 3.5.0
 */
defined( 'ABSPATH' ) || exit;
$rm_card = 'stripe' === $gateway->id;
?>
<li class="wc_payment_method payment_method_<?php echo esc_attr( $gateway->id ); ?>">
	<label class="rm-choice" for="payment_method_<?php echo esc_attr( $gateway->id ); ?>">
		<input id="payment_method_<?php echo esc_attr( $gateway->id ); ?>" type="radio" class="input-radio" name="payment_method" value="<?php echo esc_attr( $gateway->id ); ?>" <?php checked( $gateway->chosen, true ); ?> data-order_button_text="" />
		<?php echo esc_html( $rm_card ? 'Credit or debit card' : wp_strip_all_tags( $gateway->get_title() ) ); ?>
		<?php if ( $rm_card ) : ?><small>Visa · Mastercard</small><?php endif; ?>
	</label>
	<?php if ( $gateway->has_fields() || $gateway->get_description() ) : ?>
		<div class="payment_box payment_method_<?php echo esc_attr( $gateway->id ); ?>" <?php if ( ! $gateway->chosen ) : ?>style="display:none;"<?php endif; ?>>
			<?php $gateway->payment_fields(); ?>
		</div>
	<?php endif; ?>
</li>
