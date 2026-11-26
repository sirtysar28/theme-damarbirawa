<?php
/**
 * Damar Birawa V2 — functions & definitions
 *
 * @package Damarbirawa_V2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DBV2_VERSION', '2.2.0' );
define( 'DBV2_DIR', get_template_directory() );
define( 'DBV2_URI', get_template_directory_uri() );

/* ----------------------------------------------------------
 * Setup
 * -------------------------------------------------------- */
function dbv2_setup() {
	load_theme_textdomain( 'damarbirawa-v2', DBV2_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	/* Gambar */
	add_image_size( 'dbv2-card', 640, 420, true );
	add_image_size( 'dbv2-wide', 1280, 640, true );

	/* Menu */
	register_nav_menus( array(
		'primary' => __( 'Menu Utama (Header)', 'damarbirawa-v2' ),
		'footer'  => __( 'Menu Footer', 'damarbirawa-v2' ),
	) );
}
add_action( 'after_setup_theme', 'dbv2_setup' );

/* ----------------------------------------------------------
 * Konten width
 * -------------------------------------------------------- */
function dbv2_content_width() {
	$GLOBALS['content_width'] = 860;
}
add_action( 'after_setup_theme', 'dbv2_content_width', 0 );

/* ----------------------------------------------------------
 * Includes
 * -------------------------------------------------------- */
require DBV2_DIR . '/inc/template-tags.php';
require DBV2_DIR . '/inc/customizer.php';
require DBV2_DIR . '/inc/customizer-controls/class-dbv2-repeater-control.php';
require DBV2_DIR . '/inc/cpt.php';
require DBV2_DIR . '/inc/elementor.php';

/* ----------------------------------------------------------
 * Scripts & styles (frontend)
 * -------------------------------------------------------- */
function dbv2_scripts() {
	/* Google Fonts: Outfit (heading) + Open Sans (body) — sama seperti referensi */
	wp_enqueue_style(
		'dbv2-fonts',
		'https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Open+Sans:wght@400;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'dbv2-style', get_stylesheet_uri(), array(), DBV2_VERSION );
	wp_enqueue_style( 'dbv2-main', DBV2_URI . '/assets/css/main.css', array( 'dbv2-style' ), DBV2_VERSION );
	wp_style_add_data( 'dbv2-main', 'rtl', 'replace' );

	wp_enqueue_script( 'dbv2-main', DBV2_URI . '/assets/js/main.js', array(), DBV2_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	/* Data untuk JS */
	wp_localize_script( 'dbv2-main', 'DBV2', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'dbv2_scripts' );

/* Preconnect Google Fonts */
function dbv2_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'dbv2_resource_hints', 10, 2 );

/* ----------------------------------------------------------
 * Body class
 * -------------------------------------------------------- */
function dbv2_body_classes( $classes ) {
	$classes[] = 'dbv2-theme';
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'dbv2-no-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'dbv2_body_classes' );

/* Widget area (blog) */
function dbv2_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Sidebar Blog', 'damarbirawa-v2' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'Widget sidebar untuk halaman blog.', 'damarbirawa-v2' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'dbv2_widgets_init' );

/* ----------------------------------------------------------
 * Favicon custom (fallback jika Site Icon belum diisi)
 * -------------------------------------------------------- */
function dbv2_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	$favicon = get_theme_mod( 'dbv2_favicon' );
	if ( $favicon ) {
		echo '<link rel="icon" type="image/png" href="' . esc_url( $favicon ) . '">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( $favicon ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'dbv2_favicon' );

/* ----------------------------------------------------------
 * Customizer: variabel warna & font live
 * -------------------------------------------------------- */
function dbv2_css_variables() {
	$primary = get_theme_mod( 'dbv2_color_primary', '#205877' );
	$dark    = get_theme_mod( 'dbv2_color_dark', '#133046' );
	$accent  = get_theme_mod( 'dbv2_color_accent', '#ff9f00' );
	$blue    = get_theme_mod( 'dbv2_color_blue', '#046bd2' );

	$css  = ':root{';
	$css .= '--db-primary:' . sanitize_hex_color( $primary ) . ';';
	$css .= '--db-dark:' . sanitize_hex_color( $dark ) . ';';
	$css .= '--db-accent:' . sanitize_hex_color( $accent ) . ';';
	$css .= '--db-blue:' . sanitize_hex_color( $blue ) . ';';
	$css .= '}';

	wp_add_inline_style( 'dbv2-main', $css );
}
add_action( 'wp_enqueue_scripts', 'dbv2_css_variables', 20 );

/* ----------------------------------------------------------
 * Excerpt
 * -------------------------------------------------------- */
function dbv2_excerpt_length( $length ) {
	return is_admin() ? $length : 22;
}
add_filter( 'excerpt_length', 'dbv2_excerpt_length' );

function dbv2_excerpt_more( $more ) {
	return is_admin() ? $more : '&hellip;';
}
add_filter( 'excerpt_more', 'dbv2_excerpt_more' );
