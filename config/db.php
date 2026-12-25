<?php
define('DB_HOST', 'sql310.infinityfree.com');
define('DB_NAME', 'if0_43773734_ekzamen');
define('DB_USER', 'if0_43773734');
define('DB_PASS', 'ZJfgYuFnDx7l');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('DB ERROR: ' . $e->getMessage());
}