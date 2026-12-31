<?php
// AUTOGENERISANO: build/view.py iz dizajnerovog index.html (v216). Ne menjati ručno.
defined( 'ABSPATH' ) || exit;
?>
<div class="rmh" id="home">
<section aria-labelledby="heroTitle" aria-roledescription="carousel" class="hero">
<div class="shade"></div>
<div class="wrap heroContent">
<div class="copy">
<h1 id="heroTitle"><?php echo $h1( $t( 'hero-title' ) ); ?></h1>
<p><?php echo $t( 'hero-text' ); ?></p>
<a class="pill choose" href="<?php echo esc_url( $shop ); ?>"><?php echo $t( 'hero-button' ); ?></a>
</div>
</div>
<div class="wrap playback">
<div aria-label="Choose scene" class="tracks" role="group"></div>
<button aria-label="Pause slideshow" class="round glass pause"></button>
</div>
</section>
<section aria-label="Shopping benefits">
<ul class="wrap benefits">
<li data-icon="shield">
<span><?php echo $t( 'benefit-1' ); ?></span>
</li>
<li data-icon="truck">
<span><?php echo $t( 'benefit-2' ); ?></span>
</li>
<li data-icon="support">
<span><?php echo $t( 'benefit-3' ); ?></span>
</li>
</ul>
</section>
<section aria-labelledby="productsTitle" class="products" id="tracker-showcase">
<div class="tracker-viewport">
<div aria-label="Explore the trackers" aria-roledescription="carousel" class="theater">
<div aria-hidden="true" class="tracker-scenes"></div>
<div class="intro wrap">
<p class="eyebrow"><?php echo $t( 'products-eyebrow' ); ?></p>
<h2 id="productsTitle"><?php echo $t( 'products-title' ); ?></h2>
<p class="sub"><?php echo $t( 'products-sub' ); ?></p>
</div>
<div class="wrap showcase">
<div class="rig">
<div aria-label="Choose a GPS tracker" class="tracker-picker" role="group"></div>
<div aria-hidden="true" class="tour-phone live-preview pro18 finish-graphite">
<div class="tour-screen"><img alt="" src="<?php echo esc_url( $app ); ?>/map.webp"/></div>
</div>
</div>
</div>
</div>
</div>
</section>
<section aria-label="Tracker stories" aria-roledescription="carousel" class="stories wrap">
<div aria-live="polite" class="story-window">
<article class="story">
<img class="kids-story-photo" alt="<?php echo esc_attr( $alt( 'story-1-image' ) ); ?>" loading="lazy" src="<?php echo esc_url( $src( 'story-1-image' ) ); ?>"/>
<div><h2><?php echo $t( 'story-1-title' ); ?></h2><p><?php echo $t( 'story-1-text' ); ?></p>
<button class="pill" data-shop="1"><?php echo $t( 'story-1-button' ); ?></button></div>
</article>
<article class="story" inert="">
<img class="pets-story-photo" alt="<?php echo esc_attr( $alt( 'story-2-image' ) ); ?>" loading="lazy" src="<?php echo esc_url( $src( 'story-2-image' ) ); ?>"/>
<div><h2><?php echo $t( 'story-2-title' ); ?></h2><p><?php echo $t( 'story-2-text' ); ?></p>
<button class="pill" data-shop="2"><?php echo $t( 'story-2-button' ); ?></button></div>
</article>
<article class="story" inert="">
<img class="vehicles-story-photo" alt="<?php echo esc_attr( $alt( 'story-3-image' ) ); ?>" loading="lazy" src="<?php echo esc_url( $src( 'story-3-image' ) ); ?>"/>
<div><h2><?php echo $t( 'story-3-title' ); ?></h2><p><?php echo $t( 'story-3-text' ); ?></p>
<button class="pill" data-shop="0"><?php echo $t( 'story-3-button' ); ?></button></div>
</article>
</div>
<div class="story-controls">
<button aria-label="Previous story" class="round" data-icon="prev"></button>
<button aria-label="Kids story" aria-pressed="true" class="story-dot"></button><button aria-label="Pets story" aria-pressed="false" class="story-dot"></button><button aria-label="Vehicles story" aria-pressed="false" class="story-dot"></button>
<button aria-label="Next story" class="round" data-icon="next"></button>
</div>
</section>
<section class="perks wrap" id="benefits">
<div class="intro"><p class="eyebrow"><?php echo $t( 'perks-eyebrow' ); ?></p><h2><?php echo $t( 'perks-title' ); ?></h2></div>
<div class="reasons">
<article><svg aria-hidden="true" class="icon" viewbox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Zm-5 0a3 3 0 1 1-6 0 3 3 0 1 1 6 0"></path></svg><h3><?php echo $t( 'reason-1-title' ); ?></h3><p><?php echo $t( 'reason-1-text' ); ?></p></article>
<article><svg aria-hidden="true" class="icon" viewbox="0 0 24 24"><path d="M5 10a7 7 0 1 1 14 0c0 4 2 5 2 7H3c0-2 2-3 2-7Zm5 10q2 3 4 0M12 3V2"></path></svg><h3><?php echo $t( 'reason-2-title' ); ?></h3><p><?php echo $t( 'reason-2-text' ); ?></p></article>
<article><svg aria-hidden="true" class="icon" viewbox="0 0 24 24"><path d="M21 11a9 9 0 0 1-13 8l-6 2 2-6a9 9 0 1 1 17-4M8 11l3 3 5-6"></path></svg><h3><?php echo $t( 'reason-3-title' ); ?></h3><p><?php echo $t( 'reason-3-text' ); ?></p></article>
<article><svg aria-hidden="true" class="icon" viewbox="0 0 24 24"><path d="M7 5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0Zm15 14a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0ZM7 5h11a3.5 3.5 0 0 1 0 7H6a3.5 3.5 0 0 0 0 7h11"></path></svg><h3><?php echo $t( 'reason-4-title' ); ?></h3><p><?php echo $t( 'reason-4-text' ); ?></p></article>
</div>
</section>
<section class="solutions" id="solutions">
<div class="wrap"><div class="intro"><p class="eyebrow"><?php echo $t( 'solutions-eyebrow' ); ?></p><h2><?php echo $t( 'solutions-title' ); ?></h2><p class="sub"><?php echo $t( 'solutions-sub' ); ?></p></div>
<div aria-label="Choose what to track" class="switcher" role="group">
<button aria-controls="cases-0" aria-pressed="true" data-icon="vehicles"><?php echo $t( 'switch-1' ); ?></button><button aria-controls="cases-1" aria-pressed="false" data-icon="kids"><?php echo $t( 'switch-2' ); ?></button><button aria-controls="cases-2" aria-pressed="false" data-icon="pets"><?php echo $t( 'switch-3' ); ?></button>
</div>
<div class="cases" id="cases-0">
<div class="case-photo"><?php $sunset = false !== strpos( $src( 'case-1-image' ), 'rmg-solutions-vehicles-sunset' ); // urednikova slika ostaje svuda ?>
<picture><?php if ( $sunset ) : ?><source media="(max-width:767px)" srcset="<?php echo esc_url( rmg_media( 'rmg-solutions-vehicles-driveway.webp' )[0] ); ?>"><?php endif; ?><img alt="<?php echo esc_attr( $sunset ? 'Car tracked with a RouteMate GO GPS tracker' : $alt( 'case-1-image' ) ); ?>" loading="lazy" src="<?php echo esc_url( $src( 'case-1-image' ) ); ?>"/></picture><button type="button" class="case-pin" data-icon="vehicles" aria-label="View Vehicle GPS Tracker" aria-haspopup="dialog"></button></div>
<div class="questions">
<div class="case-question"><button aria-controls="case-answer-0" aria-expanded="true" type="button"><?php echo $t( 'case-1-q1' ); ?><i data-icon="plus"></i></button><div aria-hidden="false" class="pd-answer" id="case-answer-0"><div><p><?php echo $t( 'case-1-a1' ); ?></p></div></div></div>
<div class="case-question"><button aria-controls="case-answer-1" aria-expanded="false" type="button"><?php echo $t( 'case-1-q2' ); ?><i data-icon="plus"></i></button><div aria-hidden="true" class="pd-answer" id="case-answer-1" inert=""><div><p><?php echo $t( 'case-1-a2' ); ?></p></div></div></div>
<div class="case-question"><button aria-controls="case-answer-2" aria-expanded="false" type="button"><?php echo $t( 'case-1-q3' ); ?><i data-icon="plus"></i></button><div aria-hidden="true" class="pd-answer" id="case-answer-2" inert=""><div><p><?php echo $t( 'case-1-a3' ); ?></p></div></div></div>
</div>
</div>
<div class="cases" hidden="" id="cases-1">
<div class="case-photo"><img alt="<?php echo esc_attr( $alt( 'case-2-image' ) ); ?>" loading="lazy" src="<?php echo esc_url( $src( 'case-2-image' ) ); ?>"/><button type="button" class="case-pin" data-icon="kids" aria-label="View Kids GPS Tracker" aria-haspopup="dialog"></button></div>
<div class="questions">
<div class="case-question"><button aria-controls="case-answer-3" aria-expanded="true" type="button"><?php echo $t( 'case-2-q1' ); ?><i data-icon="plus"></i></button><div aria-hidden="false" class="pd-answer" id="case-answer-3"><div><p><?php echo $t( 'case-2-a1' ); ?></p></div></div></div>
<div class="case-question"><button aria-controls="case-answer-4" aria-expanded="false" type="button"><?php echo $t( 'case-2-q2' ); ?><i data-icon="plus"></i></button><div aria-hidden="true" class="pd-answer" id="case-answer-4" inert=""><div><p><?php echo $t( 'case-2-a2' ); ?></p></div></div></div>
<div class="case-question"><button aria-controls="case-answer-5" aria-expanded="false" type="button"><?php echo $t( 'case-2-q3' ); ?><i data-icon="plus"></i></button><div aria-hidden="true" class="pd-answer" id="case-answer-5" inert=""><div><p><?php echo $t( 'case-2-a3' ); ?></p></div></div></div>
</div>
</div>
<div class="cases" hidden="" id="cases-2">
<div class="case-photo"><img alt="<?php echo esc_attr( $alt( 'case-3-image' ) ); ?>" loading="lazy" src="<?php echo esc_url( $src( 'case-3-image' ) ); ?>"/><button type="button" class="case-pin" data-icon="pets" aria-label="View Pet GPS Tracker" aria-haspopup="dialog"></button></div>
<div class="questions">
<div class="case-question"><button aria-controls="case-answer-6" aria-expanded="true" type="button"><?php echo $t( 'case-3-q1' ); ?><i data-icon="plus"></i></button><div aria-hidden="false" class="pd-answer" id="case-answer-6"><div><p><?php echo $t( 'case-3-a1' ); ?></p></div></div></div>
<div class="case-question"><button aria-controls="case-answer-7" aria-expanded="false" type="button"><?php echo $t( 'case-3-q2' ); ?><i data-icon="plus"></i></button><div aria-hidden="true" class="pd-answer" id="case-answer-7" inert=""><div><p><?php echo $t( 'case-3-a2' ); ?></p></div></div></div>
<div class="case-question"><button aria-controls="case-answer-8" aria-expanded="false" type="button"><?php echo $t( 'case-3-q3' ); ?><i data-icon="plus"></i></button><div aria-hidden="true" class="pd-answer" id="case-answer-8" inert=""><div><p><?php echo $t( 'case-3-a3' ); ?></p></div></div></div>
</div>
</div>
</div>
</section>
<section aria-labelledby="tour-title" class="app-show" data-step="0" id="app">
<div class="tour-stage wrap">
<div class="app-text"><p class="eyebrow"><?php echo $t( 'app-eyebrow' ); ?></p><h2 id="tour-title"><?php echo $t( 'app-title' ); ?></h2></div>
<div class="tour-art">
<div aria-label="RouteMate GO app preview" class="tour-phone pro18 silver" role="group">
<div class="tour-screen">
<div class="ios-view ios-live">
<img alt="Map of five RouteMate GO trackers in Houston" src="<?php echo esc_url( $app ); ?>/map.webp"/>
<img alt="" class="live-base" src="<?php echo esc_url( $app ); ?>/streets.webp"/>
<button aria-label="Track vehicle" class="ios-marker" style="--x:30%;--y:55.5%"></button>
<button aria-label="Track Boromir" class="ios-marker" style="--x:58.2%;--y:27.9%"></button>
<button aria-label="Track Emma" class="ios-marker" style="--x:27%;--y:37.5%"></button>
<button aria-label="Track the cat" class="ios-marker" style="--x:79.9%;--y:50.4%"></button>
<button aria-label="Track Lucas" class="ios-marker" style="--x:62.8%;--y:72.3%"></button>
<button aria-label="Open device list" class="ios-devices"></button>
</div>
<div class="ios-view ios-history"></div>
<div class="ios-view ios-zone"></div>
<div class="ios-view ios-alert">
<img alt="RouteMate GO settings with Notification Alerts" src="<?php echo esc_url( $app ); ?>/settings.webp"/>
<div class="ios-banner"><i data-icon="shield"></i><span><b>RouteMate GO</b>Lucas left School.</span><small>now</small></div>
</div>
<div class="ios-extra" hidden="">
<img alt="RouteMate GO devices" src="<?php echo esc_url( $app ); ?>/devices.webp"/>
<button aria-label="View vehicle details" class="ios-sara"></button>
<button aria-label="Back to map" class="ios-back"></button>
<button aria-label="See location history" class="ios-history-link" hidden=""></button>
</div>
</div>
</div>
</div>
<div class="tour-switch">
<div class="tour-rail">
<button aria-label="Previous feature" class="tour-nav" data-icon="prev" disabled=""></button>
<div aria-label="Explore app features" class="tour-list" role="group">
<button aria-pressed="true"><span><?php echo $t( 'feature-1-title' ); ?></span><small><?php echo $t( 'feature-1-text' ); ?></small></button>
<button aria-pressed="false"><span><?php echo $t( 'feature-2-title' ); ?></span><small><?php echo $t( 'feature-2-text' ); ?></small></button>
<button aria-pressed="false"><span><?php echo $t( 'feature-3-title' ); ?></span><small><?php echo $t( 'feature-3-text' ); ?></small></button>
<button aria-pressed="false"><span><?php echo $t( 'feature-4-title' ); ?></span><small><?php echo $t( 'feature-4-text' ); ?></small></button>
</div>
<button aria-label="Next feature" class="tour-nav" data-icon="next"></button>
</div>
<p class="tour-description"><strong></strong> <span></span></p>
</div>
</div>
</section>
<section class="fleet" id="fleet">
<div class="fleet-photo"><video aria-hidden="true" autoplay="" data-src="<?php echo esc_url( $video ); ?>" data-src-mobile="<?php echo esc_url( $video_m ); ?>" loop="" muted="" playsinline="" poster="<?php echo esc_url( $poster ); ?>" preload="none"></video></div>
<div class="wrap"><div class="fleet-copy"><div class="intro"><p class="eyebrow"><?php echo $t( 'fleet-eyebrow' ); ?></p><h2><?php echo $t( 'fleet-title' ); ?></h2><p class="sub"><?php echo $t( 'fleet-sub' ); ?></p></div>
<a class="pill" href="<?php echo esc_url( $fleet ); ?>" rel="noopener" target="_blank"><?php echo $t( 'fleet-button' ); ?><svg aria-hidden="true" class="icon" viewbox="0 0 24 24"><path d="M6 18 18 6M6 6h12v12"></path></svg></a>
</div></div>
</section>
<section class="final-cta wrap" id="start-tracking">
<div aria-label="GPS trackers for kids, vehicles and pets" class="trio" role="img">
<div aria-hidden="true" class="tracker-orbits"><i></i><i></i><i></i></div>
<div class="tracker-float kids"><img alt="<?php echo esc_attr( $alt( 'device-kids' ) ); ?>" loading="lazy" src="<?php echo esc_url( $src( 'device-kids' ) ); ?>"/></div>
<div class="tracker-float vehicles"><img alt="<?php echo esc_attr( $alt( 'device-vehicles' ) ); ?>" loading="lazy" src="<?php echo esc_url( $src( 'device-vehicles' ) ); ?>"/></div>
<div class="tracker-float pets"><img alt="<?php echo esc_attr( $alt( 'device-pets' ) ); ?>" loading="lazy" src="<?php echo esc_url( $src( 'device-pets' ) ); ?>"/></div>
</div>
<div class="intro"><h2><?php echo $t( 'final-title' ); ?></h2><p class="sub"><?php echo $t( 'final-sub' ); ?></p></div>
<a class="pill" href="<?php echo esc_url( $shop ); ?>"><?php echo $t( 'final-button' ); ?></a>
</section>
<dialog class="rmh-product" aria-labelledby="rmh-product-title" tabindex="-1">
<button type="button" class="close round" data-icon="close" aria-label="Close"></button>
<div class="rmh-product__panel"></div>
</dialog>
</div>
