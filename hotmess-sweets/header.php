<?php
/**
 * The header for the theme.
 *
 * @package Hotmess_Sweets
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'hs-body' ); ?>>
<?php wp_body_open(); ?>
<div id="page" class="hs-site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'hotmess-sweets' ); ?></a>

	<header id="masthead" class="hs-header">
		<div class="hs-header-inner">
			<div class="hs-brand-wrap">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="hs-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<span class="hs-brand-emoji" aria-hidden="true">🍬</span>
						<span class="hs-site-title"><?php bloginfo( 'name' ); ?></span>
					</a>
					<?php
					$hotmess_sweets_description = get_bloginfo( 'description', 'display' );
					if ( $hotmess_sweets_description || is_customize_preview() ) :
						?>
						<p class="hs-site-description screen-reader-text"><?php echo esc_html( $hotmess_sweets_description ); ?></p>
					<?php endif; ?>
				<?php endif; ?>
			</div>

			<button class="hs-menu-toggle" aria-controls="site-navigation" aria-expanded="false">
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'hotmess-sweets' ); ?></span>
				<span aria-hidden="true">☰</span>
			</button>

			<nav id="site-navigation" class="hs-nav" aria-label="<?php esc_attr_e( 'Primary Menu', 'hotmess-sweets' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'hs-primary-menu',
						'container'      => false,
						'fallback_cb'    => 'hotmess_sweets_menu_fallback',
					)
				);
				?>
			</nav>
		</div>
	</header>

	<div id="content" class="hs-main">