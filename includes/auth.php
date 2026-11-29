<?php
require_once __DIR__ . '/auth_config.php';
require_once __DIR__ . '/db.php';

const REMEMBER_COOKIE = 'ryzop_remember';

function config(): array { return app_config(); }

function request_is_https(): bool
{
    $forwardedProto = strtolower(trim(explode(',', (string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''), 2)[0]));
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $forwardedProto === 'https';
}

function csrf_valid_header(): bool
{
    $h = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return $h !== '' && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $h);
}

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $https = request_is_https();
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('RYZOPSESSID');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'secure' => $https,
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    session_start();
}
start_secure_session();

// Security headers for every page
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function redirect(string $to): never { header('Location: ' . $to); exit; }

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}
function csrf_valid(): bool
{
    return isset($_POST['csrf_token'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string)$_POST['csrf_token']);
}

/* ---------- Flash messages ---------- */
function flash(string $type, string $msg): void { $_SESSION['flash'] = [$type, $msg]; }
function take_flash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }

/* ---------- Users / sessions ---------- */
function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id']  = (int)$user['id'];
    $_SESSION['username'] = $user['username'];
    $st = db()->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?');
    $st->execute([$user['id']]);
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        try_remember_login();
    }
    if (empty($_SESSION['user_id'])) return null;
    $st = db()->prepare('SELECT id, username, email, role, created_at, last_login_at FROM users WHERE id = ?');
    $st->execute([$_SESSION['user_id']]);
    return $st->fetch() ?: null;
}

function require_role(array $allowed): array
{
    $u = require_login();
    if (!in_array($u['role'] ?? 'user', $allowed, true)) { http_response_code(403); exit('You are not authorised to access this page.'); }
    return $u;
}

function require_login(): array
{
    $u = current_user();
    if (!$u) {
        flash('warning', 'Please log in to continue.');
        redirect('login.php');
    }
    return $u;
}

function redirect_if_logged_in(): void
{
    if (current_user()) redirect('dashboard.php');
}

/* ---------- Remember me ---------- */
function set_remember_cookie(int $userId): void
{
    $days = config()['app']['remember_days'];
    $selector = bin2hex(random_bytes(12));
    $validator = bin2hex(random_bytes(32));
    $expires = time() + $days * 86400;
    $st = db()->prepare('INSERT INTO remember_tokens (user_id, selector, validator_hash, expires_at) VALUES (?,?,?,?)');
    $st->execute([$userId, $selector, hash('sha256', $validator), date('Y-m-d H:i:s', $expires)]);
    setcookie(REMEMBER_COOKIE, "$selector:$validator", [
        'expires' => $expires, 'path' => '/', 'httponly' => true,
        'secure' => request_is_https(), 'samesite' => 'Lax',
    ]);
}

function try_remember_login(): void
{
    $raw = $_COOKIE[REMEMBER_COOKIE] ?? '';
    if (!str_contains($raw, ':')) return;
    [$selector, $validator] = explode(':', $raw, 2);
    $st = db()->prepare('SELECT t.id AS token_id, t.validator_hash, u.* FROM remember_tokens t
                         JOIN users u ON u.id = t.user_id WHERE t.selector = ? AND t.expires_at > NOW()');
    $st->execute([$selector]);
    $row = $st->fetch();
    if ($row && hash_equals($row['validator_hash'], hash('sha256', $validator))) {
        db()->prepare('DELETE FROM remember_tokens WHERE id = ?')->execute([$row['token_id']]);
        login_user($row);
        set_remember_cookie((int)$row['id']); // rotate token
    } else {
        clear_remember_cookie();
    }
}

function clear_remember_cookie(): void
{
    $raw = $_COOKIE[REMEMBER_COOKIE] ?? '';
    if (str_contains($raw, ':')) {
        db()->prepare('DELETE FROM remember_tokens WHERE selector = ?')->execute([explode(':', $raw, 2)[0]]);
    }
    setcookie(REMEMBER_COOKIE, '', ['expires' => time() - 3600, 'path' => '/']);
}

function logout_user(): void
{
    clear_remember_cookie();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $p['path'],
            'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Lax']);
    }
    session_destroy();
}

/* ---------- Brute-force throttling ---------- */
function too_many_attempts(string $identifier): bool
{
    $a = config()['app'];
    $st = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip_address = ? AND identifier = ?
                         AND attempted_at > CURRENT_TIMESTAMP - CAST(? AS INTEGER) * INTERVAL \'1 minute\'');
    $st->execute([$_SERVER['REMOTE_ADDR'] ?? '', $identifier, $a['lockout_minutes']]);
    return (int)$st->fetchColumn() >= $a['max_login_attempts'];
}
function record_failed_attempt(string $identifier): void
{
    db()->prepare('INSERT INTO login_attempts (ip_address, identifier) VALUES (?,?)')
        ->execute([$_SERVER['REMOTE_ADDR'] ?? '', $identifier]);
}
function clear_attempts(string $identifier): void
{
    db()->prepare('DELETE FROM login_attempts WHERE ip_address = ? AND identifier = ?')
        ->execute([$_SERVER['REMOTE_ADDR'] ?? '', $identifier]);
}
