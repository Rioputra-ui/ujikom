/**
 * SIMASET Frontend Interactions
 * - Konfirmasi Hapus SweetAlert2 (FR-C.2, NFR-I.8, Skenario D.1 - D.3)
 * - Validasi Formulir Client-Side (FR-C.3, Skenario A.2, A.3, A.5, C.2)
 * - Pencarian Cepat pada Tabel Bootstrap
 */

document.addEventListener('DOMContentLoaded', function () {
    initDeleteConfirmation();
    initFormValidation();
    initTableSearch();
});

/**
 * Dialog konfirmasi hapus interaktif menggunakan SweetAlert2.
 */
function initDeleteConfirmation() {
    document.querySelectorAll('.btn-hapus').forEach(function (button) {
        button.addEventListener('click', function () {
            const table = this.getAttribute('data-table');
            const id    = this.getAttribute('data-id');
            const label = this.getAttribute('data-label') || ('ID #' + id);
            const entitas = table === 'pengguna' ? 'pengguna' : 'produk';

            Swal.fire({
                icon: 'warning',
                title: 'Hapus Data ' + (table === 'pengguna' ? 'Pengguna' : 'Produk') + '?',
                text: 'Anda yakin ingin menghapus ' + entitas + ' "' + label + '"? Tindakan ini tidak dapat dibatalkan.',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    const url = 'delete.php?table=' + encodeURIComponent(table) + '&id=' + encodeURIComponent(id);
                    window.location.href = url;
                }
            });
        });
    });
}

/**
 * Validasi input non-negatif bulat (Harga & Stok).
 */
function validateNonNegativeIntClient(rawValue, label) {
    const val = rawValue.trim();
    if (val === '') {
        return label + ' wajib diisi.';
    }
    if (/^-\d+$/.test(val)) {
        return label + ' tidak boleh bernilai negatif (harus >= 0).';
    }
    if (!/^\d+$/.test(val)) {
        return label + ' harus berupa angka bulat yang valid.';
    }
    const num = Number(val);
    if (!Number.isSafeInteger(num) || num > 2147483647) {
        return label + ' melebihi batas maksimum nilai (2.147.483.647).';
    }
    return null;
}

/**
 * Set pesan error Bootstrap invalid-feedback pada suatu input.
 */
function setFieldError(inputEl, message) {
    if (!inputEl) return;
    const container = inputEl.closest('.input-group') || inputEl.parentElement;
    const feedback = container ? container.querySelector('.invalid-feedback') : null;

    if (message) {
        inputEl.classList.add('is-invalid');
        if (feedback) {
            feedback.textContent = message;
        }
    } else {
        inputEl.classList.remove('is-invalid');
    }
}

/**
 * Validasi client-side untuk form Pengguna dan Produk.
 */
function initFormValidation() {
    const emailRegex = /^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/;

    document.querySelectorAll('form.needs-simaset-validation').forEach(function (form) {
        const entity = form.getAttribute('data-entity');

        // Hapus status error saat pengguna mengetik ulang
        form.querySelectorAll('input').forEach(function (input) {
            input.addEventListener('input', function () {
                this.classList.remove('is-invalid');
            });
        });

        form.addEventListener('submit', function (event) {
            const errors = [];

            if (entity === 'pengguna') {
                const namaEl  = form.querySelector('#nama');
                const emailEl = form.querySelector('#email');
                const namaVal  = (namaEl ? namaEl.value : '').trim();
                const emailVal = (emailEl ? emailEl.value : '').trim();

                let namaErr = null;
                if (namaVal === '') {
                    namaErr = 'Nama wajib diisi.';
                } else if (namaVal.length > 100) {
                    namaErr = 'Nama maksimal 100 karakter.';
                }
                setFieldError(namaEl, namaErr);
                if (namaErr) errors.push(namaErr);

                let emailErr = null;
                if (emailVal === '') {
                    emailErr = 'Email wajib diisi.';
                } else if (emailVal.length > 100) {
                    emailErr = 'Email maksimal 100 karakter.';
                } else if (!emailRegex.test(emailVal)) {
                    emailErr = 'Format email tidak valid (contoh: nama@domain.com).';
                }
                setFieldError(emailEl, emailErr);
                if (emailErr) errors.push(emailErr);
            }

            if (entity === 'produk') {
                const namaEl  = form.querySelector('#nama_produk');
                const hargaEl = form.querySelector('#harga');
                const stokEl  = form.querySelector('#stok');
                const namaVal = (namaEl ? namaEl.value : '').trim();

                let namaErr = null;
                if (namaVal === '') {
                    namaErr = 'Nama produk wajib diisi.';
                } else if (namaVal.length > 100) {
                    namaErr = 'Nama produk maksimal 100 karakter.';
                }
                setFieldError(namaEl, namaErr);
                if (namaErr) errors.push(namaErr);

                const hargaErr = validateNonNegativeIntClient(hargaEl ? hargaEl.value : '', 'Harga');
                setFieldError(hargaEl, hargaErr);
                if (hargaErr) errors.push(hargaErr);

                const stokErr = validateNonNegativeIntClient(stokEl ? stokEl.value : '', 'Stok');
                setFieldError(stokEl, stokErr);
                if (stokErr) errors.push(stokErr);
            }

            if (errors.length > 0) {
                event.preventDefault();
                event.stopPropagation();

                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    text: errors.join(' '),
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'Perbaiki'
                });
            }
        });
    });
}

/**
 * Pencarian live sederhana pada tabel Pengguna & Produk.
 */
function initTableSearch() {
    document.querySelectorAll('.table-search').forEach(function (searchInput) {
        searchInput.addEventListener('input', function () {
            const targetSelector = this.getAttribute('data-target');
            const table = document.querySelector(targetSelector);
            if (!table) return;

            const query = this.value.trim().toLowerCase();
            const tbody = table.querySelector('tbody');
            const dataRows = Array.from(tbody.querySelectorAll('tr:not(.empty-row):not(.search-empty-row)'));
            if (dataRows.length === 0) return;

            let visibleCount = 0;
            dataRows.forEach(function (row) {
                const match = row.textContent.toLowerCase().includes(query);
                row.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });

            let noMatchRow = tbody.querySelector('tr.search-empty-row');
            if (visibleCount === 0) {
                if (!noMatchRow) {
                    const colCount = table.querySelectorAll('thead th').length;
                    noMatchRow = document.createElement('tr');
                    noMatchRow.className = 'search-empty-row';
                    noMatchRow.innerHTML =
                        '<td colspan="' + colCount + '" class="text-center py-4 text-muted">' +
                        'Tidak ada data yang cocok dengan pencarian...</td>';
                    tbody.appendChild(noMatchRow);
                }
                noMatchRow.style.display = '';
            } else if (noMatchRow) {
                noMatchRow.style.display = 'none';
            }
        });
    });
}
