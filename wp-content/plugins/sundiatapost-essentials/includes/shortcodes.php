<?php
/**
 * [sp_email subject="..."]: mailto link to the site's contact address, obfuscated with antispambot().
 *
 * @package sundiatapost-essentials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function spe_email_shortcode( $atts ) {
	$atts  = shortcode_atts( array( 'subject' => '' ), $atts, 'sp_email' );
	$email = spe_contact_email();
	if ( ! $email || ! is_email( $email ) ) {
		return '';
	}
	$href = 'mailto:' . antispambot( $email, 1 );
	if ( '' !== $atts['subject'] ) {
		$href .= '?subject=' . rawurlencode( $atts['subject'] );
	}
	return sprintf( '<a href="%s">%s</a>', esc_attr( $href ), esc_html( antispambot( $email ) ) );
}
add_shortcode( 'sp_email', 'spe_email_shortcode' );
