<?php
/**
 * Sundiata Post – Sovereignty Call: theme setup.
 *
 * Presentation only. Site features (PDF downloads, the [sp_email] shortcode) live in the
 * companion plugin "Sundiata Post Essentials"; subscriptions live in the PressPaywall plugin.
 * The theme works without either and simply hides what they provide.
 *
 * @package sundiatapost
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SUNDIATAPOST_VERSION', '2.1.0' );

require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/customizer.php';

if ( ! function_exists( 'sundiatapost_setup' ) ) :
	/**
	 * Theme defaults and WordPress feature support.
	 */
	function sundiatapost_setup() {
		load_theme_textdomain( 'sundiatapost', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Logo: Appearance → Customize → Site Identity → Logo. Replaces the "SundiataPost" wordmark when set.
		add_theme_support( 'custom-logo', array(
			'height'               => 120,
			'width'                => 480,
			'flex-height'          => true,
			'flex-width'           => true,
			'unlink-homepage-logo' => false,
		) );

		// The block/classic editor previews posts with the theme's fonts and article styles.
		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'assets/fonts/web/fonts.css', 'assets/css/editor-style.css' ) );

		register_nav_menus( array(
			'primary' => __( 'Primary Menu', 'sundiatapost' ),
			'footer'  => __( 'Footer Menu', 'sundiatapost' ),
		) );

		add_image_size( 'sp-card', 960, 540, true );  // 16:9 post cards.
		add_image_size( 'sp-lead', 1600, 900, true ); // Lead essay / homepage hero.
	}
endif;
add_action( 'after_setup_theme', 'sundiatapost_setup' );

/**
 * Widest content (px) that embeds and images should fill: the article column.
 */
function sundiatapost_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'sundiatapost_content_width', 820 ); // phpcs:ignore WPThemeReview.CoreFunctionality.PrefixAllGlobals.NonPrefixedVariableFound
}
add_action( 'after_setup_theme', 'sundiatapost_content_width', 0 );

/**
 * Front-end styles and scripts. Fonts are bundled with the theme (no third-party requests).
 * Versioned by file modification time so browsers fetch a file again whenever it changes.
 */
function sundiatapost_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'sundiatapost-fonts', $uri . '/assets/fonts/web/fonts.css', array(), (string) filemtime( $dir . '/assets/fonts/web/fonts.css' ) );
	wp_enqueue_style( 'sundiatapost-style', get_stylesheet_uri(), array( 'sundiatapost-fonts' ), (string) filemtime( $dir . '/style.css' ) );
	wp_enqueue_script( 'sundiatapost-theme', $uri . '/assets/js/theme.js', array(), (string) filemtime( $dir . '/assets/js/theme.js' ), true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'sundiatapost_assets' );

/**
 * Preload the two fonts used above the fold so headings and body text don't reflow.
 */
function sundiatapost_preload_fonts() {
	$uri = get_template_directory_uri() . '/assets/fonts/web/';
	foreach ( array( 'Poppins-400-latin.woff2', 'Bitter-700-latin.woff2' ) as $file ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $uri . $file ) );
	}
}
add_action( 'wp_head', 'sundiatapost_preload_fonts', 1 );

/**
 * wp-login.php: show the site footer below the login form.
 * Uses a small self-contained stylesheet; the full theme CSS would restyle the login form.
 * Skipped for the in-dashboard "session expired" login popup (interim login).
 */
function sundiatapost_login_footer_enabled() {
	return empty( $GLOBALS['interim_login'] ) && ! isset( $_REQUEST['interim-login'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}

function sundiatapost_login_assets() {
	if ( ! sundiatapost_login_footer_enabled() ) {
		return;
	}
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'sundiatapost-fonts', $uri . '/assets/fonts/web/fonts.css', array(), (string) filemtime( $dir . '/assets/fonts/web/fonts.css' ) );
	wp_enqueue_style( 'sundiatapost-login-footer', $uri . '/assets/css/login-footer.css', array( 'login', 'sundiatapost-fonts' ), (string) filemtime( $dir . '/assets/css/login-footer.css' ) );

	// Show the site logo (if one is set) instead of the WordPress logo above the login form.
	$logo = sp_logo_src( 'medium' );
	if ( $logo ) {
		wp_add_inline_style( 'sundiatapost-login-footer', sprintf(
			'#login h1 a{background-image:url("%s");background-size:contain;background-position:center;width:100%%;max-width:320px;height:96px;}',
			esc_url_raw( $logo )
		) );
	}
}
add_action( 'login_enqueue_scripts', 'sundiatapost_login_assets' );

function sundiatapost_login_footer() {
	if ( sundiatapost_login_footer_enabled() ) {
		get_template_part( 'template-parts/site-footer' );
	}
}
add_action( 'login_footer', 'sundiatapost_login_footer' );

/** Login logo links to the site, not wordpress.org, and is labelled with the site name. */
function sundiatapost_login_headerurl() {
	return home_url( '/' );
}
add_filter( 'login_headerurl', 'sundiatapost_login_headerurl' );

function sundiatapost_login_headertext() {
	return get_bloginfo( 'name' );
}
add_filter( 'login_headertext', 'sundiatapost_login_headertext' );

/**
 * The theme confirms a successful payment with its own toast (footer.php, theme.js),
 * so the paywall plugin's plain notice is turned off.
 */
add_filter( 'presspaywall_show_payment_notice', '__return_false' );
