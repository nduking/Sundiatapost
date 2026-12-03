<?php
/**
 * Site header. Pass array( 'variant' => 'auth' ) to get_header() for the minimal sign-in header.
 *
 * @package sundiatapost
 */

$sp_variant = isset( $args['variant'] ) ? $args['variant'] : 'default';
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
<a class="sp-skip-link" href="#sp-main"><?php esc_html_e( 'Skip to content', 'sundiatapost' ); ?></a>

<div class="sp-page">

<header class="sp-header"<?php echo $sp_variant === 'auth' ? ' style="position:static"' : ''; ?>>
	<div class="sp-container sp-header__inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sp-brand" aria-label="<?php esc_attr_e( 'Sundiata Post — Sovereignty Call, home', 'sundiatapost' ); ?>">
			<span class="sp-brand__mark">
				<span class="sp-brand__dot" aria-hidden="true"></span>
				<span class="sp-brand__name">SundiataPost</span>
			</span>
			<span class="sp-brand__rule" aria-hidden="true"></span>
			<span class="sp-brand__pub">Sovereignty Call</span>
		</a>

		<?php if ( $sp_variant === 'auth' ) : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sp-back-link">
				<?php echo sp_icon( 'arrow_back' ); ?>
				<span><?php esc_html_e( 'Back to Homepage', 'sundiatapost' ); ?></span>
			</a>
		<?php else : ?>
			<?php $sp_items = sp_nav_items(); ?>
			<nav class="sp-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'sundiatapost' ); ?>">
				<?php foreach ( $sp_items as $item ) : ?>
					<a href="<?php echo esc_url( $item[1] ); ?>"<?php echo $item[2] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item[0] ); ?></a>
				<?php endforeach; ?>
			</nav>

			<button type="button" class="sp-icon-btn sp-nav-toggle" aria-expanded="false" aria-controls="sp-mobile-nav" aria-label="<?php esc_attr_e( 'Open navigation menu', 'sundiatapost' ); ?>" data-label-open="<?php esc_attr_e( 'Open navigation menu', 'sundiatapost' ); ?>" data-label-close="<?php esc_attr_e( 'Close navigation menu', 'sundiatapost' ); ?>">
				<?php echo sp_icon( 'menu', 'sp-icon--menu' ) . sp_icon( 'close', 'sp-icon--close' ); ?>
			</button>
		<?php endif; ?>
	</div>

	<?php if ( $sp_variant !== 'auth' ) : ?>
		<nav id="sp-mobile-nav" class="sp-mobile-nav" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'sundiatapost' ); ?>" hidden>
			<?php foreach ( $sp_items as $item ) : ?>
				<a href="<?php echo esc_url( $item[1] ); ?>"<?php echo $item[2] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item[0] ); ?></a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
</header>
