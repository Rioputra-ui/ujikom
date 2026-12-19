<?php
/**
 * Halaman Utama Dashboard (Read)
 * Menampilkan seluruh data Pengguna (FR-U.1) dan Produk (FR-P.1)
 * menggunakan Prepared Statements (NFR-I.6) dan tabel Bootstrap 5 responsif (NFR-I.7).
 */

require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/includes/helpers.php';

$pdo = getDBConnection();

$startTime = microtime(true);

// Query Read Tabel Pengguna dengan Prepared Statement
$stmtPengguna = $pdo->prepare('SELECT id_pengguna, nama, email FROM pengguna ORDER BY id_pengguna ASC');
$stmtPengguna->execute();
$daftarPengguna = $stmtPengguna->fetchAll();

// Query Read Tabel Produk dengan Prepared Statement
$stmtProduk = $pdo->prepare('SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk ASC');
$stmtProduk->execute();
$daftarProduk = $stmtProduk->fetchAll();

$queryDurationMs = (microtime(true) - $startTime) * 1000;

// Ringkasan statistik dari data yang sudah diambil (tanpa query tambahan)
$totalPengguna = count($daftarPengguna);
$totalProduk   = count($daftarProduk);
$totalStok     = 0;
$totalNilai    = 0;
foreach ($daftarProduk as $item) {
    $totalStok  += (int)$item['stok'];
    $totalNilai += ((int)$item['harga'] * (int)$item['stok']);
}

$pageTitle = 'Dashboard - SIMASET';
$activeNav = 'dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Dashboard -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Dashboard Manajemen Data</h1>
        <p class="text-muted mb-0">Kelola data entitas Pengguna dan Produk secara aman dan responsif.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="create_pengguna.php" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna
        </a>
        <a href="create_produk.php" class="btn btn-success">
            <i class="bi bi-plus-circle-fill me-1"></i> Tambah Produk
        </a>
    </div>
</div>

<!-- Kartu Ringkasan Statistik -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pengguna</div>
                    <div class="h4 fw-bold mb-0"><?= e($totalPengguna) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Produk</div>
                    <div class="h4 fw-bold mb-0"><?= e($totalProduk) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-info-subtle text-info">
                    <i class="bi bi-stack"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Stok</div>
                    <div class="h4 fw-bold mb-0"><?= e(number_format($totalStok, 0, ',', '.')) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small">Nilai Inventaris</div>
                    <div class="h6 fw-bold mb-0 text-truncate" title="<?= e(formatRupiah($totalNilai)) ?>">
                        <?= e(formatRupiah($totalNilai)) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bagian 1: Tabel Pengguna (FR-U.1) -->
<section class="card border-0 shadow-sm mb-4" id="section-pengguna">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-people-fill text-primary fs-5"></i>
            <h2 class="h5 fw-bold mb-0">Daftar Pengguna</h2>
            <span class="badge rounded-pill text-bg-primary"><?= e($totalPengguna) ?></span>
        </div>
        <div class="input-group input-group-sm" style="max-width: 260px;">
            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
            <input type="search" class="form-control table-search" data-target="#tabel-pengguna"
                   placeholder="Cari pengguna..." aria-label="Cari pengguna">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tabel-pengguna">
                <thead class="table-light">
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th class="text-end" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($daftarPengguna)): ?>
                    <tr class="empty-row">
                        <td colspan="4" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                            Tidak ada data pengguna...
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarPengguna as $user): ?>
                        <tr>
                            <td><span class="badge text-bg-light border">#<?= e($user['id_pengguna']) ?></span></td>
                            <td class="fw-medium"><?= e($user['nama']) ?></td>
                            <td>
                                <a href="mailto:<?= e($user['email']) ?>" class="text-decoration-none">
                                    <?= e($user['email']) ?>
                                </a>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="update_pengguna.php?id=<?= e($user['id_pengguna']) ?>"
                                   class="btn btn-outline-warning btn-sm me-1">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <button type="button"
                                        class="btn btn-outline-danger btn-sm btn-hapus"
                                        data-table="pengguna"
                                        data-id="<?= e($user['id_pengguna']) ?>"
                                        data-label="<?= e($user['nama']) ?>">
                                    <i class="bi bi-trash3-fill me-1"></i>Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Bagian 2: Tabel Produk (FR-P.1) -->
<section class="card border-0 shadow-sm mb-3" id="section-produk">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-box-seam-fill text-success fs-5"></i>
            <h2 class="h5 fw-bold mb-0">Daftar Produk</h2>
            <span class="badge rounded-pill text-bg-success"><?= e($totalProduk) ?></span>
        </div>
        <div class="input-group input-group-sm" style="max-width: 260px;">
            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
            <input type="search" class="form-control table-search" data-target="#tabel-produk"
                   placeholder="Cari produk..." aria-label="Cari produk">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tabel-produk">
                <thead class="table-light">
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th style="width: 110px;">Stok</th>
                        <th class="text-end" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($daftarProduk)): ?>
                    <tr class="empty-row">
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                            Tidak ada data produk...
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarProduk as $produk): ?>
                        <?php
                            $stokInt = (int)$produk['stok'];
                            $stokBadgeClass = $stokInt === 0
                                ? 'text-bg-danger'
                                : ($stokInt <= 5 ? 'text-bg-warning' : 'text-bg-success');
                        ?>
                        <tr>
                            <td><span class="badge text-bg-light border">#<?= e($produk['id_produk']) ?></span></td>
                            <td class="fw-medium"><?= e($produk['nama_produk']) ?></td>
                            <td class="fw-semibold text-nowrap"><?= e(formatRupiah((int)$produk['harga'])) ?></td>
                            <td>
                                <span class="badge <?= $stokBadgeClass ?>">
                                    <?= e($stokInt) ?> unit
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="update_produk.php?id=<?= e($produk['id_produk']) ?>"
                                   class="btn btn-outline-warning btn-sm me-1">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <button type="button"
                                        class="btn btn-outline-danger btn-sm btn-hapus"
                                        data-table="produk"
                                        data-id="<?= e($produk['id_produk']) ?>"
                                        data-label="<?= e($produk['nama_produk']) ?>">
                                    <i class="bi bi-trash3-fill me-1"></i>Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
