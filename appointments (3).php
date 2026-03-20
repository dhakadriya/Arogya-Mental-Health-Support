<?php
/**
 * Security Hardening for Arogya
 */

// Initialize Environment if not already done
require_once __DIR__ . '/../config/config.php';

// Force HTTPS Redirection
if (defined('BASE_URL') && env('FORCE_HTTPS') === true) {
    if (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] !== 'on') {
        $redirect = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        header("Location: $redirect");
        exit();
    }
}

// Secure Session Settings
function start_secure_session()
{
    if (session_status() === PHP_SESSION_NONE) {
        // Force session cookies to be HTTP-only (prevents JS access)
        ini_set('session.cookie_httponly', 1);

        // Force session cookies to be Secure (HTTPS only) if on HTTPS
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            ini_set('session.cookie_secure', 1);
        }

        // Set SameSite attribute to Lax for better cross-site protection
        ini_set('session.cookie_samesite', 'Lax');

        session_start();
    }

    // Protection against Session Fixation
    if (!isset($_SESSION['created'])) {
        $_SESSION['created'] = time();
    } elseif (time() - $_SESSION['created'] > 1800) {
        // Regenerate session ID every 30 minutes
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
}

// Global Security Headers
function set_security_headers()
{
    // Prevent Clickjacking
    header("X-Frame-Options: SAMEORIGIN");

    // Prevent MIME-type Sniffing
    header("X-Content-Type-Options: nosniff");

    // XSS Protection (older browsers)
    header("X-XSS-Protection: 1; mode=block");

    // Referrer Policy
    header("Referrer-Policy: strict-origin-when-cross-origin");

    // Content Security Policy (Basic)
    // In production, this should be more restrictive
    header("Content-Security-Policy: default-src 'self'; script-src 'self' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; img-src 'self' data:;");
}

// Initialize security
set_security_headers();
start_secure_session();
