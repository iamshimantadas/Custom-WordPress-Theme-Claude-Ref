<?php defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php
	$favicon = avenix_img_url( get_field( 'header_favicon', 'option' ) );
	if ( ! has_site_icon() && $favicon ) :
		?>
		<link rel="shortcut icon" type="image/png" href="<?php echo esc_url( $favicon ); ?>">
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<div class="preloader">
		<div class="loading-container">
			<div class="loading"></div>
			<div id="loading-icon"><?php avenix_img( get_field( 'preloader_icon', 'option' ) ); ?></div>
		</div>
	</div>

	<header class="main-header">
		<div class="header-sticky">
			<nav class="navbar navbar-expand-lg">
				<div class="container">
					<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php
						$logo = get_field( 'header_logo', 'option' );
						if ( avenix_img_url( $logo ) ) {
							avenix_img( $logo, get_bloginfo( 'name' ) );
						} else {
							bloginfo( 'name' );
						}
						?>
					</a>

					<div class="collapse navbar-collapse main-menu">
						<div class="nav-menu-wrapper">
							<?php
							wp_nav_menu( array(
								'theme_location' => 'primary',
								'container'      => false,
								'menu_id'        => 'menu',
								'menu_class'     => 'navbar-nav mr-auto',
								'fallback_cb'    => false,
							) );
							?>
						</div>
						<div class="header-btn d-inline-flex">
							<?php avenix_button( get_field( 'header_button', 'option' ), 'btn-default' ); ?>
						</div>
					</div>
					<div class="navbar-toggle"></div>
				</div>
			</nav>
			<div class="responsive-menu"></div>
		</div>
	</header>
