<?php
/**
 * Tambah Data Produk (Create - FR-P.2, FR-C.1, FR-C.3, NFR-I.6, NFR-I.10)
 */

require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/includes/helpers.php';

$errors     = [];
$namaProduk = '';
$hargaRaw   = '';
$stokRaw    = '';
$pageErrorAlert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $pageErrorAlert = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $namaProduk = sanitizeString($_POST['nama_produk'] ?? '');
        $hargaRaw   = sanitizeString($_POST['harga'] ?? '');
        $stokRaw    = sanitizeString($_POST['stok'] ?? '');

        // Validasi Nama Produk
        if ($namaProduk === '') {
            $errors['nama_produk'] = 'Nama produk wajib diisi.';
        } elseif (mb_strlen($namaProduk) > 100) {
            $errors['nama_produk'] = 'Nama produk maksimal 100 karakter.';
        }

        // Validasi Harga (harus angka bulat >= 0)
        $hargaCheck = validateNonNegativeInt($hargaRaw, 'Harga');
        if (!$hargaCheck['valid']) {
            $errors['harga'] = $hargaCheck['error'];
        }

        // Validasi Stok (harus angka bulat >= 0)
        $stokCheck = validateNonNegativeInt($stokRaw, 'Stok');
        if (!$stokCheck['valid']) {
            $errors['stok'] = $stokCheck['error'];
        }

        if (empty($errors)) {
            $pdo = getDBConnection();
            try {
                $stmtInsert = $pdo->prepare('INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)');
                $stmtInsert->execute([
                    $namaProduk,
                    $hargaCheck['value'],
                    $stokCheck['value'],
                ]);

                setFlash('success', 'Berhasil!', 'Data produk baru berhasil disimpan.');
                redirect('index.php');
            } catch (PDOException $e) {
                $pageErrorAlert = 'Terjadi kesalahan saat menyimpan data produk.';
            }
        } else {
            $pageErrorAlert = implode(' ', array_values($errors));
        }
    }
}

$pageTitle = 'Tambah Produk - SIMASET';
$activeNav = 'produk';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Produk</li>
            </ol>
        </nav>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h1 class="h5 fw-bold mb-0">
                    <i class="bi bi-box-seam-fill text-success me-2"></i>Tambah Produk Baru
                </h1>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="create_produk.php" class="needs-simaset-validation" data-entity="produk" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">

                    <div class="mb-3">
                        <label for="nama_produk" class="form-label fw-medium">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control <?= isset($errors['nama_produk']) ? 'is-invalid' : '' ?>"
                               id="nama_produk"
                               name="nama_produk"
                               maxlength="100"
                               value="<?= e($namaProduk) ?>"
                               placeholder="Contoh: Macbook Pro 1 Tb"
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
                        <div class="form-text">Masukkan angka tanpa titik atau koma (contoh: 10000000).</div>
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
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle-fill me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
