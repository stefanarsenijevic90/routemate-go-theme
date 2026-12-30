<?php
/**
 * Contact: CF7 forma, mejlovi, Flamingo i draft stranica.
 * Forma i stranica se prave samo ako ne postoje; postojeće se nikad ne prepisuju.
 */
defined( 'ABSPATH' ) || exit;

const RMG_FORM_TITLE = 'RouteMate GO Contact';
const RMG_PAGES_REV  = '1';
/* Privremeno RouteMate adresa (nema još sandučeta na routemate-go.us). Kad se promeni, izmeniti i u CF7 → Mail i Mail (2). */
const RMG_CONTACT_EMAIL = 'marketing@routemate.us';

function rmg_contact_form_markup() {
	return <<<'FORM'
<div class="rm-row">
<label class="rm-field">[text* full-name maxlength:80 autocomplete:name placeholder " "]<span class="rm-field__label">Full name</span></label>
<label class="rm-field">[email* your-email maxlength:120 autocomplete:email placeholder " "]<span class="rm-field__label">Email address</span></label>
</div>
<div class="rm-row">
<label class="rm-field">[tel phone maxlength:30 autocomplete:tel placeholder " "]<span class="rm-field__label">Phone number</span></label>
<div class="rm-field rm-field--select">[select* reason first_as_label "Reason for contact" "Buying a tracker" "Customer support" "Partnership" "Other"]</div>
</div>
<label class="rm-field rm-field--message">[textarea* message maxlength:3000 placeholder " "]<span class="rm-field__label">Write your message</span></label>
<div class="rm-hp" aria-hidden="true">[text website tabindex:-1 autocomplete:off]</div>
<div class="rm-submit">[submit "Send message"]</div>
FORM;
}

function rmg_mail_body( $file ) {
	$html = file_get_contents( get_theme_file_path( 'inc/mail/' . $file ) ); // phpcs:ignore
	return str_replace( '{{logo}}', esc_url( get_theme_file_uri( 'assets/img/logo-email.png' ) ), $html );
}

function rmg_create_contact_form() {
	// find() umesto wpcf7_get_contact_form_by_title(): ta funkcija postavlja formu kao "trenutnu",
	// pa CF7 na Contact Forms otvara editor umesto liste.
	if ( ! function_exists( 'wpcf7_save_contact_form' ) || WPCF7_ContactForm::find( array( 'title' => RMG_FORM_TITLE, 'posts_per_page' => 1 ) ) ) {
		return;
	}
	$sender = '[_site_title] <' . RMG_CONTACT_EMAIL . '>';
	wpcf7_save_contact_form( array(
		'title'               => RMG_FORM_TITLE,
		'form'                => rmg_contact_form_markup(),
		'mail'                => array(
			'subject'            => '[reason] – [full-name]',
			'sender'             => $sender,
			'recipient'          => RMG_CONTACT_EMAIL,
			'additional_headers' => 'Reply-To: [your-email]',
			'body'               => rmg_mail_body( 'admin.html' ),
			'use_html'           => true,
			'exclude_blank'      => false,
		),
		'mail_2'              => array(
			'active'             => true,
			'subject'            => 'We received your message',
			'sender'             => $sender,
			'recipient'          => '[your-email]',
			'additional_headers' => 'Reply-To: ' . RMG_CONTACT_EMAIL,
			'body'               => rmg_mail_body( 'user.html' ),
			'use_html'           => true,
		),
		'additional_settings' => implode( "\n", array(
			'flamingo_email: "[your-email]"',
			'flamingo_name: "[full-name]"',
			'flamingo_subject: "[reason] – [full-name]"',
		) ),
	) );
}

function rmg_create_contact_page() {
	if ( get_page_by_path( 'contact' ) ) {
		return;
	}
	ob_start();
	include get_theme_file_path( 'patterns/contact.php' );
	wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'draft',
		'post_title'   => 'Contact',
		'post_name'    => 'contact',
		'post_content' => trim( ob_get_clean() ),
	) );
}

add_action( 'admin_init', function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	rmg_create_contact_form(); // čeka da CF7 bude aktivan
	// phpcs:ignore WordPress.Security.NonceVerification
	if ( get_option( 'rmg_pages_rev' ) !== RMG_PAGES_REV || isset( $_GET['rm_create_pages'] ) ) {
		rmg_create_contact_page();
		update_option( 'rmg_pages_rev', RMG_PAGES_REV, false );
	}
} );

add_filter( 'wpcf7_autop_or_not', function ( $autop ) {
	$form = function_exists( 'wpcf7_get_current_contact_form' ) ? wpcf7_get_current_contact_form() : null;
	return ( $form && RMG_FORM_TITLE === $form->title() ) ? false : $autop;
} );

/* U HTML mejlu novi redovi iz poruke ostaju novi redovi. */
add_filter( 'wpcf7_mail_tag_replaced', function ( $replaced, $submitted, $html, $tag ) {
	return ( $html && 'message' === $tag->field_name() ) ? nl2br( $replaced ) : $replaced;
}, 10, 4 );

/* Honeypot polje se ne čuva u Flamingu. */
add_filter( 'wpcf7_flamingo_inbound_message_parameters', function ( $args ) {
	unset( $args['fields']['website'] );
	return $args;
} );

/* Honeypot: čovek ne vidi polje "website"; bot ga popuni. */
add_filter( 'wpcf7_spam', function ( $spam ) {
	// phpcs:ignore WordPress.Security.NonceVerification
	return $spam || ! empty( $_POST['website'] );
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( rmg_is_coming_soon() || ! is_page( 'contact' ) ) {
		return;
	}
	wp_enqueue_style( 'rmg-contact', get_theme_file_uri( 'assets/css/contact.css' ), array( 'rmg-shop' ), RMG_VER );
	wp_enqueue_script( 'rmg-contact', get_theme_file_uri( 'assets/js/contact.js' ), array(), RMG_VER, true );
}, 30 );

require get_theme_file_path( 'inc/editor-contact.php' );
