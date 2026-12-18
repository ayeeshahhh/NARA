<?php

declare(strict_types=1);

/**
 * Konfigurasi koneksi database MySQL/MariaDB XAMPP untuk NARA.
 */
return [
    'host'     => getenv('NARA_DB_HOST') ?: '127.0.0.1',
    'port'     => (int) (getenv('NARA_DB_PORT') ?: 3306),
    'database' => getenv('NARA_DB_NAME') ?: 'nara_db',
    'username' => getenv('NARA_DB_USER') ?: 'root',
    'password' => getenv('NARA_DB_PASS') !== false ? (string) getenv('NARA_DB_PASS') : '',
    'charset'  => 'utf8mb4',
];
