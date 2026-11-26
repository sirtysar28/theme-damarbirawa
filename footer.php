<?php
/**
 * Footer — Damar Birawa V2
 *
 * @package Damarbirawa_V2
 */
?>
</main><!-- #content -->

<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>

	<footer id="colophon" class="dbv2-footer">
		<div class="dbv2-container">
			<div class="dbv2-footer-grid">

				<div class="dbv2-footer-col dbv2-footer-brand">
					<?php dbv2_site_logo(); ?>
					<p><?php echo esc_html( dbv2_get( 'dbv2_footer_about' ) ); ?></p>
					<?php
					$socials = dbv2_items( 'dbv2_footer_socials' );
					if ( $socials ) :
						?>
						<div class="dbv2-socials">
							<?php foreach ( $socials as $s ) :
								if ( empty( $s['link'] ) ) { continue; }
								$net = isset( $s['network'] ) ? $s['network'] : 'facebook';
								?>
								<a href="<?php echo esc_url( $s['link'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $net ) ); ?>">
									<?php dbv2_social_icon( $net ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="dbv2-footer-col">
					<h3 class="dbv2-footer-title"><?php esc_html_e( 'Kontak Kami', 'damarbirawa-v2' ); ?></h3>
					<ul class="dbv2-footer-contact">
						<?php if ( dbv2_get( 'dbv2_phone' ) ) : ?>
							<li><?php dbv2_icon( 'phone', 17 ); ?><a href="tel:<?php echo esc_attr( preg_replace( '/\D/', '', dbv2_get( 'dbv2_phone' ) ) ); ?>"><?php echo esc_html( dbv2_get( 'dbv2_phone' ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( dbv2_get( 'dbv2_email' ) ) : ?>
							<li><?php dbv2_icon( 'mail', 17 ); ?><a href="mailto:<?php echo esc_attr( dbv2_get( 'dbv2_email' ) ); ?>"><?php echo esc_html( dbv2_get( 'dbv2_email' ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( dbv2_get( 'dbv2_address' ) ) : ?>
							<li><?php dbv2_icon( 'pin', 17 ); ?><span><?php echo esc_html( dbv2_get( 'dbv2_address' ) ); ?></span></li>
						<?php endif; ?>
						<li><?php dbv2_icon( 'chat', 17 ); ?><a href="<?php echo esc_url( dbv2_wa_url() ); ?>" target="_blank" rel="noopener">WhatsApp</a></li>
					</ul>
				</div>

				<div class="dbv2-footer-col">
					<h3 class="dbv2-footer-title"><?php esc_html_e( 'Layanan Kami', 'damarbirawa-v2' ); ?></h3>
					<ul class="dbv2-footer-links">
						<?php
						$services = dbv2_items( 'dbv2_services' );
						$i        = 0;
						foreach ( $services as $s ) :
							if ( $i >= 6 ) { break; }
							$link = ! empty( $s['link'] ) ? $s['link'] : '#layanan';
							?>
							<li><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $s['title'] ); ?></a></li>
						<?php
						$i++;
						endforeach;
						?>
					</ul>
				</div>

				<div class="dbv2-footer-col">
					<h3 class="dbv2-footer-title"><?php esc_html_e( 'Tautan', 'damarbirawa-v2' ); ?></h3>
					<?php
					if ( has_nav_menu( 'footer' ) ) {
						wp_nav_menu( array(
							'theme_location' => 'footer',
							'menu_class'     => 'dbv2-footer-links',
							'container'      => false,
							'depth'          => 1,
						) );
					} else {
						echo '<ul class="dbv2-footer-links">';
						echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Beranda', 'damarbirawa-v2' ) . '</a></li>';
						echo '<li><a href="#layanan">' . esc_html__( 'Layanan', 'damarbirawa-v2' ) . '</a></li>';
						echo '<li><a href="#blog">' . esc_html__( 'Blog', 'damarbirawa-v2' ) . '</a></li>';
						echo '<li><a href="#kontak">' . esc_html__( 'Kontak', 'damarbirawa-v2' ) . '</a></li>';
						echo '</ul>';
					}
					?>
				</div>
			</div>
		</div>

		<div class="dbv2-footer-bottom">
			<div class="dbv2-container dbv2-footer-bottom-inner">
				<?php
				$copy = dbv2_get( 'dbv2_footer_copy' );
				$copy = str_replace( array( '{year}', '{site}' ), array( gmdate( 'Y' ), get_bloginfo( 'name' ) ), $copy );
				echo esc_html( $copy );
				?>
			</div>
		</div>
	</footer>

<?php endif; ?>

<?php if ( get_theme_mod( 'dbv2_wa_float_show', 1 ) ) : ?>
	<a class="dbv2-wa-float" href="<?php echo esc_url( dbv2_wa_url() ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat WhatsApp', 'damarbirawa-v2' ); ?>">
		<svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 15L2 22l5.15-1.5A9.9 9.9 0 1 0 12.04 2Zm0 1.8a8.1 8.1 0 1 1-4.1 15.1l-.3-.17-3.05.89.9-2.97-.2-.31a8.1 8.1 0 0 1 6.75-12.54Zm-3.3 4.06c-.18 0-.47.07-.72.34-.24.27-.94.92-.94 2.24s.96 2.6 1.1 2.78c.13.18 1.88 2.98 4.6 4.06 2.27.9 2.73.72 3.22.67.5-.04 1.6-.65 1.82-1.28.23-.63.23-1.17.16-1.28-.06-.11-.24-.18-.5-.31s-1.6-.79-1.85-.88c-.25-.09-.43-.13-.61.14-.18.27-.7.87-.86 1.05-.16.18-.32.2-.59.07-.27-.14-1.13-.42-2.15-1.33-.8-.71-1.33-1.58-1.49-1.85-.16-.27-.02-.42.12-.55.12-.12.27-.32.4-.48.14-.16.18-.27.27-.45.09-.18.05-.34-.02-.48-.07-.13-.6-1.46-.83-1.99-.2-.46-.4-.47-.56-.48l-.48-.01Z"/></svg>
	</a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
