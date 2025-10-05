<?php
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'pwl');
    define('DB_USER', 'root');
    define('DB_PASS', '');

    
    define('DB_OPTIONS', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
]);
