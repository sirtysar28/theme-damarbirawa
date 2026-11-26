<?php
/**
 * Template Name: Fullwidth (Tanpa Container)
 * Template Post Type: page
 *
 * Cocok untuk membangun halaman dengan Elementor tanpa pembatas lebar theme.
 *
 * @package Damarbirawa_V2
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="dbv2-fullwidth-content<?php echo dbv2_is_elementor() ? ' is-elementor' : ''; ?>">
		<?php the_content(); ?>
	</div>
	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
endwhile;

get_footer();
