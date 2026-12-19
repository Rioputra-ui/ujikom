<?php
/**
 * Footer layout bersama + inisialisasi Bootstrap 5 JS, SweetAlert2, dan flash notifications.
 * Memenuhi FR-C.1, FR-C.2, NFR-I.4, NFR-I.8, NFR-I.9.
 */
$flashAlert     = consumeFlash();
$pageErrorAlert = $pageErrorAlert ?? null;
?>
</main>

<footer class="bg-white border-top py-3 mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-muted">
        <div>
            <strong>SIMASET</strong> &mdash; Sistem Manajemen Multi-Tabel Sederhana (PHP Native &amp; MySQL)
        </div>
        <div class="d-flex align-items-center gap-3">
            <?php if (isset($queryDurationMs)): ?>
                <span class="badge text-bg-light border">
                    <i class="bi bi-lightning-charge-fill text-warning me-1"></i>
                    Query: <?= e(number_format((float)$queryDurationMs, 2)) ?> ms
                </span>
            <?php endif; ?>
            <span>&copy; <?= date('Y') ?> SIMASET</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/app.js"></script>

<?php if ($flashAlert !== null): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const alertData = <?= json_encode($flashAlert, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    Swal.fire({
        icon: alertData.icon,
        title: alertData.title,
        text: alertData.text,
        confirmButtonColor: '#0d6efd',
        confirmButtonText: 'OK'
    });
});
</script>
<?php endif; ?>

<?php if ($pageErrorAlert !== null): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const errText = <?= json_encode($pageErrorAlert, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    Swal.fire({
        icon: 'error',
        title: 'Validasi Gagal',
        text: errText,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Perbaiki'
    });
});
</script>
<?php endif; ?>

</body>
</html>
