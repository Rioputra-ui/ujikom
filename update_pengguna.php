<?php
/**
 * Ubah Data Pengguna (Update - FR-U.3, FR-C.1, FR-C.3, NFR-I.6, NFR-I.10, E.3)
 */

require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/includes/helpers.php';

$idRaw = $_GET['id'] ?? $_POST['id_pengguna'] ?? '';
if (!is_string($idRaw) || !ctype_digit($idRaw) || (int)$idRaw <= 0) {
    setFlash('error', 'ID Tidak Valid', 'Parameter ID pengguna tidak valid atau tidak ditemukan.');
    redirect('index.php');
}

$idPengguna = (int)$idRaw;
$pdo = getDBConnection();

// Ambil data pengguna saat ini dengan Prepared Statement
$stmtGet = $pdo->prepare('SELECT id_pengguna, nama, email FROM pengguna WHERE id_pengguna = ? LIMIT 1');
$stmtGet->execute([$idPengguna]);
$pengguna = $stmtGet->fetch();

if (!$pengguna) {
    setFlash('error', 'Data Tidak Ditemukan', 'Data pengguna dengan ID #' . $idPengguna . ' tidak ditemukan.');
    redirect('index.php');
}

$errors = [];
$nama   = $pengguna['nama'];
$email  = $pengguna['email'];
$pageErrorAlert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $pageErrorAlert = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $nama  = sanitizeString($_POST['nama'] ?? '');
        $email = sanitizeString($_POST['email'] ?? '');

        if ($nama === '') {
            $errors['nama'] = 'Nama wajib diisi.';
        } elseif (mb_strlen($nama) > 100) {
            $errors['nama'] = 'Nama maksimal 100 karakter.';
        }

        if ($email === '') {
            $errors['email'] = 'Email wajib diisi.';
        } elseif (mb_strlen($email) > 100) {
            $errors['email'] = 'Email maksimal 100 karakter.';
        } elseif (!isValidEmail($email)) {
            $errors['email'] = 'Format email tidak valid (contoh: nama@domain.com).';
        }

        if (empty($errors)) {
            // Cek email unik selain milik pengguna ini sendiri
            $stmtCek = $pdo->prepare('SELECT id_pengguna FROM pengguna WHERE email = ? AND id_pengguna != ? LIMIT 1');
            $stmtCek->execute([$email, $idPengguna]);
            if ($stmtCek->fetch()) {
                $errors['email'] = 'Email sudah digunakan oleh pengguna lain.';
                $pageErrorAlert  = $errors['email'];
            } else {
                try {
                    $stmtUpdate = $pdo->prepare('UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?');
                    $stmtUpdate->execute([$nama, $email, $idPengguna]);

                    setFlash('success', 'Berhasil!', 'Data pengguna berhasil diperbarui.');
                    redirect('index.php');
                } catch (PDOException $e) {
                    if ($e->getCode() === '23000') {
                        $errors['email'] = 'Email sudah digunakan oleh pengguna lain.';
                        $pageErrorAlert  = $errors['email'];
                    } else {
                        $pageErrorAlert = 'Terjadi kesalahan saat memperbarui data pengguna.';
                    }
                }
            }
        } else {
            $pageErrorAlert = implode(' ', array_values($errors));
        }
    }
}

$pageTitle = 'Edit Pengguna - SIMASET';
$activeNav = 'pengguna';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Pengguna #<?= e($idPengguna) ?></li>
            </ol>
        </nav>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h1 class="h5 fw-bold mb-0">
                    <i class="bi bi-pencil-square text-warning me-2"></i>Edit Data Pengguna
                </h1>
                <span class="badge text-bg-light border">ID #<?= e($idPengguna) ?></span>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="update_pengguna.php?id=<?= e($idPengguna) ?>" class="needs-simaset-validation" data-entity="pengguna" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                    <input type="hidden" name="id_pengguna" value="<?= e($idPengguna) ?>">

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
