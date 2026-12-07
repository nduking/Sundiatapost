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

		<?php
		$sp_logged_in = is_user_logged_in();
		$sp_on_login  = is_page() && (int) get_queried_object_id() === (int) sp_find_page_with_shortcode( array( 'presspaywall_login', 'aeropaywall_login' ) );
		$sp_on_signup = sp_current_section() === 'pricing'; // the sign-up and pricing pages
		?>
		<div class="sp-header__actions">
			<?php if ( $sp_logged_in ) : ?>
				<div class="sp-account" data-sp-account>
					<button type="button" class="sp-btn sp-btn--outline sp-btn--sm sp-account__toggle" aria-expanded="false" aria-controls="sp-account-menu"<?php echo sp_current_section() === 'account' ? ' aria-current="page"' : ''; ?>>
						<?php echo sp_icon( 'person' ); ?><span><?php esc_html_e( 'My Account', 'sundiatapost' ); ?></span><?php echo sp_icon( 'expand_more', 'sp-account__chevron' ); ?>
					</button>
					<ul id="sp-account-menu" class="sp-account__menu" hidden>
						<li><a href="<?php echo esc_url( sp_account_url() ); ?>"><?php echo sp_icon( 'person' ); ?><span><?php esc_html_e( 'My Account', 'sundiatapost' ); ?></span></a></li>
						<li><a href="<?php echo esc_url( sp_logout_url() ); ?>" class="sp-account__logout"><?php echo sp_icon( 'logout' ); ?><span><?php esc_html_e( 'Log out', 'sundiatapost' ); ?></span></a></li>
					</ul>
				</div>
			<?php else : ?>
				<a href="<?php echo esc_url( sp_login_url() ); ?>" class="sp-btn sp-btn--outline sp-btn--sm"<?php echo $sp_on_login ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Log in', 'sundiatapost' ); ?></a>
				<a href="<?php echo esc_url( sp_signup_url() ); ?>" class="sp-btn sp-btn--primary sp-btn--sm"<?php echo $sp_on_signup ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Sign up', 'sundiatapost' ); ?></a>
			<?php endif; ?>
		</div>

		<button type="button" class="sp-icon-btn sp-nav-toggle" aria-expanded="false" aria-controls="sp-mobile-nav" aria-label="<?php esc_attr_e( 'Open navigation menu', 'sundiatapost' ); ?>" data-label-open="<?php esc_attr_e( 'Open navigation menu', 'sundiatapost' ); ?>" data-label-close="<?php esc_attr_e( 'Close navigation menu', 'sundiatapost' ); ?>">
			<?php echo sp_icon( 'menu', 'sp-icon--menu' ) . sp_icon( 'close', 'sp-icon--close' ); ?>
		</button>
	</div>

	<nav id="sp-mobile-nav" class="sp-mobile-nav" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'sundiatapost' ); ?>" hidden>
		<?php foreach ( $sp_items as $item ) : ?>
			<a href="<?php echo esc_url( $item[1] ); ?>"<?php echo $item[2] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item[0] ); ?></a>
		<?php endforeach; ?>
		<div class="sp-mobile-nav__actions">
			<?php if ( $sp_logged_in ) : ?>
				<a href="<?php echo esc_url( sp_account_url() ); ?>" class="sp-mobile-nav__account"<?php echo sp_current_section() === 'account' ? ' aria-current="page"' : ''; ?>><?php echo sp_icon( 'person' ); ?><span><?php esc_html_e( 'My Account', 'sundiatapost' ); ?></span></a>
				<a href="<?php echo esc_url( sp_logout_url() ); ?>" class="sp-mobile-nav__account"><?php echo sp_icon( 'logout' ); ?><span><?php esc_html_e( 'Log out', 'sundiatapost' ); ?></span></a>
			<?php else : ?>
				<a href="<?php echo esc_url( sp_login_url() ); ?>" class="sp-btn sp-btn--outline sp-btn--block"<?php echo $sp_on_login ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Log in', 'sundiatapost' ); ?></a>
				<a href="<?php echo esc_url( sp_signup_url() ); ?>" class="sp-btn sp-btn--primary sp-btn--block"<?php echo $sp_on_signup ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Sign up', 'sundiatapost' ); ?></a>
			<?php endif; ?>
		</div>
	</nav>
</header>
