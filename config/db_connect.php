<?php

$db_config_path = __DIR__ . '/db_config.json';

$config = json_decode(file_get_contents($db_config_path), true);

$db_config = $config['database'];


$host = $db_config['DB_HOST'];
$user = $db_config['DB_USER'];
$password = $db_config['DB_PASS'];
$name = $db_config['DB_NAME'];

try {
    $dsn = 'mysql:host=' . $host . ';dbname=' . $name . ';charset=utf8mb4';

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $con = new PDO($dsn, $user, $password, $options);

} catch (PDOException $e) {
    die('Database Connection Failed: ' . $e->getMessage());
}