<?php
/**
 * Google OAuth Configuration
 * You need to set these values from Google Cloud Console
 */
define('GOOGLE_CLIENT_ID', 'your-google-client-id-here');
define('GOOGLE_CLIENT_SECRET', 'your-google-client-secret-here');
define('GOOGLE_REDIRECT_URI', SITE_URL . 'google-callback.php');

/**
 * Handle Google OAuth Callback
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include configuration
require_once 'config/config.php';

// Verify CSRF state to prevent attacks
if (!isset($_GET['state']) || $_GET['state'] !== $_SESSION['oauth_state']) {
    die('Invalid state parameter. Possible CSRF attack detected.');
}

// Check for authorization code
if (!isset($_GET['code'])) {
    die('Authorization code not received.');
}

$code = $_GET['code'];

// Exchange authorization code for access token
$token_url = 'https://oauth2.googleapis.com/token';
$token_data = [
    'client_id' => GOOGLE_CLIENT_ID,
    'client_secret' => GOOGLE_CLIENT_SECRET,
    'code' => $code,
    'grant_type' => 'authorization_code',
    'redirect_uri' => GOOGLE_REDIRECT_URI
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $token_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($token_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$token_response = curl_exec($ch);
curl_close($ch);

$token_data = json_decode($token_response, true);

if (!isset($token_data['access_token'])) {
    die('Failed to obtain access token.');
}

$access_token = $token_data['access_token'];

// Get user information from Google
$user_info_url = 'https://www.googleapis.com/oauth2/v2/userinfo';
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $user_info_url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $access_token
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$user_response = curl_exec($ch);
curl_close($ch);

$user_data = json_decode($user_response, true);

if (!isset($user_data['email'])) {
    die('Failed to get user information.');
}

// Process user login/registration
require_once 'models/User.php';
$userModel = new User();

// Check if user exists
$existingUser = $userModel->getUserByEmail($user_data['email']);

if ($existingUser) {
    // User exists, log them in
    $_SESSION['user_id'] = $existingUser['id'];
    $_SESSION['user_email'] = $existingUser['email'];
    $_SESSION['user_name'] = $existingUser['name'];
} else {
    // Create new user
    $userId = $userModel->createUser([
        'name' => $user_data['name'],
        'email' => $user_data['email'],
        'google_id' => $user_data['id'],
        'profile_picture' => $user_data['picture'] ?? null
    ]);

    if ($userId) {
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_email'] = $user_data['email'];
        $_SESSION['user_name'] = $user_data['name'];
    } else {
        die('Failed to create user account.');
    }
}

// Clear OAuth state
unset($_SESSION['oauth_state']);

// Redirect to dashboard or intended page
$redirect_url = $_SESSION['redirect_after_login'] ?? 'index.php';
unset($_SESSION['redirect_after_login']);

header('Location: ' . $redirect_url);
exit;
?>