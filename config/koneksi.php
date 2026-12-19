<?php
/**
 * Konfigurasi Koneksi Database MySQL/MariaDB menggunakan PDO
 * Memenuhi NFR-I.1 (PHP Native), NFR-I.2 (MySQL/MariaDB),
 * dan NFR-I.6 / NFR-S.1 (Prepared Statements sejati).
 */

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'simaset');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Mengembalikan instance koneksi PDO singleton.
 */
function getDBConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Wajib false agar MySQL/MariaDB menjalankan native Prepared Statements (NFR-I.6 / NFR-S.1)
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            die(
                '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">' .
                '<meta name="viewport" content="width=device-width, initial-scale=1">' .
                '<title>Koneksi Database Gagal - SIMASET</title>' .
                '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">' .
                '</head><body class="bg-light d-flex align-items-center justify-content-center vh-100">' .
                '<div class="card shadow-sm border-danger" style="max-width:520px;">' .
                '<div class="card-body p-4 text-center">' .
                '<h5 class="text-danger fw-bold mb-2">Koneksi Database Gagal</h5>' .
                '<p class="text-muted mb-3">Pastikan layanan MySQL/MariaDB (XAMPP) sedang berjalan dan database <code>simaset</code> sudah dibuat dari file <code>database.sql</code>.</p>' .
                '<a href="index.php" class="btn btn-primary btn-sm">Coba Lagi</a>' .
                '</div></div></body></html>'
            );
        }
    }

    return $pdo;
}
