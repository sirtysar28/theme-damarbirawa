<?php
/**
 * Section: Portofolio (CPT proyek)
 *
 * @package Damarbirawa_V2
 */

$count = max( 3, (int) get_theme_mod( 'dbv2_portfolio_count', 6 ) );
$projects = new WP_Query( array(
	'post_type'           => 'proyek',
	'posts_per_page'      => $count,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );

/* Sembunyikan otomatis bila belum ada proyek */
if ( ! $projects->have_posts() ) {
	return;
}
?>
<section id="portofolio" class="dbv2-portfolio">
	<div class="dbv2-container">
		<?php
		dbv2_section_header(
			__( 'Portofolio', 'damarbirawa-v2' ),
			get_theme_mod( 'dbv2_portfolio_title', dbv2_defaults()['dbv2_portfolio_title'] )
		);
		?>
		<div class="dbv2-grid dbv2-grid-3">
			<?php
			while ( $projects->have_posts() ) :
				$projects->the_post();
				?>
				<article <?php post_class( 'dbv2-card-post' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="dbv2-card-post-thumb" href="<?php the_permalink(); ?>">
							<?php the_post_thumbnail( 'dbv2-card' ); ?>
							<?php
							$terms = get_the_terms( get_the_ID(), 'lokasi_proyek' );
							if ( $terms && ! is_wp_error( $terms ) ) {
								echo '<span class="dbv2-card-post-cat">' . esc_html( $terms[0]->name ) . '</span>';
							}
							?>
						</a>
					<?php endif; ?>
					<div class="dbv2-card-post-body">
						<h3 class="dbv2-card-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p class="dbv2-card-post-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 14 ) ); ?></p>
						<a class="dbv2-card-post-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Lihat Detail', 'damarbirawa-v2' ); ?> <span aria-hidden="true">&rarr;</span></a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php if ( get_post_type_archive_link( 'proyek' ) ) : ?>
			<div class="dbv2-section-actions">
				<a class="dbv2-btn dbv2-btn-outline" href="<?php echo esc_url( get_post_type_archive_link( 'proyek' ) ); ?>">
					<?php esc_html_e( 'Lihat Semua Proyek', 'damarbirawa-v2' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
	<?php wp_reset_postdata(); ?>
</section>
