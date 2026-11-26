<?php
/**
 * Damar Birawa V2 — Custom Post Type "Proyek" (portofolio)
 * Nama CPT sama dengan versi 1 agar konten tetap terbaca saat pindah theme.
 *
 * @package Damarbirawa_V2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dbv2_register_cpt() {

	register_post_type( 'proyek', array(
		'labels' => array(
			'name'          => __( 'Proyek', 'damarbirawa-v2' ),
			'singular_name' => __( 'Proyek', 'damarbirawa-v2' ),
			'add_new_item'  => __( 'Tambah Proyek', 'damarbirawa-v2' ),
			'edit_item'     => __( 'Edit Proyek', 'damarbirawa-v2' ),
			'all_items'     => __( 'Semua Proyek', 'damarbirawa-v2' ),
		),
		'public'             => true,
		'has_archive'        => true,
		'menu_icon'          => 'dashicons-portfolio',
		'menu_position'      => 21,
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'elementor' ),
		'rewrite'            => array( 'slug' => 'proyek' ),
		'show_in_rest'       => true,
	) );

	register_taxonomy( 'lokasi_proyek', 'proyek', array(
		'labels' => array(
			'name'          => __( 'Lokasi Proyek', 'damarbirawa-v2' ),
			'singular_name' => __( 'Lokasi Proyek', 'damarbirawa-v2' ),
		),
		'hierarchical'  => true,
		'public'        => true,
		'show_admin_column' => true,
		'show_in_rest'  => true,
		'rewrite'       => array( 'slug' => 'lokasi-proyek' ),
	) );
}
add_action( 'init', 'dbv2_register_cpt' );
