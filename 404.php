<?php
/**
 * 404
 *
 * @package Damarbirawa_V2
 */

get_header();
?>
<div class="dbv2-container dbv2-content-area">
	<section class="dbv2-404">
		<p class="dbv2-404-code">404</p>
		<h1 class="dbv2-404-title"><?php esc_html_e( 'Halaman Tidak Ditemukan', 'damarbirawa-v2' ); ?></h1>
		<p class="dbv2-404-desc"><?php esc_html_e( 'Sepertinya halaman yang Anda cari telah dipindahkan atau tidak pernah ada. Silakan gunakan pencarian atau kembali ke beranda.', 'damarbirawa-v2' ); ?></p>
		<div class="dbv2-hero-actions dbv2-404-actions">
			<a class="dbv2-btn dbv2-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'damarbirawa-v2' ); ?></a>
		</div>
		<div class="dbv2-404-search">
			<?php get_search_form(); ?>
		</div>
	</section>
</div>
<?php
get_footer();
