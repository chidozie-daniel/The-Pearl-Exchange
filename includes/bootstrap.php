<?php

session_start();

// Simple .env Loader
if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value, " \t\n\r\0\x0B\"'");
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/scale-helpers.php';
require_once __DIR__ . '/schema.php';

// In local env, keep schema aligned automatically.
if ((getenv('APP_ENV') ?: 'production') === 'local') {
    try {
        ensure_schema();
    } catch (Throwable $e) {
        if (filter_var(getenv('APP_DEBUG'), FILTER_VALIDATE_BOOLEAN)) {
            throw $e;
        }
        // In non-debug, fail closed without leaking details.
        die('Application misconfigured. Please initialize the database.');
    }
}

function base_path(): string
{
    static $base;
    if ($base === null) {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    }
    return $base;
}

function site_url(string $path = ''): string
{
    $path = ltrim($path, '/');
    if (str_ends_with($path, '.php')) {
        $path = substr($path, 0, -4);
    }
    $base = base_path();
    return $base . ($path === '' ? '/' : '/' . $path);
}

function current_page(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = base_path();
    
    // Remove base path from URI
    if ($base !== '' && str_starts_with($uri, $base)) {
        $uri = substr($uri, strlen($base));
    }
    
    $path = trim($uri, '/');
    if ($path === '' || $path === 'index') {
        return 'index';
    }
    
    return $path;
}

function is_active_page(string $page): bool
{
    $page = trim($page, '/');
    if (str_ends_with($page, '.php')) {
        $page = substr($page, 0, -4);
    }
    if ($page === '' || $page === 'index') {
        $page = 'index';
    }
    
    return current_page() === $page;
}

// Security: CSRF Token Generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Generate CSRF token field
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}

/**
 * Validate CSRF token
 */
function validate_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'], $token)) {
            die('CSRF token validation failed.');
        }
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function set_flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function get_flash(string $key): ?string
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }

    $message = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);

    return $message;
}

function old_input(string $key, string $default = ''): string
{
    return $_SESSION['old'][$key] ?? $default;
}

function set_old_input(array $data): void
{
    $_SESSION['old'] = $data;
}

function clear_old_input(): void
{
    unset($_SESSION['old']);
}

function auth(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    static $user;
    if ($user === null) {
        $stmt = db()->prepare("SELECT * FROM members WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch() ?: false;
    }

    return $user ?: null;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function is_admin(): bool
{
    $user = auth();
    return $user && ($user['role'] ?? '') === 'admin';
}

function middleware_admin(): void
{
    if (!is_admin()) {
        redirect('index');
    }
}

function login(int $userId): void
{
    $_SESSION['user_id'] = $userId;
    session_regenerate_id(true);
    // Ensure economy tables can operate even for older accounts.
    if (function_exists('ensure_wallet_row')) {
        ensure_wallet_row($userId);
    }
}

function logout(): void
{
    unset($_SESSION['user_id']);
    session_destroy();
}

function redirect(string $path): void
{
    header('Location: ' . site_url($path));
    exit;
}

function middleware_auth(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Please log in to access this page.');
        redirect('login');
    }
}

function middleware_guest(): void
{
    if (is_logged_in()) {
        redirect('dashboard');
    }
}

function render_header(string $title, string $description, string $bodyClass = 'bg-white antialiased'): void
{
    $pageTitle = $title;
    $pageDescription = $description;
    $pageBodyClass = $bodyClass;
    require __DIR__ . '/header.php';
}

function render_footer(): void
{
    require __DIR__ . '/footer.php';
}
