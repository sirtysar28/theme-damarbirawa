<?php
/**
 * Section: Form Penawaran (Dapatkan Penawaran Khusus!)
 *
 * @package Damarbirawa_V2
 */

$needs_raw = get_theme_mod( 'dbv2_quote_needs', "PBG\nSLF\nNON DESTRUCTIVE TESTING\nANDALALIN\nPKKPR\nSBKBG\nKRK / IRK\nSLHS\nSLO PLN\nDesain Site Plan\nAudit Perizinan\nPerizinan Lainnya" );
$needs     = array_filter( array_map( 'trim', explode( "\n", $needs_raw ) ) );
$sent      = isset( $_GET['dbv2_sent'] ) ? sanitize_key( $_GET['dbv2_sent'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
?>
<section id="penawaran" class="dbv2-quote">
	<div class="dbv2-container">
		<div class="dbv2-quote-grid">

			<div class="dbv2-quote-info">
				<span class="dbv2-eyebrow dbv2-eyebrow-light"><?php esc_html_e( 'Minta Penawaran', 'damarbirawa-v2' ); ?></span>
				<h2 class="dbv2-quote-title"><?php echo esc_html( get_theme_mod( 'dbv2_quote_title', dbv2_defaults()['dbv2_quote_title'] ) ); ?></h2>
				<p class="dbv2-quote-desc"><?php echo esc_html( get_theme_mod( 'dbv2_quote_desc', 'Isi kebutuhan Anda dan tim kami akan menghubungi dengan penawaran terbaik.' ) ); ?></p>

				<ul class="dbv2-quote-benefits">
					<li><?php dbv2_icon( 'check', 20 ); ?><?php esc_html_e( 'Respons cepat di hari kerja', 'damarbirawa-v2' ); ?></li>
					<li><?php dbv2_icon( 'check', 20 ); ?><?php esc_html_e( 'Survei & konsultasi awal gratis', 'damarbirawa-v2' ); ?></li>
					<li><?php dbv2_icon( 'check', 20 ); ?><?php esc_html_e( 'Penawaran transparan tanpa biaya tersembunyi', 'damarbirawa-v2' ); ?></li>
				</ul>

				<div class="dbv2-quote-contact">
					<?php dbv2_icon( 'phone', 20 ); ?>
					<div>
						<span><?php esc_html_e( 'Hubungi Langsung', 'damarbirawa-v2' ); ?></span>
						<strong><?php echo esc_html( dbv2_get( 'dbv2_phone' ) ); ?></strong>
					</div>
				</div>
			</div>

			<div class="dbv2-quote-form-card">
				<?php if ( '1' === $sent ) : ?>
					<div class="dbv2-alert dbv2-alert-success">
						<?php dbv2_icon( 'check', 20 ); ?>
						<?php esc_html_e( 'Terima kasih! Pengajuan Anda telah kami terima. Tim kami akan segera menghubungi Anda.', 'damarbirawa-v2' ); ?>
					</div>
				<?php elseif ( 'error' === $sent ) : ?>
					<div class="dbv2-alert dbv2-alert-error"><?php esc_html_e( 'Maaf, terjadi kesalahan. Silakan coba lagi.', 'damarbirawa-v2' ); ?></div>
				<?php endif; ?>

				<form class="dbv2-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="dbv2_contact">
					<input type="hidden" name="dbv2_form" value="quote">
					<?php wp_nonce_field( 'dbv2_contact', 'dbv2_contact_nonce' ); ?>
					<input type="text" name="dbv2_hp" class="dbv2-hp" tabindex="-1" autocomplete="off" aria-hidden="true">

					<div class="dbv2-form-row dbv2-form-row-2">
						<div class="dbv2-form-group">
							<label for="dbv2-q-name"><?php esc_html_e( 'Nama (Perusahaan/Pribadi)', 'damarbirawa-v2' ); ?> <span class="req">*</span></label>
							<input type="text" id="dbv2-q-name" name="dbv2_name" required>
						</div>
						<div class="dbv2-form-group">
							<label for="dbv2-q-email"><?php esc_html_e( 'Email', 'damarbirawa-v2' ); ?> <span class="req">*</span></label>
							<input type="email" id="dbv2-q-email" name="dbv2_email" required>
						</div>
					</div>

					<div class="dbv2-form-row dbv2-form-row-2">
						<div class="dbv2-form-group">
							<label for="dbv2-q-phone"><?php esc_html_e( 'Nomor Telepon / WA', 'damarbirawa-v2' ); ?> <span class="req">*</span></label>
							<input type="tel" id="dbv2-q-phone" name="dbv2_phone" required>
						</div>
						<div class="dbv2-form-group">
							<label for="dbv2-q-city"><?php esc_html_e( 'Kota', 'damarbirawa-v2' ); ?></label>
							<input type="text" id="dbv2-q-city" name="dbv2_city">
						</div>
					</div>

					<?php if ( $needs ) : ?>
						<div class="dbv2-form-group">
							<span class="dbv2-form-label"><?php esc_html_e( 'Kebutuhan Perizinan', 'damarbirawa-v2' ); ?></span>
							<div class="dbv2-checks">
								<?php foreach ( $needs as $i => $n ) : ?>
									<label class="dbv2-check">
										<input type="checkbox" name="dbv2_needs[]" value="<?php echo esc_attr( $n ); ?>">
										<span><?php echo esc_html( $n ); ?></span>
									</label>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>

					<div class="dbv2-form-group">
						<span class="dbv2-form-label"><?php esc_html_e( 'Kelengkapan Dokumen', 'damarbirawa-v2' ); ?></span>
						<div class="dbv2-checks dbv2-checks-radios">
							<label class="dbv2-check"><input type="radio" name="dbv2_docs" value="Lengkap (kecuali perizinan)" checked><span><?php esc_html_e( 'Lengkap (kecuali perizinan)', 'damarbirawa-v2' ); ?></span></label>
							<label class="dbv2-check"><input type="radio" name="dbv2_docs" value="Tidak Lengkap"><span><?php esc_html_e( 'Tidak Lengkap Secara Keseluruhan', 'damarbirawa-v2' ); ?></span></label>
						</div>
					</div>

					<div class="dbv2-form-group">
						<label for="dbv2-q-message"><?php esc_html_e( 'Pesan (opsional)', 'damarbirawa-v2' ); ?></label>
						<textarea id="dbv2-q-message" name="dbv2_message" rows="3"></textarea>
					</div>

					<button type="submit" class="dbv2-btn dbv2-btn-accent dbv2-btn-block">
						<?php dbv2_icon( 'chat', 18 ); ?>
						<?php esc_html_e( 'Kirim & Dapatkan Penawaran', 'damarbirawa-v2' ); ?>
					</button>
				</form>
			</div>

		</div>
	</div>
</section>
