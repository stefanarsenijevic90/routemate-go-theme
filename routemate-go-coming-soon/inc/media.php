<?php
/**
 * Slike i videi po imenu (rmg-*): prvo Media Library (tamo se uređuje alt), a dok nisu uploadovani kopija iz teme.
 */
defined( 'ABSPATH' ) || exit;

function rmg_media_id( $file ) {
	static $cache = array();
	if ( ! isset( $cache[ $file ] ) ) {
		global $wpdb;
		$cache[ $file ] = (int) $wpdb->get_var( $wpdb->prepare( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND ( meta_value = %s OR meta_value LIKE %s ) ORDER BY post_id DESC LIMIT 1",
			$file,
			'%/' . $wpdb->esc_like( $file )
		) );
	}
	return $cache[ $file ];
}

/* array( url, alt ). Za video bez upload-a vraća prazan url (videi nisu u temi). */
function rmg_media( $file, $alt = '' ) {
	$id = rmg_media_id( $file );
	if ( $id ) {
		$own = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		return array( wp_get_attachment_url( $id ), '' !== $own ? $own : $alt );
	}
	$path = "assets/img/media/$file";
	return array( is_readable( get_theme_file_path( $path ) ) ? get_theme_file_uri( $path ) : '', $alt );
}

/* Slika iz bloka: ako je to naša rmg-* slika, uzmi verziju iz Media Library; ako ju je urednik zamenio, ostaje njegova. */
function rmg_block_img( $src, $alt ) {
	$file = wp_basename( strtok( (string) $src, '?' ) );
	return 0 === strpos( $file, 'rmg-' ) ? rmg_media( $file, $alt ) : array( $src, $alt );
}
