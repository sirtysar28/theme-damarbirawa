<?php
/**
 * Damar Birawa V2 — Template tags & helper tampilan
 *
 * @package Damarbirawa_V2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ----------------------------------------------------------
 * Ikon SVG (inline, stroke ala referensi)
 * -------------------------------------------------------- */
function dbv2_icons() {
	return array(
		'document' => '<path d="M14 3v5h5M6 3h9l5 5v13H6z"/><path d="M9 13h7M9 17h5"/>',
		'traffic'  => '<circle cx="12" cy="6" r="2"/><circle cx="6" cy="17" r="2"/><circle cx="18" cy="17" r="2"/><path d="M12 8v3m0 0-4.5 4M12 11l4.5 4"/>',
		'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'ruler'    => '<path d="M3 15 15 3l6 6L9 21zM7 11l2 2m2-6 2 2m2-6 2 2"/>',
		'map'      => '<path d="m9 4 6 2 6-2v14l-6 2-6-2-6 2V6zM9 4v14m6-12v14"/>',
		'map-pin'  => '<path d="M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'badge'    => '<circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 7 5-2.5L17 21l-1.5-7"/>',
		'health'   => '<path d="M12 5v14M5 12h14"/>',
		'building' => '<path d="M4 21V7l8-4 8 4v14M9 21v-4h6v4M9 10h.01M15 10h.01M9 13h.01M15 13h.01"/>',
		'fire'     => '<path d="M12 3s5 4 5 9a5 5 0 0 1-10 0c0-2 1-3.5 2-4.5 0 2 1 3 2 3s1-1 1-2.5S12 3 12 3z"/>',
		'bolt'     => '<path d="M13 2 4 14h6l-1 8 9-12h-6z"/>',
		'scanner'  => '<path d="M3 8V5a2 2 0 0 1 2-2h3M21 8V5a2 2 0 0 0-2-2h-3M3 16v3a2 2 0 0 0 2 2h3m13-5v3a2 2 0 0 1-2 2h-3M7 12h10"/>',
		'leaf'     => '<path d="M5 19C5 9 13 4 21 4c0 8-5 16-15 16zM5 19c2-5 6-9 10-11"/>',
		'factory'  => '<path d="M3 21V10l5 3V10l5 3V10l5 3v8zM7 21v-4"/>',
		'recycle'  => '<path d="M7 19H4l3-6m10 6h3l-3-6m-7 3 3-5-3-5-3 5"/>',
		'shield'   => '<path d="M12 3 4 6v6c0 5 8 9 8 9s8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
		'home'     => '<path d="m3 11 9-8 9 8M5 9.5V21h14V9.5M9 21v-6h6v6"/>',
		'cube'     => '<path d="M12 2 3 7v10l9 5 9-5V7zM3 7l9 5m0 0 9-5m-9 5v10"/>',
		'pen'      => '<path d="m3 21 4-1L20 7l-3-3L4 17zM14 6l3 3"/>',
		'users'    => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.5-3.5 3-5.5 6.5-5.5s6 2 6.5 5.5M16 4.6a3.5 3.5 0 0 1 0 6.8m1.5 3.3c2.5.7 4 2.4 4.4 5.3"/>',
		'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
		'chart'    => '<path d="M4 20V4m0 16h16M8 17v-5m4 5V8m4 9v-7"/>',
		'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'pin'      => '<path d="M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'chat'     => '<path d="M21 12a8 8 0 0 1-11.6 7.2L4 21l1.8-5.4A8 8 0 1 1 21 12z"/>',
		'check'    => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
	);
}

/** Daftar ikon untuk pilihan Customizer. */
function dbv2_icon_choices() {
	$labels = array(
		'document' => 'Dokumen', 'traffic' => 'Lalu Lintas (Andalalin)', 'search' => 'Pencarian/Audit',
		'ruler' => 'Penggaris/Desain', 'map' => 'Peta/Siteplan', 'map-pin' => 'Lokasi/Tata Ruang',
		'badge' => 'Sertifikat', 'health' => 'Kesehatan/Higiene', 'building' => 'Gedung',
		'fire' => 'Damkar', 'bolt' => 'Listrik/SLO', 'scanner' => 'NDT/Inspeksi',
		'leaf' => 'Lingkungan', 'factory' => 'Emisi/Industri', 'recycle' => 'Limbah/Recycle',
		'shield' => 'Perlindungan/Legalitas', 'home' => 'Rumah', 'cube' => '3D/Model',
		'pen' => 'Arsitek', 'users' => 'Tim/Pendampingan', 'clock' => 'Waktu/Cepat',
		'chart' => 'Grafik/Transparan', 'phone' => 'Telepon', 'mail' => 'Email',
		'pin' => 'Pin Lokasi', 'chat' => 'Konsultasi', 'check' => 'Ceklis',
	);
	return $labels;
}

/** Cetak ikon SVG. */
function dbv2_icon( $name, $size = 24 ) {
	$icons = dbv2_icons();
	$path  = isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['check'];
	printf(
		'<svg class="dbv2-icon" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%2$s</svg>',
		(int) $size,
		$path // phpcs:ignore WordPress.Security.EscapeOutput
	);
}

/* ----------------------------------------------------------
 * Ikon sosial media
 * -------------------------------------------------------- */
function dbv2_social_icon( $network ) {
	$paths = array(
		'facebook'  => '<path d="M14 8h2.5V4.5H14c-2.2 0-4 1.8-4 4v2H7.5V14H10v6h3.5v-6h2.5l.5-3.5h-3v-1.5c0-.55.45-1 1-1z"/>',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="4.5"/><circle cx="12" cy="12" r="3.8"/><circle cx="17" cy="7" r=".9" fill="currentColor" stroke="none"/>',
		'twitter'   => '<path d="M4 4l7.1 9.3L4.4 20h2.2l5.5-5.5L16.5 20H20l-7.4-9.7L18.9 4h-2.2l-4.9 5L8 4z"/>',
		'linkedin'  => '<rect x="3.5" y="3.5" width="17" height="17" rx="2.5"/><path d="M7.5 10v7M7.5 7.2v.1M11.5 17v-4a2 2 0 0 1 4 0v4"/>',
		'youtube'   => '<rect x="2.5" y="6" width="19" height="12" rx="3"/><path d="m10.5 9.5 4.5 2.5-4.5 2.5z" fill="currentColor"/>',
		'tiktok'    => '<path d="M14 3v10.5a3 3 0 1 1-3-3M14 3c.3 2.2 1.8 3.8 4 4"/>',
		'whatsapp'  => '<path d="M12 3a9 9 0 0 0-7.8 13.5L3 21l4.7-1.2A9 9 0 1 0 12 3z"/><path d="M8.8 8.6c.6-.4 1.2 1.2 1.5 1.8.1.3-.4.8-.6 1.1-.2.3 1 2 2.6 2.7.3.1.7-.6 1-.7.6-.2 2 .7 1.7 1.3-.5 1-1.8 1.6-2.8 1.3-2.4-.7-4.6-3-5.2-5.4-.2-.9.4-1.7 1.8-2.1z"/>',
	);
	$p = isset( $paths[ $network ] ) ? $paths[ $network ] : $paths['facebook'];
	printf(
		'<svg class="dbv2-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>',
		$p // phpcs:ignore WordPress.Security.EscapeOutput
	);
}

/* ----------------------------------------------------------
 * Logo situs (dengan fallback nama situs)
 * -------------------------------------------------------- */
function dbv2_site_logo() {
	echo '<div class="dbv2-brand">';
	if ( has_custom_logo() ) {
		the_custom_logo();
	} else {
		echo '<a class="dbv2-logo-text" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( get_bloginfo( 'name' ) ) . '</a>';
	}
	if ( get_theme_mod( 'dbv2_tagline_show', 1 ) ) {
		$tagline = get_theme_mod( 'dbv2_tagline_text', 'Konsultan Perizinan Terpercaya' );
		if ( $tagline ) {
			echo '<span class="dbv2-brand-tagline">' . esc_html( $tagline ) . '</span>';
		}
	}
	echo '</div>';
}

/* ----------------------------------------------------------
 * Konversi hex → rgba
 * -------------------------------------------------------- */
function dbv2_hex_to_rgba( $hex, $opacity = 1 ) {
	$hex = is_string( $hex ) ? trim( $hex ) : '';
	if ( ! preg_match( '/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $hex ) ) {
		$hex = '#133046';
	}
	$hex = ltrim( $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	$rgb = array_map( 'hexdec', str_split( $hex, 2 ) );
	return sprintf( 'rgba(%d, %d, %d, %s)', $rgb[0], $rgb[1], $rgb[2], (float) $opacity );
}

/** Ambil ID video YouTube dari berbagai format URL (false jika bukan YouTube). */
function dbv2_get_youtube_id( $url ) {
	if ( ! preg_match( '#(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})#', $url, $m ) ) {
		return false;
	}
	return $m[1];
}

/* ----------------------------------------------------------
 * Link WhatsApp helper
 * -------------------------------------------------------- */
function dbv2_wa_url( $text = '' ) {
	$number = preg_replace( '/\D/', '', dbv2_get( 'dbv2_wa_number' ) );
	$msg    = $text ? $text : dbv2_get( 'dbv2_wa_message' );
	return 'https://wa.me/' . $number . '?text=' . rawurlencode( $msg );
}

/* ----------------------------------------------------------
 * Header section standar (eyebrow + judul + sub)
 * -------------------------------------------------------- */
function dbv2_section_header( $eyebrow, $title, $sub = '', $center = true ) {
	echo '<div class="dbv2-section-head' . ( $center ? ' is-center' : '' ) . '">';
	if ( $eyebrow ) {
		echo '<span class="dbv2-eyebrow">' . esc_html( $eyebrow ) . '</span>';
	}
	if ( $title ) {
		echo '<h2 class="dbv2-section-title">' . esc_html( $title ) . '</h2>';
	}
	if ( $sub ) {
		echo '<p class="dbv2-section-sub">' . esc_html( $sub ) . '</p>';
	}
	echo '</div>';
}

/* ----------------------------------------------------------
 * Kartu artikel (dipakai blog & arsip)
 * -------------------------------------------------------- */
function dbv2_post_card() {
	?>
	<article <?php post_class( 'dbv2-card-post' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<a class="dbv2-card-post-thumb" href="<?php the_permalink(); ?>">
				<?php the_post_thumbnail( 'dbv2-card' ); ?>
				<?php
				$cats = get_the_category();
				if ( $cats ) {
					echo '<span class="dbv2-card-post-cat">' . esc_html( $cats[0]->name ) . '</span>';
				}
				?>
			</a>
		<?php endif; ?>
		<div class="dbv2-card-post-body">
			<div class="dbv2-card-post-meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			</div>
			<h3 class="dbv2-card-post-title">
				<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
			</h3>
			<p class="dbv2-card-post-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
			<a class="dbv2-card-post-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Baca Selengkapnya', 'damarbirawa-v2' ); ?> <span aria-hidden="true">&rarr;</span></a>
		</div>
	</article>
	<?php
}

/* ----------------------------------------------------------
 * Nav fallback bila menu belum dibuat
 * -------------------------------------------------------- */
function dbv2_nav_fallback() {
	echo '<ul class="dbv2-menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Beranda', 'damarbirawa-v2' ) . '</a></li>';
	echo '<li><a href="#layanan">' . esc_html__( 'Layanan', 'damarbirawa-v2' ) . '</a></li>';
	echo '<li><a href="#profil">' . esc_html__( 'Tentang Kami', 'damarbirawa-v2' ) . '</a></li>';
	echo '<li><a href="#blog">' . esc_html__( 'Blog', 'damarbirawa-v2' ) . '</a></li>';
	echo '<li><a href="#kontak">' . esc_html__( 'Kontak', 'damarbirawa-v2' ) . '</a></li>';
	echo '</ul>';
}

/* ----------------------------------------------------------
 * Breadcrumb sederhana
 * -------------------------------------------------------- */
function dbv2_breadcrumb() {
	if ( is_front_page() || is_home() ) {
		return;
	}
	echo '<nav class="dbv2-breadcrumb" aria-label="breadcrumb"><div class="dbv2-container"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Beranda', 'damarbirawa-v2' ) . '</a>';
	if ( is_singular() ) {
		echo ' <span>/</span> <span>' . esc_html( wp_trim_words( get_the_title(), 6 ) ) . '</span>';
	} elseif ( is_archive() ) {
		echo ' <span>/</span> <span>' . esc_html( wp_strip_all_tags( get_the_archive_title() ) ) . '</span>';
	} elseif ( is_search() ) {
		echo ' <span>/</span> <span>' . esc_html__( 'Hasil Pencarian', 'damarbirawa-v2' ) . '</span>';
	}
	echo '</div></nav>';
}
