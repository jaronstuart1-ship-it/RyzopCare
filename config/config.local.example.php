<?php
// Copy this file to config.local.php (exactly that name, not config.local.php.php) and enter your own settings.
// NEVER upload config.local.php or share your API key. It is read only by PHP on the server.
return [
 'db'=>['url'=>'postgresql://USER:PASSWORD@HOST/ryzop_care?sslmode=require&channel_binding=require','host'=>'127.0.0.1','port'=>'5432','name'=>'ryzop_care','user'=>'postgres','pass'=>'','sslmode'=>'require'],
 'openrouter'=>['api_key'=>'YOUR_OPENROUTER_API_KEY','model'=>'openai/gpt-4o-mini','endpoint'=>'https://openrouter.ai/api/v1/chat/completions','timeout'=>45,'max_tokens'=>600,'temperature'=>0.6],
 // Only enter contacts that an administrator has verified. These are the only numbers the assistant may show.
 'safety'=>['emergency_text'=>'','helpline_text'=>''],
];
