<?php
require_once __DIR__ . '/auth_config.php';

/** True when a real OpenRouter key is configured server-side. */
function openrouter_available(): bool {
    $key = (string)(app_config()['openrouter']['api_key'] ?? '');
    return $key !== '' && !str_starts_with($key, 'YOUR_');
}

/**
 * Send a chat completion request. Returns the assistant text or throws.
 * The API key is read server-side only and never sent to the browser.
 */
function openrouter_chat(array $messages, array $opts = []): string {
    $cfg = app_config()['openrouter'];
    if (!openrouter_available()) throw new RuntimeException('OpenRouter API key is not configured.');
    if (!function_exists('curl_init')) throw new RuntimeException('PHP curl extension is not enabled.');
    $payload = [
        'model' => $cfg['model'],
        'messages' => $messages,
        'max_tokens' => (int)($opts['max_tokens'] ?? $cfg['max_tokens']),
        'temperature' => (float)($opts['temperature'] ?? ($cfg['temperature'] ?? 0.6)),
    ];
    $ch = curl_init($cfg['endpoint']);
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => (int)$cfg['timeout'],
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $cfg['api_key'], 'Content-Type: application/json', 'X-Title: Ryzop Care'],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
    ]);
    $body = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch); curl_close($ch);
    if ($body === false) throw new RuntimeException('AI connection failed: ' . $err);
    $data = json_decode($body, true);
    if ($code < 200 || $code >= 300 || !isset($data['choices'][0]['message']['content'])) {
        throw new RuntimeException('AI provider returned an unsuccessful response (HTTP ' . $code . ').');
    }
    return trim((string)$data['choices'][0]['message']['content']);
}
