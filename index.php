<?php
require_once 'includes/auth.php';

// Check if user is logged in
if (Auth::isLoggedIn()) {
    // Redirect to dashboard
    header('Location: dashboard.php');
} else {
    // Redirect to login page
    header('Location: pages/login.php');
}
exit;
?>
