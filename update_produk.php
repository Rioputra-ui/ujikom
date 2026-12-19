<?php
/**
 * Ubah Data Produk (Update - FR-P.3, FR-C.1, FR-C.3, NFR-I.6, NFR-I.10, C.2)
 */

require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/includes/helpers.php';

$idRaw = $_GET['id'] ?? $_POST['id_produk'] ?? '';
if (!is_string($idRaw) || !ctype_digit($idRaw) || (int)$idRaw <= 0) {
    setFlash('error', 'ID Tidak Valid', 'Parameter ID produk tidak valid atau tidak ditemukan.');
    redirect('index.php');
}

$idProduk = (int)$idRaw;
$pdo = getDBConnection();

// Ambil data produk saat ini dengan Prepared Statement
$stmtGet = $pdo->prepare('SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = ? LIMIT 1');
$stmtGet->execute([$idProduk]);
$produk = $stmtGet->fetch();

if (!$produk) {
    setFlash('error', 'Data Tidak Ditemukan', 'Data produk dengan ID #' . $idProduk . ' tidak ditemukan.');
    redirect('index.php');
}

$errors     = [];
$namaProduk = $produk['nama_produk'];
$hargaRaw   = (string)$produk['harga'];
$stokRaw    = (string)$produk['stok'];
$pageErrorAlert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $pageErrorAlert = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $namaProduk = sanitizeString($_POST['nama_produk'] ?? '');
        $hargaRaw   = sanitizeString($_POST['harga'] ?? '');
        $stokRaw    = sanitizeString($_POST['stok'] ?? '');

        if ($namaProduk === '') {
            $errors['nama_produk'] = 'Nama produk wajib diisi.';
        } elseif (mb_strlen($namaProduk) > 100) {
            $errors['nama_produk'] = 'Nama produk maksimal 100 karakter.';
        }

        $hargaCheck = validateNonNegativeInt($hargaRaw, 'Harga');
        if (!$hargaCheck['valid']) {
            $errors['harga'] = $hargaCheck['error'];
        }

        $stokCheck = validateNonNegativeInt($stokRaw, 'Stok');
        if (!$stokCheck['valid']) {
            $errors['stok'] = $stokCheck['error'];
        }

        if (empty($errors)) {
            try {
                $stmtUpdate = $pdo->prepare(
                    'UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?'
                );
                $stmtUpdate->execute([
                    $namaProduk,
                    $hargaCheck['value'],
                    $stokCheck['value'],
                    $idProduk,
                ]);

                setFlash('success', 'Berhasil!', 'Data produk berhasil diperbarui.');
                redirect('index.php');
            } catch (PDOException $e) {
                $pageErrorAlert = 'Terjadi kesalahan saat memperbarui data produk.';
            }
        } else {
            $pageErrorAlert = implode(' ', array_values($errors));
        }
    }
}

$pageTitle = 'Edit Produk - SIMASET';
$activeNav = 'produk';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Produk #<?= e($idProduk) ?></li>
            </ol>
        </nav>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h1 class="h5 fw-bold mb-0">
                    <i class="bi bi-pencil-square text-warning me-2"></i>Edit Data Produk
                </h1>
                <span class="badge text-bg-light border">ID #<?= e($idProduk) ?></span>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="update_produk.php?id=<?= e($idProduk) ?>" class="needs-simaset-validation" data-entity="produk" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                    <input type="hidden" name="id_produk" value="<?= e($idProduk) ?>">

                    <div class="mb-3">
                        <label for="nama_produk" class="form-label fw-medium">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control <?= isset($errors['nama_produk']) ? 'is-invalid' : '' ?>"
                               id="nama_produk"
                               name="nama_produk"
                               maxlength="100"
                               value="<?= e($namaProduk) ?>"
                               placeholder="Masukkan nama produk"
                               required>
                        <div class="invalid-feedback">
                            <?= e($errors['nama_produk'] ?? 'Nama produk wajib diisi.') ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label fw-medium">Harga (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text">Rp</span>
                            <input type="text"
                                   inputmode="numeric"
                                   class="form-control <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                                   id="harga"
                                   name="harga"
                                   value="<?= e($hargaRaw) ?>"
                                   placeholder="Contoh: 10000000"
                                   required>
                            <div class="invalid-feedback">
                                <?= e($errors['harga'] ?? 'Harga harus berupa angka bulat >= 0.') ?>
                            </div>
                        </div>
                        <div class="form-text">Masukkan angka tanpa titik atau koma.</div>
                    </div>

                    <div class="mb-4">
                        <label for="stok" class="form-label fw-medium">Stok <span class="text-danger">*</span></label>
                        <input type="text"
                               inputmode="numeric"
                               class="form-control <?= isset($errors['stok']) ? 'is-invalid' : '' ?>"
                               id="stok"
                               name="stok"
                               value="<?= e($stokRaw) ?>"
                               placeholder="Contoh: 5"
                               required>
                        <div class="invalid-feedback">
                            <?= e($errors['stok'] ?? 'Stok harus berupa angka bulat >= 0.') ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-warning fw-semibold">
                            <i class="bi bi-save-fill me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
