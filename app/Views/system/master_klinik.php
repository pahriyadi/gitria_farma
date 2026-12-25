<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row mb-3 align-items-center">
    <div class="col-sm-7">
        <h4 class="m-0 font-weight-bold master-klinik-page-title" style="font-size: 1.45rem;">
            <i class="fas fa-hospital-user text-teal mr-2"></i> Master Data Referensi Klinik
        </h4>
        <small class="text-muted">Pusat tata kelola referensi pelayanan medis, tarif tindakan, dokter, ruangan, farmasi, lab, asuransi &amp; PBF</small>
    </div>
    <div class="col-sm-5 text-sm-right mt-2 mt-sm-0">
        <span class="badge badge-pill badge-light border text-teal px-3 py-2 font-weight-bold shadow-xs mr-1">
            <i class="fas fa-user-md mr-1"></i> <?= count($doctors) ?> Dokter
        </span>
        <span class="badge badge-pill badge-light border text-info px-3 py-2 font-weight-bold shadow-xs mr-1">
            <i class="fas fa-stethoscope mr-1"></i> <?= count($tindakanList) ?> Tarif Tindakan
        </span>
        <span class="badge badge-pill badge-light border text-secondary px-3 py-2 font-weight-bold shadow-xs">
            <i class="fas fa-building mr-1"></i> <?= count($rooms) ?> Ruang / <?= count($beds) ?> Bed
        </span>
    </div>
</div>

<div class="card card-outline card-teal shadow-sm border-0 mb-4">
            <div class="card-header p-0 border-bottom-0 bg-light">
                <div class="master-tabs-scroll-wrapper">
                    <ul class="nav nav-tabs nav-tabs-modern flex-nowrap" id="masterTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active font-weight-bold py-3 text-truncate" id="cat-tab" data-toggle="tab" href="#cat" role="tab" aria-controls="cat" aria-selected="true">
                                <i class="fas fa-layer-group text-teal mr-1"></i> 1. Kategori Pelayanan
                                <span class="badge badge-pill badge-teal ml-1"><?= count($categories) ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold py-3 text-truncate" id="subcat-tab" data-toggle="tab" href="#subcat" role="tab" aria-controls="subcat" aria-selected="false">
                                <i class="fas fa-sitemap text-info mr-1"></i> 2. Sub Kategori & Tarif
                                <span class="badge badge-pill badge-info ml-1"><?= count($polikliniks) + count($tindakanList) ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold py-3 text-truncate" id="tarif-comp-tab" data-toggle="tab" href="#tarif-comp" role="tab" aria-controls="tarif-comp" aria-selected="false">
                                <i class="fas fa-chart-pie text-warning mr-1"></i> Komponen Tarif
                                <span class="badge badge-pill badge-warning text-dark ml-1"><?= count($tarifComponents ?? []) ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold py-3 text-truncate" id="doctor-tab" data-toggle="tab" href="#doctor" role="tab" aria-controls="doctor" aria-selected="false">
                                <i class="fas fa-user-md text-success mr-1"></i> 3. Dokter & Fee Medis
                                <span class="badge badge-pill badge-success ml-1"><?= count($doctors) ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold py-3 text-truncate" id="schedule-tab" data-toggle="tab" href="#schedule" role="tab" aria-controls="schedule" aria-selected="false">
                                <i class="fas fa-calendar-alt text-teal mr-1"></i> 4. Jadwal Praktik Dokter
                                <span class="badge badge-pill badge-teal ml-1"><?= count($doctorSchedules) ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold py-3 text-truncate" id="rooms-tab" data-toggle="tab" href="#rooms" role="tab" aria-controls="rooms" aria-selected="false">
                                <i class="fas fa-door-open text-primary mr-1"></i> 5. Ruangan & Bed
                                <span class="badge badge-pill badge-primary ml-1"><?= count($rooms) ?>/<?= count($beds) ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold py-3 text-truncate" id="pharmacy-tab" data-toggle="tab" href="#pharmacy" role="tab" aria-controls="pharmacy" aria-selected="false">
                                <i class="fas fa-pills text-warning mr-1"></i> 6. Obat & Satuan
                                <span class="badge badge-pill badge-warning ml-1"><?= count($medicineCategories) ?>/<?= count($units) ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold py-3 text-truncate" id="consent-tab" data-toggle="tab" href="#consent" role="tab" aria-controls="consent" aria-selected="false">
                                <i class="fas fa-file-contract text-danger mr-1"></i> 7. Template Consent
                                <span class="badge badge-pill badge-danger ml-1"><?= count($consentTemplates) ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold py-3 text-truncate" id="hrd-tab" data-toggle="tab" href="#hrd" role="tab" aria-controls="hrd" aria-selected="false">
                                <i class="fas fa-users text-teal mr-1"></i> 8. Departemen & Jabatan
                                <span class="badge badge-pill badge-teal ml-1"><?= count($departments) ?>/<?= count($jobPositions) ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold py-3 text-truncate" id="lab-tab" data-toggle="tab" href="#lab" role="tab" aria-controls="lab" aria-selected="false">
                                <i class="fas fa-vial text-purple mr-1"></i> 9. Uji Laboratorium
                                <span class="badge badge-pill badge-secondary ml-1"><?= count($labTests) ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold py-3 text-truncate" id="insurance-tab" data-toggle="tab" href="#insurance" role="tab" aria-controls="insurance" aria-selected="false">
                                <i class="fas fa-handshake text-info mr-1"></i> 10. Mitra Asuransi
                                <span class="badge badge-pill badge-info ml-1"><?= count($insuranceProviders) ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold py-3 text-truncate" id="supplier-tab" data-toggle="tab" href="#supplier" role="tab" aria-controls="supplier" aria-selected="false">
                                <i class="fas fa-truck text-dark mr-1"></i> 11. Distributor PBF
                                <span class="badge badge-pill badge-dark ml-1"><?= count($suppliers) ?></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card-body p-3 p-md-4">
                <div class="tab-content" id="masterTabContent">
                    
                    <!-- ========================================== -->
                    <!-- TAB 1: KATEGORI PELAYANAN -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade show active" id="cat" role="tabpanel" aria-labelledby="cat-tab">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
                            <div class="mb-2 mb-md-0">
                                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-layer-group text-teal mr-1"></i> TABEL REFERENSI UMUM - KATEGORI PELAYANAN</h5>
                                <small class="text-muted">Master klasifikasi induk utama pelayanan (POLI, TINDAKAN, dll)</small>
                            </div>
                            <div>
                                <button class="btn btn-teal btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#catAddModal">
                                    <i class="fas fa-plus mr-1"></i> + Tambah Kategori Pelayanan
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 12px;">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 80px;" class="text-center">ID</th>
                                    <th>NAMA KATEGORI PELAYANAN</th>
                                    <th>KETERANGAN / DESKRIPSI</th>
                                    <th style="width: 150px;" class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $c): ?>
                                    <tr>
                                        <td class="text-center font-weight-bold"><code><?= $c->id ?></code></td>
                                        <td>
                                            <span class="badge badge-teal px-3 py-2 text-md font-weight-bold">
                                                <?= esc($c->name) ?>
                                            </span>
                                        </td>
                                        <td><?= esc($c->description ?? '-') ?></td>
                                        <td class="text-center text-nowrap">
                                            <button class="btn btn-info btn-xs btn-edit-cat" data-id="<?= $c->id ?>" data-name="<?= esc($c->name) ?>" data-desc="<?= esc($c->description) ?>" data-toggle="modal" data-target="#catEditModal">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <form action="<?= base_url('system/master-klinik/category') ?>" method="post" class="d-inline-block" onsubmit="return confirm('Hapus kategori ini?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= $c->id ?>">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-danger btn-xs"><i class="fas fa-trash"></i> Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
</div>

                    </div>

                    <!-- ========================================== -->
                    <!-- TAB 2: SUB KATEGORI & SUB KECIL PELAYANAN -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade" id="subcat" role="tabpanel" aria-labelledby="subcat-tab">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
                            <div class="mb-2 mb-md-0">
                                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-sitemap text-teal mr-1"></i> SUB KATEGORI & SUB KECIL PELAYANAN</h5>
                                <small class="text-muted">Daftar Sub Kategori (Poli / Induk Tindakan) dan Sub Kecil Layanan beserta Tarif</small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center">
                                <button class="btn btn-outline-teal btn-sm font-weight-bold shadow-sm mr-2 mb-1 mb-sm-0" data-toggle="modal" data-target="#polyAddModal">
                                    <i class="fas fa-plus mr-1"></i> + Sub Poli
                                </button>
                                <button class="btn btn-teal btn-sm font-weight-bold shadow-sm mb-1 mb-sm-0" data-toggle="modal" data-target="#serviceAddModal">
                                    <i class="fas fa-plus mr-1"></i> + Sub Tindakan & Tarif
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 12px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 50px;" class="text-center">ID</th>
                                        <th style="width: 110px;">KATEGORI</th>
                                        <th>SUB KATEGORI</th>
                                        <th>SUB KECIL / DETAIL</th>
                                        <th style="width: 140px;" class="text-right">TARIF (RP)</th>
                                        <th style="width: 80px;" class="text-center">STATUS</th>
                                        <th style="width: 110px;" class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                            <tbody>
                                <!-- 1. POLIKLINIKS (Kategori POLI) -->
                                <?php foreach ($polikliniks as $p): ?>
                                    <tr class="bg-white">
                                        <td class="text-center font-weight-bold"><code><?= $p->id ?></code></td>
                                        <td>
                                            <span class="badge badge-info font-weight-bold">
                                                <?= $p->category_id ?? 1 ?> - POLI
                                            </span>
                                        </td>
                                        <td><strong><?= esc($p->name) ?></strong></td>
                                        <td class="text-muted text-center">-</td>
                                        <td class="text-right font-weight-bold text-dark">Rp 0,00</td>
                                        <td class="text-center">
                                            <span class="badge badge-<?= $p->status === 'active' ? 'success' : 'danger' ?>">
                                                <?= strtoupper($p->status) ?>
                                            </span>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <button class="btn btn-info btn-xs btn-edit-poly" data-id="<?= $p->id ?>" data-name="<?= esc($p->name) ?>" data-desc="<?= esc($p->description) ?>" data-cat="<?= $p->category_id ?>" data-status="<?= $p->status ?>" data-toggle="modal" data-target="#polyEditModal">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <form action="<?= base_url('system/master-klinik/poliklinik-baru') ?>" method="post" class="d-inline-block" onsubmit="return confirm('Hapus poliklinik ini?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= $p->id ?>">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                                <!-- 2. TINDAKAN & SUB TINDAKAN (Kategori TINDAKAN) -->
                                <?php foreach ($tindakanList as $t): ?>
                                    <tr class="<?= $t->parent_id ? 'bg-light' : '' ?>">
                                        <td class="text-center font-weight-bold"><code><?= $t->id ?></code></td>
                                        <td>
                                            <span class="badge badge-secondary font-weight-bold">
                                                <?= $t->category_id ?? 2 ?> - <?= esc($t->category_name ?? 'TINDAKAN') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($t->parent_name): ?>
                                                <span class="text-teal font-weight-bold"><i class="fas fa-folder-open mr-1"></i> <?= esc($t->parent_name) ?></span>
                                            <?php elseif ($t->price == 0): ?>
                                                <strong><i class="fas fa-folder text-warning mr-1"></i> <?= esc($t->name) ?></strong>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($t->parent_id): ?>
                                                <span class="ml-2"><i class="fas fa-level-up-alt fa-rotate-90 text-muted mr-1"></i> <strong><?= esc($t->name) ?></strong></span>
                                            <?php elseif ($t->price > 0): ?>
                                                <strong><?= esc($t->name) ?></strong>
                                            <?php else: ?>
                                                <span class="badge badge-light border">Induk (Punya Sub)</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-right font-weight-bold text-success">
                                            Rp <?= number_format($t->price ?? 0, 2, ',', '.') ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-<?= $t->status === 'active' ? 'success' : 'danger' ?>">
                                                <?= strtoupper($t->status) ?>
                                            </span>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <?php if (($t->price ?? 0) > 0): $sc = $tindakanSplitCounts[$t->id] ?? 0; ?>
                                                <button type="button" class="btn btn-outline-teal btn-xs font-weight-bold btn-open-tarif-split mr-1" data-id="<?= $t->id ?>" title="Atur Pecahan Komponen Tarif Tindakan Ini">
                                                    <i class="fas fa-chart-pie mr-0.5"></i> <?= $sc > 0 ? $sc . ' Komponen' : 'Pecah Tarif' ?>
                                                </button>
                                            <?php endif; ?>
                                            <button class="btn btn-info btn-xs btn-edit-service" data-id="<?= $t->id ?>" data-code="<?= esc($t->code) ?>" data-name="<?= esc($t->name) ?>" data-desc="<?= esc($t->description) ?>" data-cat="<?= $t->category_id ?>" data-parent="<?= $t->parent_id ?>" data-price="<?= $t->price ?>" data-status="<?= $t->status ?>" data-toggle="modal" data-target="#serviceEditModal">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <form action="<?= base_url('system/master-klinik/service') ?>" method="post" class="d-inline-block" onsubmit="return confirm('Hapus tindakan ini?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= $t->id ?>">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
</div>

                    </div>

                    <!-- ========================================== -->
                    <!-- TAB KOMPONEN TARIF FLEKSIBEL               -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade" id="tarif-comp" role="tabpanel" aria-labelledby="tarif-comp-tab">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 8px;">
                            <div>
                                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-chart-pie text-teal mr-1"></i> Master Komponen Tarif Fleksibel</h5>
                                <small class="text-muted">Atur pembagian seluruh aktivitas klinik (Jasa Sarana, BHP, Jasa Medis Dokter, Jasa Paramedis, KSO, Manajemen) beserta akun COA Pendapatan, Beban &amp; Utang Jasa.</small>
                            </div>
                            <button type="button" class="btn btn-teal btn-sm font-weight-bold shadow-sm" id="btnAddTarifComp" data-toggle="modal" data-target="#modalTarifComp">
                                <i class="fas fa-plus mr-1"></i> Tambah Komponen Tarif
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm table-clean-grid mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 40px;" class="text-center">No</th>
                                        <th style="width: 130px;">Kode</th>
                                        <th>Nama Komponen &amp; Kelompok</th>
                                        <th>Akun Pendapatan (COA)</th>
                                        <th>Akun Beban / Utang Jasa</th>
                                        <th style="width: 120px;" class="text-center">Default</th>
                                        <th style="width: 90px;" class="text-center">Status</th>
                                        <th style="width: 120px;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $tcNo = 1; foreach (($tarifComponents ?? []) as $tc): ?>
                                        <tr>
                                            <td class="text-center font-weight-bold"><?= $tcNo++ ?></td>
                                            <td><code><?= esc($tc->code) ?></code></td>
                                            <td>
                                                <strong class="text-dark"><?= esc($tc->name) ?></strong>
                                                <?php if (!empty($tc->is_remainder)): ?>
                                                    <span class="badge badge-info ml-1" title="Otomatis menyerap sisa rupiah agar total selalu 100% seimbang">Sisa Penyeimbang</span>
                                                <?php endif; ?>
                                                <div class="text-xs text-muted text-uppercase">Grup: <?= esc($tc->component_group) ?></div>
                                            </td>
                                            <td class="text-xs">
                                                <?= !empty($tc->rev_code) ? '<strong>' . esc($tc->rev_code) . '</strong> ' . esc($tc->rev_name) : '<span class="text-muted">-</span>' ?>
                                            </td>
                                            <td class="text-xs">
                                                <?php if (!empty($tc->exp_code)): ?><div><span class="badge badge-light border">Beban</span> <?= esc($tc->exp_code . ' ' . $tc->exp_name) ?></div><?php endif; ?>
                                                <?php if (!empty($tc->pay_code)): ?><div><span class="badge badge-light border">Utang</span> <?= esc($tc->pay_code . ' ' . $tc->pay_name) ?></div><?php endif; ?>
                                                <?php if (empty($tc->exp_code) && empty($tc->pay_code)): ?><span class="text-muted">-</span><?php endif; ?>
                                            </td>
                                            <td class="text-center font-weight-bold text-teal">
                                                <?= $tc->default_calc_type === 'fixed' ? 'Rp ' . number_format((float)$tc->default_value, 0, ',', '.') : rtrim(rtrim(number_format((float)$tc->default_value, 2, '.', ''), '0'), '.') . '%' ?>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-<?= !empty($tc->is_active) ? 'success' : 'secondary' ?>"><?= !empty($tc->is_active) ? 'AKTIF' : 'NONAKTIF' ?></span>
                                            </td>
                                            <td class="text-center text-nowrap">
                                                <button type="button" class="btn btn-info btn-xs btn-edit-tarif-comp"
                                                    data-id="<?= $tc->id ?>"
                                                    data-code="<?= esc($tc->code) ?>"
                                                    data-name="<?= esc($tc->name) ?>"
                                                    data-group="<?= esc($tc->component_group) ?>"
                                                    data-rev="<?= esc($tc->revenue_account_id ?? '') ?>"
                                                    data-exp="<?= esc($tc->expense_account_id ?? '') ?>"
                                                    data-pay="<?= esc($tc->payable_account_id ?? '') ?>"
                                                    data-type="<?= esc($tc->default_calc_type) ?>"
                                                    data-val="<?= (float)$tc->default_value ?>"
                                                    data-rem="<?= (int)$tc->is_remainder ?>"
                                                    data-active="<?= (int)$tc->is_active ?>"
                                                    data-order="<?= (int)$tc->sort_order ?>"
                                                    data-toggle="modal" data-target="#modalTarifComp">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="<?= base_url('system/master-klinik/tarif-component') ?>" method="post" class="d-inline-block" onsubmit="return confirm('Hapus komponen tarif ini?');">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?= $tc->id ?>">
                                                    <button type="submit" class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- TAB 3: DATA DOKTER & FEE PER PASIEN -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade" id="doctor" role="tabpanel" aria-labelledby="doctor-tab">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
                            <div class="mb-2 mb-md-0">
                                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-user-md text-teal mr-1"></i> MASTER DOKTER, PENUGASAN & FEE MEDIS</h5>
                                <small class="text-muted">Pusat tata kelola penugasan dokter (Poli/Tindakan), pembagian fee jasa medis (Nominal/Persentase), fee resep obat & TTD digital</small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center">
                                <a href="<?= base_url('keuangan/fee-dokter') ?>" class="btn btn-outline-success btn-sm font-weight-bold shadow-sm mr-2 mb-1 mb-sm-0" title="Buka Rekapitulasi Pembayaran Hak Jasa Medis Dokter">
                                    <i class="fas fa-money-bill-wave mr-1"></i> Rekap Keuangan Fee
                                </a>
                                <a href="#schedule" class="btn btn-outline-info btn-sm font-weight-bold shadow-sm mr-2 mb-1 mb-sm-0 btn-switch-to-schedule" title="Lihat & Atur Jadwal Praktik Dokter">
                                    <i class="fas fa-calendar-alt mr-1"></i> Jadwal Praktik
                                </a>
                                <button class="btn btn-teal btn-sm font-weight-bold shadow-sm mb-1 mb-sm-0" data-toggle="modal" data-target="#doctorAddModal">
                                    <i class="fas fa-plus mr-1"></i> + Tambah Penugasan Dokter
                                </button>
                            </div>
                        </div>

                        <!-- Toolbar Filter Cepat Dokter & Fee -->
                        <div class="card bg-light border-0 shadow-xs mb-3">
                            <div class="card-body p-2">
                                <div class="row align-items-center">
                                    <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-white font-weight-bold text-muted"><i class="fas fa-filter text-teal mr-1"></i> Kategori</span>
                                            </div>
                                            <select id="filter-doc-cat" class="form-control font-weight-bold">
                                                <option value="">Semua Kategori</option>
                                                <option value="POLI">1 - POLI</option>
                                                <option value="TINDAKAN">2 - TINDAKAN</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-white font-weight-bold text-muted"><i class="fas fa-coins text-warning mr-1"></i> Tipe Fee</span>
                                            </div>
                                            <select id="filter-doc-fee-type" class="form-control font-weight-bold">
                                                <option value="">Semua Tipe Fee</option>
                                                <option value="Nominal Tetap">Nominal Tetap (Rp)</option>
                                                <option value="Persentase">Persentase (%)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-white font-weight-bold text-muted"><i class="fas fa-user-check text-success mr-1"></i> Status</span>
                                            </div>
                                            <select id="filter-doc-status" class="form-control font-weight-bold">
                                                <option value="">Semua Status</option>
                                                <option value="ACTIVE">ACTIVE</option>
                                                <option value="INACTIVE">INACTIVE</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6 text-sm-right">
                                        <button type="button" id="btn-reset-doc-filter" class="btn btn-secondary btn-sm font-weight-bold">
                                            <i class="fas fa-sync-alt mr-1"></i> Reset Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="table-master-doctors" class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 11.5px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 50px;" class="text-center">ID</th>
                                        <th style="min-width: 150px;">NAMA DOKTER</th>
                                        <th style="width: 100px;">KATEGORI</th>
                                        <th style="min-width: 120px;">SUB KATEGORI</th>
                                        <th style="min-width: 130px;">SUB KECIL / TINDAKAN</th>
                                        <th style="width: 130px;" class="text-right">FEE DOKTER</th>
                                        <th style="width: 100px;" class="text-center">TTD / STEMPEL</th>
                                        <th style="width: 75px;" class="text-center">STATUS</th>
                                        <th style="width: 135px;" class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                            <tbody>
                                <?php foreach ($doctors as $d): ?>
                                    <tr>
                                        <td class="text-center font-weight-bold"><code><?= $d->id ?></code></td>
                                        <td>
                                            <strong><?= esc($d->name) ?></strong>
                                            <div class="text-xs text-muted">NIK: <?= esc($d->nik_employee) ?></div>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $d->category_id == 1 ? 'info' : 'secondary' ?> font-weight-bold">
                                                <?= $d->category_id ?> - <?= esc($d->category_name ?? ($d->category_id == 1 ? 'POLI' : 'TINDAKAN')) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($d->category_id == 1): ?>
                                                <span class="text-teal font-weight-bold"><?= esc($d->polyclinic_name ?? '-') ?></span>
                                            <?php elseif ($d->parent_tindakan_name): ?>
                                                <span class="text-teal font-weight-bold"><?= esc($d->parent_tindakan_name) ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($d->category_id == 1): ?>
                                                <span class="text-muted">-</span>
                                            <?php elseif ($d->tindakan_name): ?>
                                                <strong><?= esc($d->tindakan_name) ?></strong>
                                                <?php if ($d->tindakan_price > 0): ?>
                                                    <span class="badge badge-light border ml-1">Tarif: Rp <?= number_format($d->tindakan_price, 0, ',', '.') ?></span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-right">
                                            <?php if (($d->fee_type ?? 'percentage') === 'fixed_amount'): ?>
                                                <span class="badge badge-info font-weight-bold px-2 py-1" style="font-size: 11.5px;">
                                                    <i class="fas fa-tag mr-1"></i> Rp <?= number_format($d->fee_per_pasien, 0, ',', '.') ?>
                                                </span>
                                                <small class="d-block text-muted">Nominal Tetap</small>
                                            <?php elseif ($d->fee_per_pasien > 0): ?>
                                                <span class="badge badge-warning text-dark font-weight-bold px-2 py-1" style="font-size: 11.5px;">
                                                    <i class="fas fa-percent mr-1"></i> <?= (floor($d->fee_per_pasien) == $d->fee_per_pasien) ? (int)$d->fee_per_pasien : number_format($d->fee_per_pasien, 2, '.', '') ?>%
                                                </span>
                                                <small class="d-block text-muted">Persentase Layanan</small>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                            <div class="mt-1">
                                                <span class="badge badge-light border text-secondary font-weight-normal text-xs" title="Fee Penjualan Resep Obat">
                                                    Resep: <?= number_format($d->prescription_fee_percent ?? 5.00, 1) ?>%
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($d->digital_signature)): ?>
                                                <div class="d-inline-flex align-items-center p-1 rounded bg-light border" title="Tanda Tangan Digital Terdaftar">
                                                    <img src="<?= $d->digital_signature ?>" alt="TTD" style="max-height: 24px; max-width: 60px;">
                                                </div>
                                                <span class="badge badge-success d-block mt-0.5" style="font-size: 8.5px;">TTD Aktif</span>
                                            <?php else: ?>
                                                <span class="badge badge-light border text-muted" style="font-size: 9px;">Belum Ada TTD</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-<?= $d->status === 'active' ? 'success' : 'danger' ?>">
                                                <?= strtoupper($d->status) ?>
                                            </span>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-outline-info btn-xs btn-view-doc-schedule font-weight-bold mr-1" data-docname="<?= esc($d->name) ?>" title="Lihat Jadwal Praktik Dokter Ini"><i class="fas fa-calendar-alt"></i></button><button class="btn btn-outline-teal btn-xs btn-doc-signature font-weight-bold"
                                                data-id="<?= $d->id ?>"
                                                data-name="<?= esc($d->name) ?>"
                                                data-sip="<?= esc($d->sip_number) ?>"
                                                data-sig="<?= esc($d->digital_signature ?? '') ?>"
                                                data-stamp="<?= esc($d->stamp_image ?? '') ?>"
                                                title="Atur Tanda Tangan & Stempel Referensi Dokter">
                                                <i class="fas fa-signature mr-1"></i> TTD
                                            </button>
                                            <button class="btn btn-info btn-xs btn-edit-doctor" 
                                                data-id="<?= $d->id ?>" 
                                                data-nik="<?= esc($d->nik_employee) ?>" 
                                                data-name="<?= esc($d->name) ?>" 
                                                data-cat="<?= $d->category_id ?>"
                                                data-poly="<?= $d->polyclinic_id ?>"
                                                data-tindakan="<?= $d->tindakan_id ?>"
                                                data-fee-type="<?= $d->fee_type ?? 'percentage' ?>"
                                                data-fee="<?= $d->fee_per_pasien ?>"
                                                data-presc-fee="<?= isset($d->prescription_fee_percent) ? $d->prescription_fee_percent : 5.00 ?>"
                                                data-sip="<?= esc($d->sip_number) ?>" 
                                                data-str="<?= esc($d->str_number) ?>" 
                                                data-expiry="<?= $d->str_expiry ?>" 
                                                data-status="<?= $d->status ?>" 
                                                data-toggle="modal" 
                                                data-target="#doctorEditModal"
                                                title="Edit Dokter">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="<?= base_url('system/master-klinik/doctor') ?>" method="post" class="d-inline-block mb-0" onsubmit="return confirm('Hapus data dokter ini?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= $d->id ?>">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-outline-danger btn-xs" title="Hapus"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
</div>

                    </div>

                    <!-- ========================================== -->
                    <!-- TAB 4: RUANGAN & TEMPAT TIDUR (BED)        -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade" id="rooms" role="tabpanel" aria-labelledby="rooms-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-door-open text-teal"></i> MASTER RUANGAN &amp; TEMPAT TIDUR</h5>
                                <small class="text-muted">Manajemen ruang poliklinik, ruang tindakan, ruang observasi/infus, apotek, kasir, dan laboratorium.</small>
                            </div>
                            <div>
                                <button class="btn btn-outline-teal font-weight-bold shadow-sm mr-2" data-toggle="modal" data-target="#bedAddModal">
                                    <i class="fas fa-bed mr-1"></i> + Tambah Bed
                                </button>
                                <button class="btn btn-teal font-weight-bold shadow-sm" data-toggle="modal" data-target="#roomAddModal">
                                    <i class="fas fa-plus mr-1"></i> + Tambah Ruangan
                                </button>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-7">
                                <div class="card card-outline card-secondary shadow-sm mb-3">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="card-title font-weight-bold text-dark mb-0"><i class="fas fa-building text-teal mr-1"></i> Daftar Ruangan Klinik</h6>
                                    </div>
                                    <div class="card-body p-2">
<div class="table-responsive">
<table class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 11.5px;">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>KODE</th>
                                                    <th>NAMA RUANGAN</th>
                                                    <th>TIPE / LANTAI</th>
                                                    <th>KAPASITAS</th>
                                                    <th>STATUS</th>
                                                    <th class="text-center">AKSI</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($rooms as $r): ?>
                                                    <tr>
                                                        <td class="font-weight-bold font-mono text-teal"><?= esc($r->code) ?></td>
                                                        <td><strong><?= esc($r->name) ?></strong></td>
                                                        <td>
                                                            <span class="badge badge-info"><?= strtoupper($r->type) ?></span>
                                                            <small class="text-muted d-block"><?= esc($r->floor) ?></small>
                                                        </td>
                                                        <td><?= $r->capacity ?> Bed/Orang</td>
                                                        <td class="text-center">
                                                            <span class="badge badge-<?= $r->status === 'active' ? 'success' : 'danger' ?>"><?= strtoupper($r->status) ?></span>
                                                        </td>
                                                        <td class="text-center">
                                                            <button class="btn btn-info btn-xs btn-edit-room" 
                                                                data-id="<?= $r->id ?>" 
                                                                data-code="<?= esc($r->code) ?>" 
                                                                data-name="<?= esc($r->name) ?>" 
                                                                data-type="<?= esc($r->type) ?>" 
                                                                data-floor="<?= esc($r->floor) ?>" 
                                                                data-capacity="<?= $r->capacity ?>" 
                                                                data-tariff="<?= $r->tariff_per_day ?>" 
                                                                data-status="<?= $r->status ?>" 
                                                                data-toggle="modal" 
                                                                data-target="#roomEditModal" title="Edit Ruangan">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form action="<?= base_url('system/master-klinik/room') ?>" method="post" class="d-inline mb-0" onsubmit="return confirm('Hapus ruangan ini?');">
                                                                <input type="hidden" name="action" value="delete">
                                                                <input type="hidden" name="id" value="<?= $r->id ?>">
                                                                <?= csrf_field() ?>
                                                                <button type="submit" class="btn btn-outline-danger btn-xs" title="Hapus"><i class="fas fa-trash"></i></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
</div>

                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <div class="card card-outline card-secondary shadow-sm mb-3">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="card-title font-weight-bold text-dark mb-0"><i class="fas fa-bed text-teal mr-1"></i> Tempat Tidur (Beds)</h6>
                                    </div>
                                    <div class="card-body p-2">
<div class="table-responsive">
<table class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 11.5px;">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>BED</th>
                                                    <th>LOKASI RUANG</th>
                                                    <th>TARIF / HARI</th>
                                                    <th>STATUS</th>
                                                    <th class="text-center">AKSI</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($beds as $b): ?>
                                                    <tr>
                                                        <td class="font-weight-bold text-dark"><?= esc($b->bed_number) ?></td>
                                                        <td><?= esc($b->room_name ?? '-') ?></td>
                                                        <td>Rp <?= number_format($b->tariff_per_day, 0, ',', '.') ?></td>
                                                        <td class="text-center">
                                                            <span class="badge badge-<?= $b->status === 'available' ? 'success' : ($b->status === 'occupied' ? 'warning' : 'secondary') ?>">
                                                                <?= strtoupper($b->status) ?>
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <button class="btn btn-info btn-xs btn-edit-bed" 
                                                                data-id="<?= $b->id ?>" 
                                                                data-room="<?= $b->room_id ?>" 
                                                                data-bed="<?= esc($b->bed_number) ?>" 
                                                                data-tariff="<?= $b->tariff_per_day ?>" 
                                                                data-status="<?= $b->status ?>" 
                                                                data-toggle="modal" 
                                                                data-target="#bedEditModal" title="Edit Bed">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form action="<?= base_url('system/master-klinik/bed') ?>" method="post" class="d-inline mb-0" onsubmit="return confirm('Hapus bed ini?');">
                                                                <input type="hidden" name="action" value="delete">
                                                                <input type="hidden" name="id" value="<?= $b->id ?>">
                                                                <?= csrf_field() ?>
                                                                <button type="submit" class="btn btn-outline-danger btn-xs" title="Hapus"><i class="fas fa-trash"></i></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
</div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- TAB 5: KATEGORI & SATUAN OBAT (FARMASI)    -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade" id="pharmacy" role="tabpanel" aria-labelledby="pharmacy-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-pills text-teal"></i> MASTER KATEGORI &amp; SATUAN OBAT</h5>
                                <small class="text-muted">Pengelompokan golongan obat standar BPOM/Kemenkes dan satuan takaran/UOM farmasi.</small>
                            </div>
                            <div>
                                <button class="btn btn-outline-teal font-weight-bold shadow-sm mr-2" data-toggle="modal" data-target="#unitAddModal">
                                    <i class="fas fa-balance-scale mr-1"></i> + Tambah Satuan UOM
                                </button>
                                <button class="btn btn-teal font-weight-bold shadow-sm" data-toggle="modal" data-target="#medCatAddModal">
                                    <i class="fas fa-plus mr-1"></i> + Kategori Obat
                                </button>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-7">
                                <div class="card card-outline card-secondary shadow-sm mb-3">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="card-title font-weight-bold text-dark mb-0"><i class="fas fa-capsules text-teal mr-1"></i> Golongan &amp; Kategori Farmasi</h6>
                                    </div>
                                    <div class="card-body p-2">
<div class="table-responsive">
<table class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 11.5px;">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>KODE</th>
                                                    <th>NAMA KATEGORI</th>
                                                    <th>GOLONGAN REGULASI</th>
                                                    <th>STATUS</th>
                                                    <th class="text-center">AKSI</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($medicineCategories as $mc): ?>
                                                    <tr>
                                                        <td class="font-mono text-teal font-weight-bold"><?= esc($mc->code) ?></td>
                                                        <td>
                                                            <strong><?= esc($mc->name) ?></strong>
                                                            <small class="text-muted d-block"><?= esc($mc->description ?? '') ?></small>
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-<?= strpos($mc->drug_class, 'keras') !== false ? 'danger' : (strpos($mc->drug_class, 'bebas') !== false ? 'success' : 'info') ?>">
                                                                <?= strtoupper(str_replace('_', ' ', $mc->drug_class)) ?>
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge badge-<?= $mc->status === 'active' ? 'success' : 'danger' ?>"><?= strtoupper($mc->status) ?></span>
                                                        </td>
                                                        <td class="text-center">
                                                            <button class="btn btn-info btn-xs btn-edit-medcat" 
                                                                data-id="<?= $mc->id ?>" 
                                                                data-code="<?= esc($mc->code) ?>" 
                                                                data-name="<?= esc($mc->name) ?>" 
                                                                data-class="<?= esc($mc->drug_class) ?>" 
                                                                data-desc="<?= esc($mc->description ?? '') ?>" 
                                                                data-status="<?= $mc->status ?>" 
                                                                data-toggle="modal" 
                                                                data-target="#medCatEditModal" title="Edit Kategori">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form action="<?= base_url('system/master-klinik/medicine-category') ?>" method="post" class="d-inline mb-0" onsubmit="return confirm('Hapus kategori obat ini?');">
                                                                <input type="hidden" name="action" value="delete">
                                                                <input type="hidden" name="id" value="<?= $mc->id ?>">
                                                                <?= csrf_field() ?>
                                                                <button type="submit" class="btn btn-outline-danger btn-xs" title="Hapus"><i class="fas fa-trash"></i></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
</div>

                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <div class="card card-outline card-secondary shadow-sm mb-3">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="card-title font-weight-bold text-dark mb-0"><i class="fas fa-ruler text-teal mr-1"></i> Satuan Ukuran / UOM</h6>
                                    </div>
                                    <div class="card-body p-2">
<div class="table-responsive">
<table class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 11.5px;">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>KODE</th>
                                                    <th>NAMA SATUAN</th>
                                                    <th>KATEGORI</th>
                                                    <th class="text-center">AKSI</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($units as $u): ?>
                                                    <tr>
                                                        <td class="font-mono font-weight-bold"><?= esc($u->code) ?></td>
                                                        <td><strong><?= esc($u->name) ?></strong></td>
                                                        <td><span class="badge badge-secondary"><?= strtoupper($u->category) ?></span></td>
                                                        <td class="text-center">
                                                            <button class="btn btn-info btn-xs btn-edit-unit" 
                                                                data-id="<?= $u->id ?>" 
                                                                data-code="<?= esc($u->code) ?>" 
                                                                data-name="<?= esc($u->name) ?>" 
                                                                data-category="<?= esc($u->category) ?>" 
                                                                data-status="<?= $u->status ?>" 
                                                                data-toggle="modal" 
                                                                data-target="#unitEditModal" title="Edit Satuan">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form action="<?= base_url('system/master-klinik/unit') ?>" method="post" class="d-inline mb-0" onsubmit="return confirm('Hapus satuan ini?');">
                                                                <input type="hidden" name="action" value="delete">
                                                                <input type="hidden" name="id" value="<?= $u->id ?>">
                                                                <?= csrf_field() ?>
                                                                <button type="submit" class="btn btn-outline-danger btn-xs" title="Hapus"><i class="fas fa-trash"></i></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
</div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- TAB 6: TEMPLATE INFORMED CONSENT & EDUKASI -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade" id="consent" role="tabpanel" aria-labelledby="consent-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-file-contract text-teal"></i> TEMPLATE INFORMED CONSENT &amp; EDUKASI TINDAKAN (LEMBAR 4 &amp; 5)</h5>
                                <small class="text-muted">Master draf baku penjelasan indikasi, prosedur, manfaat, risiko, komplikasi, dan prognosis tindakan medis klinis.</small>
                            </div>
                            <button class="btn btn-teal font-weight-bold shadow-sm" data-toggle="modal" data-target="#consentTemplateAddModal">
                                <i class="fas fa-plus mr-1"></i> + Tambah Template Consent
                            </button>
                        </div>

                        <div class="table-responsive">

<div class="table-responsive">
<table class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 11.5px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 200px;">JUDUL TEMPLATE</th>
                                        <th style="width: 180px;">INDIKASI &amp; PROSEDUR</th>
                                        <th>RISIKO, KOMPLIKASI &amp; PROGNOSIS</th>
                                        <th>ALTERNATIF TERAPI</th>
                                        <th style="width: 80px;" class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($consentTemplates as $ct): ?>
                                        <tr>
                                            <td>
                                                <strong class="text-teal"><?= esc($ct->template_title) ?></strong>
                                                <?php if (!empty($ct->tindakan_name)): ?>
                                                    <span class="badge badge-light border d-block mt-1">Tindakan: <?= esc($ct->tindakan_name) ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="text-xs"><strong>Indikasi:</strong> <?= esc($ct->diagnosis_indication) ?></div>
                                                <div class="text-xs text-muted mt-1"><strong>Tindakan:</strong> <?= esc($ct->procedure_action) ?></div>
                                            </td>
                                            <td>
                                                <div class="text-xs"><strong class="text-danger">Risiko/Komplikasi:</strong> <?= esc($ct->risks_complications) ?></div>
                                                <div class="text-xs text-success mt-1"><strong>Prognosis:</strong> <?= esc($ct->prognosis) ?></div>
                                            </td>
                                            <td class="text-xs"><?= esc($ct->alternative_therapies) ?></td>
                                            <td class="text-center">
                                                <button class="btn btn-info btn-xs btn-edit-consent" 
                                                    data-id="<?= $ct->id ?>" 
                                                    data-tindakan="<?= $ct->tindakan_id ?? '' ?>" 
                                                    data-title="<?= esc($ct->template_title) ?>" 
                                                    data-diag="<?= esc($ct->diagnosis_indication ?? '') ?>" 
                                                    data-proc="<?= esc($ct->procedure_action ?? '') ?>" 
                                                    data-goal="<?= esc($ct->goal_benefits ?? '') ?>" 
                                                    data-risks="<?= esc($ct->risks_complications ?? '') ?>" 
                                                    data-prog="<?= esc($ct->prognosis ?? '') ?>" 
                                                    data-alt="<?= esc($ct->alternative_therapies ?? '') ?>" 
                                                    data-status="<?= $ct->status ?>" 
                                                    data-toggle="modal" 
                                                    data-target="#consentTemplateEditModal" title="Edit Template">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="<?= base_url('system/master-klinik/consent-template') ?>" method="post" class="d-inline mb-0" onsubmit="return confirm('Hapus template ini?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?= $ct->id ?>">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-danger btn-xs" title="Hapus"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
</div>

                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- TAB 7: DEPARTEMEN & JABATAN SDM            -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade" id="hrd" role="tabpanel" aria-labelledby="hrd-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-sitemap text-teal"></i> MASTER DEPARTEMEN &amp; JABATAN PEGAWAI</h5>
                                <small class="text-muted">Struktur divisi dan hierarki posisi kerja karyawan klinik.</small>
                            </div>
                            <div>
                                <button class="btn btn-outline-teal font-weight-bold shadow-sm mr-2" data-toggle="modal" data-target="#jobAddModal">
                                    <i class="fas fa-user-tag mr-1"></i> + Tambah Jabatan
                                </button>
                                <button class="btn btn-teal font-weight-bold shadow-sm" data-toggle="modal" data-target="#deptAddModal">
                                    <i class="fas fa-plus mr-1"></i> + Tambah Departemen
                                </button>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card card-outline card-secondary shadow-sm mb-3">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="card-title font-weight-bold text-dark mb-0"><i class="fas fa-building text-teal mr-1"></i> Departemen / Unit Kerja</h6>
                                    </div>
                                    <div class="card-body p-2">
<div class="table-responsive">
<table class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 11.5px;">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>KODE</th>
                                                    <th>NAMA DEPARTEMEN</th>
                                                    <th class="text-center">AKSI</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($departments as $dep): ?>
                                                    <tr>
                                                        <td class="font-mono font-weight-bold text-teal"><?= esc($dep->code) ?></td>
                                                        <td>
                                                            <strong><?= esc($dep->name) ?></strong>
                                                            <small class="text-muted d-block"><?= esc($dep->description ?? '') ?></small>
                                                        </td>
                                                        <td class="text-center">
                                                            <button class="btn btn-info btn-xs btn-edit-dept" 
                                                                data-id="<?= $dep->id ?>" 
                                                                data-code="<?= esc($dep->code) ?>" 
                                                                data-name="<?= esc($dep->name) ?>" 
                                                                data-desc="<?= esc($dep->description ?? '') ?>" 
                                                                data-status="<?= $dep->status ?>" 
                                                                data-toggle="modal" 
                                                                data-target="#deptEditModal" title="Edit Departemen">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form action="<?= base_url('system/master-klinik/department') ?>" method="post" class="d-inline mb-0" onsubmit="return confirm('Hapus departemen ini?');">
                                                                <input type="hidden" name="action" value="delete">
                                                                <input type="hidden" name="id" value="<?= $dep->id ?>">
                                                                <?= csrf_field() ?>
                                                                <button type="submit" class="btn btn-outline-danger btn-xs" title="Hapus"><i class="fas fa-trash"></i></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
</div>

                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="card card-outline card-secondary shadow-sm mb-3">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="card-title font-weight-bold text-dark mb-0"><i class="fas fa-user-tag text-teal mr-1"></i> Jabatan / Posisi Kerja</h6>
                                    </div>
                                    <div class="card-body p-2">
<div class="table-responsive">
<table class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 11.5px;">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>KODE</th>
                                                    <th>JABATAN</th>
                                                    <th>DEPARTEMEN</th>
                                                    <th class="text-center">AKSI</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($jobPositions as $jp): ?>
                                                    <tr>
                                                        <td class="font-mono font-weight-bold"><?= esc($jp->code) ?></td>
                                                        <td><strong><?= esc($jp->title) ?></strong></td>
                                                        <td><?= esc($jp->department_name ?? '-') ?></td>
                                                        <td class="text-center">
                                                            <button class="btn btn-info btn-xs btn-edit-job" 
                                                                data-id="<?= $jp->id ?>" 
                                                                data-dept="<?= $jp->department_id ?>" 
                                                                data-code="<?= esc($jp->code) ?>" 
                                                                data-title="<?= esc($jp->title) ?>" 
                                                                data-status="<?= $jp->status ?>" 
                                                                data-toggle="modal" 
                                                                data-target="#jobEditModal" title="Edit Jabatan">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form action="<?= base_url('system/master-klinik/job-position') ?>" method="post" class="d-inline mb-0" onsubmit="return confirm('Hapus jabatan ini?');">
                                                                <input type="hidden" name="action" value="delete">
                                                                <input type="hidden" name="id" value="<?= $jp->id ?>">
                                                                <?= csrf_field() ?>
                                                                <button type="submit" class="btn btn-outline-danger btn-xs" title="Hapus"><i class="fas fa-trash"></i></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
</div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- TAB 8: UJI LABORATORIUM                    -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade" id="lab" role="tabpanel" aria-labelledby="lab-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-vial text-teal"></i> MASTER PEMERIKSAAN LABORATORIUM &amp; NILAI RUJUKAN</h5>
                                <small class="text-muted">Katalog tes hematologi, kimia darah, urinalisis, serologi beserta nilai normal rujukan klinis.</small>
                            </div>
                            <button class="btn btn-teal font-weight-bold shadow-sm" data-toggle="modal" data-target="#labAddModal">
                                <i class="fas fa-plus mr-1"></i> + Tambah Uji Lab
                            </button>
                        </div>

                        <div class="table-responsive">

<div class="table-responsive">
<table class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 11.5px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 100px;">KODE</th>
                                        <th>NAMA PEMERIKSAAN</th>
                                        <th>KATEGORI &amp; SPESIMEN</th>
                                        <th>NILAI NORMAL (RUJUKAN)</th>
                                        <th style="width: 120px;" class="text-right">TARIF</th>
                                        <th style="width: 80px;" class="text-center">STATUS</th>
                                        <th style="width: 100px;" class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($labTests)): ?>
                                        <?php foreach ($labTests as $lt): ?>
                                            <tr>
                                                <td class="font-mono font-weight-bold text-teal"><?= esc($lt->code) ?></td>
                                                <td><strong><?= esc($lt->name) ?></strong></td>
                                                <td>
                                                    <span class="badge badge-info"><?= esc($lt->category) ?></span>
                                                    <small class="text-muted d-block"><?= esc($lt->specimen) ?></small>
                                                </td>
                                                <td class="text-xs">
                                                    <code><?= esc($lt->reference_range) ?></code> 
                                                    <?php if (!empty($lt->unit)): ?>
                                                        <span class="badge badge-secondary"><?= esc($lt->unit) ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-right font-weight-bold text-success">
                                                    Rp <?= number_format($lt->price, 0, ',', '.') ?>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-<?= $lt->status === 'active' ? 'success' : 'danger' ?>"><?= strtoupper($lt->status) ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <button class="btn btn-info btn-xs btn-edit-lab" 
                                                        data-id="<?= $lt->id ?>" 
                                                        data-code="<?= esc($lt->code) ?>" 
                                                        data-name="<?= esc($lt->name) ?>" 
                                                        data-cat="<?= esc($lt->category) ?>" 
                                                        data-spec="<?= esc($lt->specimen) ?>" 
                                                        data-range="<?= esc($lt->reference_range ?? '') ?>" 
                                                        data-unit="<?= esc($lt->unit ?? '') ?>" 
                                                        data-price="<?= $lt->price ?>" 
                                                        data-status="<?= $lt->status ?>" 
                                                        data-toggle="modal" 
                                                        data-target="#labEditModal" title="Edit Uji Lab">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="<?= base_url('system/master-klinik/lab-test') ?>" method="post" class="d-inline mb-0" onsubmit="return confirm('Hapus pemeriksaan lab ini?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?= $lt->id ?>">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-outline-danger btn-xs" title="Hapus"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
</div>

                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- TAB 9: MITRA PENJAMIN & ASURANSI          -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade" id="insurance" role="tabpanel" aria-labelledby="insurance-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-handshake text-teal"></i> MASTER MITRA PENJAMIN &amp; ASURANSI KESEHATAN</h5>
                                <small class="text-muted">Daftar penjamin BPJS, asuransi swasta (Third Party Administrator), dan corporate berbadan hukum.</small>
                            </div>
                            <button class="btn btn-teal font-weight-bold shadow-sm" data-toggle="modal" data-target="#insuranceAddModal">
                                <i class="fas fa-plus mr-1"></i> + Tambah Asuransi
                            </button>
                        </div>

                        <div class="table-responsive">

<div class="table-responsive">
<table class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 11.5px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 120px;">KODE</th>
                                        <th>NAMA PENJAMIN / ASURANSI</th>
                                        <th>TIPE PENJAMIN</th>
                                        <th>KONTAK &amp; PIC</th>
                                        <th>ALAMAT KLAIM</th>
                                        <th style="width: 80px;" class="text-center">STATUS</th>
                                        <th style="width: 100px;" class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($insuranceProviders)): ?>
                                        <?php foreach ($insuranceProviders as $ip): ?>
                                            <tr>
                                                <td class="font-mono font-weight-bold text-teal"><?= esc($ip->code) ?></td>
                                                <td><strong><?= esc($ip->name) ?></strong></td>
                                                <td>
                                                    <span class="badge badge-<?= $ip->type === 'bpjs' ? 'success' : ($ip->type === 'corporate' ? 'primary' : 'warning') ?>">
                                                        <?= strtoupper(str_replace('_', ' ', $ip->type)) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="text-xs"><strong>Telp:</strong> <?= esc($ip->phone ?? '-') ?></div>
                                                    <div class="text-xs text-muted"><strong>PIC:</strong> <?= esc($ip->pic_name ?? '-') ?></div>
                                                </td>
                                                <td class="text-xs"><?= esc($ip->claim_address ?? '-') ?></td>
                                                <td class="text-center">
                                                    <span class="badge badge-<?= $ip->status === 'active' ? 'success' : 'danger' ?>"><?= strtoupper($ip->status) ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <button class="btn btn-info btn-xs btn-edit-insurance" 
                                                        data-id="<?= $ip->id ?>" 
                                                        data-code="<?= esc($ip->code) ?>" 
                                                        data-name="<?= esc($ip->name) ?>" 
                                                        data-type="<?= esc($ip->type) ?>" 
                                                        data-phone="<?= esc($ip->phone ?? '') ?>" 
                                                        data-email="<?= esc($ip->email ?? '') ?>" 
                                                        data-address="<?= esc($ip->claim_address ?? '') ?>" 
                                                        data-pic="<?= esc($ip->pic_name ?? '') ?>" 
                                                        data-discount="<?= $ip->discount_rate ?>" 
                                                        data-status="<?= $ip->status ?>" 
                                                        data-toggle="modal" 
                                                        data-target="#insuranceEditModal" title="Edit Asuransi">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="<?= base_url('system/master-klinik/insurance-provider') ?>" method="post" class="d-inline mb-0" onsubmit="return confirm('Hapus mitra asuransi ini?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?= $ip->id ?>">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-outline-danger btn-xs" title="Hapus"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
</div>

                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- TAB 10: JADWAL PRAKTEK DOKTER              -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade" id="schedule" role="tabpanel" aria-labelledby="schedule-tab">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
                            <div class="mb-2 mb-md-0">
                                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-calendar-alt text-teal mr-1"></i> JADWAL PRAKTIK DOKTER</h5>
                                <small class="text-muted">Pengaturan hari dinas dokter, jam praktik, alokasi ruangan poli, dan kuota maksimal pasien per sesi.</small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center">
                                <a href="#doctor" class="btn btn-outline-teal btn-sm font-weight-bold shadow-sm mr-2 mb-1 mb-sm-0 btn-switch-to-doctor" title="Kembali ke Master Dokter & Fee">
                                    <i class="fas fa-user-md mr-1"></i> Master Dokter & Fee
                                </a>
                                <button class="btn btn-teal btn-sm font-weight-bold shadow-sm mb-1 mb-sm-0" data-toggle="modal" data-target="#scheduleAddModal">
                                    <i class="fas fa-plus mr-1"></i> + Tambah Jadwal Dokter
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="table-master-schedules" class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 11.5px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th>NAMA DOKTER</th>
                                        <th>HARI PRAKTEK</th>
                                        <th>JAM PRAKTEK</th>
                                        <th>RUANGAN POLI</th>
                                        <th>KUOTA MAX</th>
                                        <th style="width: 80px;" class="text-center">STATUS</th>
                                        <th style="width: 100px;" class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($doctorSchedules)): ?>
                                        <?php foreach ($doctorSchedules as $ds): ?>
                                            <tr>
                                                <td><strong class="text-teal"><?= esc($ds->doctor_name) ?></strong></td>
                                                <td><span class="badge badge-primary px-2 py-1"><?= esc($ds->day_of_week) ?></span></td>
                                                <td><?= substr($ds->start_time, 0, 5) ?> - <?= substr($ds->end_time, 0, 5) ?> WITA</td>
                                                <td><?= esc($ds->room_name ?? 'Poli Umum') ?></td>
                                                <td><?= $ds->max_quota ?> Pasien</td>
                                                <td class="text-center">
                                                    <span class="badge badge-<?= $ds->status === 'active' ? 'success' : 'danger' ?>"><?= strtoupper($ds->status) ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <button class="btn btn-info btn-xs btn-edit-schedule" 
                                                        data-id="<?= $ds->id ?>" 
                                                        data-doctor="<?= $ds->doctor_id ?>" 
                                                        data-room="<?= $ds->room_id ?>" 
                                                        data-day="<?= esc($ds->day_of_week) ?>" 
                                                        data-start="<?= esc($ds->start_time) ?>" 
                                                        data-end="<?= esc($ds->end_time) ?>" 
                                                        data-quota="<?= $ds->max_quota ?>" 
                                                        data-status="<?= $ds->status ?>" 
                                                        data-toggle="modal" 
                                                        data-target="#scheduleEditModal" title="Edit Jadwal">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="<?= base_url('system/master-klinik/doctor-schedule') ?>" method="post" class="d-inline mb-0" onsubmit="return confirm('Hapus jadwal ini?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?= $ds->id ?>">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-outline-danger btn-xs" title="Hapus"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- TAB 11: DISTRIBUTOR / PBF                  -->
                    <!-- ========================================== -->
                    <div class="tab-pane fade" id="supplier" role="tabpanel" aria-labelledby="supplier-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-truck text-teal"></i> MASTER DISTRIBUTOR / PEDAGANG BESAR FARMASI (PBF)</h5>
                                <small class="text-muted">Daftar pemasok resmi obat, alkes, BMHP, dan logistik kebutuhan klinik.</small>
                            </div>
                            <button class="btn btn-teal font-weight-bold shadow-sm" data-toggle="modal" data-target="#supplierAddModal">
                                <i class="fas fa-plus mr-1"></i> + Tambah Distributor PBF
                            </button>
                        </div>

                        <div class="table-responsive">

<div class="table-responsive">
<table class="table table-bordered table-hover datatable table-clean-grid w-100" style="font-size: 11.5px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 120px;">KODE</th>
                                        <th>NAMA DISTRIBUTOR / PBF</th>
                                        <th>KONTAK &amp; SALES PIC</th>
                                        <th>ALAMAT KANTOR / GUDANG</th>
                                        <th>REKENING BANK</th>
                                        <th style="width: 80px;" class="text-center">STATUS</th>
                                        <th style="width: 100px;" class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($suppliers)): ?>
                                        <?php foreach ($suppliers as $sup): ?>
                                            <tr>
                                                <td class="font-mono font-weight-bold text-teal"><?= esc($sup->code) ?></td>
                                                <td><strong><?= esc($sup->name) ?></strong></td>
                                                <td>
                                                    <div class="text-xs"><strong>Telp:</strong> <?= esc($sup->phone) ?></div>
                                                    <div class="text-xs text-muted"><strong>PIC:</strong> <?= esc($sup->pic_name ?? '-') ?></div>
                                                </td>
                                                <td class="text-xs"><?= esc($sup->address) ?></td>
                                                <td class="text-xs">
                                                    <strong><?= esc($sup->bank_name ?? '-') ?></strong>
                                                    <div class="font-mono"><?= esc($sup->bank_account ?? '-') ?></div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-<?= $sup->status === 'active' ? 'success' : 'danger' ?>"><?= strtoupper($sup->status) ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <button class="btn btn-info btn-xs btn-edit-supplier" 
                                                        data-id="<?= $sup->id ?>" 
                                                        data-code="<?= esc($sup->code) ?>" 
                                                        data-name="<?= esc($sup->name) ?>" 
                                                        data-phone="<?= esc($sup->phone) ?>" 
                                                        data-pic="<?= esc($sup->pic_name ?? '') ?>" 
                                                        data-email="<?= esc($sup->email ?? '') ?>" 
                                                        data-address="<?= esc($sup->address) ?>" 
                                                        data-bankname="<?= esc($sup->bank_name ?? '') ?>" 
                                                        data-bankacc="<?= esc($sup->bank_account ?? '') ?>" 
                                                        data-status="<?= $sup->status ?>" 
                                                        data-toggle="modal" 
                                                        data-target="#supplierEditModal" title="Edit Distributor">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="<?= base_url('system/master-klinik/supplier') ?>" method="post" class="d-inline mb-0" onsubmit="return confirm('Hapus distributor ini?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?= $sup->id ?>">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-outline-danger btn-xs" title="Hapus"><i class="fas fa-trash"></i></button>
                                                    </form>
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
        </div>

<!-- ========================================================================= -->
<!-- MODALS SECTION -->
<!-- ========================================================================= -->

<!-- 1. MODAL KATEGORI PELAYANAN -->
<div class="modal fade" id="catAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/category') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal">
                    <h5 class="modal-title text-white font-weight-bold">Tambah Kategori Pelayanan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Kategori Pelayanan <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control text-uppercase" placeholder="POLI, TINDAKAN, ESTETIKA, dll" required>
                    </div>
                    <div class="form-group">
                        <label>Keterangan / Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi kategori pelayanan"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="catEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/category') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-cat-id">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal">
                    <h5 class="modal-title text-white font-weight-bold">Edit Kategori Pelayanan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Kategori Pelayanan <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit-cat-name" class="form-control text-uppercase" required>
                    </div>
                    <div class="form-group">
                        <label>Keterangan / Deskripsi</label>
                        <textarea name="description" id="edit-cat-desc" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- 2. MODAL SUB POLIKLINIK -->
<div class="modal fade" id="polyAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/poliklinik-baru') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <input type="hidden" name="category_id" value="1">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal">
                    <h5 class="modal-title text-white font-weight-bold">Tambah Sub Kategori Poli</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kategori Induk</label>
                        <input type="text" class="form-control bg-light" value="POLI" readonly>
                    </div>
                    <div class="form-group">
                        <label>Nama Sub Kategori (Poli) <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control text-uppercase" placeholder="SPESIALIS JANTUNG, SPESIALIS GIZI, POLI GIGI, dll" required>
                    </div>
                    <div class="form-group">
                        <label>Keterangan / Deskripsi</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="polyEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/poliklinik-baru') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-poly-id">
            <input type="hidden" name="category_id" value="1">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal">
                    <h5 class="modal-title text-white font-weight-bold">Edit Sub Kategori Poli</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Sub Kategori (Poli) <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit-poly-name" class="form-control text-uppercase" required>
                    </div>
                    <div class="form-group">
                        <label>Keterangan / Deskripsi</label>
                        <textarea name="description" id="edit-poly-desc" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit-poly-status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- 3. MODAL SUB KATEGORI & SUB KECIL TINDAKAN -->
<div class="modal fade" id="serviceAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/service') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <input type="hidden" name="category_id" value="2">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal">
                    <h5 class="modal-title text-white font-weight-bold">Tambah Sub / Sub Kecil Tindakan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Layanan <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control text-uppercase" placeholder="TND-XXX" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Pelayanan / Tindakan <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control text-uppercase" placeholder="HAIRSTUDIO, RAMBUT RONTOK, FACIAL, dll" required>
                    </div>
                    <div class="form-group">
                        <label>Sub Kategori Induk (Parent) <small class="text-muted">(Pilih jika ini Sub Kecil)</small></label>
                        <select name="parent_id" class="form-control">
                            <option value="">-- Tanpa Induk (Ini adalah Sub Kategori / Layanan Langsung) --</option>
                            <?php foreach ($parentTindakan as $pt): ?>
                                <option value="<?= $pt->id ?>"><?= esc($pt->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga / Tarif Layanan (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="50000" required>
                        <small class="text-muted">Isi 0 jika ini adalah Sub Kategori Induk yang memiliki Sub Kecil di bawahnya.</small>
                    </div>
                    <div class="form-group">
                        <label>Keterangan / Deskripsi</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="serviceEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/service') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-srv-id">
            <input type="hidden" name="category_id" value="2">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal">
                    <h5 class="modal-title text-white font-weight-bold">Edit Tindakan & Tarif</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Layanan <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="edit-srv-code" class="form-control text-uppercase" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Pelayanan / Tindakan <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit-srv-name" class="form-control text-uppercase" required>
                    </div>
                    <div class="form-group">
                        <label>Sub Kategori Induk (Parent)</label>
                        <select name="parent_id" id="edit-srv-parent" class="form-control">
                            <option value="">-- Tanpa Induk (Ini adalah Sub Kategori / Layanan Langsung) --</option>
                            <?php foreach ($parentTindakan as $pt): ?>
                                <option value="<?= $pt->id ?>"><?= esc($pt->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga / Tarif Layanan (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="price" id="edit-srv-price" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Keterangan / Deskripsi</label>
                        <textarea name="description" id="edit-srv-desc" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit-srv-status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- 4. MODAL DOKTER & FEE PER PASIEN -->
<div class="modal fade" id="doctorAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/doctor') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal">
                    <h5 class="modal-title text-white font-weight-bold">Tambah Penugasan Dokter & Fee</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>NIK Pegawai <span class="text-danger">*</span></label>
                        <input type="text" name="nik_employee" class="form-control text-uppercase" placeholder="EMP-DOK-XXX" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Dokter / Pelaksana <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control text-uppercase" placeholder="PAHRI, YADI, dll" required>
                    </div>
                    <div class="form-group">
                        <label>ID - Kategori Pelayanan <span class="text-danger">*</span></label>
                        <select name="category_id" id="add-doc-cat" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="1">1 - POLI</option>
                            <option value="2">2 - TINDAKAN</option>
                        </select>
                    </div>
                    
                    <div class="form-group" id="grp-poly-select">
                        <label>Sub Kategori (Poliklinik)</label>
                        <select name="polyclinic_id" class="form-control">
                            <option value="">-- Pilih Poliklinik --</option>
                            <?php foreach ($polikliniks as $p): ?>
                                <option value="<?= $p->id ?>"><?= esc($p->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group" id="grp-tindakan-select" style="display: none;">
                        <label>Sub / Sub Kecil Pelayanan (Tindakan)</label>
                        <select name="tindakan_id" class="form-control">
                            <option value="">-- Pilih Tindakan Medis / Estetika --</option>
                            <?php foreach ($tindakanList as $t): ?>
                                <option value="<?= $t->id ?>">
                                    <?= $t->parent_name ? '[' . esc($t->parent_name) . '] ' : '' ?><?= esc($t->name) ?> (Tarif: Rp <?= number_format($t->price, 0, ',', '.') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Tipe Fee Jasa Medis Dokter <span class="text-danger">*</span></label>
                        <select name="fee_type" id="add-doc-fee-type" class="form-control font-weight-bold" onchange="toggleAddDocFeeType()">
                            <option value="percentage">Persentase (%) dari Total Layanan Medis</option>
                            <option value="fixed_amount">Nominal Tetap (Rp) per Pasien</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label id="lbl-add-doc-fee" class="font-weight-bold">Fee Jasa Medis (%)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend" id="prep-add-doc-fee" style="display:none;">
                                        <span class="input-group-text font-weight-bold">Rp</span>
                                    </div>
                                    <input type="number" step="any" min="0" name="fee_per_pasien" id="add-doc-fee" class="form-control font-weight-bold" placeholder="66.67" value="66.67">
                                    <div class="input-group-append" id="app-add-doc-fee">
                                        <span class="input-group-text font-weight-bold">%</span>
                                    </div>
                                </div>
                                <small class="text-muted" id="hint-add-doc-fee">Tersambung ke [DOCTOR_FEE_PCT] Akun 424 Dokter.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Fee Obat Resep (%)</label>
                                <div class="input-group">
                                    <input type="number" step="any" min="0" max="100" name="prescription_fee_percent" class="form-control font-weight-bold" placeholder="5" value="5.00">
                                    <div class="input-group-append">
                                        <span class="input-group-text font-weight-bold">%</span>
                                    </div>
                                </div>
                                <small class="text-muted">Dari total resep obat pasien.</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="doctorEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/doctor') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-doc-id">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal">
                    <h5 class="modal-title text-white font-weight-bold">Edit Penugasan Dokter & Fee</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>NIK Pegawai <span class="text-danger">*</span></label>
                        <input type="text" name="nik_employee" id="edit-doc-nik" class="form-control text-uppercase" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Dokter <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit-doc-name" class="form-control text-uppercase" required>
                    </div>
                    <div class="form-group">
                        <label>ID - Kategori Pelayanan <span class="text-danger">*</span></label>
                        <select name="category_id" id="edit-doc-cat" class="form-control" required>
                            <option value="1">1 - POLI</option>
                            <option value="2">2 - TINDAKAN</option>
                        </select>
                    </div>
                    
                    <div class="form-group" id="edit-grp-poly-select">
                        <label>Sub Kategori (Poliklinik)</label>
                        <select name="polyclinic_id" id="edit-doc-poly" class="form-control">
                            <option value="">-- Pilih Poliklinik --</option>
                            <?php foreach ($polikliniks as $p): ?>
                                <option value="<?= $p->id ?>"><?= esc($p->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group" id="edit-grp-tindakan-select">
                        <label>Sub / Sub Kecil Pelayanan (Tindakan)</label>
                        <select name="tindakan_id" id="edit-doc-tindakan" class="form-control">
                            <option value="">-- Pilih Tindakan Medis / Estetika --</option>
                            <?php foreach ($tindakanList as $t): ?>
                                <option value="<?= $t->id ?>">
                                    <?= $t->parent_name ? '[' . esc($t->parent_name) . '] ' : '' ?><?= esc($t->name) ?> (Tarif: Rp <?= number_format($t->price, 0, ',', '.') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Tipe Fee Jasa Medis Dokter <span class="text-danger">*</span></label>
                        <select name="fee_type" id="edit-doc-fee-type" class="form-control font-weight-bold" onchange="toggleEditDocFeeType()">
                            <option value="percentage">Persentase (%) dari Total Layanan Medis</option>
                            <option value="fixed_amount">Nominal Tetap (Rp) per Pasien</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label id="lbl-edit-doc-fee" class="font-weight-bold">Fee Jasa Medis (%)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend" id="prep-edit-doc-fee" style="display:none;">
                                        <span class="input-group-text font-weight-bold">Rp</span>
                                    </div>
                                    <input type="number" step="any" min="0" name="fee_per_pasien" id="edit-doc-fee" class="form-control font-weight-bold" required>
                                    <div class="input-group-append" id="app-edit-doc-fee">
                                        <span class="input-group-text font-weight-bold">%</span>
                                    </div>
                                </div>
                                <small class="text-muted" id="hint-edit-doc-fee">Tersambung ke [DOCTOR_FEE_PCT] Akun 424 Dokter.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Fee Obat Resep (%)</label>
                                <div class="input-group">
                                    <input type="number" step="any" min="0" max="100" name="prescription_fee_percent" id="edit-doc-presc-fee" class="form-control font-weight-bold" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text font-weight-bold">%</span>
                                    </div>
                                </div>
                                <small class="text-muted">Dari total resep obat pasien.</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit-doc-status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL TANDA TANGAN & STEMPEL DIGITAL DOKTER (DATABASE REFERENSI)           -->
<!-- ========================================================================= -->
<div class="modal fade" id="doctorSignatureModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-gradient-teal text-white py-3">
                <div class="d-flex align-items-center">
                    <span class="d-inline-flex align-items-center justify-content-center mr-2.5 rounded-circle bg-white text-teal font-weight-bold" style="width: 36px; height: 36px; font-size: 16px;">
                        <i class="fas fa-signature"></i>
                    </span>
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0" id="sig-modal-doc-name">Tanda Tangan &amp; Stempel Dokter</h5>
                        <small class="text-white-50" id="sig-modal-doc-sub">SIP: -</small>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-4 bg-light">
                <input type="hidden" id="sig-target-doc-id">
                
                <div class="alert alert-info border-0 p-2.5 mb-3 text-xs" style="background:#e0f2fe; color:#0369a1; border-radius: 8px;">
                    <i class="fas fa-info-circle mr-1"></i> Tanda tangan ini akan tersimpan permanen di database referensi dan otomatis tersemat di seluruh formulir rekam medis (Lembar 1-7, CPPT, Surat Sakit, dan Resep).
                </div>

                <!-- TTD CANVAS PAD -->
                <div class="form-group mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="text-xs font-weight-bold text-dark mb-0"><i class="fas fa-pen-nib text-teal mr-1"></i> Tanda Tangan Digital Dokter (Sentuh / Mouse):</label>
                        <button type="button" class="btn btn-xs btn-outline-secondary" id="btn-clear-doc-sig">
                            <i class="fas fa-rotate-left mr-1"></i> Bersihkan Canvas
                        </button>
                    </div>
                    <div class="border rounded bg-white p-1 text-center" style="border-color: #cbd5e1 !important;">
                        <canvas id="canvas-doc-signature" width="450" height="160" style="width: 100%; height: 150px; touch-action: none; background: #ffffff; cursor: crosshair;"></canvas>
                    </div>
                    <small class="text-muted d-block mt-1" style="font-size: 10px;">Goreskan tanda tangan di area kotak di atas (support touchscreen / iPad / stylus).</small>
                </div>

                <!-- ATAU UPLOAD GAMBAR TTD -->
                <div class="form-group mb-3">
                    <label class="text-xs font-weight-bold text-dark mb-1"><i class="fas fa-upload text-info mr-1"></i> Atau Upload Gambar TTD (Format PNG Transparan):</label>
                    <input type="file" id="file-upload-doc-sig" class="form-control-file text-xs" accept="image/png,image/jpeg,image/webp">
                </div>

                <!-- PREVIEW TTD AKTIF -->
                <div id="sig-current-preview-box" class="p-2.5 rounded bg-white border text-center mb-2" style="display: none;">
                    <small class="text-muted d-block text-xs mb-1">Tanda Tangan Tersimpan Saat Ini:</small>
                    <img id="sig-current-preview-img" src="" alt="TTD Dokter" style="max-height: 60px; max-width: 180px;">
                </div>

            </div>
            <div class="modal-footer bg-white py-2 px-3 d-flex justify-content-between">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-teal btn-sm font-weight-bold" id="btn-save-doc-signature">
                    <i class="fas fa-save mr-1"></i> Simpan Tanda Tangan ke Database
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- JAVASCRIPT EVENT MAPPING FOR MODAL EDITS -->
<!-- ========================================================================= -->
<!-- MODAL TAMBAH RUANGAN -->
<div class="modal fade" id="roomAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/room') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Ruangan Klinik</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Ruangan <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control text-uppercase" placeholder="RM-POLI-02" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Ruangan <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control text-uppercase" placeholder="Ruang Poli Gigi" required>
                    </div>
                    <div class="form-group">
                        <label>Tipe Ruangan</label>
                        <select name="type" class="form-control">
                            <option value="poli">Poli Rawat Jalan</option>
                            <option value="tindakan">Ruang Tindakan Medis</option>
                            <option value="observasi">Ruang Observasi / Infus</option>
                            <option value="rawat_inap">Rawat Inap</option>
                            <option value="apotek">Farmasi &amp; Apotek</option>
                            <option value="laboratorium">Laboratorium</option>
                            <option value="kasir">Admisi &amp; Kasir</option>
                            <option value="gudang">Gudang Logistik</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Lokasi Lantai</label>
                        <input type="text" name="floor" class="form-control" value="Lantai 1">
                    </div>
                    <div class="form-group">
                        <label>Kapasitas (Bed / Orang)</label>
                        <input type="number" name="capacity" class="form-control" value="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Ruangan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH BED -->
<div class="modal fade" id="bedAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/bed') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Tempat Tidur (Bed)</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Ruangan Lokasi <span class="text-danger">*</span></label>
                        <select name="room_id" class="form-control" required>
                            <option value="">-- Pilih Ruangan --</option>
                            <?php foreach ($rooms as $r): ?>
                                <option value="<?= $r->id ?>"><?= esc($r->code) ?> - <?= esc($r->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nomor / Nama Bed <span class="text-danger">*</span></label>
                        <input type="text" name="bed_number" class="form-control text-uppercase" placeholder="Bed Observasi 04" required>
                    </div>
                    <div class="form-group">
                        <label>Tarif Sewa / Hari (Rp)</label>
                        <input type="number" name="tariff_per_day" class="form-control" value="0.00">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Bed</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH KATEGORI OBAT -->
<div class="modal fade" id="medCatAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/medicine-category') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Kategori &amp; Golongan Obat</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control text-uppercase" placeholder="KAT-GENERIK" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Obat Generik Berlogo" required>
                    </div>
                    <div class="form-group">
                        <label>Golongan Regulasi BPOM</label>
                        <select name="drug_class" class="form-control">
                            <option value="obat_bebas">Obat Bebas (Lingkaran Hijau)</option>
                            <option value="obat_bebas_terbatas">Obat Bebas Terbatas (Lingkaran Biru)</option>
                            <option value="obat_keras">Obat Keras (Lingkaran Merah / K)</option>
                            <option value="psikotropika">Psikotropika</option>
                            <option value="narkotika">Narkotika</option>
                            <option value="prekursor">Prekursor Farmasi</option>
                            <option value="alkes_bmhp">Alat Kesehatan &amp; BMHP</option>
                            <option value="herbal">Herbal / Jamu Fitofarmaka</option>
                            <option value="suplemen">Suplemen &amp; Vitamin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Kategori</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH SATUAN UOM -->
<div class="modal fade" id="unitAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/unit') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Satuan Ukuran (UOM)</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Satuan <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control text-uppercase" placeholder="BTL" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Satuan <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Botol / Sirup" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori Satuan</label>
                        <select name="category" class="form-control">
                            <option value="farmasi">Farmasi &amp; Obat</option>
                            <option value="logistik">Logistik &amp; ATK</option>
                            <option value="aset">Aset Medis / Non-Medis</option>
                            <option value="umum">Umum</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Satuan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH TEMPLATE INFORMED CONSENT -->
<div class="modal fade" id="consentTemplateAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="<?= base_url('system/master-klinik/consent-template') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Template Informed Consent Tindakan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Judul Template <span class="text-danger">*</span></label>
                            <input type="text" name="template_title" class="form-control" placeholder="Template Tindakan Injeksi..." required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Tautkan ke Tindakan Medis (Opsional)</label>
                            <select name="tindakan_id" class="form-control">
                                <option value="">-- Tidak Terikat Tindakan Tertentu --</option>
                                <?php foreach ($tindakanList as $t): ?>
                                    <option value="<?= $t->id ?>"><?= esc($t->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Indikasi Klinis / Diagnosa</label>
                            <input type="text" name="diagnosis_indication" class="form-control" placeholder="Veruka, Lesi Kulit Jinak...">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Tata Cara Prosedur Tindakan</label>
                            <input type="text" name="procedure_action" class="form-control" placeholder="Elektrokauterisasi, Eksisi Bedah Minor...">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Tujuan &amp; Manfaat Tindakan</label>
                        <textarea name="goal_benefits" class="form-control" rows="2" placeholder="Menghilangkan lesi yang mengganggu..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Risiko, Komplikasi &amp; Efek Samping</label>
                        <textarea name="risks_complications" class="form-control" rows="2" placeholder="Nyeri sementara, pembengkakan, risiko infeksi ringan..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Prognosis Tindakan</label>
                            <input type="text" name="prognosis" class="form-control" placeholder="Dubia ad Bonam...">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Alternatif Terapi &amp; Risiko Penolakan</label>
                            <input type="text" name="alternative_therapies" class="form-control" placeholder="Terapi topikal konservatif...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Template</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH DEPARTEMEN -->
<div class="modal fade" id="deptAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/department') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Departemen SDM</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Departemen <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control text-uppercase" placeholder="DEP-IT" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Departemen <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Teknologi Informasi &amp; RME" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Departemen</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH JABATAN -->
<div class="modal fade" id="jobAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/job-position') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Jabatan SDM</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Departemen <span class="text-danger">*</span></label>
                        <select name="department_id" class="form-control" required>
                            <option value="">-- Pilih Departemen --</option>
                            <?php foreach ($departments as $dep): ?>
                                <option value="<?= $dep->id ?>"><?= esc($dep->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kode Jabatan <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control text-uppercase" placeholder="POS-APOTEKER" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Jabatan / Posisi <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control text-uppercase" placeholder="Apoteker Penanggung Jawab" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Jabatan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT RUANGAN -->
<div class="modal fade" id="roomEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/room') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-room-id">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Ruangan Klinik</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Ruangan <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="edit-room-code" class="form-control text-uppercase" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Ruangan <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit-room-name" class="form-control text-uppercase" required>
                    </div>
                    <div class="form-group">
                        <label>Tipe Ruangan</label>
                        <select name="type" id="edit-room-type" class="form-control">
                            <option value="poli">Poli Rawat Jalan</option>
                            <option value="tindakan">Ruang Tindakan Medis</option>
                            <option value="observasi">Ruang Observasi / Infus</option>
                            <option value="rawat_inap">Rawat Inap</option>
                            <option value="apotek">Farmasi &amp; Apotek</option>
                            <option value="laboratorium">Laboratorium</option>
                            <option value="kasir">Admisi &amp; Kasir</option>
                            <option value="gudang">Gudang Logistik</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Lokasi Lantai</label>
                            <input type="text" name="floor" id="edit-room-floor" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Kapasitas (Bed/Orang)</label>
                            <input type="number" name="capacity" id="edit-room-capacity" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Status Operasional</label>
                        <select name="status" id="edit-room-status" class="form-control">
                            <option value="active">ACTIVE (Beroperasi)</option>
                            <option value="inactive">INACTIVE (Nonaktif / Renovasi)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT BED -->
<div class="modal fade" id="bedEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/bed') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-bed-id">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Tempat Tidur (Bed)</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Ruangan Lokasi <span class="text-danger">*</span></label>
                        <select name="room_id" id="edit-bed-room-id" class="form-control" required>
                            <?php foreach ($rooms as $r): ?>
                                <option value="<?= $r->id ?>"><?= esc($r->code) ?> - <?= esc($r->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nomor / Nama Bed <span class="text-danger">*</span></label>
                        <input type="text" name="bed_number" id="edit-bed-number" class="form-control text-uppercase" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Tarif / Hari (Rp)</label>
                            <input type="number" name="tariff_per_day" id="edit-bed-tariff" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Status Bed</label>
                            <select name="status" id="edit-bed-status" class="form-control">
                                <option value="available">AVAILABLE (Kosong / Siap Pakai)</option>
                                <option value="occupied">OCCUPIED (Terisi Pasien)</option>
                                <option value="maintenance">MAINTENANCE (Perawatan / Rusak)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT KATEGORI OBAT -->
<div class="modal fade" id="medCatEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/medicine-category') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-medcat-id">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Kategori Obat</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="edit-medcat-code" class="form-control text-uppercase" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit-medcat-name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Golongan Regulasi BPOM</label>
                        <select name="drug_class" id="edit-medcat-class" class="form-control">
                            <option value="obat_bebas">Obat Bebas (Lingkaran Hijau)</option>
                            <option value="obat_bebas_terbatas">Obat Bebas Terbatas (Lingkaran Biru)</option>
                            <option value="obat_keras">Obat Keras (Lingkaran Merah / K)</option>
                            <option value="psikotropika">Psikotropika</option>
                            <option value="narkotika">Narkotika</option>
                            <option value="prekursor">Prekursor Farmasi</option>
                            <option value="alkes_bmhp">Alat Kesehatan &amp; BMHP</option>
                            <option value="herbal">Herbal / Jamu Fitofarmaka</option>
                            <option value="suplemen">Suplemen &amp; Vitamin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="description" id="edit-medcat-desc" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit-medcat-status" class="form-control">
                            <option value="active">ACTIVE</option>
                            <option value="inactive">INACTIVE</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT SATUAN UOM -->
<div class="modal fade" id="unitEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/unit') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-unit-id">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Satuan Ukuran (UOM)</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Satuan <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="edit-unit-code" class="form-control text-uppercase" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Satuan <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit-unit-name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori Satuan</label>
                        <select name="category" id="edit-unit-category" class="form-control">
                            <option value="farmasi">Farmasi &amp; Obat</option>
                            <option value="logistik">Logistik &amp; ATK</option>
                            <option value="aset">Aset Medis / Non-Medis</option>
                            <option value="umum">Umum</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit-unit-status" class="form-control">
                            <option value="active">ACTIVE</option>
                            <option value="inactive">INACTIVE</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT TEMPLATE INFORMED CONSENT -->
<div class="modal fade" id="consentTemplateEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="<?= base_url('system/master-klinik/consent-template') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-consent-id">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Template Informed Consent Tindakan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Judul Template <span class="text-danger">*</span></label>
                            <input type="text" name="template_title" id="edit-consent-title" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Tautkan ke Tindakan Medis (Opsional)</label>
                            <select name="tindakan_id" id="edit-consent-tindakan" class="form-control">
                                <option value="">-- Tidak Terikat Tindakan Tertentu --</option>
                                <?php foreach ($tindakanList as $t): ?>
                                    <option value="<?= $t->id ?>"><?= esc($t->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Indikasi Klinis / Diagnosa</label>
                            <input type="text" name="diagnosis_indication" id="edit-consent-diag" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Tata Cara Prosedur Tindakan</label>
                            <input type="text" name="procedure_action" id="edit-consent-proc" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Tujuan &amp; Manfaat Tindakan</label>
                        <textarea name="goal_benefits" id="edit-consent-goal" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Risiko, Komplikasi &amp; Efek Samping</label>
                        <textarea name="risks_complications" id="edit-consent-risks" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Prognosis Tindakan</label>
                            <input type="text" name="prognosis" id="edit-consent-prog" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Alternatif Terapi &amp; Risiko Penolakan</label>
                            <input type="text" name="alternative_therapies" id="edit-consent-alt" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Status Template</label>
                        <select name="status" id="edit-consent-status" class="form-control">
                            <option value="active">ACTIVE</option>
                            <option value="inactive">INACTIVE</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT DEPARTEMEN -->
<div class="modal fade" id="deptEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/department') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-dept-id">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Departemen SDM</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Departemen <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="edit-dept-code" class="form-control text-uppercase" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Departemen <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit-dept-name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" id="edit-dept-desc" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit-dept-status" class="form-control">
                            <option value="active">ACTIVE</option>
                            <option value="inactive">INACTIVE</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT JABATAN -->
<div class="modal fade" id="jobEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/job-position') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-job-id">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Jabatan SDM</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Departemen <span class="text-danger">*</span></label>
                        <select name="department_id" id="edit-job-dept" class="form-control" required>
                            <?php foreach ($departments as $dep): ?>
                                <option value="<?= $dep->id ?>"><?= esc($dep->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kode Jabatan <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="edit-job-code" class="form-control text-uppercase" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Jabatan / Posisi <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="edit-job-title" class="form-control text-uppercase" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit-job-status" class="form-control">
                            <option value="active">ACTIVE</option>
                            <option value="inactive">INACTIVE</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH UJI LAB -->
<div class="modal fade" id="labAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="<?= base_url('system/master-klinik/lab-test') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Uji Laboratorium</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kode Uji Lab <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control text-uppercase" placeholder="LAB-GLU-01" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Pemeriksaan <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Gula Darah Puasa (GDP)" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kategori Pemeriksaan</label>
                            <select name="category" class="form-control">
                                <option value="Hematologi">Hematologi &amp; Darah Rutin</option>
                                <option value="Kimia Darah">Kimia Darah (Glukosa, Enzim)</option>
                                <option value="Profil Lipid">Profil Lipid (Kolesterol)</option>
                                <option value="Fungsi Ginjal">Fungsi Ginjal (Asam Urat, Ureum, Kreatinin)</option>
                                <option value="Fungsi Hati">Fungsi Hati (SGOT, SGPT)</option>
                                <option value="Urinalisis">Urinalisis &amp; Feses</option>
                                <option value="Serologi">Serologi &amp; Imunologi (Widal, NS1)</option>
                                <option value="Imunohematologi">Imunohematologi (Gol Darah)</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Spesimen / Sampel</label>
                            <input type="text" name="specimen" class="form-control" placeholder="Serum Darah / Darah EDTA / Urine">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label>Rentang Nilai Normal (Rujukan)</label>
                            <input type="text" name="reference_range" class="form-control" placeholder="70 - 100 mg/dL">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Satuan Nilai</label>
                            <input type="text" name="unit" class="form-control" placeholder="mg/dL / U/L / % / Panel">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Tarif Pemeriksaan (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control font-weight-bold" placeholder="25000" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Uji Lab</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT UJI LAB -->
<div class="modal fade" id="labEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="<?= base_url('system/master-klinik/lab-test') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-lab-id">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Uji Laboratorium</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kode Uji Lab <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="edit-lab-code" class="form-control text-uppercase" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Pemeriksaan <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit-lab-name" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kategori Pemeriksaan</label>
                            <select name="category" id="edit-lab-cat" class="form-control">
                                <option value="Hematologi">Hematologi &amp; Darah Rutin</option>
                                <option value="Kimia Darah">Kimia Darah (Glukosa, Enzim)</option>
                                <option value="Profil Lipid">Profil Lipid (Kolesterol)</option>
                                <option value="Fungsi Ginjal">Fungsi Ginjal (Asam Urat, Ureum, Kreatinin)</option>
                                <option value="Fungsi Hati">Fungsi Hati (SGOT, SGPT)</option>
                                <option value="Urinalisis">Urinalisis &amp; Feses</option>
                                <option value="Serologi">Serologi &amp; Imunologi (Widal, NS1)</option>
                                <option value="Imunohematologi">Imunohematologi (Gol Darah)</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Spesimen / Sampel</label>
                            <input type="text" name="specimen" id="edit-lab-spec" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label>Rentang Nilai Normal (Rujukan)</label>
                            <input type="text" name="reference_range" id="edit-lab-range" class="form-control">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Satuan Nilai</label>
                            <input type="text" name="unit" id="edit-lab-unit" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Tarif Pemeriksaan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="edit-lab-price" class="form-control font-weight-bold" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Status</label>
                            <select name="status" id="edit-lab-status" class="form-control">
                                <option value="active">ACTIVE</option>
                                <option value="inactive">INACTIVE</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH ASURANSI -->
<div class="modal fade" id="insuranceAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="<?= base_url('system/master-klinik/insurance-provider') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Mitra Asuransi / Penjamin</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kode Penjamin <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control text-uppercase" placeholder="INS-BPJS-01" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Asuransi / Penjamin <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="BPJS Kesehatan (JKN-KIS)" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Tipe Penjamin</label>
                            <select name="type" class="form-control">
                                <option value="bpjs">BPJS Kesehatan (Pemerintah)</option>
                                <option value="asuransi_swasta">Asuransi Swasta / TPA</option>
                                <option value="corporate">Perusahaan / Corporate PKS</option>
                                <option value="pemerintah">Instansi Pemerintah Non-BPJS</option>
                                <option value="mandiri">Mandiri / Umum</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nomor Telepon / Call Center</label>
                            <input type="text" name="phone" class="form-control" placeholder="1500085">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Email Klaim</label>
                            <input type="email" name="email" class="form-control" placeholder="klaim@asuransi.com">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama PIC / Kontak</label>
                            <input type="text" name="pic_name" class="form-control" placeholder="Departemen Provider / Relasi RS">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Alamat Pengajuan Klaim</label>
                        <textarea name="claim_address" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Mitra Asuransi</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT ASURANSI -->
<div class="modal fade" id="insuranceEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="<?= base_url('system/master-klinik/insurance-provider') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-ins-id">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Mitra Asuransi / Penjamin</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kode Penjamin <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="edit-ins-code" class="form-control text-uppercase" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Asuransi / Penjamin <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit-ins-name" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Tipe Penjamin</label>
                            <select name="type" id="edit-ins-type" class="form-control">
                                <option value="bpjs">BPJS Kesehatan (Pemerintah)</option>
                                <option value="asuransi_swasta">Asuransi Swasta / TPA</option>
                                <option value="corporate">Perusahaan / Corporate PKS</option>
                                <option value="pemerintah">Instansi Pemerintah Non-BPJS</option>
                                <option value="mandiri">Mandiri / Umum</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nomor Telepon / Call Center</label>
                            <input type="text" name="phone" id="edit-ins-phone" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Email Klaim</label>
                            <input type="email" name="email" id="edit-ins-email" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama PIC / Kontak</label>
                            <input type="text" name="pic_name" id="edit-ins-pic" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Alamat Pengajuan Klaim</label>
                        <textarea name="claim_address" id="edit-ins-address" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit-ins-status" class="form-control">
                            <option value="active">ACTIVE</option>
                            <option value="inactive">INACTIVE</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH JADWAL DOKTER -->
<div class="modal fade" id="scheduleAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/doctor-schedule') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Jadwal Praktek Dokter</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Dokter Pelaksana <span class="text-danger">*</span></label>
                        <select name="doctor_id" class="form-control" required>
                            <option value="">-- Pilih Dokter --</option>
                            <?php foreach ($doctors as $d): ?>
                                <option value="<?= $d->id ?>"><?= esc($d->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Hari Praktek <span class="text-danger">*</span></label>
                            <select name="day_of_week" class="form-control" required>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                                <option value="Minggu">Minggu</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Ruangan Poli</label>
                            <select name="room_id" class="form-control">
                                <option value="">-- Pilih Ruangan --</option>
                                <?php foreach ($rooms as $r): ?>
                                    <option value="<?= $r->id ?>"><?= esc($r->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Jam Mulai</label>
                            <input type="time" name="start_time" class="form-control" value="08:00">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Jam Selesai</label>
                            <input type="time" name="end_time" class="form-control" value="16:00">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Kuota Maksimal Pasien / Sesi</label>
                        <input type="number" name="max_quota" class="form-control" value="35">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Jadwal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT JADWAL DOKTER -->
<div class="modal fade" id="scheduleEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('system/master-klinik/doctor-schedule') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-sched-id">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Jadwal Praktek Dokter</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Dokter Pelaksana <span class="text-danger">*</span></label>
                        <select name="doctor_id" id="edit-sched-doctor" class="form-control" required>
                            <?php foreach ($doctors as $d): ?>
                                <option value="<?= $d->id ?>"><?= esc($d->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Hari Praktek <span class="text-danger">*</span></label>
                            <select name="day_of_week" id="edit-sched-day" class="form-control" required>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                                <option value="Minggu">Minggu</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Ruangan Poli</label>
                            <select name="room_id" id="edit-sched-room" class="form-control">
                                <option value="">-- Pilih Ruangan --</option>
                                <?php foreach ($rooms as $r): ?>
                                    <option value="<?= $r->id ?>"><?= esc($r->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Jam Mulai</label>
                            <input type="time" name="start_time" id="edit-sched-start" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Jam Selesai</label>
                            <input type="time" name="end_time" id="edit-sched-end" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kuota Max Pasien</label>
                            <input type="number" name="max_quota" id="edit-sched-quota" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Status</label>
                            <select name="status" id="edit-sched-status" class="form-control">
                                <option value="active">ACTIVE</option>
                                <option value="inactive">INACTIVE</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH DISTRIBUTOR PBF -->
<div class="modal fade" id="supplierAddModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="<?= base_url('system/master-klinik/supplier') ?>" method="post">
            <input type="hidden" name="action" value="create">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-teal text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Distributor / PBF Farmasi</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kode PBF <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control text-uppercase" placeholder="PBF-KIMIAFARMA" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Distributor / PBF <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="PT Kimia Farma Trading &amp; Distribution" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="0370-631234" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Sales / PIC</label>
                            <input type="text" name="pic_name" class="form-control" placeholder="Nama Marketing PBF">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Alamat Kantor / Gudang</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Jl. Raya Cakranegara Mataram"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Nama Bank</label>
                            <input type="text" name="bank_name" class="form-control" placeholder="Bank Mandiri / BCA">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nomor Rekening</label>
                            <input type="text" name="bank_account" class="form-control font-mono" placeholder="123-00-1234567-8">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal font-weight-bold">Simpan Distributor</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT DISTRIBUTOR PBF -->
<div class="modal fade" id="supplierEditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="<?= base_url('system/master-klinik/supplier') ?>" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-sup-id">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Distributor / PBF Farmasi</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kode PBF <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="edit-sup-code" class="form-control text-uppercase" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Distributor / PBF <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit-sup-name" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="edit-sup-phone" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Sales / PIC</label>
                            <input type="text" name="pic_name" id="edit-sup-pic" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Alamat Kantor / Gudang</label>
                        <textarea name="address" id="edit-sup-address" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Nama Bank</label>
                            <input type="text" name="bank_name" id="edit-sup-bankname" class="form-control">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Nomor Rekening</label>
                            <input type="text" name="bank_account" id="edit-sup-bankacc" class="form-control font-mono">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Status</label>
                            <select name="status" id="edit-sup-status" class="form-control">
                                <option value="active">ACTIVE</option>
                                <option value="inactive">INACTIVE</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info font-weight-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    $(document).ready(function() {

        // =====================================================================
        // TAB PERSISTENCE VIA HASH & LOCALSTORAGE + SAFE RESIZING
        // =====================================================================
        const hash = window.location.hash;
        const savedTab = localStorage.getItem("sawamawa_master_tab");

        function adjustVisibleMasterTables() {
            if ($.fn.dataTable) {
                try {
                    var tables = $.fn.dataTable.tables({ visible: true, api: true });
                    if (tables && typeof tables.columns === "function") {
                        tables.columns.adjust();
                    }
                } catch(err) {
                    try {
                        $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
                    } catch(e) {}
                }
            }
        }

        const activeHash = (hash && $('#masterTab a[href="' + hash + '"]').length) ? hash : ((savedTab && $('#masterTab a[href="' + savedTab + '"]').length) ? savedTab : '');

        if (activeHash && activeHash !== '#cat') {
            $('#masterTab a[href="' + activeHash + '"]').tab('show');
            setTimeout(adjustVisibleMasterTables, 60);
            setTimeout(adjustVisibleMasterTables, 200);
            setTimeout(adjustVisibleMasterTables, 450);
        } else {
            setTimeout(adjustVisibleMasterTables, 100);
        }

        $('#masterTab a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
            const targetHash = e.target.hash;
            if (history.pushState) {
                history.pushState(null, null, targetHash);
            } else {
                window.location.hash = targetHash;
            }
            try { localStorage.setItem("sawamawa_master_tab", targetHash); } catch(err){}

            adjustVisibleMasterTables();
            setTimeout(adjustVisibleMasterTables, 150);
            setTimeout(adjustVisibleMasterTables, 350);
        });

        let dtResizeTimeout;
        $(window).on('resize', function() {
            clearTimeout(dtResizeTimeout);
            dtResizeTimeout = setTimeout(adjustVisibleMasterTables, 150);
        });

        // =====================================================================
        // QUICK FILTERS KHUSUS MASTER DOKTER & FEE
        // =====================================================================
        function applyDoctorFilters() {
            if (!$.fn.DataTable.isDataTable('#table-master-doctors')) return;
            const dt = $('#table-master-doctors').DataTable();
            
            const catVal = $('#filter-doc-cat').val();
            const feeVal = $('#filter-doc-fee-type').val();
            const statusVal = $('#filter-doc-status').val();

            dt.column(2).search(catVal ? catVal : '', false, false);
            dt.column(5).search(feeVal ? feeVal : '', false, false);
            dt.column(7).search(statusVal ? '^' + statusVal + '$' : '', true, false);
            dt.draw();
        }

        $('#filter-doc-cat, #filter-doc-fee-type, #filter-doc-status').on('change', function() {
            applyDoctorFilters();
        });

        $('#btn-reset-doc-filter').on('click', function() {
            $('#filter-doc-cat').val('');
            $('#filter-doc-fee-type').val('');
            $('#filter-doc-status').val('');
            if ($.fn.DataTable.isDataTable('#table-master-doctors')) {
                $('#table-master-doctors').DataTable().search('').columns().search('').draw();
            }
        });

        // Pintasan Dari Baris Dokter Langsung Ke Jadwal Praktiknya
        $(document).on('click', '.btn-view-doc-schedule', function(e) {
            e.preventDefault();
            const docName = $(this).data('docname');
            $('#schedule-tab').tab('show');
            setTimeout(function() {
                if ($.fn.DataTable.isDataTable('#table-master-schedules')) {
                    $('#table-master-schedules').DataTable().search(docName).draw();
                } else if ($('#schedule table.datatable').length && $.fn.DataTable.isDataTable($('#schedule table.datatable'))) {
                    $('#schedule table.datatable').DataTable().search(docName).draw();
                }
            }, 250);
        });

        // Pintasan Navigasi Antara Tab Dokter dan Tab Jadwal
        $(document).on('click', '.btn-switch-to-schedule', function(e) {
            e.preventDefault();
            $('#schedule-tab').tab('show');
        });
        $(document).on('click', '.btn-switch-to-doctor', function(e) {
            e.preventDefault();
            $('#doctor-tab').tab('show');
        });

        // =====================================================================
        // ANTI DOUBLE SUBMIT ON ALL MASTER FORMS
        // =====================================================================
        $('form[action*="master-klinik"]').on('submit', function() {
            const activeTab = $('#masterTab a.active').attr('href') || '#cat';
            try { localStorage.setItem("sawamawa_master_tab", activeTab); } catch(err){}

            const $btn = $(this).find('button[type="submit"]');
            if ($btn.length) {
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
            }
        });

        // Toggle Category selection in Doctor Add Form
        $('#add-doc-cat').change(function() {
            var val = $(this).val();
            if (val == '1') {
                $('#grp-poly-select').show();
                $('#grp-tindakan-select').hide();
            } else if (val == '2') {
                $('#grp-poly-select').hide();
                $('#grp-tindakan-select').show();
            } else {
                $('#grp-poly-select').show();
                $('#grp-tindakan-select').show();
            }
        });

        $('#edit-doc-cat').change(function() {
            var val = $(this).val();
            if (val == '1') {
                $('#edit-grp-poly-select').show();
                $('#edit-grp-tindakan-select').hide();
            } else if (val == '2') {
                $('#edit-grp-poly-select').hide();
                $('#edit-grp-tindakan-select').show();
            } else {
                $('#edit-grp-poly-select').show();
                $('#edit-grp-tindakan-select').show();
            }
        });

        // Edit Category mapping
        $('.btn-edit-cat').click(function() {
            $('#edit-cat-id').val($(this).data('id'));
            $('#edit-cat-name').val($(this).data('name'));
            $('#edit-cat-desc').val($(this).data('desc'));
        });

        // Edit Polyclinic mapping
        $('.btn-edit-poly').click(function() {
            $('#edit-poly-id').val($(this).data('id'));
            $('#edit-poly-name').val($(this).data('name'));
            $('#edit-poly-desc').val($(this).data('desc'));
            $('#edit-poly-status').val($(this).data('status'));
        });

        // Edit Service (Tindakan) mapping
        $('.btn-edit-service').click(function() {
            $('#edit-srv-id').val($(this).data('id'));
            $('#edit-srv-code').val($(this).data('code'));
            $('#edit-srv-name').val($(this).data('name'));
            $('#edit-srv-desc').val($(this).data('desc'));
            $('#edit-srv-parent').val($(this).data('parent') || '');
            $('#edit-srv-price').val($(this).data('price'));
            $('#edit-srv-status').val($(this).data('status'));
        });

        // Edit Doctor Data
        $('.btn-edit-doctor').click(function() {
            const id = $(this).data('id');
            const nik = $(this).data('nik');
            const name = $(this).data('name');
            const cat = $(this).data('cat');
            const poly = $(this).data('poly');
            const tindakan = $(this).data('tindakan');
            const feeType = $(this).data('fee-type') || 'percentage';
            const fee = $(this).data('fee');
            const prescFee = $(this).data('presc-fee') || '5.00';
            const sip = $(this).data('sip');
            const str = $(this).data('str');
            const exp = $(this).data('expiry');
            const status = $(this).data('status');

            $('#edit-doc-id').val(id);
            $('#edit-doc-nik').val(nik);
            $('#edit-doc-name').val(name);
            $('#edit-doc-cat').val(cat).trigger('change');
            
            // Wait for toggle logic to finish
            setTimeout(() => {
                if (cat == 1) $('#edit-doc-poly').val(poly);
                if (cat == 2) $('#edit-doc-tindakan').val(tindakan);
            }, 100);

            $('#edit-doc-fee-type').val(feeType);
            toggleEditDocFeeType();
            $('#edit-doc-fee').val(fee);
            $('#edit-doc-presc-fee').val(prescFee);
            $('#edit-doc-sip').val(sip);
            $('#edit-doc-str').val(str);
            $('#edit-doc-exp').val(exp);
            $('#edit-doc-status').val(status);
        });

        window.toggleAddDocFeeType = function() {
            const t = $('#add-doc-fee-type').val();
            if (t === 'fixed_amount') {
                $('#lbl-add-doc-fee').text('Fee Jasa Medis (Nominal Tetap Rp)');
                $('#prep-add-doc-fee').show();
                $('#app-add-doc-fee').hide();
                $('#add-doc-fee').attr('placeholder', '100000');
                $('#hint-add-doc-fee').text('Nominal tetap Rp per pasien, dialokasikan langsung ke [DOCTOR_FEE_PCT] Akun 424.');
            } else {
                $('#lbl-add-doc-fee').text('Fee Jasa Medis (%)');
                $('#prep-add-doc-fee').hide();
                $('#app-add-doc-fee').show();
                $('#add-doc-fee').attr('placeholder', '66.67');
                $('#hint-add-doc-fee').text('Persentase dari total jasa medis, dialokasikan ke [DOCTOR_FEE_PCT] Akun 424.');
            }
        };

        window.toggleEditDocFeeType = function() {
            const t = $('#edit-doc-fee-type').val();
            if (t === 'fixed_amount') {
                $('#lbl-edit-doc-fee').text('Fee Jasa Medis (Nominal Tetap Rp)');
                $('#prep-edit-doc-fee').show();
                $('#app-edit-doc-fee').hide();
                $('#edit-doc-fee').attr('placeholder', '100000');
                $('#hint-edit-doc-fee').text('Nominal tetap Rp per pasien, dialokasikan langsung ke [DOCTOR_FEE_PCT] Akun 424.');
            } else {
                $('#lbl-edit-doc-fee').text('Fee Jasa Medis (%)');
                $('#prep-edit-doc-fee').hide();
                $('#app-edit-doc-fee').show();
                $('#edit-doc-fee').attr('placeholder', '66.67');
                $('#hint-edit-doc-fee').text('Persentase dari total jasa medis, dialokasikan ke [DOCTOR_FEE_PCT] Akun 424.');
            }
        };

        // Edit Room mapping
        $('.btn-edit-room').click(function() {
            $('#edit-room-id').val($(this).data('id'));
            $('#edit-room-code').val($(this).data('code'));
            $('#edit-room-name').val($(this).data('name'));
            $('#edit-room-type').val($(this).data('type'));
            $('#edit-room-floor').val($(this).data('floor'));
            $('#edit-room-capacity').val($(this).data('capacity'));
            $('#edit-room-status').val($(this).data('status'));
        });

        // Edit Bed mapping
        $('.btn-edit-bed').click(function() {
            $('#edit-bed-id').val($(this).data('id'));
            $('#edit-bed-room-id').val($(this).data('room'));
            $('#edit-bed-number').val($(this).data('bed'));
            $('#edit-bed-tariff').val($(this).data('tariff'));
            $('#edit-bed-status').val($(this).data('status'));
        });

        // Edit Medicine Category mapping
        $('.btn-edit-medcat').click(function() {
            $('#edit-medcat-id').val($(this).data('id'));
            $('#edit-medcat-code').val($(this).data('code'));
            $('#edit-medcat-name').val($(this).data('name'));
            $('#edit-medcat-class').val($(this).data('class'));
            $('#edit-medcat-desc').val($(this).data('desc'));
            $('#edit-medcat-status').val($(this).data('status'));
        });

        // Edit Unit mapping
        $('.btn-edit-unit').click(function() {
            $('#edit-unit-id').val($(this).data('id'));
            $('#edit-unit-code').val($(this).data('code'));
            $('#edit-unit-name').val($(this).data('name'));
            $('#edit-unit-category').val($(this).data('category'));
            $('#edit-unit-status').val($(this).data('status'));
        });

        // Edit Consent Template mapping
        $('.btn-edit-consent').click(function() {
            $('#edit-consent-id').val($(this).data('id'));
            $('#edit-consent-tindakan').val($(this).data('tindakan') || '');
            $('#edit-consent-title').val($(this).data('title'));
            $('#edit-consent-diag').val($(this).data('diag'));
            $('#edit-consent-proc').val($(this).data('proc'));
            $('#edit-consent-goal').val($(this).data('goal'));
            $('#edit-consent-risks').val($(this).data('risks'));
            $('#edit-consent-prog').val($(this).data('prog'));
            $('#edit-consent-alt').val($(this).data('alt'));
            $('#edit-consent-status').val($(this).data('status'));
        });

        // Edit Department mapping
        $('.btn-edit-dept').click(function() {
            $('#edit-dept-id').val($(this).data('id'));
            $('#edit-dept-code').val($(this).data('code'));
            $('#edit-dept-name').val($(this).data('name'));
            $('#edit-dept-desc').val($(this).data('desc'));
            $('#edit-dept-status').val($(this).data('status'));
        });

        // Edit Job Position mapping
        $('.btn-edit-job').click(function() {
            $('#edit-job-id').val($(this).data('id'));
            $('#edit-job-dept').val($(this).data('dept'));
            $('#edit-job-code').val($(this).data('code'));
            $('#edit-job-title').val($(this).data('title'));
            $('#edit-job-status').val($(this).data('status'));
        });

        // Edit Lab Test mapping
        $('.btn-edit-lab').click(function() {
            $('#edit-lab-id').val($(this).data('id'));
            $('#edit-lab-code').val($(this).data('code'));
            $('#edit-lab-name').val($(this).data('name'));
            $('#edit-lab-cat').val($(this).data('cat'));
            $('#edit-lab-spec').val($(this).data('spec'));
            $('#edit-lab-range').val($(this).data('range'));
            $('#edit-lab-unit').val($(this).data('unit'));
            $('#edit-lab-price').val($(this).data('price'));
            $('#edit-lab-status').val($(this).data('status'));
        });

        // Edit Insurance Provider mapping
        $('.btn-edit-insurance').click(function() {
            $('#edit-ins-id').val($(this).data('id'));
            $('#edit-ins-code').val($(this).data('code'));
            $('#edit-ins-name').val($(this).data('name'));
            $('#edit-ins-type').val($(this).data('type'));
            $('#edit-ins-phone').val($(this).data('phone'));
            $('#edit-ins-email').val($(this).data('email'));
            $('#edit-ins-address').val($(this).data('address'));
            $('#edit-ins-pic').val($(this).data('pic'));
            $('#edit-ins-status').val($(this).data('status'));
        });

        // Edit Doctor Schedule mapping
        $('.btn-edit-schedule').click(function() {
            $('#edit-sched-id').val($(this).data('id'));
            $('#edit-sched-doctor').val($(this).data('doctor'));
            $('#edit-sched-room').val($(this).data('room'));
            $('#edit-sched-day').val($(this).data('day'));
            $('#edit-sched-start').val($(this).data('start').substring(0, 5));
            $('#edit-sched-end').val($(this).data('end').substring(0, 5));
            $('#edit-sched-quota').val($(this).data('quota'));
            $('#edit-sched-status').val($(this).data('status'));
        });

        // Edit Supplier mapping
        $('.btn-edit-supplier').click(function() {
            $('#edit-sup-id').val($(this).data('id'));
            $('#edit-sup-code').val($(this).data('code'));
            $('#edit-sup-name').val($(this).data('name'));
            $('#edit-sup-phone').val($(this).data('phone'));
            $('#edit-sup-pic').val($(this).data('pic'));
            $('#edit-sup-email').val($(this).data('email'));
            $('#edit-sup-address').val($(this).data('address'));
            $('#edit-sup-bankname').val($(this).data('bankname'));
            $('#edit-sup-bankacc').val($(this).data('bankacc'));
            $('#edit-sup-status').val($(this).data('status'));
        });

        // =====================================================================
        // DIGITAL SIGNATURE CANVAS FOR DOCTORS
        // =====================================================================
        const canvas = document.getElementById('canvas-doc-signature');
        let ctx = null;
        let isDrawing = false;
        let hasDrawn = false;

        if (canvas) {
            ctx = canvas.getContext('2d');
            ctx.lineWidth = 2.5;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.strokeStyle = '#0f172a';

            function getTouchPos(e) {
                const rect = canvas.getBoundingClientRect();
                const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                return {
                    x: (clientX - rect.left) * (canvas.width / rect.width),
                    y: (clientY - rect.top) * (canvas.height / rect.height)
                };
            }

            function startDraw(e) {
                isDrawing = true;
                hasDrawn = true;
                const pos = getTouchPos(e);
                ctx.beginPath();
                ctx.moveTo(pos.x, pos.y);
                if (e.type.startsWith('touch')) e.preventDefault();
            }

            function drawMove(e) {
                if (!isDrawing) return;
                const pos = getTouchPos(e);
                ctx.lineTo(pos.x, pos.y);
                ctx.stroke();
                if (e.type.startsWith('touch')) e.preventDefault();
            }

            function endDraw() {
                isDrawing = false;
            }

            canvas.addEventListener('mousedown', startDraw);
            canvas.addEventListener('mousemove', drawMove);
            window.addEventListener('mouseup', endDraw);

            canvas.addEventListener('touchstart', startDraw, { passive: false });
            canvas.addEventListener('touchmove', drawMove, { passive: false });
            window.addEventListener('touchend', endDraw);
        }

        $('#btn-clear-doc-sig').click(function() {
            if (ctx) {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                hasDrawn = false;
            }
            $('#file-upload-doc-sig').val('');
        });

        // Buka Modal TTD Dokter
        $('.btn-doc-signature').click(function() {
            const docId = $(this).data('id');
            const docName = $(this).data('name');
            const docSip = $(this).data('sip');
            const docSig = $(this).data('sig');

            $('#sig-target-doc-id').val(docId);
            $('#sig-modal-doc-name').text(docName);
            $('#sig-modal-doc-sub').text('SIP: ' + (docSip || '-'));

            if (ctx) {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                hasDrawn = false;
            }
            $('#file-upload-doc-sig').val('');

            if (docSig) {
                $('#sig-current-preview-img').attr('src', docSig);
                $('#sig-current-preview-box').show();
            } else {
                $('#sig-current-preview-box').hide();
            }

            $('#doctorSignatureModal').modal('show');
        });

        // Handler Upload File Gambar TTD
        $('#file-upload-doc-sig').change(function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    const img = new Image();
                    img.onload = function() {
                        if (ctx) {
                            ctx.clearRect(0, 0, canvas.width, canvas.height);
                            ctx.drawImage(img, (canvas.width - 200) / 2, (canvas.height - 100) / 2, 200, 100);
                            hasDrawn = true;
                        }
                    };
                    img.src = evt.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        // Simpan TTD Dokter ke Database via AJAX
        $('#btn-save-doc-signature').click(function() {
            const docId = $('#sig-target-doc-id').val();
            if (!docId) {
                alert('ID Dokter tidak valid.');
                return;
            }

            let sigDataUrl = '';
            if (hasDrawn && canvas) {
                sigDataUrl = canvas.toDataURL('image/png');
            }

            const $btn = $(this);
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

            $.ajax({
                url: '<?= base_url('system/master-klinik/save-doctor-signature') ?>',
                type: 'POST',
                data: {
                    doctor_id: docId,
                    digital_signature: sigDataUrl,
                    <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                },
                dataType: 'json',
                success: function(resp) {
                    $btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Tanda Tangan ke Database');
                    if (resp.status === 'success') {
                        if (typeof toastr !== 'undefined') toastr.success(resp.message);
                        else alert(resp.message);
                        $('#doctorSignatureModal').modal('hide');
                        setTimeout(function() {
                            location.reload();
                        }, 600);
                    } else {
                        alert(resp.message || 'Gagal menyimpan tanda tangan.');
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Tanda Tangan ke Database');
                    alert('Terjadi kesalahan jaringan saat menyimpan tanda tangan.');
                }
            });
        });

    });
</script>

<style>
.master-tabs-scroll-wrapper {
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
}
.master-tabs-scroll-wrapper::-webkit-scrollbar {
    height: 4px;
}
.master-tabs-scroll-wrapper::-webkit-scrollbar-thumb {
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
    background-color: #f8f9fa;
}
.nav-tabs-modern .nav-link.active {
    color: #00796b !important;
    border-bottom: 3px solid #20c997 !important;
    background-color: #ffffff !important;
}
.badge-teal {
    background-color: #20c997;
    color: #fff;
}
.btn-teal {
    background-color: #20c997;
    border-color: #20c997;
    color: #fff;
}
.btn-teal:hover {
    background-color: #17a57a;
    border-color: #17a57a;
    color: #fff;
}
.btn-outline-teal {
    color: #20c997;
    border-color: #20c997;
}
.btn-outline-teal:hover {
    background-color: #20c997;
    color: #fff;
}
.shadow-xs {
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
}
.table td, .table th {
    vertical-align: middle;
}

/* ========================================================================== */
/* RESPONSIVE DATATABLES STYLING (FIX TABLE SQUISHING & MOBILE OVERFLOW)       */
/* ========================================================================== */
.table-responsive {
    display: block;
    width: 100% !important;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch;
    border: none;
    margin-bottom: 0.5rem;
}
.table-responsive > .dataTables_wrapper {
    width: 100% !important;
}
.table-responsive table.dataTable {
    width: 100% !important;
    margin: 0 !important;
    border-collapse: collapse !important;
}
.table-responsive .dataTables_wrapper .row {
    margin-left: 0 !important;
    margin-right: 0 !important;
    align-items: center;
}
.table-responsive .dataTables_wrapper .row > [class*="col-"] {
    padding-left: 0 !important;
    padding-right: 0 !important;
}
.table-responsive .dataTables_length label,
.table-responsive .dataTables_filter label {
    font-size: 12px;
    margin-bottom: 0.4rem;
    display: inline-flex;
    align-items: center;
}
.table-responsive .dataTables_filter label input {
    margin-left: 0.5rem;
}
.table-responsive .dataTables_info,
.table-responsive .dataTables_paginate {
    font-size: 12px;
    margin-top: 0.5rem;
}
.table-responsive .dataTables_filter,
.table-responsive .dataTables_paginate {
    text-align: right;
}
@media (max-width: 767.98px) {
    .table-responsive .dataTables_filter,
    .table-responsive .dataTables_paginate,
    .table-responsive .dataTables_length,
    .table-responsive .dataTables_info {
        text-align: left !important;
    }
}

/* ========================================================================== */
/* STRICT TABLE CLEAN GRID SPECIFICATION (desain_tabel.md)                   */
/* ========================================================================== */
.table-clean-grid {
    border-collapse: collapse !important;
    border: 1px solid #b8b8b8 !important;
}
.table-clean-grid th,
.table-clean-grid td {
    border: 1px solid #b8b8b8 !important;
    vertical-align: middle;
}
.table-clean-grid thead th {
    background-color: #f8fafc;
    color: #334155;
    border-bottom: 2px solid #b8b8b8 !important;
}

/* ========================================================================== */
/* DARK MODE TOKENS (dokumentasi_dark_mode.md)                                */
/* ========================================================================== */
body.dark-mode .master-klinik-page-title,
.dark-mode .master-klinik-page-title {
    color: #f0f6fc !important;
}
body.dark-mode .card,
.dark-mode .card {
    background-color: #1f2328 !important;
    border-color: #374151 !important;
    color: #f0f6fc !important;
}
body.dark-mode .card-header,
.dark-mode .card-header {
    background-color: #181b1f !important;
    border-color: #374151 !important;
    color: #f0f6fc !important;
}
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
body.dark-mode .modal-content,
.dark-mode .modal-content {
    background-color: #1f2328 !important;
    border-color: #374151 !important;
    color: #f0f6fc !important;
}
body.dark-mode .modal-header,
.dark-mode .modal-header {
    border-color: #374151 !important;
}
body.dark-mode .modal-footer,
.dark-mode .modal-footer {
    background-color: #181b1f !important;
    border-color: #374151 !important;
}
body.dark-mode .text-dark,
.dark-mode .text-dark {
    color: #f0f6fc !important;
}
body.dark-mode .bg-light,
.dark-mode .bg-light {
    background-color: #181b1f !important;
}
</style>
<!-- Modal Tambah / Edit Komponen Tarif -->
<div class="modal fade" id="modalTarifComp" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <form action="<?= base_url('system/master-klinik/tarif-component') ?>" method="post" class="modal-content" style="border-radius: 14px;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" id="tc-action" value="create">
            <input type="hidden" name="id" id="tc-id" value="">
            <div class="modal-header py-2 border-bottom">
                <h6 class="modal-title font-weight-bold mb-0"><i class="fas fa-chart-pie text-teal mr-1"></i> <span id="tc-modal-title">Tambah Komponen Tarif</span></h6>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body p-3">
                <div class="form-row">
                    <div class="col-md-4 form-group mb-2">
                        <label class="text-xs font-weight-bold">Kode Komponen <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="tc-code" class="form-control form-control-sm" placeholder="Contoh: JASA_ASISTEN" required>
                    </div>
                    <div class="col-md-5 form-group mb-2">
                        <label class="text-xs font-weight-bold">Nama Komponen <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="tc-name" class="form-control form-control-sm" placeholder="Contoh: Jasa Asisten Dokter" required>
                    </div>
                    <div class="col-md-3 form-group mb-2">
                        <label class="text-xs font-weight-bold">Kelompok</label>
                        <select name="component_group" id="tc-group" data-native="true" class="form-control form-control-sm no-select2">
                            <option value="sarana">Sarana</option>
                            <option value="bhp">BHP / BMHP</option>
                            <option value="dokter">Dokter</option>
                            <option value="paramedis">Paramedis</option>
                            <option value="kso">KSO Alat</option>
                            <option value="manajemen">Manajemen</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="col-md-4 form-group mb-2">
                        <label class="text-xs font-weight-bold">Akun Pendapatan (COA)</label>
                        <select name="revenue_account_id" id="tc-rev" data-native="true" class="form-control form-control-sm no-select2">
                            <option value="">-- Pilih Akun --</option>
                            <?php foreach (($accountsList ?? []) as $ac): ?>
                                <option value="<?= $ac->id ?>"><?= esc($ac->code . ' - ' . $ac->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label class="text-xs font-weight-bold">Akun Beban Jasa (Opsional)</label>
                        <select name="expense_account_id" id="tc-exp" data-native="true" class="form-control form-control-sm no-select2">
                            <option value="">-- Tidak Ada --</option>
                            <?php foreach (($accountsList ?? []) as $ac): ?>
                                <option value="<?= $ac->id ?>"><?= esc($ac->code . ' - ' . $ac->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label class="text-xs font-weight-bold">Akun Utang Jasa Akrual (Opsional)</label>
                        <select name="payable_account_id" id="tc-pay" data-native="true" class="form-control form-control-sm no-select2">
                            <option value="">-- Tidak Ada --</option>
                            <?php foreach (($accountsList ?? []) as $ac): ?>
                                <option value="<?= $ac->id ?>"><?= esc($ac->code . ' - ' . $ac->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row align-items-center">
                    <div class="col-md-3 form-group mb-0">
                        <label class="text-xs font-weight-bold">Tipe Default</label>
                        <select name="default_calc_type" id="tc-type" data-native="true" class="form-control form-control-sm no-select2">
                            <option value="percentage">Persentase (%)</option>
                            <option value="fixed">Nominal (Rp)</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group mb-0">
                        <label class="text-xs font-weight-bold">Nilai Default</label>
                        <input type="number" step="0.01" min="0" name="default_value" id="tc-val" class="form-control form-control-sm" value="0">
                    </div>
                    <div class="col-md-2 form-group mb-0">
                        <label class="text-xs font-weight-bold">Urutan</label>
                        <input type="number" name="sort_order" id="tc-order" class="form-control form-control-sm" value="10">
                    </div>
                    <div class="col-md-4 pt-3">
                        <label class="mr-3 text-xs font-weight-bold" style="cursor:pointer;"><input type="checkbox" name="is_remainder" id="tc-rem" value="1" class="mr-1"> Sisa Penyeimbang</label>
                        <label class="text-xs font-weight-bold" style="cursor:pointer;"><input type="checkbox" name="is_active" id="tc-active" value="1" checked class="mr-1"> Aktif</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2 border-top">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-teal font-weight-bold"><i class="fas fa-save mr-1"></i> Simpan Komponen</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Pecah Komponen Tarif Per Tindakan -->
<div class="modal fade" id="modalTindakanTarifSplit" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 14px;">
            <div class="modal-header py-2 border-bottom">
                <h6 class="modal-title font-weight-bold mb-0"><i class="fas fa-chart-pie text-teal mr-1"></i> Pecah Komponen Tarif: <span id="split-tindakan-name" class="text-teal">-</span></h6>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body p-3">
                <input type="hidden" id="split-tindakan-id" value="">
                <input type="hidden" id="split-tindakan-price" value="0">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 text-xs">
                    <div>Harga Tarif: <strong id="split-tindakan-price-lbl" class="text-success h6 mb-0">Rp 0</strong> <span id="split-mode-badge" class="badge badge-light border ml-1">Default</span></div>
                    <div>Total Alokasi: <strong id="split-total-lbl">Rp 0</strong> &bull; Sisa: <strong id="split-rem-lbl">Rp 0</strong> <span id="split-status-badge" class="badge badge-success ml-1">SEIMBANG</span></div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0" id="table-split-editor">
                        <thead>
                            <tr>
                                <th style="width: 40px;" class="text-center">Pakai</th>
                                <th>Komponen Tarif</th>
                                <th style="width: 130px;">Tipe Hitung</th>
                                <th style="width: 130px;">Nilai (% / Rp)</th>
                                <th style="width: 140px;" class="text-right">Estimasi (Rp)</th>
                            </tr>
                        </thead>
                        <tbody id="split-editor-body"></tbody>
                    </table>
                </div>
                <small class="text-muted d-block mt-2"><i class="fas fa-info-circle mr-1"></i> Selisih pembulatan atau sisa persentase otomatis masuk ke komponen <strong>Sisa Penyeimbang</strong> (Jasa Sarana) sehingga jurnal akuntansi selalu seimbang 100%.</small>
            </div>
            <div class="modal-footer py-2 border-top d-flex justify-content-between">
                <button type="button" id="btn-reset-tarif-split" class="btn btn-sm btn-outline-warning text-dark font-weight-bold"><i class="fas fa-undo mr-1"></i> Reset ke Default</button>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-secondary mr-1" data-dismiss="modal">Batal</button>
                    <button type="button" id="btn-save-tarif-split" class="btn btn-sm btn-teal font-weight-bold"><i class="fas fa-save mr-1"></i> Simpan Pecahan Tarif</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    // Auto-open tab from URL hash (e.g. #tarif-comp or #doctor)
    if (window.location.hash) {
        const $tabLink = $('.nav-tabs a[href="' + window.location.hash + '"]');
        if ($tabLink.length) $tabLink.tab('show');
    }

    $('#btnAddTarifComp').on('click', function() {
        $('#tc-modal-title').text('Tambah Komponen Tarif');
        $('#tc-action').val('create');
        $('#tc-id').val('');
        $('#tc-code, #tc-name').val('');
        $('#tc-group').val('lainnya');
        $('#tc-rev, #tc-exp, #tc-pay').val('');
        $('#tc-type').val('percentage');
        $('#tc-val').val('0');
        $('#tc-order').val('10');
        $('#tc-rem').prop('checked', false);
        $('#tc-active').prop('checked', true);
    });

    $(document).on('click', '.btn-edit-tarif-comp', function() {
        const $b = $(this);
        $('#tc-modal-title').text('Edit Komponen Tarif');
        $('#tc-action').val('update');
        $('#tc-id').val($b.data('id'));
        $('#tc-code').val($b.data('code'));
        $('#tc-name').val($b.data('name'));
        $('#tc-group').val($b.data('group'));
        $('#tc-rev').val($b.data('rev') || '');
        $('#tc-exp').val($b.data('exp') || '');
        $('#tc-pay').val($b.data('pay') || '');
        $('#tc-type').val($b.data('type'));
        $('#tc-val').val($b.data('val'));
        $('#tc-order').val($b.data('order'));
        $('#tc-rem').prop('checked', Number($b.data('rem')) === 1);
        $('#tc-active').prop('checked', Number($b.data('active')) === 1);
    });

    function recalcSplitPreview() {
        const price = parseFloat($('#split-tindakan-price').val()) || 0;
        let total = 0;
        $('#split-editor-body tr').each(function() {
            const $tr = $(this);
            const enabled = $tr.find('.split-chk').is(':checked');
            const type = $tr.find('.split-type').val();
            const val = parseFloat($tr.find('.split-val').val()) || 0;
            let amt = 0;
            if (enabled) {
                amt = (type === 'fixed') ? Math.max(0, val) : Math.round(price * (Math.max(0, val) / 100));
                total += amt;
            }
            $tr.find('.split-amt').text('Rp ' + amt.toLocaleString('id-ID'));
        });
        const rem = Math.round(price - total);
        $('#split-total-lbl').text('Rp ' + Math.round(total).toLocaleString('id-ID'));
        $('#split-rem-lbl').text('Rp ' + rem.toLocaleString('id-ID'));
        const $badge = $('#split-status-badge');
        if (rem === 0) {
            $badge.removeClass('badge-warning badge-danger text-dark').addClass('badge-success').text('SEIMBANG');
        } else if (rem > 0) {
            $badge.removeClass('badge-success badge-danger').addClass('badge-warning text-dark').text('SISA KE SARANA');
        } else {
            $badge.removeClass('badge-success badge-warning text-dark').addClass('badge-danger').text('MELEBIHI TARIF');
        }
    }

    $(document).on('click', '.btn-open-tarif-split', function() {
        const id = $(this).data('id');
        $.getJSON('<?= base_url('system/master-klinik/tarif-split-json') ?>/' + id, function(res) {
            if (!res || res.status !== 'success') return;
            $('#split-tindakan-id').val(res.tindakan.id);
            $('#split-tindakan-price').val(res.tindakan.price);
            $('#split-tindakan-name').text(res.tindakan.name);
            $('#split-tindakan-price-lbl').text('Rp ' + Math.round(res.tindakan.price).toLocaleString('id-ID'));
            $('#split-mode-badge').text(res.has_custom ? 'Kustom Tindakan Ini' : 'Template Default');

            let html = '';
            res.components.forEach(function(c) {
                const ov = res.overrides && res.overrides[c.id] ? res.overrides[c.id] : null;
                const checked = res.has_custom ? (ov !== null) : true;
                const calcType = ov ? ov.calc_type : c.default_calc_type;
                const val = ov ? ov.value : c.default_value;
                const remTag = Number(c.is_remainder) === 1 ? ' <span class="badge badge-info">Sisa</span>' : '';
                html += `<tr data-comp-id="${c.id}">
                    <td class="text-center align-middle"><input type="checkbox" class="split-chk" ${checked ? 'checked' : ''}></td>
                    <td class="align-middle"><strong>${c.name}</strong>${remTag}<div class="text-xs text-muted">${c.rev_code || '-'} ${c.rev_name || ''}</div></td>
                    <td class="align-middle"><select data-native="true" class="form-control form-control-sm no-select2 split-type"><option value="percentage" ${calcType === 'percentage' ? 'selected' : ''}>Persentase (%)</option><option value="fixed" ${calcType === 'fixed' ? 'selected' : ''}>Nominal (Rp)</option></select></td>
                    <td class="align-middle"><input type="number" step="0.01" min="0" class="form-control form-control-sm split-val" value="${val}"></td>
                    <td class="text-right align-middle font-weight-bold text-teal split-amt">Rp 0</td>
                </tr>`;
            });
            $('#split-editor-body').html(html);
            recalcSplitPreview();
            $('#modalTindakanTarifSplit').modal('show');
        });
    });

    $(document).on('input change', '.split-chk, .split-type, .split-val', recalcSplitPreview);

    function submitTarifSplit(mode) {
        const payload = {
            '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').first().val(),
            tindakan_id: $('#split-tindakan-id').val(),
            mode: mode,
            items: {}
        };
        if (mode === 'save') {
            $('#split-editor-body tr').each(function() {
                const $tr = $(this);
                const cid = $tr.data('comp-id');
                payload.items[cid] = {
                    enabled: $tr.find('.split-chk').is(':checked') ? 1 : 0,
                    calc_type: $tr.find('.split-type').val(),
                    value: $tr.find('.split-val').val()
                };
            });
        }
        $.post('<?= base_url('system/master-klinik/save-tarif-split') ?>', payload, function(res) {
            if (res && res.status === 'success') {
                $('#modalTindakanTarifSplit').modal('hide');
                if (typeof toastr !== 'undefined') toastr.success(res.message);
                setTimeout(() => location.reload(), 450);
            } else {
                alert((res && res.message) ? res.message : 'Gagal menyimpan pecahan tarif.');
            }
        }, 'json');
    }

    $('#btn-save-tarif-split').on('click', function() { submitTarifSplit('save'); });
    $('#btn-reset-tarif-split').on('click', function() {
        if (confirm('Kembalikan pecahan tarif tindakan ini ke template default?')) submitTarifSplit('reset');
    });
});
</script>
<?= $this->endSection() ?>
