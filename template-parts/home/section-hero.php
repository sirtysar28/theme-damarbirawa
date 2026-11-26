<?php
/**
 * Section: Hero
 *
 * @package Damarbirawa_V2
 */

$words = wp_list_pluck( dbv2_items( 'dbv2_hero_words' ), 'word' );
$words = array_filter( $words );
$pills = wp_list_pluck( dbv2_items( 'dbv2_hero_pills' ), 'pill' );
$pills = array_filter( $pills );
$img   = get_theme_mod( 'dbv2_hero_image' );

$bg_type     = get_theme_mod( 'dbv2_hero_bg_type', 'gradient' );
$bg_img      = get_theme_mod( 'dbv2_hero_bg_image' );
$bg_video    = get_theme_mod( 'dbv2_hero_bg_video' );
$overlay     = get_theme_mod( 'dbv2_hero_bg_overlay', '#133046' );
$opacity     = (float) get_theme_mod( 'dbv2_hero_bg_overlay_opacity', 0.65 );
$youtube_id  = ( 'video' === $bg_type && $bg_video ) ? dbv2_get_youtube_id( $bg_video ) : false;
?>
<section id="beranda" class="dbv2-hero dbv2-hero-bg-<?php echo esc_attr( $bg_type ); ?>">
	<div class="dbv2-hero-bg" aria-hidden="true">
		<?php if ( 'gradient' === $bg_type ) : ?>
			<span class="dbv2-hero-blob dbv2-hero-blob-1"></span>
			<span class="dbv2-hero-blob dbv2-hero-blob-2"></span>
			<span class="dbv2-hero-grid"></span>
		<?php elseif ( 'image' === $bg_type && $bg_img ) : ?>
			<div class="dbv2-hero-bg-photo" style="background-image:url('<?php echo esc_url( $bg_img ); ?>')"></div>
			<div class="dbv2-hero-bg-overlay" style="background:linear-gradient(135deg, <?php echo dbv2_hex_to_rgba( $overlay, $opacity ); // phpcs:ignore ?>, <?php echo dbv2_hex_to_rgba( $overlay, round( max( 0, $opacity - 0.2 ), 2 ) ); // phpcs:ignore ?>)"></div>
		<?php elseif ( 'video' === $bg_type && $bg_video ) : ?>
			<?php if ( ! $youtube_id ) : ?>
				<video class="dbv2-hero-bg-video" autoplay muted loop playsinline preload="metadata" aria-hidden="true">
					<source src="<?php echo esc_url( $bg_video ); ?>" type="video/mp4">
				</video>
			<?php else : ?>
				<div class="dbv2-hero-bg-yt">
					<iframe src="https://www.youtube.com/embed/<?php echo esc_attr( $youtube_id ); ?>?autoplay=1&mute=1&loop=1&playlist=<?php echo esc_attr( $youtube_id ); ?>&controls=0&rel=0&modestbranding=1&playsinline=1&disablekb=1&iv_load_policy=3&fs=0" frameborder="0" allow="autoplay; encrypted-media" tabindex="-1" title="background"></iframe>
				</div>
			<?php endif; ?>
			<div class="dbv2-hero-bg-overlay" style="background:linear-gradient(135deg, <?php echo dbv2_hex_to_rgba( $overlay, $opacity ); // phpcs:ignore ?>, <?php echo dbv2_hex_to_rgba( $overlay, round( max( 0, $opacity - 0.2 ), 2 ) ); // phpcs:ignore ?>)"></div>
		<?php endif; ?>
	</div>

	<div class="dbv2-container dbv2-hero-inner">
		<div class="dbv2-hero-content">
			<?php if ( dbv2_get( 'dbv2_hero_badge' ) ) : ?>
				<span class="dbv2-hero-badge">
					<span class="dbv2-hero-badge-dot" aria-hidden="true"></span>
					<?php echo esc_html( dbv2_get( 'dbv2_hero_badge' ) ); ?>
				</span>
			<?php endif; ?>

			<h1 class="dbv2-hero-title">
				<?php echo esc_html( dbv2_get( 'dbv2_hero_title' ) ); ?>
				<?php if ( $words ) : ?>
					<span class="dbv2-hero-rotator" aria-hidden="true">
						<span class="dbv2-hero-rotator-list dbv2-rotator" data-interval="2600">
							<?php foreach ( $words as $w ) : ?>
								<span class="dbv2-hero-rotator-item"><?php echo esc_html( $w ); ?></span>
							<?php endforeach; ?>
						</span>
					</span>
					<span class="screen-reader-text"><?php echo esc_html( implode( ', ', $words ) ); ?></span>
				<?php endif; ?>
			</h1>

			<?php if ( $pills ) : ?>
				<div class="dbv2-hero-pills">
					<?php foreach ( $pills as $p ) : ?>
						<span class="dbv2-pill"><?php echo esc_html( $p ); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( dbv2_get( 'dbv2_hero_subtitle' ) ) : ?>
				<p class="dbv2-hero-sub"><?php echo esc_html( dbv2_get( 'dbv2_hero_subtitle' ) ); ?></p>
			<?php endif; ?>

			<div class="dbv2-hero-actions">
				<?php if ( dbv2_get( 'dbv2_hero_btn1_text' ) ) : ?>
					<a class="dbv2-btn dbv2-btn-accent" href="<?php echo esc_url( dbv2_get( 'dbv2_hero_btn1_link' ) ); ?>">
						<?php dbv2_icon( 'chat', 18 ); ?>
						<?php echo esc_html( dbv2_get( 'dbv2_hero_btn1_text' ) ); ?>
					</a>
				<?php endif; ?>
				<?php if ( dbv2_get( 'dbv2_hero_btn2_text' ) ) : ?>
					<a class="dbv2-btn dbv2-btn-outline-light" href="<?php echo esc_url( dbv2_get( 'dbv2_hero_btn2_link' ) ); ?>">
						<?php dbv2_icon( 'document', 18 ); ?>
						<?php echo esc_html( dbv2_get( 'dbv2_hero_btn2_text' ) ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<div class="dbv2-hero-media">
			<div class="dbv2-hero-media-frame">
				<?php if ( $img ) : ?>
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( dbv2_get( 'dbv2_hero_badge' ) ); ?>" loading="eager">
				<?php else : ?>
					<div class="dbv2-hero-media-placeholder">
						<?php dbv2_icon( 'building', 64 ); ?>
						<p><?php esc_html_e( 'Unggah gambar hero melalui Customize → Hero', 'damarbirawa-v2' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
			<div class="dbv2-hero-chip dbv2-hero-chip-1">
				<?php dbv2_icon( 'shield', 20 ); ?>
				<span><?php esc_html_e( 'Legalitas Terjamin', 'damarbirawa-v2' ); ?></span>
			</div>
			<div class="dbv2-hero-chip dbv2-hero-chip-2">
				<?php dbv2_icon( 'users', 20 ); ?>
				<span><?php esc_html_e( 'Pendampingan Lengkap', 'damarbirawa-v2' ); ?></span>
			</div>
		</div>
	</div>
</section>
