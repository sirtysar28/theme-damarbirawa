<?php
/**
 * Template single post
 *
 * @package Damarbirawa_V2
 */

get_header();
?>
<div class="dbv2-container dbv2-content-area">
	<div class="dbv2-content-grid">
		<div id="primary" class="dbv2-content">

			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'dbv2-single' ); ?>>
					<header class="dbv2-single-head">
						<?php
						$cats = get_the_category();
						if ( $cats ) {
							echo '<a class="dbv2-single-cat" href="' . esc_url( get_category_link( $cats[0] ) ) . '">' . esc_html( $cats[0]->name ) . '</a>';
						}
						?>
						<h1 class="dbv2-single-title"><?php the_title(); ?></h1>
						<div class="dbv2-single-meta">
							<span><?php echo esc_html( get_the_author() ); ?></span>
							<span aria-hidden="true">&bull;</span>
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						</div>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="dbv2-single-thumb">
							<?php the_post_thumbnail( 'dbv2-wide' ); ?>
						</figure>
					<?php endif; ?>

					<div class="dbv2-single-content">
						<?php
						the_content();
						wp_link_pages( array(
							'before' => '<div class="dbv2-page-links">' . esc_html__( 'Halaman:', 'damarbirawa-v2' ),
							'after'  => '</div>',
						) );
						?>
					</div>

					<?php the_tags( '<footer class="dbv2-single-tags">', '', '</footer>' ); ?>
				</article>

				<nav class="dbv2-post-nav">
					<?php previous_post_link( '<span class="dbv2-post-nav-prev">%link</span>', '&larr; %title' ); ?>
					<?php next_post_link( '<span class="dbv2-post-nav-next">%link</span>', '%title &rarr;' ); ?>
				</nav>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			<?php endwhile; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php
get_footer();
