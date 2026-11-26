<?php
/**
 * Header — Damar Birawa V2
 *
 * @package Damarbirawa_V2
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Lewati ke konten', 'damarbirawa-v2' ); ?></a>

<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) : ?>

	<?php if ( get_theme_mod( 'dbv2_topbar_show', 1 ) ) : ?>
	<div class="dbv2-topbar">
		<div class="dbv2-container dbv2-topbar-inner">
			<div class="dbv2-topbar-items">
				<?php if ( dbv2_get( 'dbv2_phone' ) ) : ?>
					<a href="tel:<?php echo esc_attr( preg_replace( '/\D/', '', dbv2_get( 'dbv2_phone' ) ) ); ?>">
						<?php dbv2_icon( 'phone', 15 ); ?><?php echo esc_html( dbv2_get( 'dbv2_phone' ) ); ?>
					</a>
				<?php endif; ?>
				<?php if ( dbv2_get( 'dbv2_email' ) ) : ?>
					<a href="mailto:<?php echo esc_attr( dbv2_get( 'dbv2_email' ) ); ?>">
						<?php dbv2_icon( 'mail', 15 ); ?><?php echo esc_html( dbv2_get( 'dbv2_email' ) ); ?>
					</a>
				<?php endif; ?>
				<?php if ( dbv2_get( 'dbv2_address' ) ) : ?>
					<span class="dbv2-topbar-address">
						<?php dbv2_icon( 'pin', 15 ); ?><?php echo esc_html( dbv2_get( 'dbv2_address' ) ); ?>
					</span>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<header id="masthead" class="dbv2-header<?php echo get_theme_mod( 'dbv2_header_sticky', 1 ) ? ' is-sticky' : ''; ?>">
		<div class="dbv2-container dbv2-header-inner">
			<?php dbv2_site_logo(); ?>

			<nav id="site-navigation" class="dbv2-nav" aria-label="<?php esc_attr_e( 'Menu Utama', 'damarbirawa-v2' ); ?>">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'menu_class'     => 'dbv2-menu',
					'container'      => false,
					'fallback_cb'    => 'dbv2_nav_fallback',
					'depth'          => 2,
				) );
				?>
			</nav>

			<div class="dbv2-header-actions">
				<?php if ( dbv2_get( 'dbv2_nav_cta_text' ) ) : ?>
					<a class="dbv2-btn dbv2-btn-accent dbv2-btn-sm dbv2-header-cta" href="<?php echo esc_url( dbv2_get( 'dbv2_nav_cta_link' ) ); ?>">
						<?php dbv2_icon( 'chat', 16 ); ?>
						<?php echo esc_html( dbv2_get( 'dbv2_nav_cta_text' ) ); ?>
					</a>
				<?php endif; ?>
				<button class="dbv2-burger" aria-controls="dbv2-mobile-menu" aria-expanded="false">
					<span></span><span></span><span></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'damarbirawa-v2' ); ?></span>
				</button>
			</div>
		</div>

		<div id="dbv2-mobile-menu" class="dbv2-mobile-menu">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_class'     => 'dbv2-menu',
				'container'      => false,
				'fallback_cb'    => 'dbv2_nav_fallback',
				'depth'          => 2,
			) );
			?>
			<a class="dbv2-btn dbv2-btn-accent dbv2-mobile-cta" href="<?php echo esc_url( dbv2_get( 'dbv2_nav_cta_link' ) ); ?>">
				<?php echo esc_html( dbv2_get( 'dbv2_nav_cta_text' ) ); ?>
			</a>
		</div>
	</header>

<?php endif; ?>

<main id="content" class="dbv2-site-main">
<?php
dbv2_breadcrumb();
