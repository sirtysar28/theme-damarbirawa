<?php
/**
 * Section: Layanan (kartu dikelompokkan per kategori → tab)
 *
 * @package Damarbirawa_V2
 */

$services = dbv2_items( 'dbv2_services' );
if ( ! $services ) {
	return;
}

/* Kelompokkan berdasarkan kategori */
$groups = array();
foreach ( $services as $s ) {
	$cat = ! empty( $s['category'] ) ? $s['category'] : __( 'Lainnya', 'damarbirawa-v2' );
	if ( ! isset( $groups[ $cat ] ) ) {
		$groups[ $cat ] = array();
	}
	$groups[ $cat ][] = $s;
}
$slugs = array();
foreach ( array_keys( $groups ) as $i => $cat ) {
	$slug = sanitize_title( $cat ) . '-' . $i;
	$slugs[ $cat ] = $slug;
}
?>
<section id="layanan" class="dbv2-services">
	<div class="dbv2-container">
		<?php
		dbv2_section_header(
			__( 'Layanan Kami', 'damarbirawa-v2' ),
			get_theme_mod( 'dbv2_services_title', dbv2_defaults()['dbv2_services_title'] ),
			get_theme_mod( 'dbv2_services_subtitle', dbv2_defaults()['dbv2_services_subtitle'] )
		);
		?>

		<?php if ( count( $groups ) > 1 ) : ?>
			<div class="dbv2-tabs" role="tablist">
				<?php $first = true; foreach ( $groups as $cat => $items ) : ?>
					<button type="button"
						class="dbv2-tab<?php echo $first ? ' is-active' : ''; ?>"
						data-tab="<?php echo esc_attr( $slugs[ $cat ] ); ?>"
						role="tab"
						aria-selected="<?php echo $first ? 'true' : 'false'; ?>">
						<?php echo esc_html( $cat ); ?>
					</button>
				<?php $first = false; endforeach; ?>
			</div>
		<?php endif; ?>

		<?php $first = true; foreach ( $groups as $cat => $items ) : ?>
			<div class="dbv2-tab-panel<?php echo $first ? ' is-active' : ''; ?>" id="<?php echo esc_attr( $slugs[ $cat ] ); ?>" role="tabpanel" <?php echo $first ? '' : 'hidden'; ?>>
				<div class="dbv2-grid dbv2-grid-3">
					<?php foreach ( $items as $s ) :
						$icon  = isset( $s['icon'] ) ? $s['icon'] : 'check';
						$title = isset( $s['title'] ) ? $s['title'] : '';
						$desc  = isset( $s['desc'] ) ? $s['desc'] : '';
						$link  = isset( $s['link'] ) ? $s['link'] : '';
						?>
						<article class="dbv2-service-card">
							<div class="dbv2-service-icon"><?php dbv2_icon( $icon, 26 ); ?></div>
							<h3 class="dbv2-service-title">
								<?php if ( $link ) : ?>
									<a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $title ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $title ); ?>
								<?php endif; ?>
							</h3>
							<p class="dbv2-service-desc"><?php echo esc_html( $desc ); ?></p>
							<?php if ( $link ) : ?>
								<a class="dbv2-service-more" href="<?php echo esc_url( $link ); ?>"><?php esc_html_e( 'Selengkapnya', 'damarbirawa-v2' ); ?> <span aria-hidden="true">&rarr;</span></a>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		<?php $first = false; endforeach; ?>
	</div>
</section>
