<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<style>
/* CSS Variabel Akuntansi Bee Honey Frosted Glass / Dark Glass */
:root {
    --acc-border: rgba(212, 168, 67, 0.25);
    --acc-card-bg: rgba(15, 23, 42, 0.55);
}

body:not(.dark-mode) .nav-tabs-modern .nav-link.active {
    background-color: rgba(255, 254, 251, 0.45) !important;
    color: #0f766e !important;
    border-bottom: 3px solid #0d9488 !important;
}

body.dark-mode .card {
    background-color: var(--acc-card-bg) !important;
    border-color: var(--acc-border) !important;
    color: #f0f6fc !important;
}

body.dark-mode .card-header {
    background-color: transparent !important;
    border-color: var(--acc-border) !important;
    color: #f0f6fc !important;
}

body.dark-mode .modal-content {
    background-color: rgba(15, 23, 42, 0.85) !important;
    color: #f0f6fc !important;
    border-color: var(--acc-border) !important;
}
</style>
<!-- Quick Switcher Tabs -->
<div class="mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
    <div class="accounting-tabs-scroll-wrapper">
        <ul class="nav nav-tabs-modern">
            <li class="nav-item">
                <a class="nav-link active font-weight-bold" href="<?= base_url('accounting/jurnal') ?>">
                    <i class="fas fa-file-lines mr-1"></i> 1. Jurnal Umum
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold" href="<?= base_url('accounting/buku-besar') ?>">
                    <i class="fas fa-book-journal-whills mr-1"></i> 2. Buku Mutasi Akun
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold" href="<?= base_url('accounting/laporan') ?>">
                    <i class="fas fa-chart-pie mr-1"></i> 3. Laporan Keuangan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold" href="<?= base_url('accounting/coa') ?>">
                    <i class="fas fa-book-bookmark mr-1"></i> 4. Bagan Akun (COA)
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold" href="<?= base_url('accounting/aturan-jurnal') ?>">
                    <i class="fas fa-sliders mr-1"></i> 5. Template &amp; Aturan Jurnal
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold" href="<?= base_url('accounting/saldo-awal') ?>">
                    <i class="fas fa-scale-balanced mr-1"></i> 6. Saldo Awal
                </a>
            </li>
        </ul>
    </div>
    <div class="d-flex align-items-center mt-2 mt-md-0" style="gap: 6px;">
        <button class="btn btn-outline-teal btn-sm font-weight-bold shadow-xs" type="button" data-toggle="collapse" data-target="#guideDoubleEntry" aria-expanded="true" aria-controls="guideDoubleEntry">
            <i class="fas fa-book-open-reader mr-1"></i> <span id="guideBtnText">Panduan Cara Baca Jurnal</span>
        </button>
        <button class="btn btn-teal btn-sm font-weight-bold shadow-xs" data-toggle="modal" data-target="#journalModal">
            <i class="fas fa-plus mr-1"></i> Input Jurnal Manual
        </button>
        <button type="button" class="btn btn-outline-teal btn-sm font-weight-bold shadow-xs" id="btnOpenAccountingDrawer" title="Pengaturan Modul Akuntansi & Jurnal">
            <i class="fas fa-sliders mr-1"></i> Pengaturan Modul
        </button>
    </div>
</div>

<!-- Interactive Collapsible Guide: Cara Membaca Jurnal Double-Entry -->
<div class="collapse show mb-3" id="guideDoubleEntry">
    <div class="card shadow-none bg-white text-dark" style="border: 1px solid #17a2b8; border-radius: 6px; overflow: hidden;">
        <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #e2e8f0;">
            <span class="font-weight-bold text-dark text-sm">
                <i class="fas fa-graduation-cap text-teal mr-1"></i> <strong>Panduan Cepat: Cara Membaca Jurnal Umum Double-Entry (Pembukuan Berpasangan)</strong>
            </span>
            <button type="button" class="close text-secondary" data-toggle="collapse" data-target="#guideDoubleEntry" aria-label="Tutup" style="font-size: 16px;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="card-body p-3">
            <div class="row">
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="p-2 rounded bg-light border h-100" style="font-size: 12px;">
                        <strong class="text-teal d-block mb-1"><i class="fas fa-pills mr-1"></i> 1. Penjualan Obat (Apotek / Kasir)</strong>
                        <div class="text-muted" style="line-height: 1.4;">
                            &bull; <strong>Debet (Masuk):</strong> Uang tunai masuk ke laci Kas Kasir Utama (1-101).<br>
                            &bull; <strong>Kredit (Keluar/Sumber):</strong> Sumber dana berasal dari omzet penjualan obat (4-102) dengan rincian nama obat, qty, dan subtotalnya.
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="p-2 rounded bg-light border h-100" style="font-size: 12px;">
                        <strong class="text-info d-block mb-1"><i class="fas fa-user-doctor mr-1"></i> 2. Layanan Dokter &amp; Poliklinik</strong>
                        <div class="text-muted" style="line-height: 1.4;">
                            &bull; <strong>Debet (Masuk):</strong> Pasien membayar biaya konsultasi/tindakan ke Kasir (1-101).<br>
                            &bull; <strong>Kredit (Keluar/Sumber):</strong> Dialokasikan sebagai Pendapatan Poliklinik (4-101) disertai nama dokter pemeriksa &amp; jenis tindakan medis.
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-2 rounded bg-light border h-100" style="font-size: 12px;">
                        <strong class="text-primary d-block mb-1"><i class="fas fa-scale-balanced mr-1"></i> 3. Prinsip Keseimbangan (Balance)</strong>
                        <div class="text-muted" style="line-height: 1.4;">
                            &bull; <strong>Total Debet = Total Kredit:</strong> Setiap transaksi harus selalu seimbang 100%.<br>
                            &bull; <strong>Koreksi Data:</strong> Jurnal otomatis transaksi terkunci demi keamanan stok &amp; audit. Jika ada koreksi, gunakan <em>+ Input Jurnal Manual</em> atau void kasir.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Panel Modul & Periode Tanggal -->
<div class="card p-3 mb-3 bg-white shadow-none" style="border: 1px solid #b8b8b8; border-radius: 8px;">
    <!-- Scope Selector Tabs (Klinik vs Distributor vs Konsolidasian) -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 pb-2 border-bottom">
        <div class="d-flex align-items-center mb-2 mb-md-0">
            <span class="text-xs font-weight-bold text-muted text-uppercase mr-2">Cakupan Transaksi:</span>
            <?php $activeScope = $initialScope ?? 'clinic_only'; ?>
            <div class="btn-group btn-group-toggle shadow-xs" data-toggle="buttons">
                <label class="btn btn-outline-teal btn-xs font-weight-bold <?= $activeScope === 'clinic_only' ? 'active' : '' ?>" id="lbl-scope-clinic" title="Hanya Transaksi Klinik, Farmasi Retail, &amp; Resto">
                    <input type="radio" name="scope_filter" id="scope_clinic" value="clinic_only" <?= $activeScope === 'clinic_only' ? 'checked' : '' ?>>
                    <i class="fas fa-hospital mr-1"></i> Klinik &amp; Retail (Default)
                </label>
                <label class="btn btn-outline-indigo btn-xs font-weight-bold <?= $activeScope === 'distributor_only' ? 'active' : '' ?>" id="lbl-scope-dist" title="Hanya Transaksi Unit Distributor &amp; Grosir" style="color:#4f46e5; border-color:#c7d2fe;">
                    <input type="radio" name="scope_filter" id="scope_dist" value="distributor_only" <?= $activeScope === 'distributor_only' ? 'checked' : '' ?>>
                    <i class="fas fa-truck-fast mr-1"></i> Unit Distributor
                </label>
                <label class="btn btn-outline-dark btn-xs font-weight-bold <?= $activeScope === 'all' ? 'active' : '' ?>" id="lbl-scope-all" title="Konsolidasi Seluruh Transaksi Klinik + Distributor">
                    <input type="radio" name="scope_filter" id="scope_all" value="all" <?= $activeScope === 'all' ? 'checked' : '' ?>>
                    <i class="fas fa-layer-group mr-1"></i> 📊 Gabungkan Semua (Konsolidasi)
                </label>
            </div>
        </div>
        <div class="text-xs text-muted">
            <i class="fas fa-info-circle text-teal mr-1"></i> Transaksi distributor otomatis dipisahkan secara default.
        </div>
    </div>

    <div class="row align-items-end">
        <div class="col-md-4 form-group mb-2 mb-md-0">
            <label class="text-xs font-weight-bold text-dark mb-1"><i class="fas fa-layer-group text-teal mr-1"></i> Filter Berdasarkan Modul Sumber:</label>
            <select id="filter_source_module" class="form-control form-control-sm font-weight-bold">
                <option value="">-- Semua Modul Sumber Transaksi --</option>
                <?php if (!empty($modules)): ?>
                    <?php foreach ($modules as $m): ?>
                        <option value="<?= esc($m->source_module) ?>"><?= esc($m->source_module) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="col-md-3 form-group mb-2 mb-md-0">
            <label class="text-xs font-weight-bold text-dark mb-1"><i class="fas fa-calendar-day text-teal mr-1"></i> Dari Tanggal:</label>
            <input type="date" id="filter_start_date" class="form-control form-control-sm font-weight-bold">
        </div>
        <div class="col-md-3 form-group mb-2 mb-md-0">
            <label class="text-xs font-weight-bold text-dark mb-1"><i class="fas fa-calendar-check text-teal mr-1"></i> Sampai Tanggal:</label>
            <input type="date" id="filter_end_date" class="form-control form-control-sm font-weight-bold">
        </div>
        <div class="col-md-2 form-group mb-2 mb-md-0">
            <button type="button" id="btnFilterJurnal" class="btn btn-teal btn-sm btn-block font-weight-bold">
                <i class="fas fa-filter mr-1"></i> Terapkan
            </button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-teal shadow-none bg-white" style="border: 1px solid #b8b8b8;">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
                <div class="d-flex align-items-center">
                    <h6 class="card-title font-weight-bold text-dark mb-0 mr-3">
                        <i class="fas fa-file-lines text-teal mr-1"></i> Buku Jurnal Umum Konsolidasian &amp; Penyesuaian
                    </h6>
                    <span class="text-muted text-xs d-none d-md-inline">Pencatatan double-entry otomatis</span>
                </div>
                <div class="card-tools d-flex align-items-center">
                    <button type="button" id="btnExportExcel" class="btn btn-outline-success btn-xs font-weight-bold px-2 py-1 mr-2 shadow-sm" title="Ekspor ke Excel (.xls)">
                        <i class="fas fa-file-excel mr-1 text-success"></i> Ekspor Excel
                    </button>
                    <button type="button" id="btnExportPdf" class="btn btn-outline-danger btn-xs font-weight-bold px-2 py-1 shadow-sm" title="Cetak / Simpan PDF (A4 Landscape)">
                        <i class="fas fa-file-pdf mr-1 text-danger"></i> Ekspor PDF
                    </button>
                </div>
            </div>
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table id="table-jurnal" class="table table-bordered datatable-serverside w-100" style="font-size: 13px;">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 120px;" class="text-center"><i class="far fa-calendar-alt text-teal mr-1"></i>Tanggal &amp; Waktu</th>
                                <th style="width: 160px;">No Jurnal &amp; Modul</th>
                                <th>Keterangan / Uraian Transaksi</th>
                                <th style="width: 270px;">Rekening Akun (COA) &amp; Rincian</th>
                                <th style="width: 140px;" class="text-right text-success"><i class="fas fa-arrow-circle-down mr-1"></i>Debet (Masuk)</th>
                                <th style="width: 140px;" class="text-right text-danger"><i class="fas fa-arrow-circle-up mr-1"></i>Kredit (Keluar)</th>
                                <th style="width: 130px;" class="text-right bg-light text-teal font-weight-bold">Sisa Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Baris tabel diisi secara instan oleh DataTables Server-Side Processing -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Journal -->
<div class="modal fade" id="journalModal" tabindex="-1" role="dialog" aria-labelledby="journalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border: 1px solid #b8b8b8;">
            <div class="modal-header bg-white border-bottom">
                <h5 class="modal-title font-weight-bold text-dark" id="journalModalLabel"><i class="fas fa-plus mr-1 text-teal"></i> Input Jurnal Manual / Penyesuaian</h5>
                <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('accounting/jurnal') ?>" method="post" id="form-add-jurnal">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="text-xs font-weight-bold">Tanggal Pembukuan <span class="text-danger">*</span></label>
                            <input type="date" name="entry_date" class="form-control form-control-sm font-weight-bold" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="text-xs font-weight-bold">Keterangan / Uraian Transaksi <span class="text-danger">*</span></label>
                            <input type="text" name="description" class="form-control form-control-sm" placeholder="Contoh: Pembayaran beban listrik, koreksi saldo kas, penyusutan aset" required>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <!-- DEBIT SIDE -->
                        <div class="col-md-6 border-right">
                            <h6 class="font-weight-bold text-success border-bottom pb-2 mb-2" style="font-size: 13px;"><i class="fas fa-plus-circle mr-1"></i> SISI DEBET (PENAMBAHAN BIAYA / ASET)</h6>
                            <div class="form-group mb-2">
                                <label class="text-xs">Pilih Rekening Akun (Debet)</label>
                                <select name="debit_items[0][account_id]" class="form-control form-control-sm" required>
                                    <option value="">-- Pilih Akun Debet --</option>
                                    <?php foreach ($accounts as $acc): ?>
                                        <option value="<?= $acc->id ?>"><?= esc($acc->code) ?> - <?= esc($acc->name) ?> (Rp <?= number_format($acc->balance, 0, ',', '.') ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group mb-2">
                                <label class="text-xs">Nominal Debet (Rp)</label>
                                <input type="number" step="any" name="debit_items[0][amount]" class="form-control form-control-sm font-weight-bold" placeholder="100000" required min="1">
                            </div>
                        </div>

                        <!-- CREDIT SIDE -->
                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-danger border-bottom pb-2 mb-2" style="font-size: 13px;"><i class="fas fa-minus-circle mr-1"></i> SISI KREDIT (PENGELUARAN KAS / BANK)</h6>
                            <div class="form-group mb-2">
                                <label class="text-xs">Pilih Rekening Akun (Kredit)</label>
                                <select name="credit_items[0][account_id]" class="form-control form-control-sm" required>
                                    <option value="">-- Pilih Akun Kredit --</option>
                                    <?php foreach ($accounts as $acc): ?>
                                        <option value="<?= $acc->id ?>"><?= esc($acc->code) ?> - <?= esc($acc->name) ?> (Rp <?= number_format($acc->balance, 0, ',', '.') ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group mb-2">
                                <label class="text-xs">Nominal Kredit (Rp)</label>
                                <input type="number" step="any" name="credit_items[0][amount]" class="form-control form-control-sm font-weight-bold" placeholder="100000" required min="1">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-sm font-weight-bold" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal btn-sm font-weight-bold"><i class="fas fa-check-double mr-1"></i> Posting Jurnal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Journal Manual -->
<div class="modal fade" id="editJournalModal" tabindex="-1" role="dialog" aria-labelledby="editJournalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border: 1px solid #b8b8b8;">
            <div class="modal-header bg-white border-bottom py-2">
                <h5 class="modal-title font-weight-bold text-dark" id="editJournalModalLabel"><i class="fas fa-pen-to-square mr-1 text-info"></i> Edit / Koreksi Jurnal Penyesuaian</h5>
                <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('accounting/update-jurnal') ?>" method="post" id="form-edit-jurnal">
                <?= csrf_field() ?>
                <input type="hidden" name="journal_id" id="edit_journal_id">
                <div class="modal-body p-3">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="text-xs font-weight-bold">Nomor Jurnal</label>
                            <input type="text" id="edit_journal_no" class="form-control form-control-sm font-monospace font-weight-bold bg-light" readonly>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="text-xs font-weight-bold">Tanggal Pembukuan <span class="text-danger">*</span></label>
                            <input type="date" name="entry_date" id="edit_entry_date" class="form-control form-control-sm font-weight-bold" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="text-xs font-weight-bold">Uraian / Keterangan <span class="text-danger">*</span></label>
                            <input type="text" name="description" id="edit_description" class="form-control form-control-sm" required>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <!-- DEBIT SIDE -->
                        <div class="col-md-6 border-right">
                            <h6 class="font-weight-bold text-success border-bottom pb-2 mb-2" style="font-size: 13px;"><i class="fas fa-plus-circle mr-1"></i> SISI DEBET (DEBIT)</h6>
                            <div class="form-group mb-2">
                                <label class="text-xs">Pilih Rekening Akun Debet</label>
                                <select name="debit_items[0][account_id]" id="edit_debit_account_id" class="form-control form-control-sm" required>
                                    <option value="">-- Pilih Akun Debet --</option>
                                    <?php foreach ($accounts as $acc): ?>
                                        <option value="<?= $acc->id ?>"><?= esc($acc->code) ?> - <?= esc($acc->name) ?> (Rp <?= number_format($acc->balance, 0, ',', '.') ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group mb-2">
                                <label class="text-xs">Nominal Debet (Rp)</label>
                                <input type="number" step="any" name="debit_items[0][amount]" id="edit_debit_amount" class="form-control form-control-sm font-weight-bold" required min="1">
                            </div>
                        </div>

                        <!-- CREDIT SIDE -->
                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-danger border-bottom pb-2 mb-2" style="font-size: 13px;"><i class="fas fa-minus-circle mr-1"></i> SISI KREDIT (CREDIT)</h6>
                            <div class="form-group mb-2">
                                <label class="text-xs">Pilih Rekening Akun Kredit</label>
                                <select name="credit_items[0][account_id]" id="edit_credit_account_id" class="form-control form-control-sm" required>
                                    <option value="">-- Pilih Akun Kredit --</option>
                                    <?php foreach ($accounts as $acc): ?>
                                        <option value="<?= $acc->id ?>"><?= esc($acc->code) ?> - <?= esc($acc->name) ?> (Rp <?= number_format($acc->balance, 0, ',', '.') ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group mb-2">
                                <label class="text-xs">Nominal Kredit (Rp)</label>
                                <input type="number" step="any" name="credit_items[0][amount]" id="edit_credit_amount" class="form-control form-control-sm font-weight-bold" required min="1">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-sm font-weight-bold" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal btn-sm font-weight-bold"><i class="fas fa-save mr-1"></i> Simpan Perubahan Jurnal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    var tableJurnal;
    $(document).ready(function() {
        tableJurnal = $('#table-jurnal').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '<?= base_url('accounting/jurnal') ?>',
                type: 'GET',
                data: function(d) {
                    d.scope         = $('input[name="scope_filter"]:checked').val() || 'clinic_only';
                    d.source_module = $('#filter_source_module').val();
                    d.start_date    = $('#filter_start_date').val();
                    d.end_date      = $('#filter_end_date').val();
                }
            },
            order: [[0, 'desc']],
            columnDefs: [
                { targets: [0, 1], className: 'text-center' },
                { targets: [3, 4, 5, 6], orderable: false }
            ],
            language: window.dtIndonesianLanguage,
            pageLength: 15
        });

        $('input[name="scope_filter"]').on('change', function() {
            tableJurnal.ajax.reload();
        });

        $('#btnFilterJurnal').click(function() {
            tableJurnal.ajax.reload();
        });

        $('#filter_source_module').change(function() {
            tableJurnal.ajax.reload();
        });

        // Safe column adjustment on resize
        var resizeTimer;
        $(window).on('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                if (tableJurnal) tableJurnal.columns.adjust();
            }, 200);
        });

        // Anti-double submission for forms
        $('#form-add-jurnal, #form-edit-jurnal').on('submit', function() {
            var btn = $(this).find('button[type="submit"]');
            if (btn.length && !btn.prop('disabled')) {
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
            }
        });

        function getExportParams() {
            var params = new URLSearchParams();
            var scope = $('input[name="scope_filter"]:checked').val() || 'clinic_only';
            var mod = $('#filter_source_module').val();
            var start = $('#filter_start_date').val();
            var end = $('#filter_end_date').val();
            if (scope) params.append('scope', scope);
            if (mod) params.append('source_module', mod);
            if (start) params.append('start_date', start);
            if (end) params.append('end_date', end);
            return params.toString();
        }

        $('#btnExportExcel').click(function() {
            var q = getExportParams();
            window.location.href = '<?= base_url('accounting/jurnal/export-excel') ?>' + (q ? '?' + q : '');
        });

        $('#btnExportPdf').click(function() {
            var q = getExportParams();
            window.open('<?= base_url('accounting/jurnal/export-pdf') ?>' + (q ? '?' + q : ''), '_blank');
        });
    });

    function editJurnal(id) {
        $.getJSON('<?= base_url('accounting/jurnal-json') ?>/' + id, function(res) {
            if (res.status === 'success') {
                var j = res.journal;
                var details = res.details;

                $('#edit_journal_id').val(j.id);
                $('#edit_journal_no').val(j.journal_no);
                $('#edit_entry_date').val(j.entry_date);
                $('#edit_description').val(j.description);

                var debFound = false;
                var crdFound = false;

                $.each(details, function(i, d) {
                    if (parseFloat(d.debit) > 0 && !debFound) {
                        $('#edit_debit_account_id').val(d.account_id);
                        $('#edit_debit_amount').val(parseFloat(d.debit));
                        debFound = true;
                    } else if (parseFloat(d.credit) > 0 && !crdFound) {
                        $('#edit_credit_account_id').val(d.account_id);
                        $('#edit_credit_amount').val(parseFloat(d.credit));
                        crdFound = true;
                    }
                });

                $('#editJournalModal').modal('show');
            } else {
                alert(res.message || 'Gagal memuat data jurnal.');
            }
        });
    }
</script>
<?= view('partials/module_left_drawer', [
    'drawerId'        => 'accountingSettingsDrawer',
    'drawerTitle'     => 'Pengaturan Akuntansi & Jurnal',
    'drawerSubtitle'  => 'Jurnal otomatis, kunci tutup buku & periode akuntansi',
    'triggerSelector' => '#btnOpenAccountingDrawer',
    'quickLinks'      => [
        ['label' => 'Bagan Akun (COA)', 'url' => 'accounting/coa', 'icon' => 'fa-book-bookmark'],
        ['label' => 'Aturan Jurnal', 'url' => 'accounting/aturan-jurnal', 'icon' => 'fa-sliders'],
        ['label' => 'Setup Saldo Awal', 'url' => 'accounting/saldo-awal', 'icon' => 'fa-scale-balanced'],
        ['label' => '5 Laporan Keuangan', 'url' => 'accounting/laporan', 'icon' => 'fa-chart-pie'],
    ],
    'fields' => [
        [
            'key'     => 'accounting_auto_journal',
            'label'   => 'Posting Jurnal Otomatis (JournalEngine)',
            'type'    => 'select',
            'default' => 'true',
            'options' => [
                'true'  => 'Aktif (Semua transaksi otomatis dijurnal)',
                'false' => 'Non-Aktif (Posting manual)',
            ],
        ],
        [
            'key'     => 'accounting_lock_date',
            'label'   => 'Tanggal Kunci Tutup Buku (Period Lock)',
            'type'    => 'date',
            'default' => '',
            'help'    => 'Kosongkan jika tidak dikunci. Mencegah perubahan jurnal sebelum tanggal ini.',
        ],
        [
            'key'     => 'accounting_fiscal_year_start',
            'label'   => 'Bulan Awal Tahun Buku',
            'type'    => 'select',
            'default' => '01',
            'options' => [
                '01' => 'Januari (Kalender Penuh)',
                '04' => 'April',
                '07' => 'Juli',
                '10' => 'Oktober',
            ],
        ],
    ],
]) ?>
<?= $this->endSection() ?>

