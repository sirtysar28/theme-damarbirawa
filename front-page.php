<?php
/**
 * Template halaman depan — Damar Birawa V2
 *
 * Mode:
 * - customizer → render section dari Customizer theme.
 * - page       → render konten halaman statis (untuk dibangun penuh dengan Elementor).
 *
 * @package Damarbirawa_V2
 */

get_header();

$mode = dbv2_home_mode();

if ( 'page' === $mode ) :

	/* Mode konten halaman / Elementor penuh */
	while ( have_posts() ) :
		the_post();
		?>
		<div class="dbv2-page-content<?php echo dbv2_is_elementor() ? ' is-elementor' : ''; ?>">
			<?php the_content(); ?>
		</div>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;

else :

	/* Mode section Customizer */
	$order = dbv2_section_order();

	foreach ( $order as $section ) {
		if ( ! dbv2_section_on( $section ) ) {
			continue;
		}
		get_template_part( 'template-parts/home/section', $section );
	}

endif;

get_footer();
