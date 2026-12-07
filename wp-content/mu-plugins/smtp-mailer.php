<?php
/**
 * Plugin Name: SMTP Mailer
 * Description: Sends all site email (sign-up confirmations, receipts, invites, password resets) through
 * your email provider's SMTP server instead of PHP mail(), which most hosts block or send to spam.
 *
 * Configure in wp-config.php (never in this file or in git):
 *
 *   define( 'SMTP_HOST', 'smtp-relay.brevo.com' );  // your provider's SMTP host
 *   define( 'SMTP_PORT', 587 );                     // 587 (STARTTLS) or 465 (SSL)
 *   define( 'SMTP_SECURE', 'tls' );                 // 'tls' for 587, 'ssl' for 465
 *   define( 'SMTP_USER', 'your-smtp-login' );
 *   define( 'SMTP_PASS', 'your-smtp-password-or-key' );
 *   define( 'SMTP_FROM', 'noreply@yourdomain.com' );   // an address on a domain verified with the provider
 *   define( 'SMTP_FROM_NAME', 'Sundiata Post' );
 *
 * Does nothing until SMTP_HOST is defined. Failures are written to the PHP error log
 * (wp-content/debug.log when WP_DEBUG_LOG is on), without credentials.
 */

/**
 * Record why an email failed (recipient domain only, never credentials or message content).
 */
function sundiatapost_log_mail_failure( $error ) {
	$data   = $error->get_error_data();
	$to     = isset( $data['to'] ) ? (array) $data['to'] : array();
	$domain = $to ? substr( strrchr( (string) reset( $to ), '@' ), 1 ) : '?';
	error_log( sprintf( 'Email to @%s failed: %s', $domain, $error->get_error_message() ) );
}

if ( ! defined( 'SMTP_HOST' ) || ! SMTP_HOST ) {
	// Not configured: still log failures so missing emails don't go unnoticed.
	add_action( 'wp_mail_failed', 'sundiatapost_log_mail_failure' );
	return;
}

add_action( 'phpmailer_init', function ( $phpmailer ) {
	$phpmailer->isSMTP();
	$phpmailer->Host = SMTP_HOST;
	$phpmailer->Port = defined( 'SMTP_PORT' ) ? (int) SMTP_PORT : 587;

	$secure = defined( 'SMTP_SECURE' ) ? strtolower( (string) SMTP_SECURE ) : 'tls';
	$phpmailer->SMTPSecure  = in_array( $secure, array( 'tls', 'ssl' ), true ) ? $secure : '';
	$phpmailer->SMTPAutoTLS = $phpmailer->SMTPSecure !== ''; // never silently send unencrypted when TLS was asked for

	if ( defined( 'SMTP_USER' ) && SMTP_USER !== '' ) {
		$phpmailer->SMTPAuth = true;
		$phpmailer->Username = SMTP_USER;
		$phpmailer->Password = defined( 'SMTP_PASS' ) ? SMTP_PASS : '';
	} else {
		$phpmailer->SMTPAuth = false;
	}

	// Envelope sender = From address, so SPF/DMARC checks line up with the sending domain.
	if ( defined( 'SMTP_FROM' ) && is_email( SMTP_FROM ) ) {
		$phpmailer->Sender = SMTP_FROM;
	}
	$phpmailer->Timeout = 15;
} );

if ( defined( 'SMTP_FROM' ) && is_email( SMTP_FROM ) ) {
	add_filter( 'wp_mail_from', function () {
		return SMTP_FROM;
	} );
}
if ( defined( 'SMTP_FROM_NAME' ) && SMTP_FROM_NAME !== '' ) {
	add_filter( 'wp_mail_from_name', function () {
		return SMTP_FROM_NAME;
	} );
}

add_action( 'wp_mail_failed', 'sundiatapost_log_mail_failure' );
