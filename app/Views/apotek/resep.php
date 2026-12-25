<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>

<style>
    /* ========================================================================= */
    /* APOTEK RESEP: BEE HONEY FROSTED GLASS & DARK GLASS THEME                  */
    /* ========================================================================= */

    /* Nav Pills (#resepTabs) */
    #resepTabs {
        border-radius: 12px !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
    }
    body:not(.dark-mode) #resepTabs {
        background: linear-gradient(135deg, rgba(255, 254, 251, 0.45), rgba(254, 243, 199, 0.32)) !important;
        border: 1px solid rgba(255, 255, 255, 0.65) !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
    }
    body.dark-mode #resepTabs,
    .dark-mode #resepTabs {
        background: rgba(15, 23, 42, 0.55) !important;
        border: 1px solid rgba(212, 168, 67, 0.25) !important;
    }
    body:not(.dark-mode) #resepTabs .nav-link {
        color: #1f2937;
        border-radius: 8px;
    }
    body.dark-mode #resepTabs .nav-link,
    .dark-mode #resepTabs .nav-link {
        color: #cbd5e1;
        border-radius: 8px;
    }
    body:not(.dark-mode) #resepTabs .nav-link.active,
    body.dark-mode #resepTabs .nav-link.active,
    .dark-mode #resepTabs .nav-link.active {
        background: linear-gradient(135deg, #0d9488, #0f766e) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25);
    }

    /* Prescription Queue Items */
    body:not(.dark-mode) .presc-item {
        background-color: rgba(255, 254, 251, 0.22) !important;
        border-color: rgba(212, 168, 67, 0.25) !important;
        color: #1f2937;
        transition: background-color 0.18s ease;
    }
    body:not(.dark-mode) .presc-item:hover {
        background-color: rgba(254, 243, 199, 0.35) !important;
    }
    body:not(.dark-mode) .presc-item.active {
        background-color: rgba(13, 148, 136, 0.12) !important;
        border-left: 4px solid #0d9488 !important;
    }

    body.dark-mode .presc-item,
    .dark-mode .presc-item {
        background-color: rgba(15, 23, 42, 0.45) !important;
        border-color: rgba(255, 255, 255, 0.10) !important;
        color: #f3f4f6 !important;
    }
    body.dark-mode .presc-item:hover,
    .dark-mode .presc-item:hover,
    body.dark-mode .presc-item.active,
    .dark-mode .presc-item.active {
        background-color: rgba(13, 148, 136, 0.18) !important;
    }
    body.dark-mode .presc-item .text-secondary,
    .dark-mode .presc-item .text-secondary {
        color: #9ca3af !important;
    }
    body.dark-mode .presc-item strong,
    .dark-mode .presc-item strong {
        color: #f3f4f6 !important;
    }

    /* Workspace & Info Box */
    body:not(.dark-mode) #workspace-card > .card-body,
    body:not(.dark-mode) #workspace-placeholder > .card-body {
        background-color: transparent !important;
    }
    body.dark-mode #workspace-card,
    .dark-mode #workspace-card,
    body.dark-mode #workspace-placeholder,
    .dark-mode #workspace-placeholder {
        background-color: rgba(15, 23, 42, 0.55) !important;
        border: 1px solid rgba(212, 168, 67, 0.25) !important;
        color: #f3f4f6 !important;
    }
    body:not(.dark-mode) .resep-info-box {
        background-color: rgba(255, 254, 251, 0.28) !important;
        border: 1px solid rgba(212, 168, 67, 0.30) !important;
        color: #1f2937 !important;
    }
    body.dark-mode .resep-info-box,
    .dark-mode .resep-info-box {
        background-color: rgba(30, 41, 59, 0.55) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        color: #f3f4f6 !important;
    }

    /* Dynamic Medicine Cards */
    body:not(.dark-mode) #workspace-card .med-dispense-card {
        background: rgba(255, 254, 251, 0.22) !important;
        backdrop-filter: blur(4px) !important;
        -webkit-backdrop-filter: blur(4px) !important;
        border: 1px solid rgba(212, 168, 67, 0.35) !important;
        border-radius: 12px !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04) !important;
    }
    body:not(.dark-mode) .med-dispense-card > .card-body {
        background-color: transparent !important;
    }
    body:not(.dark-mode) .med-dispense-card .form-control,
    body:not(.dark-mode) .med-dispense-card .input-group-text {
        background-color: rgba(255, 254, 251, 0.35) !important;
        border-color: rgba(13, 148, 136, 0.25) !important;
        color: #1f2937 !important;
    }
    body:not(.dark-mode) .med-dispense-card .form-control:focus {
        background-color: rgba(255, 255, 255, 0.65) !important;
        border-color: #0d9488 !important;
    }

    body.dark-mode .med-dispense-card,
    .dark-mode .med-dispense-card {
        background-color: rgba(15, 23, 42, 0.50) !important;
        border: 1px solid rgba(212, 168, 67, 0.25) !important;
        border-radius: 12px !important;
    }
    body.dark-mode .med-dispense-card > .card-body,
    .dark-mode .med-dispense-card > .card-body {
        background-color: transparent !important;
    }
    body.dark-mode .med-dispense-card label,
    .dark-mode .med-dispense-card label {
        color: #d1d5db !important;
    }
    body.dark-mode .med-dispense-card .form-control,
    .dark-mode .med-dispense-card .form-control,
    body.dark-mode .input-group-text,
    .dark-mode .input-group-text {
        background-color: rgba(30, 41, 59, 0.65) !important;
        border-color: rgba(255, 255, 255, 0.14) !important;
        color: #f3f4f6 !important;
    }

    /* Card header and footer */
    body:not(.dark-mode) .card-header.card-header-clean,
    body:not(.dark-mode) .card-footer.card-footer-clean,
    body:not(.dark-mode) #workspace-card .card-footer.card-footer-clean {
        background-color: transparent !important;
        border-color: rgba(212, 168, 67, 0.28) !important;
        color: #1f2937 !important;
    }
    body.dark-mode .card-header-clean,
    body.dark-mode .card-footer-clean,
    .dark-mode .card-header-clean,
    .dark-mode .card-footer-clean {
        background-color: rgba(15, 23, 42, 0.45) !important;
        border-color: rgba(255, 255, 255, 0.10) !important;
        color: #f3f4f6 !important;
    }
    body.dark-mode .text-adaptive-dark,
    .dark-mode .text-adaptive-dark {
        color: #f3f4f6 !important;
    }
    body:not(.dark-mode) .text-adaptive-dark {
        color: #1f2937 !important;
    }

    /* Modal Styling */
    body.dark-mode #modalDetailResep .modal-content,
    .dark-mode #modalDetailResep .modal-content,
    body.dark-mode #modalDetailResep .modal-header,
    .dark-mode #modalDetailResep .modal-header,
    body.dark-mode #modalDetailResep .modal-footer,
    .dark-mode #modalDetailResep .modal-footer,
    body.dark-mode #modalDetailResep .modal-body,
    .dark-mode #modalDetailResep .modal-body {
        background-color: rgba(15, 23, 42, 0.85) !important;
        border-color: rgba(212, 168, 67, 0.25) !important;
        color: #f3f4f6 !important;
    }
    body.dark-mode #modalDetailResep .close,
    .dark-mode #modalDetailResep .close {
        color: #f3f4f6 !important;
    }

    /* Compact Pharmacy Cockpit: Sub-Tabs, Pending Cards & Dispensing Table */
    #queueSubTabs .nav-link {
        font-size: 11.5px;
        padding: 5px 8px;
        border-radius: 7px;
        color: #475569;
        transition: all 0.16s ease;
    }
    body.dark-mode #queueSubTabs .nav-link,
    .dark-mode #queueSubTabs .nav-link {
        color: #cbd5e1;
    }
    #queueSubTabs .nav-link.active {
        background: linear-gradient(135deg, #0d9488, #0f766e) !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(13, 148, 136, 0.22);
    }

    body:not(.dark-mode) .pending-presc-item {
        background-color: rgba(255, 254, 251, 0.22) !important;
        border-color: rgba(212, 168, 67, 0.25) !important;
        border-left: 3px solid #f59e0b !important;
        color: #1f2937;
    }
    body.dark-mode .pending-presc-item,
    .dark-mode .pending-presc-item {
        background-color: rgba(15, 23, 42, 0.45) !important;
        border-color: rgba(255, 255, 255, 0.10) !important;
        border-left: 3px solid #f59e0b !important;
        color: #f3f4f6 !important;
    }

    body:not(.dark-mode) #workspace-card .table-dispense-cockpit thead th {
        background: linear-gradient(135deg, rgba(254, 243, 199, 0.52), rgba(204, 251, 241, 0.42)) !important;
        border-color: rgba(212, 168, 67, 0.30) !important;
        color: #1f2937 !important;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 8px 10px;
    }
    body:not(.dark-mode) #workspace-card .table-dispense-cockpit tbody td {
        background-color: rgba(255, 254, 251, 0.24) !important;
        border-color: rgba(212, 168, 67, 0.25) !important;
        vertical-align: middle;
        padding: 8px 10px;
    }
    body:not(.dark-mode) #workspace-card .table-dispense-cockpit tbody tr.dispense-main-row:hover td {
        background-color: rgba(254, 243, 199, 0.35) !important;
    }
    body:not(.dark-mode) #workspace-card .table-dispense-cockpit tbody tr.fee-sub-row td,
    body:not(.dark-mode) #workspace-card .table-dispense-cockpit tbody tr.edit-presc-inline-box td {
        background-color: rgba(254, 243, 199, 0.28) !important;
    }

    body.dark-mode #workspace-card .table-dispense-cockpit thead th,
    .dark-mode #workspace-card .table-dispense-cockpit thead th {
        background: rgba(15, 23, 42, 0.72) !important;
        border-color: rgba(212, 168, 67, 0.25) !important;
        color: #f3f4f6 !important;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 8px 10px;
    }
    body.dark-mode #workspace-card .table-dispense-cockpit tbody td,
    .dark-mode #workspace-card .table-dispense-cockpit tbody td {
        background-color: rgba(15, 23, 42, 0.48) !important;
        border-color: rgba(212, 168, 67, 0.20) !important;
        color: #f3f4f6 !important;
        vertical-align: middle;
        padding: 8px 10px;
    }
    body.dark-mode #workspace-card .table-dispense-cockpit tbody tr.fee-sub-row td,
    .dark-mode #workspace-card .table-dispense-cockpit tbody tr.fee-sub-row td,
    body.dark-mode #workspace-card .table-dispense-cockpit tbody tr.edit-presc-inline-box td,
    .dark-mode #workspace-card .table-dispense-cockpit tbody tr.edit-presc-inline-box td {
        background-color: rgba(30, 41, 59, 0.62) !important;
    }

    body:not(.dark-mode) #workspace-card .form-control,
    body:not(.dark-mode) #workspace-card .input-group-text {
        background-color: rgba(255, 254, 251, 0.38) !important;
        border-color: rgba(13, 148, 136, 0.25) !important;
        color: #1f2937 !important;
    }
    body:not(.dark-mode) #workspace-card .form-control:focus {
        background-color: rgba(255, 255, 255, 0.70) !important;
        border-color: #0d9488 !important;
    }
    body.dark-mode #workspace-card .form-control,
    .dark-mode #workspace-card .form-control,
    body.dark-mode #workspace-card .input-group-text,
    .dark-mode #workspace-card .input-group-text {
        background-color: rgba(30, 41, 59, 0.65) !important;
        border-color: rgba(212, 168, 67, 0.24) !important;
        color: #f3f4f6 !important;
    }

    /* Revised-from-Doctor Banner & Return Modal (Bee Honey Glass) */
    body:not(.dark-mode) #revised-from-doctor-banner {
        background: rgba(13, 148, 136, 0.10) !important;
        border: 1px solid rgba(13, 148, 136, 0.32) !important;
        border-left: 4px solid #0d9488 !important;
        color: #134e4a !important;
        border-radius: 10px;
    }
    body.dark-mode #revised-from-doctor-banner,
    .dark-mode #revised-from-doctor-banner {
        background: rgba(13, 148, 136, 0.20) !important;
        border: 1px solid rgba(45, 212, 191, 0.35) !important;
        border-left: 4px solid #2dd4bf !important;
        color: #ccfbf1 !important;
        border-radius: 10px;
    }

    body:not(.dark-mode) #modalReturnToDoctor .modal-content {
        background: rgba(255, 254, 251, 0.86) !important;
        backdrop-filter: blur(18px) saturate(160%) !important;
        -webkit-backdrop-filter: blur(18px) saturate(160%) !important;
        border: 1px solid rgba(212, 168, 67, 0.40) !important;
        border-radius: 16px !important;
    }
    body.dark-mode #modalReturnToDoctor .modal-content,
    .dark-mode #modalReturnToDoctor .modal-content {
        background: rgba(15, 23, 42, 0.88) !important;
        backdrop-filter: blur(18px) saturate(160%) !important;
        -webkit-backdrop-filter: blur(18px) saturate(160%) !important;
        border: 1px solid rgba(212, 168, 67, 0.30) !important;
        border-radius: 16px !important;
        color: #f3f4f6 !important;
    }
    body:not(.dark-mode) #modalReturnToDoctor .rtn-info-pill {
        background: rgba(254, 243, 199, 0.38) !important;
        border: 1px solid rgba(212, 168, 67, 0.35) !important;
        border-radius: 10px;
    }
    body.dark-mode #modalReturnToDoctor .rtn-info-pill,
    .dark-mode #modalReturnToDoctor .rtn-info-pill {
        background: rgba(30, 41, 59, 0.60) !important;
        border: 1px solid rgba(212, 168, 67, 0.28) !important;
        border-radius: 10px;
        color: #f3f4f6 !important;
    }
</style>

<!-- Nav Tabs: Penyiapan Resep & Riwayat e-Resep Selesai -->
<ul class="nav nav-pills mb-2.5 py-1.5 px-2.5 rounded border align-items-center" id="resepTabs" role="tablist">
    <li class="nav-item mr-2">
        <a class="nav-link active font-weight-bold" id="tab-antrean-link" data-toggle="pill" href="#tab-antrean" role="tab" aria-controls="tab-antrean" aria-selected="true">
            <i class="fas fa-prescription-bottle-medical mr-1"></i> Penyiapan Resep
            <span class="badge badge-light text-teal ml-1 font-weight-bold" id="lbl-presc-count"><?= count($prescriptions) ?> Resep</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link font-weight-bold" id="tab-riwayat-link" data-toggle="pill" href="#tab-riwayat" role="tab" aria-controls="tab-riwayat" aria-selected="false">
            <i class="fas fa-history mr-1"></i> Riwayat Selesai
            <span class="badge badge-info ml-1 font-weight-normal" id="lbl-completed-count"><?= count($completedPrescriptions ?? []) ?></span>
        </a>
    </li>
    <li class="nav-item ml-auto">
        <a class="btn btn-outline-teal btn-xs font-weight-bold px-2.5 py-1" href="<?= base_url('apotek/penjualan') ?>" title="Buka Kasir Penjualan Obat Bebas / Walk-in Tanpa Resep Poli">
            <i class="fas fa-cart-shopping mr-1"></i> Penjualan Langsung (OTC)
        </a>
    </li>
</ul>

<div class="tab-content" id="resepTabContent">
    <!-- ===================================================================== -->
    <!-- TAB 1: COMPACT PHARMACY COCKPIT (ANTREAN KIRI + WORKSPACE KANAN)      -->
    <!-- ===================================================================== -->
    <div class="tab-pane fade show active" id="tab-antrean" role="tabpanel" aria-labelledby="tab-antrean-link">
        <div class="row">
            <!-- Active & Pending Prescriptions Queue (Compact Left Sidebar) -->
            <div class="col-lg-3 col-md-4 mb-3 mb-md-0" id="resep-queue-col">
                <div class="card card-outline card-teal sticky-card">
                    <div class="card-header card-header-clean p-2">
                        <ul class="nav nav-pills nav-fill" id="queueSubTabs" role="tablist" style="gap: 4px;">
                            <li class="nav-item">
                                <a class="nav-link active font-weight-bold" id="subtab-active-link" data-toggle="pill" href="#subpane-active" role="tab" aria-controls="subpane-active" aria-selected="true">
                                    <i class="fas fa-clock mr-1"></i> Aktif (<span id="lbl-sub-active-count"><?= count($prescriptions) ?></span>)
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="subtab-pending-link" data-toggle="pill" href="#subpane-pending" role="tab" aria-controls="subpane-pending" aria-selected="false">
                                    <i class="fas fa-pause-circle mr-1"></i> Tahan (<span id="lbl-pending-count"><?= count($pendingPrescriptions ?? []) ?></span>)
                                </a>
                            </li>
                        </ul>
                        <div class="input-group input-group-sm mt-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text px-2" style="font-size: 11px;"><i class="fas fa-search text-muted"></i></span>
                            </div>
                            <input type="text" id="resep-queue-search" class="form-control" placeholder="Cari pasien / No. RM / kunjungan..." style="height: 28px; font-size: 11.5px;">
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="tab-content">
                            <!-- Sub-Tab: Antrean Aktif -->
                            <div class="tab-pane fade show active" id="subpane-active" role="tabpanel" aria-labelledby="subtab-active-link">
                                <div class="list-group list-group-flush" id="presc-list" style="max-height: calc(100vh - 250px); min-height: 300px; overflow-y: auto;">
                                    <?php if (empty($prescriptions)): ?>
                                        <div class="text-center text-muted p-4">
                                            <i class="fas fa-check-circle fa-2x text-teal mb-2 d-block"></i>
                                            Tidak ada antrean resep obat yang menunggu saat ini.
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($prescriptions as $p): 
                                            $isPaid = !empty($p->is_paid);
                                            $bStatus = $p->billing_status ?? 'open';
                                            $pMethod = $p->payment_method ?? '';
                                        ?>
                                            <div class="list-group-item list-group-item-action presc-item py-2 px-2.5 <?= $isPaid ? 'border-left-success' : 'border-left-warning' ?>" 
                                               role="button"
                                               tabindex="0"
                                               style="cursor: pointer;"
                                               data-id="<?= $p->id ?>" 
                                               data-name="<?= esc($p->patient_name) ?>" 
                                               data-rm="<?= esc($p->no_rm) ?>" 
                                               data-doctor="<?= esc($p->doctor_name) ?>" 
                                               data-visit="<?= esc($p->no_visit) ?>"
                                               data-is-paid="<?= $isPaid ? '1' : '0' ?>"
                                               data-billing-status="<?= esc($bStatus) ?>"
                                               data-payment-method="<?= esc($pMethod) ?>"
                                               data-racik-image="<?= !empty($p->racik_image) ? esc(base_url($p->racik_image)) : '' ?>"
                                               data-is-revised="<?= !empty($p->is_revised) ? '1' : '0' ?>"
                                               data-revision-note="<?= esc($p->revision_note ?? '') ?>">
                                                <div class="d-flex w-100 justify-content-between align-items-center mb-0.5">
                                                    <h6 class="mb-0 font-weight-bold text-teal text-truncate" style="font-size: 13px;">
                                                        <?= esc($p->patient_name) ?>
                                                        <?php if (!empty($p->is_revised)): ?>
                                                            <span class="badge badge-teal ml-1" style="font-size: 9.5px;"><i class="fas fa-check-double mr-0.5"></i> Direvisi</span>
                                                        <?php endif; ?>
                                                        <?php if (!empty($p->racik_image)): ?>
                                                            <span class="badge badge-info ml-1" style="font-size: 9.5px;"><i class="fas fa-pen-nib mr-0.5"></i> Racik</span>
                                                        <?php endif; ?>
                                                    </h6>
                                                    <small class="badge badge-secondary ml-1"><?= esc($p->no_rm) ?></small>
                                                </div>
                                                <p class="mb-1 text-xs text-secondary">Dokter: <strong><?= esc($p->doctor_name) ?></strong></p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <small class="text-secondary"><?= esc($p->no_visit) ?></small>
                                                    <div>
                                                        <a href="<?= base_url('apotek/cetak-etiket/' . $p->id) ?>" target="_blank" class="btn btn-outline-info btn-xs font-weight-bold mr-1" onclick="event.stopPropagation();" title="Cetak Semua E-Tiket Obat">
                                                            <i class="fas fa-prescription mr-1"></i> E-Tiket
                                                        </a>
                                                        <?php if ($isPaid): ?>
                                                            <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Lunas</span>
                                                        <?php else: ?>
                                                            <span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-clock mr-1"></i> Belum Bayar</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Sub-Tab: Resep Pending / Ditahan -->
                            <div class="tab-pane fade" id="subpane-pending" role="tabpanel" aria-labelledby="subtab-pending-link">
                                <div class="list-group list-group-flush" id="pending-presc-list" style="max-height: calc(100vh - 250px); min-height: 300px; overflow-y: auto;">
                                    <?php if (empty($pendingPrescriptions)): ?>
                                        <div class="text-center text-muted p-4 text-xs">
                                            <i class="fas fa-inbox fa-2x mb-2 text-secondary d-block"></i>
                                            Belum ada resep ditahan.
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($pendingPrescriptions as $pp): ?>
                                            <div class="list-group-item pending-presc-item py-2 px-2.5">
                                                <div class="d-flex justify-content-between align-items-center mb-0.5">
                                                    <strong class="text-truncate" style="font-size: 12.5px;"><?= esc($pp->patient_name ?? '-') ?></strong>
                                                    <small class="badge badge-secondary ml-1"><?= esc($pp->no_rm ?? '-') ?></small>
                                                </div>
                                                <small class="text-muted d-block mb-1.5"><?= esc($pp->no_visit ?? '-') ?> &bull; <?= esc($pp->doctor_name ?? '-') ?></small>
                                                <div class="d-flex align-items-center justify-content-between no-compact" style="gap: 4px;">
                                                    <?php if (!empty($pp->racik_image)): ?>
                                                        <button type="button" class="btn btn-xs btn-outline-info font-weight-bold btn-view-racik-archive" data-img="<?= esc(base_url($pp->racik_image)) ?>" title="Lihat Gambar Racik">
                                                            <i class="fas fa-pen-nib mr-0.5"></i> Racik
                                                        </button>
                                                    <?php else: ?>
                                                        <span></span>
                                                    <?php endif; ?>
                                                    <div class="d-flex align-items-center" style="gap: 4px;">
                                                        <button type="button" class="btn btn-xs btn-teal font-weight-bold btn-resume-prescription" data-id="<?= $pp->id ?>">
                                                            <i class="fas fa-play mr-1"></i> Lanjutkan
                                                        </button>
                                                        <button type="button" class="btn btn-xs btn-outline-info font-weight-bold btn-return-doctor-row" data-id="<?= $pp->id ?>" data-name="<?= esc($pp->patient_name ?? 'Pasien') ?>" data-visit="<?= esc($pp->no_visit ?? '-') ?>" title="Kembalikan ke Dokter untuk Revisi">
                                                            <i class="fas fa-undo-alt"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-xs btn-outline-danger font-weight-bold btn-delete-prescription-row" data-id="<?= $pp->id ?>" title="Hapus Resep">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dispense e-Prescription Workspace (Wide Cockpit) -->
            <div class="col-lg-9 col-md-8" id="resep-workspace-col">
                <div class="card card-teal" id="workspace-card" style="display:none;">
                    <!-- ZONE A: Single-Row Patient Identity, Payment Status & Utilities Header -->
                    <div class="card-header card-header-clean d-flex flex-wrap justify-content-between align-items-center py-2 px-3 border-bottom" style="gap: 8px;">
                        <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                            <i class="fas fa-user-injured text-teal"></i>
                            <strong id="lbl-patient" class="text-teal" style="font-size: 14.5px;">-</strong>
                            <span id="lbl-rm" class="badge badge-secondary">-</span>
                            <span class="text-muted text-xs">| Dokter: <strong id="lbl-doctor" class="text-adaptive-dark">-</strong></span>
                            <span class="badge badge-light border text-xs" id="lbl-visit">-</span>
                        </div>
                        <div class="card-tools no-compact ml-auto d-flex align-items-center flex-wrap" style="gap: 5px;">
                            <span id="box-payment-status" class="d-inline-flex align-items-center"></span>
                            <button type="button" class="btn btn-xs btn-outline-teal font-weight-bold" id="btn-call-pharmacy-voice" title="Panggil Pasien ke Loket Obat">
                                <i class="fas fa-volume-high mr-1"></i> Panggil
                            </button>
                            <a href="#" id="btn-print-etiket-direct" target="_blank" class="btn btn-xs btn-outline-info font-weight-bold" style="display:none;" title="Cetak Semua E-Tiket">
                                <i class="fas fa-print mr-1"></i> E-Tiket
                            </a>
                            <button type="button" class="btn btn-xs btn-outline-secondary font-weight-bold" id="btn-toggle-expand-workspace" title="Perluas / Normal Area Kerja">
                                <i class="fas fa-expand-alt mr-1"></i> <span>Perluas</span>
                            </button>
                        </div>
                    </div>
                    <form action="<?= base_url('apotek/resep') ?>" method="post" id="form-dispense-resep">
                        <?= csrf_field() ?>
                        <input type="hidden" name="prescription_id" id="modal-prescription-id">
                        <div class="card-body p-2.5">
                            <!-- Banner Resep Hasil Revisi Dokter -->
                            <div id="revised-from-doctor-banner" class="px-3 py-2 mb-2.5" style="display: none; font-size: 12px;">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-double mr-2"></i>
                                    <div>
                                        <strong>Resep Telah Direvisi oleh Dokter</strong>
                                        <span class="mx-1">&mdash;</span>
                                        <span>Catatan farmasi sebelumnya: <em id="lbl-prev-revision-note">-</em></span>
                                    </div>
                                </div>
                            </div>

                            <!-- ZONE B: Collapsible Side-by-Side Racik Panel -->
                            <div id="racik-image-panel" class="px-3 py-2 mb-2.5 rounded" style="display: none; background: rgba(255, 254, 251, 0.34); border: 1.5px solid rgba(212, 168, 67, 0.42); border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="font-weight-bold text-adaptive-dark" style="font-size: 12.5px;">
                                        <i class="fas fa-pen-nib text-teal mr-1"></i> Resep Obat Racik Dokter (Tulisan Tangan)
                                    </span>
                                    <div class="d-flex align-items-center" style="gap: 5px;">
                                        <button type="button" class="btn btn-xs btn-outline-teal font-weight-bold" id="btn-zoom-racik">
                                            <i class="fas fa-search-plus mr-1"></i> Perbesar
                                        </button>
                                        <button type="button" class="btn btn-xs btn-outline-secondary font-weight-bold" id="btn-toggle-racik-collapse">
                                            <i class="fas fa-chevron-up mr-1"></i> <span>Lipat</span>
                                        </button>
                                    </div>
                                </div>
                                <div id="racik-panel-body" class="mt-2">
                                    <div class="row align-items-start">
                                        <div class="col-xl-5 col-lg-5 mb-2 mb-lg-0">
                                            <div class="text-center p-2 rounded" style="background: #fffefb; border: 1px solid rgba(212, 168, 67, 0.35); max-height: 360px; overflow-y: auto;">
                                                <img id="racik-image-preview" src="" alt="Resep Racik Dokter" style="width: 100%; height: auto; display: block; cursor: zoom-in;">
                                            </div>
                                        </div>
                                        <div class="col-xl-7 col-lg-7">
                                            <div class="p-2 rounded" style="background: rgba(13, 148, 136, 0.06); border: 1px dashed rgba(13, 148, 136, 0.35);">
                                                <div class="d-flex justify-content-between align-items-center mb-1.5">
                                                    <span class="text-xs font-weight-bold text-teal text-uppercase">
                                                        <i class="fas fa-layer-group mr-1"></i> Input Bahan / Obat Racik (Multi-Baris &amp; Gabung Harga)
                                                    </span>
                                                    <button type="button" id="btn-add-racik-row" class="btn btn-xs btn-outline-teal font-weight-bold">
                                                        <i class="fas fa-plus mr-1"></i> Tambah Baris Bahan
                                                    </button>
                                                </div>
                                                <div class="table-responsive mb-2">
                                                    <table class="table table-sm mb-0" id="racik-rows-table">
                                                        <thead>
                                                            <tr style="font-size: 11px;">
                                                                <th style="width: 55%;">Obat / Bahan Racik</th>
                                                                <th style="width: 80px;" class="text-center">Qty</th>
                                                                <th style="width: 105px;" class="text-right">Subtotal</th>
                                                                <th style="width: 40px;" class="text-center">Kontrol</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr class="racik-input-row">
                                                                <td>
                                                                    <select class="form-control form-control-sm no-select2 font-weight-bold racik-med-select">
                                                                        <option value="" data-price="0">-- Pilih Obat / Bahan Racik --</option>
                                                                        <?php foreach (($medicinesList ?? []) as $ml): ?>
                                                                            <option value="<?= $ml->id ?>" data-price="<?= (float)$ml->price ?>">
                                                                                <?= esc($ml->name) ?> (Stok: <?= (int)$ml->total_stock ?> <?= esc($ml->unit) ?>) - Rp <?= number_format((float)$ml->price, 0, ',', '.') ?>
                                                                            </option>
                                                                        <?php endforeach; ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input type="number" class="form-control form-control-sm text-center font-weight-bold racik-qty-input" min="1" value="1">
                                                                </td>
                                                                <td class="text-right font-weight-bold text-teal racik-row-subtotal" style="vertical-align: middle; font-size: 12px;">Rp 0</td>
                                                                <td class="text-center" style="vertical-align: middle;">
                                                                    <button type="button" class="btn btn-xs btn-outline-danger btn-remove-racik-row" title="Hapus Baris"><i class="fas fa-trash"></i></button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="form-row align-items-end">
                                                    <div class="col-md-6 mb-2 mb-md-0">
                                                        <label class="text-xs font-weight-bold mb-1">Aturan Pakai Gabungan Racikan</label>
                                                        <input type="text" id="racik-add-dosage" class="form-control form-control-sm" value="3 x 1 bungkus sesudah makan" placeholder="Contoh: 3 x 1 bungkus sesudah makan">
                                                    </div>
                                                    <div class="col-md-3 mb-2 mb-md-0 text-md-right">
                                                        <div class="text-xs text-muted font-weight-bold">Total Bahan Racik:</div>
                                                        <div class="font-weight-bold text-teal" id="lbl-racik-total-price" style="font-size: 15px;">Rp 0</div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <button type="button" id="btn-add-racik-item" class="btn btn-teal btn-sm btn-block font-weight-bold">
                                                            <i class="fas fa-check mr-1"></i> Gabungkan
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ZONE C: Compact Dispensing Table -->
                            <div class="d-flex justify-content-between align-items-center mb-1.5">
                                <span class="font-weight-bold text-teal text-xs text-uppercase" style="letter-spacing: 0.3px;">
                                    <i class="fas fa-pills mr-1"></i> Rincian Obat &amp; Batch FEFO
                                </span>
                                <small class="text-muted" style="font-size: 11px;"><i class="fas fa-tags mr-1"></i> Klik ikon tag untuk tambah Diskon / Tuslah / Embalase</small>
                            </div>
                            <div id="medicines-container"></div>

                            <!-- Telaah Resep & Edukasi Penyerahan Obat (Standar Farmasi) -->
                            <div class="mt-2.5 px-3 py-2 rounded d-flex flex-wrap align-items-center justify-content-between" style="background: rgba(13, 148, 136, 0.06); border: 1px solid rgba(13, 148, 136, 0.25); gap: 8px;">
                                <div class="d-flex flex-wrap align-items-center text-xs" style="gap: 10px;">
                                    <strong class="text-teal"><i class="fas fa-clipboard-check mr-1"></i> Telaah Resep:</strong>
                                    <label class="mb-0 font-weight-normal" style="cursor:pointer;"><input type="checkbox" name="telaah[admin]" value="1" checked class="mr-1"> Administratif</label>
                                    <label class="mb-0 font-weight-normal" style="cursor:pointer;"><input type="checkbox" name="telaah[farmasetik]" value="1" checked class="mr-1"> Farmasetik</label>
                                    <label class="mb-0 font-weight-normal" style="cursor:pointer;"><input type="checkbox" name="telaah[klinis]" value="1" checked class="mr-1"> Klinis (Dosis/Alergi)</label>
                                </div>
                                <div class="d-flex flex-wrap align-items-center text-xs" style="gap: 10px;">
                                    <strong class="text-teal"><i class="fas fa-comment-medical mr-1"></i> Edukasi:</strong>
                                    <label class="mb-0 font-weight-normal" style="cursor:pointer;"><input type="checkbox" name="telaah[edukasi_aturan]" value="1" checked class="mr-1"> Aturan Pakai &amp; Efek Samping</label>
                                    <label class="mb-0 font-weight-bold text-success" style="cursor:pointer;"><input type="checkbox" name="telaah[pasien_mengerti]" value="1" checked class="mr-1"> Ya, Pasien Mengerti</label>
                                </div>
                            </div>
                        </div>

                        <!-- ZONE D: Single-Row Balanced Footer -->
                        <div class="card-footer card-footer-clean border-top py-2 px-3 d-flex flex-wrap align-items-center justify-content-between no-compact" style="gap: 10px;">
                            <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                                <button type="button" id="btn-hold-prescription" class="btn btn-outline-warning btn-sm font-weight-bold">
                                    <i class="fas fa-pause-circle mr-1"></i> Tahan
                                </button>
                                <button type="button" id="btn-return-to-doctor" class="btn btn-outline-info btn-sm font-weight-bold" title="Kembalikan resep ke SOAP Dokter untuk ditinjau &amp; direvisi">
                                    <i class="fas fa-undo-alt mr-1"></i> Revisi Dokter
                                </button>
                                <button type="button" id="btn-delete-prescription" class="btn btn-outline-danger btn-sm font-weight-bold">
                                    <i class="fas fa-trash-alt mr-1"></i> Hapus Resep
                                </button>
                            </div>
                            <div class="d-flex align-items-center ml-auto" style="gap: 14px;">
                                <div class="text-right">
                                    <span class="text-xs text-muted d-block" style="line-height: 1.1;">Total Tagihan Obat (<span id="lbl-dispense-item-count">0</span> aktif)</span>
                                    <strong class="text-teal" style="font-size: 16px;" id="lbl-dispense-grand-total">Rp 0</strong>
                                </div>
                                <button type="submit" id="btn-submit-dispense" class="btn btn-teal font-weight-bold px-4 shadow-sm">
                                    <i class="fas fa-check-double mr-1"></i> Selesai &amp; Serahkan Obat
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Empty state placeholder -->
                <div class="card shadow-none border text-center py-5" id="workspace-placeholder">
                    <div class="py-4">
                        <i class="fas fa-hand-holding-medical fa-3x text-muted mb-3"></i>
                        <h6 class="font-weight-bold text-secondary">Pilih Resep untuk Mulai Menyiapkan</h6>
                        <p class="text-muted text-sm mb-0">Klik salah satu pasien pada daftar antrean resep di sebelah kiri.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- TAB 2: DAFTAR RIWAYAT e-RESEP SELESAI (LENGKAP DENGAN AKSI CETAK)      -->
    <!-- ===================================================================== -->
    <div class="tab-pane fade" id="tab-riwayat" role="tabpanel" aria-labelledby="tab-riwayat-link">
        <div class="card card-outline card-teal shadow-none border">
            <div class="card-header card-header-clean d-flex justify-content-between align-items-center py-2 border-bottom">
                <h6 class="card-title font-weight-bold text-adaptive-dark mb-0">
                    <i class="fas fa-history text-teal mr-1"></i> Daftar Riwayat e-Resep Pasien yang Telah Selesai
                </h6>
                <span class="badge badge-light border text-xs font-weight-bold">
                    Total: <?= count($completedPrescriptions ?? []) ?> Resep Selesai
                </span>
            </div>
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover datatable-full" id="table-riwayat-resep" style="width: 100%; font-size: 13px;">
                        <thead>
                            <tr>
                                <th style="width: 40px;" class="text-center">No</th>
                                <th style="width: 135px;">Waktu Selesai</th>
                                <th style="width: 140px;">No. Resep &amp; Billing</th>
                                <th>Pasien &amp; No. RM</th>
                                <th style="width: 160px;">Dokter Peresep</th>
                                <th>Rincian Item Obat</th>
                                <th style="width: 130px;" class="text-right">Total Biaya</th>
                                <th style="width: 110px;" class="text-center">Status Bayar</th>
                                <th style="width: 280px;" class="text-center">Aksi Dokumen</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($completedPrescriptions)): ?>
                                <?php $no = 1; foreach ($completedPrescriptions as $cp): 
                                    $isPaid = ($cp->billing_status === 'paid' || !empty($cp->is_paid));
                                    $totVal = $cp->calculated_total ?? $cp->billing_total_medicines ?? 0;
                                    $timeStr = !empty($cp->dispensed_at) ? date('d/m/Y H:i', strtotime($cp->dispensed_at)) : date('d/m/Y H:i', strtotime($cp->created_at));
                                ?>
                                    <tr>
                                        <td class="text-center align-middle"><?= $no++ ?></td>
                                        <td class="align-middle">
                                            <span class="font-weight-bold text-adaptive-dark d-block"><?= $timeStr ?></span>
                                            <small class="text-muted"><i class="fas fa-clock mr-1"></i>WITA</small>
                                        </td>
                                        <td class="align-middle">
                                            <strong class="text-teal d-block">RSP-<?= str_pad($cp->id, 4, '0', STR_PAD_LEFT) ?></strong>
                                            <small class="text-muted d-block"><?= esc($cp->billing_no ?? '-') ?></small>
                                            <small class="badge badge-light border"><?= esc($cp->no_visit ?? '-') ?></small>
                                        </td>
                                        <td class="align-middle">
                                            <strong class="text-adaptive-dark d-block"><?= esc($cp->patient_name ?? 'Pasien Umum') ?></strong>
                                            <span class="badge badge-secondary"><?= esc($cp->no_rm ?? '-') ?></span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="font-weight-bold text-secondary"><?= esc($cp->doctor_name ?? 'Dokter Pemeriksa') ?></span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge badge-teal mb-1"><?= $cp->item_count ?? 0 ?> Jenis Obat</span>
                                            <?php if (!empty($cp->racik_image)): ?>
                                                <button type="button" class="badge badge-info border-0 mb-1 btn-view-racik-archive" data-img="<?= esc(base_url($cp->racik_image)) ?>" title="Lihat Arsip Gambar Resep Racik Dokter" style="cursor: pointer;">
                                                    <i class="fas fa-pen-nib mr-0.5"></i> Arsip Racik
                                                </button>
                                            <?php endif; ?>
                                            <?php
                                                $telaah = !empty($cp->telaah_checklist) ? json_decode($cp->telaah_checklist, true) : null;
                                                if (is_array($telaah) && !empty($telaah)):
                                            ?>
                                                <div class="d-flex flex-wrap mb-1" style="gap: 3px;">
                                                    <?php if (!empty($telaah['admin'])): ?><span class="badge badge-light border text-teal" style="font-size:9px;"><i class="fas fa-check mr-0.5"></i>Admin</span><?php endif; ?>
                                                    <?php if (!empty($telaah['farmasetik'])): ?><span class="badge badge-light border text-teal" style="font-size:9px;"><i class="fas fa-check mr-0.5"></i>Farm</span><?php endif; ?>
                                                    <?php if (!empty($telaah['klinis'])): ?><span class="badge badge-light border text-teal" style="font-size:9px;"><i class="fas fa-check mr-0.5"></i>Klinis</span><?php endif; ?>
                                                    <?php if (!empty($telaah['edukasi_aturan'])): ?><span class="badge badge-light border text-info" style="font-size:9px;"><i class="fas fa-comment-medical mr-0.5"></i>Edu</span><?php endif; ?>
                                                    <?php if (!empty($telaah['pasien_mengerti'])): ?><span class="badge badge-success" style="font-size:9px;"><i class="fas fa-check-double mr-0.5"></i>Paham</span><?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                            <div class="text-xs text-muted" style="max-width: 250px; line-height: 1.3;">
                                                <?= esc($cp->items_summary ?? '-') ?>
                                            </div>
                                        </td>
                                        <td class="text-right align-middle font-weight-bold text-teal">
                                            Rp <?= number_format($totVal, 0, ',', '.') ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <?php if ($isPaid): ?>
                                                <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Lunas</span>
                                                <small class="d-block text-muted text-xs mt-1"><?= strtoupper(esc($cp->payment_method ?? 'TUNAI')) ?></small>
                                            <?php else: ?>
                                                <span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-clock mr-1"></i> Belum Bayar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <!-- Button 1: Rincian Modal -->
                                                <button type="button" class="btn btn-xs btn-outline-info font-weight-bold btn-view-resep-detail" data-id="<?= $cp->id ?>" title="Lihat Rincian Resep">
                                                    <i class="fas fa-eye mr-1"></i> Rincian
                                                </button>
                                                <!-- Button 2: E-Tiket -->
                                                <a href="<?= base_url('apotek/cetak-etiket/' . $cp->id) ?>" target="_blank" class="btn btn-xs btn-outline-primary font-weight-bold" title="Cetak Semua E-Tiket Obat">
                                                    <i class="fas fa-prescription mr-1"></i> E-Tiket
                                                </a>
                                                <!-- Button 3: Kwitansi Resmi -->
                                                <a href="<?= base_url('apotek/cetak-kwitansi-resep/' . $cp->id) ?>" target="_blank" class="btn btn-xs btn-outline-success font-weight-bold" title="Cetak Kwitansi Pembayaran Resep">
                                                    <i class="fas fa-receipt mr-1"></i> Kwitansi
                                                </a>
                                                <!-- Button 4: Cetak Struk Thermal POS -->
                                                <a href="<?= base_url('apotek/cetak-struk-resep/' . $cp->id) ?>" target="_blank" class="btn btn-xs btn-outline-dark font-weight-bold" title="Cetak Struk Thermal POS (80mm)">
                                                    <i class="fas fa-print mr-1"></i> Cetak Struk
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===================================================================== -->
<!-- MODAL RINCIAN LENGKAP e-RESEP PASIEN                                  -->
<!-- ===================================================================== -->
<div class="modal fade" id="modalDetailResep" tabindex="-1" role="dialog" aria-labelledby="modalDetailResepLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border">
            <div class="modal-header border-bottom py-2">
                <h6 class="modal-title font-weight-bold text-adaptive-dark" id="modalDetailResepLabel">
                    <i class="fas fa-file-prescription text-teal mr-1"></i> Rincian Lengkap e-Resep Pasien
                </h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-3">
                <div id="modal-detail-loading" class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x text-teal mb-2"></i>
                    <div class="text-muted text-sm">Memuat data rincian resep...</div>
                </div>

                <div id="modal-detail-content" style="display: none;">
                    <!-- Patient & Presc Info -->
                    <div class="row resep-info-box p-2 rounded mb-3 border text-sm">
                        <div class="col-md-6">
                            <span class="text-muted">Nama Pasien:</span> <strong id="mdl-patient-name" class="text-teal"></strong><br>
                            <span class="text-muted">No. Rekam Medis:</span> <span id="mdl-no-rm" class="badge badge-secondary font-weight-bold"></span><br>
                            <span class="text-muted">No. Rawat / Kunjungan:</span> <span id="mdl-no-visit" class="font-weight-bold text-adaptive-dark"></span>
                        </div>
                        <div class="col-md-6 text-md-right">
                            <span class="text-muted">Dokter Peresep:</span> <strong id="mdl-doctor-name" class="text-adaptive-dark"></strong><br>
                            <span class="text-muted">No. Resep:</span> <strong id="mdl-presc-no" class="text-teal"></strong><br>
                            <span class="text-muted">Waktu Selesai:</span> <span id="mdl-dispensed-time" class="font-weight-bold text-secondary"></span><br>
                            <span class="text-muted">Status Bayar:</span> <span id="mdl-payment-badge"></span>
                        </div>
                    </div>

                    <!-- Telaah Resep & Edukasi Strip -->
                    <div id="mdl-telaah-strip" class="mb-2 px-2 py-1 rounded border text-xs" style="display: none; background: rgba(255, 254, 251, 0.30); border-color: rgba(13, 148, 136, 0.30) !important;"></div>

                    <!-- Items Table -->
                    <div class="table-responsive mb-3 border rounded">
                        <table class="table table-bordered table-sm mb-0" style="font-size: 12.5px;">
                            <thead>
                                <tr>
                                    <th style="width: 30px;" class="text-center">No</th>
                                    <th>Nama Obat &amp; Aturan Pakai</th>
                                    <th style="width: 60px;" class="text-center">Qty</th>
                                    <th style="width: 120px;" class="text-right">Harga Satuan</th>
                                    <th style="width: 90px;" class="text-right text-danger">Diskon</th>
                                    <th style="width: 130px;" class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="mdl-medicines-body">
                                <!-- Dynamic rows -->
                            </tbody>
                            <tfoot class="font-weight-bold" id="mdl-medicines-foot">
                                <!-- Dynamic totals -->
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top d-flex justify-content-between">
                <div>
                    <!-- Shortcut Cetak Buttons -->
                    <a href="#" id="btn-mdl-etiket" target="_blank" class="btn btn-sm btn-outline-primary font-weight-bold mr-1">
                        <i class="fas fa-prescription mr-1"></i> Cetak E-Tiket
                    </a>
                    <a href="#" id="btn-mdl-kwitansi" target="_blank" class="btn btn-sm btn-outline-success font-weight-bold mr-1">
                        <i class="fas fa-receipt mr-1"></i> Cetak Kwitansi
                    </a>
                    <a href="#" id="btn-mdl-struk" target="_blank" class="btn btn-sm btn-outline-dark font-weight-bold">
                        <i class="fas fa-print mr-1"></i> Cetak Struk
                    </a>
                </div>
                <button type="button" class="btn btn-sm btn-secondary font-weight-bold" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    window.prescriptionDetails = <?= json_encode($details ?? []) ?>;

    window.recalcDispenseSummary = function() {
        let activeCount = 0;
        let grandTotal = 0;
        $('.table-dispense-cockpit tbody tr.dispense-main-row').each(function() {
            const $row = $(this);
            const medId = $row.attr('data-medid');
            const action = $row.find('.select-action').val() || 'internal';
            const $qtyInput = $row.find('.input-dispense-qty');
            const qty = Math.max(0, parseInt($qtyInput.val(), 10) || 0);
            const price = parseFloat($qtyInput.attr('data-price')) || 0;
            const $feeRow = $('#fee-row-' + medId);
            const discount = $feeRow.length ? (parseFloat($feeRow.find('input[name$="[discount]"]').val()) || 0) : 0;
            const tusla    = $feeRow.length ? (parseFloat($feeRow.find('input[name$="[tusla]"]').val()) || 0) : 0;
            const embalase = $feeRow.length ? (parseFloat($feeRow.find('input[name$="[embalase]"]').val()) || 0) : 0;

            let sub = 0;
            if (action === 'internal') {
                sub = Math.max(0, (qty * price) + tusla + embalase - discount);
                activeCount++;
                grandTotal += sub;
            }
            $('#row-sub-' + medId).text('Rp ' + sub.toLocaleString('id-ID'));
        });
        $('#lbl-dispense-item-count').text(activeCount);
        $('#lbl-dispense-grand-total').text('Rp ' + grandTotal.toLocaleString('id-ID'));
    };

    function renderMedicineRows(items) {
        if (!items || items.length === 0) {
            $('#medicines-container').html('<div class="alert alert-warning py-2 mb-0"><i class="fas fa-exclamation-circle mr-1"></i> Tidak ada rincian obat pada resep ini.</div>');
            window.recalcDispenseSummary();
            return;
        }

        let rowsHtml = '';
        items.forEach(function(item) {
            const hasStock = item.batches && item.batches.length > 0;
            let batchOptions = '';
            if (hasStock) {
                item.batches.forEach(function(b) {
                    batchOptions += `<option value="${b.id}">Batch: ${b.batch_no} (Sisa: ${b.stock}, Exp: ${b.expired_date})</option>`;
                });
            } else {
                batchOptions = '<option value="">-- Stok Habis di Gudang --</option>';
            }

            const discVal = Number(item.discount || 0);
            const tuslaVal = Number(item.tusla || 0);
            const embVal = Number(item.embalase || 0);
            const hasFee = (discVal > 0 || tuslaVal > 0 || embVal > 0);
            const unitPrice = Number(item.price || 0);
            const dosageStr = String(item.dosage || '');
            const isRacik = dosageStr.startsWith('[RACIK]');

            rowsHtml += `
                <tr class="dispense-main-row" data-detail-id="${item.id || ''}" data-medid="${item.medicine_id}">
                    <td>
                        <div class="font-weight-bold text-adaptive-dark" style="font-size: 12.5px;">
                            <i class="fas fa-capsules text-teal mr-1"></i>${item.medicine_name}${isRacik ? ' <span class="badge badge-info" style="font-size:9.5px;">RACIK</span>' : ''}
                        </div>
                        <div class="text-xs text-muted mt-0.5">${dosageStr || '-'} &bull; <span class="text-adaptive-dark font-weight-bold">Butuh: ${item.qty} ${item.unit || ''}</span></div>
                    </td>
                    <td>
                        <div id="batch-box-${item.medicine_id}" style="${hasStock ? 'display:block;' : 'display:none;'}">
                            <select name="dispense[${item.medicine_id}][batch_id]" class="form-control form-control-sm no-select2" data-native="true" ${hasStock ? 'required' : ''} style="font-size: 11.5px;">
                                ${batchOptions}
                            </select>
                        </div>
                        <div id="luar-box-${item.medicine_id}" style="${!hasStock ? 'display:block;' : 'display:none;'}">
                            <span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-external-link-alt mr-1"></i> Tebus di Apotek Luar</span>
                        </div>
                        <div id="cancel-box-${item.medicine_id}" style="display:none;">
                            <span class="badge badge-danger px-2 py-1"><i class="fas fa-ban mr-1"></i> Dibatalkan</span>
                        </div>
                    </td>
                    <td>
                        <input type="number" min="1" max="${item.qty}" name="dispense[${item.medicine_id}][qty]" class="form-control form-control-sm text-center font-weight-bold input-dispense-qty" data-medid="${item.medicine_id}" data-price="${unitPrice}" value="${item.qty}" ${hasStock ? 'required' : 'disabled'}>
                    </td>
                    <td>
                        <div class="text-right font-weight-bold text-teal" style="font-size: 12.5px;" id="row-sub-${item.medicine_id}">Rp 0</div>
                        <small class="d-block text-right text-muted" style="font-size: 10.5px;">@ Rp ${unitPrice.toLocaleString('id-ID')}</small>
                    </td>
                    <td>
                        <select name="dispense[${item.medicine_id}][action]" class="form-control form-control-sm no-select2 select-action font-weight-bold" data-native="true" data-medid="${item.medicine_id}" style="font-size: 11.5px;">
                            <option value="internal" ${hasStock ? 'selected' : ''}>Serahkan Apotek</option>
                            <option value="beli_luar" ${!hasStock ? 'selected' : ''}>Beli di Luar</option>
                            <option value="cancel">Batalkan</option>
                        </select>
                    </td>
                    <td class="text-center">
                        <div class="d-inline-flex align-items-center no-compact" style="gap: 3px;">
                            <button type="button" class="btn btn-xs btn-outline-secondary btn-toggle-fee-row" data-medid="${item.medicine_id}" title="Diskon / Tuslah / Embalase"><i class="fas fa-tags"></i></button>
                            ${item.id ? `
                            <button type="button" class="btn btn-xs btn-outline-info btn-edit-presc-item" data-detail-id="${item.id}" data-med-id="${item.medicine_id}" data-qty="${item.qty}" data-dosage="${dosageStr.replace(/"/g, '&quot;')}" title="Edit Item"><i class="fas fa-pen"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-danger btn-delete-presc-item" data-detail-id="${item.id}" title="Hapus Item"><i class="fas fa-trash"></i></button>
                            ` : ''}
                        </div>
                    </td>
                </tr>
                <tr class="fee-sub-row" id="fee-row-${item.medicine_id}" style="${hasFee ? '' : 'display:none;'}">
                    <td colspan="6">
                        <div class="form-row align-items-center">
                            <div class="col-md-4 mb-1 mb-md-0">
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text">Diskon (Rp)</span></div>
                                    <input type="number" step="100" min="0" name="dispense[${item.medicine_id}][discount]" class="form-control form-control-sm input-dispense-fee" data-medid="${item.medicine_id}" value="${discVal}">
                                </div>
                            </div>
                            <div class="col-md-4 mb-1 mb-md-0">
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text">Tuslah (Rp)</span></div>
                                    <input type="number" step="100" min="0" name="dispense[${item.medicine_id}][tusla]" class="form-control form-control-sm input-dispense-fee" data-medid="${item.medicine_id}" value="${tuslaVal}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text">Embalase (Rp)</span></div>
                                    <input type="number" step="100" min="0" name="dispense[${item.medicine_id}][embalase]" class="form-control form-control-sm input-dispense-fee" data-medid="${item.medicine_id}" value="${embVal}">
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr class="edit-presc-inline-box" id="edit-box-${item.id || ''}" style="display:none;">
                    <td colspan="6">
                        <div class="form-row align-items-end">
                            <div class="col-md-5 mb-1 mb-md-0">
                                <label class="text-xs font-weight-bold mb-0">Ganti Obat</label>
                                <select class="form-control form-control-sm no-select2 edit-item-med"></select>
                            </div>
                            <div class="col-md-2 mb-1 mb-md-0">
                                <label class="text-xs font-weight-bold mb-0">Qty</label>
                                <input type="number" class="form-control form-control-sm edit-item-qty" min="1" value="${item.qty}">
                            </div>
                            <div class="col-md-3 mb-1 mb-md-0">
                                <label class="text-xs font-weight-bold mb-0">Aturan Pakai</label>
                                <input type="text" class="form-control form-control-sm edit-item-dosage" value="${dosageStr.replace(/"/g, '&quot;')}">
                            </div>
                            <div class="col-md-2 d-flex" style="gap:3px;">
                                <button type="button" class="btn btn-xs btn-teal font-weight-bold flex-grow-1 btn-save-edit-presc-item" data-detail-id="${item.id || ''}"><i class="fas fa-check"></i></button>
                                <button type="button" class="btn btn-xs btn-outline-secondary btn-cancel-edit-presc-item" data-detail-id="${item.id || ''}"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                    </td>
                </tr>
            `;
        });

        const tableHtml = `
            <div class="table-responsive rounded border" style="border-color: rgba(212, 168, 67, 0.30) !important;">
                <table class="table table-bordered table-sm mb-0 table-dispense-cockpit">
                    <thead>
                        <tr>
                            <th style="width: 30%;">Obat &amp; Aturan Pakai</th>
                            <th style="width: 26%;">Batch FEFO (Stok &amp; Exp)</th>
                            <th style="width: 80px;" class="text-center">Qty</th>
                            <th style="width: 125px;" class="text-right">Subtotal</th>
                            <th style="width: 145px;">Penyerahan</th>
                            <th style="width: 100px;" class="text-center">Kontrol</th>
                        </tr>
                    </thead>
                    <tbody>${rowsHtml}</tbody>
                </table>
            </div>
        `;
        $('#medicines-container').html(tableHtml);
        window.recalcDispenseSummary();
    }

    window.selectPrescriptionItem = function($item) {
        if (!$item || !$item.length) return;

        $('.presc-item').removeClass('active border-left-teal').addClass('border-left-secondary');
        $item.addClass('active border-left-teal');

        const id = $item.data('id') || $item.attr('data-id');
        const prevId = String($('#modal-prescription-id').val() || '');
        const isSamePresc = (prevId !== '' && prevId === String(id));

        const name = $item.data('name') || $item.attr('data-name') || 'Pasien';
        const rm = $item.data('rm') || $item.attr('data-rm') || '-';
        const doctor = $item.data('doctor') || $item.attr('data-doctor') || 'Dokter Pemeriksa';
        const visit = $item.data('visit') || $item.attr('data-visit') || '-';
        const isPaid = ($item.data('is-paid') == '1' || $item.attr('data-is-paid') == '1');
        const bStatus = $item.data('billing-status') || $item.attr('data-billing-status') || 'open';
        const pMethod = $item.data('payment-method') || $item.attr('data-payment-method') || 'Tunai';
        const racikImgUrl = $item.attr('data-racik-image') || '';
        const isRevised = ($item.attr('data-is-revised') == '1');
        const prevRevNote = $item.attr('data-revision-note') || '';

        if (isRevised) {
            $('#lbl-prev-revision-note').text(prevRevNote || 'Telah diperbarui dokter');
            $('#revised-from-doctor-banner').show();
        } else {
            $('#revised-from-doctor-banner').hide();
        }

        if (racikImgUrl) {
            $('#racik-image-preview').attr('src', racikImgUrl);
            $('#racik-image-panel').show();
            if (!isSamePresc) {
                $('#racik-panel-body').show();
                $('#btn-toggle-racik-collapse').find('i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                $('#btn-toggle-racik-collapse').find('span').text('Lipat');
            }
        } else {
            $('#racik-image-preview').attr('src', '');
            $('#racik-image-panel').hide();
        }

        $('#workspace-placeholder').hide();
        $('#workspace-card').fadeIn(200);

        if ($(window).width() < 992 && !isSamePresc) {
            $('html, body').animate({
                scrollTop: $('#workspace-card').offset().top - 70
            }, 300);
        }

        $('#modal-prescription-id').val(id);
        $('#lbl-patient').text(name);
        $('#lbl-rm').text(rm);
        $('#lbl-doctor').text(doctor);
        $('#lbl-visit').text(visit);

        // Update link cetak etiket direct
        $('#btn-print-etiket-direct')
            .attr('href', '<?= base_url("apotek/cetak-etiket/") ?>/' + id)
            .show();

        // Compact Status Badge Tagihan Kasir
        let payBanner = '';
        if (isPaid) {
            payBanner = `<span class="badge badge-success px-2 py-1 font-weight-bold" style="font-size: 11px;" title="Tagihan Kasir Lunas — Obat siap diserahkan"><i class="fas fa-check-circle mr-1"></i> LUNAS (${pMethod.toUpperCase()})</span>`;
        } else {
            payBanner = `<span class="badge badge-warning text-dark px-2 py-1 font-weight-bold" style="font-size: 11px;" title="Pasien belum menyelesaikan pembayaran di Kasir Utama"><i class="fas fa-exclamation-triangle mr-1"></i> BELUM BAYAR (${bStatus.toUpperCase()})</span>`;
        }
        $('#box-payment-status').html(payBanner);

        // Guard agar background LiveSync tidak menimpa form saat apoteker sedang edit atau ubah diskon/qty
        const isEditingNow = isSamePresc && (
            $('#medicines-container .edit-presc-inline-box:visible').length > 0 ||
            $('#medicines-container .fee-sub-row:visible').length > 0 ||
            (document.activeElement && $('#medicines-container')[0] && $('#medicines-container')[0].contains(document.activeElement))
        );
        if (isEditingNow) {
            return;
        }

        // Render obat dari cache atau ambil secara real-time via AJAX fallback
        if (window.prescriptionDetails && window.prescriptionDetails[id] && window.prescriptionDetails[id].length > 0) {
            renderMedicineRows(window.prescriptionDetails[id]);
        } else {
            $('#medicines-container').html(`
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x text-teal mb-2"></i>
                    <div class="text-muted text-sm">Memuat rincian obat resep...</div>
                </div>
            `);
            $.ajax({
                url: '<?= base_url("apotek/resep-detail-json") ?>/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res && res.racik_image_url) {
                        $('#racik-image-preview').attr('src', res.racik_image_url);
                        $('#racik-image-panel').show();
                    }
                    if (res && res.status === 'success' && res.details && res.details.length > 0) {
                        if (!window.prescriptionDetails) window.prescriptionDetails = {};
                        window.prescriptionDetails[id] = res.details;
                        renderMedicineRows(res.details);
                    } else if (res && res.racik_image_url) {
                        $('#medicines-container').html('<div class="alert alert-info py-2 mb-0"><i class="fas fa-pen-nib mr-1"></i> Resep ini berisi <strong>tulisan racikan dokter</strong>. Silakan input bahan/obat racik pada panel di atas untuk menghitung harga &amp; stok.</div>');
                        window.recalcDispenseSummary();
                    } else {
                        $('#medicines-container').html('<div class="alert alert-warning py-2 mb-0"><i class="fas fa-exclamation-circle mr-1"></i> Tidak ada rincian obat pada resep ini.</div>');
                        window.recalcDispenseSummary();
                    }
                },
                error: function() {
                    $('#medicines-container').html('<div class="alert alert-danger py-2 mb-0"><i class="fas fa-exclamation-triangle mr-1"></i> Gagal memuat rincian obat dari server.</div>');
                }
            });
        }
    };

    $(document).ready(function() {
        // Initialize DataTable on Riwayat Table
        if ($.fn.DataTable && $('#table-riwayat-resep').length) {
            $('#table-riwayat-resep').DataTable({
                "language": window.dtIndonesianLanguage || {
                    "search": "Cari Riwayat:",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "infoEmpty": "Tidak ada data riwayat",
                    "paginate": {
                        "first": "Awal",
                        "last": "Akhir",
                        "next": "Berikutnya",
                        "previous": "Sebelumnya"
                    }
                },
                "order": [[1, "desc"]],
                "pageLength": 15,
                "responsive": true
            });
        }

        // Support URL Hash to jump to tab (e.g. /apotek/resep#riwayat)
        if (window.location.hash === '#riwayat') {
            $('#tab-riwayat-link').tab('show');
        }

        // Delegated click for static and live-synced prescription items in active queue
        $(document).on('click', '.presc-item', function(e) {
            e.preventDefault();
            window.selectPrescriptionItem($(this));
        });

        // Keyboard navigation (Enter / Space)
        $(document).on('keydown', '.presc-item', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                window.selectPrescriptionItem($(this));
            }
        });

        // Action changer handler (delegated)
        $(document).on('change', '.select-action', function() {
            const medId = $(this).data('medid');
            const action = $(this).val();
            const $qtyInput = $(`.input-dispense-qty[data-medid="${medId}"]`);

            if (action === 'internal') {
                $(`#batch-box-${medId}`).show();
                $(`#batch-box-${medId} select`).prop('required', true);
                $qtyInput.prop('disabled', false).prop('required', true);
                $(`#luar-box-${medId}, #cancel-box-${medId}`).hide();
            } else if (action === 'beli_luar') {
                $(`#batch-box-${medId}, #fee-row-${medId}`).hide();
                $(`#batch-box-${medId} select`).prop('required', false);
                $qtyInput.prop('disabled', true).prop('required', false);
                $(`#luar-box-${medId}`).show();
                $(`#cancel-box-${medId}`).hide();
            } else if (action === 'cancel') {
                $(`#batch-box-${medId}, #fee-row-${medId}`).hide();
                $(`#batch-box-${medId} select`).prop('required', false);
                $qtyInput.prop('disabled', true).prop('required', false);
                $(`#luar-box-${medId}`).hide();
                $(`#cancel-box-${medId}`).show();
            }
            window.recalcDispenseSummary();
        });

        // Toggle baris biaya opsional (Diskon / Tuslah / Embalase)
        $(document).on('click', '.btn-toggle-fee-row', function() {
            const medId = $(this).data('medid');
            $('#fee-row-' + medId).toggle();
        });

        // Live kalkulasi ulang subtotal baris & total tagihan obat footer
        $(document).on('change input', '.input-dispense-qty, .input-dispense-fee', function() {
            window.recalcDispenseSummary();
        });

        // Lipat / Buka panel resep racik
        $('#btn-toggle-racik-collapse').on('click', function() {
            const $body = $('#racik-panel-body');
            const willHide = $body.is(':visible');
            $body.slideToggle(150);
            if (willHide) {
                $(this).find('i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                $(this).find('span').text('Buka Racik');
            } else {
                $(this).find('i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                $(this).find('span').text('Lipat');
            }
        });

        // Pencarian cepat antrean kiri (Aktif & Tahan)
        function applyQueueSearchFilter() {
            const q = String($('#resep-queue-search').val() || '').toLowerCase().trim();
            $('#presc-list .presc-item, #pending-presc-list .pending-presc-item').each(function() {
                const txt = $(this).text().toLowerCase();
                $(this).toggle(!q || txt.indexOf(q) !== -1);
            });
        }
        $('#resep-queue-search').on('input keyup', applyQueueSearchFilter);

        // Sinkronkan jumlah aktif & filter pencarian saat LiveSync memperbarui #presc-list
        const prescListEl = document.getElementById('presc-list');
        if (prescListEl && typeof MutationObserver !== 'undefined') {
            new MutationObserver(function() {
                $('#lbl-sub-active-count').text($('#presc-list .presc-item').length);
                applyQueueSearchFilter();
            }).observe(prescListEl, { childList: true });
        }

        // Anti-Double Submit on Prescription Dispensing Form
        $('#form-dispense-resep').on('submit', function() {
            const $btn = $('#btn-submit-dispense');
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses Dispensing & Stok...');
        });

        // Event Tombol Panggil Suara Apotek
        $('#btn-call-pharmacy-voice').on('click', function(e) {
            e.preventDefault();
            const pName = $('#lbl-patient').text().trim() || 'Pasien';
            const qNo = $('#lbl-visit').text().trim() || 'A-001';

            if (window.VCM && typeof window.VCM.triggerServerCall === 'function') {
                window.VCM.triggerServerCall({
                    service_type: 'farmasi',
                    counter_name: 'Loket Farmasi dan Apotek',
                    queue_number: qNo,
                    patient_name: pName,
                    call_action: 'call',
                    call_priority: 1
                }, function() {
                    if (typeof toastr !== 'undefined') {
                        toastr.success('Nomor antrean <strong>' + qNo + ' (' + pName + ')</strong> dipanggil ke Loket Apotek.', '📢 Panggilan Farmasi');
                    }
                });
            } else if (typeof callPatientToPharmacy === 'function') {
                callPatientToPharmacy(qNo, pName);
            }
        });

        // Click Handler: Modal Rincian e-Resep
        $(document).on('click', '.btn-view-resep-detail', function(e) {
            e.preventDefault();
            const prescId = $(this).data('id');
            $('#modal-detail-loading').show();
            $('#modal-detail-content').hide();
            $('#modalDetailResep').modal('show');

            // Set direct buttons
            $('#btn-mdl-etiket').attr('href', '<?= base_url("apotek/cetak-etiket") ?>/' + prescId);
            $('#btn-mdl-kwitansi').attr('href', '<?= base_url("apotek/cetak-kwitansi-resep") ?>/' + prescId);
            $('#btn-mdl-struk').attr('href', '<?= base_url("apotek/cetak-struk-resep") ?>/' + prescId);

            $.ajax({
                url: '<?= base_url("apotek/resep-detail-json") ?>/' + prescId,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        const p = res.prescription;
                        const d = res.details;
                        const s = res.summary;

                        $('#mdl-patient-name').text(p.patient_name || 'Pasien Umum');
                        $('#mdl-no-rm').text(p.no_rm || '-');
                        $('#mdl-no-visit').text(p.no_visit || '-');
                        $('#mdl-doctor-name').text(p.doctor_name || '-');
                        $('#mdl-presc-no').text('RSP-' + String(p.id).padStart(4, '0'));

                        const timeVal = p.dispensed_at || p.created_at || '';
                        $('#mdl-dispensed-time').text(timeVal ? timeVal + ' WITA' : '-');

                        const isPaid = (p.billing_status === 'paid' || p.is_paid == 1);
                        if (isPaid) {
                            $('#mdl-payment-badge').html('<span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> LUNAS (' + (p.payment_method || 'TUNAI').toUpperCase() + ')</span>');
                        } else {
                            $('#mdl-payment-badge').html('<span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-clock mr-1"></i> BELUM LUNAS</span>');
                        }

                        // Telaah Resep & Edukasi badge strip
                        const $tStrip = $('#mdl-telaah-strip');
                        try {
                            const tc = p.telaah_checklist ? (typeof p.telaah_checklist === 'string' ? JSON.parse(p.telaah_checklist) : p.telaah_checklist) : null;
                            if (tc && typeof tc === 'object' && Object.keys(tc).length > 0) {
                                const chips = [];
                                if (tc.admin) chips.push('<span class="badge badge-light border text-teal mr-1"><i class="fas fa-check mr-0.5"></i>Administratif</span>');
                                if (tc.farmasetik) chips.push('<span class="badge badge-light border text-teal mr-1"><i class="fas fa-check mr-0.5"></i>Farmasetik</span>');
                                if (tc.klinis) chips.push('<span class="badge badge-light border text-teal mr-1"><i class="fas fa-check mr-0.5"></i>Klinis</span>');
                                if (tc.edukasi_aturan) chips.push('<span class="badge badge-light border text-info mr-1"><i class="fas fa-comment-medical mr-0.5"></i>Edukasi Aturan Pakai</span>');
                                if (tc.pasien_mengerti) chips.push('<span class="badge badge-success mr-1"><i class="fas fa-check-double mr-0.5"></i>Pasien Mengerti</span>');
                                $tStrip.html('<strong class="text-teal mr-2"><i class="fas fa-clipboard-check mr-1"></i>Telaah &amp; Edukasi:</strong> ' + (chips.join('') || '<span class="text-muted">-</span>')).show();
                            } else {
                                $tStrip.hide();
                            }
                        } catch (err) {
                            $tStrip.hide();
                        }

                        // Build rows
                        let rowsHtml = '';
                        let no = 1;
                        d.forEach(function(item) {
                            const tusla = parseFloat(item.tusla) || 0;
                            const embalase = parseFloat(item.embalase) || 0;
                            const disc = parseFloat(item.discount) || 0;
                            const price = parseFloat(item.price) || 0;
                            const qty = parseInt(item.qty) || 1;
                            const subtotal = Math.max(0, (qty * price) + tusla + embalase - disc);
                            const effectiveUnitPrice = qty > 0 ? (subtotal / qty) : subtotal;

                            rowsHtml += `
                                <tr>
                                    <td class="text-center">${no++}</td>
                                    <td>
                                        <strong class="text-adaptive-dark">${item.medicine_name}</strong>
                                        ${item.dosage && item.dosage !== '-' ? `<div class="text-xs text-muted font-italic"><i class="fas fa-info-circle text-teal mr-1"></i>${item.dosage}</div>` : ''}
                                    </td>
                                    <td class="text-center font-weight-bold">${qty}</td>
                                    <td class="text-right">Rp ${Math.round(effectiveUnitPrice).toLocaleString('id-ID')}</td>
                                    <td class="text-right text-danger">${disc > 0 ? '-Rp ' + disc.toLocaleString('id-ID') : '-'}</td>
                                    <td class="text-right font-weight-bold text-teal">Rp ${subtotal.toLocaleString('id-ID')}</td>
                                </tr>
                            `;
                        });
                        $('#mdl-medicines-body').html(rowsHtml);

                        // Build footer summary
                        let footHtml = `
                            <tr>
                                <td colspan="5" class="text-right text-muted">Subtotal Tagihan Obat:</td>
                                <td class="text-right font-weight-bold">Rp ${(s.grand_total + s.total_discount).toLocaleString('id-ID')}</td>
                            </tr>
                        `;
                        if (s.total_discount > 0) {
                            footHtml += `
                                <tr>
                                    <td colspan="5" class="text-right text-danger">Potongan Diskon Farmasi:</td>
                                    <td class="text-right text-danger font-weight-bold">- Rp ${s.total_discount.toLocaleString('id-ID')}</td>
                                </tr>
                            `;
                        }
                        footHtml += `
                            <tr style="border-top: 2px solid #0d9488;">
                                <td colspan="5" class="text-right font-weight-bold text-adaptive-dark" style="font-size: 13px;">GRAND TOTAL RESEP:</td>
                                <td class="text-right font-weight-bold text-teal" style="font-size: 14px;">Rp ${s.grand_total.toLocaleString('id-ID')}</td>
                            </tr>
                        `;
                        $('#mdl-medicines-foot').html(footHtml);

                        $('#modal-detail-loading').hide();
                        $('#modal-detail-content').fadeIn(150);
                    } else {
                        $('#modal-detail-loading').html('<div class="alert alert-danger mb-0">' + (res.message || 'Gagal memuat rincian resep.') + '</div>');
                    }
                },
                error: function() {
                    $('#modal-detail-loading').html('<div class="alert alert-danger mb-0">Terjadi kesalahan koneksi server saat memuat rincian resep.</div>');
                }
            });
        });

        // Trigger Panggilan Suara Penyerahan Obat Selesai & Ucapan Terima Kasih
        <?php 
            $vTrigger = session()->getFlashdata('voice_trigger');
            if (!empty($vTrigger) && is_array($vTrigger)): 
                $qNumber = $vTrigger['queue_number'] ?? 'A-001';
                $pName   = $vTrigger['patient_name'] ?? 'Pasien';
                if (($vTrigger['action'] ?? '') === 'to_completed'):
        ?>
            setTimeout(function() {
                const qNo = <?= json_encode($qNumber) ?>;
                const pName = <?= json_encode($pName) ?>;

                function executeVoiceCall() {
                    try {
                        if (window.VCM) {
                            window.VCM.unlockAudio();
                            window.VCM.callCompleted(qNo, pName);
                        } else if (typeof callPatientCompleted === 'function') {
                            callPatientCompleted(qNo, pName);
                        } else if ('speechSynthesis' in window) {
                            if (window.speechSynthesis.paused) {
                                window.speechSynthesis.resume();
                            }
                            const spokenQ = qNo.replace(/-/g, ' ');
                            const speechText = 'Nomor antrean ' + spokenQ + ', atas nama ' + pName + ', penyerahan obat telah selesai. Terima kasih banyak atas kunjungan Anda di Gitria Klinik, semoga lekas sembuh.';
                            const utt = new SpeechSynthesisUtterance(speechText);
                            utt.lang = 'id-ID';
                            utt.rate = 0.85;
                            window.speechSynthesis.speak(utt);
                        }
                    } catch(e) {
                        console.warn('[Apotek Voice] Error triggering completed call:', e);
                    }
                }

                executeVoiceCall();

                // Visual Toastr Notification with Re-Play Button
                if (typeof toastr !== 'undefined') {
                    toastr.success(
                        '📢 <strong>Panggilan Selesai:</strong> Nomor antrean <strong>' + qNo + ' (' + pName + ')</strong> telah dipanggil dengan ucapan terima kasih.<br><button class="btn btn-xs btn-light mt-1 font-weight-bold" id="btn-replay-finish-voice"><i class="fas fa-volume-high mr-1"></i> Putar Ulang Panggilan</button>',
                        'Penyerahan Obat Selesai',
                        { timeOut: 10000, closeButton: true }
                    );

                    $(document).on('click', '#btn-replay-finish-voice', function(e) {
                        e.preventDefault();
                        executeVoiceCall();
                    });
                }
            }, 300);
        <?php endif; endif; ?>

        // Perluas / Normal Workspace Resep
        $('#btn-toggle-expand-workspace').on('click', function() {
            const $qCol = $('#resep-queue-col');
            const $wCol = $('#resep-workspace-col');
            const isExpanded = $wCol.hasClass('col-12');
            if (isExpanded) {
                $qCol.show();
                $wCol.removeClass('col-12').addClass('col-lg-9 col-md-8');
                $(this).find('i').removeClass('fa-compress-alt').addClass('fa-expand-alt');
                $(this).find('span').text('Perluas');
            } else {
                $qCol.hide();
                $wCol.removeClass('col-lg-9 col-md-8').addClass('col-12');
                $(this).find('i').removeClass('fa-expand-alt').addClass('fa-compress-alt');
                $(this).find('span').text('Tampilkan Antrean');
            }
        });

        // Tahan / Pending dulu & Lanjutkan Resep
        $('#btn-hold-prescription').on('click', function() {
            const prescId = $('#modal-prescription-id').val();
            if (!prescId) return;
            if (!confirm('Alihkan resep ini ke daftar Pending / Ditahan dulu?')) return;
            $.post('<?= base_url('apotek/hold-prescription') ?>', {
                '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').first().val(),
                prescription_id: prescId,
                resume: 0
            }, function(res) {
                if (res && res.status === 'success') {
                    location.reload();
                } else {
                    alert((res && res.message) ? res.message : 'Gagal menahan resep.');
                }
            }, 'json');
        });

        $(document).on('click', '.btn-resume-prescription', function() {
            const prescId = $(this).attr('data-id');
            $.post('<?= base_url('apotek/hold-prescription') ?>', {
                '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').first().val(),
                prescription_id: prescId,
                resume: 1
            }, function(res) {
                if (res && res.status === 'success') {
                    location.reload();
                } else {
                    alert((res && res.message) ? res.message : 'Gagal melanjutkan resep.');
                }
            }, 'json');
        });

        // Hapus Resep (tidak jadi diberikan / akan diresepkan ulang)
        function handleDeletePrescription(prescId) {
            if (!prescId) return;
            if (!confirm('Hapus resep ini dari antrean farmasi? (Gunakan jika tidak jadi diberikan atau akan diresepkan ulang oleh dokter)')) return;
            $.post('<?= base_url('apotek/delete-prescription') ?>', {
                '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').first().val(),
                prescription_id: prescId
            }, function(res) {
                if (res && res.status === 'success') {
                    location.reload();
                } else {
                    alert((res && res.message) ? res.message : 'Gagal menghapus resep.');
                }
            }, 'json');
        }

        $('#btn-delete-prescription').on('click', function() {
            handleDeletePrescription($('#modal-prescription-id').val());
        });

        $(document).on('click', '.btn-delete-prescription-row', function() {
            handleDeletePrescription($(this).attr('data-id'));
        });

        // Kembalikan resep ke Dokter untuk Tinjau & Revisi
        function openReturnToDoctorModal(prescId, patientName, visitNo) {
            if (!prescId) return;
            $('#rtn-prescription-id').val(prescId);
            $('#rtn-patient-info').html('<strong>' + $('<div>').text(patientName || 'Pasien').html() + '</strong> &bull; No. Kunjungan: <span class="badge badge-secondary">' + $('<div>').text(visitNo || '-').html() + '</span>');
            $('#rtn-revision-note').val('');
            $('#modalReturnToDoctor').modal('show');
            setTimeout(function() { $('#rtn-revision-note').focus(); }, 250);
        }

        $('#btn-return-to-doctor').on('click', function() {
            openReturnToDoctorModal(
                $('#modal-prescription-id').val(),
                $('#lbl-patient').text().trim(),
                $('#lbl-visit').text().trim()
            );
        });

        $(document).on('click', '.btn-return-doctor-row', function() {
            openReturnToDoctorModal(
                $(this).attr('data-id'),
                $(this).attr('data-name'),
                $(this).attr('data-visit')
            );
        });

        $(document).on('click', '.btn-preset-rev-note', function() {
            const text = $(this).attr('data-note') || $(this).text().trim();
            const cur = $('#rtn-revision-note').val().trim();
            $('#rtn-revision-note').val(cur ? (cur + '; ' + text) : text).focus();
        });

        $('#btn-confirm-return-doctor').on('click', function() {
            const prescId = $('#rtn-prescription-id').val();
            const note = $('#rtn-revision-note').val().trim();
            if (!note) {
                alert('Mohon isi catatan / alasan revisi agar dokter mengetahui bagian resep yang perlu ditinjau.');
                $('#rtn-revision-note').focus();
                return;
            }
            const $btn = $(this);
            const origHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Mengirim ke Dokter...');

            $.ajax({
                url: '<?= base_url('apotek/return-to-doctor') ?>',
                type: 'POST',
                data: {
                    '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').first().val(),
                    prescription_id: prescId,
                    revision_note: note
                },
                dataType: 'json',
                success: function(res) {
                    if (res && res.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(res.csrf_hash);
                    }
                    if (res && res.status === 'success') {
                        $('#modalReturnToDoctor').modal('hide');
                        if (typeof toastr !== 'undefined') toastr.success(res.message);
                        location.reload();
                    } else {
                        alert((res && res.message) ? res.message : 'Gagal mengembalikan resep ke dokter.');
                        $btn.prop('disabled', false).html(origHtml);
                    }
                },
                error: function(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(xhr.responseJSON.csrf_hash);
                    }
                    alert((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan server.');
                    $btn.prop('disabled', false).html(origHtml);
                }
            });
        });

        // Zoom gambar resep racik dokter (dari panel aktif maupun arsip riwayat)
        $(document).on('click', '#btn-zoom-racik, #racik-image-preview, .btn-view-racik-archive', function() {
            const src = $(this).attr('data-img') || $('#racik-image-preview').attr('src');
            if (!src) return;
            $('#zoom-racik-img').attr('src', src);
            $('#modalZoomRacik').modal('show');
        });

        // Edit & Hapus item rincian resep (fleksibel koreksi jika salah input)
        $(document).on('click', '.btn-edit-presc-item', function() {
            const id = $(this).attr('data-detail-id');
            const medId = $(this).attr('data-med-id');
            const $box = $('#edit-box-' + id);
            const $sel = $box.find('.edit-item-med');
            if ($sel.children().length === 0) {
                $sel.html(racikMedOptionsHtml);
            }
            $sel.val(String(medId));
            $box.slideToggle(150);
        });

        $(document).on('click', '.btn-cancel-edit-presc-item', function() {
            $('#edit-box-' + $(this).attr('data-detail-id')).slideUp(150);
        });

        $(document).on('click', '.btn-save-edit-presc-item', function() {
            const detailId = $(this).attr('data-detail-id');
            const prescId  = $('#modal-prescription-id').val();
            const $box     = $('#edit-box-' + detailId);
            const medId    = $box.find('.edit-item-med').val();
            const qty      = parseInt($box.find('.edit-item-qty').val(), 10) || 1;
            const dosage   = $box.find('.edit-item-dosage').val() || '-';
            const $btn     = $(this);
            $btn.prop('disabled', true);

            $.ajax({
                url: '<?= base_url('apotek/update-prescription-item') ?>',
                type: 'POST',
                data: {
                    '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').first().val(),
                    detail_id: detailId,
                    medicine_id: medId,
                    qty: qty,
                    dosage: dosage
                },
                dataType: 'json',
                success: function(res) {
                    if (res && res.csrf_hash) $('input[name="<?= csrf_token() ?>"]').val(res.csrf_hash);
                    if (res && res.status === 'success') {
                        if (!window.prescriptionDetails) window.prescriptionDetails = {};
                        window.prescriptionDetails[prescId] = res.details || [];
                        renderMedicineRows(res.details || []);
                        if (typeof toastr !== 'undefined') toastr.success(res.message);
                    } else {
                        alert((res && res.message) ? res.message : 'Gagal memperbarui item.');
                    }
                },
                error: function(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.csrf_hash) $('input[name="<?= csrf_token() ?>"]').val(xhr.responseJSON.csrf_hash);
                    alert((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan server.');
                },
                complete: function() { $btn.prop('disabled', false); }
            });
        });

        $(document).on('click', '.btn-delete-presc-item', function() {
            if (!confirm('Hapus item obat ini dari resep?')) return;
            const detailId = $(this).attr('data-detail-id');
            const prescId  = $('#modal-prescription-id').val();
            $.ajax({
                url: '<?= base_url('apotek/delete-prescription-item') ?>',
                type: 'POST',
                data: {
                    '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').first().val(),
                    detail_id: detailId
                },
                dataType: 'json',
                success: function(res) {
                    if (res && res.csrf_hash) $('input[name="<?= csrf_token() ?>"]').val(res.csrf_hash);
                    if (res && res.status === 'success') {
                        if (!window.prescriptionDetails) window.prescriptionDetails = {};
                        window.prescriptionDetails[prescId] = res.details || [];
                        renderMedicineRows(res.details || []);
                        if (typeof toastr !== 'undefined') toastr.success(res.message);
                    } else {
                        alert((res && res.message) ? res.message : 'Gagal menghapus item.');
                    }
                },
                error: function(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.csrf_hash) $('input[name="<?= csrf_token() ?>"]').val(xhr.responseJSON.csrf_hash);
                    alert((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan server.');
                }
            });
        });

        // Tambah & hitung baris bahan obat racik (multi-baris)
        var racikMedOptionsHtml = $('#racik-rows-table .racik-med-select').first().html() || '';

        function recalcRacikRows() {
            let grand = 0;
            $('#racik-rows-table tbody .racik-input-row').each(function() {
                const price = parseFloat($(this).find('.racik-med-select option:selected').attr('data-price')) || 0;
                const qty   = Math.max(1, parseInt($(this).find('.racik-qty-input').val(), 10) || 1);
                const sub   = price * qty;
                $(this).find('.racik-row-subtotal').text('Rp ' + sub.toLocaleString('id-ID'));
                grand += sub;
            });
            $('#lbl-racik-total-price').text('Rp ' + grand.toLocaleString('id-ID'));
        }

        $('#btn-add-racik-row').on('click', function() {
            const newRow = `
                <tr class="racik-input-row">
                    <td>
                        <select class="form-control form-control-sm no-select2 font-weight-bold racik-med-select">${racikMedOptionsHtml}</select>
                    </td>
                    <td>
                        <input type="number" class="form-control form-control-sm text-center font-weight-bold racik-qty-input" min="1" value="1">
                    </td>
                    <td class="text-right font-weight-bold text-teal racik-row-subtotal" style="vertical-align: middle; font-size: 12px;">Rp 0</td>
                    <td class="text-center" style="vertical-align: middle;">
                        <button type="button" class="btn btn-xs btn-outline-danger btn-remove-racik-row" title="Hapus Baris"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>`;
            $('#racik-rows-table tbody').append(newRow);
        });

        $(document).on('click', '.btn-remove-racik-row', function() {
            if ($('#racik-rows-table tbody .racik-input-row').length > 1) {
                $(this).closest('tr').remove();
            } else {
                const $r = $(this).closest('tr');
                $r.find('.racik-med-select').val('');
                $r.find('.racik-qty-input').val('1');
            }
            recalcRacikRows();
        });

        $(document).on('change input', '#racik-rows-table .racik-med-select, #racik-rows-table .racik-qty-input', recalcRacikRows);

        // Simpan seluruh baris bahan/obat racik sekaligus ke rincian resep
        $('#btn-add-racik-item').on('click', function() {
            const prescId = $('#modal-prescription-id').val();
            const dosage  = $('#racik-add-dosage').val() || 'Racikan sesuai resep dokter';
            const items   = [];
            $('#racik-rows-table tbody .racik-input-row').each(function() {
                const medId = $(this).find('.racik-med-select').val();
                const qty   = parseInt($(this).find('.racik-qty-input').val(), 10) || 1;
                if (medId) {
                    items.push({ medicine_id: medId, qty: qty });
                }
            });
            if (!prescId || items.length === 0) {
                alert('Pilih minimal 1 obat/bahan racik terlebih dahulu.');
                return;
            }
            const $btn = $(this);
            const origHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

            $.ajax({
                url: '<?= base_url('apotek/add-racik-item') ?>',
                type: 'POST',
                data: {
                    '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').first().val(),
                    prescription_id: prescId,
                    dosage: dosage,
                    items: items
                },
                dataType: 'json',
                success: function(res) {
                    if (res && res.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(res.csrf_hash);
                    }
                    if (res && res.status === 'success') {
                        if (!window.prescriptionDetails) window.prescriptionDetails = {};
                        window.prescriptionDetails[prescId] = res.details || [];
                        renderMedicineRows(res.details || []);
                        // Reset ke 1 baris kosong
                        const $tbody = $('#racik-rows-table tbody');
                        $tbody.find('.racik-input-row:not(:first)').remove();
                        $tbody.find('.racik-med-select').val('');
                        $tbody.find('.racik-qty-input').val('1');
                        recalcRacikRows();
                        $('#racik-panel-body').slideUp(150);
                        $('#btn-toggle-racik-collapse').find('i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                        $('#btn-toggle-racik-collapse').find('span').text('Buka Racik');
                        if (typeof toastr !== 'undefined') toastr.success(res.message);
                    } else {
                        alert((res && res.message) ? res.message : 'Gagal menambahkan obat racik.');
                    }
                },
                error: function(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(xhr.responseJSON.csrf_hash);
                    }
                    alert((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan server.');
                },
                complete: function() {
                    $btn.prop('disabled', false).html(origHtml);
                }
            });
        });

        // Otomatis pilih antrean pertama saat halaman dibuka
        if (window.location.hash !== '#riwayat' && $('#presc-list .presc-item').length > 0) {
            window.selectPrescriptionItem($('#presc-list .presc-item').first());
        }
    });
</script>

<!-- Modal Kembalikan Resep ke Dokter untuk Tinjau & Revisi -->
<div class="modal fade" id="modalReturnToDoctor" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header py-2.5 border-bottom">
                <h6 class="modal-title font-weight-bold mb-0">
                    <i class="fas fa-undo-alt text-info mr-1"></i> Kembalikan Resep ke Dokter (Tinjau &amp; Revisi)
                </h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
            </div>
            <div class="modal-body p-3">
                <input type="hidden" id="rtn-prescription-id">
                <div class="rtn-info-pill px-3 py-2 mb-3 text-xs">
                    <div class="text-muted mb-0.5">Pasien / Kunjungan:</div>
                    <div id="rtn-patient-info">-</div>
                </div>
                <div class="mb-2">
                    <label class="text-xs font-weight-bold d-block mb-1">Alasan Cepat (Klik untuk Mengisi):</label>
                    <div class="d-flex flex-wrap" style="gap: 5px;">
                        <button type="button" class="btn btn-xs btn-outline-secondary btn-preset-rev-note" data-note="Stok obat kosong, mohon alternatif pengganti">Stok Kosong / Pengganti</button>
                        <button type="button" class="btn btn-xs btn-outline-secondary btn-preset-rev-note" data-note="Mohon konfirmasi dosis & aturan pakai">Konfirmasi Dosis</button>
                        <button type="button" class="btn btn-xs btn-outline-secondary btn-preset-rev-note" data-note="Tulisan resep racik kurang jelas">Racik Kurang Jelas</button>
                        <button type="button" class="btn btn-xs btn-outline-secondary btn-preset-rev-note" data-note="Potensi alergi / interaksi obat pada pasien">Cek Alergi / Interaksi</button>
                    </div>
                </div>
                <div class="form-group mb-2">
                    <label class="text-xs font-weight-bold" for="rtn-revision-note">Catatan Revisi untuk Dokter <span class="text-danger">*</span></label>
                    <textarea id="rtn-revision-note" class="form-control form-control-sm" rows="3" placeholder="Tuliskan catatan / bagian resep yang perlu ditinjau atau direvisi oleh dokter..."></textarea>
                </div>
                <small class="text-muted d-block" style="font-size: 11px;">
                    <i class="fas fa-info-circle text-info mr-1"></i> Resep akan dipindahkan keluar dari antrean Apotek dan muncul kembali di daftar <strong>SOAP Dokter</strong> lengkap dengan catatan ini serta isi resep sebelumnya.
                </small>
            </div>
            <div class="modal-footer py-2 border-top d-flex justify-content-between">
                <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold" data-dismiss="modal">Batal</button>
                <button type="button" id="btn-confirm-return-doctor" class="btn btn-sm btn-info font-weight-bold text-white">
                    <i class="fas fa-paper-plane mr-1"></i> Kembalikan ke SOAP Dokter
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Zoom Gambar Resep Racik -->
<div class="modal fade" id="modalZoomRacik" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title font-weight-bold mb-0"><i class="fas fa-pen-nib text-teal mr-1"></i> Resep Obat Racik Dokter</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
            </div>
            <div class="modal-body text-center p-3" style="background: #fffefb; max-height: 82vh; overflow-y: auto;">
                <img id="zoom-racik-img" src="" alt="Resep Racik Dokter" style="width: 100%; height: auto; display: block; margin: 0 auto;">
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
