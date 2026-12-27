<?php
declare(strict_types=1);

require_once __DIR__ . '/lib.php';

const SESSION_IDLE_LIMIT = 1800;
const SESSION_ROTATION_INTERVAL = 900;

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . esc(csrf_token()) . '">';
}

function require_valid_csrf(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        return;
    }
    $token = (string) ($_POST['csrf_token'] ?? '');
    if ($token === '' || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Forbidden: invalid or missing CSRF token.');
    }
}

function enforce_session_policy(): void {
    $now = time();
    $lastActivity = (int) ($_SESSION['last_activity'] ?? $now);
    if (isset($_SESSION['user']) && $now - $lastActivity > SESSION_IDLE_LIMIT) {
        session_unset();
        session_destroy();
        header('Location: auth.php?mode=login&expired=1');
        exit;
    }
    $_SESSION['last_activity'] = $now;

    $rotatedAt = (int) ($_SESSION['session_rotated_at'] ?? 0);
    if (!$rotatedAt || $now - $rotatedAt > SESSION_ROTATION_INTERVAL) {
        session_regenerate_id(true);
        $_SESSION['session_rotated_at'] = $now;
    }
}

function require_authenticated(): void {
    enforce_session_policy();
    if (!is_logged_in()) {
        header('Location: auth.php?mode=login');
        exit;
    }
}

function require_admin_middleware(): void {
    require_authenticated();
    if (!is_admin()) {
        header('Location: auth.php?mode=login&next=admin');
        exit;
    }
}
