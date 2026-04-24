<?php
// Security Headers - Add these to prevent common attacks
header("X-Content-Type-Options: nosniff");  // Prevent MIME type sniffing
header("X-Frame-Options: SAMEORIGIN");      // Prevent clickjacking
header("X-XSS-Protection: 1; mode=block");  // Enable XSS protection
header("Referrer-Policy: strict-origin-when-cross-origin"); // Control referrer info

// Prevent caching of sensitive content
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Content Security Policy (CSP) - Protect against XSS
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; img-src 'self' data: https: http:; font-src 'self' https:; connect-src 'self'; form-action 'self';");
?>

