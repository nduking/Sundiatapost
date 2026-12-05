<?php
/**
 * Site header with the full navigation, shared by every page and post.
 *
 * @package sundiatapost
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php if ( ! has_site_icon() ) : // A Site Icon set in Customize → Site Identity replaces this default. ?>
		<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/sundiatapost-icon-192.jpg' ); ?>" sizes="192x192">
	<?php endif; ?>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sp-skip-link" href="#sp-main"><?php esc_html_e( 'Skip to content', 'sundiatapost' ); ?></a>

<div class="sp-page">

<header class="sp-header">
	<div class="sp-container sp-header__inner">
		<?php $sp_logo_id = (int) get_theme_mod( 'custom_logo' ); ?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sp-brand<?php echo $sp_logo_id ? ' sp-brand--logo' : ''; ?>" aria-label="<?php esc_attr_e( 'Sundiata Post — Sovereignty Call, home', 'sundiatapost' ); ?>">
			<?php if ( $sp_logo_id ) : ?>
				<?php echo wp_get_attachment_image( $sp_logo_id, 'medium', false, array( 'class' => 'sp-brand__logo', 'alt' => '', 'loading' => 'eager', 'decoding' => 'async', 'sizes' => '200px' ) ); ?>
			<?php else : ?>
				<span class="sp-brand__mark">
					<span class="sp-brand__dot" aria-hidden="true"></span>
					<span class="sp-brand__name">SundiataPost</span>
				</span>
			<?php endif; ?>
			<span class="sp-brand__rule" aria-hidden="true"></span>
			<span class="sp-brand__pub">Sovereignty Call</span>
		</a>

		<?php $sp_items = sp_nav_items(); ?>
		<nav class="sp-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'sundiatapost' ); ?>">
			<?php foreach ( $sp_items as $item ) : ?>
				<a href="<?php echo esc_url( $item[1] ); ?>"<?php echo $item[2] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item[0] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<button type="button" class="sp-icon-btn sp-nav-toggle" aria-expanded="false" aria-controls="sp-mobile-nav" aria-label="<?php esc_attr_e( 'Open navigation menu', 'sundiatapost' ); ?>" data-label-open="<?php esc_attr_e( 'Open navigation menu', 'sundiatapost' ); ?>" data-label-close="<?php esc_attr_e( 'Close navigation menu', 'sundiatapost' ); ?>">
			<?php echo sp_icon( 'menu', 'sp-icon--menu' ) . sp_icon( 'close', 'sp-icon--close' ); ?>
		</button>
	</div>

	<nav id="sp-mobile-nav" class="sp-mobile-nav" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'sundiatapost' ); ?>" hidden>
		<?php foreach ( $sp_items as $item ) : ?>
			<a href="<?php echo esc_url( $item[1] ); ?>"<?php echo $item[2] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item[0] ); ?></a>
		<?php endforeach; ?>
	</nav>
</header>
