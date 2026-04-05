<?php

// Load .env file if it exists (simple key=value parser, no library needed)
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        [$key, $value] = array_pad(explode('=', $line, 2), 2, '');
        $key   = trim($key);
        $value = trim($value);
        if ($key !== '' && !array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

return [
    'app_name'      => 'Hotel Management System with AI',
    'gemini_api_key'     => $_ENV['GEMINI_API_KEY']     ?? getenv('GEMINI_API_KEY')     ?: '',
    'gemini_model'       => $_ENV['GEMINI_MODEL']       ?? getenv('GEMINI_MODEL')       ?: 'gemini-2.0-flash',
    'openrouter_api_key' => $_ENV['OPENROUTER_API_KEY'] ?? getenv('OPENROUTER_API_KEY') ?: '',
    'openrouter_model'   => $_ENV['OPENROUTER_MODEL']   ?? getenv('OPENROUTER_MODEL')   ?: 'openai/gpt-oss-120b:free',
    'db' => [
        'host'    => $_ENV['DB_HOST']    ?? getenv('DB_HOST')    ?: '127.0.0.1',
        'port'    => (int) ($_ENV['DB_PORT'] ?? getenv('DB_PORT') ?: 3306),
        'name'    => $_ENV['DB_NAME']    ?? getenv('DB_NAME')    ?: 'hotel_management',
        'user'    => $_ENV['DB_USER']    ?? getenv('DB_USER')    ?: 'root',
        'pass'    => $_ENV['DB_PASS']    ?? getenv('DB_PASS')    ?: '',
        'charset' => 'utf8mb4',
    ],
];
