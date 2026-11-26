<?php
/**
 * Template halaman
 *
 * @package Damarbirawa_V2
 */

get_header();

while ( have_posts() ) :
	the_post();

	$is_elementor = dbv2_is_elementor();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( $is_elementor ? 'dbv2-page elementor-page' : 'dbv2-page' ); ?>>

		<?php if ( ! $is_elementor ) : ?>
			<header class="dbv2-page-head-hero">
				<div class="dbv2-container">
					<h1 class="dbv2-page-title"><?php the_title(); ?></h1>
				</div>
			</header>
		<?php endif; ?>

		<div class="dbv2-container dbv2-content-area<?php echo $is_elementor ? ' is-elementor' : ''; ?>">
			<div class="dbv2-page-content">
				<?php
				the_content();

				wp_link_pages( array(
					'before' => '<div class="dbv2-page-links">' . esc_html__( 'Halaman:', 'damarbirawa-v2' ),
					'after'  => '</div>',
				) );
				?>
			</div>
		</div>

		<?php
		if ( comments_open() || get_comments_number() ) {
			echo '<div class="dbv2-container dbv2-content-area">';
			comments_template();
			echo '</div>';
		}
		?>
	</article>
	<?php
endwhile;

get_footer();
