<?php
/**
 * Plugin Name: Block Disposable Emails
 * Description: Blocks common disposable/temporary email domains on user registration and comments. Extensible via filters.
 * Version: 1.0.0
 * Author: Muhammad Ahmed
 * License: GPL-2.0-or-later
 * Text Domain: wp-block-disposable-emails
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Return blocked disposable domains.
 * Filter: atbde_blocked_domains
 */
function atbde_blocked_domains() {
    $domains = array(
        'tempmail.com','10minutemail.com','mailinator.com','guerrillamail.com',
        'sharklasers.com','yopmail.com','throwawaymail.com','getnada.com',
        'mvrht.net','trashmail.com','dispostable.com','moakt.com'
    );
    /**
     * Developers can extend or modify blocked domains here.
     * Example:
     * add_filter('atbde_blocked_domains', function($d){ $d[]='example-temp.com'; return $d; });
     */
    return apply_filters( 'atbde_blocked_domains', $domains );
}

/**
 * Simple check if email domain is in blocked list.
 */
function atbde_is_disposable( $email ) {
    $domain = strtolower( substr( strrchr( $email, '@' ), 1 ) );
    $blocked = atbde_blocked_domains();
    return in_array( $domain, $blocked, true );
}

/**
 * Validate user registration emails.
 */
add_filter( 'registration_errors', function( $errors, $sanitized_user_login, $user_email ) {
    if ( atbde_is_disposable( $user_email ) ) {
        $errors->add( 'disposable_email', __( 'Please use a valid, non-disposable email address.' ) );
    }
    return $errors;
}, 10, 3 );

/**
 * Validate comment author emails.
 */
add_filter( 'preprocess_comment', function( $commentdata ) {
    if ( ! empty( $commentdata['comment_author_email'] ) && atbde_is_disposable( $commentdata['comment_author_email'] ) ) {
        wp_die( __( 'Disposable email addresses are not allowed for comments.' ) );
    }
    return $commentdata;
} );
