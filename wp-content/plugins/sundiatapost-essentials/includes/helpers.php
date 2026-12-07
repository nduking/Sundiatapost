<?php
/**
 * Small helpers. Each uses the Sundiata Post theme's version when that theme is active,
 * and a plain fallback otherwise, so the plugin works with any theme.
 *
 * @package sundiatapost-essentials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** URL of the subscribe/pricing page. */
function spe_pricing_url() {
	if ( function_exists( 'sp_pricing_url' ) ) {
		return sp_pricing_url();
	}
	$page = get_page_by_path( 'pricing' );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : home_url( '/' );
}

/** First category that isn't the default ("Uncategorized"), or null. */
function spe_primary_category( $post_id ) {
	if ( function_exists( 'sp_primary_category' ) ) {
		return sp_primary_category( $post_id );
	}
	foreach ( get_the_category( $post_id ) as $cat ) {
		if ( (int) $cat->term_id !== (int) get_option( 'default_category' ) ) {
			return $cat;
		}
	}
	return null;
}

/** Edition label set by the paywall plugin (e.g. "Edition 03"), or ''. */
function spe_edition_label( $post_id ) {
	return trim( (string) get_post_meta( $post_id, '_presspaywall_edition_number', true ) );
}

/** "12 Mar 2026 • 6 min read". */
function spe_meta_line( $post_id ) {
	if ( function_exists( 'sp_meta_line' ) ) {
		return sp_meta_line( $post_id, false, true );
	}
	$words   = str_word_count( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', $post_id ) ) ) );
	$minutes = max( 1, (int) ceil( $words / 200 ) );
	/* translators: %d: minutes */
	return get_the_date( 'j M Y', $post_id ) . ' • ' . sprintf( _n( '%d min read', '%d min read', $minutes, 'sundiatapost-essentials' ), $minutes );
}

/** Site logo URL (Customize → Site Identity → Logo), or ''. */
function spe_logo_src( $size = 'medium' ) {
	$id  = (int) get_theme_mod( 'custom_logo' );
	$src = $id ? wp_get_attachment_image_src( $id, $size ) : false;
	return $src ? $src[0] : '';
}

/** Contact address: the theme's membership email setting, else the site admin email. */
function spe_contact_email() {
	if ( function_exists( 'sp_membership_email' ) ) {
		return sp_membership_email();
	}
	return get_option( 'admin_email' );
}
