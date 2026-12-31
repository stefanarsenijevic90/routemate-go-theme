<?php
/** HTML stranice proizvoda, preslikan iz product.js (v216). Promenljive daje inc/product.php. */
defined( 'ABSPATH' ) || exit;
$title = get_the_title();
$hl    = array( array( 'live', 'zone', 'battery', 'water', 'magnet' ), array( 'live', 'zone', 'phone', 'share', 'signal' ), array( 'paw', 'live', 'zone', 'pulse', 'history' ) )[ $i ];
$step  = static function ( $dir, $label ) use ( $ic ) {
	return '<button type="button" class="pd-round" aria-label="' . esc_attr( $label ) . '" data-step="' . (int) $dir . '">' . $ic( $dir < 0 ? 'prev' : 'next' ) . '</button>';
};
?>
<div id="product-page">
	<?php if ( function_exists( 'woocommerce_output_all_notices' ) ) { echo '<div class="wrap pd-notices">'; woocommerce_output_all_notices(); echo '</div>'; } ?>
	<div class="wrap pd-top">
		<div class="pd-gallery" role="group" aria-label="Product gallery">
			<div class="pd-frame"><div class="pd-scene"><div class="pd-art shot-0"><img class="pd-device" src="<?php echo esc_url( $d['device'] ); ?>" alt="<?php echo esc_attr( $d['alt']['device'] ? $d['alt']['device'] : $title ); ?>"></div></div></div>
		</div>
		<section class="pd-config">
			<h1><?php echo esc_html( $c['title'] ); ?></h1><p><?php echo esc_html( $c['description'] ); ?></p>
			<?php if ( $plans ) : ?>
			<h3>Choose your subscription package</h3>
			<div class="pd-plans" role="group" aria-label="Subscription package">
				<?php foreach ( $plans as $months => $plan ) : ?>
				<button type="button" data-months="<?php echo (int) $months; ?>" aria-pressed="<?php echo $months === $default ? 'true' : 'false'; ?>">Device<?php echo $months ? ' +' : ''; ?><strong><?php echo $months ? (int) $months . ' months' : 'only'; ?></strong></button>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
			<div class="pd-included"><h3>What's included</h3><ul>
				<?php foreach ( array( 'GPS tracker', 'Built-in SIM card', 'GPS tracking subscription', 'RouteMate GO app' ) as $n => $item ) : ?>
				<li<?php echo ( 2 === $n && ! $default ) ? ' hidden' : ''; ?>><?php echo $ic( 'tick' ) . esc_html( $item ); // phpcs:ignore ?></li>
				<?php endforeach; ?>
			</ul></div>
			<div class="pd-cost" aria-live="polite"><?php if ( $plans ) : $p = $plans[ $default ]; ?><div><strong>$<?php echo esc_html( number_format( $p['price'], 2, '.', '' ) ); ?></strong></div><?php endif; ?></div>
			<div class="pd-qty"><h3>Quantity</h3><button type="button" aria-label="Decrease quantity" disabled><?php echo $ic( 'minus' ); // phpcs:ignore ?></button><output>1</output><button type="button" aria-label="Increase quantity"><?php echo $ic( 'plus' ); // phpcs:ignore ?></button></div>
			<div class="pd-actions"><button type="button" class="pill"<?php disabled( ! $plans ); ?>>Add to cart</button><button type="button" class="pill"<?php disabled( ! $plans ); ?>>Buy now</button></div>
			<form class="pd-form" method="post" action="<?php echo esc_url( get_permalink() ); ?>" hidden>
				<input type="hidden" name="add-to-cart" value="<?php echo (int) $product->get_id(); ?>">
				<input type="hidden" name="product_id" value="<?php echo (int) $product->get_id(); ?>">
				<input type="hidden" name="variation_id" value="">
				<input type="hidden" name="attribute_pa_starter-package" value="">
				<input type="hidden" name="quantity" value="1">
				<input type="hidden" name="rmg_go" value="cart">
			</form>
		</section>
	</div>
	<section class="wrap pd-how"><div><h2><?php echo esc_html( $c['how_title'] ); ?></h2><?php foreach ( $c['steps'] as $n => $s ) : ?><p><b>0<?php echo (int) $n + 1; ?></b><?php echo esc_html( $s ); ?></p><?php endforeach; ?></div></section>
	<ul class="wrap pd-highlights"><?php foreach ( $c['highlights'] as $n => $x ) : ?><li><?php echo $ic( 'h-' . $hl[ $n ] ) . esc_html( $x ); // phpcs:ignore ?></li><?php endforeach; ?></ul>
	<section class="pd-features">
		<div class="wrap pd-explorer">
			<div class="pd-screen"></div>
			<div class="pd-list"><h2><?php echo esc_html( $c['explorer'] ); ?></h2>
				<?php foreach ( $c['features'] as $n => $f ) : ?>
				<div class="pd-feature">
					<button type="button" aria-expanded="<?php echo $n ? 'false' : 'true'; ?>" aria-controls="feature-answer-<?php echo (int) $n; ?>"><svg class="pd-toggle" aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M4 8h8"/><path class="vertical" d="M8 4v8"/></svg><span><?php echo esc_html( $f[0] ); ?></span></button>
					<div id="feature-answer-<?php echo (int) $n; ?>" class="pd-answer" aria-hidden="<?php echo $n ? 'true' : 'false'; ?>"<?php echo $n ? ' inert' : ''; ?>><div><p><?php echo esc_html( $f[1] ); ?></p></div></div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php $film = false; // Video još nije snimljen: sekcija je sakrivena. Kad stigne, staviti true. ?>
	<section class="pd-film wrap"<?php echo $film ? '' : ' hidden'; ?>><video playsinline controls preload="none" aria-label="<?php echo esc_attr( $c['title'] . ' overview' ); ?>" <?php if ( $film ) : ?>poster="<?php echo esc_url( $d['poster'] ); ?>" src="<?php echo esc_url( $d['video'] ); ?>"<?php endif; ?>></video><button type="button" aria-label="Play product overview"><?php echo $ic( 'play' ); // phpcs:ignore ?><span>Watch the overview</span></button></section>
	<section class="wrap pd-cases" data-product="<?php echo esc_attr( $d['slug'] ); ?>"><div class="pd-case-head"><h2><?php echo esc_html( $c['cases_title'] ); ?></h2><div><?php echo $step( -1, 'Previous story' ) . $step( 1, 'Next story' ); // phpcs:ignore ?></div></div>
		<?php
		foreach ( $c['cases'] as $n => $case ) :
			list( $tag, $h, $t, $u ) = $case;
			$points = array_slice( $case, 4 );
			$pic = $images[ "case-$n" ];
			?>
		<article class="pd-split"<?php echo $n ? ' hidden' : ''; ?>>
			<?php if ( 0 === $i && 0 === $n ) : ?><figure class="airport-scene"><?php endif; ?>
			<img loading="lazy" src="<?php echo esc_url( $pic[0] ); ?>" alt="<?php echo esc_attr( $pic[1] ); ?>">
			<?php if ( 0 === $i && 0 === $n ) : ?></figure><?php endif; ?>
			<div><small><?php echo esc_html( $tag ); ?></small><h3><?php echo ( 1 === $i && 1 === $n ) ? str_replace( ' go on ', ' go<br>on ', esc_html( $h ) ) : esc_html( $h ); // phpcs:ignore ?></h3><p><?php echo esc_html( $t ); ?></p><p><?php echo esc_html( $u ); ?></p><ul><?php foreach ( $points as $x ) : ?><li><?php echo $ic( 'tick' ) . esc_html( $x ); // phpcs:ignore ?></li><?php endforeach; ?></ul></div>
		</article>
		<?php endforeach; ?>
	</section>
	<section class="pd-specs" aria-labelledby="specs-title">
		<div class="wrap"><h2 id="specs-title">Device specifications</h2></div>
		<div class="pd-spec-band"><div class="wrap pd-spec-grid">
			<?php foreach ( array( array( 0, 'h-battery' ), array( 2, 'h-live' ), array( 4, 'spec-dim' ), array( 3, 'shield' ), array( 1, 'h-signal' ) ) as $g ) : ?>
			<article><h3><?php echo $ic( $g[1] ) . esc_html( $c['specs'][ $g[0] ][0] ); // phpcs:ignore ?></h3><dl><?php foreach ( $c['specs'][ $g[0] ][1] as $row ) : ?><div><dt><?php echo esc_html( $row[0] ); ?></dt><dd><?php echo esc_html( $row[1] ); ?></dd></div><?php endforeach; ?></dl></article>
			<?php endforeach; ?>
		</div></div>
	</section>
	<section class="pd-faq wrap" aria-labelledby="pd-faq-title">
		<span class="pd-faq-label">FAQ</span>
		<h2 id="pd-faq-title">Frequently asked questions</h2>
		<div>
			<?php foreach ( $c['faq'] as $n => $q ) : ?>
			<div class="pd-question">
				<button type="button" aria-expanded="false" aria-controls="pd-answer-<?php echo (int) $n; ?>"><?php echo esc_html( $q[0] ) . $ic( 'next' ); // phpcs:ignore ?></button>
				<div id="pd-answer-<?php echo (int) $n; ?>" class="pd-answer" aria-hidden="true" inert><div><p><?php echo esc_html( $q[1] ); ?></p></div></div>
			</div>
			<?php endforeach; ?>
		</div>
	</section>
	<dialog class="pd-zoom" aria-label="Product photos"></dialog>
</div>
