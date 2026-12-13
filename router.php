<?php
declare(strict_types=1);

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($uriPath) ? rawurldecode($uriPath) : '/';
$cleanPath = ltrim($path, '/');

// Prevent direct access to partial templates/data files.
if ($cleanPath === 'includes' || str_starts_with($cleanPath, 'includes/') || $cleanPath === 'router.php') {
    http_response_code(404);
    echo 'Not Found';
    exit;
}

// Serve static files directly when present on disk (excluding .php source files).
$candidateFile = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanPath);
if ($cleanPath !== '' && is_file($candidateFile) && !str_ends_with(strtolower($cleanPath), '.php')) {
    return false;
}

// Normalize root and legacy .html routes to .php entrypoints.
if ($cleanPath === '' || $cleanPath === 'index.html') {
    $cleanPath = 'index.php';
} elseif (str_ends_with($cleanPath, '.html')) {
    $phpAlias = substr($cleanPath, 0, -5) . '.php';
    if (is_file(__DIR__ . DIRECTORY_SEPARATOR . $phpAlias)) {
        $cleanPath = $phpAlias;
    }
} elseif (!str_ends_with($cleanPath, '.php') && is_file(__DIR__ . DIRECTORY_SEPARATOR . $cleanPath . '.php')) {
    $cleanPath .= '.php';
}

$targetFile = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanPath);
if ($cleanPath !== '' && str_ends_with($cleanPath, '.php') && is_file($targetFile)) {
    chdir(__DIR__);
    require $targetFile;
    return true;
}

http_response_code(404);
echo 'Not Found';
return true;
