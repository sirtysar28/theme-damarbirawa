<?php
/**
 * Section: Artikel Terbaru
 *
 * @package Damarbirawa_V2
 */

$count = max( 2, (int) get_theme_mod( 'dbv2_blog_count', 3 ) );
$posts_query = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => $count,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );

if ( ! $posts_query->have_posts() ) {
	return;
}
?>
<section id="blog" class="dbv2-blog">
	<div class="dbv2-container">
		<?php
		dbv2_section_header(
			__( 'Blog', 'damarbirawa-v2' ),
			get_theme_mod( 'dbv2_blog_title', dbv2_defaults()['dbv2_blog_title'] )
		);
		?>
		<div class="dbv2-grid dbv2-grid-3">
			<?php
			while ( $posts_query->have_posts() ) :
				$posts_query->the_post();
				dbv2_post_card();
			endwhile;
			?>
		</div>

		<?php $blog_url = get_permalink( get_option( 'page_for_posts' ) ); ?>
		<?php if ( ! $blog_url && 'page' !== get_option( 'show_on_front' ) ) { $blog_url = home_url( '/' ); } ?>
		<?php if ( $blog_url ) : ?>
			<div class="dbv2-section-actions">
				<a class="dbv2-btn dbv2-btn-outline" href="<?php echo esc_url( $blog_url ); ?>">
					<?php esc_html_e( 'Semua Artikel', 'damarbirawa-v2' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
	<?php wp_reset_postdata(); ?>
</section>
