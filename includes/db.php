<?php
require_once __DIR__ . '/auth_config.php';
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $c = app_config()['db'];
    $url = trim((string)($c['url'] ?? ''));
    if ($url !== '') {
        $parts = parse_url($url);
        if ($parts === false || !in_array($parts['scheme'] ?? '', ['postgres', 'postgresql'], true)
            || empty($parts['host']) || empty($parts['path'])) {
            throw new InvalidArgumentException('DATABASE_URL must be a PostgreSQL connection URL.');
        }
        parse_str($parts['query'] ?? '', $query);
        $sslmode = $query['sslmode'] ?? 'require';
        if (!in_array($sslmode, ['disable', 'allow', 'prefer', 'require', 'verify-ca', 'verify-full'], true)) {
            throw new InvalidArgumentException('DATABASE_URL contains an unsupported sslmode.');
        }
        $dsn = 'pgsql:host=' . $parts['host']
            . ';port=' . (int)($parts['port'] ?? 5432)
            . ';dbname=' . rawurldecode(ltrim($parts['path'], '/'))
            . ';sslmode=' . $sslmode;
        if (isset($query['channel_binding']) && in_array($query['channel_binding'], ['disable', 'prefer', 'require'], true)) {
            $dsn .= ';channel_binding=' . $query['channel_binding'];
        }
        $user = rawurldecode($parts['user'] ?? '');
        $pass = rawurldecode($parts['pass'] ?? '');
    } else {
        $dsn = 'pgsql:host=' . $c['host'] . ';port=' . (int)$c['port']
            . ';dbname=' . $c['name'] . ';sslmode=' . $c['sslmode'];
        $user = $c['user'];
        $pass = $c['pass'];
    }
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
