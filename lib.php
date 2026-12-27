<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', '1');
    }
    session_start();
}

$storeFile = __DIR__ . '/data/store.json';

function store_read(): array {
    global $storeFile;
    if (!is_file($storeFile)) {
        return ['products' => [], 'videos' => [], 'users' => []];
    }
    $data = json_decode((string) file_get_contents($storeFile), true);
    return is_array($data) ? $data : ['products' => [], 'videos' => [], 'users' => []];
}

function store_write(array $data): void {
    global $storeFile;
    if (!is_dir(dirname($storeFile))) {
        mkdir(dirname($storeFile), 0777, true);
    }
    file_put_contents($storeFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
}

function esc(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function is_logged_in(): bool {
    return isset($_SESSION['user']);
}

function is_admin(): bool {
    return is_logged_in() && ($_SESSION['user']['role'] ?? '') === 'admin';
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: auth.php');
        exit;
    }
}

function require_admin(): void {
    if (!is_admin()) {
        header('Location: auth.php?mode=login&next=admin');
        exit;
    }
}

function flash(string $message = '', string $type = 'success'): ?string {
    if ($message !== '') {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        return null;
    }
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash['message'] : null;
}

