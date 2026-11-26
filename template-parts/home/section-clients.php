<?php
/**
 * Section: Klien Kami (logo marquee)
 *
 * @package Damarbirawa_V2
 */

$clients = dbv2_items( 'dbv2_clients' );
if ( ! $clients ) {
	return;
}
$title = get_theme_mod( 'dbv2_clients_title', dbv2_defaults()['dbv2_clients_title'] );
?>
<section id="klien" class="dbv2-clients">
	<div class="dbv2-container">
		<?php if ( $title ) : ?>
			<p class="dbv2-clients-title"><?php echo esc_html( $title ); ?></p>
		<?php endif; ?>
	</div>
	<div class="dbv2-marquee" aria-hidden="false">
		<div class="dbv2-marquee-track">
			<?php for ( $pass = 0; $pass < 2; $pass++ ) : ?>
				<?php foreach ( $clients as $c ) :
					$name  = isset( $c['name'] ) ? $c['name'] : '';
					$image = isset( $c['image'] ) ? $c['image'] : '';
					$link  = isset( $c['link'] ) ? $c['link'] : '';
					$inner = $image
						? '<img src="' . esc_url( $image ) . '" alt="' . esc_attr( $name ) . '" loading="lazy">'
						: '<span>' . esc_html( $name ) . '</span>';
					?>
					<div class="dbv2-client-logo">
						<?php if ( $link ) : ?>
							<a href="<?php echo esc_url( $link ); ?>" target="_blank" rel="noopener"><?php echo $inner; // phpcs:ignore ?></a>
						<?php else : ?>
							<?php echo $inner; // phpcs:ignore ?>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			<?php endfor; ?>
		</div>
	</div>
</section>
