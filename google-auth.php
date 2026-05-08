<?php
/**
 * Google OAuth Configuration
 * You need to set these values from Google Cloud Console
 */
define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID_HERE');
define('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET_HERE');
define('GOOGLE_REDIRECT_URI', SITE_URL . 'google-callback.php');

/**
 * Google OAuth Login Handler
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include configuration
require_once 'config/config.php';

// Generate a random state for CSRF protection
$_SESSION['oauth_state'] = bin2hex(random_bytes(16));

// Google OAuth URL
$google_oauth_url = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
    'client_id' => GOOGLE_CLIENT_ID,
    'redirect_uri' => GOOGLE_REDIRECT_URI,
    'response_type' => 'code',
    'scope' => 'openid email profile',
    'state' => $_SESSION['oauth_state'],
    'access_type' => 'offline',
    'prompt' => 'consent'
]);

// Redirect to Google OAuth
header('Location: ' . $google_oauth_url);
exit;
?>