<?php
require_once 'config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Clear only user session variables (preserve admin session)
unset($_SESSION['user_id']);
unset($_SESSION['fullname']);
unset($_SESSION['email']);
unset($_SESSION['role']);
unset($_SESSION['logged_in']);

// Clear Google OAuth session variables if they exist
unset($_SESSION['oauth_state']);
unset($_SESSION['google_access_token']);

// Redirect to home page
header('Location: ' . SITE_URL);
exit;
