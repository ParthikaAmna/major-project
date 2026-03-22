<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
// If userName is empty, use username or email as fallback
if ($isLoggedIn && empty($userName)) {
    $userName = isset($_SESSION['username']) ? $_SESSION['username'] : $_SESSION['user_email'];
}
$isAdmin = $isLoggedIn && isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
// Set admin initial as 'A', otherwise use first letter of username
$userInitial = $isAdmin ? 'A' : ($isLoggedIn && !empty($userName) ? strtoupper(substr($userName, 0, 1)) : '');
?>
