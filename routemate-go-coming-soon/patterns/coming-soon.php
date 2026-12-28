<?php
/**
 * Title: Coming Soon
 * Slug: routemate-go-cs/coming-soon
 * Categories: routemate-go-cs
 * Description: Coming Soon sekcija: logo, oznaka, naslov, opis, dugme i potpis. Zaključana – menja se samo tekst, linkovi i logo.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
$img = get_theme_file_uri( 'assets/img/' );
?>
<!-- wp:group {"tagName":"section","className":"cs","templateLock":"contentOnly","lock":{"move":true,"remove":true},"layout":{"type":"default"}} -->
<section class="wp-block-group cs"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cs__logo"} -->
<figure class="wp-block-image size-full cs__logo"><img src="<?php echo esc_url( $img . 'logo.svg' ); ?>" alt="RouteMate GO"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"cs__body","layout":{"type":"default"}} -->
<div class="wp-block-group cs__body"><!-- wp:paragraph {"className":"cs__badge"} -->
<p class="cs__badge">Coming soon</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"cs__title"} -->
<h1 class="wp-block-heading cs__title">Something new is on the way.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cs__lead"} -->
<p class="cs__lead">RouteMate GO keeps your people, pets and vehicles on one simple map. We are putting on the finishing touches.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"cs__ctas"} -->
<div class="wp-block-buttons cs__ctas"><!-- wp:button {"className":"btn--primary"} -->
<div class="wp-block-button btn--primary"><a class="wp-block-button__link wp-element-button" href="mailto:info@example.com">Contact us</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"cs__foot"} -->
<p class="cs__foot">© 2026 RouteMate GO. All rights reserved.</p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
