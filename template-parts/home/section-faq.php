<?php
/**
 * Section: FAQ (accordion)
 *
 * @package Damarbirawa_V2
 */

$faqs = dbv2_items( 'dbv2_faqs' );
if ( ! $faqs ) {
	return;
}
?>
<section id="faq" class="dbv2-faq">
	<div class="dbv2-container dbv2-container-narrow">
		<?php
		dbv2_section_header(
			__( 'FAQ', 'damarbirawa-v2' ),
			get_theme_mod( 'dbv2_faq_title', dbv2_defaults()['dbv2_faq_title'] )
		);
		?>
		<div class="dbv2-accordion">
			<?php foreach ( $faqs as $i => $f ) : ?>
				<div class="dbv2-acc-item<?php echo 0 === $i ? ' is-open' : ''; ?>">
					<button type="button" class="dbv2-acc-head" aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>">
						<span><?php echo esc_html( isset( $f['q'] ) ? $f['q'] : '' ); ?></span>
						<em class="dbv2-acc-icon" aria-hidden="true"></em>
					</button>
					<div class="dbv2-acc-body">
						<p><?php echo esc_html( isset( $f['a'] ) ? $f['a'] : '' ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
