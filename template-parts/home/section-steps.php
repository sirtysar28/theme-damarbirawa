<?php
/**
 * Section: Tahapan Pengurusan Izin
 *
 * @package Damarbirawa_V2
 */

$steps = dbv2_items( 'dbv2_steps' );
if ( ! $steps ) {
	return;
}
?>
<section id="tahapan" class="dbv2-steps">
	<div class="dbv2-container">
		<?php
		dbv2_section_header(
			__( 'Alur Proses', 'damarbirawa-v2' ),
			get_theme_mod( 'dbv2_steps_title', dbv2_defaults()['dbv2_steps_title'] )
		);
		?>
		<div class="dbv2-steps-grid">
			<?php foreach ( $steps as $i => $s ) : ?>
				<div class="dbv2-step">
					<span class="dbv2-step-num"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3 class="dbv2-step-title"><?php echo esc_html( isset( $s['title'] ) ? $s['title'] : '' ); ?></h3>
					<p class="dbv2-step-desc"><?php echo esc_html( isset( $s['desc'] ) ? $s['desc'] : '' ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
