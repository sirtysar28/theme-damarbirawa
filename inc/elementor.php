<?php
/**
 * Damar Birawa V2 — Dukungan Elementor
 *
 * @package Damarbirawa_V2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Apakah Elementor aktif?
 */
function dbv2_elementor_active() {
	return did_action( 'elementor/loaded' ) || class_exists( '\Elementor\Plugin' );
}

/**
 * Apakah post/halaman dibangun dengan Elementor?
 */
function dbv2_is_elementor( $post_id = null ) {
	if ( ! dbv2_elementor_active() ) {
		return false;
	}
	if ( null === $post_id ) {
		$post_id = get_the_ID();
	}
	if ( ! $post_id ) {
		return false;
	}
	return \Elementor\Plugin::$instance->documents->get( $post_id ) && \Elementor\Plugin::$instance->documents->get( $post_id )->is_built_with_elementor();
}

/**
 * Apakah Elementor Pro Theme Builder memiliki lokasi header/footer?
 */
function dbv2_elementor_has_location( $location ) {
	if ( ! class_exists( '\ElementorPro\Modules\ThemeBuilder\Module' ) ) {
		return false;
	}
	$locations = \ElementorPro\Modules\ThemeBuilder\Module::instance()->get_locations_manager()->get_locations();
	// Cek apakah ada dokumen yang menempati lokasi tersebut.
	if ( class_exists( '\ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager' ) ) {
		$manager = \ElementorPro\Modules\ThemeBuilder\Module::instance()->get_locations_manager();
		if ( method_exists( $manager, 'get_excluded_locations' ) ) {
			return ! in_array( $location, $manager->get_excluded_locations(), true );
		}
	}
	return array_key_exists( $location, (array) $locations );
}

/**
 * Daftarkan lokasi theme builder Elementor.
 */
function dbv2_register_elementor_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'dbv2_register_elementor_locations' );

/**
 * Dukungan fitur Elementor.
 */
function dbv2_elementor_support() {
	add_theme_support( 'elementor' );
}
add_action( 'after_setup_theme', 'dbv2_elementor_support' );

/**
 * Mode tampilan homepage.
 *
 * auto       → section customizer, tapi menyerah bila halaman depan dibangun Elementor.
 * customizer → selalu section customizer.
 * page       → konten halaman (untuk membangun penuh dengan Elementor).
 */
function dbv2_home_mode() {
	$mode = get_theme_mod( 'dbv2_home_mode', 'auto' );

	if ( 'page' === $mode ) {
		return 'page';
	}
	if ( 'customizer' === $mode ) {
		return 'customizer';
	}

	/* auto */
	$front_id = (int) get_option( 'page_on_front' );
	if ( $front_id && dbv2_is_elementor( $front_id ) ) {
		return 'page';
	}
	return 'customizer';
}
