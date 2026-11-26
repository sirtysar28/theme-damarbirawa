<?php
/**
 * Section: Lokasi Kantor
 *
 * @package Damarbirawa_V2
 */

$locations = dbv2_items( 'dbv2_locations' );
if ( ! $locations ) {
	return;
}
?>
<section id="lokasi" class="dbv2-locations">
	<div class="dbv2-container">
		<?php
		dbv2_section_header(
			__( 'Kontak', 'damarbirawa-v2' ),
			get_theme_mod( 'dbv2_locations_title', dbv2_defaults()['dbv2_locations_title'] )
		);
		?>
		<div class="dbv2-grid dbv2-grid-3">
			<?php foreach ( $locations as $loc ) :
				$featured = ! empty( $loc['featured'] );
				$name     = isset( $loc['name'] ) ? $loc['name'] : '';
				?>
				<div class="dbv2-location<?php echo $featured ? ' is-featured' : ''; ?>">
					<?php if ( $featured ) : ?>
						<span class="dbv2-location-flag"><?php esc_html_e( 'Kantor Pusat', 'damarbirawa-v2' ); ?></span>
					<?php endif; ?>
					<h3 class="dbv2-location-name"><?php echo esc_html( $name ); ?></h3>

					<?php if ( ! empty( $loc['area'] ) ) : ?>
						<p class="dbv2-location-area"><?php dbv2_icon( 'map', 16 ); ?> <?php echo esc_html( $loc['area'] ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $loc['address'] ) ) : ?>
						<p class="dbv2-location-address"><?php dbv2_icon( 'pin', 16 ); ?> <?php echo esc_html( $loc['address'] ); ?></p>
					<?php endif; ?>

					<div class="dbv2-location-contact">
						<?php if ( ! empty( $loc['phone'] ) ) : ?>
							<a href="tel:<?php echo esc_attr( preg_replace( '/\D/', '', $loc['phone'] ) ); ?>"><?php dbv2_icon( 'phone', 15 ); ?><?php echo esc_html( $loc['phone'] ); ?></a>
						<?php endif; ?>
						<?php if ( ! empty( $loc['email'] ) ) : ?>
							<a href="mailto:<?php echo esc_attr( $loc['email'] ); ?>"><?php dbv2_icon( 'mail', 15 ); ?><?php echo esc_html( $loc['email'] ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
