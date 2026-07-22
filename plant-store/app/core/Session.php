<?php
/**
 * Core Session and Security Guard Class
 * Manages login validation, role checking, and general session security.
 */

class Session {
    // Check if user is logged in
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Check if logged in user is admin
    public static function isAdmin() {
        return (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
    }

    // Enforce user authentication, redirect to login if not authenticated
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            Flasher::setFlash('Silakan login terlebih dahulu.', 'warning', 'Akses Ditolak');
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }
    }

    // Enforce admin authentication, redirect to home if not admin
    public static function requireAdmin() {
        if (!self::isAdmin()) {
            Flasher::setFlash('Halaman ini hanya dapat diakses oleh Administrator.', 'error', 'Akses Ditolak');
            header('Location: ' . BASEURL . '/home');
            exit;
        }
    }
}
