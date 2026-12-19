<?php
declare(strict_types=1);

/** MySQL connection for the local NeuroLink AI demo (XAMPP defaults). */
function db_settings(): array
{
    return [
        'host' => getenv('NEURO_DB_HOST') ?: '127.0.0.1',
        'port' => getenv('NEURO_DB_PORT') ?: '3306',
        'name' => getenv('NEURO_DB_NAME') ?: 'neurolink_ai',
        'user' => getenv('NEURO_DB_USER') ?: 'root',
        'password' => getenv('NEURO_DB_PASSWORD') !== false ? getenv('NEURO_DB_PASSWORD') : '',
    ];
}

function db_server(): PDO
{
    $config = db_settings();
    $dsn = 'mysql:host=' . $config['host'] . ';port=' . $config['port'] . ';charset=utf8mb4';
    return new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function db(): PDO
{
    static $connection = null;
    if ($connection === null) {
        $config = db_settings();
        $dsn = 'mysql:host=' . $config['host'] . ';port=' . $config['port']
            . ';dbname=' . $config['name'] . ';charset=utf8mb4';
        $connection = new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $connection;
}
