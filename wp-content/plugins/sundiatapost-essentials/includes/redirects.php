<?php
/**
 * Send a 404 at /pricing to the real subscribe page (the paywall plugin can hide that page's slug).
 *
 * @package sundiatapost-essentials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function spe_redirect_pricing() {
	if ( ! is_404() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$path = trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- compared only.
	$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( ( '' === $home ? 'pricing' : $home . '/pricing' ) !== $path ) {
		return;
	}
	$target = spe_pricing_url();
	if ( untrailingslashit( $target ) !== untrailingslashit( home_url( '/pricing/' ) ) ) {
		wp_safe_redirect( $target, 302 );
		exit;
	}
}
add_action( 'template_redirect', 'spe_redirect_pricing' );
