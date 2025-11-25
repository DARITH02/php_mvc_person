<?php
namespace App\Middleware;

class AuthMiddleware
{
    public function handle()
    {
        // Start session if not started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $allowed = ['/login', '/register']; // public pages

        if (in_array($currentUri, $allowed)) {
            return true; // allow public pages
        }

        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) { // check the same session key as login
            header("Location: /login");
            exit;
        }

        return true; // allow
    }
}