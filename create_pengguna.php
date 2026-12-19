<?php
/**
 * Tambah Data Pengguna (Create - FR-U.2, FR-C.1, FR-C.3, NFR-I.6, NFR-I.10)
 */

require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/includes/helpers.php';

$errors = [];
$nama   = '';
$email  = '';
$pageErrorAlert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $pageErrorAlert = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $nama  = sanitizeString($_POST['nama'] ?? '');
        $email = sanitizeString($_POST['email'] ?? '');

        // Validasi Nama
        if ($nama === '') {
            $errors['nama'] = 'Nama wajib diisi.';
        } elseif (mb_strlen($nama) > 100) {
            $errors['nama'] = 'Nama maksimal 100 karakter.';
        }

        // Validasi Email
        if ($email === '') {
            $errors['email'] = 'Email wajib diisi.';
        } elseif (mb_strlen($email) > 100) {
            $errors['email'] = 'Email maksimal 100 karakter.';
        } elseif (!isValidEmail($email)) {
            $errors['email'] = 'Format email tidak valid (contoh: nama@domain.com).';
        }

        if (empty($errors)) {
            $pdo = getDBConnection();

            // Cek keunikan email dengan Prepared Statement
            $stmtCek = $pdo->prepare('SELECT id_pengguna FROM pengguna WHERE email = ? LIMIT 1');
            $stmtCek->execute([$email]);
            if ($stmtCek->fetch()) {
                $errors['email'] = 'Email sudah terdaftar. Gunakan alamat email lain.';
                $pageErrorAlert  = $errors['email'];
            } else {
                try {
                    $stmtInsert = $pdo->prepare('INSERT INTO pengguna (nama, email) VALUES (?, ?)');
                    $stmtInsert->execute([$nama, $email]);

                    setFlash('success', 'Berhasil!', 'Data pengguna baru berhasil disimpan.');
                    redirect('index.php');
                } catch (PDOException $e) {
                    if ($e->getCode() === '23000') {
                        $errors['email'] = 'Email sudah terdaftar di sistem.';
                        $pageErrorAlert  = $errors['email'];
                    } else {
                        $pageErrorAlert = 'Terjadi kesalahan saat menyimpan data pengguna.';
                    }
                }
            }
        } else {
            $pageErrorAlert = implode(' ', array_values($errors));
        }
    }
}

$pageTitle = 'Tambah Pengguna - SIMASET';
$activeNav = 'pengguna';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Pengguna</li>
            </ol>
        </nav>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h1 class="h5 fw-bold mb-0">
                    <i class="bi bi-person-plus-fill text-primary me-2"></i>Tambah Pengguna Baru
                </h1>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="create_pengguna.php" class="needs-simaset-validation" data-entity="pengguna" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                               id="nama"
                               name="nama"
                               maxlength="100"
                               value="<?= e($nama) ?>"
                               placeholder="Masukkan nama pengguna"
                               required>
                        <div class="invalid-feedback">
                            <?= e($errors['nama'] ?? 'Nama wajib diisi.') ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-medium">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email"
                               class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                               id="email"
                               name="email"
                               maxlength="100"
                               value="<?= e($email) ?>"
                               placeholder="contoh@domain.ac.id"
                               required>
                        <div class="invalid-feedback">
                            <?= e($errors['email'] ?? 'Format email tidak valid (contoh: nama@domain.com).') ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle-fill me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
