<?php

// 🔒 Prevent multiple session start error
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "management_project";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* ================================
   🔐 SECURITY FUNCTIONS (SAFE)
   Prevent redeclare errors
================================ */

if (!function_exists('generateCSRFToken')) {

    function generateCSRFToken() {
        if (empty($_SESSION['csrf_token'])) {

            if (function_exists('random_bytes')) {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            } else {
                $_SESSION['csrf_token'] = md5(uniqid(rand(), true));
            }
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('verifyCSRFToken')) {

    function verifyCSRFToken($token) {
        return isset($_SESSION['csrf_token']) 
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('hashPassword')) {

    function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
}

if (!function_exists('verifyPassword')) {

    function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
}

if (!function_exists('sanitizeInput')) {

    function sanitizeInput($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('validateEmail')) {

    function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
}

if (!function_exists('validatePasswordStrength')) {

    function validatePasswordStrength($password) {
        if (strlen($password) < 8) return false;
        if (!preg_match('/[A-Z]/', $password)) return false;
        if (!preg_match('/[a-z]/', $password)) return false;
        if (!preg_match('/[0-9]/', $password)) return false;
        return true;
    }
}

?>