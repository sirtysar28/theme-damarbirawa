<?php
/**
 * Damar Birawa V2 — Sanitize callbacks
 *
 * @package Damarbirawa_V2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Checkbox: 1 atau kosong. */
function dbv2_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true == $checked ) ? 1 : '';
}

/** Repeater: simpan sebagai JSON valid. */
function dbv2_sanitize_repeater( $json ) {
	$data = json_decode( wp_unslash( $json ), true );
	if ( ! is_array( $data ) ) {
		return wp_json_encode( array() );
	}
	$clean = array();
	foreach ( $data as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$c = array();
		foreach ( $row as $key => $value ) {
					$key = sanitize_key( $key );
			if ( is_string( $value ) ) {
				$value = sanitize_text_field( wp_unslash( $value ) );
			}
			$c[ $key ] = $value;
		}
		$clean[] = $c;
	}
	return wp_json_encode( $clean );
}

/** Mode homepage. */
function dbv2_sanitize_home_mode( $mode ) {
	return in_array( $mode, array( 'auto', 'customizer', 'page' ), true ) ? $mode : 'auto';
}

/** Tipe background hero. */
function dbv2_sanitize_hero_bg_type( $type ) {
	return in_array( $type, array( 'gradient', 'image', 'video' ), true ) ? $type : 'gradient';
}

/** Opasitas overlay 0–0.95. */
function dbv2_sanitize_opacity( $value ) {
	$value = (float) $value;
	if ( $value < 0 ) {
		return 0;
	}
	return ( $value > 0.95 ) ? 0.95 : round( $value, 2 );
}
