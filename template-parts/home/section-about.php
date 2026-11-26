<?php
/**
 * Section: Profil / Tentang
 *
 * @package Damarbirawa_V2
 */

$img    = get_theme_mod( 'dbv2_about_image' );
$points = dbv2_items( 'dbv2_about_points' );
?>
<section id="profil" class="dbv2-about">
	<div class="dbv2-container">
		<div class="dbv2-about-grid">

			<div class="dbv2-about-media">
				<div class="dbv2-about-frame">
					<?php if ( $img ) : ?>
						<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( get_theme_mod( 'dbv2_about_title', dbv2_defaults()['dbv2_about_title'] ) ); ?>" loading="lazy">
					<?php else : ?>
						<div class="dbv2-about-placeholder">
							<?php dbv2_icon( 'building', 64 ); ?>
							<p><?php esc_html_e( 'Unggah gambar melalui Customize → Profil', 'damarbirawa-v2' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
				<div class="dbv2-about-experience">
					<strong>10+</strong>
					<span><?php esc_html_e( 'Tahun Pengalaman', 'damarbirawa-v2' ); ?></span>
				</div>
			</div>

			<div class="dbv2-about-content">
				<?php
				dbv2_section_header(
					get_theme_mod( 'dbv2_about_eyebrow', 'Profile of' ),
					get_theme_mod( 'dbv2_about_title', dbv2_defaults()['dbv2_about_title'] ),
					'',
					false
				);
				?>
				<div class="dbv2-about-text">
					<?php echo wpautop( wp_kses_post( dbv2_get( 'dbv2_about_content' ) ) ); ?>
				</div>

				<?php if ( $points ) : ?>
					<div class="dbv2-about-points">
						<?php foreach ( $points as $p ) : ?>
							<div class="dbv2-about-point">
								<span class="dbv2-about-point-icon"><?php dbv2_icon( isset( $p['icon'] ) ? $p['icon'] : 'check', 22 ); ?></span>
								<div>
									<strong><?php echo esc_html( isset( $p['title'] ) ? $p['title'] : '' ); ?></strong>
									<span><?php echo esc_html( isset( $p['desc'] ) ? $p['desc'] : '' ); ?></span>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="dbv2-about-actions">
					<a class="dbv2-btn dbv2-btn-primary" href="<?php echo esc_url( dbv2_wa_url() ); ?>" target="_blank" rel="noopener">
						<?php dbv2_icon( 'chat', 18 ); ?>
						<?php esc_html_e( 'Konsultasi Gratis', 'damarbirawa-v2' ); ?>
					</a>
					<a class="dbv2-btn dbv2-btn-outline" href="#layanan">
						<?php esc_html_e( 'Lihat Layanan', 'damarbirawa-v2' ); ?>
					</a>
				</div>
			</div>

		</div>
	</div>
</section>
