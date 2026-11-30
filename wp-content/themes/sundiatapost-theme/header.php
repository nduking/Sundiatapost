<?php
/**
 * Theme header – includes <head> and opening <body>.
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/sundiatapost-icon-192.jpg' ); ?>" sizes="192x192">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="site-header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-brand">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/sundiatapost-logo-2026.jpg' ); ?>" alt="Sundiata Post" class="site-logo">
			<span class="site-subbrand">Sovereignty Call</span>
		</a>
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu( array(
				'theme_location'  => 'primary',
				'container'       => 'nav',
				'container_class' => 'primary-nav',
			) );
		}
		?>
	</div>
</header>