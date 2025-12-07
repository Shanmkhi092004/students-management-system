<?php
// Root router for PHP built-in server.
// Goals:
// - Serve frontend at '/': /frontend/index.html
// - Serve static assets if they exist (CSS/JS/images in /frontend or root)
// - Forward API routes (/students, /students/{id}) to php/index.php

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$docRoot = __DIR__;

// Serve frontend at root
if ($uri === '/' || $uri === '') {
    require __DIR__ . '/frontend/index.html';
    return true;
}

// Try to serve static files from project root
$rootReal = realpath($docRoot . $uri);
if ($rootReal && is_file($rootReal)) {
    // Let the built-in server serve the file from docroot
    return false;
}

// Try to serve static files from frontend folder explicitly
$frontendPath = realpath($docRoot . '/frontend' . $uri);
if ($frontendPath && is_file($frontendPath)) {
    // Let the built-in server serve the file when requested as /frontend/...
    return false;
}

// Forward API routes to backend front controller
require __DIR__ . '/php/index.php';
