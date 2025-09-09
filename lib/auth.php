<?php
// lib/auth.php
function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}
function requireRole(string $role) {
    if (!isLoggedIn() || ($_SESSION['role'] ?? '') !== $role) {
        header("Location: ../public/index.php"); exit;
    }
}
