<?php
/**
 * The header template for PK Developer theme.
 *
 * Displays the site header, navigation, and opens the main content area.
 *
 * @package PK_Developer
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php
if ( function_exists( 'wp_body_open' ) ) {
	wp_body_open();
}
?>

<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'pk-developer' ); ?></a>

<header class="site-header" role="banner">
	<div class="container">
		<div class="site-header__inner">

			<div class="site-branding">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-branding__link" rel="home">
						<?php bloginfo( 'name' ); ?>
					</a>
				<?php endif; ?>
			</div><!-- .site-branding -->

			<nav class="nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'pk-developer' ); ?>">
				<button
					class="nav__toggle"
					aria-expanded="false"
					aria-controls="primary-menu"
					aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'pk-developer' ); ?>"
				>
					<span class="nav__toggle-bar"></span>
					<span class="nav__toggle-bar"></span>
					<span class="nav__toggle-bar"></span>
				</button>

				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'nav__list',
						'menu_id'        => 'primary-menu',
						'items_wrap'     => '<ul id="%1$s" class="%2$s" role="menubar">%3$s</ul>',
						'walker'         => new PK_Nav_Walker(),
						'fallback_cb'    => false,
					)
				);
				?>
			</nav><!-- .nav -->

		</div><!-- .site-header__inner -->
	</div><!-- .container -->
</header><!-- .site-header -->

<main id="main-content">
