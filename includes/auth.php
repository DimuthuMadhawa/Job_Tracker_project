<?php
/**
 * Auth Helper Functions
 * Call auth() at the top of every protected page
 */

// Ensure user is logged in, redirect to login if not
function auth(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Get the current logged-in user's ID
function currentUserId(): int {
    return (int)($_SESSION['user_id'] ?? 0);
}

// Get the current logged-in user's name
function currentUserName(): string {
    return $_SESSION['user_name'] ?? '';
}