<?php
/**
 * Section: CTA + form singkat
 *
 * @package Damarbirawa_V2
 */
?>
<section id="kontak" class="dbv2-cta">
	<div class="dbv2-container">
		<div class="dbv2-cta-box">
			<div class="dbv2-cta-bg" aria-hidden="true">
				<span class="dbv2-hero-blob dbv2-hero-blob-1"></span>
				<span class="dbv2-hero-blob dbv2-hero-blob-2"></span>
			</div>

			<div class="dbv2-cta-grid">
				<div class="dbv2-cta-info">
					<h2 class="dbv2-cta-title"><?php echo esc_html( get_theme_mod( 'dbv2_cta_title', dbv2_defaults()['dbv2_cta_title'] ) ); ?></h2>
					<p class="dbv2-cta-desc"><?php echo esc_html( get_theme_mod( 'dbv2_cta_desc', 'Isi formulir singkat berikut — tim kami siap membantu Anda.' ) ); ?></p>
					<div class="dbv2-cta-contacts">
						<?php if ( dbv2_get( 'dbv2_phone' ) ) : ?>
							<a href="tel:<?php echo esc_attr( preg_replace( '/\D/', '', dbv2_get( 'dbv2_phone' ) ) ); ?>"><?php dbv2_icon( 'phone', 18 ); ?><?php echo esc_html( dbv2_get( 'dbv2_phone' ) ); ?></a>
						<?php endif; ?>
						<a href="<?php echo esc_url( dbv2_wa_url() ); ?>" target="_blank" rel="noopener"><?php dbv2_icon( 'chat', 18 ); ?>WhatsApp</a>
					</div>
				</div>

				<form class="dbv2-form dbv2-cta-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="dbv2_contact">
					<input type="hidden" name="dbv2_form" value="cta">
					<?php wp_nonce_field( 'dbv2_contact', 'dbv2_contact_nonce' ); ?>
					<input type="text" name="dbv2_hp" class="dbv2-hp" tabindex="-1" autocomplete="off" aria-hidden="true">

					<div class="dbv2-form-group">
						<label for="dbv2-c-name"><?php esc_html_e( 'Nama', 'damarbirawa-v2' ); ?> <span class="req">*</span></label>
						<input type="text" id="dbv2-c-name" name="dbv2_name" required>
					</div>
					<div class="dbv2-form-group">
						<label for="dbv2-c-email"><?php esc_html_e( 'Email', 'damarbirawa-v2' ); ?> <span class="req">*</span></label>
						<input type="email" id="dbv2-c-email" name="dbv2_email" required>
					</div>
					<div class="dbv2-form-group">
						<label for="dbv2-c-city"><?php esc_html_e( 'Kota', 'damarbirawa-v2' ); ?></label>
						<input type="text" id="dbv2-c-city" name="dbv2_city">
					</div>
					<button type="submit" class="dbv2-btn dbv2-btn-accent dbv2-btn-block">
						<?php esc_html_e( 'Kirim formulir', 'damarbirawa-v2' ); ?>
					</button>
				</form>
			</div>
		</div>
	</div>
</section>
