<?php
define('DB_HOST', 'sql111.infinityfree.com');
define('DB_USER', 'if0_42000633');
define('DB_PASS', '231005Syfaa');
define('DB_NAME', 'if0_42000633_siber_db');

$pdo = new PDO(
    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
    DB_USER,
    DB_PASS,
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);

session_start();
