<?php
/**
 * Hapus Data Multi-Tabel (Delete - FR-U.4, FR-P.4, FR-C.1, NFR-I.6, E.2)
 * Menerima parameter table (pengguna|produk) dan id (integer positif).
 * Menangani akses langsung tanpa parameter secara aman dengan SweetAlert2 Error.
 */

require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/includes/helpers.php';

// Whitelist tabel & primary key agar mustahil terjadi SQL Injection pada identifier
$allowedTables = [
    'pengguna' => ['pk' => 'id_pengguna', 'label' => 'pengguna'],
    'produk'   => ['pk' => 'id_produk',   'label' => 'produk'],
];

$table = $_GET['table'] ?? $_POST['table'] ?? '';
$idRaw = $_GET['id'] ?? $_POST['id'] ?? '';

if (
    !is_string($table) ||
    !array_key_exists($table, $allowedTables) ||
    !is_string($idRaw) ||
    !ctype_digit($idRaw) ||
    (int)$idRaw <= 0
) {
    setFlash(
        'error',
        'Parameter Tidak Valid',
        'Penghapusan dibatalkan. Parameter table dan id yang valid diperlukan untuk menghapus data.'
    );
    redirect('index.php');
}

$id   = (int)$idRaw;
$meta = $allowedTables[$table];
$pdo  = getDBConnection();

try {
    $sql  = sprintf('DELETE FROM `%s` WHERE `%s` = ?', $table, $meta['pk']);
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        setFlash(
            'success',
            'Data Terhapus!',
            'Data ' . $meta['label'] . ' (ID #' . $id . ') berhasil dihapus.'
        );
    } else {
        setFlash(
            'error',
            'Data Tidak Ditemukan',
            'Data ' . $meta['label'] . ' dengan ID #' . $id . ' tidak ditemukan atau sudah dihapus.'
        );
    }
} catch (PDOException $e) {
    setFlash(
        'error',
        'Gagal Menghapus',
        'Terjadi kesalahan pada database saat menghapus data ' . $meta['label'] . '.'
    );
}

redirect('index.php');
