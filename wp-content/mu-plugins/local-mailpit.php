<?php
/**
 * Plugin Name: Local Mailpit SMTP (Dev Only)
 * Description: Routes wp_mail() to the local Mailpit container (http://localhost:8025) during development.
 *
 * Safe to deploy: it only activates when the "mailpit" host exists (the docker-compose network) and no
 * real SMTP server is configured (SMTP_HOST, see smtp-mailer.php). On a live server it does nothing.
 */

if ( defined( 'SMTP_HOST' ) && SMTP_HOST ) {
	return; // A real mail server is configured: let smtp-mailer.php handle email.
}

/**
 * Whether the Mailpit container is reachable (checked once per request).
 */
function sundiatapost_mailpit_available() {
	static $available = null;
	if ( $available === null ) {
		$available = gethostbyname( 'mailpit' ) !== 'mailpit';
	}
	return $available;
}

add_action( 'phpmailer_init', function ( $phpmailer ) {
	if ( ! sundiatapost_mailpit_available() ) {
		return;
	}
	$phpmailer->isSMTP();
	$phpmailer->Host     = 'mailpit';
	$phpmailer->Port     = 1025;
	$phpmailer->SMTPAuth = false;
} );

// WordPress's default sender here is wordpress@localhost, which PHPMailer rejects as invalid
// (no dot in the domain), so every email failed. Use a valid local address instead.
add_filter( 'wp_mail_from', function ( $from ) {
	if ( sundiatapost_mailpit_available() && substr( strtolower( $from ), -strlen( '@localhost' ) ) === '@localhost' ) {
		return 'noreply@sundiatapost.test';
	}
	return $from;
} );
