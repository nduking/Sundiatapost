<?php
/**
 * Template helpers for the Sovereignty Call design.
 *
 * @package sundiatapost
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inline SVG icon (Material Symbols outlined shapes). Decorative: hidden from screen readers.
 */
function sp_icon( $name, $class = '' ) {
	$paths = array(
		'arrow_forward'  => 'M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z',
		'arrow_back'     => 'M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z',
		'menu'           => 'M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z',
		'close'          => 'M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z',
		'share'          => 'M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92s2.92-1.31 2.92-2.92-1.31-2.92-2.92-2.92z',
		'check_circle'   => 'M16.59 7.58L10 14.17l-3.59-3.58L5 12l5 5 8-8zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z',
		'visibility'     => 'M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z',
		'download'       => 'M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z',
		'expand_more'    => 'M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z',
		'person'         => 'M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z',
		'logout'         => 'M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z',
		'lock'           => 'M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z',
		// Brand marks (Simple Icons, CC0).
		'facebook'       => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z',
		'instagram'      => 'M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z',
		'x'              => 'M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z',
		'whatsapp'       => 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z',
		'linkedin'       => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
		'visibility_off' => 'M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="sp-icon ' . esc_attr( $class ) . '" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path fill="currentColor" d="' . $paths[ $name ] . '"/></svg>';
}

/**
 * First published page whose content contains one of the given shortcodes.
 */
function sp_find_page_with_shortcode( $shortcodes ) {
	static $cache = array();
	$key = implode( '|', (array) $shortcodes );
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	global $wpdb;
	$where = array();
	$args  = array();
	foreach ( (array) $shortcodes as $tag ) {
		$where[] = 'post_content LIKE %s';
		$args[]  = '%[' . $wpdb->esc_like( $tag ) . '%';
	}
	$id = (int) $wpdb->get_var( $wpdb->prepare(
		"SELECT ID FROM $wpdb->posts WHERE post_type = 'page' AND post_status = 'publish' AND (" . implode( ' OR ', $where ) . ') LIMIT 1',
		$args
	) );
	return $cache[ $key ] = $id;
}

function sp_page_url( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page && $page->post_status === 'publish' ) {
		return get_permalink( $page );
	}
	return $fallback !== '' ? $fallback : home_url( '/' . $slug . '/' );
}

/** Editions Archive (all posts). */
function sp_editions_url() {
	$pages = get_pages( array( 'meta_key' => '_wp_page_template', 'meta_value' => 'page-editions.php', 'number' => 1 ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $pages ) {
		return get_permalink( $pages[0] );
	}
	return sp_page_url( 'editions', home_url( '/' ) );
}

/** Pricing / subscribe page: the plugin's "pricing" page, else its signup page. */
function sp_pricing_url() {
	foreach ( array( 'pricing', 'signup' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && $page->post_status === 'publish' ) {
			return get_permalink( $page );
		}
	}
	$id = sp_find_page_with_shortcode( array( 'presspaywall_pricing', 'aeropaywall_pricing', 'presspaywall_signup', 'aeropaywall_signup' ) );
	return $id ? get_permalink( $id ) : home_url( '/signup/' );
}

/* -------------------------------------------------------------------------
 * Paywall plugin bridge. Every call into the PressPaywall plugin goes through
 * these, so a plugin error (or an older AeroPaywall build) can't take the
 * whole page down: the error is written to the PHP error log and the page
 * renders with a short notice in place of the failed section.
 * ---------------------------------------------------------------------- */

/**
 * Run $fn; on any error/exception, log it and return $fallback.
 *
 * @param callable $fn       Work to do.
 * @param mixed    $fallback Value returned if $fn throws.
 * @param string   $context  Label for the log line.
 */
function sp_safely( $fn, $fallback = null, $context = 'paywall' ) {
	try {
		return call_user_func( $fn );
	} catch ( \Throwable $e ) {
		error_log( sprintf( '[sundiatapost] %s failed: %s in %s:%d', $context, $e->getMessage(), $e->getFile(), $e->getLine() ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		return $fallback;
	}
}

/** The paywall plugin's main class name (PressPaywall 2.1+, or the older AeroPaywall), or ''. */
function sp_paywall_class( $suffix = '' ) {
	foreach ( array( 'PressPaywall', 'AeroPaywall' ) as $base ) {
		if ( class_exists( $base . $suffix ) ) {
			return $base . $suffix;
		}
	}
	return '';
}

/** Notice shown where a paywall section could not be displayed. */
function sp_paywall_unavailable_notice() {
	return '<div class="sp-alert sp-alert--error" role="status">' . esc_html__( 'This section is temporarily unavailable. Please refresh the page, or contact us if it keeps happening.', 'sundiatapost' ) . '</div>';
}

/**
 * Render a paywall shortcode by its short name ("pricing", "signup", "login", "profile"...),
 * using whichever prefix the installed plugin registers (presspaywall_ or aeropaywall_).
 *
 * @param string $name Shortcode name without prefix.
 * @param string $atts Raw attribute string, e.g. 'type="b2c"'.
 */
function sp_paywall_shortcode( $name, $atts = '' ) {
	$tag = '';
	foreach ( array( 'presspaywall_', 'aeropaywall_', '' ) as $prefix ) {
		if ( shortcode_exists( $prefix . $name ) ) {
			$tag = $prefix . $name;
			break;
		}
	}
	if ( '' === $tag ) {
		return current_user_can( 'activate_plugins' )
			? '<div class="sp-alert sp-alert--error" role="status">' . esc_html__( 'The PressPaywall plugin is not active, so this section cannot be shown.', 'sundiatapost' ) . '</div>'
			: sp_paywall_unavailable_notice();
	}

	$level = ob_get_level();
	ob_start();
	try {
		$html = do_shortcode( '[' . $tag . ( '' !== $atts ? ' ' . $atts : '' ) . ']' );
		return ob_get_clean() . $html;
	} catch ( \Throwable $e ) {
		while ( ob_get_level() > $level ) {
			ob_end_clean();
		}
		error_log( sprintf( '[sundiatapost] [%s] failed: %s in %s:%d', $tag, $e->getMessage(), $e->getFile(), $e->getLine() ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		return sp_paywall_unavailable_notice();
	}
}

/** Whether a user has an active subscription (individual or through a corporate account). */
function sp_user_is_subscriber( $user_id = 0 ) {
	$user_id = $user_id ? (int) $user_id : get_current_user_id();
	if ( ! $user_id ) {
		return false;
	}
	// The check lives on PressPaywall_Paywall in current versions, on the _B2B class in older ones.
	foreach ( array( '_Paywall', '_B2B' ) as $suffix ) {
		$class = sp_paywall_class( $suffix );
		if ( $class && method_exists( $class, 'user_has_active_access' ) ) {
			return (bool) sp_safely( function () use ( $class, $user_id ) {
				return call_user_func( array( $class, 'user_has_active_access' ), $user_id );
			}, false, 'subscription check' );
		}
	}
	return false;
}

/** The paywall plugin's settings (presspaywall_settings, or aeropaywall_settings in older versions). */
function sp_paywall_settings() {
	foreach ( array( 'presspaywall_settings', 'aeropaywall_settings' ) as $option ) {
		$settings = get_option( $option );
		if ( is_array( $settings ) && $settings ) {
			return $settings;
		}
	}
	return array();
}

/** Sign-up page: the "signup" page, else the pricing/subscribe page. */
function sp_signup_url() {
	$page = get_page_by_path( 'signup' );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return sp_pricing_url();
}

/** Log out, then return to the homepage (WordPress adds the security nonce). */
function sp_logout_url() {
	return wp_logout_url( home_url( '/' ) );
}

function sp_login_url() {
	$id = sp_find_page_with_shortcode( array( 'presspaywall_login', 'aeropaywall_login' ) );
	return $id ? get_permalink( $id ) : wp_login_url();
}

/** "My Account": the plugin profile page when signed in, otherwise the sign-in page. */
function sp_account_url() {
	if ( ! is_user_logged_in() ) {
		return sp_login_url();
	}
	$id = sp_find_page_with_shortcode( array( 'presspaywall_profile', 'aeropaywall_profile' ) );
	return $id ? get_permalink( $id ) : admin_url( 'profile.php' );
}

/**
 * Default footer links (used until a menu is assigned to the "Footer Menu" location).
 * Each points at the published page with that slug, or the slug URL if the page doesn't exist yet.
 *
 * @return array<int, array{label: string, url: string}>
 */
/**
 * URL of the site logo set in Appearance → Customize → Site Identity, or '' when none is set.
 *
 * @param string $size Registered image size.
 */
function sp_logo_src( $size = 'medium' ) {
	$id = (int) get_theme_mod( 'custom_logo' );
	if ( ! $id ) {
		return '';
	}
	$src = wp_get_attachment_image_src( $id, $size );
	return $src ? $src[0] : '';
}

function sp_footer_links() {
	$links = array(
		'about'          => __( 'About', 'sundiatapost' ),
		'advertisement'  => __( 'Advertisement', 'sundiatapost' ),
		'privacy-policy' => __( 'Privacy Policy', 'sundiatapost' ),
		'contact-us'     => __( 'Contact Us', 'sundiatapost' ),
		'the-team'       => __( 'The Team', 'sundiatapost' ),
	);
	$out = array();
	foreach ( $links as $slug => $label ) {
		$url = '';
		if ( 'privacy-policy' === $slug ) {
			$url = get_privacy_policy_url();
		}
		if ( ! $url ) {
			$page = get_page_by_path( $slug );
			$url  = ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
		}
		$out[] = array( 'label' => $label, 'url' => $url );
	}
	return apply_filters( 'sp_footer_links', $out );
}

function sp_founding_url() {
	return home_url( '/#founding-100' );
}

/**
 * Primary navigation items. Uses the "Primary Menu" if one is assigned, otherwise the design's links.
 * Each item: array( label, url, current ).
 */
function sp_nav_items() {
	$items = array();

	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) ) {
		$menu_items = wp_get_nav_menu_items( $locations['primary'] );
		foreach ( (array) $menu_items as $item ) {
			if ( (int) $item->menu_item_parent === 0 ) {
				$items[] = array( $item->title, $item->url, sp_url_is_current( $item->url ) );
			}
		}
		return $items;
	}

	$section = sp_current_section();
	return array(
		array( __( 'Home', 'sundiatapost' ), home_url( '/' ), $section === 'home' ),
		array( __( 'Editions Archive', 'sundiatapost' ), sp_editions_url(), $section === 'editions' ),
		array( __( 'Founding 100', 'sundiatapost' ), sp_founding_url(), false ),
		// Pricing and the account link live in the header's account area (Sign up / Log in / My Account).
	);
}

/** Which top-level section the current page belongs to (for the active nav link). */
function sp_current_section() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_page() ) {
		$id = get_queried_object_id();
		if ( is_page( array( 'pricing', 'signup' ) ) || $id === sp_find_page_with_shortcode( array( 'presspaywall_pricing', 'aeropaywall_pricing' ) ) ) {
			return 'pricing';
		}
		if ( in_array( $id, array(
			sp_find_page_with_shortcode( array( 'presspaywall_login', 'aeropaywall_login' ) ),
			sp_find_page_with_shortcode( array( 'presspaywall_profile', 'aeropaywall_profile' ) ),
		), true ) ) {
			return 'account';
		}
		return ( is_page( 'editions' ) || is_page_template( 'page-editions.php' ) ) ? 'editions' : '';
	}
	if ( is_singular( 'post' ) || is_archive() || is_home() || is_search() ) {
		return 'editions';
	}
	return '';
}

function sp_url_is_current( $url ) {
	$current = home_url( add_query_arg( array() ) );
	return untrailingslashit( strtok( $url, '#' ) ) === untrailingslashit( strtok( $current, '?' ) );
}

/** The post's first real category (skips "Uncategorized"). */
function sp_primary_category( $post_id = null ) {
	foreach ( get_the_category( $post_id ) as $cat ) {
		if ( (int) $cat->term_id !== (int) get_option( 'default_category' ) ) {
			return $cat;
		}
	}
	return null;
}

function sp_reading_minutes( $post_id = null ) {
	$words = str_word_count( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', $post_id ) ) ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/** Edition label from the Sovereignty module's edition meta (e.g. "Edition 01"). */
function sp_edition_label( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return trim( (string) get_post_meta( $post_id, '_presspaywall_edition_number', true ) );
}

/** "Author • 25 Jan 2027 • 14 min read" (parts can be switched off). */
function sp_meta_line( $post_id = null, $with_author = true, $with_date = true ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$parts   = array();
	if ( $with_author ) {
		$parts[] = get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) );
	}
	if ( $with_date ) {
		$parts[] = get_the_date( 'j M Y', $post_id );
	}
	/* translators: %d: minutes */
	$parts[] = sprintf( _n( '%d min read', '%d min read', sp_reading_minutes( $post_id ), 'sundiatapost' ), sp_reading_minutes( $post_id ) );
	return implode( ' • ', array_filter( $parts ) );
}

/** Short summary for cards: the excerpt, trimmed. */
function sp_summary( $post_id = null, $words = 28 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$text    = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', $post_id ) ) );
	return wp_trim_words( $text, $words, '…' );
}

/**
 * Give every <h2> in rendered article HTML an id and collect them for the "In this essay" list.
 * Runs on the HTML the reader actually receives, so headings hidden by the paywall are not listed.
 *
 * @return array { html: string, toc: array<array{id:string,text:string}> }
 */
function sp_prepare_article( $html ) {
	$toc  = array();
	$used = array();
	$html = preg_replace_callback( '#<h2(\s[^>]*)?>(.*?)</h2>#is', function ( $m ) use ( &$toc, &$used ) {
		$attrs = isset( $m[1] ) ? $m[1] : '';
		$text  = trim( wp_strip_all_tags( $m[2] ) );
		if ( $text === '' ) {
			return $m[0];
		}
		if ( preg_match( '/\bid=["\']([^"\']+)["\']/i', $attrs, $idm ) ) {
			$id = $idm[1];
		} else {
			$base = sanitize_title( $text );
			$base = $base !== '' ? $base : 'section';
			$id   = $base;
			for ( $n = 2; isset( $used[ $id ] ); $n++ ) {
				$id = $base . '-' . $n;
			}
			$attrs .= ' id="' . esc_attr( $id ) . '"';
		}
		$used[ $id ] = true;
		$toc[]       = array( 'id' => $id, 'text' => $text );
		return '<h2' . $attrs . '>' . $m[2] . '</h2>';
	}, $html );
	return array( 'html' => $html, 'toc' => $toc );
}

/** Whether the paywall cut this article short for the current reader. */
function sp_content_is_truncated( $html ) {
	return strpos( $html, 'presspaywall-truncated-wrapper' ) !== false || strpos( $html, 'aeropaywall-truncated-wrapper' ) !== false;
}

/** Founding 100 seats left, from the Sovereignty module (null if unavailable). */
function sp_founding_seats_left() {
	$main = sp_paywall_class();
	if ( ! $main || ! method_exists( $main, 'get_instance' ) ) {
		return null;
	}
	return sp_safely( function () use ( $main ) {
		$plugin = call_user_func( array( $main, 'get_instance' ) );
		if ( empty( $plugin->sovereignty ) || ! method_exists( $plugin->sovereignty, 'get_founding_members' ) ) {
			return null;
		}
		$class = get_class( $plugin->sovereignty );
		$cap   = defined( $class . '::FOUNDING_CAP' ) ? (int) constant( $class . '::FOUNDING_CAP' ) : 100;
		return max( 0, $cap - count( (array) $plugin->sovereignty->get_founding_members( false ) ) );
	}, null, 'founding seats' );
}

/** Membership desk email (Customizer → Sovereignty Call), defaulting to the site admin email. */
function sp_membership_email() {
	$email = get_theme_mod( 'sundiatapost_membership_email', '' );
	return is_email( $email ) ? $email : get_option( 'admin_email' );
}

/**
 * Subscriber plan prices from the paywall plugin's settings, in the site's default currency.
 * Returns array( 'symbol' => '₦', 'monthly' => float|null, 'biannually' => float|null, 'annually' => float|null );
 * null = that plan is switched off in the plugin.
 */
function sp_plan_prices() {
	// Geo-pricing (paywall plugin): Nigeria sees Naira, elsewhere US dollars; otherwise the site default.
	$s        = sp_paywall_settings();
	$fallback = isset( $s['b2c_currency'] ) ? strtoupper( (string) $s['b2c_currency'] ) : 'USD';
	$geo      = sp_paywall_class( '_Geo' );
	$currency = $geo ? (string) sp_safely( function () use ( $geo, $s ) {
		return call_user_func( array( $geo, 'currency' ), $s );
	}, $fallback, 'geo currency' ) : $fallback;
	$symbols  = array( 'NGN' => '₦', 'EUR' => '€', 'GBP' => '£' );
	$is_ngn   = $currency === 'NGN';
	$prices   = array( 'currency' => $currency, 'symbol' => isset( $symbols[ $currency ] ) ? $symbols[ $currency ] : '$' );
	// Defaults match the plugin's own (USD, NGN).
	$defaults = array( 'monthly' => array( 9.99, 7999 ), 'biannually' => array( 44.99, 35999 ), 'annually' => array( 79.99, 59999 ) );
	foreach ( $defaults as $tier => $d ) {
		$enabled = isset( $s[ 'b2c_enable_' . $tier ] ) ? (int) $s[ 'b2c_enable_' . $tier ] : 1;
		$key     = ( $is_ngn ? 'b2c_ngn_price_' : 'b2c_price_' ) . $tier;
		$prices[ $tier ] = $enabled ? ( isset( $s[ $key ] ) ? (float) $s[ $key ] : ( $is_ngn ? $d[1] : $d[0] ) ) : null;
	}
	return $prices;
}

function sp_format_price( $amount, $symbol ) {
	$decimals = ( floor( $amount ) == $amount ) ? 0 : 2;
	return $symbol . number_format_i18n( $amount, $decimals );
}

/**
 * Customizer: membership desk email for Founding 100 seat requests.
 */
function sp_customize_membership( $wp_customize ) {
	$wp_customize->add_section( 'sundiatapost_sovereignty', array(
		'title'    => __( 'Sovereignty Call', 'sundiatapost' ),
		'priority' => 31,
	) );
	$wp_customize->add_setting( 'sundiatapost_membership_email', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_email',
	) );
	$wp_customize->add_control( 'sundiatapost_membership_email', array(
		'label'       => __( 'Membership desk email', 'sundiatapost' ),
		'description' => __( 'Where "Join the Founding 100" seat requests are sent, and the address shown on the Contact Us and Advertisement pages. Defaults to the site admin email.', 'sundiatapost' ),
		'section'     => 'sundiatapost_sovereignty',
		'type'        => 'email',
	) );
}
add_action( 'customize_register', 'sp_customize_membership' );
