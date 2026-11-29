<?php
// XAMPP normally enables mbstring; provide ASCII-safe fallbacks for lightweight CLI checks.
if (!function_exists('mb_strtolower')) { function mb_strtolower(string $value, ?string $encoding = null): string { return strtolower($value); } }
if (!function_exists('mb_strlen')) { function mb_strlen(string $value, ?string $encoding = null): int { return strlen($value); } }
if (!function_exists('mb_substr')) { function mb_substr(string $value, int $start, ?int $length = null, ?string $encoding = null): string { return $length === null ? substr($value, $start) : substr($value, $start, $length); } }
/** One configuration loader shared by database, AI and safety services. */
function app_config(): array {
    static $cfg = null;
    if ($cfg !== null) return $cfg;
    $cfg = require __DIR__ . '/../config/config.php';
    $local = __DIR__ . '/../config/config.local.php';
    if (is_file($local)) $cfg = array_replace_recursive($cfg, require $local);
    return $cfg;
}
