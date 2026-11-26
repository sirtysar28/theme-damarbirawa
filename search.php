<?php
/**
 * Hasil pencarian
 *
 * @package Damarbirawa_V2
 */

get_header();
?>
<div class="dbv2-container dbv2-content-area">
	<div class="dbv2-content-grid">
		<div id="primary" class="dbv2-content">
			<header class="dbv2-page-head">
				<h1 class="dbv2-page-title">
					<?php
					/* translators: %s: kata kunci */
					printf( esc_html__( 'Hasil Pencarian: %s', 'damarbirawa-v2' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
					?>
				</h1>
			</header>

			<?php if ( have_posts() ) : ?>
				<div class="dbv2-grid dbv2-grid-3">
					<?php
					while ( have_posts() ) :
						the_post();
						dbv2_post_card();
					endwhile;
					?>
				</div>
				<?php
				the_posts_pagination( array(
					'mid_size'  => 2,
					'prev_text' => '&larr;',
					'next_text' => '&rarr;',
				) );
				?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php
get_footer();
