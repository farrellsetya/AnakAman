<?php
/**
 * Koneksi database AnakAman (PDO).
 * Sesuaikan nilai di bawah dengan pengaturan MySQL/MariaDB kamu.
 * Default XAMPP: user "root", password kosong.
 */
const DB_HOST = '127.0.0.1';
const DB_NAME = 'anakanaman_db';
const DB_USER = 'root';
const DB_PASS = '';

date_default_timezone_set('Asia/Jakarta');

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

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
        // Samakan zona waktu MySQL dengan PHP (WIB)
        $pdo->exec("SET time_zone = '+07:00'");
    } catch (PDOException $e) {
        http_response_code(500);
        error_log('Koneksi database gagal: ' . $e->getMessage());
        exit('Tidak dapat terhubung ke database. Pastikan MySQL berjalan dan pengaturan di config/database.php sudah benar.');
    }

    return $pdo;
}
