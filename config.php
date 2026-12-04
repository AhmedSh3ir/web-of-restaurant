<?php
// Database settings (XAMPP defaults)
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'restaurant_db');
define('DB_USER', 'root');
define('DB_PASS', '');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!ob_get_level()) {
    ob_start();
} // lets pages redirect after header.php printed HTML

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = getenv('TEST_SQLITE') ? 'sqlite:' . getenv('TEST_SQLITE')
            : 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
function redirect(string $url): void
{
    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Location: ' . $url);
    exit;
}
function is_logged_in(): bool
{
    return !empty($_SESSION['user']);
}
function is_admin(): bool
{
    return is_logged_in() && $_SESSION['user']['role'] === 'admin';
}
function require_login(): void
{
    if (!is_logged_in()) redirect(BASE . 'login.php');
}
function require_admin(): void
{
    if (!is_admin()) redirect(BASE . 'login.php');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_check(): void
{
    if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')
    ) {
        http_response_code(400);
        exit('Invalid request');
    }
}
function flash(?string $msg = null, string $type = 'ok')
{
    if ($msg !== null) {
        $_SESSION['flash'] = [$msg, $type];
        return;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// Language
if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$LANG = $_SESSION['lang'] ?? 'ar';
$STRINGS = require __DIR__ . '/inc/lang_' . $LANG . '.php';
function t(string $k): string
{
    global $STRINGS;
    return $STRINGS[$k] ?? $k;
}
function name_of(array $row): string
{
    global $LANG;
    return $LANG === 'ar' ? $row['name_ar'] : $row['name_en'];
}
function desc_of(array $row): string
{
    global $LANG;
    return $LANG === 'ar' ? $row['desc_ar'] : $row['desc_en'];
}
function money($n): string
{
    return number_format((float)$n, 2) . ' ' . t('currency');
}

// Base path of the project (works in htdocs/restaurant or any folder)
$__root = str_replace('\\', '/', realpath(__DIR__));
$__doc  = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
define('BASE', rtrim(substr($__root, strlen($__doc)), '/') . '/');

function cart_count(): int
{
    return array_sum($_SESSION['cart'] ?? []);
}
