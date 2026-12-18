<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Quick Flash Card for Newly Registered Patient -->
    <?php 
        $regPatient = session()->getFlashdata('registered_patient');
        $regId = $regPatient['id'] ?? session()->getFlashdata('last_registered_patient_id');
        $regName = $regPatient['name'] ?? session()->getFlashdata('last_registered_patient_name');
        $regRm = $regPatient['no_rm'] ?? session()->getFlashdata('last_registered_patient_rm');
    ?>
    <?php if ($regId): ?>
        <div class="col-md-12 mb-3">
            <div class="card p-3" style="background:#ffffff; border:1px solid #b8b8b8; border-left:5px solid #0d9f4f; border-radius:4px; box-shadow:none;">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="d-flex align-items-center mb-2 mb-md-0">
                        <span class="d-inline-flex align-items-center justify-content-center mr-3" style="background:#e6f4ea; color:#076e34; width:38px; height:38px; border-radius:50%; font-size:18px; flex-shrink:0;">
                            <i class="fas fa-id-card"></i>
                        </span>
                        <div>
                            <div class="d-flex align-items-center mb-1">
                                <h6 class="font-weight-bold text-dark mb-0 mr-2" style="font-size:15px;">Pasien Baru Berhasil Terdaftar!</h6>
                                <span class="badge badge-dark px-2 py-1 font-weight-bold" style="font-size:12px;">
                                    <?= esc($regRm) ?>
                                </span>
                            </div>
                            <span class="text-secondary text-xs">
                                Pasien atas nama <strong><?= esc($regName) ?></strong> siap dicetak kartu identitasnya atau dibagikan ke WhatsApp.
                            </span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mt-2 mt-md-0">
                        <button type="button" 
                                class="btn btn-warning btn-sm font-weight-bold text-dark btn-visit mr-2 shadow-sm" 
                                data-id="<?= esc($regId) ?>" 
                                data-name="<?= esc($regName) ?>" 
                                data-rm="<?= esc($regRm) ?>" 
                                data-toggle="modal" 
                                data-target="#visitModal">
                            <i class="fas fa-calendar-plus mr-1"></i> Daftarkan Kunjungan & Antrean
                        </button>
                        <a href="<?= base_url('klinik/kartu-pasien/' . $regId) ?>" class="btn btn-outline-teal btn-sm font-weight-bold">
                            <i class="fas fa-id-card mr-1"></i> Kartu Pasien (JPG / WA)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Quick Flash Card & Thermal Ticket Preview for Newly Registered Visit -->
    <?php if (session()->getFlashdata('visit_ticket')): ?>
        <?php $vt = session()->getFlashdata('visit_ticket'); ?>
        <div class="col-md-12 mb-3">
            <div class="card p-3" style="background:#ffffff; border:1px solid #b8b8b8; border-left:5px solid #0d9488; border-radius:4px; box-shadow:none;">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div class="d-flex align-items-center mb-2 mb-md-0">
                        <span class="d-inline-flex align-items-center justify-content-center mr-3" style="background:#e6fffa; color:#0d9488; width:44px; height:44px; border-radius:50%; font-size:22px; flex-shrink:0;">
                            <i class="fas fa-ticket-alt"></i>
                        </span>
                        <div>
                            <div class="d-flex align-items-center mb-1 flex-wrap" style="gap:6px;">
                                <h6 class="font-weight-bold text-dark mb-0" style="font-size:15px;">Kunjungan Berhasil Didaftarkan!</h6>
                                <span class="badge badge-teal px-2 py-1 font-weight-bold" style="font-size:13px; background:#0d9488; color:#ffffff;">
                                    Antrean: <?= esc($vt['queue_no']) ?>
                                </span>
                                <span class="badge badge-secondary px-2 py-0.5 font-weight-bold" style="font-size:11px;">
                                    <?= esc($vt['no_visit']) ?>
                                </span>
                            </div>
                            <span class="text-secondary text-xs">
                                Pasien: <strong><?= esc($vt['patient_name']) ?></strong> (RM: <?= esc($vt['patient_rm']) ?>) &bull; 
                                Tujuan: <strong><?= esc($vt['poly_name']) ?></strong> &bull; 
                                Dokter: <strong><?= esc($vt['doctor_name']) ?></strong>
                            </span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mt-2 mt-md-0" style="gap:6px;">
                        <button type="button" class="btn btn-teal btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#modalQueueTicket">
                            <i class="fas fa-print mr-1"></i> Cetak Tiket Antrean (58/80mm)
                        </button>
                        <?php if (!empty($vt['patient_phone'])): ?>
                            <?php 
                                $cleanPhone = preg_replace('/[^0-9]/', '', $vt['patient_phone']);
                                if (str_starts_with($cleanPhone, '0')) {
                                    $cleanPhone = '62' . substr($cleanPhone, 1);
                                }
                                $clinicName = clinic_setting('clinic_name', 'Gitria Klinik');
                                $waMsg = rawurlencode("*TIKET ANTREAN PASIEN*\n{$clinicName}\n\n" .
                                    "Halo Bpk/Ibu *" . $vt['patient_name'] . "*,\n" .
                                    "Kunjungan Anda berhasil didaftarkan.\n\n" .
                                    "• *No. Antrean:* " . $vt['queue_no'] . "\n" .
                                    "• *No. Registrasi:* " . $vt['no_visit'] . "\n" .
                                    "• *No. Rekam Medis:* " . $vt['patient_rm'] . "\n" .
                                    "• *Layanan/Poli:* " . $vt['poly_name'] . "\n" .
                                    "• *Dokter Pemeriksa:* " . $vt['doctor_name'] . "\n" .
                                    "• *Ruangan:* " . ($vt['room_name'] ?? '-') . "\n" .
                                    "• *Metode Bayar:* " . strtoupper($vt['payment_method'] ?? 'Umum') . "\n\n" .
                                    "Silakan menunggu di ruang tunggu hingga nomor antrean Anda dipanggil.\n" .
                                    "Terima kasih atas kepercayaan Anda.");
                            ?>
                            <a href="https://wa.me/<?= $cleanPhone ?>?text=<?= $waMsg ?>" target="_blank" class="btn btn-outline-success btn-sm font-weight-bold" title="Kirim Tiket ke WhatsApp Pasien">
                                <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- STREAMLINED WORKSPACE RIBBON: METRIK CEPAT & STATUS ONLINE (SLIM & FOCUSED) -->
    <div class="col-12 mb-3">
        <div class="card border-0 shadow-sm p-2 px-3 bg-white" style="border-radius: 8px;">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center" style="gap: 10px;">
                
                <!-- Quick Stats Mini Chips -->
                <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                    <div class="d-inline-flex align-items-center px-2.5 py-1 rounded bg-light border text-xs">
                        <i class="fas fa-users text-teal mr-1.5"></i>
                        <span class="text-muted mr-1">Total Pasien:</span>
                        <strong class="text-dark font-weight-bold"><?= number_format($totalPatients ?? 0, 0, ',', '.') ?></strong>
                    </div>
                    <div class="d-inline-flex align-items-center px-2.5 py-1 rounded bg-light border text-xs">
                        <i class="fas fa-hospital-user text-info mr-1.5"></i>
                        <span class="text-muted mr-1">Kunjungan Hari Ini:</span>
                        <strong class="text-dark font-weight-bold"><?= number_format($totalTodayVisits ?? 0, 0, ',', '.') ?></strong>
                    </div>
                    <div class="d-inline-flex align-items-center px-2.5 py-1 rounded bg-light border text-xs">
                        <i class="fas fa-clock-rotate-left text-warning mr-1.5"></i>
                        <span class="text-muted mr-1">Antrean Aktif:</span>
                        <strong class="text-warning font-weight-bold" id="stat-active-queue"><?= count($todayQueues ?? []) ?></strong>
                    </div>
                    <div class="d-inline-flex align-items-center px-2.5 py-1 rounded bg-light border text-xs">
                        <i class="fas fa-circle-check text-success mr-1.5"></i>
                        <span class="text-muted mr-1">Selesai:</span>
                        <strong class="text-success font-weight-bold"><?= number_format($totalCompletedVisits ?? 0, 0, ',', '.') ?></strong>
                    </div>
                </div>

                <!-- Status Pendaftaran Online & Quick Actions -->
                <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                    <div class="d-inline-flex align-items-center text-xs" id="badge-online-reg-wrapper">
                        <span class="text-muted mr-1.5 d-none d-sm-inline"><i class="fas fa-globe text-teal mr-1"></i> Form Online:</span>
                        <?php if (is_online_registration_open()): ?>
                            <span class="badge badge-success px-2 py-1 font-weight-bold" id="badge-online-reg-status" title="Jam Buka: <?= esc(clinic_setting('online_registration_open_time', '06:00')) ?> - <?= esc(clinic_setting('online_registration_close_time', '21:00')) ?> WITA">
                                <i class="fas fa-check-circle mr-0.5"></i> BUKA (<?= esc(clinic_setting('online_registration_open_time', '06:00')) ?>-<?= esc(clinic_setting('online_registration_close_time', '21:00')) ?>)
                            </span>
                        <?php else: ?>
                            <span class="badge badge-danger px-2 py-1 font-weight-bold" id="badge-online-reg-status">
                                <i class="fas fa-ban mr-0.5"></i> TUTUP
                            </span>
                        <?php endif; ?>
                    </div>

                    <form action="<?= base_url('klinik/toggle-online-registration') ?>" method="post" class="d-inline mb-0">
                        <?= csrf_field() ?>
                        <?php if (clinic_setting('online_registration_active', 'true') === 'true'): ?>
                            <input type="hidden" name="status" value="false">
                            <button type="submit" class="btn btn-outline-danger btn-xs font-weight-bold" title="Tutup Pendaftaran Online Sekarang">
                                <i class="fas fa-power-off"></i>
                            </button>
                        <?php else: ?>
                            <input type="hidden" name="status" value="true">
                            <button type="submit" class="btn btn-success btn-xs font-weight-bold" title="Buka Pendaftaran Online Sekarang">
                                <i class="fas fa-play"></i>
                            </button>
                        <?php endif; ?>
                    </form>

                    <button type="button" class="btn btn-outline-teal btn-xs font-weight-bold" data-toggle="modal" data-target="#modalSopAdmisi" title="Lihat Petunjuk SOP Admisi & Sinkronisasi RME">
                        <i class="fas fa-book-medical mr-1"></i> Panduan SOP
                    </button>
                    <button type="button" class="btn btn-teal btn-xs font-weight-bold shadow-xs" id="btnOpenPendaftaranDrawer" title="Buka Pengaturan Terpusat Modul Pendaftaran & Antrean">
                        <i class="fas fa-sliders mr-1"></i> Pengaturan Modul
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- KOLOM KIRI (col-lg-9): Data Pasien Terdaftar (MAIN WORKSPACE AREA) -->
    <div class="col-lg-9 col-xl-9 mb-3">
        <div class="card card-outline card-teal shadow-sm h-100" style="border-radius: 8px;">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap bg-white border-bottom py-2.5">
                <div>
                    <h3 class="card-title font-weight-bold text-dark mb-0" style="font-size: 15px;">
                        <i class="fas fa-users text-teal mr-1"></i> Direktori Data Pasien Terdaftar
                    </h3>
                </div>
                <div class="card-tools no-compact ml-auto mt-2 mt-sm-0 d-flex align-items-center flex-wrap" style="gap: 6px;">
                    <button type="button" class="btn btn-outline-secondary btn-sm font-weight-bold" data-toggle="modal" data-target="#modalExportPasien" title="Ekspor Database atau Cetak Laporan Pasien">
                        <i class="fas fa-file-export mr-1"></i> Ekspor / Laporan
                    </button>
                    <button type="button" class="btn btn-outline-teal btn-sm font-weight-bold btn-new-visit-standalone" data-toggle="modal" data-target="#visitModal" title="Daftarkan Kunjungan & Antrean Pasien">
                        <i class="fas fa-ticket-alt mr-1"></i> Registrasi Kunjungan Baru
                    </button>
                    <button type="button" class="btn btn-teal btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#registerPatientModal" style="background:#0d9488; color:#ffffff;">
                        <i class="fas fa-user-plus mr-1"></i> Registrasi Pasien Baru
                    </button>
                </div>
            </div>
            <div class="card-body p-2 p-md-3">
                <div class="table-responsive">
                    <table id="table-patients" class="table table-bordered datatable-serverside dt-responsive nowrap w-100" style="width: 100%;">
                        <thead>
                            <tr>
                                <th style="width: 90px;">No RM</th>
                                <th style="width: 120px;">NIK</th>
                                <th>Nama Pasien</th>
                                <th style="width: 45px;" class="text-center">Gender</th>
                                <th>WhatsApp</th>
                                <th>Alamat</th>
                                <th style="width: 240px;" class="text-center">Aksi</th>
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

    <!-- KOLOM KANAN SIDEBAR (col-lg-3): Monitoring Antrean Pasien Hari Ini (Compact Widget) -->
    <div class="col-lg-3 col-xl-3 mb-3">
        <div class="card card-outline card-teal shadow-sm h-100" style="border-radius: 8px;">
            <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom py-2 px-3">
                <h3 class="card-title font-weight-bold text-dark mb-0" style="font-size: 13px;">
                    <i class="fas fa-tv text-teal mr-1"></i> Monitoring Antrean
                </h3>
                <div class="card-tools ml-auto d-flex align-items-center" style="gap: 4px;">
                    <span class="badge badge-teal font-weight-bold" id="sidebar-queue-count" style="background:#0d9488; color:#ffffff; font-size:10.5px; padding: 3px 6px;"><?= count($todayQueues ?? []) ?> Aktif</span>
                </div>
            </div>
            <!-- Tab Toggle: Aktif vs Riwayat Ditutup -->
            <div class="px-2 pt-1.5 pb-1 border-bottom" style="background: rgba(255, 254, 251, 0.25);">
                <ul class="nav nav-pills nav-fill" id="queueMonitorTabs" role="tablist" style="gap: 4px;">
                    <li class="nav-item">
                        <a class="nav-link active py-1 px-2 font-weight-bold" id="tab-queue-active" data-toggle="pill" href="#pane-queue-active" role="tab" style="font-size: 11px;">
                            <i class="fas fa-clock mr-1"></i> Aktif (<?= count($todayQueues ?? []) ?>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-1 px-2 font-weight-bold" id="tab-queue-history" data-toggle="pill" href="#pane-queue-history" role="tab" style="font-size: 11px;">
                            <i class="fas fa-history mr-1"></i> Riwayat (<span id="closed-queue-count"><?= count($closedQueues ?? []) ?></span>)
                        </a>
                    </li>
                </ul>
            </div>
            <!-- Quick search in sidebar queue -->
            <div class="p-1.5 border-bottom bg-light">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-white border-right-0 px-2" style="font-size: 11px;"><i class="fas fa-search text-muted"></i></span>
                    </div>
                    <input type="text" id="pendaftaran-queue-search" class="form-control border-left-0 py-0" style="font-size: 11.5px; height: 28px;" placeholder="Cari nama / No RM / tiket...">
                </div>
            </div>
            <div class="card-body p-0" style="max-height: 520px; overflow-y: auto;">
                <div class="tab-content">
                <div class="tab-pane fade show active" id="pane-queue-active" role="tabpanel">
                <div class="list-group list-group-flush" id="live-pendaftaran-antrean-body">
                    <?php if (empty($todayQueues)): ?>
                        <div class="text-center text-muted p-3" id="empty-queue-placeholder">
                            <i class="fas fa-ticket-alt fa-lg mb-1 text-secondary"></i>
                            <p class="mb-0 text-xs">Belum ada antrean hari ini.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($todayQueues as $idx => $q): ?>
                            <?php 
                                $tier = strtolower($q->membership_tier ?? 'regular'); 
                                $targetName = ($q->visit_type === 'tindakan') ? ($q->tindakan_name ?? 'Tindakan') : ($q->polyclinic_name ?? 'Poli');
                                $status = strtolower($q->status ?? 'waiting');
                                $statusBadge = [
                                    'waiting' => ['secondary', 'Menunggu'],
                                    'called' => ['primary', 'Dipanggil'],
                                    'examining' => ['info', 'Diperiksa'],
                                    'triage' => ['warning', 'Triage'],
                                    'completed' => ['success', 'Selesai'],
                                    'no-show' => ['warning', 'Lewat'],
                                    'cancelled' => ['danger', 'Batal']
                                ][$status] ?? ['secondary', strtoupper($status)];
                            ?>
                            <div class="list-group-item p-2 px-2.5 border-bottom sidebar-queue-item" style="font-size: 11.5px;" data-search="<?= strtolower(esc($q->patient_name . ' ' . ($q->no_rm ?? '') . ' ' . $q->queue_no)) ?>">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="d-flex align-items-center text-truncate pr-1">
                                        <span class="badge badge-light border text-muted font-weight-bold mr-1" style="font-size:9.5px; padding: 2px 4px;" title="Urutan Kedatangan">#<?= esc($q->arrival_seq ?? ($idx+1)) ?></span>
                                        <?php if ($tier === 'vip' || $tier === 'platinum'): ?>
                                            <span class="badge badge-dark font-weight-bold mr-1" style="font-size: 10.5px; background:#0f172a; border: 1px solid #ffc107; color:#ffc107; padding: 2px 4px;"><i class="fas fa-gem mr-0.5"></i><?= esc($q->queue_no) ?></span>
                                        <?php elseif ($tier === 'gold'): ?>
                                            <span class="badge badge-warning text-dark font-weight-bold mr-1" style="font-size: 10.5px; background:#ffc107; padding: 2px 4px;"><i class="fas fa-crown mr-0.5"></i><?= esc($q->queue_no) ?></span>
                                        <?php else: ?>
                                            <span class="badge badge-teal font-weight-bold mr-1" style="background:#0d9488; color:#ffffff; font-size: 10.5px; padding: 2px 5px;"><?= esc($q->queue_no) ?></span>
                                        <?php endif; ?>
                                        <strong class="text-dark queue-patient-name text-truncate" style="max-width: 105px; font-size: 12px;"><?= esc($q->patient_name) ?></strong>
                                    </div>
                                    <span class="badge badge-<?= $statusBadge[0] ?> font-weight-bold" style="font-size: 8.5px; padding: 2px 4px;"><?= strtoupper($statusBadge[1]) ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-xs text-secondary mt-0.5" style="font-size: 10.5px;">
                                    <div class="text-truncate mr-1">
                                        <i class="fas fa-stethoscope text-teal mr-0.5"></i>
                                        <span class="font-weight-bold text-dark"><?= esc($targetName) ?></span> &bull; <span class="text-muted"><?= esc($q->doctor_name ?? 'Dokter') ?></span>
                                    </div>
                                    <button type="button" class="btn btn-xs btn-outline-danger p-0 px-1 border-0 btn-cancel-pendaftaran-queue ml-auto" data-id="<?= $q->visit_id ?>" data-name="<?= esc($q->patient_name) ?>" data-queue="<?= esc($q->queue_no) ?>" title="Batalkan Antrean" style="font-size: 10px;">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                </div><!-- /#pane-queue-active -->

                <!-- TAB 2: RIWAYAT TIKET ANTREAN (SELESAI / DITUTUP / BATAL) -->
                <div class="tab-pane fade" id="pane-queue-history" role="tabpanel">
                    <div class="p-1.5 border-bottom d-flex align-items-center justify-content-between" style="gap: 4px; background: rgba(255, 254, 251, 0.22);">
                        <span class="text-muted font-weight-bold" style="font-size: 10.5px;"><i class="far fa-calendar-alt mr-1"></i>Tanggal:</span>
                        <input type="date" id="queue-history-date" class="form-control form-control-sm" style="height: 25px; font-size: 11px; max-width: 140px;" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="list-group list-group-flush" id="closed-queue-history-body">
                        <?php if (empty($closedQueues)): ?>
                            <div class="text-center text-muted p-3">
                                <i class="fas fa-history fa-lg mb-1 text-secondary"></i>
                                <p class="mb-0 text-xs">Belum ada riwayat tiket ditutup pada tanggal ini.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($closedQueues as $cq): ?>
                                <?php
                                    $cqTarget = ($cq->visit_type === 'tindakan') ? ($cq->tindakan_name ?? 'Tindakan') : ($cq->polyclinic_name ?? 'Poli');
                                    $cqStatus = strtolower($cq->status ?? 'completed');
                                    $cqBadge = [
                                        'completed'    => ['success', 'Selesai'],
                                        'done'         => ['success', 'Selesai'],
                                        'finished'     => ['success', 'Selesai'],
                                        'closed'       => ['success', 'Tutup'],
                                        'cashier'      => ['info', 'Kasir'],
                                        'prescription' => ['primary', 'Resep'],
                                        'pharmacy'     => ['primary', 'Farmasi'],
                                        'cancelled'    => ['danger', 'Batal'],
                                    ][$cqStatus] ?? ['secondary', strtoupper($cqStatus)];
                                ?>
                                <div class="list-group-item p-2 px-2.5 border-bottom sidebar-queue-item" style="font-size: 11.5px;" data-search="<?= strtolower(esc($cq->patient_name . ' ' . ($cq->no_rm ?? '') . ' ' . $cq->queue_no)) ?>">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="d-flex align-items-center text-truncate pr-1">
                                            <span class="badge badge-secondary font-weight-bold mr-1" style="font-size: 10.5px; padding: 2px 5px;"><?= esc($cq->queue_no) ?></span>
                                            <strong class="text-dark text-truncate" style="max-width: 110px; font-size: 12px;"><?= esc($cq->patient_name) ?></strong>
                                        </div>
                                        <span class="badge badge-<?= $cqBadge[0] ?> font-weight-bold" style="font-size: 8.5px; padding: 2px 4px;"><?= strtoupper($cqBadge[1]) ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center text-xs text-secondary" style="font-size: 10.5px;">
                                        <div class="text-truncate mr-1">
                                            <span class="font-weight-bold text-dark"><?= esc($cqTarget) ?></span> &bull; <span class="text-muted"><?= esc($cq->no_rm ?? '-') ?></span>
                                        </div>
                                        <button type="button"
                                            class="btn btn-xs btn-outline-teal p-0 px-1.5 font-weight-bold btn-reprint-ticket"
                                            data-queue="<?= esc($cq->queue_no) ?>"
                                            data-poly="<?= esc($cqTarget) ?>"
                                            data-novisit="<?= esc($cq->no_visit ?? '-') ?>"
                                            data-rm="<?= esc($cq->no_rm ?? '-') ?>"
                                            data-name="<?= esc($cq->patient_name) ?>"
                                            data-doctor="<?= esc($cq->doctor_name ?? '-') ?>"
                                            data-room="<?= esc($cq->room_name ?? '-') ?>"
                                            data-payment="<?= esc($cq->payment_method ?? 'UMUM') ?>"
                                            data-time="<?= esc(substr((string)($cq->created_at ?? ''), 0, 16)) ?>"
                                            title="Lihat &amp; Cetak Ulang Tiket"
                                            style="font-size: 10px; flex-shrink: 0;">
                                            <i class="fas fa-print"></i> Tiket
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div><!-- /#pane-queue-history -->
                </div><!-- /.tab-content -->
            </div>
            <div class="card-footer bg-light p-1.5 text-center border-top">
                <a href="<?= base_url('klinik/antrean') ?>" class="btn btn-outline-teal btn-xs font-weight-bold btn-block py-1" style="font-size: 11px;">
                    <i class="fas fa-desktop mr-1"></i> Buka Layar Antrean Penuh
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Register Pasien Baru -->
<div class="modal fade modal-right-drawer" id="registerPatientModal" tabindex="-1" role="dialog" aria-labelledby="registerPatientModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h6 class="modal-title font-weight-bold mb-0" id="registerPatientModalLabel"><i class="fas fa-user-plus text-teal mr-1.5"></i> Register Pasien Baru</h6>
                    <small class="text-muted" style="font-size: 11px;">Pendaftaran data induk &amp; nomor rekam medis pasien baru</small>
                </div>
                <button type="button" class="btn btn-xs btn-outline-secondary" data-dismiss="modal" aria-label="Close" title="Tutup Panel">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="<?= base_url('klinik/pendaftaran') ?>" method="post">
                <input type="hidden" name="action" value="register_patient">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="drawer-section-box">
                        <div class="text-xs font-weight-bold text-teal text-uppercase mb-2">
                            <i class="fas fa-id-card mr-1"></i> 1. Identitas &amp; Kontak Pasien
                        </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>NIK Pasien <span class="text-danger">*</span></label>
                            <input type="text" name="nik" class="form-control" placeholder="16 digit NIK" required maxlength="16" minlength="16">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Nama Pasien" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="gender" class="form-control" required>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="place_of_birth" class="form-control" placeholder="Kota / Tempat Lahir" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>No. Telp / HP <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="Nomor Telepon / WhatsApp" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Nomor Kartu BPJS (Opsional)</label>
                            <input type="text" name="bpjs_number" class="form-control" placeholder="No. BPJS (Jika ada)">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Golongan Kartu Pasien <span class="text-danger">*</span></label>
                            <select name="membership_tier" class="form-control font-weight-bold" required>
                                <option value="regular" selected>🟢 Reguler (Standar)</option>
                                <option value="gold">🟡 Gold Member (Prioritas)</option>
                                <option value="vip">⚫ Platinum / VIP (Eksekutif)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Pekerjaan Pasien</label>
                            <input type="text" name="occupation" class="form-control" placeholder="Contoh: PNS, Swasta">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Agama</label>
                            <select name="religion" class="form-control">
                                <option value="Islam" selected>Islam</option>
                                <option value="Kristen Protestan">Kristen Protestan</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Golongan Darah</label>
                            <select name="blood_type" class="form-control">
                                <option value="-">- (Belum Tahu)</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="AB">AB</option>
                                <option value="O">O</option>
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Status Pernikahan</label>
                            <select name="marital_status" class="form-control">
                                <option value="Belum Menikah">Belum Menikah</option>
                                <option value="Menikah" selected>Menikah</option>
                                <option value="Cerai Hidup">Cerai Hidup</option>
                                <option value="Cerai Mati">Cerai Mati</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Alamat Domisili Pasien" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="text-danger font-weight-bold"><i class="fas fa-allergies mr-1"></i> Riwayat Alergi (Obat / Makanan)</label>
                            <input type="text" name="allergies" class="form-control border-danger" placeholder="Contoh: Alergi Amoxicillin, Seafood (Kosongkan jika tidak ada)">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Riwayat Penyakit Terdahulu (RPD)</label>
                            <input type="text" name="medical_history" class="form-control" placeholder="Contoh: Hipertensi, Asma, Diabetes">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Nama Kontak Darurat</label>
                            <input type="text" name="emergency_contact_name" class="form-control" placeholder="Nama Keluarga / Kerabat">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>No Telp Kontak Darurat</label>
                            <input type="text" name="emergency_contact_phone" class="form-control" placeholder="Nomor Telepon Kerabat">
                        </div>
                    </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-teal font-weight-bold"><i class="fas fa-save mr-1"></i> Simpan Data Pasien</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Data Pasien -->
<div class="modal fade" id="editPatientModal" tabindex="-1" role="dialog" aria-labelledby="editPatientModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-teal">
                <h5 class="modal-title font-weight-bold text-white" id="editPatientModalLabel"><i class="fas fa-user-edit mr-1"></i> Edit Data Pasien</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('klinik/pendaftaran') ?>" method="post">
                <input type="hidden" name="action" value="edit_patient">
                <input type="hidden" name="patient_id" id="edit-patient-id">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>NIK Pasien <span class="text-danger">*</span></label>
                            <input type="text" name="nik" id="edit-nik" class="form-control" required maxlength="16" minlength="16">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit-name" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="gender" id="edit-gender" class="form-control" required>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="place_of_birth" id="edit-pob" class="form-control" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" id="edit-dob" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>No. Telp / HP <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="edit-phone" class="form-control" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Nomor Kartu BPJS</label>
                            <input type="text" name="bpjs_number" id="edit-bpjs" class="form-control" placeholder="No. BPJS (Jika ada)">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Golongan Kartu Pasien <span class="text-danger">*</span></label>
                            <select name="membership_tier" id="edit-tier" class="form-control font-weight-bold" required>
                                <option value="regular">🟢 Reguler (Standar)</option>
                                <option value="gold">🟡 Gold Member (Prioritas)</option>
                                <option value="vip">⚫ Platinum / VIP (Eksekutif)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Pekerjaan Pasien</label>
                            <input type="text" name="occupation" id="edit-occupation" class="form-control" placeholder="Contoh: PNS, Swasta">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Agama</label>
                            <select name="religion" id="edit-religion" class="form-control">
                                <option value="Islam">Islam</option>
                                <option value="Kristen Protestan">Kristen Protestan</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Golongan Darah</label>
                            <select name="blood_type" id="edit-blood-type" class="form-control">
                                <option value="-">- (Belum Tahu)</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="AB">AB</option>
                                <option value="O">O</option>
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Status Pernikahan</label>
                            <select name="marital_status" id="edit-marital-status" class="form-control">
                                <option value="Belum Menikah">Belum Menikah</option>
                                <option value="Menikah">Menikah</option>
                                <option value="Cerai Hidup">Cerai Hidup</option>
                                <option value="Cerai Mati">Cerai Mati</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" id="edit-address" class="form-control" rows="2" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="text-danger font-weight-bold"><i class="fas fa-allergies mr-1"></i> Riwayat Alergi (Obat / Makanan)</label>
                            <input type="text" name="allergies" id="edit-allergies" class="form-control border-danger" placeholder="Riwayat Alergi Pasien">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Riwayat Penyakit Terdahulu (RPD)</label>
                            <input type="text" name="medical_history" id="edit-medical-history" class="form-control" placeholder="Riwayat Penyakit Terdahulu">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Nama Kontak Darurat</label>
                            <input type="text" name="emergency_contact_name" id="edit-emg-name" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>No Telp Kontak Darurat</label>
                            <input type="text" name="emergency_contact_phone" id="edit-emg-phone" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-teal font-weight-bold"><i class="fas fa-save mr-1"></i> Perbarui Data Pasien</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL DETAIL IDENTITAS & PROFIL LENGKAP PASIEN                            -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalPatientDetail" tabindex="-1" role="dialog" aria-labelledby="modalPatientDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-gradient-teal text-white py-3">
                <div class="d-flex align-items-center">
                    <div class="bg-white text-teal rounded-circle d-flex align-items-center justify-content-center mr-2.5 font-weight-bold" id="detail-patient-avatar" style="width: 38px; height: 38px; font-size: 16px;">
                        P
                    </div>
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0" id="detail-patient-name">Memuat Data Pasien...</h5>
                        <small class="text-white-50" id="detail-patient-sub">No. RM: - | NIK: -</small>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body p-0">
                <!-- Loading State -->
                <div id="detail-loading" class="text-center py-5">
                    <div class="spinner-border text-teal" role="status">
                        <span class="sr-only">Memuat...</span>
                    </div>
                    <p class="text-muted text-xs mt-2 mb-0">Mengambil data profil lengkap pasien...</p>
                </div>

                <!-- Detail Content -->
                <div id="detail-content" style="display: none;">
                    <!-- Hero Status Strip -->
                    <div class="bg-light px-4 py-2.5 border-bottom d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                        <div class="d-flex align-items-center" style="gap: 8px;">
                            <span class="badge badge-teal px-2.5 py-1 font-monospace" style="font-size: 12px;" id="detail-badge-rm">RM-000000</span>
                            <span class="badge badge-light border text-muted" id="detail-badge-tier">Reguler</span>
                            <span id="detail-badge-gender"></span>
                        </div>
                        <div class="text-xs text-muted">
                            <i class="fas fa-calendar-alt mr-1"></i> Terdaftar sejak: <strong id="detail-created-at" class="text-dark">-</strong>
                        </div>
                    </div>

                    <div class="p-4">
                        <div class="row">
                            <!-- Kolom Kiri: Biodata Sosial -->
                            <div class="col-md-6 border-right">
                                <h6 class="font-weight-bold text-teal text-xs border-bottom pb-1.5 mb-2 uppercase">
                                    <i class="fas fa-id-card text-teal mr-1"></i> Data Demografi &amp; Kependudukan
                                </h6>
                                <table class="table table-sm table-borderless text-xs mb-0">
                                    <tr>
                                        <td class="text-muted" style="width: 125px;">NIK Kependudukan</td>
                                        <td class="font-weight-bold font-monospace" id="detail-nik">: -</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Nama Lengkap</td>
                                        <td class="font-weight-bold" id="detail-name">: -</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Tempat, Tgl Lahir</td>
                                        <td id="detail-pob-dob">: -</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Usia Pasien</td>
                                        <td class="font-weight-bold" id="detail-age">: -</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Pekerjaan</td>
                                        <td class="font-weight-bold" id="detail-occupation">: -</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Agama</td>
                                        <td id="detail-religion">: -</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Golongan Darah</td>
                                        <td class="font-weight-bold text-danger" id="detail-blood-type">: -</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Status Pernikahan</td>
                                        <td id="detail-marital-status">: -</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">No. Kartu BPJS</td>
                                        <td id="detail-bpjs">: -</td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Kolom Kanan: Kontak & Peringatan Medis -->
                            <div class="col-md-6 pl-md-3">
                                <h6 class="font-weight-bold text-teal text-xs border-bottom pb-1.5 mb-2 uppercase">
                                    <i class="fas fa-map-marker-alt text-teal mr-1"></i> Kontak &amp; Domisili
                                </h6>
                                <table class="table table-sm table-borderless text-xs mb-3">
                                    <tr>
                                        <td class="text-muted" style="width: 125px;">No. HP / WhatsApp</td>
                                        <td id="detail-phone">: -</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Alamat Domisili</td>
                                        <td id="detail-address">: -</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Kontak Darurat</td>
                                        <td id="detail-emg">: -</td>
                                    </tr>
                                </table>

                                <h6 class="font-weight-bold text-danger text-xs border-bottom pb-1.5 mb-2 uppercase">
                                    <i class="fas fa-shield-virus text-danger mr-1"></i> Peringatan Klinis
                                </h6>
                                <div class="p-2 rounded bg-danger-light border border-danger mb-2 text-xs">
                                    <strong class="text-danger d-block mb-0.5"><i class="fas fa-allergies mr-1"></i> Riwayat Alergi:</strong>
                                    <div id="detail-allergies" class="font-weight-bold text-danger">-</div>
                                </div>
                                <div class="p-2 rounded bg-light border text-xs">
                                    <strong class="text-secondary d-block mb-0.5"><i class="fas fa-file-medical-alt mr-1"></i> Riwayat Penyakit Terdahulu (RPD):</strong>
                                    <div id="detail-medical-history" class="text-dark">-</div>
                                </div>
                            </div>
                        </div>

                        <!-- Ringkasan Statistik Cepat Pasien -->
                        <div class="row mt-3 pt-2 border-top">
                            <div class="col-4 text-center border-right">
                                <small class="text-muted text-xs d-block">Total Kunjungan</small>
                                <strong class="text-teal" style="font-size: 15px;" id="detail-count-visits">0</strong>
                                <small class="text-muted d-block" style="font-size: 10px;">Pemeriksaan</small>
                            </div>
                            <div class="col-4 text-center border-right">
                                <small class="text-muted text-xs d-block">Kunjungan Terakhir</small>
                                <strong class="text-dark text-xs d-block mt-1" id="detail-last-visit">-</strong>
                            </div>
                            <div class="col-4 text-center">
                                <small class="text-muted text-xs d-block">Informed Consent</small>
                                <strong class="text-info" style="font-size: 15px;" id="detail-count-consents">0</strong>
                                <small class="text-muted d-block" style="font-size: 10px;">Dokumen Sah</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light py-2 px-3 d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <a href="#" id="detail-btn-full-page" class="btn btn-outline-secondary btn-sm font-weight-bold">
                        <i class="fas fa-external-link-alt mr-1"></i> Buka Halaman Profil Penuh
                    </a>
                    <a href="#" id="detail-btn-print-card" target="_blank" class="btn btn-outline-secondary btn-sm font-weight-bold ml-1">
                        <i class="fas fa-id-card mr-1"></i> Cetak Kartu
                    </a>
                </div>
                <div class="d-flex" style="gap: 6px;">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-teal btn-sm font-weight-bold" id="detail-btn-quick-visit">
                        <i class="fas fa-calendar-plus mr-1"></i> Daftarkan Kunjungan
                    </button>
                    <button type="button" class="btn btn-info btn-sm font-weight-bold" id="detail-btn-quick-rme">
                        <i class="fas fa-file-medical mr-1"></i> Rekam Medis (RME)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL PANDUAN OPERASIONAL & SOP ADMISI PASIEN (SINKRONISASI RME 7 LEMBAR) -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalSopAdmisi" tabindex="-1" role="dialog" aria-labelledby="modalSopAdmisiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-gradient-teal text-white py-3">
                <div class="d-flex align-items-center">
                    <span class="d-inline-flex align-items-center justify-content-center mr-2.5 rounded-circle bg-white text-teal font-weight-bold" style="width: 36px; height: 36px; font-size: 16px;">
                        <i class="fas fa-book-medical"></i>
                    </span>
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0" id="modalSopAdmisiLabel">Panduan Operasional Admisi Pasien</h5>
                        <small class="text-white-50">Standard Operating Procedure (SOP) Registrasi &amp; Sinkronisasi RME Gitria Farma</small>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body p-4 bg-light">
                <div class="alert alert-info border-0 p-3 mb-3 text-xs" style="background:#e0f2fe; color:#0369a1; border-radius: 8px;">
                    <i class="fas fa-lightbulb mr-1.5 font-weight-bold"></i> <strong>Prinsip Layanan 2-Tahap:</strong> Pasien mendaftar dengan cepat tanpa beban form yang panjang di awal, lalu petugas admisi melengkapi biodata sosial &amp; klinis saat pasien tiba di klinik untuk sinkronisasi utuh ke Rekam Medis (RME).
                </div>

                <div class="row">
                    <!-- TAHAP 1 -->
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm p-3 bg-white" style="border-radius: 8px; border-left: 4px solid #0d9488 !important;">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-teal px-2 py-1 mr-2 font-weight-bold" style="background:#0d9488; color:#fff;">Langkah 1</span>
                                <strong class="text-dark" style="font-size: 13.5px;">Registrasi Cepat (Fast-Booking)</strong>
                            </div>
                            <p class="text-secondary text-xs mb-2" style="line-height: 1.5;">
                                Pasien mendaftar mandiri via Web/WhatsApp atau petugas klik <strong>[+ Registrasi Pasien Baru]</strong>:
                            </p>
                            <ul class="text-xs text-muted mb-0 pl-3">
                                <li>Input NIK KTP / KK (kunci unik rekam medis).</li>
                                <li>Nama Lengkap, Jenis Kelamin, &amp; Tanggal Lahir.</li>
                                <li>Nomor WhatsApp &amp; Alamat Domisili.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- TAHAP 2 -->
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm p-3 bg-white" style="border-radius: 8px; border-left: 4px solid #0284c7 !important;">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-info px-2 py-1 mr-2 font-weight-bold">Langkah 2</span>
                                <strong class="text-dark" style="font-size: 13.5px;">Lengkapi Biodata (Enrichment)</strong>
                            </div>
                            <p class="text-secondary text-xs mb-2" style="line-height: 1.5;">
                                Saat pasien tiba di klinik, klik tombol <span class="badge badge-light border"><i class="fas fa-pen-to-square"></i> Edit</span> pada baris pasien untuk melengkapi data Lembar 1:
                            </p>
                            <ul class="text-xs text-muted mb-0 pl-3">
                                <li>Pekerjaan, Agama, Pendidikan, Gol. Darah.</li>
                                <li>Status Pernikahan &amp; No. BPJS (jika ada).</li>
                                <li><strong>Riwayat Alergi (Highlight)</strong> &amp; RPD.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- TAHAP 3 -->
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="card h-100 border-0 shadow-sm p-3 bg-white" style="border-radius: 8px; border-left: 4px solid #d97706 !important;">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-warning px-2 py-1 mr-2 font-weight-bold text-dark">Langkah 3</span>
                                <strong class="text-dark" style="font-size: 13.5px;">Daftar Kunjungan &amp; Triage</strong>
                            </div>
                            <p class="text-secondary text-xs mb-2" style="line-height: 1.5;">
                                Petugas memasukkan pasien ke antrean poli aktif:
                            </p>
                            <ul class="text-xs text-muted mb-0 pl-3">
                                <li>Klik tombol <span class="badge badge-teal"><i class="fas fa-calendar-plus"></i> Kunjungan</span>.</li>
                                <li>Pilih Poli Tujuan (Umum / Gigi / Estetik) &amp; Dokter DPJP.</li>
                                <li>Perawat melakukan pemeriksaan TTV (Triage Awal).</li>
                            </ul>
                        </div>
                    </div>

                    <!-- TAHAP 4 -->
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm p-3 bg-white" style="border-radius: 8px; border-left: 4px solid #059669 !important;">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-success px-2 py-1 mr-2 font-weight-bold">Langkah 4</span>
                                <strong class="text-dark" style="font-size: 13.5px;">SOAP Dokter &amp; RME 7 Lembar</strong>
                            </div>
                            <p class="text-secondary text-xs mb-2" style="line-height: 1.5;">
                                Dokter memeriksa pasien di menu Rekam Medis (EMR):
                            </p>
                            <ul class="text-xs text-muted mb-0 pl-3">
                                <li>Dokter mengisi SOAP, ICD-10, &amp; e-Resep Farmasi.</li>
                                <li>Semua data terhubung otomatis ke Lembar 1 s/d 7.</li>
                                <li>Berkas cetak resmi siap dicetak kapan saja.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white py-2 px-3">
                <button type="button" class="btn btn-teal btn-sm font-weight-bold" data-dismiss="modal">
                    <i class="fas fa-check mr-1"></i> Saya Paham Alur Kerja
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL EKSPOR DATABASE & CETAK LAPORAN PASIEN                              -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalExportPasien" tabindex="-1" role="dialog" aria-labelledby="modalExportPasienLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-gradient-teal text-white py-3">
                <div class="d-flex align-items-center">
                    <span class="d-inline-flex align-items-center justify-content-center mr-2.5 rounded-circle bg-white text-teal font-weight-bold" style="width: 36px; height: 36px; font-size: 16px;">
                        <i class="fas fa-file-export"></i>
                    </span>
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0" id="modalExportPasienLabel">Ekspor Database &amp; Laporan Pasien</h5>
                        <small class="text-white-50">Unduh data master direktori pasien ke format Excel / CSV atau Cetak PDF</small>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body p-4 bg-light">
                <form id="form-export-pasien" method="get">
                    
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="text-xs font-weight-bold text-dark">Dari Tanggal Daftar:</label>
                            <input type="date" name="start_date" id="export-start-date" class="form-control form-control-sm">
                            <small class="text-muted" style="font-size: 10.5px;">Kosongkan untuk semua waktu</small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="text-xs font-weight-bold text-dark">Sampai Tanggal:</label>
                            <input type="date" name="end_date" id="export-end-date" class="form-control form-control-sm">
                            <small class="text-muted" style="font-size: 10.5px;">Kosongkan untuk hari ini</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="text-xs font-weight-bold text-dark">Filter Jenis Kelamin:</label>
                            <select name="gender" id="export-gender" class="form-control form-control-sm">
                                <option value="">Semua (Laki-laki &amp; Perempuan)</option>
                                <option value="L">Laki-laki (L)</option>
                                <option value="P">Perempuan (P)</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="text-xs font-weight-bold text-dark">Filter Kategori Member:</label>
                            <select name="tier" id="export-tier" class="form-control form-control-sm">
                                <option value="">Semua Kategori</option>
                                <option value="regular">Reguler</option>
                                <option value="gold">Gold Member</option>
                                <option value="vip">VIP Member</option>
                            </select>
                        </div>
                    </div>

                    <div class="p-3 bg-white rounded border mt-2">
                        <label class="text-xs font-weight-bold text-dark d-block mb-2"><i class="fas fa-hand-pointer mr-1 text-teal"></i> Pilih Format Dokumen Keluaran:</label>
                        <div class="row">
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-success btn-block py-2 text-left" onclick="submitExportAction('excel');">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-excel fa-2x text-success mr-2"></i>
                                        <div>
                                            <strong class="d-block text-dark text-xs">Excel / CSV</strong>
                                            <small class="text-muted" style="font-size: 10px;">Spreadsheet Data</small>
                                        </div>
                                    </div>
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-info btn-block py-2 text-left" onclick="submitExportAction('pdf');">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-pdf fa-2x text-danger mr-2"></i>
                                        <div>
                                            <strong class="d-block text-dark text-xs">Cetak PDF</strong>
                                            <small class="text-muted" style="font-size: 10px;">Laporan Resmi</small>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>

            <div class="modal-footer bg-white py-2 px-3">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>

<!-- Visit Registration Modal (Enhanced Flow) -->
<div class="modal fade modal-right-drawer" id="visitModal" tabindex="-1" role="dialog" aria-labelledby="visitModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header py-2.5">
                <div>
                    <h6 class="modal-title font-weight-bold mb-0" id="visitModalLabel">
                        <i class="fas fa-ticket-alt text-teal mr-1.5"></i> Registrasi Kunjungan Pasien &amp; Antrean
                    </h6>
                    <small class="text-muted" style="font-size: 11px;">Pilih pasien, poli tujuan, dokter pemeriksa &amp; penjamin bayar</small>
                </div>
                <button type="button" class="btn btn-xs btn-outline-secondary" data-dismiss="modal" aria-label="Close" title="Tutup Panel">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="form-visit-registration" action="<?= base_url('klinik/pendaftaran') ?>" method="post">
                <input type="hidden" name="action" value="create_visit">
                <input type="hidden" name="patient_id" id="modal-patient-id">
                <?= csrf_field() ?>
                <div class="modal-body p-3">
                    <!-- SECTION 1: SELEKSI PASIEN (DUAL STATE: SELECTED VS LIVE SEARCH) -->
                    <div class="mb-3">
                        <!-- State A: Pasien Terpilih (Card Summary) -->
                        <div id="box-patient-selected" class="p-2.5 rounded border bg-light" style="display:none; border-left: 4px solid #0d9488 !important;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <span class="d-inline-flex align-items-center justify-content-center bg-teal text-white rounded-circle mr-2.5" style="width: 36px; height: 36px; font-size: 16px;">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <div>
                                        <div class="d-flex align-items-center flex-wrap" style="gap: 5px;">
                                            <strong class="text-dark font-weight-bold" id="card-patient-name" style="font-size: 14.5px;">-</strong>
                                            <span class="badge badge-teal font-monospace font-weight-bold" id="card-patient-rm" style="background:#0d9488; color:#fff;">-</span>
                                            <span id="card-patient-tier-badge"></span>
                                        </div>
                                        <div class="text-secondary text-xs mt-0.5">
                                            <span>NIK: <strong id="card-patient-nik" class="text-dark">-</strong></span> &bull; 
                                            <span>No. HP: <strong id="card-patient-phone" class="text-dark">-</strong></span> &bull; 
                                            <span id="card-patient-bpjs-info" class="text-muted">BPJS: -</span>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-secondary btn-xs font-weight-bold btn-change-patient ml-2" title="Ganti atau cari pasien lain">
                                    <i class="fas fa-arrows-rotate mr-1"></i> Ganti Pasien
                                </button>
                            </div>
                        </div>

                        <!-- State B: Pencarian Pasien Real-Time (Jika belum ada pasien dipilih) -->
                        <div id="box-patient-search" class="p-2.5 rounded border bg-white shadow-xs">
                            <label class="font-weight-bold text-dark text-xs mb-1">
                                <i class="fas fa-search text-teal mr-1"></i> Cari Data Pasien Terdaftar <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-right-0"><i class="fas fa-user-magnifying-glass text-muted"></i></span>
                                </div>
                                <input type="text" id="modal-patient-search" class="form-control border-left-0 font-weight-bold" placeholder="Ketik Nama Pasien, No. RM, NIK, atau No. Telp..." autocomplete="off">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="btn-clear-patient-search"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <!-- Live search dropdown list -->
                            <div id="patient-search-results-box" class="list-group list-group-flush border rounded mt-1 shadow-sm" style="display:none; max-height: 180px; overflow-y: auto;">
                                <!-- Item hasil pencarian akan dirender oleh JS -->
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-1.5 text-xs text-muted">
                                <span>Pilih pasien dari daftar pencarian untuk melanjutkan.</span>
                                <a href="javascript:void(0)" class="btn-quick-new-patient text-teal font-weight-bold text-decoration-none">
                                    <i class="fas fa-user-plus mr-0.5"></i> Pasien Baru? Daftar di sini
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: DETAIL LAYANAN & PENJAMIN (GRID 2 KOLOM) -->
                    <div class="row">
                        <!-- KOLOM KIRI: TUJUAN LAYANAN & DOKTER -->
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="drawer-section-box h-100 mb-0">
                            <h6 class="font-weight-bold text-teal text-xs text-uppercase mb-2" style="letter-spacing: 0.5px;">
                                <i class="fas fa-stethoscope mr-1"></i> Tujuan Layanan Medis
                            </h6>

                            <!-- Visit Type Category Select -->
                            <div class="form-group mb-2.5">
                                <label class="font-weight-bold text-dark text-xs mb-1">Kategori Kunjungan <span class="text-danger">*</span></label>
                                <select name="visit_type" id="modal-visit-type" class="form-control form-control-sm font-weight-bold">
                                    <?php foreach (($visitCategories ?? []) as $vc): ?>
                                        <?php if (!empty($vc['is_active'])): ?>
                                            <option value="<?= esc($vc['value']) ?>"><?= esc($vc['label']) ?></option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Polyclinic select (Visible for Poli) -->
                            <div class="form-group mb-2.5" id="group-polyclinic">
                                <label class="font-weight-bold text-dark text-xs mb-1">Poliklinik Tujuan <span class="text-danger">*</span></label>
                                <select name="polyclinic_id" id="modal-polyclinic-id" class="form-control form-control-sm font-weight-bold">
                                    <option value="">-- Pilih Poliklinik --</option>
                                    <?php foreach ($polyclinics as $poly): ?>
                                        <?php if ($poly->name !== 'Tindakan Saja'): ?>
                                            <option value="<?= $poly->id ?>"><?= esc($poly->name) ?></option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Direct medical procedure select (Visible for Tindakan Saja) -->
                            <div class="form-group mb-2.5" id="group-tindakan" style="display:none;">
                                <label class="font-weight-bold text-dark text-xs mb-1">Pilihan Tindakan Medis <span class="text-danger">*</span></label>
                                <select name="service_id" id="modal-service-id" class="form-control form-control-sm font-weight-bold">
                                    <option value="">-- Pilih Tindakan Medis --</option>
                                    <?php 
                                    $grouped = [];
                                    foreach ($tindakanServices as $srv) {
                                        if ($srv->price === null) continue;
                                        $groupName = $srv->parent_name ?: 'Standalone / Umum';
                                        $grouped[$groupName][] = $srv;
                                    }
                                    foreach ($grouped as $group => $items): 
                                    ?>
                                        <optgroup label="<?= esc($group) ?>">
                                            <?php foreach ($items as $item): ?>
                                                <option value="<?= $item->id ?>"><?= esc($item->name) ?> (Rp <?= number_format($item->price, 0, ',', '.') ?>)</option>
                                            <?php endforeach; ?>
                                        </optgroup>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Doctor select (Filtered automatically) -->
                            <div class="form-group mb-2.5">
                                <label id="label-doctor" class="font-weight-bold text-dark text-xs mb-1">Dokter Pemeriksa <span class="text-danger">*</span></label>
                                <select name="doctor_id" id="modal-doctor-id" class="form-control form-control-sm font-weight-bold">
                                    <!-- Options rendered dynamically -->
                                </select>
                                <small id="hint-doctor-sched" class="text-muted text-xs d-block mt-0.5"></small>
                            </div>

                            <!-- Ruangan Pelayanan / Poli -->
                            <div class="form-group mb-2">
                                <label class="font-weight-bold text-dark text-xs mb-1">Ruangan Layanan / Praktek <small class="text-muted">(Auto-resolve)</small></label>
                                <select name="room_id" id="modal-room-id" class="form-control form-control-sm font-weight-bold text-dark">
                                    <option value="">-- Otomatis Sesuai Jadwal / Poli --</option>
                                    <?php if (!empty($rooms)): ?>
                                        <?php foreach ($rooms as $rm): ?>
                                            <option value="<?= $rm->id ?>"><?= esc($rm->code) ?> - <?= esc($rm->name) ?> (<?= strtoupper($rm->type) ?> - <?= esc($rm->floor) ?>)</option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            </div>
                        </div>

                        <!-- KOLOM KANAN: PENJAMIN BAYAR & ANAMNESA AWAL -->
                        <div class="col-md-6">
                            <div class="drawer-section-box h-100 mb-0">
                            <h6 class="font-weight-bold text-teal text-xs text-uppercase mb-2" style="letter-spacing: 0.5px;">
                                <i class="fas fa-wallet mr-1"></i> Penjamin &amp; Keluhan Awal
                            </h6>

                            <!-- Metode Bayar -->
                            <div class="form-group mb-2.5">
                                <label class="font-weight-bold text-dark text-xs mb-1">Metode Penjamin Bayar <span class="text-danger">*</span></label>
                                <select name="payment_method" id="modal-payment-method" class="form-control form-control-sm font-weight-bold">
                                    <?php if (!empty($paymentMethods)): ?>
                                        <?php foreach ($paymentMethods as $pm): ?>
                                            <option value="<?= esc($pm->code) ?>">
                                                <?= $pm->category === 'insurance' ? '🔵' : '🟢' ?> <?= esc($pm->name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="umum">🟢 Umum (Mandiri / Bayar Sendiri)</option>
                                        <option value="bpjs">🟢 Klaim BPJS Kesehatan</option>
                                        <option value="asuransi">🔵 Asuransi Swasta / Korporasi</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <!-- Field Tambahan BPJS (Jika Memilih BPJS) -->
                            <div class="form-group mb-2.5" id="grp-modal-bpjs" style="display:none;">
                                <label class="font-weight-bold text-teal text-xs mb-1">
                                    <i class="fas fa-id-card mr-1"></i> Nomor Kartu BPJS Pasien
                                </label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="bpjs_number" id="modal-bpjs-number" class="form-control font-weight-bold font-monospace" placeholder="13 digit No. Kartu BPJS" maxlength="20">
                                    <div class="input-group-append">
                                        <span class="input-group-text bg-light text-success font-weight-bold text-xs"><i class="fas fa-check-circle mr-1"></i> Valid</span>
                                    </div>
                                </div>
                                <small class="text-muted text-xs">Nomor kartu ini akan otomatis disinkronkan ke profil pasien.</small>
                            </div>

                            <!-- Dropdown Mitra Asuransi Swasta (Jika Memilih Asuransi) -->
                            <div class="form-group mb-2.5" id="grp-modal-insurance" style="display:none;">
                                <label class="text-teal font-weight-bold text-xs mb-1"><i class="fas fa-handshake mr-1"></i> Mitra Asuransi Penjamin <span class="text-danger">*</span></label>
                                <select name="insurance_id" id="modal-insurance-id" class="form-control form-control-sm font-weight-bold">
                                    <option value="">-- Pilih Asuransi Rekanan --</option>
                                    <?php if (!empty($insuranceProviders)): ?>
                                        <?php foreach ($insuranceProviders as $ip): ?>
                                            <option value="<?= $ip->id ?>"><?= esc($ip->code) ?> - <?= esc($ip->name) ?> (<?= strtoupper($ip->type) ?>)</option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <!-- Keluhan Utama / Anamnesa Awal Registrasi (Flow ke RME) -->
                            <div class="form-group mb-2">
                                <label class="font-weight-bold text-dark text-xs mb-1">
                                    <i class="fas fa-notes-medical text-teal mr-1"></i> Keluhan Utama / Alasan Kunjungan <small class="text-muted">(Anamnesa Awal)</small>
                                </label>
                                <textarea name="complaint" id="modal-complaint" class="form-control form-control-sm" rows="3" placeholder="Contoh: Demam 2 hari naik turun, batuk berdahak, pemeriksaan gula darah rutin, kontrol jahitan..."></textarea>
                                <small class="text-muted text-xs d-block mt-0.5">
                                    <i class="fas fa-link text-teal mr-0.5"></i> Terintegrasi otomatis ke RME SOAP dokter pemeriksa.
                                </small>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                    <div class="text-muted text-xs">
                        <i class="fas fa-info-circle mr-1 text-teal"></i> Nomor antrean &amp; billing draft akan digenerate otomatis.
                    </div>
                    <div>
                        <button type="button" class="btn btn-secondary btn-sm font-weight-bold mr-1" data-dismiss="modal">Batal</button>
                        <button type="submit" id="btn-submit-visit" class="btn btn-teal btn-sm font-weight-bold px-3 shadow-sm">
                            <i class="fas fa-paper-plane mr-1"></i> Kirim ke Antrean &amp; Cetak Tiket
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Cetak Tiket Antrean Termal (Standard 58mm / 80mm Layout) -->
<div class="modal fade" id="modalQueueTicket" tabindex="-1" role="dialog" aria-labelledby="modalQueueTicketLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document" style="max-width: 380px;">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-teal text-white py-2">
                <h6 class="modal-title font-weight-bold mb-0 text-white" id="modalQueueTicketLabel">
                    <i class="fas fa-ticket-alt mr-1"></i> Tiket Antrean Pasien
                </h6>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-3 bg-light">
                <!-- PRINTABLE THERMAL SLIP CONTAINER -->
                <div id="thermal-ticket-slip" class="p-3 bg-white border rounded shadow-xs" style="font-family: 'Courier New', Courier, monospace; color: #111827; font-size: 13px; line-height: 1.35;">
                    <div class="text-center pb-2 border-bottom border-dark">
                        <div class="font-weight-bold" style="font-size: 15px; text-transform: uppercase;">
                            <?= esc(clinic_setting('clinic_name', 'Gitria Klinik')) ?>
                        </div>
                        <div style="font-size: 10px;" class="text-muted">
                            <?= esc(clinic_setting('clinic_address', 'Kelurahan Brang Biji, Sumbawa')) ?>
                        </div>
                        <div style="font-size: 9.5px;" class="text-muted">
                            Telp: <?= esc(clinic_setting('clinic_phone', '(0371) 23456')) ?>
                        </div>
                    </div>

                    <div class="text-center py-2">
                        <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">NOMOR ANTREAN</div>
                        <div id="slip-queue-no" class="font-weight-bold" style="font-size: 38px; line-height: 1.1; margin: 4px 0; color: #0d9488;">
                            <?= esc($vt['queue_no'] ?? 'A-001') ?>
                        </div>
                        <div id="slip-poly-name" class="font-weight-bold text-uppercase" style="font-size: 13px;">
                            <?= esc($vt['poly_name'] ?? 'POLIKLINIK') ?>
                        </div>
                    </div>

                    <div class="border-top border-bottom py-2 my-1" style="font-size: 11px; border-style: dashed !important; border-color: #9ca3af !important;">
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 75px;">No. Visit</td>
                                <td style="width: 8px;">:</td>
                                <td class="font-weight-bold" id="slip-no-visit"><?= esc($vt['no_visit'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <td>No. RM</td>
                                <td>:</td>
                                <td class="font-weight-bold" id="slip-patient-rm"><?= esc($vt['patient_rm'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <td>Nama</td>
                                <td>:</td>
                                <td class="font-weight-bold" id="slip-patient-name"><?= esc($vt['patient_name'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <td>Dokter</td>
                                <td>:</td>
                                <td id="slip-doctor-name"><?= esc($vt['doctor_name'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <td>Ruang</td>
                                <td>:</td>
                                <td id="slip-room-name"><?= esc($vt['room_name'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <td>Penjamin</td>
                                <td>:</td>
                                <td class="text-uppercase" id="slip-payment-method"><?= esc($vt['payment_method'] ?? 'UMUM') ?></td>
                            </tr>
                            <?php if (!empty($vt['complaint']) && $vt['complaint'] !== '-'): ?>
                            <tr>
                                <td>Keluhan</td>
                                <td>:</td>
                                <td id="slip-complaint"><?= esc($vt['complaint']) ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td>Waktu</td>
                                <td>:</td>
                                <td id="slip-time"><?= esc($vt['created_at'] ?? date('Y-m-d H:i')) ?></td>
                            </tr>
                        </table>
                    </div>

                    <div class="text-center pt-2" style="font-size: 9.5px;">
                        <div class="font-weight-bold">Simpan struk ini sebagai bukti antrean.</div>
                        <div class="text-muted">Perhatikan nomor panggilan pada layar monitor / pengeras suara.</div>
                        <div class="mt-1 text-muted" style="letter-spacing: 2px;">* * * * *</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2 bg-white d-flex justify-content-between">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                <div class="d-flex" style="gap: 5px;">
                    <?php if (!empty($vt['patient_phone'])): ?>
                    <?php 
                        $cleanPhone = preg_replace('/[^0-9]/', '', $vt['patient_phone']);
                        if (str_starts_with($cleanPhone, '0')) {
                            $cleanPhone = '62' . substr($cleanPhone, 1);
                        }
                        $clinicName = clinic_setting('clinic_name', 'Gitria Klinik');
                        $waMsg = rawurlencode("*TIKET ANTREAN PASIEN*\n{$clinicName}\n\n" .
                            "Halo Bpk/Ibu *" . $vt['patient_name'] . "*,\n" .
                            "Kunjungan Anda berhasil didaftarkan.\n\n" .
                            "• *No. Antrean:* " . $vt['queue_no'] . "\n" .
                            "• *No. Registrasi:* " . $vt['no_visit'] . "\n" .
                            "• *No. Rekam Medis:* " . $vt['patient_rm'] . "\n" .
                            "• *Layanan/Poli:* " . $vt['poly_name'] . "\n" .
                            "• *Dokter Pemeriksa:* " . $vt['doctor_name'] . "\n" .
                            "• *Ruangan:* " . ($vt['room_name'] ?? '-') . "\n" .
                            "• *Metode Bayar:* " . strtoupper($vt['payment_method'] ?? 'Umum') . "\n\n" .
                            "Silakan menunggu di ruang tunggu hingga nomor antrean Anda dipanggil.\n" .
                            "Terima kasih atas kepercayaan Anda.");
                    ?>
                    <a href="https://wa.me/<?= $cleanPhone ?>?text=<?= $waMsg ?>" target="_blank" class="btn btn-outline-success btn-sm font-weight-bold" title="Kirim ke WhatsApp Pasien">
                        <i class="fab fa-whatsapp"></i> WA
                    </a>
                    <?php endif; ?>
                    <button type="button" class="btn btn-teal btn-sm font-weight-bold" onclick="printThermalSlip();">
                        <i class="fas fa-print mr-1"></i> Cetak Struk
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL RIWAYAT REKAM MEDIS & SOAP PASIEN SUPER LENGKAP (RME SUITE) -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalMedicalHistory" tabindex="-1" role="dialog" aria-labelledby="modalMedicalHistoryLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 95%;">
        <div class="modal-content" style="border: 1px solid #b8b8b8; border-radius: 4px;">
            <div class="modal-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <span class="p-1 px-2 rounded bg-teal text-white mr-2 font-weight-bold" style="font-size: 13px;">
                        <i class="fas fa-notes-medical"></i> RME
                    </span>
                    <div>
                        <h5 class="modal-title font-weight-bold text-dark mb-0" id="modalMedicalHistoryLabel">
                            Rekam Medis Elektronik &amp; Riwayat Kunjungan Pasien
                        </h5>
                        <small class="text-muted">Pencatatan medis terintegrasi berstandar SATUSEHAT &amp; Akreditasi Klinik</small>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <a href="javascript:void(0)" id="rme-btn-print-summary" target="_blank" class="btn btn-outline-teal btn-sm font-weight-bold mr-2">
                        <i class="fas fa-print mr-1"></i> Cetak Ringkasan RME (PDF)
                    </a>
                    <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>

            <div class="modal-body p-3 bg-light" style="max-height: 82vh; overflow-y: auto;">
                <!-- Loading State -->
                <div id="rme-loading" class="text-center py-5">
                    <div class="spinner-border text-teal" role="status"></div>
                    <p class="text-muted mt-2 text-xs font-weight-bold">Memuat rekam medis lengkap pasien...</p>
                </div>

                <!-- Content State -->
                <div id="rme-content" style="display: none;">
                    <!-- Patient Bio Header Card -->
                    <div class="card p-3 mb-3 bg-white shadow-none" style="border: 1px solid #b8b8b8; border-left: 5px solid #0d9f4f; border-radius: 4px;">
                        <div class="row align-items-center">
                            <div class="col-lg-8 col-md-7 border-right">
                                <div class="d-flex align-items-center mb-1 flex-wrap">
                                    <h4 class="font-weight-bold text-dark mb-0 mr-2" id="rme-patient-name">-</h4>
                                    <span class="badge badge-teal font-monospace font-weight-bold px-2 py-1 mr-2" id="rme-patient-rm" style="font-size: 13px;">-</span>
                                    <span class="badge badge-light border text-muted" id="rme-patient-gender-badge">-</span>
                                </div>
                                <div class="row text-xs text-muted mt-2">
                                    <div class="col-sm-4 mb-1">
                                        <i class="fas fa-id-card text-secondary mr-1"></i> NIK: <strong id="rme-patient-nik" class="text-dark font-monospace">-</strong>
                                    </div>
                                    <div class="col-sm-4 mb-1">
                                        <i class="fas fa-birthday-cake text-secondary mr-1"></i> Lahir: <strong id="rme-patient-pob-dob" class="text-dark">-</strong>
                                    </div>
                                    <div class="col-sm-4 mb-1">
                                        <i class="fas fa-user-clock text-secondary mr-1"></i> Usia: <strong id="rme-patient-age" class="text-dark">-</strong>
                                    </div>
                                    <div class="col-sm-4 mb-1">
                                        <i class="fas fa-phone text-secondary mr-1"></i> No. HP: <strong id="rme-patient-phone" class="text-dark">-</strong>
                                    </div>
                                    <div class="col-sm-4 mb-1">
                                        <i class="fas fa-shield-alt text-secondary mr-1"></i> BPJS / Asuransi: <strong id="rme-patient-bpjs" class="text-dark">-</strong>
                                    </div>
                                    <div class="col-sm-4 mb-1">
                                        <i class="fas fa-users text-secondary mr-1"></i> Kontak Darurat: <strong id="rme-patient-emg" class="text-dark">-</strong>
                                    </div>
                                    <div class="col-12 mt-1">
                                        <i class="fas fa-map-marker-alt text-secondary mr-1"></i> Alamat: <strong id="rme-patient-address" class="text-dark">-</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-5 pl-md-3 mt-3 mt-md-0">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-xs font-weight-bold text-muted">STATISTIK REKAM MEDIS:</span>
                                    <span class="badge badge-teal font-weight-bold px-2 py-1" style="font-size: 12px;">
                                        Total <span id="rme-total-visits">0</span> Kunjungan
                                    </span>
                                </div>
                                <div class="p-2 bg-light rounded border text-xs mb-2">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Kunjungan Terakhir:</span>
                                        <strong id="rme-last-visit-date" class="text-dark">-</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Status IMT / BMI Terakhir:</span>
                                        <strong id="rme-last-bmi-status" class="text-teal">-</strong>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-teal btn-sm btn-block font-weight-bold" id="rme-btn-new-visit">
                                    <i class="fas fa-ticket mr-1"></i> + Buat Kunjungan Baru
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- TAB NAVIGASI RME MENGIKUTI DOKUMEN REKAM MEDIS RESMI GITRIA FARMA -->
                    <ul class="nav nav-pills mb-3 bg-white p-2 border rounded shadow-sm flex-wrap" id="rme-tabs" role="tablist" style="border: 1px solid #b8b8b8 !important;">
                        <li class="nav-item mr-1 mb-1">
                            <a class="nav-link active font-weight-bold text-xs py-2 px-3" id="tab-biodata-link" data-toggle="pill" href="#tab-biodata" role="tab">
                                <i class="fas fa-id-card text-teal mr-1"></i> Lembar 1: Biodata &amp; Riwayat
                            </a>
                        </li>
                        <li class="nav-item mr-1 mb-1">
                            <a class="nav-link font-weight-bold text-xs py-2 px-3" id="tab-initial-link" data-toggle="pill" href="#tab-initial" role="tab">
                                <i class="fas fa-notes-medical text-primary mr-1"></i> Lembar 2: Asesmen Awal Baru
                            </a>
                        </li>
                        <li class="nav-item mr-1 mb-1">
                            <a class="nav-link font-weight-bold text-xs py-2 px-3" id="tab-timeline-link" data-toggle="pill" href="#tab-timeline" role="tab">
                                <i class="fas fa-history text-secondary mr-1"></i> Lembar 3: CPPT / SOAP Kunjungan (<span id="rme-count-visits">0</span>)
                            </a>
                        </li>
                        <li class="nav-item mr-1 mb-1">
                            <a class="nav-link font-weight-bold text-xs py-2 px-3" id="tab-consent-link" data-toggle="pill" href="#tab-consent" role="tab">
                                <i class="fas fa-file-signature text-warning mr-1"></i> Lembar 4&amp;5: Informed Consent (<span id="rme-count-consents">0</span>)
                            </a>
                        </li>
                        <li class="nav-item mr-1 mb-1">
                            <a class="nav-link font-weight-bold text-xs py-2 px-3" id="tab-photos-link" data-toggle="pill" href="#tab-photos" role="tab">
                                <i class="fas fa-camera text-danger mr-1"></i> Lembar 6&amp;7: Foto Pasien iPad (<span id="rme-count-photos">0</span>)
                            </a>
                        </li>
                        <li class="nav-item mr-1 mb-1">
                            <a class="nav-link font-weight-bold text-xs py-2 px-3" id="tab-ttv-link" data-toggle="pill" href="#tab-ttv" role="tab">
                                <i class="fas fa-heartbeat text-danger mr-1"></i> Tren TTV &amp; IMT
                            </a>
                        </li>
                        <li class="nav-item mr-1 mb-1">
                            <a class="nav-link font-weight-bold text-xs py-2 px-3" id="tab-meds-link" data-toggle="pill" href="#tab-meds" role="tab">
                                <i class="fas fa-pills text-success mr-1"></i> Terapi Obat
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a class="nav-link font-weight-bold text-xs py-2 px-3" id="tab-letters-link" data-toggle="pill" href="#tab-letters" role="tab">
                                <i class="fas fa-file-medical text-info mr-1"></i> Surat Medis &amp; Lab (<span id="rme-count-letters-lab">0</span>)
                            </a>
                        </li>
                    </ul>

                    <!-- TAB CONTENTS -->
                    <div class="tab-content">
                        <!-- LEMBAR 1: BIODATA LENGKAP & RIWAYAT PASIEN -->
                        <div class="tab-pane fade show active" id="tab-biodata" role="tabpanel">
                            <div class="card bg-white shadow-none" style="border: 1px solid #b8b8b8;">
                                <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                    <h6 class="font-weight-bold text-dark text-xs mb-0">
                                        <i class="fas fa-user-tag text-teal mr-1"></i> Lembar 1: Formulir Identitas Sosial &amp; Riwayat Medis Dasar Pasien
                                    </h6>
                                    <span class="badge badge-light border text-muted font-weight-bold">Dokumen Rekam Medis Hal. 1</span>
                                </div>
                                <div class="card-body p-3">
                                    <div class="row">
                                        <!-- Kolom Kiri: Identitas -->
                                        <div class="col-md-6 border-right">
                                            <h6 class="text-xs font-weight-bold text-teal border-bottom pb-1 mb-2">A. IDENTITAS PASIEN</h6>
                                            <table class="table table-sm table-borderless text-xs mb-3">
                                                <tr>
                                                    <td style="width: 140px;" class="text-muted font-weight-bold">Nama Lengkap</td>
                                                    <td>: <strong id="l1-name" class="text-dark">-</strong></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-weight-bold">No. Rekam Medis</td>
                                                    <td>: <span id="l1-rm" class="badge badge-teal font-monospace">-</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-weight-bold">NIK / KTP</td>
                                                    <td>: <span id="l1-nik" class="font-monospace text-dark font-weight-bold">-</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-weight-bold">Tempat, Tgl Lahir</td>
                                                    <td>: <span id="l1-pob-dob" class="text-dark">-</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-weight-bold">Jenis Kelamin / Usia</td>
                                                    <td>: <span id="l1-gender-age" class="text-dark">-</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-weight-bold">Pekerjaan</td>
                                                    <td>: <strong id="l1-occupation" class="text-dark">-</strong></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-weight-bold">Agama</td>
                                                    <td>: <span id="l1-religion" class="text-dark">-</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-weight-bold">Golongan Darah</td>
                                                    <td>: <span id="l1-blood-type" class="badge badge-danger font-weight-bold">-</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-weight-bold">Status Pernikahan</td>
                                                    <td>: <span id="l1-marital-status" class="text-dark">-</span></td>
                                                </tr>
                                            </table>
                                        </div>

                                        <!-- Kolom Kanan: Kontak & Riwayat Medis -->
                                        <div class="col-md-6 pl-md-3">
                                            <h6 class="text-xs font-weight-bold text-teal border-bottom pb-1 mb-2">B. KONTAK &amp; RIWAYAT KESEHATAN</h6>
                                            <table class="table table-sm table-borderless text-xs mb-3">
                                                <tr>
                                                    <td style="width: 140px;" class="text-muted font-weight-bold">No. Telp / WhatsApp</td>
                                                    <td>: <strong id="l1-phone" class="text-dark">-</strong></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-weight-bold">Alamat Domisili</td>
                                                    <td>: <span id="l1-address" class="text-dark">-</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-weight-bold">Kontak Darurat</td>
                                                    <td>: <span id="l1-emg" class="text-dark">-</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted font-weight-bold">No. BPJS / Asuransi</td>
                                                    <td>: <span id="l1-bpjs" class="text-dark">-</span></td>
                                                </tr>
                                            </table>

                                            <div class="alert alert-danger p-2 text-xs mb-2">
                                                <strong class="d-block mb-1"><i class="fas fa-allergies mr-1"></i> RIWAYAT ALERGI (OBAT / MAKANAN):</strong>
                                                <span id="l1-allergies" class="font-weight-bold">Tidak ada catatan alergi</span>
                                            </div>

                                            <div class="p-2 bg-light rounded border text-xs">
                                                <strong class="d-block mb-1 text-teal"><i class="fas fa-file-waveform mr-1"></i> RIWAYAT PENYAKIT TERDAHULU (RPD):</strong>
                                                <span id="l1-med-history" class="text-muted">-</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- LEMBAR 2: ASESMEN AWAL KEPERAWATAN & MEDIS PASIEN BARU -->
                        <div class="tab-pane fade" id="tab-initial" role="tabpanel">
                            <div class="card bg-white shadow-none" style="border: 1px solid #b8b8b8;">
                                <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                    <h6 class="font-weight-bold text-dark text-xs mb-0">
                                        <i class="fas fa-stethoscope text-primary mr-1"></i> Lembar 2: Hasil Anamnesa Awal Perawat &amp; SOAP Pertama Dokter
                                    </h6>
                                    <span class="badge badge-primary font-weight-bold">Pemeriksaan Awal (Kunjungan Pertama)</span>
                                </div>
                                <div class="card-body p-3" id="l2-initial-container">
                                    <!-- Diisi oleh JS -->
                                </div>
                            </div>
                        </div>

                        <!-- LEMBAR 3: CATATAN PERKEMBANGAN PASIEN TERINTEGRASI (CPPT / KUNJUNGAN LAMA) -->
                        <div class="tab-pane fade" id="tab-timeline" role="tabpanel">
                            <div class="card bg-white shadow-none mb-3" style="border: 1px solid #b8b8b8;">
                                <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                    <h6 class="font-weight-bold text-dark text-xs mb-0">
                                        <i class="fas fa-history text-secondary mr-1"></i> Lembar 3: Catatan Perkembangan Pasien Terintegrasi (CPPT / Pasien Kunjungan Ulang)
                                    </h6>
                                    <span class="badge badge-teal font-weight-bold"><span id="l3-total-visits">0</span> Kunjungan Terdaftar</span>
                                </div>
                            </div>
                            <div id="rme-visits-container">
                                <!-- Cards Kunjungan Dimasukkan oleh JavaScript -->
                            </div>
                        </div>

                        <!-- LEMBAR 4 & 5: PERSETUJUAN TINDAKAN MEDIS (INFORMED CONSENT) -->
                        <div class="tab-pane fade" id="tab-consent" role="tabpanel">
                            <div class="card bg-white shadow-none" style="border: 1px solid #b8b8b8;">
                                <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center flex-wrap">
                                    <div>
                                        <h6 class="font-weight-bold text-dark text-xs mb-0">
                                            <i class="fas fa-file-signature text-warning mr-1"></i> Lembar 4 &amp; 5: Surat Persetujuan / Penolakan Tindakan Medis (Informed Consent)
                                        </h6>
                                        <small class="text-muted">Pemberian edukasi, penjelasan risiko medis, dan tanda tangan digital sah pasien/wali &amp; dokter DPJP</small>
                                    </div>
                                    <button type="button" class="btn btn-teal btn-sm font-weight-bold mt-1 mt-md-0" id="btn-open-modal-consent">
                                        <i class="fas fa-plus mr-1"></i> + Buat Informed Consent Baru (TTD Digital)
                                    </button>
                                </div>
                                <div class="card-body p-3">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover mb-0 text-xs">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th style="width: 35px;" class="text-center">No</th>
                                                    <th>Tanggal Dokumen</th>
                                                    <th>Nama Tindakan / Prosedur</th>
                                                    <th>Diagnosa &amp; Indikasi</th>
                                                    <th class="text-center">Jenis / Status</th>
                                                    <th>Dokter Penanggung Jawab</th>
                                                    <th>Penanggung Jawab / Wali</th>
                                                    <th class="text-center" style="width: 130px;">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="rme-consent-tbody">
                                                <!-- Diisi oleh JS -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- LEMBAR 6 & 7: DOKUMENTASI FOTO PASIEN (IPAD / KAMERA KLINIS) -->
                        <div class="tab-pane fade" id="tab-photos" role="tabpanel">
                            <div class="card bg-white shadow-none" style="border: 1px solid #b8b8b8;">
                                <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center flex-wrap">
                                    <div>
                                        <h6 class="font-weight-bold text-dark text-xs mb-0">
                                            <i class="fas fa-camera text-danger mr-1"></i> Lembar 6 &amp; 7: Dokumentasi Foto Pasien (iPad &amp; Kamera Medis Klinis)
                                        </h6>
                                        <small class="text-muted">Dokumentasi visual perkembangan klinis (Before, Process, After, Hasil Tindakan/Luka) via iPad/Tablet Perawat</small>
                                    </div>
                                    <button type="button" class="btn btn-teal btn-sm font-weight-bold mt-1 mt-md-0" id="btn-open-modal-photo">
                                        <i class="fas fa-camera mr-1"></i> 📷 Ambil Foto Kamera iPad / Upload Berkas
                                    </button>
                                </div>
                                <div class="card-body p-3">
                                    <div class="row" id="rme-photos-grid">
                                        <!-- Diisi oleh JS: Foto Pasien -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TREN TANDA VITAL (TTV TRACKER) -->
                        <div class="tab-pane fade" id="tab-ttv" role="tabpanel">
                            <div class="card bg-white shadow-none" style="border: 1px solid #b8b8b8;">
                                <div class="card-header bg-white py-2 border-bottom">
                                    <h6 class="font-weight-bold text-dark text-xs mb-0">
                                        <i class="fas fa-chart-line text-danger mr-1"></i> Tabel Komparasi Indikator Tanda Vital Lintas Kunjungan
                                    </h6>
                                </div>
                                <div class="card-body p-0 table-responsive">
                                    <table class="table table-bordered mb-0 text-dark" style="font-size: 12px;">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>Tanggal Kunjungan</th>
                                                <th>No. Visit &amp; Poli</th>
                                                <th class="text-center">Tekanan Darah</th>
                                                <th class="text-center">Nadi</th>
                                                <th class="text-center">Suhu</th>
                                                <th class="text-center">RR (Nafas)</th>
                                                <th class="text-center">Berat Badan</th>
                                                <th class="text-center">Tinggi Badan</th>
                                                <th class="text-center">IMT (BMI)</th>
                                                <th>Keluhan / Anamnesis</th>
                                            </tr>
                                        </thead>
                                        <tbody id="rme-ttv-table-body">
                                            <!-- Diisi oleh JS -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- RIWAYAT TERAPI OBAT KUMULATIF -->
                        <div class="tab-pane fade" id="tab-meds" role="tabpanel">
                            <div class="card bg-white shadow-none" style="border: 1px solid #b8b8b8;">
                                <div class="card-header bg-white py-2 border-bottom">
                                    <h6 class="font-weight-bold text-dark text-xs mb-0">
                                        <i class="fas fa-capsules text-success mr-1"></i> Rekapitulasi Terapi Obat Pasien dari Waktu ke Waktu
                                    </h6>
                                </div>
                                <div class="card-body p-0 table-responsive">
                                    <table class="table table-bordered mb-0 text-dark" style="font-size: 12px;">
                                        <thead class="bg-light">
                                            <tr>
                                                <th style="width: 40px;" class="text-center">No</th>
                                                <th>Nama Obat / Formula</th>
                                                <th class="text-center">Total Diberikan</th>
                                                <th class="text-center">Frekuensi Resep</th>
                                                <th>Dosis &amp; Signa Terakhir</th>
                                                <th>Tanggal Terakhir Diberikan</th>
                                            </tr>
                                        </thead>
                                        <tbody id="rme-meds-table-body">
                                            <!-- Diisi oleh JS -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- SURAT MEDIS & HASIL LAB -->
                        <div class="tab-pane fade" id="tab-letters" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="card bg-white shadow-none h-100" style="border: 1px solid #b8b8b8;">
                                        <div class="card-header bg-white py-2 border-bottom">
                                            <h6 class="font-weight-bold text-dark text-xs mb-0">
                                                <i class="fas fa-file-medical text-info mr-1"></i> Surat Medis Diterbitkan (SKS / SKD / Rujukan)
                                            </h6>
                                        </div>
                                        <div class="card-body p-2" id="rme-letters-list">
                                            <!-- Diisi oleh JS -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card bg-white shadow-none h-100" style="border: 1px solid #b8b8b8;">
                                        <div class="card-header bg-white py-2 border-bottom">
                                            <h6 class="font-weight-bold text-dark text-xs mb-0">
                                                <i class="fas fa-flask text-purple mr-1"></i> Pemeriksaan &amp; Hasil Laboratorium
                                            </h6>
                                        </div>
                                        <div class="card-body p-2" id="rme-lab-list">
                                            <!-- Diisi oleh JS -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white py-2 d-flex justify-content-between">
                <span class="text-muted text-xs"><i class="fas fa-lock text-teal mr-1"></i> Data rekam medis bersifat rahasia dan terlindungi regulasi medis.</span>
                <div>
                    <a href="<?= base_url('klinik/soap') ?>" class="btn btn-outline-teal btn-sm font-weight-bold mr-1">
                        <i class="fas fa-stethoscope mr-1"></i> Buka Lembar Kerja SOAP
                    </a>
                    <button type="button" class="btn btn-secondary btn-sm font-weight-bold" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL BUAT INFORMED CONSENT DENGAN CANVAS TANDA TANGAN DIGITAL (LEMBAR 4&5) -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalCreateInformedConsent" tabindex="-1" role="dialog" aria-labelledby="modalCreateInformedConsentLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document" style="max-width: 900px;">
        <div class="modal-content">
            <div class="modal-header bg-teal py-2">
                <h5 class="modal-title font-weight-bold text-white text-sm" id="modalCreateInformedConsentLabel">
                    <i class="fas fa-file-signature mr-1"></i> Lembar Persetujuan / Penolakan Tindakan Medis (Informed Consent)
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form-save-informed-consent">
                <input type="hidden" name="patient_id" id="consent-patient-id">
                <input type="hidden" name="visit_id" id="consent-visit-id">
                <input type="hidden" name="authorized_person_signature" id="consent-patient-signature-val">
                <input type="hidden" name="doctor_signature" id="consent-doctor-signature-val">
                
                <div class="modal-body p-3 text-xs" style="max-height: 80vh; overflow-y: auto;">
                    <div class="alert alert-info py-2 px-3 mb-2 text-xs">
                        <strong>Pasien Terpilih:</strong> <span id="consent-patient-label" class="font-weight-bold">-</span>
                    </div>

                    <!-- TEMPLATE AUTO-FILL SELECTOR -->
                    <div class="p-2.5 rounded mb-3 border" style="background: #f0fdfa; border-color: #99f6e4 !important;">
                        <label class="text-xs font-weight-bold text-dark mb-1">
                            <i class="fas fa-magic text-teal mr-1"></i> Pilih Template Edukasi Standar (Auto-Fill Instan):
                        </label>
                        <select id="consent-template-dropdown" class="form-control form-control-sm font-weight-bold text-dark border-teal">
                            <option value="">-- Ketik Manual atau Pilih Template Standar --</option>
                        </select>
                        <small class="text-muted d-block mt-1" style="font-size: 10px;">Memilih template akan otomatis mengisi nama tindakan, indikasi, risiko, komplikasi, dan prognosis.</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Dokter Pelaksana Tindakan <span class="text-danger">*</span></label>
                            <select name="doctor_id" id="consent-doctor-id" class="form-control form-control-sm font-weight-bold" required>
                                <option value="">-- Pilih Dokter Pelaksana --</option>
                                <?php foreach ($doctors as $doc): ?>
                                    <option value="<?= $doc->id ?>"><?= esc($doc->name) ?><?= !empty($doc->sip_number) ? ' (' . esc($doc->sip_number) . ')' : '' ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Jenis Pernyataan Tindakan <span class="text-danger">*</span></label>
                            <select name="consent_type" class="form-control form-control-sm font-weight-bold text-teal" required>
                                <option value="agree" selected>✔ PERSETUJUAN TINDAKAN KEDOKTERAN</option>
                                <option value="refuse">❌ PENOLAKAN TINDAKAN KEDOKTERAN</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Nama Tindakan Medis / Prosedur <span class="text-danger">*</span></label>
                            <input type="text" name="procedure_name" id="consent-procedure-name" class="form-control form-control-sm font-weight-bold" placeholder="Contoh: Ekstraksi Kuku, Cauter Kulit, Injeksi Vitamin" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Diagnosis Medis Terkait <span class="text-danger">*</span></label>
                            <input type="text" name="diagnosis" id="consent-diagnosis" class="form-control form-control-sm" placeholder="Contoh: Vulnus Laceratum, Veruka Vulgaris" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Indikasi Tindakan</label>
                            <textarea name="indication" id="consent-indication" class="form-control form-control-sm" rows="2" placeholder="Indikasi medis dilakukannya tindakan"></textarea>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Tata Cara / Prosedur Singkat</label>
                            <textarea name="procedure_desc" id="consent-procedure-desc" class="form-control form-control-sm" rows="2" placeholder="Penjelasan tata cara tindakan yang dilakukan"></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Risiko, Efek Samping &amp; Komplikasi</label>
                            <textarea name="risks_complications" id="consent-risks-complications" class="form-control form-control-sm" rows="2" placeholder="Pendarahan ringan, nyeri sementara, kemerahan..."></textarea>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Prognosis Tindakan</label>
                            <input type="text" name="prognosis" id="consent-prognosis" class="form-control form-control-sm" value="Dubia ad Bonam (Baik)">
                        </div>
                    </div>

                    <hr class="my-2">
                    <h6 class="font-weight-bold text-dark text-xs mb-2"><i class="fas fa-user-shield text-teal mr-1"></i> Penanggung Jawab Pasien / Saksi:</h6>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold">Nama Yang Menyatakan <span class="text-danger">*</span></label>
                            <input type="text" name="authorized_person_name" id="consent-person-name" class="form-control form-control-sm font-weight-bold" placeholder="Nama Pasien / Wali" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold">Hubungan dgn Pasien</label>
                            <select name="authorized_person_relation" class="form-control form-control-sm">
                                <option value="Diri Sendiri" selected>Diri Sendiri</option>
                                <option value="Suami / Istri">Suami / Istri</option>
                                <option value="Orang Tua / Ibu / Ayah">Orang Tua / Ibu / Ayah</option>
                                <option value="Anak">Anak</option>
                                <option value="Keluarga / Kerabat">Keluarga / Kerabat</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold">Nama Saksi Medis (Perawat)</label>
                            <input type="text" name="witness_name" class="form-control form-control-sm" placeholder="Nama Perawat Klinik">
                        </div>
                    </div>

                    <hr class="my-2">
                    <h6 class="font-weight-bold text-dark text-xs mb-2"><i class="fas fa-pen-nib text-teal mr-1"></i> Tanda Tangan Digital Langsung (iPad / Touchscreen / Mouse):</h6>

                    <div class="row">
                        <!-- Canvas Pasien/Wali -->
                        <div class="col-md-6 mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark">Tanda Tangan Pasien / Wali:</strong>
                                <button type="button" class="btn btn-xs btn-outline-secondary py-0" id="btn-clear-sig-patient"><i class="fas fa-eraser mr-1"></i> Hapus TTD</button>
                            </div>
                            <div class="border rounded bg-white" style="border: 2px dashed #0d9488 !important;">
                                <canvas id="canvas-sig-patient" style="width: 100%; height: 130px; display: block; touch-action: none; cursor: crosshair;"></canvas>
                            </div>
                            <small class="text-muted">Gunakan jari / Apple Pencil / mouse untuk tanda tangan di area kotak.</small>
                        </div>

                        <!-- Canvas Dokter -->
                        <div class="col-md-6 mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark">Tanda Tangan Dokter DPJP:</strong>
                                <button type="button" class="btn btn-xs btn-outline-secondary py-0" id="btn-clear-sig-doctor"><i class="fas fa-eraser mr-1"></i> Hapus TTD</button>
                            </div>
                            <div class="border rounded bg-white" style="border: 2px dashed #0d9488 !important;">
                                <canvas id="canvas-sig-doctor" style="width: 100%; height: 130px; display: block; touch-action: none; cursor: crosshair;"></canvas>
                            </div>
                            <small class="text-muted">Gunakan jari / Apple Pencil / mouse untuk tanda tangan dokter.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal btn-sm font-weight-bold" id="btn-submit-consent">
                        <i class="fas fa-save mr-1"></i> Simpan Dokumen Informed Consent
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL UPLOAD / AMBIL FOTO PASIEN IPAD (LEMBAR 6 & 7) -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalUploadMedicalPhoto" tabindex="-1" role="dialog" aria-labelledby="modalUploadMedicalPhotoLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-teal py-2">
                <h5 class="modal-title font-weight-bold text-white text-sm" id="modalUploadMedicalPhotoLabel">
                    <i class="fas fa-camera mr-1"></i> Ambil / Unggah Foto Dokumentasi Pasien (iPad)
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form-save-medical-photo" enctype="multipart/form-data">
                <input type="hidden" name="patient_id" id="photo-patient-id">
                <input type="hidden" name="visit_id" id="photo-visit-id">

                <div class="modal-body p-3 text-xs">
                    <div class="alert alert-info py-2 px-3 mb-3 text-xs">
                        <strong>Pasien:</strong> <span id="photo-patient-label" class="font-weight-bold">-</span>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Kategori Foto Dokumentasi <span class="text-danger">*</span></label>
                        <select name="category" class="form-control form-control-sm font-weight-bold" required>
                            <option value="before">🔴 Sebelum Tindakan (Before / Kondisi Awal)</option>
                            <option value="process">🟡 Sedang Tindakan (Process / Intra-Operative)</option>
                            <option value="after">🟢 Sesudah Tindakan (After / Hasil Akhir)</option>
                            <option value="other">⚪ Dokumentasi Lainnya / Berkas Penunjang</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Judul / Area Foto <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-sm font-weight-bold" placeholder="Contoh: Foto Luka Robek Dahi, Foto Gigi Premolar Kanan" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Pilih Berkas Foto / Potret Langsung dari iPad <span class="text-danger">*</span></label>
                        <div class="custom-file">
                            <input type="file" name="photo_file" id="input-photo-file" class="custom-file-input form-control-sm" accept="image/*" capture="environment" required>
                            <label class="custom-file-label text-truncate" for="input-photo-file">Pilih berkas foto / Kamera iPad...</label>
                        </div>
                        <small class="text-muted">Di iPad/Tablet/HP, klik tombol di atas untuk langsung membuka kamera belakang.</small>
                    </div>

                    <div id="photo-preview-container" class="text-center my-2 p-2 border rounded bg-light" style="display: none;">
                        <img id="photo-preview-img" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg'/%3E" alt="Preview Foto" style="max-height: 180px; max-width: 100%; object-fit: contain; border-radius: 4px;">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Keterangan Tambahan / Catatan Klinis</label>
                        <textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Catatan visual kondisi luka, warna, ukuran, dsb"></textarea>
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold">Nama Petugas Pengambil Foto</label>
                        <input type="text" name="taken_by" class="form-control form-control-sm" placeholder="Nama Perawat / Dokter" value="<?= esc(session()->get('user_name') ?: 'Perawat Klinik') ?>">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal btn-sm font-weight-bold" id="btn-submit-photo">
                        <i class="fas fa-upload mr-1"></i> Simpan Foto Dokumentasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Load seeded doctor list into JS variable
    const allDoctors = <?= json_encode($doctors) ?>;
    var tablePatients;
    var currentRmePatient = null;
    var sigCanvasPatient = null;
    var sigCanvasDoctor = null;

    $(document).ready(function() {
        // Inisialisasi DataTables Server-Side Processing (Aman dari Reinitialise Warning)
        if ($.fn.DataTable.isDataTable('#table-patients')) {
            $('#table-patients').DataTable().destroy();
        }
        tablePatients = $('#table-patients').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: false,
            destroy: true,
            ajax: {
                url: '<?= base_url('klinik/pendaftaran') ?>',
                type: 'GET'
            },
            order: [[0, 'desc']],
            columnDefs: [
                { targets: [6], orderable: false, className: 'text-center', responsivePriority: 1 },
                { targets: [0], className: 'text-center', responsivePriority: 2 },
                { targets: [2], responsivePriority: 3 },
                { targets: [1], responsivePriority: 4 },
                { targets: [4], className: 'text-center', responsivePriority: 5 },
                { targets: [3], className: 'text-center', responsivePriority: 6 },
                { targets: [5], responsivePriority: 7 }
            ],
            language: window.dtIndonesianLanguage,
            pageLength: 10
        });

        // Delegated Event Handler: Tombol Detail Identitas Pasien (Modal Popup)
        $(document).on('click', '.btn-show-patient-detail', function(e) {
            e.preventDefault();
            const patientId = $(this).data('id');
            if (patientId) {
                showPatientDetailModal(patientId);
            }
        });

        // Delegated Event Handler: Tombol Edit Pasien
        $(document).on('click', '.btn-edit-patient', function() {
            $('#edit-patient-id').val($(this).data('id'));
            $('#edit-nik').val($(this).data('nik'));
            $('#edit-name').val($(this).data('name'));
            $('#edit-gender').val($(this).data('gender'));
            $('#edit-pob').val($(this).data('pob'));
            $('#edit-dob').val($(this).data('dob'));
            $('#edit-phone').val($(this).data('phone'));
            $('#edit-address').val($(this).data('address'));
            $('#edit-emg-name').val($(this).data('emg-name'));
            $('#edit-emg-phone').val($(this).data('emg-phone'));
            $('#edit-bpjs').val($(this).data('bpjs'));
            $('#edit-tier').val($(this).data('tier') || 'regular');
            $('#edit-occupation').val($(this).data('occupation') || '');
            $('#edit-religion').val($(this).data('religion') || 'Islam');
            $('#edit-blood-type').val($(this).data('blood-type') || '-');
            $('#edit-marital-status').val($(this).data('marital-status') || 'Menikah');
            $('#edit-allergies').val($(this).data('allergies') || '');
            $('#edit-medical-history').val($(this).data('medical-history') || '');
        });

        // Delegated Event Handler: Tombol Rekam Medis (RME / Riwayat Kunjungan Pasien)
        $(document).on('click', '.btn-show-rme, .badge-rm-code', function(e) {
            e.preventDefault();
            const patientId = $(this).data('id');
            if (patientId) {
                showMedicalHistory(patientId);
            }
        });

        // =========================================================================
        // REGISTRASI KUNJUNGAN BARU & SISTEM TIKET ANTREAN
        // =========================================================================
        const allDoctorSchedules = <?= json_encode($doctorSchedules ?? []) ?>;
        const daysMap = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const todayName = daysMap[new Date().getDay()];
        let patientSearchTimer = null;

        // Auto-show thermal queue ticket modal if session flashdata is present
        <?php if (session()->getFlashdata('visit_ticket')): ?>
            setTimeout(function() {
                $('#modalQueueTicket').modal('show');
            }, 300);
        <?php endif; ?>

        // Helper: Format Tampilan Pasien Terpilih pada Modal Kunjungan
        function setPatientInVisitModal(id, name, rm, nik, phone, tier, bpjs, insurance) {
            $('#modal-patient-id').val(id);
            $('#card-patient-name').text(name || '-');
            $('#card-patient-rm').text(rm || '-');
            $('#card-patient-nik').text(nik || '-');
            $('#card-patient-phone').text(phone || '-');

            const tierLower = (tier || 'regular').toLowerCase();
            let tierBadge = '<span class="badge badge-light border text-muted ml-1" style="font-size:10px;">Reguler</span>';
            if (tierLower === 'gold') {
                tierBadge = '<span class="badge badge-warning ml-1" style="font-size:10px;"><i class="fas fa-crown mr-0.5"></i>Gold</span>';
            } else if (tierLower === 'vip' || tierLower === 'platinum') {
                tierBadge = '<span class="badge badge-dark ml-1" style="font-size:10px;"><i class="fas fa-gem mr-0.5"></i>VIP</span>';
            }
            $('#card-patient-tier-badge').html(tierBadge);

            if (bpjs && bpjs.toString().trim() !== '') {
                $('#card-patient-bpjs-info').html('BPJS: <strong class="text-success font-monospace">' + bpjs + '</strong>');
                $('#modal-bpjs-number').val(bpjs);
            } else {
                $('#card-patient-bpjs-info').text('BPJS: Belum terdaftar');
                $('#modal-bpjs-number').val('');
            }

            if (insurance) {
                $('#modal-payment-method').val('asuransi').trigger('change');
                $('#modal-insurance-id').val(insurance);
            } else if (bpjs && bpjs.toString().trim() !== '') {
                $('#modal-payment-method').val('bpjs').trigger('change');
            } else {
                $('#modal-payment-method').val('umum').trigger('change');
            }

            // Transisi Tampilan: Sembunyikan search box, tampilkan card terpilih
            $('#box-patient-search').hide();
            $('#patient-search-results-box').empty().hide();
            $('#box-patient-selected').slideDown(150);
        }

        // Live Search Autocomplete Pasien di dalam Visit Modal
        $('#modal-patient-search').on('input', function() {
            clearTimeout(patientSearchTimer);
            const q = $(this).val().trim();
            const $results = $('#patient-search-results-box');

            if (q.length === 0) {
                $results.empty().hide();
                return;
            }

            $results.html('<div class="p-2 text-center text-muted text-xs"><i class="fas fa-spinner fa-spin mr-1"></i> Mencari pasien terdaftar...</div>').show();

            patientSearchTimer = setTimeout(function() {
                $.ajax({
                    url: '<?= base_url('klinik/search-patients-ajax') ?>',
                    type: 'GET',
                    data: { q: q },
                    dataType: 'json',
                    success: function(res) {
                        if (res && res.status === 'success' && res.data && res.data.length > 0) {
                            let html = '';
                            res.data.forEach(function(p) {
                                const tLower = (p.membership_tier || 'regular').toLowerCase();
                                let tBadge = '<span class="badge badge-light border text-muted" style="font-size:10px;">Reguler</span>';
                                if (tLower === 'gold') {
                                    tBadge = '<span class="badge badge-warning" style="font-size:10px;"><i class="fas fa-crown mr-0.5"></i>Gold</span>';
                                } else if (tLower === 'vip' || tLower === 'platinum') {
                                    tBadge = '<span class="badge badge-dark" style="font-size:10px;"><i class="fas fa-gem mr-0.5"></i>VIP</span>';
                                }

                                const safeName = $('<div>').text(p.name).html();
                                const safeRm = $('<div>').text(p.no_rm).html();
                                const safeNik = $('<div>').text(p.nik || '-').html();
                                const safePhone = $('<div>').text(p.phone || '-').html();
                                const safeBpjs = $('<div>').text(p.bpjs_number || '').html();

                                html += `
                                    <a href="javascript:void(0)" class="list-group-item list-group-item-action py-2 px-3 btn-select-search-patient"
                                       data-id="${p.id}"
                                       data-name="${safeName}"
                                       data-rm="${safeRm}"
                                       data-nik="${safeNik}"
                                       data-phone="${safePhone}"
                                       data-tier="${p.membership_tier || 'regular'}"
                                       data-bpjs="${safeBpjs}"
                                       data-insurance="${p.insurance_provider_id || ''}">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong class="text-dark">${safeName}</strong>
                                                <span class="badge badge-teal ml-1" style="background:#0d9488; color:#fff;">${safeRm}</span>
                                                ${tBadge}
                                            </div>
                                            <small class="text-secondary">
                                                ${p.phone ? '<i class="fab fa-whatsapp text-success mr-1"></i>' + safePhone : (p.nik ? 'NIK: ' + safeNik : '')}
                                            </small>
                                        </div>
                                    </a>
                                `;
                            });
                            $results.html(html).show();
                        } else {
                            $results.html(`
                                <div class="p-2.5 text-center text-muted text-xs">
                                    <i class="fas fa-circle-exclamation text-warning mr-1"></i> Pasien tidak ditemukan.
                                    <div class="mt-1">
                                        <a href="javascript:void(0)" class="btn-quick-new-patient text-teal font-weight-bold">
                                            <i class="fas fa-user-plus mr-0.5"></i> Klik di sini untuk mendaftarkan pasien baru
                                        </a>
                                    </div>
                                </div>
                            `).show();
                        }
                    },
                    error: function() {
                        $results.html('<div class="p-2 text-center text-danger text-xs">Gagal melakukan pencarian. Silakan periksa koneksi.</div>').show();
                    }
                });
            }, 250);
        });

        // Event saat hasil pencarian pasien diklik
        $(document).on('click', '.btn-select-search-patient', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const rm = $(this).data('rm');
            const nik = $(this).data('nik');
            const phone = $(this).data('phone');
            const tier = $(this).data('tier') || 'regular';
            const bpjs = $(this).data('bpjs') || '';
            const insurance = $(this).data('insurance') || '';

            setPatientInVisitModal(id, name, rm, nik, phone, tier, bpjs, insurance);
        });

        // Tombol Ganti Pasien
        $(document).on('click', '.btn-change-patient', function() {
            $('#modal-patient-id').val('');
            $('#box-patient-selected').hide();
            $('#box-patient-search').slideDown(150);
            $('#modal-patient-search').val('').focus();
            $('#patient-search-results-box').empty().hide();
        });

        // Tombol Bersihkan Input Pencarian
        $('#btn-clear-patient-search').on('click', function() {
            $('#modal-patient-search').val('').focus();
            $('#patient-search-results-box').empty().hide();
        });

        // Tombol Quick Link ke Registrasi Pasien Baru
        $(document).on('click', '.btn-quick-new-patient', function() {
            $('#visitModal').modal('hide');
            setTimeout(function() {
                $('#registerPatientModal').modal('show');
            }, 400);
        });

        // Tombol "Registrasi Kunjungan Baru" Mandiri di Toolbar Header
        $(document).on('click', '.btn-new-visit-standalone', function() {
            $('#modal-patient-id').val('');
            $('#box-patient-selected').hide();
            $('#box-patient-search').show();
            $('#modal-patient-search').val('');
            $('#patient-search-results-box').empty().hide();
            $('#modal-complaint').val('');
            $('#modal-visit-type').val('poli').trigger('change');
            $('#modal-payment-method').val('umum').trigger('change');
        });

        // Delegated Event Handler: Tombol Kunjungan Pasien dari Baris Tabel
        $(document).on('click', '.btn-visit', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const rm = $(this).data('rm');
            const nik = $(this).data('nik') || '-';
            const phone = $(this).data('phone') || '-';
            const tier = $(this).data('tier') || 'regular';
            const bpjs = $(this).data('bpjs') || '';
            const insurance = $(this).data('insurance') || '';

            setPatientInVisitModal(id, name, rm, nik, phone, tier, bpjs, insurance);
            $('#modal-visit-type').val('poli').trigger('change');
        });

        // Event Hook: Setiap kali modal Registrasi Kunjungan Baru dibuka
        $('#visitModal').on('show.bs.modal', function() {
            const $btn = $('#btn-submit-visit');
            $btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Kirim ke Antrean &amp; Cetak Tiket');

            const currentPid = $('#modal-patient-id').val();
            if (currentPid && currentPid.trim() !== '') {
                $('#box-patient-selected').show();
                $('#box-patient-search').hide();
            } else {
                $('#box-patient-selected').hide();
                $('#box-patient-search').show();
                setTimeout(function() {
                    $('#modal-patient-search').focus();
                }, 300);
            }

            if (!$('#modal-visit-type').val()) {
                $('#modal-visit-type').val('poli');
            }
            if (!$('#modal-polyclinic-id').val()) {
                const firstPoly = $('#modal-polyclinic-id option[value!=""]:first').val();
                if (firstPoly) {
                    $('#modal-polyclinic-id').val(firstPoly);
                }
            }

            if ($('#modal-visit-type').val() === 'poli') {
                $('#group-polyclinic').show();
                $('#group-tindakan').hide();
                $('#modal-service-id').val('');
                $('#label-doctor').html('Dokter Pemeriksa <span class="text-danger">*</span>');
                filterDoctorsByPolyclinic();
            } else {
                $('#group-polyclinic').hide();
                $('#group-tindakan').show();
                $('#label-doctor').html('Dokter Pelaksana / PJ Tindakan <span class="text-danger">*</span>');
                filterDoctorsByTindakan();
            }
        });

        $('#visitModal').on('hidden.bs.modal', function() {
            const $btn = $('#btn-submit-visit');
            $btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Kirim ke Antrean &amp; Cetak Tiket');
            $('#patient-search-results-box').empty().hide();
        });

        // Handler saat Visit Type Berubah (Poli vs Tindakan Medis / Kategori Kustom + FK Relasi)
        function rebuildTindakanOptions(allowedIds) {
            const $sel = $('#modal-service-id');
            const currentVal = $sel.val();
            const list = window.allTindakanServices || [];
            const hasFilter = Array.isArray(allowedIds) && allowedIds.length > 0;
            const allowedSet = new Set((allowedIds || []).map(Number));
            const grouped = {};
            list.forEach(function(srv) {
                if (srv.price === null || srv.price === undefined) return;
                if (hasFilter && !allowedSet.has(Number(srv.id))) return;
                const grp = srv.parent_name || 'Standalone / Umum';
                if (!grouped[grp]) grouped[grp] = [];
                grouped[grp].push(srv);
            });
            let html = '<option value="">-- Pilih Tindakan Medis --</option>';
            Object.keys(grouped).forEach(function(grp) {
                html += '<optgroup label="' + String(grp).replace(/"/g, '&quot;') + '">';
                grouped[grp].forEach(function(item) {
                    const priceFmt = Number(item.price || 0).toLocaleString('id-ID');
                    html += '<option value="' + item.id + '">' + item.name + ' (Rp ' + priceFmt + ')</option>';
                });
                html += '</optgroup>';
            });
            $sel.html(html);
            if (currentVal && $sel.find('option[value="' + currentVal + '"]').length) {
                $sel.val(currentVal);
            }
        }

        $('#modal-visit-type').change(function() {
            const type = $(this).val();
            const vcCfg = (window.visitCategoryMap && window.visitCategoryMap[type]) ? window.visitCategoryMap[type] : null;
            if (type === 'poli') {
                $('#group-polyclinic').slideDown(150);
                $('#group-tindakan').slideUp(150);
                $('#modal-service-id').val('');
                $('#label-doctor').html('Dokter Pemeriksa <span class="text-danger">*</span>');
                filterDoctorsByPolyclinic();
            } else {
                $('#group-polyclinic').slideUp(150);
                $('#group-tindakan').slideDown(150);
                $('#label-doctor').html('Dokter Pelaksana / PJ Tindakan <span class="text-danger">*</span>');
                rebuildTindakanOptions(vcCfg && Array.isArray(vcCfg.service_ids) ? vcCfg.service_ids : []);
                filterDoctorsByTindakan();
            }
            if (vcCfg) {
                if (vcCfg.doctor_id && $('#modal-doctor-id option[value="' + vcCfg.doctor_id + '"]').length) {
                    $('#modal-doctor-id').val(String(vcCfg.doctor_id)).trigger('change');
                }
                if (vcCfg.room_id && $('#modal-room-id option[value="' + vcCfg.room_id + '"]').length) {
                    $('#modal-room-id').val(String(vcCfg.room_id)).trigger('change');
                }
            }
        });

        // Handler saat Penjamin Bayar Berubah (Umum vs BPJS vs Asuransi)
        $('#modal-payment-method').change(function() {
            const val = $(this).val();
            if (val === 'asuransi') {
                $('#grp-modal-insurance').slideDown(200);
                $('#grp-modal-bpjs').slideUp(200);
            } else if (val === 'bpjs') {
                $('#grp-modal-bpjs').slideDown(200);
                $('#grp-modal-insurance').slideUp(200);
                $('#modal-insurance-id').val('');
            } else {
                $('#grp-modal-insurance').slideUp(200);
                $('#grp-modal-bpjs').slideUp(200);
                $('#modal-insurance-id').val('');
            }
        });

        $('#modal-polyclinic-id').change(function() {
            filterDoctorsByPolyclinic();
        });

        $('#modal-service-id').change(function() {
            filterDoctorsByTindakan();
        });

        $('#modal-doctor-id').change(function() {
            const selectedOpt = $(this).find(':selected');
            const targetRoom = selectedOpt.data('room');
            if (targetRoom) {
                $('#modal-room-id').val(targetRoom);
            }
        });

        // Filter Dokter Berdasarkan Poliklinik & Jadwal Praktek Hari Ini
        function filterDoctorsByPolyclinic() {
            let polyId = $('#modal-polyclinic-id').val();
            const docSelect = $('#modal-doctor-id');
            const hintSched = $('#hint-doctor-sched');
            docSelect.empty();
            hintSched.empty();

            if (!polyId) {
                const firstPoly = $('#modal-polyclinic-id option[value!=""]:first').val();
                if (firstPoly) {
                    $('#modal-polyclinic-id').val(firstPoly);
                    polyId = firstPoly;
                }
            }

            if (!polyId) {
                docSelect.append('<option value="">-- Pilih Poliklinik Terlebih Dahulu --</option>');
                return;
            }

            let docs = allDoctors.filter(d => (d.polyclinic_id == polyId || (d.category_id == 1 && !d.polyclinic_id)) && (d.status === 'active' || !d.status));
            
            // Fallback: Jika tidak ada dokter khusus poli ini, tampilkan semua dokter aktif
            if (docs.length === 0) {
                docs = allDoctors.filter(d => d.status === 'active' || !d.status);
            }

            if (docs.length === 0) {
                docSelect.append('<option value="">Tidak ada dokter aktif</option>');
            } else {
                let autoSelectedRoom = null;
                let autoSelectedDocId = docs[0].id;
                let activeTodayCount = 0;

                docs.forEach(d => {
                    const schedToday = allDoctorSchedules.find(s => s.doctor_id == d.id && s.day_of_week === todayName);
                    let badgeSched = '';
                    let roomIdAttr = (window.doctorRoomMap && window.doctorRoomMap[String(d.id)]) ? window.doctorRoomMap[String(d.id)] : '';
                    if (schedToday) {
                        badgeSched = ` (⭐ Praktek Hari Ini: ${schedToday.start_time.substring(0,5)}-${schedToday.end_time.substring(0,5)})`;
                        if (schedToday.room_id) {
                            roomIdAttr = schedToday.room_id;
                            autoSelectedRoom = schedToday.room_id;
                        }
                        autoSelectedDocId = d.id;
                        activeTodayCount++;
                    } else if (roomIdAttr && !autoSelectedRoom) {
                        autoSelectedRoom = roomIdAttr;
                    }
                    docSelect.append(`<option value="${d.id}" data-room="${roomIdAttr}">${d.name}${badgeSched}</option>`);
                });

                if (autoSelectedDocId) {
                    docSelect.val(autoSelectedDocId).trigger('change');
                }

                if (autoSelectedRoom) {
                    $('#modal-room-id').val(autoSelectedRoom);
                }

                if (activeTodayCount > 0) {
                    hintSched.html(`<i class="fas fa-calendar-check text-success mr-1"></i> Terdapat <strong>${activeTodayCount} dokter</strong> berjadwal praktek hari ini (${todayName}).`);
                } else {
                    hintSched.html(`<i class="fas fa-clock text-muted mr-1"></i> Dokter jaga poliklinik siap melayani.`);
                }
            }
        }

        // Filter Dokter Berdasarkan Tindakan Medis
        function filterDoctorsByTindakan() {
            const serviceId = $('#modal-service-id').val();
            const docSelect = $('#modal-doctor-id');
            const hintSched = $('#hint-doctor-sched');
            docSelect.empty();
            hintSched.empty();

            if (!serviceId) {
                loadAllDoctors();
                return;
            }

            let docs = allDoctors.filter(d => (d.tindakan_id == serviceId || d.category_id == 2) && (d.status === 'active' || !d.status));
            if (docs.length === 0) {
                docs = allDoctors.filter(d => d.status === 'active' || !d.status);
            }

            if (docs.length === 0) {
                docSelect.append('<option value="">Tidak ada dokter aktif</option>');
            } else {
                docs.forEach((d) => {
                    const roomIdAttr = (window.doctorRoomMap && window.doctorRoomMap[String(d.id)]) ? window.doctorRoomMap[String(d.id)] : '';
                    docSelect.append('<option value="' + d.id + '" data-room="' + roomIdAttr + '">' + d.name + (d.fee_per_pasien > 0 ? ' (Fee: Rp ' + Number(d.fee_per_pasien).toLocaleString('id-ID') + ')' : '') + '</option>');
                });
                docSelect.val(docs[0].id).trigger('change');
            }
        }

        function loadAllDoctors() {
            const docSelect = $('#modal-doctor-id');
            docSelect.empty();
            let docs = allDoctors.filter(d => d.status === 'active' || !d.status);

            if (docs.length === 0) {
                docSelect.append('<option value="">Tidak ada dokter aktif</option>');
            } else {
                docs.forEach(d => {
                    const roomIdAttr = (window.doctorRoomMap && window.doctorRoomMap[String(d.id)]) ? window.doctorRoomMap[String(d.id)] : '';
                    docSelect.append('<option value="' + d.id + '" data-room="' + roomIdAttr + '">' + d.name + (d.fee_per_pasien > 0 ? ' (Fee: Rp ' + Number(d.fee_per_pasien).toLocaleString('id-ID') + ')' : '') + '</option>');
                });
                docSelect.val(docs[0].id).trigger('change');
            }
        }

        // Submit Listener: Validasi Eksplisit & Anti Double-Submit
        $('#form-visit-registration').on('submit', function(e) {
            const patientId = $('#modal-patient-id').val();
            if (!patientId || patientId.trim() === '') {
                e.preventDefault();
                alert('Data Pasien belum dipilih. Silakan cari dan pilih pasien terlebih dahulu dari kotak pencarian di atas.');
                $('#modal-patient-search').focus();
                return false;
            }

            const visitType = $('#modal-visit-type').val() || 'poli';
            if (visitType === 'poli') {
                const polyId = $('#modal-polyclinic-id').val();
                if (!polyId) {
                    e.preventDefault();
                    alert('Silakan pilih Poliklinik Tujuan terlebih dahulu.');
                    $('#modal-polyclinic-id').focus();
                    return false;
                }
            } else {
                const serviceId = $('#modal-service-id').val();
                if (!serviceId) {
                    e.preventDefault();
                    alert('Silakan pilih Tindakan Medis terlebih dahulu.');
                    $('#modal-service-id').focus();
                    return false;
                }
            }

            const docId = $('#modal-doctor-id').val();
            if (!docId) {
                e.preventDefault();
                alert('Silakan pilih Dokter Pemeriksa terlebih dahulu.');
                $('#modal-doctor-id').focus();
                return false;
            }

            const paymentMethod = $('#modal-payment-method').val();
            if (paymentMethod === 'asuransi') {
                const insId = $('#modal-insurance-id').val();
                if (!insId) {
                    e.preventDefault();
                    alert('Silakan pilih Mitra Asuransi Rekanan.');
                    $('#modal-insurance-id').focus();
                    return false;
                }
            }

            // Kunci tombol submit & beri feedback visual loading
            $('#btn-submit-visit').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Mendaftarkan Antrean &amp; Billing...');
            return true;
        });

        // Isolated Thermal Slip Printing Handler
        window.printThermalSlip = function() {
            const content = document.getElementById('thermal-ticket-slip');
            if (!content) {
                window.print();
                return;
            }
            const win = window.open('', '_blank', 'width=450,height=600');
            win.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Tiket Antrean Pasien</title>
                    <style>
                        @page { size: 80mm auto; margin: 0; }
                        body {
                            font-family: 'Courier New', Courier, monospace;
                            margin: 3mm;
                            padding: 0;
                            font-size: 12px;
                            color: #000;
                            background: #fff;
                        }
                        table { width: 100%; border-collapse: collapse; }
                        td { padding: 2px 0; vertical-align: top; font-size: 11px; }
                        .text-center { text-align: center; }
                        .font-weight-bold { font-weight: bold; }
                        .border-bottom { border-bottom: 1px solid #000; }
                        .border-top { border-top: 1px dashed #000; }
                        .text-uppercase { text-transform: uppercase; }
                        .text-muted { color: #555; }
                    </style>
                </head>
                <body onload="window.print(); window.close();">
                    ${content.innerHTML}
                </body>
                </html>
            `);
            win.document.close();
        };

        // =========================================================================
        // DIGITAL SIGNATURE CANVAS INITIALIZER (FOR TOUCHSCREEN, IPAD, & MOUSE)
        // =========================================================================
        function setupSignaturePad(canvasId, clearBtnId, hiddenInputId) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) return null;
            const ctx = canvas.getContext('2d');
            let drawing = false;

            function resize() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                ctx.scale(ratio, ratio);
                ctx.strokeStyle = "#000080"; // Navy ink
                ctx.lineWidth = 2.5;
                ctx.lineCap = "round";
                ctx.lineJoin = "round";
            }
            resize();

            function getPos(e) {
                const rect = canvas.getBoundingClientRect();
                const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                return {
                    x: clientX - rect.left,
                    y: clientY - rect.top
                };
            }

            function start(e) {
                drawing = true;
                const p = getPos(e);
                ctx.beginPath();
                ctx.moveTo(p.x, p.y);
                if (e.cancelable) e.preventDefault();
            }

            function draw(e) {
                if (!drawing) return;
                const p = getPos(e);
                ctx.lineTo(p.x, p.y);
                ctx.stroke();
                if (e.cancelable) e.preventDefault();
            }

            function stop() {
                if (!drawing) return;
                drawing = false;
                if (hiddenInputId) {
                    const hidden = document.getElementById(hiddenInputId);
                    if (hidden) hidden.value = canvas.toDataURL('image/png');
                }
            }

            canvas.addEventListener('mousedown', start);
            canvas.addEventListener('mousemove', draw);
            window.addEventListener('mouseup', stop);

            canvas.addEventListener('touchstart', start, { passive: false });
            canvas.addEventListener('touchmove', draw, { passive: false });
            window.addEventListener('touchend', stop);

            if (clearBtnId) {
                $('#' + clearBtnId).off('click').on('click', function(e) {
                    e.preventDefault();
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    if (hiddenInputId) {
                        const hidden = document.getElementById(hiddenInputId);
                        if (hidden) hidden.value = '';
                    }
                });
            }

            return { canvas, ctx, resize };
        }

        // Buka Modal Buat Informed Consent (Lembar 4 & 5)
        $('#btn-open-modal-consent').on('click', function() {
            if (!currentRmePatient) return;
            $('#consent-patient-id').val(currentRmePatient.id);
            $('#consent-patient-label').text(currentRmePatient.name + ' (' + currentRmePatient.no_rm + ')');
            $('#consent-person-name').val(currentRmePatient.name);
            $('#form-save-informed-consent')[0].reset();
            $('#consent-patient-id').val(currentRmePatient.id);
            $('#consent-person-name').val(currentRmePatient.name);
            $('#consent-patient-signature-val').val('');
            $('#consent-doctor-signature-val').val('');

            $('#modalCreateInformedConsent').modal('show');
            
            // Muat Template Informed Consent jika belum dimuat
            if ($('#consent-template-dropdown option').length <= 1) {
                $.getJSON('<?= base_url('system/master-klinik/consent-templates-json') ?>', function(res) {
                    if (res.status === 'success' && res.data) {
                        window.consentTemplatesData = res.data;
                        let optHtml = '<option value="">-- Ketik Manual atau Pilih Template Standar --</option>';
                        res.data.forEach(function(t, idx) {
                            optHtml += '<option value="' + idx + '">' + t.template_title + '</option>';
                        });
                        $('#consent-template-dropdown').html(optHtml);
                    }
                });
            }

            setTimeout(function() {
                sigCanvasPatient = setupSignaturePad('canvas-sig-patient', 'btn-clear-sig-patient', 'consent-patient-signature-val');
                sigCanvasDoctor = setupSignaturePad('canvas-sig-doctor', 'btn-clear-sig-doctor', 'consent-doctor-signature-val');
            }, 300);
        });

        // Event saat template informed consent dipilih
        $('#consent-template-dropdown').on('change', function() {
            const idx = $(this).val();
            if (idx !== '' && window.consentTemplatesData && window.consentTemplatesData[idx]) {
                const t = window.consentTemplatesData[idx];
                $('#consent-procedure-name').val(t.procedure_action || t.template_title);
                $('#consent-diagnosis').val(t.diagnosis_indication || '');
                $('#consent-indication').val(t.diagnosis_indication || '');
                $('#consent-procedure-desc').val(t.procedure_action || '');
                $('#consent-risks-complications').val(t.risks_complications || '');
                $('#consent-prognosis').val(t.prognosis || 'Dubia ad Bonam (Baik)');
            }
        });

        // Submit Form Informed Consent (Lembar 4 & 5)
        $('#form-save-informed-consent').on('submit', function(e) {
            e.preventDefault();
            const $btn = $('#btn-submit-consent');
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan Dokumen...');

            const formData = $(this).serialize();

            $.ajax({
                url: '<?= base_url('klinik/save-informed-consent') ?>',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(resp) {
                    $btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Dokumen Informed Consent');
                    if (resp.status === 'success') {
                        if (typeof toastr !== 'undefined') toastr.success(resp.message);
                        $('#modalCreateInformedConsent').modal('hide');
                        if (currentRmePatient) showMedicalHistory(currentRmePatient.id);
                    } else {
                        alert(resp.message || 'Gagal menyimpan persetujuan tindakan.');
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Dokumen Informed Consent');
                    alert('Terjadi kesalahan koneksi server saat menyimpan Informed Consent.');
                }
            });
        });

        // Hapus Dokumen Informed Consent
        $(document).on('click', '.btn-delete-consent', function() {
            const consentId = $(this).data('id');
            const procName = $(this).data('procedure');
            if (!confirm('Apakah Anda yakin ingin menghapus dokumen Informed Consent "' + procName + '"?')) {
                return;
            }

            $.ajax({
                url: '<?= base_url('klinik/delete-informed-consent') ?>/' + consentId,
                type: 'GET',
                dataType: 'json',
                success: function(resp) {
                    if (resp.status === 'success') {
                        if (typeof toastr !== 'undefined') toastr.success(resp.message);
                        if (currentRmePatient) showMedicalHistory(currentRmePatient.id);
                    } else {
                        alert(resp.message || 'Gagal menghapus dokumen.');
                    }
                }
            });
        });

        // Buka Modal Upload Foto Klinis iPad (Lembar 6 & 7)
        $('#btn-open-modal-photo').on('click', function() {
            if (!currentRmePatient) return;
            $('#photo-patient-id').val(currentRmePatient.id);
            $('#photo-patient-label').text(currentRmePatient.name + ' (' + currentRmePatient.no_rm + ')');
            $('#form-save-medical-photo')[0].reset();
            $('#photo-patient-id').val(currentRmePatient.id);
            $('#photo-preview-container').hide();
            $('#modalUploadMedicalPhoto').modal('show');
        });

        // Preview Foto saat dipilih / diambil dari iPad Camera
        $('#input-photo-file').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                $(this).next('.custom-file-label').text(file.name);
                const reader = new FileReader();
                reader.onload = function(evt) {
                    $('#photo-preview-img').attr('src', evt.target.result);
                    $('#photo-preview-container').show();
                };
                reader.readAsDataURL(file);
            }
        });

        // Submit Upload Foto Klinis iPad (Lembar 6 & 7)
        $('#form-save-medical-photo').on('submit', function(e) {
            e.preventDefault();
            const $btn = $('#btn-submit-photo');
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Mengunggah Foto...');

            const formData = new FormData(this);

            $.ajax({
                url: '<?= base_url('klinik/save-medical-photo') ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(resp) {
                    $btn.prop('disabled', false).html('<i class="fas fa-upload mr-1"></i> Simpan Foto Dokumentasi');
                    if (resp.status === 'success') {
                        if (typeof toastr !== 'undefined') toastr.success(resp.message);
                        $('#modalUploadMedicalPhoto').modal('hide');
                        if (currentRmePatient) showMedicalHistory(currentRmePatient.id);
                    } else {
                        alert(resp.message || 'Gagal mengunggah foto pasien.');
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).html('<i class="fas fa-upload mr-1"></i> Simpan Foto Dokumentasi');
                    alert('Terjadi kesalahan koneksi server saat mengunggah foto.');
                }
            });
        });

        // Hapus Foto Klinis
        $(document).on('click', '.btn-delete-photo', function() {
            const photoId = $(this).data('id');
            const title = $(this).data('title');
            if (!confirm('Apakah Anda yakin ingin menghapus foto "' + title + '"?')) {
                return;
            }

            $.ajax({
                url: '<?= base_url('klinik/delete-medical-photo') ?>/' + photoId,
                type: 'GET',
                dataType: 'json',
                success: function(resp) {
                    if (resp.status === 'success') {
                        if (typeof toastr !== 'undefined') toastr.success(resp.message);
                        if (currentRmePatient) showMedicalHistory(currentRmePatient.id);
                    } else {
                        alert(resp.message || 'Gagal menghapus foto.');
                    }
                }
            });
        });
    });

    /**
     * Submit Aksi Ekspor Database Pasien (Excel atau Cetak PDF)
     */
    function submitExportAction(type) {
        const startDate = $('#export-start-date').val();
        const endDate   = $('#export-end-date').val();
        const gender    = $('#export-gender').val();
        const tier      = $('#export-tier').val();

        const params = new URLSearchParams();
        if (startDate) params.append('start_date', startDate);
        if (endDate) params.append('end_date', endDate);
        if (gender) params.append('gender', gender);
        if (tier) params.append('tier', tier);

        let targetUrl = '';
        if (type === 'excel') {
            targetUrl = '<?= base_url('klinik/export-pasien-excel') ?>?' + params.toString();
            window.location.href = targetUrl;
        } else {
            targetUrl = '<?= base_url('klinik/cetak-laporan-pasien') ?>?' + params.toString();
            window.open(targetUrl, '_blank');
        }

        $('#modalExportPasien').modal('hide');
    }

    /**
     * Menampilkan Modal Detail Identitas Lengkap Pasien
     */
    function showPatientDetailModal(patientId) {
        $('#modalPatientDetail').modal('show');
        $('#detail-loading').show();
        $('#detail-content').hide();

        $.getJSON('<?= base_url('klinik/patient-rme-json') ?>/' + patientId, function(res) {
            if (res.status === 'success') {
                const p = res.patient;
                
                // Avatar & Header
                $('#detail-patient-avatar').text(p.name ? p.name.charAt(0).toUpperCase() : 'P');
                $('#detail-patient-name').text(p.name);
                $('#detail-patient-sub').text('No. RM: ' + p.no_rm + ' | NIK: ' + (p.nik || '-'));
                $('#detail-badge-rm').text(p.no_rm);
                
                const tier = (p.membership_tier || 'regular').toLowerCase();
                let tierText = 'Reguler';
                if (tier === 'gold') tierText = '🟡 Gold Member';
                else if (tier === 'vip' || tier === 'platinum') tierText = '⚫ VIP Member';
                $('#detail-badge-tier').text(tierText);

                $('#detail-badge-gender').html(p.gender === 'L' ? '<span class="badge badge-primary"><i class="fas fa-mars mr-1"></i>Laki-laki</span>' : '<span class="badge badge-danger"><i class="fas fa-venus mr-1"></i>Perempuan</span>');
                $('#detail-created-at').text(p.created_at ? new Date(p.created_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' }) : '-');

                // Demographic Table
                $('#detail-nik').text(': ' + (p.nik || '-'));
                $('#detail-name').text(': ' + p.name);
                $('#detail-pob-dob').text(': ' + (p.place_of_birth || '-') + ', ' + (p.date_of_birth ? new Date(p.date_of_birth).toLocaleDateString('id-ID') : '-'));
                $('#detail-age').text(': ' + res.age);
                $('#detail-occupation').text(': ' + (p.occupation || '-'));
                $('#detail-religion').text(': ' + (p.religion || 'Islam'));
                $('#detail-blood-type').text(': ' + (p.blood_type || '-'));
                $('#detail-marital-status').text(': ' + (p.marital_status || '-'));
                $('#detail-bpjs').text(': ' + (p.bpjs_number || 'Umum / Non-BPJS'));

                // Contact & Medical Table
                let phoneHtml = ': -';
                if (p.phone) {
                    let clean = p.phone.replace(/[^0-9]/g, '');
                    if (clean.startsWith('0')) clean = '62' + clean.substr(1);
                    phoneHtml = ': <a href="https://wa.me/' + clean + '" target="_blank" class="text-success font-weight-bold"><i class="fab fa-whatsapp mr-1"></i>' + p.phone + '</a>';
                }
                $('#detail-phone').html(phoneHtml);
                $('#detail-address').text(': ' + (p.address || '-'));
                $('#detail-emg').text(': ' + (p.emergency_contact_name || '-') + (p.emergency_contact_phone ? ' (' + p.emergency_contact_phone + ')' : ''));

                $('#detail-allergies').text(p.allergies || 'TIDAK ADA CATATAN ALERGI');
                $('#detail-medical-history').text(p.medical_history || 'Tidak ada riwayat penyakit terdahulu.');

                // Stats
                $('#detail-count-visits').text(res.totalVisits || 0);
                $('#detail-last-visit').text(res.lastVisitDate ? new Date(res.lastVisitDate).toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' }) : 'Belum Ada');
                $('#detail-count-consents').text(res.informedConsents ? res.informedConsents.length : 0);

                // Action Links
                $('#detail-btn-full-page').attr('href', '<?= base_url('klinik/pasien') ?>/' + p.id);
                $('#detail-btn-print-card').attr('href', '<?= base_url('klinik/kartu-pasien') ?>/' + p.id);

                $('#detail-btn-quick-visit').off('click').on('click', function() {
                    $('#modalPatientDetail').modal('hide');
                    $('#modal-patient-id').val(p.id);
                    $('#modal-patient-name').val(p.name + ' (' + p.no_rm + ')');
                    
                    if (p.insurance_provider_id) {
                        $('#modal-payment-method').val('asuransi').trigger('change');
                        $('#modal-insurance-id').val(p.insurance_provider_id);
                    } else if (p.bpjs_number && p.bpjs_number.trim() !== '') {
                        $('#modal-payment-method').val('bpjs').trigger('change');
                    } else {
                        $('#modal-payment-method').val('umum').trigger('change');
                    }

                    if (!$('#modal-polyclinic-id').val()) {
                        const firstPoly = $('#modal-polyclinic-id option[value!=""]:first').val();
                        if (firstPoly) {
                            $('#modal-polyclinic-id').val(firstPoly);
                        }
                    }

                    $('#modal-visit-type').val('poli').trigger('change');
                    $('#visitModal').modal('show');
                });

                $('#detail-btn-quick-rme').off('click').on('click', function() {
                    $('#modalPatientDetail').modal('hide');
                    showMedicalHistory(p.id);
                });

                $('#detail-loading').hide();
                $('#detail-content').show();
            } else {
                alert('Gagal mengambil data detail pasien.');
                $('#modalPatientDetail').modal('hide');
            }
        }).fail(function() {
            alert('Terjadi kesalahan saat memuat detail pasien.');
            $('#modalPatientDetail').modal('hide');
        });
    }

    /**
     * Menampilkan Modal Riwayat Rekam Medis (RME) Pasien Sesuai 7 Lembar Gitria Farma
     */
    function showMedicalHistory(patientId) {
        $('#modalMedicalHistory').modal('show');
        $('#rme-loading').show();
        $('#rme-content').hide();

        $.getJSON('<?= base_url('klinik/patient-rme-json') ?>/' + patientId, function(res) {
            if (res.status === 'success') {
                const p = res.patient;
                currentRmePatient = p;
                const visits = res.visits || [];
                const cumulativeMeds = res.cumulativeMeds || [];
                const letters = res.letters || [];
                const labOrders = res.labOrders || [];
                const informedConsents = res.informedConsents || [];
                const medicalPhotos = res.medicalPhotos || [];
                const initial = res.initialAssessment;
                const latestV = res.latestVitals;

                // Set Print Summary URL
                $('#rme-btn-print-summary').attr('href', '<?= base_url('klinik/cetak-ringkasan-rme') ?>/' + p.id);

                // Header Profile
                $('#rme-patient-name').text(p.name);
                $('#rme-patient-rm').text(p.no_rm);
                $('#rme-patient-nik').text(p.nik || '-');
                $('#rme-patient-gender-badge').html(p.gender === 'L' ? '<span class="text-primary font-weight-bold"><i class="fas fa-mars mr-1"></i>Laki-laki</span>' : '<span class="text-danger font-weight-bold"><i class="fas fa-venus mr-1"></i>Perempuan</span>');
                $('#rme-patient-pob-dob').text((p.place_of_birth || '-') + ', ' + (p.date_of_birth ? new Date(p.date_of_birth).toLocaleDateString('id-ID') : '-'));
                $('#rme-patient-age').text(res.age);
                $('#rme-patient-phone').text(p.phone || '-');
                $('#rme-patient-bpjs').text(p.bpjs_number || '-');
                $('#rme-patient-address').text(p.address || '-');
                $('#rme-patient-emg').text((p.emergency_contact_name || '-') + (p.emergency_contact_phone ? ' (' + p.emergency_contact_phone + ')' : ''));
                $('#rme-total-visits').text(res.totalVisits);
                $('#rme-last-visit-date').text(res.lastVisitDate ? new Date(res.lastVisitDate).toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' }) : '-');
                $('#rme-last-bmi-status').text(latestV && latestV.bmi_status ? `${latestV.bmi_status} (${latestV.bmi})` : '-');

                // Counters
                $('#rme-count-visits').text(visits.length);
                $('#l3-total-visits').text(visits.length);
                $('#rme-count-consents').text(informedConsents.length);
                $('#rme-count-photos').text(medicalPhotos.length);
                $('#rme-count-letters-lab').text(letters.length + labOrders.length);

                // Setup quick visit button from inside modal
                $('#rme-btn-new-visit').off('click').on('click', function() {
                    $('#modalMedicalHistory').modal('hide');
                    $('#modal-patient-id').val(p.id);
                    $('#modal-patient-name').val(p.name + ' (' + p.no_rm + ')');
                    
                    if (p.insurance_provider_id) {
                        $('#modal-payment-method').val('asuransi').trigger('change');
                        $('#modal-insurance-id').val(p.insurance_provider_id);
                    } else if (p.bpjs_number && p.bpjs_number.trim() !== '') {
                        $('#modal-payment-method').val('bpjs').trigger('change');
                    } else {
                        $('#modal-payment-method').val('umum').trigger('change');
                    }

                    if (!$('#modal-polyclinic-id').val()) {
                        const firstPoly = $('#modal-polyclinic-id option[value!=""]:first').val();
                        if (firstPoly) {
                            $('#modal-polyclinic-id').val(firstPoly);
                        }
                    }

                    $('#modal-visit-type').val('poli').trigger('change');
                    $('#visitModal').modal('show');
                });

                // =========================================================================
                // LEMBAR 1: IDENTITAS SOSIAL & BIODATA PASIEN
                // =========================================================================
                $('#l1-name').text(p.name);
                $('#l1-rm').text(p.no_rm);
                $('#l1-nik').text(p.nik || '-');
                $('#l1-pob-dob').text((p.place_of_birth || '-') + ', ' + (p.date_of_birth ? new Date(p.date_of_birth).toLocaleDateString('id-ID') : '-'));
                $('#l1-gender-age').text((p.gender === 'L' ? 'Laki-Laki' : 'Perempuan') + ' / ' + res.age);
                $('#l1-occupation').text(p.occupation || '- (Belum Diisi)');
                $('#l1-religion').text(p.religion || '-');
                $('#l1-blood-type').text(p.blood_type || '-');
                $('#l1-marital-status').text(p.marital_status || '-');
                $('#l1-phone').text(p.phone || '-');
                $('#l1-address').text(p.address || '-');
                $('#l1-emg').text((p.emergency_contact_name || '-') + (p.emergency_contact_phone ? ' (' + p.emergency_contact_phone + ')' : ''));
                $('#l1-bpjs').text(p.bpjs_number || 'Umum (Non-BPJS)');
                $('#l1-allergies').html(p.allergies ? '<span class="text-danger font-weight-bold">' + p.allergies + '</span>' : '<span class="text-muted font-italic">Tidak ada riwayat alergi yang tercatat</span>');
                $('#l1-med-history').text(p.medical_history || 'Tidak ada riwayat penyakit terdahulu');

                // =========================================================================
                // LEMBAR 2: ASESMEN AWAL KEPERAWATAN & MEDIS PASIEN BARU
                // =========================================================================
                const l2Container = $('#l2-initial-container');
                l2Container.empty();

                if (!initial) {
                    l2Container.html(`
                        <div class="text-center p-4 text-muted">
                            <i class="fas fa-file-signature fa-2x mb-2 text-secondary"></i>
                            <h6>Belum Ada Rekam Asesmen Awal</h6>
                            <p class="text-xs mb-0">Pasien ini belum pernah melakukan registrasi kunjungan pertama.</p>
                        </div>
                    `);
                } else {
                    const initDate = initial.visit_date ? new Date(initial.visit_date).toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) : '-';
                    let l2BillBadge = '';
                    if (initial.billing) {
                        const isPaid2 = (initial.billing.status === 'paid' || initial.billing.is_paid == 1);
                        const payMethodName2 = initial.billing.payment_method ? ` (${initial.billing.payment_method.toUpperCase()})` : '';
                        l2BillBadge = isPaid2 
                            ? `<span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i>Lunas (Rp ${Number(initial.billing.grand_total).toLocaleString('id-ID')})${payMethodName2}</span>`
                            : `<span class="badge badge-warning text-dark"><i class="fas fa-clock mr-1"></i>Belum Lunas</span>`;
                    }
                    l2Container.html(`
                        <div class="alert alert-light border p-2.5 mb-3 d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <strong class="text-teal"><i class="fas fa-calendar-check mr-1"></i> Tanggal Pemeriksaan Pertama:</strong>
                                <span class="text-dark font-weight-bold ml-1">${initDate}</span> (${initial.no_visit || '-'})
                            </div>
                            <div>
                                <span class="badge badge-info mr-1">${initial.polyclinic_name || initial.tindakan_name || 'Poliklinik'}</span>
                                <span class="badge badge-dark mr-1">Dokter DPJP: ${initial.doctor_name || 'Dokter Jaga'}</span>
                                ${l2BillBadge}
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 border-right">
                                <h6 class="text-xs font-weight-bold text-teal border-bottom pb-1 mb-2"><i class="fas fa-user-nurse mr-1"></i> ANAMNESA &amp; TANDA VITAL AWAL:</h6>
                                <div class="p-2 bg-light rounded border text-xs mb-2">
                                    <strong>Keluhan Utama Saat Datang:</strong>
                                    <p class="mb-0 text-dark font-weight-bold mt-0.5">${initial.complaints || '-'}</p>
                                </div>
                                <div class="p-2 bg-light rounded border text-xs mb-2">
                                    <strong>Anamnesis Keperawatan:</strong>
                                    <p class="mb-0 text-muted mt-0.5">${initial.anamnesis || 'Triage dan skrining awal selesai dilakukan.'}</p>
                                </div>
                                <div class="p-2 bg-light rounded border text-xs">
                                    <strong>Tanda-Tanda Vital Awal:</strong>
                                    <div class="row mt-1">
                                        <div class="col-4 mb-1">TD: <strong>${initial.blood_pressure || '-'}</strong> mmHg</div>
                                        <div class="col-4 mb-1">Nadi: <strong>${initial.pulse || '-'}</strong> x/m</div>
                                        <div class="col-4 mb-1">Suhu: <strong>${initial.temperature || '-'}</strong> °C</div>
                                        <div class="col-4 mb-1">RR: <strong>${initial.respiration || '-'}</strong> x/m</div>
                                        <div class="col-4 mb-1">BB: <strong>${initial.weight || '-'}</strong> kg</div>
                                        <div class="col-4 mb-1">TB: <strong>${initial.height || '-'}</strong> cm</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 pl-md-3">
                                <h6 class="text-xs font-weight-bold text-teal border-bottom pb-1 mb-2"><i class="fas fa-stethoscope mr-1"></i> SOAP PERTAMA DOKTER DPJP:</h6>
                                <div class="p-2 bg-light rounded border text-xs mb-1.5">
                                    <strong class="text-teal">Subjective (S):</strong>
                                    <div class="text-dark mt-0.5">${initial.subjective || '-'}</div>
                                </div>
                                <div class="p-2 bg-light rounded border text-xs mb-1.5">
                                    <strong class="text-teal">Objective (O):</strong>
                                    <div class="text-dark mt-0.5">${initial.objective || '-'}</div>
                                </div>
                                <div class="p-2 bg-light rounded border text-xs mb-1.5">
                                    <strong class="text-teal">Assessment (A):</strong>
                                    <div class="text-dark mt-0.5">
                                        ${initial.icd10_code ? `<span class="badge badge-success mb-1">ICD-10: ${initial.icd10_code} - ${initial.icd10_desc || ''}</span><br>` : ''}
                                        ${initial.assessment || '-'}
                                    </div>
                                </div>
                                <div class="p-2 bg-light rounded border text-xs">
                                    <strong class="text-teal">Plan (P):</strong>
                                    <div class="text-dark mt-0.5">${initial.plan || '-'}</div>
                                </div>
                            </div>
                        </div>
                    `);
                }

                // =========================================================================
                // LEMBAR 3: CATATAN PERKEMBANGAN PASIEN TERINTEGRASI (CPPT / KUNJUNGAN LAMA)
                // =========================================================================
                const container = $('#rme-visits-container');
                container.empty();

                if (!visits || visits.length === 0) {
                    container.html(`
                        <div class="card p-4 text-center bg-white shadow-none" style="border: 1px solid #b8b8b8; border-radius: 4px;">
                            <i class="fas fa-file-circle-xmark fa-2x text-muted mb-2"></i>
                            <h6 class="font-weight-bold text-dark text-sm">Belum Ada Riwayat Kunjungan Lama</h6>
                            <p class="text-muted text-xs mb-0">Pasien ini belum memiliki catatan perkembangan kunjungan berkala di klinik.</p>
                        </div>
                    `);
                } else {
                    visits.forEach(function(v, idx) {
                        const visitDateStr = v.visit_date ? new Date(v.visit_date).toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) : '-';
                        let bmiBadge = v.bmi ? `<span class="badge badge-light border text-teal font-weight-bold ml-1">IMT: ${v.bmi} (${v.bmi_status})</span>` : '';
                        let ttvHtml = `
                            <div class="p-2 bg-light rounded border mb-2">
                                <div class="row text-xs">
                                    <div class="col-md-2 col-4 mb-1"><strong>TD:</strong> <span class="text-dark font-weight-bold">${v.blood_pressure || '-'}</span> mmHg</div>
                                    <div class="col-md-2 col-4 mb-1"><strong>Nadi:</strong> <span class="text-dark font-weight-bold">${v.pulse || '-'}</span> x/m</div>
                                    <div class="col-md-2 col-4 mb-1"><strong>Suhu:</strong> <span class="text-dark font-weight-bold">${v.temperature || '-'}</span> °C</div>
                                    <div class="col-md-2 col-4 mb-1"><strong>RR:</strong> <span class="text-dark font-weight-bold">${v.respiration || '-'}</span> x/m</div>
                                    <div class="col-md-2 col-4 mb-1"><strong>BB:</strong> <span class="text-dark font-weight-bold">${v.weight || '-'}</span> kg</div>
                                    <div class="col-md-2 col-4 mb-1"><strong>TB:</strong> <span class="text-dark font-weight-bold">${v.height || '-'}</span> cm</div>
                                </div>
                                ${bmiBadge ? `<div class="mt-1 border-top pt-1 text-xs">${bmiBadge}</div>` : ''}
                            </div>
                        `;

                        let medsHtml = '';
                        if (v.medicines && v.medicines.length > 0) {
                            medsHtml = `
                                <div class="mt-3 pt-2 border-top">
                                    <strong class="text-xs text-teal"><i class="fas fa-pills mr-1"></i> Terapi e-Resep Obat Farmasi:</strong>
                                    <div class="table-responsive mt-1">
                                        <table class="table table-sm table-bordered bg-white mb-0 text-xs">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th style="width: 30px;" class="text-center">No</th>
                                                    <th>Nama Obat / Formula</th>
                                                    <th class="text-center" style="width: 80px;">Jumlah</th>
                                                    <th>Aturan Pakai / Dosis</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                            `;
                            v.medicines.forEach(function(m, mIdx) {
                                medsHtml += `
                                    <tr>
                                        <td class="text-center">${mIdx + 1}</td>
                                        <td><strong>${m.medicine_name || 'Obat'}</strong> <span class="text-muted">(${m.medicine_type || 'Oral'})</span></td>
                                        <td class="text-center">${m.qty} ${m.unit || 'pcs'}</td>
                                        <td><span class="badge badge-light border text-dark font-weight-bold">${m.dosage || 'Sesuai petunjuk'}</span></td>
                                    </tr>
                                `;
                            });
                            medsHtml += `</tbody></table></div></div>`;
                        }

                        let icdBadge = '';
                        if (v.icd10_code) icdBadge = `<span class="badge badge-success mr-1"><i class="fas fa-book-medical mr-1"></i>ICD-10: ${v.icd10_code} - ${v.icd10_desc || ''}</span>`;
                        if (v.icd9_code) icdBadge += `<span class="badge badge-info mr-1"><i class="fas fa-syringe mr-1"></i>ICD-9-CM: ${v.icd9_code} - ${v.icd9_desc || ''}</span>`;

                        let billBadge = '';
                        if (v.billing) {
                            const isPaid = (v.billing.status === 'paid' || v.billing.is_paid == 1);
                            const payMethodName = v.billing.payment_method ? ` (${v.billing.payment_method.toUpperCase()})` : '';
                            billBadge = isPaid 
                                ? `<span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i>Lunas (Rp ${Number(v.billing.grand_total).toLocaleString('id-ID')})${payMethodName}</span>`
                                : `<span class="badge badge-warning text-dark"><i class="fas fa-clock mr-1"></i>Belum Lunas (Rp ${Number(v.billing.grand_total).toLocaleString('id-ID')})</span>`;
                        }

                        const visitCard = `
                            <div class="card mb-3 bg-white shadow-none" style="border: 1px solid #b8b8b8; border-radius: 4px;">
                                <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center border-bottom flex-wrap">
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-teal font-weight-bold mr-2">${visits.length - idx}</span>
                                        <strong class="text-dark" style="font-size: 13px;"><i class="fas fa-calendar-day text-teal mr-1"></i> ${visitDateStr}</strong>
                                        <span class="badge badge-light border ml-2 text-xs font-monospace font-weight-bold">${v.no_visit || '-'}</span>
                                    </div>
                                    <div class="mt-1 mt-md-0">
                                        <span class="badge badge-info mr-1"><i class="fas fa-stethoscope mr-1"></i> ${v.polyclinic_name || v.tindakan_name || 'Poli'}</span>
                                        <span class="badge badge-dark mr-1"><i class="fas fa-user-doctor mr-1"></i> ${v.doctor_name || 'Dokter Jaga'}</span>
                                        ${billBadge}
                                    </div>
                                </div>
                                <div class="card-body p-3">
                                    <h6 class="font-weight-bold text-dark text-xs mb-1"><i class="fas fa-heartbeat text-danger mr-1"></i> Asesmen Tanda-Tanda Vital &amp; Skrining Keperawatan:</h6>
                                    ${ttvHtml}

                                    ${v.complaints ? `<div class="p-2 rounded bg-light border text-xs mb-2"><strong>Keluhan / Anamnesis:</strong> ${v.complaints}</div>` : ''}

                                    <div class="border-top pt-2 mt-2">
                                        <h6 class="font-weight-bold text-dark text-xs mb-2"><i class="fas fa-notes-medical text-teal mr-1"></i> Catatan Perkembangan Medis Pasien (SOAP DPJP):</h6>
                                        <div class="row text-xs">
                                            <div class="col-md-6 mb-2">
                                                <strong class="text-teal">Subjective (S):</strong>
                                                <div class="p-2 bg-light rounded border text-muted mt-1" style="min-height: 38px;">${v.subjective || '-'}</div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <strong class="text-teal">Objective (O):</strong>
                                                <div class="p-2 bg-light rounded border text-muted mt-1" style="min-height: 38px;">${v.objective || '-'}</div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <strong class="text-teal">Assessment / Diagnosa (A):</strong>
                                                <div class="p-2 bg-light rounded border text-dark mt-1" style="min-height: 38px;">
                                                    ${icdBadge ? `<div class="mb-1">${icdBadge}</div>` : ''}
                                                    ${v.assessment || '-'}
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <strong class="text-teal">Plan &amp; Rencana Tindakan (P):</strong>
                                                <div class="p-2 bg-light rounded border text-dark mt-1" style="min-height: 38px;">${v.plan || '-'}</div>
                                            </div>
                                        </div>
                                        ${v.doctor_notes ? `<div class="p-2 bg-light rounded border text-xs text-muted mt-1"><strong>Instruksi Medis Dokter:</strong> <em>${v.doctor_notes}</em></div>` : ''}
                                    </div>

                                    ${medsHtml}
                                </div>
                            </div>
                        `;
                        container.append(visitCard);
                    });
                }

                // =========================================================================
                // LEMBAR 4 & 5: INFORMED CONSENT (PERSETUJUAN TINDAKAN MEDIS)
                // =========================================================================
                const consentTbody = $('#rme-consent-tbody');
                consentTbody.empty();

                if (!informedConsents || informedConsents.length === 0) {
                    consentTbody.html('<tr><td colspan="8" class="text-center text-muted p-3">Belum ada dokumen Informed Consent yang pernah dibuat untuk pasien ini. Klik tombol di atas untuk membuat persetujuan tindakan baru.</td></tr>');
                } else {
                    informedConsents.forEach(function(c, cIdx) {
                        const cDate = c.consent_date ? new Date(c.consent_date).toLocaleDateString('id-ID') : '-';
                        const badgeType = c.consent_type === 'refuse' 
                            ? '<span class="badge badge-danger">❌ Penolakan Tindakan</span>' 
                            : '<span class="badge badge-success">✔ Persetujuan Tindakan</span>';

                        const sigStatus = (c.authorized_person_signature ? '<span class="badge badge-success mr-1">TTD Pasien ✔</span>' : '<span class="badge badge-secondary mr-1">Tanpa TTD Pasien</span>') +
                                          (c.doctor_signature ? '<span class="badge badge-primary">TTD DPJP ✔</span>' : '<span class="badge badge-secondary">Tanpa TTD DPJP</span>');

                        consentTbody.append(`
                            <tr>
                                <td class="text-center font-weight-bold">${cIdx + 1}</td>
                                <td class="text-nowrap"><strong>${cDate}</strong><br><small class="text-muted">${c.no_visit || ''}</small></td>
                                <td><strong class="text-dark">${c.procedure_name}</strong></td>
                                <td>
                                    <span class="text-dark font-weight-bold">${c.diagnosis || '-'}</span>
                                    ${c.indication ? `<br><small class="text-muted">${c.indication}</small>` : ''}
                                </td>
                                <td class="text-center">${badgeType}<br><div class="mt-1">${sigStatus}</div></td>
                                <td>${c.doctor_name || 'Dokter DPJP'}</td>
                                <td>${c.authorized_person_name} <span class="text-muted">(${c.authorized_person_relation})</span></td>
                                <td class="text-center text-nowrap">
                                    <a href="<?= base_url('klinik/cetak-informed-consent') ?>/${c.id}" target="_blank" class="btn btn-outline-teal btn-xs font-weight-bold mr-1" title="Cetak Dokumen Informed Consent PDF">
                                        <i class="fas fa-print mr-1"></i> Cetak
                                    </a>
                                    <button type="button" class="btn btn-outline-danger btn-xs btn-delete-consent" data-id="${c.id}" data-procedure="${c.procedure_name}" title="Hapus Dokumen">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        `);
                    });
                }

                // =========================================================================
                // LEMBAR 6 & 7: DOKUMENTASI FOTO PASIEN (IPAD / KAMERA KLINIS)
                // =========================================================================
                const photosGrid = $('#rme-photos-grid');
                photosGrid.empty();

                if (!medicalPhotos || medicalPhotos.length === 0) {
                    photosGrid.html(`
                        <div class="col-12 text-center p-4 text-muted">
                            <i class="fas fa-camera-retro fa-2x mb-2 text-secondary"></i>
                            <h6>Belum Ada Dokumentasi Foto Klinis Pasien</h6>
                            <p class="text-xs mb-0">Gunakan iPad / Tablet perawat untuk memotret kondisi klinis luka / tindakan pasien (Before &amp; After).</p>
                        </div>
                    `);
                } else {
                    medicalPhotos.forEach(function(ph) {
                        const phDate = ph.created_at ? new Date(ph.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '-';
                        const catBadges = {
                            'before': '<span class="badge badge-danger">🔴 Before / Awal</span>',
                            'process': '<span class="badge badge-warning text-dark">🟡 Process / Intra-Op</span>',
                            'after': '<span class="badge badge-success">🟢 After / Hasil Akhir</span>',
                            'other': '<span class="badge badge-secondary">⚪ Dokumen Klinis</span>'
                        };
                        const catBadge = catBadges[ph.category] || '<span class="badge badge-info">' + ph.category + '</span>';
                        const imgUrl = ph.photo_path.startsWith('http') ? ph.photo_path : '<?= base_url() ?>/' + ph.photo_path;

                        photosGrid.append(`
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                <div class="card bg-white h-100 shadow-none border" style="border-radius: 6px; overflow: hidden;">
                                    <div style="height: 160px; background: #222; overflow: hidden; position: relative;" class="d-flex align-items-center justify-content-center">
                                        <img src="${imgUrl}" alt="${ph.title}" style="width: 100%; height: 100%; object-fit: cover; cursor: pointer;" onclick="window.open('${imgUrl}', '_blank')">
                                        <div style="position: absolute; top: 6px; left: 6px;">
                                            ${catBadge}
                                        </div>
                                    </div>
                                    <div class="card-body p-2 text-xs">
                                        <strong class="text-dark d-block text-truncate mb-1" title="${ph.title}">${ph.title}</strong>
                                        <div class="text-muted mb-1" style="font-size: 10.5px;">
                                            <i class="fas fa-calendar-alt mr-1"></i> ${phDate}<br>
                                            <i class="fas fa-user mr-1"></i> ${ph.taken_by || 'Perawat'}
                                        </div>
                                        ${ph.description ? `<p class="text-muted mb-2 text-truncate" style="font-size: 10.5px;" title="${ph.description}">${ph.description}</p>` : ''}
                                        <div class="d-flex justify-content-between align-items-center border-top pt-1 mt-auto">
                                            <a href="${imgUrl}" target="_blank" class="btn btn-outline-teal btn-xs py-0"><i class="fas fa-search-plus mr-1"></i> Zoom</a>
                                            <button type="button" class="btn btn-outline-danger btn-xs py-0 btn-delete-photo" data-id="${ph.id}" data-title="${ph.title}"><i class="fas fa-trash-alt mr-1"></i> Hapus</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `);
                    });
                }

                // =========================================================================
                // TREN TTV TRACKER
                // =========================================================================
                const ttvTbody = $('#rme-ttv-table-body');
                ttvTbody.empty();

                if (!visits || visits.length === 0) {
                    ttvTbody.html('<tr><td colspan="10" class="text-center text-muted p-3">Belum ada data tanda vital.</td></tr>');
                } else {
                    visits.forEach(function(v) {
                        const vDate = v.visit_date ? new Date(v.visit_date).toLocaleDateString('id-ID') : '-';
                        ttvTbody.append(`
                            <tr>
                                <td class="font-weight-bold text-nowrap">${vDate}</td>
                                <td><span class="badge badge-light border">${v.no_visit}</span><br><small class="text-muted">${v.polyclinic_name || v.tindakan_name || '-'}</small></td>
                                <td class="text-center font-weight-bold font-monospace">${v.blood_pressure || '-'} mmHg</td>
                                <td class="text-center font-monospace">${v.pulse ? v.pulse + ' x/m' : '-'}</td>
                                <td class="text-center font-monospace">${v.temperature ? v.temperature + ' °C' : '-'}</td>
                                <td class="text-center font-monospace">${v.respiration ? v.respiration + ' x/m' : '-'}</td>
                                <td class="text-center font-monospace">${v.weight ? v.weight + ' kg' : '-'}</td>
                                <td class="text-center font-monospace">${v.height ? v.height + ' cm' : '-'}</td>
                                <td class="text-center">${v.bmi ? `<span class="badge badge-teal">${v.bmi}</span><br><small class="text-muted">${v.bmi_status}</small>` : '-'}</td>
                                <td><small class="text-muted">${v.complaints || '-'}</small></td>
                            </tr>
                        `);
                    });
                }

                // =========================================================================
                // RIWAYAT RESEP OBAT KUMULATIF
                // =========================================================================
                const medsTbody = $('#rme-meds-table-body');
                medsTbody.empty();

                if (!cumulativeMeds || cumulativeMeds.length === 0) {
                    medsTbody.html('<tr><td colspan="6" class="text-center text-muted p-3">Belum ada riwayat resep obat farmasi untuk pasien ini.</td></tr>');
                } else {
                    cumulativeMeds.forEach(function(m, idx) {
                        const mDate = m.last_date ? new Date(m.last_date).toLocaleDateString('id-ID') : '-';
                        medsTbody.append(`
                            <tr>
                                <td class="text-center font-weight-bold">${idx + 1}</td>
                                <td><strong class="text-dark">${m.name}</strong></td>
                                <td class="text-center"><span class="badge badge-teal">${m.total_qty} ${m.unit}</span></td>
                                <td class="text-center font-weight-bold">${m.frequency} kali</td>
                                <td><span class="badge badge-light border text-dark font-weight-bold">${m.last_dosage || '-'}</span></td>
                                <td class="text-nowrap">${mDate}</td>
                            </tr>
                        `);
                    });
                }

                // =========================================================================
                // SURAT MEDIS & HASIL LAB
                // =========================================================================
                const lettersList = $('#rme-letters-list');
                lettersList.empty();

                if (!letters || letters.length === 0) {
                    lettersList.html('<div class="p-3 text-center text-muted text-xs">Belum ada surat medis yang pernah diterbitkan.</div>');
                } else {
                    letters.forEach(function(letItem) {
                        const letDate = letItem.letter_date ? new Date(letItem.letter_date).toLocaleDateString('id-ID') : '-';
                        let badgeType = letItem.letter_type === 'sakit' ? '<span class="badge badge-danger">Surat Sakit (SKS)</span>' : (letItem.letter_type === 'sehat' ? '<span class="badge badge-success">Surat Sehat (SKD)</span>' : '<span class="badge badge-primary">Surat Rujukan (SRP)</span>');
                        lettersList.append(`
                            <div class="p-2 mb-2 bg-light rounded border text-xs d-flex justify-content-between align-items-center">
                                <div>
                                    ${badgeType} <strong class="text-dark ml-1">${letItem.letter_no}</strong><br>
                                    <span class="text-muted"><i class="fas fa-calendar mr-1"></i>${letDate} | Dokter: ${letItem.doctor_name || '-'}</span>
                                </div>
                                <a href="<?= base_url('klinik/cetak-surat') ?>/${letItem.id}" target="_blank" class="btn btn-outline-teal btn-xs font-weight-bold" title="Cetak Surat">
                                    <i class="fas fa-print mr-1"></i> Cetak
                                </a>
                            </div>
                        `);
                    });
                }

                const labList = $('#rme-lab-list');
                labList.empty();

                if (!labOrders || labOrders.length === 0) {
                    labList.html('<div class="p-3 text-center text-muted text-xs">Belum ada order/hasil pemeriksaan lab untuk pasien ini.</div>');
                } else {
                    labOrders.forEach(function(labItem) {
                        const labDate = labItem.test_date ? new Date(labItem.test_date).toLocaleDateString('id-ID') : (labItem.created_at ? new Date(labItem.created_at).toLocaleDateString('id-ID') : '-');
                        labList.append(`
                            <div class="p-2 mb-2 bg-light rounded border text-xs d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge badge-teal">${labItem.test_type || 'Pemeriksaan Lab'}</span> <strong class="text-dark ml-1">${labItem.lab_no || ''}</strong><br>
                                    <span class="text-muted"><i class="fas fa-calendar mr-1"></i>${labDate} | Hasil: <strong>${labItem.result_value || 'Proses'} ${labItem.unit || ''}</strong> ${labItem.normal_range ? '(Rujukan: ' + labItem.normal_range + ')' : ''}</span>
                                </div>
                                <a href="<?= base_url('klinik/cetak-lab') ?>/${labItem.id}" target="_blank" class="btn btn-outline-purple btn-xs font-weight-bold" title="Cetak Hasil Lab">
                                    <i class="fas fa-print mr-1"></i> Cetak
                                </a>
                            </div>
                        `);
                    });
                }

                $('#rme-loading').hide();
                $('#rme-content').show();
            } else {
                alert(res.message || 'Gagal memuat rekam medis pasien.');
                $('#modalMedicalHistory').modal('hide');
            }
        }).fail(function(xhr, status, err) {
            console.error('RME Load Error:', xhr.responseText || err);
            alert('Terjadi kesalahan saat memuat data rekam medis. Periksa koneksi atau hubungi administrator.');
            $('#modalMedicalHistory').modal('hide');
        });
    }

    // Filter Pencarian Antrean di Sidebar Kanan Pendaftaran
    $(document).ready(function() {
        $('#pendaftaran-queue-search').on('keyup', function() {
            var val = $(this).val().toLowerCase().trim();
            $('.sidebar-queue-item').each(function() {
                var txt = $(this).data('search') || $(this).text().toLowerCase();
                $(this).toggle(txt.indexOf(val) > -1);
            });
        });

        // Event delegasi tombol panggil suara di sidebar pendaftaran
        $(document).on('click', '.sidebar-queue-item .btn-voice-call', function(e) {
            e.preventDefault();
            const qNo = $(this).data('queue');
            const pName = $(this).data('name');
            const target = $(this).data('target') || 'Loket Pendaftaran 1';

            if (qNo) {
                if (window.VCM && typeof window.VCM.triggerServerCall === 'function') {
                    window.VCM.triggerServerCall({
                        service_type: 'pendaftaran',
                        counter_name: target,
                        queue_number: qNo,
                        patient_name: pName,
                        call_action: 'call',
                        call_priority: 1
                    });
                } else if (typeof callPatientVoice === 'function') {
                    callPatientVoice(qNo, pName, target);
                }
            }
        });

        // Event delegasi batalkan / hapus antrean di sidebar pendaftaran
        $(document).on('click', '.btn-cancel-pendaftaran-queue', function(e) {
            e.preventDefault();
            const $btn = $(this);
            const queueId = $btn.data('id');
            const patientName = $btn.data('name');
            const queueNo = $btn.data('queue');

            if (!confirm('Apakah Anda yakin ingin membatalkan antrean pasien ' + patientName + ' (' + queueNo + ')? Data antrean akan dikeluarkan dari sistem.')) {
                return;
            }

            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

            const csrfName = $('meta[name="csrf-name"]').attr('content') || '<?= csrf_token() ?>';
            const csrfHash = $('meta[name="csrf-token"]').attr('content') || '<?= csrf_hash() ?>';
            const postData = {
                action: 'delete_queue',
                queue_id: queueId,
                is_ajax: '1'
            };
            postData[csrfName] = csrfHash;

            $.ajax({
                url: '<?= base_url('klinik/antrean') ?>',
                type: 'POST',
                data: postData,
                dataType: 'json',
                success: function(resp) {
                    if (resp && resp.status === 'success') {
                        const $item = $btn.closest('.sidebar-queue-item');
                        $item.fadeOut(300, function() {
                            $(this).remove();
                            const remaining = $('#live-pendaftaran-antrean-body .sidebar-queue-item').length;
                            $('#sidebar-queue-count').text(remaining + ' Pasien');
                            $('#stat-active-queue').text(remaining);
                            if (remaining === 0) {
                                $('#live-pendaftaran-antrean-body').html(
                                    '<div class="text-center text-muted p-3" id="empty-queue-placeholder">' +
                                    '<i class="fas fa-ticket-alt fa-lg mb-1 text-secondary"></i>' +
                                    '<p class="mb-0 text-xs">Belum ada antrean hari ini.</p>' +
                                    '</div>'
                                );
                            }
                        });
                        if (typeof toastr !== 'undefined') {
                            toastr.success(resp.message || 'Antrean berhasil dibatalkan.');
                        }
                    } else {
                        alert(resp.message || 'Gagal membatalkan antrean.');
                        $btn.prop('disabled', false).html('<i class="fas fa-trash-alt mr-1"></i> Batal');
                    }
                },
                error: function(xhr) {
                    const err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan jaringan atau server saat membatalkan antrean.';
                    alert(err);
                    $btn.prop('disabled', false).html('<i class="fas fa-trash-alt mr-1"></i> Batal');
                }
            });
        });
    });
</script>

<!-- ========================================================================= -->
<!-- LEFT SLIDE-OVER DRAWER: PENGATURAN TERPUSAT MODUL PENDAFTARAN & ANTREAN   -->
<!-- ========================================================================= -->
<style>
    .module-left-drawer-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.35);
        backdrop-filter: blur(2px);
        z-index: 1055;
        display: none;
    }
    .module-left-drawer {
        position: fixed;
        top: 0;
        left: -440px;
        width: 420px;
        max-width: 92vw;
        height: 100vh;
        z-index: 1060;
        display: flex;
        flex-direction: column;
        transition: left 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 8px 0 32px rgba(15, 23, 42, 0.16);
    }
    .module-left-drawer.open {
        left: 0;
    }
    body:not(.dark-mode) .module-left-drawer {
        background: linear-gradient(160deg, rgba(255, 254, 251, 0.88), rgba(254, 243, 199, 0.72));
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-right: 1.5px solid rgba(212, 168, 67, 0.38);
        color: #1f2937;
    }
    body.dark-mode .module-left-drawer,
    .dark-mode .module-left-drawer {
        background: rgba(15, 23, 42, 0.90);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-right: 1.5px solid rgba(212, 168, 67, 0.28);
        color: #f3f4f6;
    }
    .module-left-drawer-header {
        padding: 14px 18px;
        border-bottom: 1px solid rgba(212, 168, 67, 0.28);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .module-left-drawer-body {
        flex: 1;
        overflow-y: auto;
        padding: 16px 18px;
    }
    .module-left-drawer-footer {
        padding: 12px 18px;
        border-top: 1px solid rgba(212, 168, 67, 0.28);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }
    body:not(.dark-mode) .drawer-section-box {
        background: rgba(255, 254, 251, 0.45);
        border: 1px solid rgba(212, 168, 67, 0.30);
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 14px;
    }
    body.dark-mode .drawer-section-box,
    .dark-mode .drawer-section-box {
        background: rgba(30, 41, 59, 0.65);
        border: 1px solid rgba(212, 168, 67, 0.25);
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 14px;
    }
    body:not(.dark-mode) .module-left-drawer .form-control {
        background-color: rgba(255, 254, 251, 0.55) !important;
        border-color: rgba(13, 148, 136, 0.28) !important;
        color: #1f2937 !important;
    }
    body.dark-mode .module-left-drawer .form-control,
    .dark-mode .module-left-drawer .form-control {
        background-color: rgba(15, 23, 42, 0.70) !important;
        border-color: rgba(255, 255, 255, 0.16) !important;
        color: #f3f4f6 !important;
    }

    /* RIGHT SLIDE-OVER DRAWER FOR REGISTRASI PASIEN & KUNJUNGAN (SOPODATA PATTERN: NO TRANSFORM) */
    .modal.modal-right-drawer {
        padding-right: 0 !important;
        z-index: 1060 !important;
    }
    .modal.modal-right-drawer .modal-dialog {
        position: fixed;
        top: 0;
        right: -820px;
        bottom: 0;
        margin: 0;
        width: 780px;
        max-width: 95vw;
        height: 100vh;
        transform: none !important;
        transition: right 0.28s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }
    .modal.modal-right-drawer.show .modal-dialog {
        right: 0;
        transform: none !important;
    }
    .modal.modal-right-drawer .modal-content {
        height: 100%;
        border-radius: 0 !important;
        display: flex;
        flex-direction: column;
        box-shadow: -8px 0 32px rgba(15, 23, 42, 0.16) !important;
    }
    .select2-container--open,
    .select2-dropdown {
        z-index: 1095 !important;
    }
    body:not(.dark-mode) .modal.modal-right-drawer .modal-content {
        background: linear-gradient(160deg, rgba(255, 254, 251, 0.88), rgba(254, 243, 199, 0.72)) !important;
        backdrop-filter: blur(18px) !important;
        -webkit-backdrop-filter: blur(18px) !important;
        border-left: 1.5px solid rgba(212, 168, 67, 0.38) !important;
        color: #1f2937 !important;
    }
    body.dark-mode .modal.modal-right-drawer .modal-content,
    .dark-mode .modal.modal-right-drawer .modal-content {
        background: rgba(15, 23, 42, 0.90) !important;
        backdrop-filter: blur(18px) !important;
        -webkit-backdrop-filter: blur(18px) !important;
        border-left: 1.5px solid rgba(212, 168, 67, 0.28) !important;
        color: #f3f4f6 !important;
    }
    body:not(.dark-mode) .modal.modal-right-drawer .modal-header {
        background: transparent !important;
        background-image: none !important;
        padding: 14px 18px !important;
        border-bottom: 1px solid rgba(212, 168, 67, 0.28) !important;
    }
    body:not(.dark-mode) .modal.modal-right-drawer .modal-header .modal-title,
    body:not(.dark-mode) .modal.modal-right-drawer .modal-header .close {
        color: #1f2937 !important;
        text-shadow: none !important;
        opacity: 0.85;
    }
    body:not(.dark-mode) .modal.modal-right-drawer .modal-header .modal-title i {
        color: #0d9488 !important;
    }
    body.dark-mode .modal.modal-right-drawer .modal-header .modal-title,
    body.dark-mode .modal.modal-right-drawer .modal-header .close {
        color: #f3f4f6 !important;
    }
    .modal.modal-right-drawer .modal-content > form {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-height: 0;
    }
    .modal.modal-right-drawer .modal-body {
        flex: 1;
        overflow-y: auto;
        background: transparent !important;
        padding: 16px 18px !important;
    }
    .modal.modal-right-drawer .modal-footer,
    .modal.modal-right-drawer .modal-footer.bg-light {
        background: transparent !important;
        border-top: 1px solid rgba(212, 168, 67, 0.28) !important;
        padding: 12px 18px !important;
    }
    body:not(.dark-mode) .modal.modal-right-drawer .form-control,
    body:not(.dark-mode) .modal.modal-right-drawer .input-group-text {
        background-color: rgba(255, 254, 251, 0.55) !important;
        border-color: rgba(13, 148, 136, 0.28) !important;
        color: #1f2937 !important;
    }
    body:not(.dark-mode) .modal.modal-right-drawer #box-patient-search,
    body:not(.dark-mode) .modal.modal-right-drawer #box-patient-selected {
        background: rgba(255, 254, 251, 0.45) !important;
        border: 1px solid rgba(212, 168, 67, 0.30) !important;
        border-radius: 12px !important;
    }
    .drawer-mini-list {
        max-height: 150px;
        overflow-y: auto;
    }
    .drawer-mini-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 5px 8px;
        border-bottom: 1px dashed rgba(212, 168, 67, 0.24);
        font-size: 11.5px;
        gap: 6px;
    }
    .drawer-mini-item:last-child { border-bottom: none; }
</style>

<div class="module-left-drawer-backdrop" id="pendaftaranDrawerBackdrop"></div>
<aside class="module-left-drawer" id="pendaftaranSettingsDrawer" aria-hidden="true">
    <div class="module-left-drawer-header">
        <div>
            <h6 class="font-weight-bold mb-0"><i class="fas fa-sliders text-teal mr-2"></i>Pengaturan Pendaftaran &amp; Antrean</h6>
            <small class="text-muted" style="font-size: 11px;">Konfigurasi terpusat modul tanpa berpindah halaman</small>
        </div>
        <button type="button" class="btn btn-xs btn-outline-secondary" id="btnClosePendaftaranDrawer" title="Tutup Panel">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="px-3 pt-2 pb-1 border-bottom" style="border-color: rgba(212, 168, 67, 0.24) !important;">
        <ul class="nav nav-pills nav-fill" id="drawerSettingsTab" role="tablist" style="gap: 6px;">
            <li class="nav-item">
                <a class="nav-link active py-1 px-2 text-xs font-weight-bold" id="drawer-tab-config" data-toggle="pill" href="#drawer-pane-config" role="tab">
                    <i class="fas fa-sliders mr-1"></i> Pengaturan &amp; Default
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-1 px-2 text-xs font-weight-bold" id="drawer-tab-master" data-toggle="pill" href="#drawer-pane-master" role="tab">
                    <i class="fas fa-database mr-1"></i> Kelola Master Data
                </a>
            </li>
        </ul>
    </div>

    <div class="tab-content d-flex flex-column flex-grow-1" style="min-height: 0;">
        <!-- TAB 1: PENGATURAN & DEFAULT -->
        <div class="tab-pane fade show active flex-column flex-grow-1" id="drawer-pane-config" role="tabpanel" style="min-height: 0; display: flex;">
            <form id="formPendaftaranModuleSettings" class="d-flex flex-column flex-grow-1" style="min-height: 0;">
                <?= csrf_field() ?>
                <div class="module-left-drawer-body">
            <!-- Akses Cepat Layar & Master Terkait -->
            <div class="drawer-section-box">
                <div class="text-xs font-weight-bold text-teal text-uppercase mb-2">
                    <i class="fas fa-bolt mr-1"></i> Akses Cepat Layanan Terkait
                </div>
                <div class="d-flex flex-wrap" style="gap: 6px;">
                    <a href="<?= base_url('klinik/display') ?>" target="_blank" class="btn btn-xs btn-outline-teal font-weight-bold">
                        <i class="fas fa-tv mr-1"></i> Display TV Antrean
                    </a>
                    <a href="<?= base_url('kiosk') ?>" target="_blank" class="btn btn-xs btn-outline-info font-weight-bold">
                        <i class="fas fa-tablet-screen-button mr-1"></i> Kiosk Mandiri (APM)
                    </a>
                    <a href="<?= base_url('system/master-klinik') ?>" class="btn btn-xs btn-outline-secondary font-weight-bold">
                        <i class="fas fa-stethoscope mr-1"></i> Master Poli &amp; Dokter
                    </a>
                </div>
            </div>

            <!-- 1. Jam Operasional & Akses Mandiri -->
            <div class="drawer-section-box">
                <div class="text-xs font-weight-bold text-teal text-uppercase mb-2">
                    <i class="fas fa-globe mr-1"></i> 1. Jam Operasional &amp; Akses Mandiri
                </div>
                <div class="form-group mb-2">
                    <label class="text-xs font-weight-bold mb-1">Status Pendaftaran Online Mandiri</label>
                    <select name="settings[online_registration_active]" id="drawer-online-active" class="form-control form-control-sm font-weight-bold" data-native="true">
                        <option value="true" <?= clinic_setting('online_registration_active', 'true') === 'true' ? 'selected' : '' ?>>🟢 Aktif (Buka Akses Pendaftaran)</option>
                        <option value="false" <?= clinic_setting('online_registration_active', 'true') === 'false' ? 'selected' : '' ?>>🔴 Non-Aktif (Tutup Sementara)</option>
                    </select>
                </div>
                <div class="form-row">
                    <div class="col-6 form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Jam Buka (WITA)</label>
                        <input type="time" name="settings[online_registration_open_time]" id="drawer-open-time" class="form-control form-control-sm font-weight-bold" value="<?= esc(clinic_setting('online_registration_open_time', '06:00')) ?>">
                    </div>
                    <div class="col-6 form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Jam Tutup (WITA)</label>
                        <input type="time" name="settings[online_registration_close_time]" id="drawer-close-time" class="form-control form-control-sm font-weight-bold" value="<?= esc(clinic_setting('online_registration_close_time', '21:00')) ?>">
                    </div>
                </div>
                <div class="form-group mb-2">
                    <label class="text-xs font-weight-bold mb-1">Pesan Saat Pendaftaran Ditutup</label>
                    <textarea name="settings[online_registration_closed_message]" class="form-control form-control-sm" rows="2"><?= esc(clinic_setting('online_registration_closed_message', 'Pendaftaran online saat ini sedang ditutup di luar jam operasional.')) ?></textarea>
                </div>
                <div class="form-row">
                    <div class="col-6 form-group mb-0">
                        <label class="text-xs font-weight-bold mb-1">Mode Kiosk Mandiri (APM)</label>
                        <select name="settings[kiosk_registration_mode]" class="form-control form-control-sm font-weight-bold" data-native="true">
                            <option value="all" <?= clinic_setting('kiosk_registration_mode', 'all') === 'all' ? 'selected' : '' ?>>Pasien Lama &amp; Baru</option>
                            <option value="existing_only" <?= clinic_setting('kiosk_registration_mode', 'all') === 'existing_only' ? 'selected' : '' ?>>Khusus Pasien Lama</option>
                        </select>
                    </div>
                    <div class="col-6 form-group mb-0">
                        <label class="text-xs font-weight-bold mb-1">Integrasi BPJS / P-Care</label>
                        <select name="settings[clinic_bpjs_active]" class="form-control form-control-sm font-weight-bold" data-native="true">
                            <option value="true" <?= clinic_setting('clinic_bpjs_active', 'false') === 'true' ? 'selected' : '' ?>>Aktif</option>
                            <option value="false" <?= clinic_setting('clinic_bpjs_active', 'false') !== 'true' ? 'selected' : '' ?>>Non-Aktif</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- 2. Aturan Antrean & Tiket (Standar Kemenkes PMK 24/2022) -->
            <div class="drawer-section-box mb-0">
                <div class="text-xs font-weight-bold text-teal text-uppercase mb-2">
                    <i class="fas fa-ticket-alt mr-1"></i> 2. Aturan Antrean &amp; Tiket
                </div>
                <div class="form-group mb-2">
                    <label class="text-xs font-weight-bold mb-1">Auto-Cetak Tiket Antrean Setelah Daftar</label>
                    <select name="settings[queue_auto_print_ticket]" class="form-control form-control-sm font-weight-bold" data-native="true">
                        <option value="true" <?= clinic_setting('queue_auto_print_ticket', 'false') === 'true' ? 'selected' : '' ?>>Aktif (Tawarkan cetak langsung)</option>
                        <option value="false" <?= clinic_setting('queue_auto_print_ticket', 'false') !== 'true' ? 'selected' : '' ?>>Manual (Cetak jika diminta)</option>
                    </select>
                </div>
                <div class="form-row">
                    <div class="col-6 form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Kuota Antrean / Poli / Hari</label>
                        <input type="number" name="settings[queue_daily_quota_per_poly]" class="form-control form-control-sm font-weight-bold" min="0" value="<?= esc(clinic_setting('queue_daily_quota_per_poly', '0')) ?>">
                        <small class="text-muted" style="font-size: 10px;">0 = Tanpa batas kuota</small>
                    </div>
                    <div class="col-6 form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Kirim Tiket via WhatsApp</label>
                        <select name="settings[queue_auto_whatsapp]" class="form-control form-control-sm font-weight-bold" data-native="true">
                            <option value="true" <?= clinic_setting('queue_auto_whatsapp', 'false') === 'true' ? 'selected' : '' ?>>Aktif (Auto-Kirim)</option>
                            <option value="false" <?= clinic_setting('queue_auto_whatsapp', 'false') !== 'true' ? 'selected' : '' ?>>Non-Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="p-2 rounded" style="background: rgba(13, 148, 136, 0.08); border: 1px dashed rgba(13, 148, 136, 0.30); font-size: 11px;">
                    <i class="fas fa-shield-alt text-teal mr-1"></i>
                    <strong>Standar Kemenkes (PMK 24/2022 &amp; PMK 9/2014):</strong> No. RM tunggal, validasi identitas pasien (SATUSEHAT), dan alur Triase &rarr; RME SOAP aktif otomatis.
                </div>
            </div>

            <!-- 3. Default Form Registrasi Kunjungan (Kecuali Keluhan Utama) -->
            <div class="drawer-section-box mb-0 mt-3">
                <div class="text-xs font-weight-bold text-teal text-uppercase mb-2">
                    <i class="fas fa-ticket-alt mr-1"></i> 3. Default Form Kunjungan <small class="text-muted text-lowercase">(kecuali keluhan)</small>
                </div>
                <div class="form-group mb-2">
                    <label class="text-xs font-weight-bold mb-1">Kategori Kunjungan Default</label>
                    <select name="settings[default_visit_type]" id="drawer-default-visit-type" class="form-control form-control-sm font-weight-bold" data-native="true">
                        <?php foreach (($visitCategories ?? []) as $vc): ?>
                            <?php if (!empty($vc['is_active'])): ?>
                                <option value="<?= esc($vc['value']) ?>" <?= clinic_setting('default_visit_type', 'poli') === $vc['value'] ? 'selected' : '' ?>><?= esc($vc['label']) ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label class="text-xs font-weight-bold mb-1">Poliklinik Tujuan Default</label>
                    <select name="settings[default_polyclinic_id]" class="form-control form-control-sm" data-native="true">
                        <option value="">-- Pilih Manual Saat Daftar --</option>
                        <?php foreach ($polyclinics as $poly): ?>
                            <?php if ($poly->name !== 'Tindakan Saja'): ?>
                                <option value="<?= $poly->id ?>" <?= (string)clinic_setting('default_polyclinic_id', '') === (string)$poly->id ? 'selected' : '' ?>><?= esc($poly->name) ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label class="text-xs font-weight-bold mb-1">Dokter Pemeriksa Default</label>
                    <select name="settings[default_doctor_id]" class="form-control form-control-sm" data-native="true">
                        <option value="">-- Otomatis / Dokter Jaga --</option>
                        <?php if (!empty($doctors)): ?>
                            <?php foreach ($doctors as $doc): ?>
                                <option value="<?= $doc->id ?>" <?= (string)clinic_setting('default_doctor_id', '') === (string)$doc->id ? 'selected' : '' ?>><?= esc($doc->name) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label class="text-xs font-weight-bold mb-1">Ruangan Layanan / Praktek Default</label>
                    <select name="settings[default_room_id]" class="form-control form-control-sm" data-native="true">
                        <option value="">-- Otomatis Sesuai Jadwal / Poli --</option>
                        <?php if (!empty($rooms)): ?>
                            <?php foreach ($rooms as $rm): ?>
                                <option value="<?= $rm->id ?>" <?= (string)clinic_setting('default_room_id', '') === (string)$rm->id ? 'selected' : '' ?>><?= esc($rm->code) ?> - <?= esc($rm->name) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label class="text-xs font-weight-bold mb-1">Metode Penjamin Bayar Default</label>
                    <select name="settings[default_payment_method]" class="form-control form-control-sm" data-native="true">
                        <option value="">-- Ikuti Urutan Pertama --</option>
                        <?php if (!empty($paymentMethods)): ?>
                            <?php foreach ($paymentMethods as $pm): ?>
                                <option value="<?= esc($pm->code) ?>" <?= (string)clinic_setting('default_payment_method', '') === (string)$pm->code ? 'selected' : '' ?>><?= esc($pm->name) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="module-left-drawer-footer">
            <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold" id="btnCancelPendaftaranDrawer">Tutup</button>
            <button type="submit" class="btn btn-sm btn-teal font-weight-bold flex-grow-1 shadow-sm" id="btnSavePendaftaranDrawer">
                <i class="fas fa-save mr-1"></i> Simpan Pengaturan Modul
            </button>
        </div>
            </form>
        </div>

        <!-- TAB 2: KELOLA MASTER DATA DINAMIS (KATEGORI, POLI, DOKTER, RUANGAN, METODE BAYAR) -->
        <div class="tab-pane fade flex-column flex-grow-1" id="drawer-pane-master" role="tabpanel" style="min-height: 0;">
            <div class="module-left-drawer-body">
                <!-- 1. Kategori Kunjungan (FK: Tindakan Medis, Dokter, Ruangan) -->
                <div class="drawer-section-box" data-section="visit_category">
                    <div class="text-xs font-weight-bold text-teal text-uppercase mb-2">
                        <i class="fas fa-tags mr-1"></i> 1. Kategori Kunjungan &amp; Relasi FK
                    </div>
                    <div class="drawer-mini-list mb-2" id="master-list-visit_category">
                        <?php foreach (($visitCategories ?? []) as $vc):
                            $vcSvcIds = $vc['service_ids'] ?? [];
                            $vcDocId  = $vc['doctor_id'] ?? '';
                            $vcRoomId = $vc['room_id'] ?? '';
                            $vcDocName = '';
                            foreach (($allDoctors ?? []) as $dc) { if ((string)$dc->id === (string)$vcDocId) { $vcDocName = $dc->name; break; } }
                            $vcRoomCode = '';
                            foreach (($allRooms ?? []) as $rm) { if ((string)$rm->id === (string)$vcRoomId) { $vcRoomCode = $rm->code; break; } }
                        ?>
                            <div class="drawer-mini-item">
                                <span class="text-truncate <?= empty($vc['is_active']) ? 'text-muted' : 'font-weight-bold' ?>">
                                    <code><?= esc($vc['value']) ?></code> &bull; <?= esc($vc['label']) ?>
                                    <?php if (!empty($vcSvcIds)): ?><small class="badge badge-light border ml-1"><?= count($vcSvcIds) ?> Tindakan</small><?php endif; ?>
                                    <?php if ($vcDocName): ?><small class="badge badge-light border ml-1"><?= esc($vcDocName) ?></small><?php endif; ?>
                                    <?php if ($vcRoomCode): ?><small class="badge badge-light border ml-1"><?= esc($vcRoomCode) ?></small><?php endif; ?>
                                </span>
                                <div class="d-flex align-items-center" style="gap:3px; flex-shrink:0;">
                                    <button type="button" class="btn btn-xs <?= !empty($vc['is_active']) ? 'btn-outline-success' : 'btn-outline-secondary' ?> btn-master-toggle" data-entity="visit_category" data-value="<?= esc($vc['value']) ?>"><?= !empty($vc['is_active']) ? 'Aktif' : 'Off' ?></button>
                                    <button type="button" class="btn btn-xs btn-outline-info btn-master-edit" data-entity="visit_category" data-value="<?= esc($vc['value']) ?>" data-label="<?= esc($vc['label']) ?>" data-doctor="<?= esc($vcDocId) ?>" data-room="<?= esc($vcRoomId) ?>" data-services="<?= esc(json_encode($vcSvcIds)) ?>" title="Edit"><i class="fas fa-pen"></i></button>
                                    <?php if (!in_array($vc['value'], ['poli', 'tindakan'], true)): ?>
                                        <button type="button" class="btn btn-xs btn-outline-danger btn-master-delete" data-entity="visit_category" data-value="<?= esc($vc['value']) ?>" title="Hapus"><i class="fas fa-trash"></i></button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="edit-vc-orig" value="">
                    <div class="form-row mb-1">
                        <div class="col-4">
                            <input type="text" id="add-vc-value" class="form-control form-control-sm" placeholder="Kode (mcu)">
                        </div>
                        <div class="col-8">
                            <input type="text" id="add-vc-label" class="form-control form-control-sm" placeholder="Nama Kategori Kunjungan">
                        </div>
                    </div>
                    <div class="form-row mb-1">
                        <div class="col-6">
                            <select id="add-vc-doctor" class="form-control form-control-sm" data-native="true" title="Dokter Default (FK)">
                                <option value="">-- Dokter Default (FK) --</option>
                                <?php foreach (($allDoctors ?? []) as $dc): ?>
                                    <option value="<?= $dc->id ?>"><?= esc($dc->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <select id="add-vc-room" class="form-control form-control-sm" data-native="true" title="Ruangan Layanan (FK)">
                                <option value="">-- Ruangan (FK) --</option>
                                <?php foreach (($allRooms ?? []) as $rm): ?>
                                    <option value="<?= $rm->id ?>"><?= esc($rm->code) ?> - <?= esc($rm->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-1">
                        <select id="add-vc-services" class="form-control form-control-sm" multiple size="3" data-native="true" title="Pilih Tindakan Medis (Ctrl+Klik untuk pilih lebih dari 1, kosong = tampil semua)">
                            <?php foreach (($tindakanServices ?? []) as $srv): ?>
                                <?php if ($srv->price !== null): ?>
                                    <option value="<?= $srv->id ?>"><?= esc($srv->name) ?> (Rp <?= number_format($srv->price, 0, ',', '.') ?>)</option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted" style="font-size: 10px;">Tindakan Medis (FK): Ctrl+Klik untuk pilih beberapa (kosong = semua tampil).</small>
                    </div>
                    <div class="d-flex justify-content-end" style="gap: 4px;">
                        <button type="button" class="btn btn-xs btn-outline-secondary btn-master-cancel" data-entity="visit_category" style="display:none;"><i class="fas fa-times mr-1"></i>Batal</button>
                        <button type="button" class="btn btn-xs btn-teal font-weight-bold btn-master-save" data-entity="visit_category"><i class="fas fa-plus mr-1"></i>Simpan Kategori</button>
                    </div>
                </div>

                <!-- 2. Poliklinik -->
                <div class="drawer-section-box" data-section="polyclinic">
                    <div class="text-xs font-weight-bold text-teal text-uppercase mb-2">
                        <i class="fas fa-hospital mr-1"></i> 2. Poliklinik Tujuan
                    </div>
                    <div class="drawer-mini-list mb-2" id="master-list-polyclinic">
                        <?php foreach (($allPolyclinics ?? []) as $p): ?>
                            <div class="drawer-mini-item">
                                <span class="text-truncate <?= $p->status !== 'active' ? 'text-muted' : 'font-weight-bold' ?>"><?= esc($p->name) ?></span>
                                <div class="d-flex align-items-center" style="gap:3px; flex-shrink:0;">
                                    <button type="button" class="btn btn-xs <?= $p->status === 'active' ? 'btn-outline-success' : 'btn-outline-secondary' ?> btn-master-toggle" data-entity="polyclinic" data-id="<?= $p->id ?>"><?= $p->status === 'active' ? 'Aktif' : 'Off' ?></button>
                                    <button type="button" class="btn btn-xs btn-outline-info btn-master-edit" data-entity="polyclinic" data-id="<?= $p->id ?>" data-name="<?= esc($p->name) ?>" title="Edit"><i class="fas fa-pen"></i></button>
                                    <button type="button" class="btn btn-xs btn-outline-danger btn-master-delete" data-entity="polyclinic" data-id="<?= $p->id ?>" title="Hapus"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="edit-poly-id" value="">
                    <div class="input-group input-group-sm">
                        <input type="text" id="add-poly-name" class="form-control" placeholder="Nama Poliklinik Baru (cth: POLI GIGI)">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-teal font-weight-bold btn-master-save" data-entity="polyclinic"><i class="fas fa-plus"></i></button>
                            <button type="button" class="btn btn-outline-secondary btn-master-cancel" data-entity="polyclinic" style="display:none;"><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                </div>

                <!-- 3. Dokter Pemeriksa (Terhubung dengan Poli & Ruangan Praktek) -->
                <div class="drawer-section-box" data-section="doctor">
                    <div class="text-xs font-weight-bold text-teal text-uppercase mb-2">
                        <i class="fas fa-user-md mr-1"></i> 3. Dokter Pemeriksa &amp; Ruangan Praktek
                    </div>
                    <div class="drawer-mini-list mb-2" id="master-list-doctor">
                        <?php foreach (($allDoctors ?? []) as $d):
                            $pairedRoomId = $doctorRoomMap[(string)$d->id] ?? '';
                            $pairedRoomName = '';
                            if ($pairedRoomId && !empty($allRooms)) {
                                foreach ($allRooms as $rm) {
                                    if ((string)$rm->id === (string)$pairedRoomId) { $pairedRoomName = $rm->code; break; }
                                }
                            }
                        ?>
                            <div class="drawer-mini-item">
                                <span class="text-truncate <?= $d->status !== 'active' ? 'text-muted' : 'font-weight-bold' ?>">
                                    <?= esc($d->name) ?>
                                    <?php if ($pairedRoomName): ?><small class="badge badge-light border ml-1"><?= esc($pairedRoomName) ?></small><?php endif; ?>
                                </span>
                                <div class="d-flex align-items-center" style="gap:3px; flex-shrink:0;">
                                    <button type="button" class="btn btn-xs <?= $d->status === 'active' ? 'btn-outline-success' : 'btn-outline-secondary' ?> btn-master-toggle" data-entity="doctor" data-id="<?= $d->id ?>"><?= $d->status === 'active' ? 'Aktif' : 'Off' ?></button>
                                    <button type="button" class="btn btn-xs btn-outline-info btn-master-edit" data-entity="doctor" data-id="<?= $d->id ?>" data-name="<?= esc($d->name) ?>" data-poly="<?= esc($d->polyclinic_id ?? '') ?>" data-room="<?= esc($pairedRoomId) ?>" data-fee="<?= esc($d->fee_per_pasien ?? 0) ?>" title="Edit"><i class="fas fa-pen"></i></button>
                                    <button type="button" class="btn btn-xs btn-outline-danger btn-master-delete" data-entity="doctor" data-id="<?= $d->id ?>" title="Hapus"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="edit-doc-id" value="">
                    <div class="form-row mb-1">
                        <div class="col-6">
                            <input type="text" id="add-doc-name" class="form-control form-control-sm" placeholder="Nama Dokter (cth: dr. Budi)">
                        </div>
                        <div class="col-6">
                            <select id="add-doc-poly" class="form-control form-control-sm" data-native="true">
                                <option value="">-- Poli --</option>
                                <?php foreach (($allPolyclinics ?? []) as $p): ?>
                                    <option value="<?= $p->id ?>"><?= esc($p->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row mb-1">
                        <div class="col-6">
                            <select id="add-doc-room" class="form-control form-control-sm" data-native="true" title="Ruangan Praktek Default Dokter">
                                <option value="">-- Ruangan Praktek --</option>
                                <?php foreach (($allRooms ?? []) as $rm): ?>
                                    <option value="<?= $rm->id ?>"><?= esc($rm->code) ?> - <?= esc($rm->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <div class="input-group input-group-sm">
                                <input type="number" id="add-doc-fee" class="form-control" placeholder="Tarif (Rp)" min="0">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-teal font-weight-bold btn-master-save" data-entity="doctor"><i class="fas fa-plus"></i></button>
                                    <button type="button" class="btn btn-outline-secondary btn-master-cancel" data-entity="doctor" style="display:none;"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Ruangan Layanan & Praktek -->
                <div class="drawer-section-box" data-section="room">
                    <div class="text-xs font-weight-bold text-teal text-uppercase mb-2">
                        <i class="fas fa-door-open mr-1"></i> 4. Ruangan Layanan &amp; Praktek
                    </div>
                    <div class="drawer-mini-list mb-2" id="master-list-room">
                        <?php foreach (($allRooms ?? []) as $rm): ?>
                            <div class="drawer-mini-item">
                                <span class="text-truncate <?= $rm->status !== 'active' ? 'text-muted' : 'font-weight-bold' ?>"><?= esc($rm->code) ?> - <?= esc($rm->name) ?></span>
                                <div class="d-flex align-items-center" style="gap:3px; flex-shrink:0;">
                                    <button type="button" class="btn btn-xs <?= $rm->status === 'active' ? 'btn-outline-success' : 'btn-outline-secondary' ?> btn-master-toggle" data-entity="room" data-id="<?= $rm->id ?>"><?= $rm->status === 'active' ? 'Aktif' : 'Off' ?></button>
                                    <button type="button" class="btn btn-xs btn-outline-info btn-master-edit" data-entity="room" data-id="<?= $rm->id ?>" data-code="<?= esc($rm->code) ?>" data-name="<?= esc($rm->name) ?>" data-type="<?= esc($rm->type ?? 'poli') ?>" data-floor="<?= esc($rm->floor ?? 'Lantai 1') ?>" title="Edit"><i class="fas fa-pen"></i></button>
                                    <button type="button" class="btn btn-xs btn-outline-danger btn-master-delete" data-entity="room" data-id="<?= $rm->id ?>" title="Hapus"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="edit-room-id" value="">
                    <div class="form-row mb-1">
                        <div class="col-4">
                            <input type="text" id="add-room-code" class="form-control form-control-sm" placeholder="Kode (R-01)">
                        </div>
                        <div class="col-8">
                            <input type="text" id="add-room-name" class="form-control form-control-sm" placeholder="Nama Ruangan">
                        </div>
                    </div>
                    <div class="input-group input-group-sm">
                        <select id="add-room-type" class="form-control" data-native="true">
                            <option value="poli">Poliklinik</option>
                            <option value="igd">IGD / Tindakan</option>
                            <option value="lab">Laboratorium</option>
                        </select>
                        <input type="text" id="add-room-floor" class="form-control" placeholder="Lantai 1" value="Lantai 1">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-teal font-weight-bold btn-master-save" data-entity="room"><i class="fas fa-plus"></i></button>
                            <button type="button" class="btn btn-outline-secondary btn-master-cancel" data-entity="room" style="display:none;"><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                </div>

                <!-- 5. Metode Penjamin Bayar -->
                <div class="drawer-section-box mb-0" data-section="payment_method">
                    <div class="text-xs font-weight-bold text-teal text-uppercase mb-2">
                        <i class="fas fa-wallet mr-1"></i> 5. Metode Penjamin Bayar
                    </div>
                    <div class="drawer-mini-list mb-2" id="master-list-payment_method">
                        <?php foreach (($allPaymentMethods ?? []) as $pm): ?>
                            <div class="drawer-mini-item">
                                <span class="text-truncate <?= empty($pm->is_active) ? 'text-muted' : 'font-weight-bold' ?>"><?= esc($pm->name) ?> (<code><?= esc($pm->code) ?></code>)</span>
                                <div class="d-flex align-items-center" style="gap:3px; flex-shrink:0;">
                                    <button type="button" class="btn btn-xs <?= !empty($pm->is_active) ? 'btn-outline-success' : 'btn-outline-secondary' ?> btn-master-toggle" data-entity="payment_method" data-id="<?= $pm->id ?>"><?= !empty($pm->is_active) ? 'Aktif' : 'Off' ?></button>
                                    <button type="button" class="btn btn-xs btn-outline-info btn-master-edit" data-entity="payment_method" data-id="<?= $pm->id ?>" data-code="<?= esc($pm->code) ?>" data-name="<?= esc($pm->name) ?>" data-cat="<?= esc($pm->category ?? 'cash') ?>" title="Edit"><i class="fas fa-pen"></i></button>
                                    <button type="button" class="btn btn-xs btn-outline-danger btn-master-delete" data-entity="payment_method" data-id="<?= $pm->id ?>" title="Hapus"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="edit-pm-id" value="">
                    <div class="form-row mb-1">
                        <div class="col-4">
                            <input type="text" id="add-pm-code" class="form-control form-control-sm" placeholder="Kode (qris)">
                        </div>
                        <div class="col-8">
                            <input type="text" id="add-pm-name" class="form-control form-control-sm" placeholder="Nama Metode Bayar">
                        </div>
                    </div>
                    <div class="input-group input-group-sm">
                        <select id="add-pm-cat" class="form-control" data-native="true">
                            <option value="cash">Umum / Cash / Digital</option>
                            <option value="insurance">Asuransi / BPJS</option>
                        </select>
                        <div class="input-group-append">
                            <button type="button" class="btn btn-teal font-weight-bold btn-master-save" data-entity="payment_method"><i class="fas fa-plus"></i></button>
                            <button type="button" class="btn btn-outline-secondary btn-master-cancel" data-entity="payment_method" style="display:none;"><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                </div>

                <!-- 6. Layanan / Tindakan Medis & Harga -->
                <div class="drawer-section-box mb-0" data-section="tindakan">
                    <div class="text-xs font-weight-bold text-teal text-uppercase mb-2">
                        <i class="fas fa-hand-holding-medical mr-1"></i> 6. Layanan / Tindakan Medis &amp; Harga
                    </div>
                    <div class="drawer-mini-list mb-2" id="master-list-tindakan">
                        <?php foreach (($allTindakan ?? []) as $tnd): ?>
                            <div class="drawer-mini-item">
                                <span class="text-truncate <?= ($tnd->status ?? 'active') !== 'active' ? 'text-muted' : 'font-weight-bold' ?>">
                                    <?= esc($tnd->name) ?>
                                    <small class="badge badge-light border ml-1">Rp <?= number_format((float)$tnd->price, 0, ',', '.') ?></small>
                                </span>
                                <div class="d-flex align-items-center" style="gap:3px; flex-shrink:0;">
                                    <button type="button" class="btn btn-xs <?= ($tnd->status ?? 'active') === 'active' ? 'btn-outline-success' : 'btn-outline-secondary' ?> btn-master-toggle" data-entity="tindakan" data-id="<?= $tnd->id ?>"><?= ($tnd->status ?? 'active') === 'active' ? 'Aktif' : 'Off' ?></button>
                                    <button type="button" class="btn btn-xs btn-outline-info btn-master-edit" data-entity="tindakan" data-id="<?= $tnd->id ?>" data-name="<?= esc($tnd->name) ?>" data-price="<?= esc((float)$tnd->price) ?>" data-parent="<?= esc($tnd->parent_id ?? '') ?>" title="Edit"><i class="fas fa-pen"></i></button>
                                    <button type="button" class="btn btn-xs btn-outline-danger btn-master-delete" data-entity="tindakan" data-id="<?= $tnd->id ?>" title="Hapus"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="edit-tindakan-id" value="">
                    <div class="form-row mb-1">
                        <div class="col-7">
                            <input type="text" id="add-tindakan-name" class="form-control form-control-sm" placeholder="Nama Layanan / Tindakan">
                        </div>
                        <div class="col-5">
                            <input type="number" id="add-tindakan-price" class="form-control form-control-sm" placeholder="Harga (Rp)" min="0">
                        </div>
                    </div>
                    <div class="input-group input-group-sm">
                        <select id="add-tindakan-parent" class="form-control" data-native="true">
                            <option value="">-- Kelompok: Standalone / Umum --</option>
                            <?php foreach (($tindakanGroups ?? []) as $tg): ?>
                                <option value="<?= $tg->id ?>"><?= esc($tg->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="input-group-append">
                            <button type="button" class="btn btn-teal font-weight-bold btn-master-save" data-entity="tindakan"><i class="fas fa-plus"></i></button>
                            <button type="button" class="btn btn-outline-secondary btn-master-cancel" data-entity="tindakan" style="display:none;"><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</aside>

<script>
    window.doctorRoomMap = <?= json_encode($doctorRoomMap ?? []) ?>;
    window.visitCategoryMap = <?php
        $vcMap = [];
        foreach (($visitCategories ?? []) as $vc) {
            $vcMap[$vc['value']] = $vc;
        }
        echo json_encode($vcMap);
    ?>;
    window.allTindakanServices = <?= json_encode(array_values(array_map(function($s) {
        return ['id' => $s->id, 'name' => $s->name, 'price' => $s->price, 'parent_name' => $s->parent_name ?? ''];
    }, $tindakanServices ?? []))) ?>;
    window.pendaftaranDefaults = <?= json_encode([
        'visit_type'     => clinic_setting('default_visit_type', 'poli'),
        'polyclinic_id'  => clinic_setting('default_polyclinic_id', ''),
        'doctor_id'      => clinic_setting('default_doctor_id', ''),
        'room_id'        => clinic_setting('default_room_id', ''),
        'payment_method' => clinic_setting('default_payment_method', ''),
    ]) ?>;

    $(document).ready(function() {
        $('#modal-doctor-id').on('change', function() {
            const docId = $(this).val();
            const optRoom = $(this).find('option:selected').attr('data-room');
            const mappedRoom = optRoom || (window.doctorRoomMap ? window.doctorRoomMap[String(docId)] : '');
            if (mappedRoom && $('#modal-room-id option[value="' + mappedRoom + '"]').length) {
                $('#modal-room-id').val(mappedRoom);
            }
        });
        $('#visitModal').on('shown.bs.modal', function() {
            const defs = window.pendaftaranDefaults || {};
            if (defs.visit_type && $('#modal-visit-type option[value="' + defs.visit_type + '"]').length) {
                $('#modal-visit-type').val(defs.visit_type).trigger('change');
            }
            if (defs.polyclinic_id && $('#modal-polyclinic-id option[value="' + defs.polyclinic_id + '"]').length) {
                $('#modal-polyclinic-id').val(defs.polyclinic_id).trigger('change');
            }
            setTimeout(function() {
                if (defs.doctor_id && $('#modal-doctor-id option[value="' + defs.doctor_id + '"]').length) {
                    $('#modal-doctor-id').val(defs.doctor_id).trigger('change');
                }
                if (defs.room_id && $('#modal-room-id option[value="' + defs.room_id + '"]').length) {
                    $('#modal-room-id').val(defs.room_id).trigger('change');
                }
                if (defs.payment_method && $('#modal-payment-method option[value="' + defs.payment_method + '"]').length) {
                    $('#modal-payment-method').val(defs.payment_method).trigger('change');
                }
            }, 80);
        });

        function openPendaftaranDrawer() {
            $('#pendaftaranDrawerBackdrop').fadeIn(200);
            $('#pendaftaranSettingsDrawer').addClass('open').attr('aria-hidden', 'false');
        }
        function closePendaftaranDrawer() {
            $('#pendaftaranSettingsDrawer').removeClass('open').attr('aria-hidden', 'true');
            $('#pendaftaranDrawerBackdrop').fadeOut(200);
        }

        $('#btnOpenPendaftaranDrawer').on('click', openPendaftaranDrawer);
        $('#btnClosePendaftaranDrawer, #btnCancelPendaftaranDrawer, #pendaftaranDrawerBackdrop').on('click', closePendaftaranDrawer);
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && $('#pendaftaranSettingsDrawer').hasClass('open')) {
                closePendaftaranDrawer();
            }
        });

        $('#drawerSettingsTab a[data-toggle="pill"]').on('shown.bs.tab', function(e) {
            $('#pendaftaranSettingsDrawer .tab-pane').css('display', 'none');
            $($(e.target).attr('href')).css('display', 'flex');
        });

        function renderMasterEntity(entity, items, docRoomMap) {
            if (docRoomMap && typeof docRoomMap === 'object') {
                window.doctorRoomMap = docRoomMap;
            }
            const $list = $('#master-list-' + entity);
            if (!$list.length) return;
            let listHtml = '';

            if (entity === 'visit_category') {
                let optHtml = '';
                const newMap = {};
                items.forEach(function(it) {
                    newMap[it.value] = it;
                    const active = !!it.is_active;
                    const svcIds = Array.isArray(it.service_ids) ? it.service_ids : [];
                    const docId  = it.doctor_id || '';
                    const roomId = it.room_id || '';
                    const docName = docId ? ($('#add-vc-doctor option[value="' + docId + '"]').text() || '') : '';
                    const roomTxt = roomId ? ($('#add-vc-room option[value="' + roomId + '"]').text() || '').split(' - ')[0] : '';
                    const svcBadge  = svcIds.length ? `<small class="badge badge-light border ml-1">${svcIds.length} Tindakan</small>` : '';
                    const docBadge  = docName ? `<small class="badge badge-light border ml-1">${docName}</small>` : '';
                    const roomBadge = roomTxt ? `<small class="badge badge-light border ml-1">${roomTxt}</small>` : '';
                    const delBtn = (it.value !== 'poli' && it.value !== 'tindakan')
                        ? `<button type="button" class="btn btn-xs btn-outline-danger btn-master-delete" data-entity="visit_category" data-value="${it.value}" title="Hapus"><i class="fas fa-trash"></i></button>`
                        : '';
                    listHtml += `<div class="drawer-mini-item">
                        <span class="text-truncate ${active ? 'font-weight-bold' : 'text-muted'}"><code>${it.value}</code> &bull; ${it.label}${svcBadge}${docBadge}${roomBadge}</span>
                        <div class="d-flex align-items-center" style="gap:3px; flex-shrink:0;">
                            <button type="button" class="btn btn-xs ${active ? 'btn-outline-success' : 'btn-outline-secondary'} btn-master-toggle" data-entity="visit_category" data-value="${it.value}">${active ? 'Aktif' : 'Off'}</button>
                            <button type="button" class="btn btn-xs btn-outline-info btn-master-edit" data-entity="visit_category" data-value="${it.value}" data-label="${String(it.label).replace(/"/g, '&quot;')}" data-doctor="${docId}" data-room="${roomId}" data-services='${JSON.stringify(svcIds)}' title="Edit"><i class="fas fa-pen"></i></button>
                            ${delBtn}
                        </div>
                    </div>`;
                    if (active) optHtml += `<option value="${it.value}">${it.label}</option>`;
                });
                window.visitCategoryMap = newMap;
                $('#modal-visit-type, #drawer-default-visit-type').html(optHtml);
                $('#modal-visit-type').trigger('change');
            } else if (entity === 'polyclinic') {
                let optHtml = '<option value="">-- Pilih Poliklinik --</option>';
                let docPolyHtml = '<option value="">-- Poli --</option>';
                items.forEach(function(it) {
                    const active = it.status === 'active';
                    listHtml += `<div class="drawer-mini-item">
                        <span class="text-truncate ${active ? 'font-weight-bold' : 'text-muted'}">${it.name}</span>
                        <div class="d-flex align-items-center" style="gap:3px; flex-shrink:0;">
                            <button type="button" class="btn btn-xs ${active ? 'btn-outline-success' : 'btn-outline-secondary'} btn-master-toggle" data-entity="polyclinic" data-id="${it.id}">${active ? 'Aktif' : 'Off'}</button>
                            <button type="button" class="btn btn-xs btn-outline-info btn-master-edit" data-entity="polyclinic" data-id="${it.id}" data-name="${String(it.name).replace(/"/g, '&quot;')}" title="Edit"><i class="fas fa-pen"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-danger btn-master-delete" data-entity="polyclinic" data-id="${it.id}" title="Hapus"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>`;
                    if (active && it.name !== 'Tindakan Saja') {
                        optHtml += `<option value="${it.id}">${it.name}</option>`;
                    }
                    docPolyHtml += `<option value="${it.id}">${it.name}</option>`;
                });
                $('#modal-polyclinic-id').html(optHtml);
                $('select[name="settings[default_polyclinic_id]"]').html('<option value="">-- Pilih Manual Saat Daftar --</option>' + optHtml.replace('<option value="">-- Pilih Poliklinik --</option>', ''));
                $('#add-doc-poly').html(docPolyHtml);
            } else if (entity === 'doctor') {
                let defHtml = '<option value="">-- Otomatis / Dokter Jaga --</option>';
                items.forEach(function(it) {
                    const active = it.status === 'active';
                    const pairedRoomId = (window.doctorRoomMap && window.doctorRoomMap[String(it.id)]) ? window.doctorRoomMap[String(it.id)] : '';
                    let roomCode = '';
                    if (pairedRoomId) {
                        const optText = $('#add-doc-room option[value="' + pairedRoomId + '"]').text();
                        if (optText) roomCode = optText.split(' - ')[0];
                    }
                    const roomBadge = roomCode ? `<small class="badge badge-light border ml-1">${roomCode}</small>` : '';
                    listHtml += `<div class="drawer-mini-item">
                        <span class="text-truncate ${active ? 'font-weight-bold' : 'text-muted'}">${it.name}${roomBadge}</span>
                        <div class="d-flex align-items-center" style="gap:3px; flex-shrink:0;">
                            <button type="button" class="btn btn-xs ${active ? 'btn-outline-success' : 'btn-outline-secondary'} btn-master-toggle" data-entity="doctor" data-id="${it.id}">${active ? 'Aktif' : 'Off'}</button>
                            <button type="button" class="btn btn-xs btn-outline-info btn-master-edit" data-entity="doctor" data-id="${it.id}" data-name="${String(it.name).replace(/"/g, '&quot;')}" data-poly="${it.polyclinic_id || ''}" data-room="${pairedRoomId}" data-fee="${it.fee_per_pasien || 0}" title="Edit"><i class="fas fa-pen"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-danger btn-master-delete" data-entity="doctor" data-id="${it.id}" title="Hapus"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>`;
                    if (active) defHtml += `<option value="${it.id}">${it.name}</option>`;
                });
                $('select[name="settings[default_doctor_id]"]').html(defHtml);
            } else if (entity === 'room') {
                let optHtml = '<option value="">-- Otomatis Sesuai Jadwal / Poli --</option>';
                let docRoomHtml = '<option value="">-- Ruangan Praktek --</option>';
                items.forEach(function(it) {
                    const active = it.status === 'active';
                    listHtml += `<div class="drawer-mini-item">
                        <span class="text-truncate ${active ? 'font-weight-bold' : 'text-muted'}">${it.code} - ${it.name}</span>
                        <div class="d-flex align-items-center" style="gap:3px; flex-shrink:0;">
                            <button type="button" class="btn btn-xs ${active ? 'btn-outline-success' : 'btn-outline-secondary'} btn-master-toggle" data-entity="room" data-id="${it.id}">${active ? 'Aktif' : 'Off'}</button>
                            <button type="button" class="btn btn-xs btn-outline-info btn-master-edit" data-entity="room" data-id="${it.id}" data-code="${it.code}" data-name="${String(it.name).replace(/"/g, '&quot;')}" data-type="${it.type || 'poli'}" data-floor="${it.floor || 'Lantai 1'}" title="Edit"><i class="fas fa-pen"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-danger btn-master-delete" data-entity="room" data-id="${it.id}" title="Hapus"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>`;
                    if (active) {
                        optHtml += `<option value="${it.id}">${it.code} - ${it.name}</option>`;
                        docRoomHtml += `<option value="${it.id}">${it.code} - ${it.name}</option>`;
                    }
                });
                $('#modal-room-id, select[name="settings[default_room_id]"]').html(optHtml);
                $('#add-doc-room').html(docRoomHtml);
            } else if (entity === 'payment_method') {
                let optHtml = '';
                items.forEach(function(it) {
                    const active = !!Number(it.is_active);
                    listHtml += `<div class="drawer-mini-item">
                        <span class="text-truncate ${active ? 'font-weight-bold' : 'text-muted'}">${it.name} (<code>${it.code}</code>)</span>
                        <div class="d-flex align-items-center" style="gap:3px; flex-shrink:0;">
                            <button type="button" class="btn btn-xs ${active ? 'btn-outline-success' : 'btn-outline-secondary'} btn-master-toggle" data-entity="payment_method" data-id="${it.id}">${active ? 'Aktif' : 'Off'}</button>
                            <button type="button" class="btn btn-xs btn-outline-info btn-master-edit" data-entity="payment_method" data-id="${it.id}" data-code="${it.code}" data-name="${String(it.name).replace(/"/g, '&quot;')}" data-cat="${it.category || 'cash'}" title="Edit"><i class="fas fa-pen"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-danger btn-master-delete" data-entity="payment_method" data-id="${it.id}" title="Hapus"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>`;
                    if (active) optHtml += `<option value="${it.code}">${it.category === 'insurance' ? '🔵' : '🟢'} ${it.name}</option>`;
                });
                $('#modal-payment-method').html(optHtml);
                $('select[name="settings[default_payment_method]"]').html('<option value="">-- Ikuti Urutan Pertama --</option>' + optHtml);
            } else if (entity === 'tindakan') {
                const activeList = [];
                let vcSvcHtml = '';
                items.forEach(function(it) {
                    const active = (it.status || 'active') === 'active';
                    const priceNum = Number(it.price || 0);
                    const priceFmt = priceNum.toLocaleString('id-ID');
                    listHtml += `<div class="drawer-mini-item">
                        <span class="text-truncate ${active ? 'font-weight-bold' : 'text-muted'}">${it.name} <small class="badge badge-light border ml-1">Rp ${priceFmt}</small></span>
                        <div class="d-flex align-items-center" style="gap:3px; flex-shrink:0;">
                            <button type="button" class="btn btn-xs ${active ? 'btn-outline-success' : 'btn-outline-secondary'} btn-master-toggle" data-entity="tindakan" data-id="${it.id}">${active ? 'Aktif' : 'Off'}</button>
                            <button type="button" class="btn btn-xs btn-outline-info btn-master-edit" data-entity="tindakan" data-id="${it.id}" data-name="${String(it.name).replace(/"/g, '&quot;')}" data-price="${priceNum}" data-parent="${it.parent_id || ''}" title="Edit"><i class="fas fa-pen"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-danger btn-master-delete" data-entity="tindakan" data-id="${it.id}" title="Hapus"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>`;
                    if (active) {
                        activeList.push({ id: it.id, name: it.name, price: priceNum, parent_name: it.parent_name || '' });
                        vcSvcHtml += `<option value="${it.id}">${it.name} (Rp ${priceFmt})</option>`;
                    }
                });
                window.allTindakanServices = activeList;
                const prevVcSvcs = $('#add-vc-services').val() || [];
                $('#add-vc-services').html(vcSvcHtml).val(prevVcSvcs);
                $('#modal-visit-type').trigger('change');
            }
            $list.html(listHtml);
        }

        function resetMasterForm(entity) {
            const $box = $('.drawer-section-box[data-section="' + entity + '"]');
            $box.find('.btn-master-save').html('<i class="fas fa-plus"></i>');
            $box.find('.btn-master-cancel').hide();
            if (entity === 'visit_category') {
                $('#edit-vc-orig, #add-vc-value, #add-vc-label').val('');
                $('#add-vc-value').prop('readonly', false);
                $('#add-vc-doctor, #add-vc-room').val('');
                $('#add-vc-services').val([]);
                $box.find('.btn-master-save').html('<i class="fas fa-plus mr-1"></i>Simpan Kategori');
            } else if (entity === 'polyclinic') {
                $('#edit-poly-id, #add-poly-name').val('');
            } else if (entity === 'doctor') {
                $('#edit-doc-id, #add-doc-name, #add-doc-fee').val('');
                $('#add-doc-poly, #add-doc-room').val('');
            } else if (entity === 'room') {
                $('#edit-room-id, #add-room-code, #add-room-name').val('');
                $('#add-room-type').val('poli');
                $('#add-room-floor').val('Lantai 1');
            } else if (entity === 'payment_method') {
                $('#edit-pm-id, #add-pm-code, #add-pm-name').val('');
                $('#add-pm-cat').val('cash');
            } else if (entity === 'tindakan') {
                $('#edit-tindakan-id, #add-tindakan-name, #add-tindakan-price').val('');
                $('#add-tindakan-parent').val('');
            }
        }

        function postMasterAction(payload, onSuccess) {
            payload['<?= csrf_token() ?>'] = $('input[name="<?= csrf_token() ?>"]').first().val();
            $.ajax({
                url: '<?= base_url('klinik/manage-master-item') ?>',
                type: 'POST',
                data: payload,
                dataType: 'json',
                success: function(res) {
                    if (res && res.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(res.csrf_hash);
                    }
                    if (res && res.status === 'success') {
                        renderMasterEntity(res.entity, res.items || [], res.doctor_room_map);
                        if (typeof toastr !== 'undefined') toastr.success(res.message);
                        if (onSuccess) onSuccess(res);
                    } else {
                        alert((res && res.message) ? res.message : 'Gagal memperbarui master.');
                    }
                },
                error: function(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(xhr.responseJSON.csrf_hash);
                    }
                    alert((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan server.');
                }
            });
        }

        $(document).on('click', '.btn-master-save', function() {
            const entity = $(this).data('entity');
            let action = 'create';
            const payload = { entity: entity };

            if (entity === 'visit_category') {
                const orig = $('#edit-vc-orig').val();
                if (orig) { action = 'update'; payload.orig_value = orig; }
                payload.value = $('#add-vc-value').val();
                payload.label = $('#add-vc-label').val();
                payload.doctor_id = $('#add-vc-doctor').val();
                payload.room_id = $('#add-vc-room').val();
                payload.service_ids = $('#add-vc-services').val() || [];
            } else if (entity === 'polyclinic') {
                const id = $('#edit-poly-id').val();
                if (id) { action = 'update'; payload.id = id; }
                payload.name = $('#add-poly-name').val();
            } else if (entity === 'doctor') {
                const id = $('#edit-doc-id').val();
                if (id) { action = 'update'; payload.id = id; }
                payload.name = $('#add-doc-name').val();
                payload.polyclinic_id = $('#add-doc-poly').val();
                payload.room_id = $('#add-doc-room').val();
                payload.fee_per_pasien = $('#add-doc-fee').val();
            } else if (entity === 'room') {
                const id = $('#edit-room-id').val();
                if (id) { action = 'update'; payload.id = id; }
                payload.code = $('#add-room-code').val();
                payload.name = $('#add-room-name').val();
                payload.type = $('#add-room-type').val();
                payload.floor = $('#add-room-floor').val();
            } else if (entity === 'payment_method') {
                const id = $('#edit-pm-id').val();
                if (id) { action = 'update'; payload.id = id; }
                payload.code = $('#add-pm-code').val();
                payload.name = $('#add-pm-name').val();
                payload.category = $('#add-pm-cat').val();
            } else if (entity === 'tindakan') {
                const id = $('#edit-tindakan-id').val();
                if (id) { action = 'update'; payload.id = id; }
                payload.name = $('#add-tindakan-name').val();
                payload.price = $('#add-tindakan-price').val();
                payload.parent_id = $('#add-tindakan-parent').val();
            }
            payload.action = action;
            postMasterAction(payload, function() { resetMasterForm(entity); });
        });

        $(document).on('click', '.btn-master-edit', function() {
            const $btn = $(this);
            const entity = $btn.data('entity');
            const $box = $('.drawer-section-box[data-section="' + entity + '"]');
            $box.find('.btn-master-save').html('<i class="fas fa-check"></i>');
            $box.find('.btn-master-cancel').show();

            if (entity === 'visit_category') {
                $('#edit-vc-orig').val($btn.data('value'));
                $('#add-vc-value').val($btn.data('value')).prop('readonly', true);
                $('#add-vc-label').val($btn.data('label')).focus();
                $('#add-vc-doctor').val($btn.attr('data-doctor') || '');
                $('#add-vc-room').val($btn.attr('data-room') || '');
                let svcs = [];
                try { svcs = JSON.parse($btn.attr('data-services') || '[]'); } catch(e) { svcs = []; }
                $('#add-vc-services').val(svcs.map(String));
                $box.find('.btn-master-save').html('<i class="fas fa-check mr-1"></i>Update');
            } else if (entity === 'polyclinic') {
                $('#edit-poly-id').val($btn.data('id'));
                $('#add-poly-name').val($btn.data('name')).focus();
            } else if (entity === 'doctor') {
                $('#edit-doc-id').val($btn.data('id'));
                $('#add-doc-name').val($btn.data('name')).focus();
                $('#add-doc-poly').val($btn.data('poly'));
                $('#add-doc-room').val($btn.data('room'));
                $('#add-doc-fee').val($btn.data('fee'));
            } else if (entity === 'room') {
                $('#edit-room-id').val($btn.data('id'));
                $('#add-room-code').val($btn.data('code'));
                $('#add-room-name').val($btn.data('name')).focus();
                $('#add-room-type').val($btn.data('type'));
                $('#add-room-floor').val($btn.data('floor'));
            } else if (entity === 'payment_method') {
                $('#edit-pm-id').val($btn.data('id'));
                $('#add-pm-code').val($btn.data('code'));
                $('#add-pm-name').val($btn.data('name')).focus();
                $('#add-pm-cat').val($btn.data('cat'));
            } else if (entity === 'tindakan') {
                $('#edit-tindakan-id').val($btn.data('id'));
                $('#add-tindakan-name').val($btn.data('name')).focus();
                $('#add-tindakan-price').val($btn.data('price'));
                $('#add-tindakan-parent').val($btn.data('parent') || '');
            }
        });

        $(document).on('click', '.btn-master-cancel', function() {
            resetMasterForm($(this).data('entity'));
        });

        // Cetak Ulang Tiket dari Riwayat Antrean
        $(document).on('click', '.btn-reprint-ticket', function() {
            const $b = $(this);
            $('#slip-queue-no').text($b.attr('data-queue') || '-');
            $('#slip-poly-name').text($b.attr('data-poly') || 'POLIKLINIK');
            $('#slip-no-visit').text($b.attr('data-novisit') || '-');
            $('#slip-patient-rm').text($b.attr('data-rm') || '-');
            $('#slip-patient-name').text($b.attr('data-name') || '-');
            $('#slip-doctor-name').text($b.attr('data-doctor') || '-');
            $('#slip-room-name').text($b.attr('data-room') || '-');
            $('#slip-payment-method').text(($b.attr('data-payment') || 'UMUM').toUpperCase());
            $('#slip-time').text($b.attr('data-time') || '-');
            $('#modalQueueTicket').modal('show');
        });

        // Filter Riwayat Tiket Antrean per Tanggal
        $('#queue-history-date').on('change', function() {
            const dateVal = $(this).val();
            const $body = $('#closed-queue-history-body');
            $body.html('<div class="text-center text-muted p-3 text-xs"><i class="fas fa-spinner fa-spin mr-1"></i> Memuat riwayat...</div>');
            $.getJSON('<?= base_url('klinik/queue-history') ?>', { date: dateVal }, function(res) {
                const items = (res && res.items) ? res.items : [];
                $('#closed-queue-count').text(items.length);
                if (!items.length) {
                    $body.html('<div class="text-center text-muted p-3"><i class="fas fa-history fa-lg mb-1 text-secondary"></i><p class="mb-0 text-xs">Belum ada riwayat tiket ditutup pada tanggal ini.</p></div>');
                    return;
                }
                const badgeMap = {
                    completed: ['success', 'SELESAI'], done: ['success', 'SELESAI'],
                    finished: ['success', 'SELESAI'], closed: ['success', 'TUTUP'],
                    cashier: ['info', 'KASIR'], prescription: ['primary', 'RESEP'],
                    pharmacy: ['primary', 'FARMASI'], cancelled: ['danger', 'BATAL']
                };
                let html = '';
                items.forEach(function(cq) {
                    const target = (cq.visit_type === 'tindakan') ? (cq.tindakan_name || 'Tindakan') : (cq.polyclinic_name || 'Poli');
                    const st = String(cq.status || 'completed').toLowerCase();
                    const b = badgeMap[st] || ['secondary', st.toUpperCase()];
                    const searchKey = (String(cq.patient_name || '') + ' ' + String(cq.no_rm || '') + ' ' + String(cq.queue_no || '')).toLowerCase();
                    const escAttr = (v) => String(v || '-').replace(/"/g, '&quot;');
                    html += `<div class="list-group-item p-2 px-2.5 border-bottom sidebar-queue-item" style="font-size: 11.5px;" data-search="${escAttr(searchKey)}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="d-flex align-items-center text-truncate pr-1">
                                <span class="badge badge-secondary font-weight-bold mr-1" style="font-size: 10.5px; padding: 2px 5px;">${cq.queue_no || '-'}</span>
                                <strong class="text-dark text-truncate" style="max-width: 110px; font-size: 12px;">${cq.patient_name || '-'}</strong>
                            </div>
                            <span class="badge badge-${b[0]} font-weight-bold" style="font-size: 8.5px; padding: 2px 4px;">${b[1]}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center text-xs text-secondary" style="font-size: 10.5px;">
                            <div class="text-truncate mr-1">
                                <span class="font-weight-bold text-dark">${target}</span> &bull; <span class="text-muted">${cq.no_rm || '-'}</span>
                            </div>
                            <button type="button" class="btn btn-xs btn-outline-teal p-0 px-1.5 font-weight-bold btn-reprint-ticket"
                                data-queue="${escAttr(cq.queue_no)}" data-poly="${escAttr(target)}"
                                data-novisit="${escAttr(cq.no_visit)}" data-rm="${escAttr(cq.no_rm)}"
                                data-name="${escAttr(cq.patient_name)}" data-doctor="${escAttr(cq.doctor_name)}"
                                data-room="${escAttr(cq.room_name)}" data-payment="${escAttr(cq.payment_method || 'UMUM')}"
                                data-time="${escAttr(String(cq.created_at || '').substring(0, 16))}"
                                title="Lihat & Cetak Ulang Tiket" style="font-size: 10px; flex-shrink: 0;">
                                <i class="fas fa-print"></i> Tiket
                            </button>
                        </div>
                    </div>`;
                });
                $body.html(html);
            });
        });

        $(document).on('click', '.btn-master-toggle', function() {
            const entity = $(this).data('entity');
            const payload = { entity: entity, action: 'toggle', id: $(this).data('id'), value: $(this).data('value') };
            postMasterAction(payload);
        });

        $(document).on('click', '.btn-master-delete', function() {
            if (!confirm('Hapus item master ini?')) return;
            const entity = $(this).data('entity');
            const payload = { entity: entity, action: 'delete', id: $(this).data('id'), value: $(this).data('value') };
            postMasterAction(payload);
        });

        $('#formPendaftaranModuleSettings').on('submit', function(e) {
            e.preventDefault();
            const $btn = $('#btnSavePendaftaranDrawer');
            const origHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

            $.ajax({
                url: '<?= base_url('klinik/save-module-settings') ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(res) {
                    if (res && res.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(res.csrf_hash);
                    }
                    if (res && res.status === 'success') {
                        if (res.defaults) {
                            window.pendaftaranDefaults = res.defaults;
                        }
                        const $badge = $('#badge-online-reg-status');
                        if ($badge.length) {
                            if (res.is_open) {
                                $badge.removeClass('badge-danger').addClass('badge-success')
                                      .html('<i class="fas fa-check-circle mr-0.5"></i> BUKA (' + res.open_time + '-' + res.close_time + ')');
                            } else {
                                $badge.removeClass('badge-success').addClass('badge-danger')
                                      .html('<i class="fas fa-ban mr-0.5"></i> TUTUP');
                            }
                        }
                        if (typeof toastr !== 'undefined') {
                            toastr.success(res.message);
                        } else {
                            alert(res.message);
                        }
                        closePendaftaranDrawer();
                    } else {
                        alert((res && res.message) ? res.message : 'Gagal menyimpan pengaturan.');
                    }
                },
                error: function(xhr) {
                    const err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menghubungi server.';
                    alert(err);
                },
                complete: function() {
                    $btn.prop('disabled', false).html(origHtml);
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>
