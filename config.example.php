<?php
// Copy to config.php ON THE SERVER ONLY and fill in real values there.
// Never commit config.php. Never paste real values in chat.
declare(strict_types=1);

define('DB_HOST', '<DB_HOST_ON_SERVER_ONLY>');
define('DB_PORT', 3306);
define('DB_NAME', '<DB_NAME_ON_SERVER_ONLY>');
define('DB_USER', '<DB_USER_ON_SERVER_ONLY>');
define('DB_PASS', '<ENTER_DATABASE_PASSWORD_ON_SERVER_ONLY>');
define('EVENT_API_TOKEN', '<GENERATE_A_LONG_RANDOM_TOKEN_ON_SERVER_ONLY>');

function db(): PDO {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT
         . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    return new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
