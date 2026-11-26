<?php
/**
 * Damar Birawa V2 — Customizer
 * Semua section homepage dapat dikelola dari Appearance → Customize.
 *
 * @package Damarbirawa_V2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ----------------------------------------------------------
 * Helper: nilai default
 * -------------------------------------------------------- */
function dbv2_defaults() {
	return array(
		/* Kontak */
		'dbv2_phone'       => '0812-3456-7890',
		'dbv2_email'       => 'info@damarbirawa.com',
		'dbv2_address'     => 'Jl. Damar Birawa, Kotagede, Yogyakarta',
		'dbv2_wa_number'   => '6281234567890',
		'dbv2_wa_message'  => 'Halo Damar Birawa, saya ingin konsultasi perizinan.',

		/* Topbar */
		'dbv2_topbar_show' => 1,

		/* Header */
		'dbv2_nav_cta_text' => 'Konsultasi Gratis',
		'dbv2_nav_cta_link' => '#kontak',

		/* Hero */
		'dbv2_hero_badge'    => 'Konsultan Utama',
		'dbv2_hero_title'    => 'Solusi Terintegrasi Untuk',
		'dbv2_hero_subtitle' => 'Kami membantu proses perizinan Anda dari perencanaan hingga sertifikat terbit — cepat, aman, dan sesuai regulasi.',
		'dbv2_hero_btn1_text' => 'Konsultasi Gratis',
		'dbv2_hero_btn1_link' => '#kontak',
		'dbv2_hero_btn2_text' => 'Company Profile',
		'dbv2_hero_btn2_link' => '#profil',

		/* Section headers */
		'dbv2_services_title'    => 'Layanan Kami',
		'dbv2_services_subtitle' => 'Layanan lengkap perizinan bangunan dan lingkungan dalam satu pintu.',
		'dbv2_about_title'       => 'Melayani Konsultan dari Segala Perizinan Bangunan',
		'dbv2_about_content'     => "Kami, <strong>PT Damar Birawa</strong>, bangga menjadi mitra terpercaya Anda dalam memudahkan segala urusan perizinan, terutama Perizinan Bangunan dan Perizinan Lingkungan.\n\nSebagai konsultan perizinan terkemuka, kami berkomitmen menyediakan layanan terbaik — membantu Anda menavigasi kompleksitas proses perizinan bangunan gedung hingga sertifikat terbit.",
		'dbv2_steps_title'       => 'Tahapan Pengurusan Izin',
		'dbv2_faq_title'         => 'Pertanyaan yang Sering Diajukan',
		'dbv2_blog_title'        => 'Baca Artikel Terbaru',
		'dbv2_portfolio_title'   => 'Proyek & Portofolio',
		'dbv2_locations_title'   => 'Lokasi Kantor Kami',
		'dbv2_quote_title'       => 'Dapatkan Penawaran Khusus!',
		'dbv2_cta_title'         => 'Butuh tanya-tanya lebih lanjut? Konsultasi Aja Gratis!',
		'dbv2_clients_title'     => 'Dipercaya oleh Klien Kami',

		/* Blog */
		'dbv2_blog_count' => 3,

		/* Urutan section */
		'dbv2_section_order' => 'hero,clients,services,quote,about,steps,portfolio,faq,blog,cta,locations',

		/* Footer */
		'dbv2_footer_about'  => 'Kami membantu proses perizinan PBG dan SLF dari perencanaan hingga pemenuhan regulasi, agar setiap langkah Anda sesuai aturan dan tepat waktu.',
		'dbv2_footer_copy'   => '© {year} {site}. Seluruh hak cipta dilindungi.',

		/* WhatsApp float */
		'dbv2_wa_float_show' => 1,

		/* Homepage mode */
		'dbv2_home_mode' => 'auto',
	);
}

function dbv2_get( $key ) {
	$defaults = dbv2_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/** Dekode nilai repeater JSON menjadi array (fallback ke default theme bila belum disimpan). */
function dbv2_items( $key ) {
	$raw = get_theme_mod( $key );
	if ( empty( $raw ) ) {
		$raw = dbv2_repeater_default( $key );
	}
	$arr = json_decode( is_string( $raw ) ? $raw : '', true );
	return is_array( $arr ) ? $arr : array();
}

/** Urutan section homepage. */
function dbv2_section_order() {
	$default = dbv2_defaults()['dbv2_section_order'];
	$raw     = get_theme_mod( 'dbv2_section_order', $default );
	$ids     = array_filter( array_map( 'trim', explode( ',', $raw ) ) );
	if ( empty( $ids ) ) {
		$ids = array_filter( array_map( 'trim', explode( ',', $default ) ) );
	}
	return $ids;
}

/** Apakah section aktif? */
function dbv2_section_on( $key ) {
	return (bool) get_theme_mod( 'dbv2_show_' . $key, 1 );
}

/**
 * Default item repeater — dipakai add_setting Customizer DAN fallback
 * frontend agar konten tampil sebelum user menyimpan apa pun.
 */
function dbv2_repeater_default( $key ) {
	$defaults = array(
		'dbv2_hero_words' => wp_json_encode( array(
			array( 'word' => 'Persetujuan Bangunan Gedung (PBG)' ),
			array( 'word' => 'Sertifikat Laik Fungsi (SLF)' ),
			array( 'word' => 'Sertifikat Laik Operasi (SLO)' ),
			array( 'word' => 'RKK / SKK Damkar' ),
			array( 'word' => 'PKKPR' ),
			array( 'word' => 'Site Plan' ),
			array( 'word' => 'KRK / IRK' ),
			array( 'word' => 'Building Assessment' ),
			array( 'word' => 'Non Destructive Testing' ),
		) ),
		'dbv2_hero_pills' => wp_json_encode( array(
			array( 'pill' => 'PBG' ), array( 'pill' => 'SLF' ), array( 'pill' => 'KRK / IRK' ),
			array( 'pill' => 'PKKPR' ), array( 'pill' => 'SITE PLAN' ), array( 'pill' => 'SKK / RKK DAMKAR' ),
			array( 'pill' => 'SLO PLN' ), array( 'pill' => 'BUILDING ASSESSMENT' ), array( 'pill' => 'NON DESTRUCTIVE TESTING' ),
			array( 'pill' => 'SBKBG' ), array( 'pill' => 'SLHS' ), array( 'pill' => 'HACCP' ),
		) ),
		'dbv2_clients' => wp_json_encode( array(
			array( 'name' => 'Citra Living', 'image' => DBV2_URI . '/assets/img/clients/citra-living.svg', 'link' => '' ),
			array( 'name' => 'Citra Towers', 'image' => DBV2_URI . '/assets/img/clients/citra-towers.svg', 'link' => '' ),
			array( 'name' => 'Fresh Market PIK', 'image' => DBV2_URI . '/assets/img/clients/fresh-market-pik.svg', 'link' => '' ),
			array( 'name' => 'The Bellezza Permata Hijau', 'image' => DBV2_URI . '/assets/img/clients/the-bellezza-permata-hijau.svg', 'link' => '' ),
			array( 'name' => 'Mediterania Marina Residences', 'image' => DBV2_URI . '/assets/img/clients/mediterania-marina-residences.svg', 'link' => '' ),
			array( 'name' => 'Green Lake Sunter', 'image' => DBV2_URI . '/assets/img/clients/green-lake-sunter.svg', 'link' => '' ),
			array( 'name' => 'Grand Palace', 'image' => DBV2_URI . '/assets/img/clients/grand-palace.svg', 'link' => '' ),
			array( 'name' => 'RDTX Tower', 'image' => DBV2_URI . '/assets/img/clients/rdtx-tower.svg', 'link' => '' ),
			array( 'name' => 'Casa Grande Residence', 'image' => DBV2_URI . '/assets/img/clients/casa-grande-residence.svg', 'link' => '' ),
			array( 'name' => 'RS THT Bedah Proklamasi', 'image' => DBV2_URI . '/assets/img/clients/rs-tht-bedah-proklamasi.svg', 'link' => '' ),
			array( 'name' => 'Sahid Sudirman Center', 'image' => DBV2_URI . '/assets/img/clients/sahid-sudirman-center.svg', 'link' => '' ),
			array( 'name' => 'Pakuwon Tower', 'image' => DBV2_URI . '/assets/img/clients/pakuwon-tower.svg', 'link' => '' ),
			array( 'name' => 'Southern Lake Residences', 'image' => DBV2_URI . '/assets/img/clients/southern-lake-residences.svg', 'link' => '' ),
			array( 'name' => 'Northern Park Residences', 'image' => DBV2_URI . '/assets/img/clients/northern-park-residences.svg', 'link' => '' ),
			array( 'name' => 'Kalibata City', 'image' => DBV2_URI . '/assets/img/clients/kalibata-city.svg', 'link' => '' ),
			array( 'name' => 'The Lavande Residences', 'image' => DBV2_URI . '/assets/img/clients/the-lavande-residences.svg', 'link' => '' ),
			array( 'name' => 'The Residences at Dharmawangsa', 'image' => DBV2_URI . '/assets/img/clients/the-residences-at-dharmawangsa.svg', 'link' => '' ),
			array( 'name' => 'Emporium Pluit Mall', 'image' => DBV2_URI . '/assets/img/clients/emporium-pluit-mall.svg', 'link' => '' ),
			array( 'name' => 'Metro Park Residence', 'image' => DBV2_URI . '/assets/img/clients/metro-park-residence.svg', 'link' => '' ),
			array( 'name' => 'Gading Mediterania Residences', 'image' => DBV2_URI . '/assets/img/clients/gading-mediterania-residences.svg', 'link' => '' ),
			array( 'name' => 'Gading Nias Residence', 'image' => DBV2_URI . '/assets/img/clients/gading-nias-residence.svg', 'link' => '' ),
			array( 'name' => 'Grand Emerald Apartment', 'image' => DBV2_URI . '/assets/img/clients/grand-emerald-apartment.svg', 'link' => '' ),
			array( 'name' => 'RS Grha Kedoya', 'image' => DBV2_URI . '/assets/img/clients/rs-grha-kedoya.svg', 'link' => '' ),
			array( 'name' => 'Central Park Residences', 'image' => DBV2_URI . '/assets/img/clients/central-park-residences.svg', 'link' => '' ),
			array( 'name' => 'CBD Pluit', 'image' => DBV2_URI . '/assets/img/clients/cbd-pluit.svg', 'link' => '' ),
			array( 'name' => 'Bassura City', 'image' => DBV2_URI . '/assets/img/clients/bassura-city.svg', 'link' => '' ),
			array( 'name' => 'Mediterania Garden Residences 2', 'image' => DBV2_URI . '/assets/img/clients/mediterania-garden-residences-2.svg', 'link' => '' ),
			array( 'name' => 'Hotel Kristal', 'image' => DBV2_URI . '/assets/img/clients/hotel-kristal.svg', 'link' => '' ),
			array( 'name' => 'Apartemen Pavilion', 'image' => DBV2_URI . '/assets/img/clients/apartemen-pavilion.svg', 'link' => '' ),
			array( 'name' => 'Wisma SMR', 'image' => DBV2_URI . '/assets/img/clients/wisma-smr.svg', 'link' => '' ),
			array( 'name' => 'Green Bay Pluit Coastview', 'image' => DBV2_URI . '/assets/img/clients/green-bay-pluit-coastview.svg', 'link' => '' ),
			array( 'name' => 'Fave PGC Cililitan', 'image' => DBV2_URI . '/assets/img/clients/fave-pgc-cililitan.svg', 'link' => '' ),
			array( 'name' => 'Madison Park', 'image' => DBV2_URI . '/assets/img/clients/madison-park.svg', 'link' => '' ),
			array( 'name' => 'Mall Kokas', 'image' => DBV2_URI . '/assets/img/clients/mall-kokas.svg', 'link' => '' ),
			array( 'name' => 'Mediterania Lagoon Residences', 'image' => DBV2_URI . '/assets/img/clients/mediterania-lagoon-residences.svg', 'link' => '' ),
			array( 'name' => 'Gandaria City', 'image' => DBV2_URI . '/assets/img/clients/gandaria-city.svg', 'link' => '' ),
			array( 'name' => 'Office 8 Gandaria', 'image' => DBV2_URI . '/assets/img/clients/office-8-gandaria.svg', 'link' => '' ),
			array( 'name' => 'Office 88 Kokas Tower A', 'image' => DBV2_URI . '/assets/img/clients/office-88-kokas-tower-a.svg', 'link' => '' ),
			array( 'name' => 'Sheraton Grand Jakarta', 'image' => DBV2_URI . '/assets/img/clients/sheraton-grand-jakarta.svg', 'link' => '' ),
			array( 'name' => 'Gandaria Height', 'image' => DBV2_URI . '/assets/img/clients/gandaria-height.svg', 'link' => '' ),
			array( 'name' => 'Permata Hijau Apartemen', 'image' => DBV2_URI . '/assets/img/clients/permata-hijau-apartemen.svg', 'link' => '' ),
			array( 'name' => 'Menara Brilian', 'image' => DBV2_URI . '/assets/img/clients/menara-brilian.svg', 'link' => '' ),
			array( 'name' => 'Pertamina Lubricants', 'image' => DBV2_URI . '/assets/img/clients/pertamina-lubricants.svg', 'link' => '' ),
			array( 'name' => 'Menara Kuningan', 'image' => DBV2_URI . '/assets/img/clients/menara-kuningan.svg', 'link' => '' ),
		) ),
		'dbv2_services' => wp_json_encode( array(
			array( 'icon' => 'document', 'category' => 'Perizinan Bangunan', 'title' => 'Jasa Perizinan PBG SLF', 'desc' => 'Pengurusan Persetujuan Bangunan Gedung & Sertifikat Laik Fungsi dengan dokumen lengkap dan sesuai persyaratan.', 'link' => '' ),
			array( 'icon' => 'traffic', 'category' => 'Perizinan Bangunan', 'title' => 'Jasa ANDALALIN', 'desc' => 'Analisis dampak lalu lintas profesional untuk mendukung kelancaran perizinan bangunan Anda.', 'link' => '' ),
			array( 'icon' => 'search', 'category' => 'Perizinan Bangunan', 'title' => 'Jasa Audit Perizinan', 'desc' => 'Pemeriksaan kelengkapan & kesesuaian dokumen perizinan agar sesuai ketentuan berlaku.', 'link' => '' ),
			array( 'icon' => 'ruler', 'category' => 'Perencanaan Bangunan', 'title' => 'Jasa Desain Perencanaan', 'desc' => 'Perencanaan bangunan fungsional, efisien, dan sesuai standar teknis terkini.', 'link' => '' ),
			array( 'icon' => 'map', 'category' => 'Perencanaan Bangunan', 'title' => 'Jasa Pembuatan Site Plan', 'desc' => 'Penyusunan tata letak bangunan & kawasan untuk fungsi dan pemanfaatan lahan optimal.', 'link' => '' ),
			array( 'icon' => 'map-pin', 'category' => 'Perencanaan Bangunan', 'title' => 'Jasa KRK / IRK', 'desc' => 'Informasi tata ruang sebagai dasar perencanaan pemanfaatan bangunan Anda.', 'link' => '' ),
			array( 'icon' => 'badge', 'category' => 'Sertifikasi Bangunan', 'title' => 'Jasa Pengurusan PKKPR', 'desc' => 'Pemenuhan Kesesuaian Kegiatan Pemanfaatan Ruang sebagai syarat perizinan.', 'link' => '' ),
			array( 'icon' => 'health', 'category' => 'Sertifikasi Bangunan', 'title' => 'Jasa Pengurusan SLHS', 'desc' => 'Pemenuhan standar kesehatan, higiene, & sanitasi untuk kelayakan lingkungan bangunan.', 'link' => '' ),
			array( 'icon' => 'building', 'category' => 'Sertifikasi Bangunan', 'title' => 'Jasa Pengurusan SBKBG', 'desc' => 'Pengurusan keterangan bangunan gedung sesuai persyaratan administrasi & teknis.', 'link' => '' ),
			array( 'icon' => 'fire', 'category' => 'Inspeksi & Keselamatan', 'title' => 'Jasa Penyusunan RKK Damkar', 'desc' => 'Penyusunan kebutuhan keselamatan bangunan terhadap risiko kebakaran.', 'link' => '' ),
			array( 'icon' => 'bolt', 'category' => 'Inspeksi & Keselamatan', 'title' => 'Jasa Pengurusan SLO PLN', 'desc' => 'Pemeriksaan & pemenuhan persyaratan instalasi listrik agar aman dioperasikan.', 'link' => '' ),
			array( 'icon' => 'scanner', 'category' => 'Inspeksi & Keselamatan', 'title' => 'Non Destructive Testing', 'desc' => 'Pengujian kondisi & kualitas struktur bangunan tanpa merusak komponen.', 'link' => '' ),
			array( 'icon' => 'leaf', 'category' => 'Perizinan Lingkungan', 'title' => 'Jasa Perizinan AMDAL', 'desc' => 'Penyusunan & pengurusan dokumen AMDAL sesuai ketentuan lingkungan.', 'link' => '' ),
			array( 'icon' => 'factory', 'category' => 'Perizinan Lingkungan', 'title' => 'Jasa PERTEK Emisi', 'desc' => 'Pengurusan Persetujuan Teknis Emisi agar kegiatan memenuhi standar lingkungan.', 'link' => '' ),
			array( 'icon' => 'recycle', 'category' => 'Perizinan Lingkungan', 'title' => 'Jasa Limbah B3', 'desc' => 'Pengelolaan & pemenuhan persyaratan teknis limbah B3.', 'link' => '' ),
			array( 'icon' => 'shield', 'category' => 'Sertifikasi & Pelatihan', 'title' => 'Pelatihan K3 Umum', 'desc' => 'Peningkatan kompetensi K3 melalui pelatihan & sertifikasi standar.', 'link' => '' ),
			array( 'icon' => 'leaf', 'category' => 'Sertifikasi & Pelatihan', 'title' => 'Pelatihan PCUA', 'desc' => 'Sertifikasi kompetensi pengelolaan lingkungan yang terarah & profesional.', 'link' => '' ),
			array( 'icon' => 'recycle', 'category' => 'Sertifikasi & Pelatihan', 'title' => 'Pelatihan Operator Limbah B3', 'desc' => 'Kompetensi pengelolaan limbah B3 secara aman & sesuai prosedur.', 'link' => '' ),
			array( 'icon' => 'home', 'category' => 'Layanan Konstruksi', 'title' => 'Jasa Bangun Rumah', 'desc' => 'Realisasi rumah impian dari perencanaan hingga pembangunan.', 'link' => '' ),
			array( 'icon' => 'cube', 'category' => 'Layanan Konstruksi', 'title' => 'Desain Bangunan 3D & 2D', 'desc' => 'Desain detail, proporsional, dan sesuai kebutuhan proyek Anda.', 'link' => '' ),
			array( 'icon' => 'pen', 'category' => 'Layanan Konstruksi', 'title' => 'Jasa Arsitek Bersertifikasi', 'desc' => 'Perancangan profesional dengan memperhatikan fungsi, estetika, & standar teknis.', 'link' => '' ),
		) ),
		'dbv2_about_points' => wp_json_encode( array(
			array( 'icon' => 'shield', 'title' => 'Legalitas Terjamin', 'desc' => 'Proses resmi & sesuai regulasi berlaku.' ),
			array( 'icon' => 'users', 'title' => 'Pendampingan Lengkap', 'desc' => 'Tim ahli mendampingi hingga sertifikat terbit.' ),
			array( 'icon' => 'clock', 'title' => 'Proses Cepat', 'desc' => 'Timeline jelas tanpa penundaan berlebih.' ),
			array( 'icon' => 'chart', 'title' => 'Transparan', 'desc' => 'Biaya & tahapan dilaporkan secara terbuka.' ),
		) ),
		'dbv2_steps' => wp_json_encode( array(
			array( 'title' => 'Tahap Persiapan Dokumen', 'desc' => 'Identifikasi kebutuhan bangunan & persyaratan teknis awal sesuai peraturan berlaku.' ),
			array( 'title' => 'Pengumpulan Dokumen Pendukung', 'desc' => 'Pengumpulan dokumen administrasi: KTP pemilik, bukti kepemilikan tanah, surat pernyataan, & data teknis.' ),
			array( 'title' => 'Perencanaan & Desain', 'desc' => 'Penyusunan dokumen teknis oleh tenaga ahli: gambar kerja arsitektur, struktur, & utilitas.' ),
			array( 'title' => 'Pengajuan Permohonan PBG', 'desc' => 'Pengajuan online melalui SIMBG atau sesuai ketentuan daerah setempat.' ),
			array( 'title' => 'Verifikasi & Tinjauan Lapangan', 'desc' => 'Pemeriksaan dokumen & peninjauan lapangan oleh Dinas Teknis terkait.' ),
			array( 'title' => 'Evaluasi & Keputusan', 'desc' => 'Evaluasi akhir atas dokumen & hasil survei untuk menentukan kelayakan bangunan.' ),
			array( 'title' => 'Penerbitan PBG', 'desc' => 'PBG diterbitkan sebagai legalitas resmi pendirian bangunan Anda.' ),
		) ),
		'dbv2_faqs' => wp_json_encode( array(
			array( 'q' => 'Siapa Itu Damar Birawa?', 'a' => 'Damar Birawa adalah perusahaan konsultan perizinan yang menyediakan layanan jasa pengurusan izin bangunan gedung di berbagai wilayah Indonesia. Kami membantu Anda meraih izin dengan cepat dan lancar.' ),
			array( 'q' => 'Jenis Izin Apa Saja yang Bisa Diurus?', 'a' => 'Berbagai jenis izin: PBG & SLF, izin lingkungan, AMDAL, ANDALALIN, SLO, PERTEK air limbah, PERTEK emisi, perencanaan konstruksi, hingga izin operasional khusus.' ),
			array( 'q' => 'Apa Benefit Menggunakan Layanan Kami?', 'a' => 'Akses tim ahli perizinan berpengalaman. Kami mengurus semua aspek perizinan, memastikan proses cepat dan sesuai peraturan sehingga Anda bisa fokus pada bisnis.' ),
			array( 'q' => 'Bagaimana Proses Kerjanya?', 'a' => 'Setelah Anda menghubungi kami, tim melakukan analisis kebutuhan izin, menyiapkan dokumen, berkoordinasi dengan instansi terkait, dan mengawal proses hingga izin terbit.' ),
			array( 'q' => 'Berapa Lama Waktu Pengurusan Izin?', 'a' => 'Bervariasi tergantung jenis & kompleksitas izin. Kami berkomitmen mengurus izin Anda cepat dan efisien tanpa penundaan yang tidak perlu.' ),
		) ),
		'dbv2_locations' => wp_json_encode( array(
			array( 'name' => 'Kantor Pusat', 'area' => 'Area Yogyakarta & Jawa Tengah', 'address' => 'Jl. Damar Birawa, Kotagede, Yogyakarta', 'phone' => '', 'email' => '', 'featured' => '1' ),
			array( 'name' => 'Cabang Jakarta', 'area' => 'Area Jabodetabek', 'address' => '', 'phone' => '', 'email' => '', 'featured' => '' ),
			array( 'name' => 'Cabang Surabaya', 'area' => 'Area Jawa Timur, Bali & Nusa Tenggara', 'address' => '', 'phone' => '', 'email' => '', 'featured' => '' ),
		) ),
		'dbv2_footer_socials' => wp_json_encode( array(
			array( 'network' => 'facebook', 'link' => '#' ),
			array( 'network' => 'instagram', 'link' => '#' ),
			array( 'network' => 'linkedin', 'link' => '#' ),
			array( 'network' => 'youtube', 'link' => '#' ),
		) ),
	);
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : wp_json_encode( array() );
}

/* ----------------------------------------------------------
 * Register Customizer
 * -------------------------------------------------------- */
function dbv2_customize_register( $wp_customize ) {

	$defaults = dbv2_defaults();

	/* Sanitize callbacks */
	require_once DBV2_DIR . '/inc/sanitize.php';

	/* ======================================================
	 * PANEL UTAMA
	 * ==================================================== */
	$wp_customize->add_panel( 'dbv2_panel', array(
		'title'       => __( 'Damar Birawa V2 — Pengaturan', 'damarbirawa-v2' ),
		'description' => __( 'Atur seluruh isi homepage, kontak, warna, dan footer.', 'damarbirawa-v2' ),
		'priority'    => 10,
	) );

	/* Helper untuk membuat section cepat */
	$sections = array(
		'dbv2_sec_identity' => array( __( '1. Logo & Favicon', 'damarbirawa-v2' ), 10, __( 'Logo utama diatur pada bagian "Identitas Situs" bawaan WordPress. Di bawah ini untuk favicon cadangan & tagline.', 'damarbirawa-v2' ) ),
		'dbv2_sec_colors'   => array( __( '2. Warna Theme', 'damarbirawa-v2' ), 20, '' ),
		'dbv2_sec_contact'  => array( __( '3. Kontak & WhatsApp', 'damarbirawa-v2' ), 30, '' ),
		'dbv2_sec_topbar'   => array( __( '4. Topbar', 'damarbirawa-v2' ), 40, __( 'Isi topbar (telepon, email, alamat) diatur pada bagian "3. Kontak & WhatsApp".', 'damarbirawa-v2' ) ),
		'dbv2_sec_header'   => array( __( '5. Header & Menu', 'damarbirawa-v2' ), 50, '' ),
		'dbv2_sec_hero'     => array( __( '6. Hero (Banner Utama)', 'damarbirawa-v2' ), 60, __( 'Background hero bisa gradasi, gambar, atau video (mp4/YouTube) — lengkap dengan overlay.', 'damarbirawa-v2' ) ),
		'dbv2_sec_clients'  => array( __( '7. Klien Kami', 'damarbirawa-v2' ), 70, '' ),
		'dbv2_sec_services' => array( __( '8. Layanan', 'damarbirawa-v2' ), 80, '' ),
		'dbv2_sec_quote'    => array( __( '9. Form Penawaran', 'damarbirawa-v2' ), 90, '' ),
		'dbv2_sec_about'    => array( __( '10. Profil / Tentang', 'damarbirawa-v2' ), 100, '' ),
		'dbv2_sec_steps'    => array( __( '11. Tahapan Izin', 'damarbirawa-v2' ), 110, '' ),
		'dbv2_sec_portfolio'=> array( __( '12. Proyek / Portofolio', 'damarbirawa-v2' ), 120, '' ),
		'dbv2_sec_faq'      => array( __( '13. FAQ', 'damarbirawa-v2' ), 130, '' ),
		'dbv2_sec_blog'     => array( __( '14. Artikel Terbaru', 'damarbirawa-v2' ), 140, '' ),
		'dbv2_sec_cta'      => array( __( '15. CTA Form', 'damarbirawa-v2' ), 150, '' ),
		'dbv2_sec_locations'=> array( __( '16. Lokasi Kantor', 'damarbirawa-v2' ), 160, '' ),
		'dbv2_sec_footer'   => array( __( '17. Footer', 'damarbirawa-v2' ), 170, '' ),
		'dbv2_sec_home'     => array( __( '18. Mode Homepage & Urutan', 'damarbirawa-v2' ), 180, '' ),
	);
	foreach ( $sections as $id => $data ) {
		$wp_customize->add_section( $id, array(
			'title'       => $data[0],
			'panel'       => 'dbv2_panel',
			'priority'    => $data[1],
			'description' => $data[2],
		) );
	}

	/* Helper: toggle section */
	$toggles = array(
		array( 'dbv2_show_topbar', __( 'Tampilkan Topbar', 'damarbirawa-v2' ), 'dbv2_sec_topbar' ),
		array( 'dbv2_show_hero', __( 'Tampilkan Section Hero', 'damarbirawa-v2' ), 'dbv2_sec_hero' ),
		array( 'dbv2_show_clients', __( 'Tampilkan Section Klien', 'damarbirawa-v2' ), 'dbv2_sec_clients' ),
		array( 'dbv2_show_services', __( 'Tampilkan Section Layanan', 'damarbirawa-v2' ), 'dbv2_sec_services' ),
		array( 'dbv2_show_quote', __( 'Tampilkan Section Form Penawaran', 'damarbirawa-v2' ), 'dbv2_sec_quote' ),
		array( 'dbv2_show_about', __( 'Tampilkan Section Profil', 'damarbirawa-v2' ), 'dbv2_sec_about' ),
		array( 'dbv2_show_steps', __( 'Tampilkan Section Tahapan', 'damarbirawa-v2' ), 'dbv2_sec_steps' ),
		array( 'dbv2_show_portfolio', __( 'Tampilkan Section Proyek', 'damarbirawa-v2' ), 'dbv2_sec_portfolio' ),
		array( 'dbv2_show_faq', __( 'Tampilkan Section FAQ', 'damarbirawa-v2' ), 'dbv2_sec_faq' ),
		array( 'dbv2_show_blog', __( 'Tampilkan Section Artikel', 'damarbirawa-v2' ), 'dbv2_sec_blog' ),
		array( 'dbv2_show_cta', __( 'Tampilkan Section CTA', 'damarbirawa-v2' ), 'dbv2_sec_cta' ),
		array( 'dbv2_show_locations', __( 'Tampilkan Section Lokasi', 'damarbirawa-v2' ), 'dbv2_sec_locations' ),
	);
	foreach ( $toggles as $t ) {
		$wp_customize->add_setting( $t[0], array(
			'default'           => 1,
			'sanitize_callback' => 'dbv2_sanitize_checkbox',
		) );
		$wp_customize->add_control( $t[0], array(
			'label'   => $t[1],
			'section' => $t[2],
			'type'    => 'checkbox',
		) );
	}

	/* ======================================================
	 * 1. IDENTITAS — Logo & Favicon
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_favicon', array(
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'dbv2_favicon', array(
		'label'       => __( 'Favicon Kustom', 'damarbirawa-v2' ),
		'description' => __( 'Fallback jika "Site Icon" di Identitas Situs belum diatur.', 'damarbirawa-v2' ),
		'section'     => 'dbv2_sec_identity',
	) ) );

	$wp_customize->add_setting( 'dbv2_tagline_show', array(
		'default'           => 1,
		'sanitize_callback' => 'dbv2_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'dbv2_tagline_show', array(
		'label'   => __( 'Tampilkan Tagline di samping Logo', 'damarbirawa-v2' ),
		'section' => 'dbv2_sec_identity',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_setting( 'dbv2_tagline_text', array(
		'sanitize_callback' => 'sanitize_text_field',
		'default'           => 'Konsultan Perizinan Terpercaya',
	) );
	$wp_customize->add_control( 'dbv2_tagline_text', array(
		'label'   => __( 'Teks Tagline Kustom', 'damarbirawa-v2' ),
		'section' => 'dbv2_sec_identity',
		'type'    => 'text',
	) );

	/* ======================================================
	 * 2. WARNA
	 * ==================================================== */
	$colors = array(
		'dbv2_color_primary' => array( __( 'Warna Utama (Navy)', 'damarbirawa-v2' ), '#205877' ),
		'dbv2_color_dark'    => array( __( 'Warna Gelap (Navy Tua)', 'damarbirawa-v2' ), '#133046' ),
		'dbv2_color_accent'  => array( __( 'Warna Aksen (Oranye)', 'damarbirawa-v2' ), '#ff9f00' ),
		'dbv2_color_blue'    => array( __( 'Warna Biru (Link/Info)', 'damarbirawa-v2' ), '#046bd2' ),
	);
	foreach ( $colors as $id => $c ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $c[1],
			'sanitize_callback' => 'sanitize_hex_color',
		) );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array(
			'label'   => $c[0],
			'section' => 'dbv2_sec_colors',
		) ) );
	}

	/* ======================================================
	 * 3. KONTAK
	 * ==================================================== */
	$contacts = array(
		'dbv2_phone'      => array( __( 'Nomor Telepon', 'damarbirawa-v2' ), 'sanitize_text_field' ),
		'dbv2_email'      => array( __( 'Email', 'damarbirawa-v2' ), 'sanitize_email' ),
		'dbv2_address'    => array( __( 'Alamat', 'damarbirawa-v2' ), 'sanitize_text_field' ),
		'dbv2_wa_number'  => array( __( 'Nomor WhatsApp (format 62xxx)', 'damarbirawa-v2' ), 'sanitize_text_field' ),
		'dbv2_wa_message' => array( __( 'Pesan Default WhatsApp', 'damarbirawa-v2' ), 'sanitize_text_field' ),
	);
	foreach ( $contacts as $id => $c ) {
		$wp_customize->add_setting( $id, array(
			'sanitize_callback' => $c[1],
			'default'           => $defaults[ $id ],
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $c[0],
			'section' => 'dbv2_sec_contact',
			'type'    => 'text',
		) );
	}
	$wp_customize->add_setting( 'dbv2_wa_float_show', array(
		'default'           => $defaults['dbv2_wa_float_show'],
		'sanitize_callback' => 'dbv2_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'dbv2_wa_float_show', array(
		'label'   => __( 'Tampilkan Tombol WhatsApp Mengambang', 'damarbirawa-v2' ),
		'section' => 'dbv2_sec_contact',
		'type'    => 'checkbox',
	) );

	/* ======================================================
	 * 5. HEADER
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_nav_cta_text', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_nav_cta_text'] ) );
	$wp_customize->add_control( 'dbv2_nav_cta_text', array( 'label' => __( 'Teks Tombol CTA Header', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_header', 'type' => 'text' ) );

	$wp_customize->add_setting( 'dbv2_nav_cta_link', array( 'sanitize_callback' => 'esc_url_raw', 'default' => $defaults['dbv2_nav_cta_link'] ) );
	$wp_customize->add_control( 'dbv2_nav_cta_link', array( 'label' => __( 'Link Tombol CTA Header', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_header', 'type' => 'url' ) );

	$wp_customize->add_setting( 'dbv2_header_sticky', array( 'default' => 1, 'sanitize_callback' => 'dbv2_sanitize_checkbox' ) );
	$wp_customize->add_control( 'dbv2_header_sticky', array( 'label' => __( 'Header Sticky saat Scroll', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_header', 'type' => 'checkbox' ) );

	/* ======================================================
	 * 6. HERO
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_hero_bg_type', array(
		'default'           => 'gradient',
		'sanitize_callback' => 'dbv2_sanitize_hero_bg_type',
	) );
	$wp_customize->add_control( 'dbv2_hero_bg_type', array(
		'label'       => __( 'Background Hero', 'damarbirawa-v2' ),
		'description' => __( 'Pilih jenis background: gradasi bawaan, gambar, atau video (file mp4/webm ataupun link YouTube).', 'damarbirawa-v2' ),
		'section'     => 'dbv2_sec_hero',
		'type'        => 'radio',
		'choices'     => array(
			'gradient' => __( 'Gradasi Navy (bawaan)', 'damarbirawa-v2' ),
			'image'    => __( 'Gambar', 'damarbirawa-v2' ),
			'video'    => __( 'Video', 'damarbirawa-v2' ),
		),
	) );

	$wp_customize->add_setting( 'dbv2_hero_bg_image', array( 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'dbv2_hero_bg_image', array(
		'label'   => __( 'Gambar Background', 'damarbirawa-v2' ),
		'section' => 'dbv2_sec_hero',
	) ) );

	$wp_customize->add_setting( 'dbv2_hero_bg_video', array( 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'dbv2_hero_bg_video', array(
		'label'       => __( 'URL Video Background', 'damarbirawa-v2' ),
		'description' => __( 'Unggah video (mp4/webm) ke Media Library lalu tempel URL-nya, atau tempel link YouTube. Prioritas: file video sendiri.', 'damarbirawa-v2' ),
		'section'     => 'dbv2_sec_hero',
		'type'        => 'url',
	) );

	$wp_customize->add_setting( 'dbv2_hero_bg_overlay', array(
		'default'           => '#133046',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'dbv2_hero_bg_overlay', array(
		'label'   => __( 'Warna Overlay (gambar/video)', 'damarbirawa-v2' ),
		'section' => 'dbv2_sec_hero',
	) ) );

	$wp_customize->add_setting( 'dbv2_hero_bg_overlay_opacity', array(
		'default'           => 0.65,
		'sanitize_callback' => 'dbv2_sanitize_opacity',
	) );
	$wp_customize->add_control( 'dbv2_hero_bg_overlay_opacity', array(
		'label'       => __( 'Opasitas Overlay', 'damarbirawa-v2' ),
		'description' => __( '0 = transparan, 0.95 = pekat. Agar teks hero tetap terbaca.', 'damarbirawa-v2' ),
		'section'     => 'dbv2_sec_hero',
		'type'        => 'range',
		'input_attrs' => array(
			'min'  => 0,
			'max'  => 0.95,
			'step' => 0.05,
		),
	) );

	$wp_customize->add_setting( 'dbv2_hero_badge', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_hero_badge'] ) );
	$wp_customize->add_control( 'dbv2_hero_badge', array( 'label' => __( 'Badge Kecil', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_hero', 'type' => 'text' ) );

	$wp_customize->add_setting( 'dbv2_hero_title', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_hero_title'] ) );
	$wp_customize->add_control( 'dbv2_hero_title', array( 'label' => __( 'Judul Utama', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_hero', 'type' => 'text' ) );

	$wp_customize->add_setting( 'dbv2_hero_words', array(
		'sanitize_callback' => 'dbv2_sanitize_repeater',
		'default'           => dbv2_repeater_default( 'dbv2_hero_words' ),
	) );
	$wp_customize->add_control( new DBV2_Repeater_Control( $wp_customize, 'dbv2_hero_words', array(
		'label'       => __( 'Kata Layanan (Berganti Otomatis)', 'damarbirawa-v2' ),
		'section'     => 'dbv2_sec_hero',
		'add_label'   => __( 'Tambah Kata', 'damarbirawa-v2' ),
		'fields'      => array(
			array( 'name' => 'word', 'label' => __( 'Kata / Frasa', 'damarbirawa-v2' ), 'type' => 'text' ),
		),
	) ) );

	$wp_customize->add_setting( 'dbv2_hero_subtitle', array( 'sanitize_callback' => 'sanitize_textarea_field', 'default' => $defaults['dbv2_hero_subtitle'] ) );
	$wp_customize->add_control( 'dbv2_hero_subtitle', array( 'label' => __( 'Deskripsi Singkat', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_hero', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'dbv2_hero_image', array( 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'dbv2_hero_image', array(
		'label'   => __( 'Gambar Hero (Kanan)', 'damarbirawa-v2' ),
		'section' => 'dbv2_sec_hero',
	) ) );

	$wp_customize->add_setting( 'dbv2_hero_pills', array(
		'sanitize_callback' => 'dbv2_sanitize_repeater',
		'default'           => dbv2_repeater_default( 'dbv2_hero_pills' ),
	) );
	$wp_customize->add_control( new DBV2_Repeater_Control( $wp_customize, 'dbv2_hero_pills', array(
		'label'     => __( 'Pills Layanan (Bawah Judul)', 'damarbirawa-v2' ),
		'section'   => 'dbv2_sec_hero',
		'add_label' => __( 'Tambah Pill', 'damarbirawa-v2' ),
		'fields'    => array(
			array( 'name' => 'pill', 'label' => __( 'Teks Pill', 'damarbirawa-v2' ), 'type' => 'text' ),
		),
	) ) );

	$wp_customize->add_setting( 'dbv2_hero_btn1_text', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_hero_btn1_text'] ) );
	$wp_customize->add_control( 'dbv2_hero_btn1_text', array( 'label' => __( 'Tombol 1 — Teks', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_hero', 'type' => 'text' ) );
	$wp_customize->add_setting( 'dbv2_hero_btn1_link', array( 'sanitize_callback' => 'esc_url_raw', 'default' => $defaults['dbv2_hero_btn1_link'] ) );
	$wp_customize->add_control( 'dbv2_hero_btn1_link', array( 'label' => __( 'Tombol 1 — Link', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_hero', 'type' => 'url' ) );
	$wp_customize->add_setting( 'dbv2_hero_btn2_text', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_hero_btn2_text'] ) );
	$wp_customize->add_control( 'dbv2_hero_btn2_text', array( 'label' => __( 'Tombol 2 — Teks', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_hero', 'type' => 'text' ) );
	$wp_customize->add_setting( 'dbv2_hero_btn2_link', array( 'sanitize_callback' => 'esc_url_raw', 'default' => $defaults['dbv2_hero_btn2_link'] ) );
	$wp_customize->add_control( 'dbv2_hero_btn2_link', array( 'label' => __( 'Tombol 2 — Link', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_hero', 'type' => 'url' ) );

	/* ======================================================
	 * 7. KLIEN
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_clients_title', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_clients_title'] ) );
	$wp_customize->add_control( 'dbv2_clients_title', array( 'label' => __( 'Judul Section', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_clients', 'type' => 'text' ) );

	$wp_customize->add_setting( 'dbv2_clients', array(
		'sanitize_callback' => 'dbv2_sanitize_repeater',
		'default'           => dbv2_repeater_default( 'dbv2_clients' ),
	) );
	$wp_customize->add_control( new DBV2_Repeater_Control( $wp_customize, 'dbv2_clients', array(
		'label'     => __( 'Logo Klien', 'damarbirawa-v2' ),
		'section'   => 'dbv2_sec_clients',
		'add_label' => __( 'Tambah Klien', 'damarbirawa-v2' ),
		'fields'    => array(
			array( 'name' => 'name',  'label' => __( 'Nama Klien (teks jika tanpa logo)', 'damarbirawa-v2' ), 'type' => 'text' ),
			array( 'name' => 'image', 'label' => __( 'Logo', 'damarbirawa-v2' ), 'type' => 'image' ),
			array( 'name' => 'link',  'label' => __( 'Link (opsional)', 'damarbirawa-v2' ), 'type' => 'url' ),
		),
	) ) );

	/* ======================================================
	 * 8. LAYANAN
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_services_title', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_services_title'] ) );
	$wp_customize->add_control( 'dbv2_services_title', array( 'label' => __( 'Judul Section', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_services', 'type' => 'text' ) );
	$wp_customize->add_setting( 'dbv2_services_subtitle', array( 'sanitize_callback' => 'sanitize_textarea_field', 'default' => $defaults['dbv2_services_subtitle'] ) );
	$wp_customize->add_control( 'dbv2_services_subtitle', array( 'label' => __( 'Sub Judul', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_services', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'dbv2_services', array(
		'sanitize_callback' => 'dbv2_sanitize_repeater',
		'default'           => dbv2_repeater_default( 'dbv2_services' ),
	) );
	$wp_customize->add_control( new DBV2_Repeater_Control( $wp_customize, 'dbv2_services', array(
		'label'       => __( 'Item Layanan', 'damarbirawa-v2' ),
		'description' => __( 'Kartu dikelompokkan otomatis menjadi tab berdasarkan "Kategori".', 'damarbirawa-v2' ),
		'section'     => 'dbv2_sec_services',
		'add_label'   => __( 'Tambah Layanan', 'damarbirawa-v2' ),
		'fields'      => array(
			array( 'name' => 'icon', 'label' => __( 'Ikon', 'damarbirawa-v2' ), 'type' => 'select', 'choices' => dbv2_icon_choices() ),
			array( 'name' => 'category', 'label' => __( 'Kategori', 'damarbirawa-v2' ), 'type' => 'text' ),
			array( 'name' => 'title', 'label' => __( 'Judul Layanan', 'damarbirawa-v2' ), 'type' => 'text' ),
			array( 'name' => 'desc', 'label' => __( 'Deskripsi', 'damarbirawa-v2' ), 'type' => 'textarea' ),
			array( 'name' => 'link', 'label' => __( 'Link (opsional)', 'damarbirawa-v2' ), 'type' => 'url' ),
		),
	) ) );

	/* ======================================================
	 * 9. FORM PENAWARAN
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_quote_title', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_quote_title'] ) );
	$wp_customize->add_control( 'dbv2_quote_title', array( 'label' => __( 'Judul Section', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_quote', 'type' => 'text' ) );

	$wp_customize->add_setting( 'dbv2_quote_desc', array( 'sanitize_callback' => 'sanitize_textarea_field', 'default' => 'Isi kebutuhan Anda dan tim kami akan menghubungi dengan penawaran terbaik.' ) );
	$wp_customize->add_control( 'dbv2_quote_desc', array( 'label' => __( 'Deskripsi', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_quote', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'dbv2_quote_needs', array( 'sanitize_callback' => 'sanitize_textarea_field', 'default' => "PBG\nSLF\nNON DESTRUCTIVE TESTING\nANDALALIN\nPKKPR\nSBKBG\nKRK / IRK\nSLHS\nSLO PLN\nDesain Site Plan\nAudit Perizinan\nPerizinan Lainnya" ) );
	$wp_customize->add_control( 'dbv2_quote_needs', array(
		'label'       => __( 'Pilihan Kebutuhan (satu per baris)', 'damarbirawa-v2' ),
		'section'     => 'dbv2_sec_quote',
		'type'        => 'textarea',
	) );

	$wp_customize->add_setting( 'dbv2_quote_email', array( 'sanitize_callback' => 'sanitize_email', 'default' => get_option( 'admin_email' ) ) );
	$wp_customize->add_control( 'dbv2_quote_email', array( 'label' => __( 'Email Penerima Form', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_quote', 'type' => 'email' ) );

	$wp_customize->add_setting( 'dbv2_quote_wa', array( 'default' => 1, 'sanitize_callback' => 'dbv2_sanitize_checkbox' ) );
	$wp_customize->add_control( 'dbv2_quote_wa', array( 'label' => __( 'Setelah Kirim, Alihkan ke WhatsApp', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_quote', 'type' => 'checkbox' ) );

	/* ======================================================
	 * 10. PROFIL
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_about_eyebrow', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => 'Profile of' ) );
	$wp_customize->add_control( 'dbv2_about_eyebrow', array( 'label' => __( 'Eyebrow (teks kecil)', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_about', 'type' => 'text' ) );

	$wp_customize->add_setting( 'dbv2_about_title', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_about_title'] ) );
	$wp_customize->add_control( 'dbv2_about_title', array( 'label' => __( 'Judul', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_about', 'type' => 'text' ) );

	$wp_customize->add_setting( 'dbv2_about_content', array( 'sanitize_callback' => 'wp_kses_post', 'default' => "Kami, <strong>PT Damar Birawa</strong>, bangga menjadi mitra terpercaya Anda dalam memudahkan segala urusan perizinan, terutama Perizinan Bangunan dan Perizinan Lingkungan.\n\nSebagai konsultan perizinan terkemuka, kami berkomitmen menyediakan layanan terbaik — membantu Anda menavigasi kompleksitas proses perizinan bangunan gedung hingga sertifikat terbit." ) );
	$wp_customize->add_control( 'dbv2_about_content', array( 'label' => __( 'Konten', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_about', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'dbv2_about_image', array( 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'dbv2_about_image', array( 'label' => __( 'Gambar', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_about' ) ) );

	$wp_customize->add_setting( 'dbv2_about_points', array(
		'sanitize_callback' => 'dbv2_sanitize_repeater',
		'default'           => dbv2_repeater_default( 'dbv2_about_points' ),
	) );
	$wp_customize->add_control( new DBV2_Repeater_Control( $wp_customize, 'dbv2_about_points', array(
		'label'     => __( 'Poin Keunggulan', 'damarbirawa-v2' ),
		'section'   => 'dbv2_sec_about',
		'add_label' => __( 'Tambah Poin', 'damarbirawa-v2' ),
		'fields'    => array(
			array( 'name' => 'icon', 'label' => __( 'Ikon', 'damarbirawa-v2' ), 'type' => 'select', 'choices' => dbv2_icon_choices() ),
			array( 'name' => 'title', 'label' => __( 'Judul', 'damarbirawa-v2' ), 'type' => 'text' ),
			array( 'name' => 'desc', 'label' => __( 'Deskripsi', 'damarbirawa-v2' ), 'type' => 'text' ),
		),
	) ) );

	/* ======================================================
	 * 11. TAHAPAN
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_steps_title', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_steps_title'] ) );
	$wp_customize->add_control( 'dbv2_steps_title', array( 'label' => __( 'Judul Section', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_steps', 'type' => 'text' ) );

	$wp_customize->add_setting( 'dbv2_steps', array(
		'sanitize_callback' => 'dbv2_sanitize_repeater',
		'default'           => dbv2_repeater_default( 'dbv2_steps' ),
	) );
	$wp_customize->add_control( new DBV2_Repeater_Control( $wp_customize, 'dbv2_steps', array(
		'label'     => __( 'Tahapan', 'damarbirawa-v2' ),
		'section'   => 'dbv2_sec_steps',
		'add_label' => __( 'Tambah Tahapan', 'damarbirawa-v2' ),
		'fields'    => array(
			array( 'name' => 'title', 'label' => __( 'Judul Tahapan', 'damarbirawa-v2' ), 'type' => 'text' ),
			array( 'name' => 'desc', 'label' => __( 'Deskripsi', 'damarbirawa-v2' ), 'type' => 'textarea' ),
		),
	) ) );

	/* ======================================================
	 * 12. PORTOFOLIO
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_portfolio_title', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_portfolio_title'] ) );
	$wp_customize->add_control( 'dbv2_portfolio_title', array( 'label' => __( 'Judul Section', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_portfolio', 'type' => 'text' ) );
	$wp_customize->add_setting( 'dbv2_portfolio_count', array( 'sanitize_callback' => 'absint', 'default' => 6 ) );
	$wp_customize->add_control( 'dbv2_portfolio_count', array( 'label' => __( 'Jumlah Proyek Ditampilkan', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_portfolio', 'type' => 'number' ) );

	/* ======================================================
	 * 13. FAQ
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_faq_title', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_faq_title'] ) );
	$wp_customize->add_control( 'dbv2_faq_title', array( 'label' => __( 'Judul Section', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_faq', 'type' => 'text' ) );

	$wp_customize->add_setting( 'dbv2_faqs', array(
		'sanitize_callback' => 'dbv2_sanitize_repeater',
		'default'           => dbv2_repeater_default( 'dbv2_faqs' ),
	) );
	$wp_customize->add_control( new DBV2_Repeater_Control( $wp_customize, 'dbv2_faqs', array(
		'label'     => __( 'Pertanyaan & Jawaban', 'damarbirawa-v2' ),
		'section'   => 'dbv2_sec_faq',
		'add_label' => __( 'Tambah FAQ', 'damarbirawa-v2' ),
		'fields'    => array(
			array( 'name' => 'q', 'label' => __( 'Pertanyaan', 'damarbirawa-v2' ), 'type' => 'text' ),
			array( 'name' => 'a', 'label' => __( 'Jawaban', 'damarbirawa-v2' ), 'type' => 'textarea' ),
		),
	) ) );

	/* ======================================================
	 * 14. BLOG
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_blog_title', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_blog_title'] ) );
	$wp_customize->add_control( 'dbv2_blog_title', array( 'label' => __( 'Judul Section', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_blog', 'type' => 'text' ) );
	$wp_customize->add_setting( 'dbv2_blog_count', array( 'sanitize_callback' => 'absint', 'default' => $defaults['dbv2_blog_count'] ) );
	$wp_customize->add_control( 'dbv2_blog_count', array( 'label' => __( 'Jumlah Artikel', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_blog', 'type' => 'number' ) );

	/* ======================================================
	 * 15. CTA
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_cta_title', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_cta_title'] ) );
	$wp_customize->add_control( 'dbv2_cta_title', array( 'label' => __( 'Judul Section', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_cta', 'type' => 'text' ) );
	$wp_customize->add_setting( 'dbv2_cta_desc', array( 'sanitize_callback' => 'sanitize_textarea_field', 'default' => 'Isi formulir singkat berikut — tim kami siap membantu Anda.' ) );
	$wp_customize->add_control( 'dbv2_cta_desc', array( 'label' => __( 'Deskripsi', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_cta', 'type' => 'textarea' ) );

	/* ======================================================
	 * 16. LOKASI
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_locations_title', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_locations_title'] ) );
	$wp_customize->add_control( 'dbv2_locations_title', array( 'label' => __( 'Judul Section', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_locations', 'type' => 'text' ) );

	$wp_customize->add_setting( 'dbv2_locations', array(
		'sanitize_callback' => 'dbv2_sanitize_repeater',
		'default'           => dbv2_repeater_default( 'dbv2_locations' ),
	) );
	$wp_customize->add_control( new DBV2_Repeater_Control( $wp_customize, 'dbv2_locations', array(
		'label'     => __( 'Kantor', 'damarbirawa-v2' ),
		'section'   => 'dbv2_sec_locations',
		'add_label' => __( 'Tambah Kantor', 'damarbirawa-v2' ),
		'fields'    => array(
			array( 'name' => 'name', 'label' => __( 'Nama Kantor', 'damarbirawa-v2' ), 'type' => 'text' ),
			array( 'name' => 'area', 'label' => __( 'Area Layanan', 'damarbirawa-v2' ), 'type' => 'text' ),
			array( 'name' => 'address', 'label' => __( 'Alamat', 'damarbirawa-v2' ), 'type' => 'textarea' ),
			array( 'name' => 'phone', 'label' => __( 'Telepon', 'damarbirawa-v2' ), 'type' => 'text' ),
			array( 'name' => 'email', 'label' => __( 'Email', 'damarbirawa-v2' ), 'type' => 'email' ),
			array( 'name' => 'featured', 'label' => __( 'Tandai sebagai kantor utama (highlight)', 'damarbirawa-v2' ), 'type' => 'checkbox' ),
		),
	) ) );

	/* ======================================================
	 * 17. FOOTER
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_footer_about', array( 'sanitize_callback' => 'sanitize_textarea_field', 'default' => $defaults['dbv2_footer_about'] ) );
	$wp_customize->add_control( 'dbv2_footer_about', array( 'label' => __( 'Tentang (kolom 1)', 'damarbirawa-v2' ), 'section' => 'dbv2_sec_footer', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'dbv2_footer_socials', array(
		'sanitize_callback' => 'dbv2_sanitize_repeater',
		'default'           => dbv2_repeater_default( 'dbv2_footer_socials' ),
	) );
	$wp_customize->add_control( new DBV2_Repeater_Control( $wp_customize, 'dbv2_footer_socials', array(
		'label'     => __( 'Sosial Media', 'damarbirawa-v2' ),
		'section'   => 'dbv2_sec_footer',
		'add_label' => __( 'Tambah Sosial', 'damarbirawa-v2' ),
		'fields'    => array(
			array( 'name' => 'network', 'label' => __( 'Jaringan', 'damarbirawa-v2' ), 'type' => 'select', 'choices' => array(
				'facebook'  => 'Facebook',
				'instagram' => 'Instagram',
				'twitter'   => 'Twitter / X',
				'linkedin'  => 'LinkedIn',
				'youtube'   => 'YouTube',
				'tiktok'    => 'TikTok',
				'whatsapp'  => 'WhatsApp',
			) ),
			array( 'name' => 'link', 'label' => __( 'Link', 'damarbirawa-v2' ), 'type' => 'url' ),
		),
	) ) );

	$wp_customize->add_setting( 'dbv2_footer_copy', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_footer_copy'] ) );
	$wp_customize->add_control( 'dbv2_footer_copy', array(
		'label'       => __( 'Teks Copyright', 'damarbirawa-v2' ),
		'description' => __( 'Gunakan {year} dan {site} sebagai placeholder.', 'damarbirawa-v2' ),
		'section'     => 'dbv2_sec_footer',
		'type'        => 'text',
	) );

	/* ======================================================
	 * 18. MODE HOMEPAGE & URUTAN
	 * ==================================================== */
	$wp_customize->add_setting( 'dbv2_home_mode', array( 'sanitize_callback' => 'dbv2_sanitize_home_mode', 'default' => 'auto' ) );
	$wp_customize->add_control( 'dbv2_home_mode', array(
		'label'       => __( 'Mode Homepage', 'damarbirawa-v2' ),
		'description' => __( 'Auto: section Customizer dipakai, namun otomatis menyerah ke Elementor bila halaman depan dibangun dengan Elementor. Customizer: selalu pakai section theme. Elementor/Halaman: tampilkan konten halaman saja (untuk membangun penuh dengan Elementor).', 'damarbirawa-v2' ),
		'section'     => 'dbv2_sec_home',
		'type'        => 'radio',
		'choices'     => array(
			'auto'       => __( 'Auto (disarankan)', 'damarbirawa-v2' ),
			'customizer' => __( 'Pakai Section Customizer', 'damarbirawa-v2' ),
			'page'       => __( 'Konten Halaman / Elementor', 'damarbirawa-v2' ),
		),
	) );

	$wp_customize->add_setting( 'dbv2_section_order', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => $defaults['dbv2_section_order'] ) );
	$wp_customize->add_control( 'dbv2_section_order', array(
		'label'       => __( 'Urutan Section', 'damarbirawa-v2' ),
		'description' => __( 'Pisahkan dengan koma. ID: hero, clients, services, quote, about, steps, portfolio, faq, blog, cta, locations', 'damarbirawa-v2' ),
		'section'     => 'dbv2_sec_home',
		'type'        => 'text',
	) );

	/* Live preview selective refresh tidak wajib — partial refresh false positives dihindari */
}
add_action( 'customize_register', 'dbv2_customize_register' );

/* ----------------------------------------------------------
 * Proses form kontak (Quote & CTA) — admin-post
 * -------------------------------------------------------- */
function dbv2_handle_contact() {

	if ( ! isset( $_POST['dbv2_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dbv2_contact_nonce'] ), 'dbv2_contact' ) ) {
		wp_safe_redirect( home_url( '/?dbv2_sent=error#kontak' ) );
		exit;
	}

	/* Honeypot */
	if ( ! empty( $_POST['dbv2_hp'] ) ) {
		wp_safe_redirect( home_url( '/?dbv2_sent=1#kontak' ) );
		exit;
	}

	$name    = isset( $_POST['dbv2_name'] ) ? sanitize_text_field( wp_unslash( $_POST['dbv2_name'] ) ) : '';
	$email   = isset( $_POST['dbv2_email'] ) ? sanitize_email( wp_unslash( $_POST['dbv2_email'] ) ) : '';
	$phone   = isset( $_POST['dbv2_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['dbv2_phone'] ) ) : '';
	$city    = isset( $_POST['dbv2_city'] ) ? sanitize_text_field( wp_unslash( $_POST['dbv2_city'] ) ) : '';
	$needs   = isset( $_POST['dbv2_needs'] ) ? array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['dbv2_needs'] ) ) : array();
	$docs    = isset( $_POST['dbv2_docs'] ) ? sanitize_text_field( wp_unslash( $_POST['dbv2_docs'] ) ) : '';
	$message = isset( $_POST['dbv2_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dbv2_message'] ) ) : '';
	$form    = isset( $_POST['dbv2_form'] ) ? sanitize_key( $_POST['dbv2_form'] ) : 'quote';

	$to      = dbv2_get( 'dbv2_quote_email' );
	$to      = $to ? $to : get_option( 'admin_email' );
	$subject = sprintf( '[%s] Pengajuan %s dari %s', get_bloginfo( 'name' ), 'quote' === $form ? 'Penawaran' : 'Konsultasi', $name );

	$body  = "Nama: {$name}\n";
	$body .= "Email: {$email}\n";
	if ( $phone ) { $body .= "Telepon/WA: {$phone}\n"; }
	if ( $city ) { $body .= "Kota: {$city}\n"; }
	if ( $needs ) { $body .= "Kebutuhan: " . implode( ', ', $needs ) . "\n"; }
	if ( $docs ) { $body .= "Kelengkapan Dokumen: {$docs}\n"; }
	if ( $message ) { $body .= "Pesan:\n{$message}\n"; }

	wp_mail( $to, $subject, $body, array( 'Reply-To: ' . $email ) );

	/* Opsional: alihkan ke WhatsApp */
	if ( get_theme_mod( 'dbv2_quote_wa', 1 ) ) {
		$wa = dbv2_get( 'dbv2_wa_number' );
		if ( $wa ) {
			$wa_text = "Halo, saya {$name} ({$phone}). ";
			if ( $needs ) { $wa_text .= 'Kebutuhan: ' . implode( ', ', $needs ) . '. '; }
			if ( $city ) { $wa_text .= "Kota: {$city}."; }
			$wa_url = 'https://wa.me/' . preg_replace( '/\D/', '', $wa ) . '?text=' . rawurlencode( $wa_text );
			wp_redirect( $wa_url ); // phpcs:ignore
			exit;
		}
	}

	wp_safe_redirect( home_url( '/?dbv2_sent=1#kontak' ) );
	exit;
}
add_action( 'admin_post_dbv2_contact', 'dbv2_handle_contact' );
add_action( 'admin_post_nopriv_dbv2_contact', 'dbv2_handle_contact' );
