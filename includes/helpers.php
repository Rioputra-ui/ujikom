<?php
/**
 * Fungsi Helper Umum: Session, Flash Message SweetAlert2,
 * Sanitasi Input, Escape Output (XSS Defense), dan Validasi.
 * Memenuhi FR-C.1, FR-C.3, NFR-I.8, NFR-I.10.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape teks untuk mencegah XSS saat ditampilkan ke HTML.
 */
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Membersihkan input string dari spasi berlebih, karakter kontrol, dan tag HTML,
 * sambil mempertahankan karakter literal seperti tanda petik untuk ditangani Prepared Statements.
 */
function sanitizeString(?string $input): string
{
    $value = (string)($input ?? '');
    $value = trim($value);
    // Hapus null bytes dan karakter kontrol tak terlihat
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $value) ?? $value;
    // Hapus tag HTML/script
    $value = strip_tags($value);
    return trim($value);
}

/**
 * Validasi format email yang ketat (memastikan ada domain & TLD, mis. menolak "Wawan@ipwija").
 */
function isValidEmail(string $email): bool
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    return (bool) preg_match('/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/', $email);
}

/**
 * Validasi bilangan bulat non-negatif dalam rentang MySQL INT (0 .. 2147483647).
 * Mengembalikan ['valid' => bool, 'value' => ?int, 'error' => ?string]
 */
function validateNonNegativeInt(string $rawInput, string $fieldLabel): array
{
    $trimmed = trim($rawInput);

    if ($trimmed === '') {
        return [
            'valid' => false,
            'value' => null,
            'error' => "{$fieldLabel} wajib diisi.",
        ];
    }

    // Cek angka negatif secara eksplisit agar pesan error informatif
    if (preg_match('/^-\d+$/', $trimmed)) {
        return [
            'valid' => false,
            'value' => null,
            'error' => "{$fieldLabel} tidak boleh bernilai negatif (harus >= 0).",
        ];
    }

    // Harus murni digit angka (menolak teks seperti "Sepuluh Ribu", desimal, simbol)
    if (!preg_match('/^\d+$/', $trimmed)) {
        return [
            'valid' => false,
            'value' => null,
            'error' => "{$fieldLabel} harus berupa angka bulat yang valid.",
        ];
    }

    // Cek batas maksimum tipe data INT (signed 32-bit)
    if (strlen($trimmed) > 10 || (int)$trimmed > 2147483647) {
        return [
            'valid' => false,
            'value' => null,
            'error' => "{$fieldLabel} melebihi batas maksimum nilai (2.147.483.647).",
        ];
    }

    return [
        'valid' => true,
        'value' => (int)$trimmed,
        'error' => null,
    ];
}

/**
 * Format angka ke format mata uang Rupiah.
 */
function formatRupiah(int $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Simpan flash notification untuk ditampilkan melalui SweetAlert2.
 */
function setFlash(string $icon, string $title, string $text): void
{
    $_SESSION['flash_alert'] = [
        'icon'  => $icon,
        'title' => $title,
        'text'  => $text,
    ];
}

/**
 * Ambil dan hapus flash notification dari session.
 */
function consumeFlash(): ?array
{
    if (!isset($_SESSION['flash_alert'])) {
        return null;
    }
    $flash = $_SESSION['flash_alert'];
    unset($_SESSION['flash_alert']);
    return $flash;
}

/**
 * Redirect ke URL tertentu dan hentikan eksekusi.
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Generate / ambil token CSRF session untuk melindungi form POST.
 */
function getCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifikasi token CSRF dari form POST.
 */
function verifyCsrfToken(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
