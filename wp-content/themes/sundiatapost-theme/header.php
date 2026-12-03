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
		} else {
			?>
			<nav class="primary-nav" aria-label="Primary Navigation">
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ?: home_url( '/product/' ) ); ?>">Editions Archive</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#founding-100' ) ); ?>">Founding 100</a></li>
					<li><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">Pricing</a></li>
					<?php if ( is_user_logged_in() ) : ?>
						<li><a href="<?php echo esc_url( home_url( '/profile/' ) ); ?>">My Account</a></li>
					<?php else : ?>
						<li><a href="<?php echo esc_url( home_url( '/login/' ) ); ?>">Login</a></li>
						<li><a href="<?php echo esc_url( home_url( '/signup/' ) ); ?>" class="nav-cta">Subscribe</a></li>
					<?php endif; ?>
				</ul>
			</nav>
			<?php
		}
		?>
	</div>
</header>