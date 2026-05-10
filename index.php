<?php
session_start();

// Check if the user is already authenticated
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    // User is logged in, send them to the dashboard
    header("Location: dashboard.php");
    exit;
} else {
    // User is not logged in, send them to the login page
    header("Location: login.php");
    exit;
}
?>