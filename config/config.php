<?php
// Ryzop Care - configuration. Keep this file out of version control.
// PostgreSQL defaults are for local development; set DATABASE_URL for Neon/production.
return [
    'db' => [
        'url'     => getenv('DATABASE_URL') ?: '',
        'host'    => getenv('RYZOP_DB_HOST') ?: '127.0.0.1',
        'port'    => getenv('RYZOP_DB_PORT') ?: '5432',
        'name'    => getenv('RYZOP_DB_NAME') ?: 'ryzop_care',
        'user'    => getenv('RYZOP_DB_USER') ?: 'postgres',
        'pass'    => getenv('RYZOP_DB_PASS') ?: '',
        'sslmode' => getenv('RYZOP_DB_SSLMODE') ?: 'prefer',
    ],
    // OpenRouter. Put the real key in config/config.local.php (see config.local.example.php)
    // or the OPENROUTER_API_KEY environment variable. Never commit it.
    'openrouter' => [
        'api_key'  => getenv('OPENROUTER_API_KEY') ?: '',
        'model'    => getenv('OPENROUTER_MODEL') ?: 'openai/gpt-4o-mini',
        'endpoint' => 'https://openrouter.ai/api/v1/chat/completions',
        'timeout'  => 45,
        'max_tokens' => 600,
        'temperature' => 0.6,   // some variety so replies don't sound scripted
    ],
    // Shown in crisis/high-risk replies and the ONLY contacts the AI may mention.
    // Enter numbers only after an administrator has verified them with the service. Never guess.
    'safety' => [
        'emergency_text' => '',  // e.g. "Emergency services: <verified number>"
        'helpline_text' => '',   // e.g. "National HIV helpline: <verified number>"
    ],
    'app' => [
        'name'              => 'Ryzop Care',
        'max_login_attempts'=> 5,      // failures allowed...
        'lockout_minutes'   => 15,     // ...within this window
        'remember_days'     => 30,
    ],
];
