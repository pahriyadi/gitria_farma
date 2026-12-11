<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<!-- Quick Switcher Tabs -->
<div class="mb-3">
    <div class="accounting-tabs-scroll-wrapper">
        <ul class="nav nav-tabs-modern flex-nowrap" id="accountingNavTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link font-weight-bold py-2 text-truncate" href="<?= base_url('accounting/jurnal') ?>">
                    <i class="fas fa-file-lines text-teal mr-1"></i> 1. Jurnal Umum
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold py-2 text-truncate" href="<?= base_url('accounting/buku-besar') ?>">
                    <i class="fas fa-book-journal-whills text-info mr-1"></i> 2. Buku Mutasi Akun
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold py-2 text-truncate" href="<?= base_url('accounting/laporan') ?>">
                    <i class="fas fa-chart-pie text-success mr-1"></i> 3. Laporan Keuangan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold py-2 text-truncate" href="<?= base_url('accounting/coa') ?>">
                    <i class="fas fa-book-bookmark text-primary mr-1"></i> 4. Bagan Akun (COA)
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold py-2 text-truncate" href="<?= base_url('accounting/aturan-jurnal') ?>">
                    <i class="fas fa-sliders text-teal mr-1"></i> 5. Template &amp; Aturan Jurnal
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link active font-weight-bold py-2 text-truncate" href="<?= base_url('accounting/saldo-awal') ?>">
                    <i class="fas fa-scale-balanced text-secondary mr-1"></i> 6. Saldo Awal
                </a>
            </li>
        </ul>
    </div>
</div>

<div class="row">
    <!-- Kolom Kiri: Form Setup Saldo Awal Seluruh Akun -->
    <div class="col-md-8">
        <div class="card p-0 mb-3 saldo-awal-main-card shadow-sm">
            <div class="card-header border-bottom d-flex flex-column flex-lg-row justify-content-between align-items-lg-center py-3" style="gap: 10px;">
                <div>
                    <h5 class="card-title font-weight-bold mb-0">
                        <i class="fas fa-coins text-teal mr-1"></i> Form Pengaturan Saldo Awal Pembukuan Sistem
                    </h5>
                    <small class="text-muted d-block mt-0.5">
                        Masukkan saldo kas di tangan, rekening bank operasional, persediaan awal, dan modal awal ketika sistem pertama kali mulai digunakan.
                    </small>
                </div>
                <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                    <button type="button" class="btn btn-outline-warning btn-sm font-weight-bold shadow-xs" onclick="clearAllInputs()" title="Setel semua input nominal menjadi 0">
                        <i class="fas fa-eraser mr-1"></i> Bersihkan ke 0
                    </button>
                    <a href="<?= base_url('accounting/reset-saldo-awal') ?>" class="btn btn-outline-danger btn-sm font-weight-bold shadow-xs" onclick="return confirm('PERINGATAN: Apakah Anda yakin ingin MENGHAPUS / MERESET seluruh saldo awal sistem kembali menjadi Rp 0,00? Jurnal saldo awal lama akan dihapus.');" title="Hapus semua saldo awal di database">
                        <i class="fas fa-trash-can mr-1"></i> Reset ke 0
                    </a>
                    <a href="<?= base_url('accounting/coa') ?>" class="btn btn-outline-secondary btn-sm font-weight-bold shadow-xs">
                        <i class="fas fa-list mr-1"></i> Master COA
                    </a>
                </div>
            </div>

            <form action="<?= base_url('accounting/save-saldo-awal') ?>" method="post" id="form-saldo-awal">
                <?= csrf_field() ?>
                <div class="card-body p-4">
                    
                    <div class="alert alert-info alert-excel text-xs mb-4">
                        <i class="fas fa-circle-info mr-1"></i> <strong>Panduan Setup Saldo Awal:</strong>
                        Pastikan Anda mengisi nominal saldo kas fisik di kasir, saldo tabungan rekening bank klinik, estimasi nilai persediaan obat/barang yang ada, serta modal awal disetor. Sistem akan secara otomatis membukukan jurnal penyeimbang (Opening Balance Journal) agar neraca akuntansi Anda selalu 100% seimbang (Balance).
                    </div>

                    <!-- KELOMPOK 1: AKTIVA / ASSET (KAS, BANK, PERSEDIAAN & ASET) -->
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom saldo-group-header">
                        <h6 class="font-weight-bold text-teal mb-0">
                            <i class="fas fa-wallet mr-1"></i> 1. Saldo Kas, Bank, Stok Obat &amp; Aset (Kekayaan Klinik)
                        </h6>
                        <small class="text-muted">Uang tunai kasir, saldo rekening bank, nilai stok obat, &amp; aset fisik</small>
                    </div>
                    <div class="table-responsive mb-4">
                        <table class="table table-sm table-bordered table-hover table-clean-grid mb-0">
                            <thead class="saldo-thead">
                                <tr>
                                    <th style="width: 120px;">Kode Akun</th>
                                    <th>Nama Rekening Akun</th>
                                    <th style="width: 120px;" class="text-center">Kategori</th>
                                    <th style="width: 230px;" class="text-right">Nominal Saldo Awal (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($grouped['asset'])): ?>
                                    <?php foreach ($grouped['asset'] as $ast): ?>
                                        <tr>
                                            <td class="font-monospace font-weight-bold text-teal"><?= esc($ast->code) ?></td>
                                            <td>
                                                <strong><?= esc($ast->name) ?></strong>
                                                <?php if ($ast->id == 1): ?>
                                                    <span class="badge badge-success ml-1" style="font-size: 9px;">Laci Kasir Utama</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center"><span class="badge saldo-cat-badge text-uppercase font-weight-bold"><?= esc($ast->type) ?></span></td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text font-weight-bold text-xs">Rp</span>
                                                    </div>
                                                    <input type="number" step="any" min="0" name="balances[<?= $ast->id ?>]" class="form-control text-right font-weight-bold input-asset-calc" value="<?= (float)$ast->balance ?>" onkeyup="recalculateOpeningTotals()" onchange="recalculateOpeningTotals()">
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- KELOMPOK 2: KEWAJIBAN / HUTANG (LIABILITIES) -->
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom saldo-group-header">
                        <h6 class="font-weight-bold text-danger mb-0">
                            <i class="fas fa-file-invoice-dollar mr-1"></i> 2. Saldo Hutang Usaha &amp; Kewajiban
                        </h6>
                        <small class="text-muted">Sisa tagihan obat dari PBF/supplier atau hutang lainnya yang belum lunas</small>
                    </div>
                    <div class="table-responsive mb-4">
                        <table class="table table-sm table-bordered table-hover table-clean-grid mb-0">
                            <thead class="saldo-thead">
                                <tr>
                                    <th style="width: 120px;">Kode Akun</th>
                                    <th>Nama Rekening Akun</th>
                                    <th style="width: 120px;" class="text-center">Kategori</th>
                                    <th style="width: 230px;" class="text-right">Nominal Saldo Awal (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($grouped['liability'])): ?>
                                    <?php foreach ($grouped['liability'] as $lia): ?>
                                        <tr>
                                            <td class="font-monospace font-weight-bold text-danger"><?= esc($lia->code) ?></td>
                                            <td><strong><?= esc($lia->name) ?></strong></td>
                                            <td class="text-center"><span class="badge saldo-cat-badge text-uppercase font-weight-bold"><?= esc($lia->type) ?></span></td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text font-weight-bold text-xs">Rp</span>
                                                    </div>
                                                    <input type="number" step="any" min="0" name="balances[<?= $lia->id ?>]" class="form-control text-right font-weight-bold input-liability-calc" value="<?= (float)$lia->balance ?>" onkeyup="recalculateOpeningTotals()" onchange="recalculateOpeningTotals()">
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-muted text-center text-xs py-3">Belum ada akun kewajiban terdaftar.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- KELOMPOK 3: EKUITAS & MODAL (EQUITY) -->
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom saldo-group-header">
                        <h6 class="font-weight-bold text-primary mb-0">
                            <i class="fas fa-landmark mr-1"></i> 3. Modal Awal Disetor Pemilik (Ekuitas)
                        </h6>
                        <small class="text-muted">Total modal uang/aset yang ditanamkan pemilik untuk mendirikan klinik</small>
                    </div>
                    <div class="table-responsive mb-4">
                        <table class="table table-sm table-bordered table-hover table-clean-grid mb-0">
                            <thead class="saldo-thead">
                                <tr>
                                    <th style="width: 120px;">Kode Akun</th>
                                    <th>Nama Rekening Akun</th>
                                    <th style="width: 120px;" class="text-center">Kategori</th>
                                    <th style="width: 230px;" class="text-right">Nominal Saldo Awal (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($grouped['equity'])): ?>
                                    <?php foreach ($grouped['equity'] as $eq): ?>
                                        <tr>
                                            <td class="font-monospace font-weight-bold text-primary"><?= esc($eq->code) ?></td>
                                            <td><strong><?= esc($eq->name) ?></strong></td>
                                            <td class="text-center"><span class="badge saldo-cat-badge text-uppercase font-weight-bold"><?= esc($eq->type) ?></span></td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text font-weight-bold text-xs">Rp</span>
                                                    </div>
                                                    <input type="number" step="any" min="0" name="balances[<?= $eq->id ?>]" class="form-control text-right font-weight-bold input-equity-calc" value="<?= (float)$eq->balance ?>" onkeyup="recalculateOpeningTotals()" onchange="recalculateOpeningTotals()">
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="form-group mb-3">
                        <label class="text-xs font-weight-bold mb-1">Catatan / Keterangan Pembukuan Saldo Awal:</label>
                        <input type="text" name="notes" class="form-control font-weight-bold" placeholder="Contoh: Cut-off pembukuan saldo awal faskes per 1 Januari 2026 / Peresmian Operasional." value="Setup Saldo Awal Pembukuan Sistem">
                    </div>

                </div>

                <div class="card-footer border-top d-flex flex-column flex-sm-row justify-content-between align-items-sm-center p-3" style="gap: 10px;">
                    <div>
                        <span class="text-secondary text-xs">
                            <i class="fas fa-shield-alt text-teal mr-1"></i> Data diverifikasi otomatis dan dicatat ke Audit Trail.
                        </span>
                    </div>
                    <button type="submit" class="btn btn-teal font-weight-bold px-4 shadow-sm">
                        <i class="fas fa-save mr-1"></i> Simpan &amp; Terapkan Saldo Awal Sistem
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Status Keseimbangan & Riwayat Saldo Awal -->
    <div class="col-md-4" style="position: sticky; top: 15px; align-self: flex-start;">
        <!-- Card Ringkasan Keseimbangan (Balance Checker) -->
        <div class="card p-3 mb-3 saldo-balance-card shadow-sm">
            <h6 class="font-weight-bold mb-2 pb-2 border-bottom saldo-card-title">
                <i class="fas fa-scale-balanced text-teal mr-1"></i> Keseimbangan Neraca Saldo Awal
            </h6>
            
            <div class="d-flex justify-content-between text-xs py-1 border-bottom">
                <span class="text-muted">Total Aktiva (Debet):</span>
                <strong class="text-teal" id="sum-total-debit">Rp <?= number_format($totalDebit, 2, ',', '.') ?></strong>
            </div>
            <div class="d-flex justify-content-between text-xs py-1 border-bottom">
                <span class="text-muted">Total Pasiva (Kredit):</span>
                <strong class="saldo-credit-value" id="sum-total-credit">Rp <?= number_format($totalCredit, 2, ',', '.') ?></strong>
            </div>
            <div class="d-flex justify-content-between text-xs py-2">
                <span class="text-muted">Status Keseimbangan:</span>
                <span id="balance-status-badge">
                    <?php if (abs($totalDebit - $totalCredit) < 0.01): ?>
                        <span class="badge badge-success font-weight-bold"><i class="fas fa-check mr-1"></i>SEIMBANG (BALANCE)</span>
                    <?php else: ?>
                        <span class="badge badge-warning font-weight-bold"><i class="fas fa-magic mr-1"></i>Auto-Balance Aktif</span>
                    <?php endif; ?>
                </span>
            </div>

            <div class="alert alert-success alert-excel text-xs mt-2 mb-0 saldo-autobalance-alert">
                <i class="fas fa-check-circle mr-1"></i> <strong>Smart Auto-Balance:</strong> Jika Anda belum mengisi modal, sistem secara cerdas menyeimbangkan selisih aset ke akun <strong>Modal Awal Disetor</strong> secara otomatis.
            </div>
        </div>

        <!-- Card Riwayat Jurnal Saldo Awal -->
        <div class="card p-3 saldo-history-card shadow-sm">
            <h6 class="font-weight-bold mb-2 pb-2 border-bottom saldo-card-title">
                <i class="fas fa-history text-teal mr-1"></i> Riwayat Jurnal Saldo Awal
            </h6>
            <div style="max-height: 300px; overflow-y: auto;">
                <?php if (!empty($openingJournals)): ?>
                    <ul class="list-unstyled mb-0" style="font-size: 11.5px;">
                        <?php foreach ($openingJournals as $oj): ?>
                            <li class="mb-2 pb-2 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <strong class="text-teal font-monospace"><?= esc($oj->journal_no) ?></strong>
                                    <span class="text-muted"><?= date('d/m/Y', strtotime($oj->entry_date)) ?></span>
                                </div>
                                <div class="saldo-history-desc mt-1"><?= esc($oj->description) ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted text-xs text-center my-3">Belum ada riwayat pembukuan saldo awal sebelumnya.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    function clearAllInputs() {
        if (confirm('Apakah Anda ingin mengosongkan seluruh kolom input form ini menjadi 0?')) {
            $('.input-asset-calc, .input-liability-calc, .input-equity-calc').val(0);
            recalculateOpeningTotals();
        }
    }

    function recalculateOpeningTotals() {
        let totalAsset = 0;
        let totalLiaEq = 0;

        $('.input-asset-calc').each(function() {
            totalAsset += parseFloat($(this).val()) || 0;
        });

        $('.input-liability-calc, .input-equity-calc').each(function() {
            totalLiaEq += parseFloat($(this).val()) || 0;
        });

        $('#sum-total-debit').text('Rp ' + totalAsset.toLocaleString('id-ID', {minimumFractionDigits: 2}));
        $('#sum-total-credit').text('Rp ' + totalLiaEq.toLocaleString('id-ID', {minimumFractionDigits: 2}));

        if (Math.abs(totalAsset - totalLiaEq) < 0.01) {
            $('#balance-status-badge').html('<span class="badge badge-success font-weight-bold"><i class="fas fa-check mr-1"></i>SEIMBANG (BALANCE)</span>');
        } else {
            $('#balance-status-badge').html('<span class="badge badge-warning font-weight-bold"><i class="fas fa-magic mr-1"></i>Auto-Balance Aktif</span>');
        }
    }

    $(document).ready(function() {
        // Auto-select nominal saat fokus agar mudah diedit / ditimpa
        $('.input-asset-calc, .input-liability-calc, .input-equity-calc').on('focus', function() {
            $(this).select();
        });

        // Anti double submission
        $('#form-saldo-awal').on('submit', function() {
            var btn = $(this).find('button[type="submit"]');
            if (btn.length && !btn.prop('disabled')) {
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan Saldo Awal...');
            }
        });
    });
</script>

<style>
/* ========================================================================== */
/* ACCOUNTING SUITE MODERN SCROLLABLE TABS & DESIGN TOKENS                    */
/* ========================================================================== */
.accounting-tabs-scroll-wrapper {
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
}
.accounting-tabs-scroll-wrapper::-webkit-scrollbar {
    height: 4px;
}
.accounting-tabs-scroll-wrapper::-webkit-scrollbar-thumb {
    background-color: #20c997;
    border-radius: 4px;
}
.nav-tabs-modern {
    border-bottom: 2px solid #e9ecef;
    min-width: 100%;
}
.nav-tabs-modern .nav-link {
    color: #495057;
    border: none;
    border-bottom: 3px solid transparent;
    transition: all 0.2s ease-in-out;
    white-space: nowrap;
}
.nav-tabs-modern .nav-link:hover {
    color: #00796b;
    border-bottom: 3px solid #b2dfdb;
    background-color: rgba(254, 243, 199, 0.28);
}
body:not(.dark-mode) .nav-tabs-modern .nav-link.active {
    color: #0f766e !important;
    border-bottom: 3px solid #0d9488 !important;
    background-color: rgba(255, 254, 251, 0.45) !important;
}

/* ========================================================================== */
/* TABLE CLEAN GRID (BEE HONEY GLASS)                                        */
/* ========================================================================== */
.table-clean-grid {
    border-collapse: collapse !important;
    border: 1px solid rgba(212, 168, 67, 0.30) !important;
}
.table-clean-grid th,
.table-clean-grid td {
    border: 1px solid rgba(212, 168, 67, 0.25) !important;
    vertical-align: middle;
}
.table-clean-grid thead th {
    background: linear-gradient(135deg, rgba(254, 243, 199, 0.52), rgba(204, 251, 241, 0.42)) !important;
    color: #1f2937 !important;
    border-bottom: 2px solid rgba(212, 168, 67, 0.35) !important;
}
.saldo-cat-badge {
    background-color: rgba(254, 243, 199, 0.45);
    border: 1px solid rgba(212, 168, 67, 0.35);
    color: #1f2937;
}
body:not(.dark-mode) .saldo-awal-main-card .form-control,
body:not(.dark-mode) .saldo-awal-main-card .input-group-text {
    background-color: rgba(255, 254, 251, 0.38) !important;
    border-color: rgba(13, 148, 136, 0.25) !important;
}

/* ========================================================================== */
/* DARK MODE TOKENS (dokumentasi_dark_mode.md)                                */
/* ========================================================================== */
body.dark-mode .nav-tabs-modern,
.dark-mode .nav-tabs-modern {
    border-bottom: 2px solid #374151 !important;
}
body.dark-mode .nav-tabs-modern .nav-link,
.dark-mode .nav-tabs-modern .nav-link {
    color: #9ca3af !important;
}
body.dark-mode .nav-tabs-modern .nav-link:hover,
.dark-mode .nav-tabs-modern .nav-link:hover {
    color: #34d399 !important;
    border-bottom: 3px solid #34d399 !important;
    background-color: #262b32 !important;
}
body.dark-mode .nav-tabs-modern .nav-link.active,
.dark-mode .nav-tabs-modern .nav-link.active {
    color: #34d399 !important;
    border-bottom: 3px solid #20c997 !important;
    background-color: #1f2328 !important;
}
body.dark-mode .card,
.dark-mode .card {
    background-color: #1f2328 !important;
    border-color: #374151 !important;
    color: #f0f6fc !important;
}
body.dark-mode .card-header,
body.dark-mode .card-footer,
.dark-mode .card-header,
.dark-mode .card-footer {
    background-color: #181b1f !important;
    border-color: #374151 !important;
    color: #f0f6fc !important;
}
body.dark-mode .table-clean-grid,
.dark-mode .table-clean-grid {
    border: 1px solid #374151 !important;
}
body.dark-mode .table-clean-grid th,
body.dark-mode .table-clean-grid td,
.dark-mode .table-clean-grid th,
.dark-mode .table-clean-grid td {
    border: 1px solid #374151 !important;
}
body.dark-mode .table-clean-grid thead th,
.dark-mode .table-clean-grid thead th {
    background-color: #181b1f !important;
    color: #f0f6fc !important;
    border-bottom: 2px solid #374151 !important;
}
body.dark-mode .table-clean-grid tbody tr:hover,
.dark-mode .table-clean-grid tbody tr:hover {
    background-color: #262b32 !important;
}
body.dark-mode .form-control,
.dark-mode .form-control {
    background-color: #181b1f !important;
    border-color: #374151 !important;
    color: #f0f6fc !important;
}
body.dark-mode .input-group-text,
.dark-mode .input-group-text {
    background-color: #181b1f !important;
    border-color: #374151 !important;
    color: #9ca3af !important;
}
body.dark-mode .saldo-cat-badge,
.dark-mode .saldo-cat-badge {
    background-color: #181b1f !important;
    border: 1px solid #374151 !important;
    color: #9ca3af !important;
}
body.dark-mode .saldo-card-title,
.dark-mode .saldo-card-title {
    color: #f0f6fc !important;
}
body.dark-mode .saldo-credit-value,
.dark-mode .saldo-credit-value {
    color: #f0f6fc !important;
}
body.dark-mode .saldo-history-desc,
.dark-mode .saldo-history-desc {
    color: #e5e7eb !important;
}
body.dark-mode .saldo-autobalance-alert,
.dark-mode .saldo-autobalance-alert {
    background-color: rgba(40, 167, 69, 0.15) !important;
    border-color: #28a745 !important;
    color: #34d399 !important;
}
</style>
<?= $this->endSection() ?>
