<?php
/**
 * Plugin Name: Local Mailpit SMTP (Dev Only)
 * Description: Routes wp_mail() to the local Mailpit container at mailpit:1025.
 */
add_action( 'phpmailer_init', function ( $phpmailer ) {
    $phpmailer->isSMTP();
    $phpmailer->Host     = 'mailpit';
    $phpmailer->Port     = 1025;
    $phpmailer->SMTPAuth = false;
} );
