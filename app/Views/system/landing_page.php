<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<?php
$lp         = $lp ?? landing_page_config();
$lpDefaults = $lpDefaults ?? landing_page_defaults();
?>
<style>
    .lp-studio-shell {
        display: flex;
        gap: 14px;
        height: calc(100vh - 118px);
        min-height: 620px;
    }
    .lp-preview-pane {
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        flex-direction: column;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }
    .lp-preview-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 10px 14px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .lp-preview-stage {
        flex: 1 1 auto;
        background: #e2e8f0;
        padding: 12px;
        display: flex;
        justify-content: center;
        align-items: stretch;
        overflow: hidden;
    }
    .lp-preview-frame-wrap {
        width: 100%;
        height: 100%;
        background: #ffffff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.14);
        transition: width 0.25s ease;
    }
    .lp-preview-frame-wrap.tablet {
        width: 768px;
        max-width: 100%;
    }
    .lp-preview-frame-wrap.mobile {
        width: 390px;
        max-width: 100%;
    }
    #lpPreviewFrame {
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
    }

    .lp-settings-pane {
        width: 410px;
        flex: 0 0 410px;
        display: flex;
        flex-direction: column;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }
    .lp-settings-header {
        padding: 12px 16px;
        background: linear-gradient(135deg, #063F3C 0%, #0B6F68 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .lp-settings-tabs {
        display: flex;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 6px 8px 0;
        gap: 4px;
        overflow-x: auto;
    }
    .lp-tab-btn {
        border: 0;
        background: transparent;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        padding: 8px 10px;
        border-radius: 8px 8px 0 0;
        cursor: pointer;
        white-space: nowrap;
        border-bottom: 2px solid transparent;
        transition: all 0.15s ease;
    }
    .lp-tab-btn.active {
        background: #ffffff;
        color: #0B6F68;
        border-bottom-color: #0B6F68;
    }
    .lp-settings-body {
        flex: 1 1 auto;
        overflow-y: auto;
        padding: 14px 16px;
    }
    .lp-tab-panel {
        display: none;
    }
    .lp-tab-panel.active {
        display: block;
    }
    .lp-group-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 12px;
    }
    .lp-group-title {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #0B6F68;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .lp-service-item-box {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 10px;
        margin-bottom: 10px;
    }
    .lp-settings-footer {
        padding: 10px 14px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .lp-jump-pill {
        font-size: 11px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        cursor: pointer;
    }
    .lp-jump-pill:hover {
        border-color: #0B6F68;
        color: #0B6F68;
    }
    @media (max-width: 1199.98px) {
        .lp-studio-shell {
            flex-direction: column;
            height: auto;
        }
        .lp-preview-pane {
            height: 560px;
        }
        .lp-settings-pane {
            width: 100%;
            flex: none;
            max-height: 760px;
        }
    }
</style>

<div class="lp-studio-shell">
    <!-- TENGAH: LIVE WEB PREVIEW -->
    <div class="lp-preview-pane">
        <div class="lp-preview-toolbar">
            <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                <div class="btn-group btn-group-sm" role="group" aria-label="Page Preview">
                    <button type="button" class="btn btn-outline-primary active lp-page-btn" data-page="landing" title="Preview Landing Page">
                        <i class="fas fa-globe mr-1"></i> Landing
                    </button>
                    <button type="button" class="btn btn-outline-primary lp-page-btn" data-page="login" title="Preview Halaman Login">
                        <i class="fas fa-right-to-bracket mr-1"></i> Login
                    </button>
                </div>

                <div class="btn-group btn-group-sm" role="group" aria-label="Viewport">
                    <button type="button" class="btn btn-outline-secondary active lp-vp-btn" data-vp="desktop" title="Tampilan Desktop">
                        <i class="fas fa-desktop"></i>
                    </button>
                    <button type="button" class="btn btn-outline-secondary lp-vp-btn" data-vp="tablet" title="Tampilan Tablet">
                        <i class="fas fa-tablet-alt"></i>
                    </button>
                    <button type="button" class="btn btn-outline-secondary lp-vp-btn" data-vp="mobile" title="Tampilan HP">
                        <i class="fas fa-mobile-alt"></i>
                    </button>
                </div>

                <div class="d-none d-xl-flex align-items-center ml-2" style="gap: 4px;">
                    <button type="button" class="lp-jump-pill" data-jump="#beranda">Hero</button>
                    <button type="button" class="lp-jump-pill" data-jump="#unit-bisnis">Unit</button>
                    <button type="button" class="lp-jump-pill" data-jump="#layanan">Layanan</button>
                    <button type="button" class="lp-jump-pill" data-jump="#dokter">Dokter</button>
                    <button type="button" class="lp-jump-pill" data-jump="#galeri">Galeri</button>
                    <button type="button" class="lp-jump-pill" data-jump="#artikel">Artikel</button>
                    <button type="button" class="lp-jump-pill" data-jump="#tarif">Tarif</button>
                </div>
            </div>

            <div class="d-flex align-items-center" style="gap: 6px;">
                <button type="button" class="btn btn-sm btn-outline-dark" id="lpTogglePreviewTheme" title="Uji Mode Terang / Gelap">
                    <i class="fas fa-moon mr-1"></i> <span>Dark</span>
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="lpReloadFrame" title="Muat Ulang Preview">
                    <i class="fas fa-rotate-right"></i>
                </button>
                <a href="<?= base_url() ?>" target="_blank" class="btn btn-sm btn-outline-info font-weight-bold">
                    <i class="fas fa-external-link-alt mr-1"></i> Publik
                </a>
            </div>
        </div>

        <div class="lp-preview-stage">
            <div class="lp-preview-frame-wrap" id="lpFrameWrap">
                <iframe id="lpPreviewFrame" src="<?= base_url('?lp_preview=1') ?>" title="Preview Landing Page"></iframe>
            </div>
        </div>
    </div>

    <!-- KANAN: TAB PENGATURAN LENGKAP -->
    <div class="lp-settings-pane">
        <div class="lp-settings-header">
            <div>
                <div class="font-weight-bold" style="font-size: 14px;"><i class="fas fa-sliders mr-1"></i> Pengaturan Landing Page</div>
                <small style="opacity: 0.85; font-size: 11px;">Perubahan langsung tampil di preview tengah</small>
            </div>
            <span class="badge badge-light text-dark" id="lpSaveStatus" style="font-size: 10.5px;">Tersimpan</span>
        </div>

        <div class="lp-settings-tabs" role="tablist">
            <button type="button" class="lp-tab-btn active" data-tab="tab-hero"><i class="fas fa-home mr-1"></i> Hero</button>
            <button type="button" class="lp-tab-btn" data-tab="tab-units"><i class="fas fa-sitemap mr-1"></i> Unit</button>
            <button type="button" class="lp-tab-btn" data-tab="tab-layanan"><i class="fas fa-grid-2 mr-1"></i> Layanan</button>
            <button type="button" class="lp-tab-btn" data-tab="tab-gallery"><i class="fas fa-images mr-1"></i> Galeri</button>
            <button type="button" class="lp-tab-btn" data-tab="tab-login"><i class="fas fa-image mr-1"></i> Logo &amp; Login</button>
            <button type="button" class="lp-tab-btn" data-tab="tab-sections"><i class="fas fa-layer-group mr-1"></i> Lainnya</button>
            <button type="button" class="lp-tab-btn" data-tab="tab-footer"><i class="fas fa-shoe-prints mr-1"></i> Footer</button>
        </div>

        <div class="lp-settings-body">
            <!-- TAB 1: TOPBAR & HERO -->
            <div class="lp-tab-panel active" id="tab-hero">
                <div class="lp-group-card">
                    <div class="lp-group-title">
                        <span>Topbar Info Atas</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input lp-toggle-input" id="chk_topbar" data-key="lp_topbar_visible" <?= ($lp['lp_topbar_visible'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="custom-control-label font-weight-normal text-xs" for="chk_topbar">Tampil</label>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Badge Kiri (IGD)</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_topbar_badge" value="<?= esc($lp['lp_topbar_badge']) ?>">
                    </div>
                    <div class="form-group mb-0">
                        <label class="text-xs font-weight-bold mb-1">Label Kanan (SATUSEHAT)</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_topbar_satusehat" value="<?= esc($lp['lp_topbar_satusehat']) ?>">
                    </div>
                </div>

                <div class="lp-group-card">
                    <div class="lp-group-title"><span>Hero Utama</span></div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Badge Hero</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_hero_badge" value="<?= esc($lp['lp_hero_badge']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Judul Utama (Baris 1)</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_hero_title_line1" value="<?= esc($lp['lp_hero_title_line1']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Judul Sorotan Warna (Baris 2)</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_hero_title_highlight" value="<?= esc($lp['lp_hero_title_highlight']) ?>">
                    </div>
                    <div class="form-group mb-0">
                        <label class="text-xs font-weight-bold mb-1">Subjudul / Deskripsi Singkat</label>
                        <textarea class="form-control form-control-sm lp-input" rows="3" data-key="lp_hero_subtitle"><?= esc($lp['lp_hero_subtitle']) ?></textarea>
                    </div>
                </div>

                <div class="lp-group-card mb-0">
                    <div class="lp-group-title"><span>3 Statistik Hero</span></div>
                    <div class="form-row mb-2">
                        <div class="col-5">
                            <label class="text-xs font-weight-bold mb-1">Angka 1</label>
                            <input type="text" class="form-control form-control-sm lp-input" data-key="lp_hero_stat1_val" value="<?= esc($lp['lp_hero_stat1_val']) ?>">
                        </div>
                        <div class="col-7">
                            <label class="text-xs font-weight-bold mb-1">Keterangan 1</label>
                            <input type="text" class="form-control form-control-sm lp-input" data-key="lp_hero_stat1_label" value="<?= esc($lp['lp_hero_stat1_label']) ?>">
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Keterangan Dokter (Statistik 2)</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_hero_stat2_label" value="<?= esc($lp['lp_hero_stat2_label']) ?>">
                    </div>
                    <div class="form-row">
                        <div class="col-5">
                            <label class="text-xs font-weight-bold mb-1">Angka 3</label>
                            <input type="text" class="form-control form-control-sm lp-input" data-key="lp_hero_stat3_val" value="<?= esc($lp['lp_hero_stat3_val']) ?>">
                        </div>
                        <div class="col-7">
                            <label class="text-xs font-weight-bold mb-1">Keterangan 3</label>
                            <input type="text" class="form-control form-control-sm lp-input" data-key="lp_hero_stat3_label" value="<?= esc($lp['lp_hero_stat3_label']) ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 1B: 3 UNIT BISNIS PT. ARM ERA KORPORAT -->
            <div class="lp-tab-panel" id="tab-units">
                <div class="lp-group-card">
                    <div class="lp-group-title">
                        <span>Ekosistem PT. ARM ERA KORPORAT</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input lp-toggle-input" id="chk_units" data-key="lp_units_visible" <?= ($lp['lp_units_visible'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="custom-control-label font-weight-normal text-xs" for="chk_units">Tampil</label>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Tag Perusahaan Induk</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_units_tag" value="<?= esc($lp['lp_units_tag']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Judul Bagian</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_units_title" value="<?= esc($lp['lp_units_title']) ?>">
                    </div>
                    <div class="form-group mb-0">
                        <label class="text-xs font-weight-bold mb-1">Deskripsi</label>
                        <textarea class="form-control form-control-sm lp-input" rows="2" data-key="lp_units_desc"><?= esc($lp['lp_units_desc']) ?></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="text-xs text-uppercase text-secondary">Daftar Unit Bisnis</strong>
                    <button type="button" class="btn btn-xs btn-success font-weight-bold" id="lpAddUnitBtn">
                        <i class="fas fa-plus mr-1"></i> Tambah Unit
                    </button>
                </div>
                <div id="lpUnitItemsContainer"></div>
            </div>

            <!-- TAB 2: LAYANAN MEDIS TERINTEGRASI MODERN -->
            <div class="lp-tab-panel" id="tab-layanan">
                <div class="lp-group-card">
                    <div class="lp-group-title">
                        <span>Header Layanan Medis</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input lp-toggle-input" id="chk_layanan" data-key="lp_layanan_visible" <?= ($lp['lp_layanan_visible'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="custom-control-label font-weight-normal text-xs" for="chk_layanan">Tampil</label>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Tag Bagian</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_layanan_tag" value="<?= esc($lp['lp_layanan_tag']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Judul Bagian</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_layanan_title" value="<?= esc($lp['lp_layanan_title']) ?>">
                    </div>
                    <div class="form-group mb-0">
                        <label class="text-xs font-weight-bold mb-1">Deskripsi Bagian</label>
                        <textarea class="form-control form-control-sm lp-input" rows="2" data-key="lp_layanan_desc"><?= esc($lp['lp_layanan_desc']) ?></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="text-xs text-uppercase text-secondary">Daftar Kartu Layanan</strong>
                    <button type="button" class="btn btn-xs btn-success font-weight-bold" id="lpAddServiceBtn">
                        <i class="fas fa-plus mr-1"></i> Tambah Layanan
                    </button>
                </div>
                <div id="lpServiceItemsContainer"></div>
            </div>

            <!-- TAB 2B: GALERI INDOOR & OUTDOOR -->
            <div class="lp-tab-panel" id="tab-gallery">
                <div class="lp-group-card">
                    <div class="lp-group-title">
                        <span>Galeri Indoor &amp; Outdoor</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input lp-toggle-input" id="chk_gallery" data-key="lp_gallery_visible" <?= ($lp['lp_gallery_visible'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="custom-control-label font-weight-normal text-xs" for="chk_gallery">Tampil</label>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Tag Bagian</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_gallery_tag" value="<?= esc($lp['lp_gallery_tag']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Judul Bagian</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_gallery_title" value="<?= esc($lp['lp_gallery_title']) ?>">
                    </div>
                    <div class="form-group mb-0">
                        <label class="text-xs font-weight-bold mb-1">Deskripsi Bagian</label>
                        <textarea class="form-control form-control-sm lp-input" rows="2" data-key="lp_gallery_desc"><?= esc($lp['lp_gallery_desc']) ?></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="text-xs text-uppercase text-secondary">Foto Fasilitas (Indoor / Outdoor)</strong>
                    <button type="button" class="btn btn-xs btn-success font-weight-bold" id="lpAddGalleryBtn">
                        <i class="fas fa-plus mr-1"></i> Tambah Foto
                    </button>
                </div>
                <div id="lpGalleryItemsContainer"></div>
            </div>

            <!-- TAB 2C: LOGO & HALAMAN LOGIN -->
            <div class="lp-tab-panel" id="tab-login">
                <div class="lp-group-card">
                    <div class="lp-group-title"><span>Logo Perusahaan / Klinik</span></div>
                    <?php $currentLogoUrl = clinic_logo(); ?>
                    <div class="p-3 mb-2 text-center bg-white border rounded" style="min-height: 76px; display: flex; align-items: center; justify-content: center;">
                        <img src="<?= esc($currentLogoUrl) ?>" alt="Preview Logo" id="studioLogoPreview" style="<?= $currentLogoUrl ? '' : 'display:none;' ?> max-height: 60px; width: auto; max-width: 100%; object-fit: contain;">
                        <span id="studioLogoEmpty" class="text-xs text-muted" style="<?= $currentLogoUrl ? 'display:none;' : '' ?>">Belum ada logo diunggah (menggunakan ikon default)</span>
                    </div>
                    <div class="d-flex align-items-center mb-2" style="gap: 6px;">
                        <label class="btn btn-xs btn-primary font-weight-bold mb-0 flex-grow-1" style="cursor:pointer;">
                            <i class="fas fa-upload mr-1"></i> Upload Logo Sendiri
                            <input type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="d-none" id="lpLogoUploadInput">
                        </label>
                        <button type="button" class="btn btn-xs btn-outline-danger font-weight-bold" id="lpRemoveLogoBtn" style="<?= $currentLogoUrl ? '' : 'display:none;' ?>">
                            <i class="fas fa-trash mr-1"></i> Hapus
                        </button>
                    </div>
                    <small class="text-muted d-block mb-2" style="font-size: 11px;">Mendukung logo kotak, memanjang (horizontal), maupun bundar — ukuran otomatis mengikuti rasio asli gambar.</small>

                    <div class="form-row mb-2">
                        <div class="col-6">
                            <label class="text-xs font-weight-bold mb-1">Tampilan di Navbar</label>
                            <select class="form-control form-control-sm lp-input" data-key="lp_logo_mode">
                                <option value="logo_and_text" <?= ($lp['lp_logo_mode'] ?? 'logo_and_text') === 'logo_and_text' ? 'selected' : '' ?>>Logo + Teks Nama</option>
                                <option value="logo_only" <?= ($lp['lp_logo_mode'] ?? '') === 'logo_only' ? 'selected' : '' ?>>Logo Saja (Memanjang)</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="text-xs font-weight-bold mb-1">Bentuk Bingkai</label>
                            <select class="form-control form-control-sm lp-input" data-key="lp_logo_shape">
                                <option value="auto" <?= ($lp['lp_logo_shape'] ?? 'auto') === 'auto' ? 'selected' : '' ?>>Asli / Tanpa Potong</option>
                                <option value="rounded" <?= ($lp['lp_logo_shape'] ?? '') === 'rounded' ? 'selected' : '' ?>>Kotak Membulat</option>
                                <option value="circle" <?= ($lp['lp_logo_shape'] ?? '') === 'circle' ? 'selected' : '' ?>>Bundar / Lingkaran</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label class="text-xs font-weight-bold mb-1">Tinggi Logo (px): <span id="lpLogoHeightVal"><?= esc($lp['lp_logo_height'] ?? '42') ?></span>px</label>
                        <input type="range" class="custom-range lp-input" min="24" max="90" step="2" data-key="lp_logo_height" value="<?= esc($lp['lp_logo_height'] ?? '42') ?>" oninput="document.getElementById('lpLogoHeightVal').textContent=this.value">
                    </div>
                </div>

                <div class="lp-group-card mb-0">
                    <div class="lp-group-title"><span>Teks Halaman Login</span></div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Badge Perusahaan (Kiri Atas)</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_login_corp_badge" value="<?= esc($lp['lp_login_corp_badge']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Judul Kiri Baris 1</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_login_heading_line1" value="<?= esc($lp['lp_login_heading_line1']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Judul Kiri Sorotan</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_login_heading_highlight" value="<?= esc($lp['lp_login_heading_highlight']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Deskripsi Panel Kiri</label>
                        <textarea class="form-control form-control-sm lp-input" rows="2" data-key="lp_login_subtext"><?= esc($lp['lp_login_subtext']) ?></textarea>
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Judul Form Login (Kanan)</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_login_form_title" value="<?= esc($lp['lp_login_form_title']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Subjudul Form Login</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_login_form_subtitle" value="<?= esc($lp['lp_login_form_subtitle']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Judul Keamanan Bawah</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_login_trust_title" value="<?= esc($lp['lp_login_trust_title']) ?>">
                    </div>
                    <div class="form-group mb-0">
                        <label class="text-xs font-weight-bold mb-1">Keterangan Keamanan Bawah</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_login_trust_desc" value="<?= esc($lp['lp_login_trust_desc']) ?>">
                    </div>
                </div>
            </div>

            <!-- TAB 3: DOKTER, ARTIKEL, ALUR & TARIF -->
            <div class="lp-tab-panel" id="tab-sections">
                <!-- Dokter -->
                <div class="lp-group-card">
                    <div class="lp-group-title">
                        <span>Jadwal Praktek Dokter</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input lp-toggle-input" id="chk_dokter" data-key="lp_dokter_visible" <?= ($lp['lp_dokter_visible'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="custom-control-label font-weight-normal text-xs" for="chk_dokter">Tampil</label>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Tag</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_dokter_tag" value="<?= esc($lp['lp_dokter_tag']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Judul</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_dokter_title" value="<?= esc($lp['lp_dokter_title']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Deskripsi</label>
                        <textarea class="form-control form-control-sm lp-input" rows="2" data-key="lp_dokter_desc"><?= esc($lp['lp_dokter_desc']) ?></textarea>
                    </div>
                    <a href="<?= base_url('system/master-klinik') ?>" class="btn btn-xs btn-outline-primary"><i class="fas fa-user-doctor mr-1"></i> Kelola Data &amp; Jadwal Dokter</a>
                </div>

                <!-- Artikel -->
                <div class="lp-group-card">
                    <div class="lp-group-title">
                        <span>Artikel &amp; Edukasi</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input lp-toggle-input" id="chk_artikel" data-key="lp_artikel_visible" <?= ($lp['lp_artikel_visible'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="custom-control-label font-weight-normal text-xs" for="chk_artikel">Tampil</label>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Tag</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_artikel_tag" value="<?= esc($lp['lp_artikel_tag']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Judul</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_artikel_title" value="<?= esc($lp['lp_artikel_title']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Deskripsi</label>
                        <textarea class="form-control form-control-sm lp-input" rows="2" data-key="lp_artikel_desc"><?= esc($lp['lp_artikel_desc']) ?></textarea>
                    </div>
                    <a href="<?= base_url('system/articles') ?>" class="btn btn-xs btn-outline-primary"><i class="fas fa-newspaper mr-1"></i> Kelola Artikel &amp; Berita</a>
                </div>

                <!-- Alur 4 Langkah -->
                <div class="lp-group-card">
                    <div class="lp-group-title">
                        <span>Alur Pendaftaran (4 Langkah)</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input lp-toggle-input" id="chk_alur" data-key="lp_alur_visible" <?= ($lp['lp_alur_visible'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="custom-control-label font-weight-normal text-xs" for="chk_alur">Tampil</label>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Tag</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_alur_tag" value="<?= esc($lp['lp_alur_tag']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Judul</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_alur_title" value="<?= esc($lp['lp_alur_title']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Deskripsi</label>
                        <textarea class="form-control form-control-sm lp-input" rows="2" data-key="lp_alur_desc"><?= esc($lp['lp_alur_desc']) ?></textarea>
                    </div>
                    <div id="lpAlurItemsContainer"></div>
                </div>

                <!-- Tarif -->
                <div class="lp-group-card mb-0">
                    <div class="lp-group-title">
                        <span>Katalog Tarif Layanan</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input lp-toggle-input" id="chk_tarif" data-key="lp_tarif_visible" <?= ($lp['lp_tarif_visible'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="custom-control-label font-weight-normal text-xs" for="chk_tarif">Tampil</label>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Tag</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_tarif_tag" value="<?= esc($lp['lp_tarif_tag']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Judul</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_tarif_title" value="<?= esc($lp['lp_tarif_title']) ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Deskripsi</label>
                        <textarea class="form-control form-control-sm lp-input" rows="2" data-key="lp_tarif_desc"><?= esc($lp['lp_tarif_desc']) ?></textarea>
                    </div>
                    <a href="<?= base_url('system/master-klinik') ?>" class="btn btn-xs btn-outline-primary"><i class="fas fa-tags mr-1"></i> Kelola Tarif Tindakan</a>
                </div>
            </div>

            <!-- TAB 4: FOOTER & WHATSAPP -->
            <div class="lp-tab-panel" id="tab-footer">
                <div class="lp-group-card">
                    <div class="lp-group-title"><span>Footer &amp; Identitas</span></div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Deskripsi Singkat Klinik (Footer)</label>
                        <textarea class="form-control form-control-sm lp-input" rows="3" data-key="lp_footer_desc"><?= esc($lp['lp_footer_desc']) ?></textarea>
                    </div>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1">Badge SATUSEHAT Footer</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_footer_satusehat" value="<?= esc($lp['lp_footer_satusehat']) ?>">
                    </div>
                    <div class="form-group mb-0">
                        <label class="text-xs font-weight-bold mb-1">Teks Copyright (sebelum nama klinik)</label>
                        <input type="text" class="form-control form-control-sm lp-input" data-key="lp_footer_copyright" value="<?= esc($lp['lp_footer_copyright']) ?>">
                    </div>
                </div>

                <div class="lp-group-card">
                    <div class="lp-group-title"><span>Tombol WhatsApp Melayang</span></div>
                    <div class="form-group mb-0">
                        <label class="text-xs font-weight-bold mb-1">Pesan Sapaan Otomatis WhatsApp</label>
                        <textarea class="form-control form-control-sm lp-input" rows="3" data-key="lp_wa_greeting"><?= esc($lp['lp_wa_greeting']) ?></textarea>
                    </div>
                </div>

                <div class="alert alert-light border text-xs mb-0">
                    <strong><i class="fas fa-info-circle text-info mr-1"></i> Nama, Alamat, Telepon, Logo &amp; Jam Buka</strong><br>
                    Diambil otomatis dari <a href="<?= base_url('system/settings') ?>" class="font-weight-bold">Pengaturan Dasar Klinik</a> agar sinkron dengan seluruh modul.
                </div>
            </div>
        </div>

        <div class="lp-settings-footer">
            <button type="button" class="btn btn-sm btn-outline-danger font-weight-bold" id="lpResetBtn">
                <i class="fas fa-undo mr-1"></i> Reset
            </button>
            <button type="button" class="btn btn-sm btn-success font-weight-bold flex-grow-1" id="lpSaveBtn">
                <i class="fas fa-save mr-1"></i> Simpan &amp; Terbitkan
            </button>
        </div>
    </div>
</div>

<script>
(function() {
    const initialState = <?= json_encode($lp, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const defaultState = <?= json_encode($lpDefaults, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    let lpState = JSON.parse(JSON.stringify(initialState));
    lpState.__clinic_logo_url = <?= json_encode((string) clinic_logo()) ?>;
    let previewTheme = 'light';
    let currentPreviewPage = 'landing';

    const frame = document.getElementById('lpPreviewFrame');
    const frameWrap = document.getElementById('lpFrameWrap');
    const saveStatus = document.getElementById('lpSaveStatus');

    const iconPresets = [
        { label: 'Stetoskop (Poliklinik)', val: 'fas fa-stethoscope' },
        { label: 'Obat / Pil (Farmasi)', val: 'fas fa-pills' },
        { label: 'Mikroskop (Laboratorium)', val: 'fas fa-microscope' },
        { label: 'Rawat Inap / Bed', val: 'fas fa-bed-pulse' },
        { label: 'Gizi / Resto', val: 'fas fa-utensils' },
        { label: 'Ambulans / IGD', val: 'fas fa-truck-medical' },
        { label: 'Jantung / Kardiologi', val: 'fas fa-heart-pulse' },
        { label: 'Gigi / Dental', val: 'fas fa-tooth' },
        { label: 'Anak / Pediatri', val: 'fas fa-baby' },
        { label: 'Suntik / Vaksin', val: 'fas fa-syringe' },
        { label: 'Rumah Sakit / Klinik', val: 'fas fa-hospital' },
        { label: 'Perisai / Medis', val: 'fas fa-shield-halved' }
    ];

    function markDirty(dirty) {
        if (!saveStatus) return;
        if (dirty) {
            saveStatus.textContent = 'Belum Disimpan';
            saveStatus.className = 'badge badge-warning text-dark';
        } else {
            saveStatus.textContent = 'Tersimpan';
            saveStatus.className = 'badge badge-light text-dark';
        }
    }

    function pushPreview() {
        if (frame && frame.contentWindow) {
            frame.contentWindow.postMessage({ type: 'lp_update', payload: lpState }, window.location.origin);
        }
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderUnitItemsEditor() {
        const container = document.getElementById('lpUnitItemsContainer');
        if (!container) return;
        const units = Array.isArray(lpState.lp_units_items) ? lpState.lp_units_items : [];

        container.innerHTML = units.map(function(u, idx) {
            const opts = iconPresets.map(function(p) {
                return '<option value="' + p.val + '"' + (p.val === u.icon ? ' selected' : '') + '>' + p.label + '</option>';
            }).join('');

            return `
                <div class="lp-service-item-box" data-idx="${idx}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="font-weight-bold text-xs text-teal">Unit #${idx + 1}: ${escapeHtml(u.name || '')}</span>
                        <div class="d-flex align-items-center" style="gap: 4px;">
                            <button type="button" class="btn btn-xs ${u.active !== false ? 'btn-success' : 'btn-secondary'} lp-unit-toggle" data-idx="${idx}" title="Aktif / Sembunyikan">
                                <i class="fas ${u.active !== false ? 'fa-eye' : 'fa-eye-slash'}"></i>
                            </button>
                            <button type="button" class="btn btn-xs btn-outline-danger lp-unit-del" data-idx="${idx}" title="Hapus"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="form-row mb-2">
                        <div class="col-7">
                            <input type="text" class="form-control form-control-sm lp-unit-field" data-idx="${idx}" data-field="name" placeholder="Nama Unit" value="${escapeHtml(u.name)}">
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control form-control-sm lp-unit-field" data-idx="${idx}" data-field="badge" placeholder="Badge" value="${escapeHtml(u.badge)}">
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <input type="text" class="form-control form-control-sm lp-unit-field" data-idx="${idx}" data-field="subtitle" placeholder="Subjudul Unit" value="${escapeHtml(u.subtitle)}">
                    </div>
                    <div class="form-group mb-2">
                        <textarea class="form-control form-control-sm lp-unit-field" rows="2" data-idx="${idx}" data-field="desc" placeholder="Deskripsi Unit">${escapeHtml(u.desc)}</textarea>
                    </div>
                    <div class="form-group mb-2">
                        <input type="text" class="form-control form-control-sm lp-unit-field" data-idx="${idx}" data-field="highlights" placeholder="Poin keunggulan pisahkan dengan |" value="${escapeHtml(u.highlights)}">
                    </div>
                    <div class="form-row mb-2">
                        <div class="col-6">
                            <input type="text" class="form-control form-control-sm lp-unit-field" data-idx="${idx}" data-field="cta_text" placeholder="Teks Tombol" value="${escapeHtml(u.cta_text)}">
                        </div>
                        <div class="col-6">
                            <input type="text" class="form-control form-control-sm lp-unit-field" data-idx="${idx}" data-field="cta_link" placeholder="Link (#layanan / URL)" value="${escapeHtml(u.cta_link)}">
                        </div>
                    </div>
                    <div class="form-row align-items-center">
                        <div class="col-8">
                            <select class="form-control form-control-sm lp-unit-field" data-idx="${idx}" data-field="icon">${opts}</select>
                        </div>
                        <div class="col-4">
                            <input type="color" class="form-control form-control-sm p-1 lp-unit-field" data-idx="${idx}" data-field="accent" value="${escapeHtml(u.accent || '#0B6F68')}" title="Warna Aksen Unit">
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function renderGalleryItemsEditor() {
        const container = document.getElementById('lpGalleryItemsContainer');
        if (!container) return;
        const items = Array.isArray(lpState.lp_gallery_items) ? lpState.lp_gallery_items : [];

        container.innerHTML = items.map(function(g, idx) {
            const cat = g.category === 'outdoor' ? 'outdoor' : 'indoor';
            const hasImg = String(g.image_url || '').trim() !== '';
            return `
                <div class="lp-service-item-box" data-idx="${idx}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="font-weight-bold text-xs text-teal">Galeri #${idx + 1} (${cat.toUpperCase()})</span>
                        <div class="d-flex align-items-center" style="gap: 4px;">
                            <button type="button" class="btn btn-xs btn-outline-secondary lp-gal-up" data-idx="${idx}" title="Naik"><i class="fas fa-arrow-up"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-secondary lp-gal-down" data-idx="${idx}" title="Turun"><i class="fas fa-arrow-down"></i></button>
                            <button type="button" class="btn btn-xs ${g.active !== false ? 'btn-success' : 'btn-secondary'} lp-gal-toggle" data-idx="${idx}" title="Tampil / Sembunyikan">
                                <i class="fas ${g.active !== false ? 'fa-eye' : 'fa-eye-slash'}"></i>
                            </button>
                            <button type="button" class="btn btn-xs btn-outline-danger lp-gal-del" data-idx="${idx}" title="Hapus"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="form-row mb-2">
                        <div class="col-8">
                            <input type="text" class="form-control form-control-sm lp-gal-field" data-idx="${idx}" data-field="title" placeholder="Judul Foto" value="${escapeHtml(g.title)}">
                        </div>
                        <div class="col-4">
                            <select class="form-control form-control-sm lp-gal-field" data-idx="${idx}" data-field="category">
                                <option value="indoor"${cat === 'indoor' ? ' selected' : ''}>Indoor</option>
                                <option value="outdoor"${cat === 'outdoor' ? ' selected' : ''}>Outdoor</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <textarea class="form-control form-control-sm lp-gal-field" rows="2" data-idx="${idx}" data-field="caption" placeholder="Keterangan area">${escapeHtml(g.caption)}</textarea>
                    </div>
                    <div class="d-flex align-items-center" style="gap: 6px;">
                        <input type="text" class="form-control form-control-sm lp-gal-field" data-idx="${idx}" data-field="image_url" placeholder="URL / path foto (atau upload)" value="${escapeHtml(g.image_url)}">
                        <label class="btn btn-xs btn-outline-primary mb-0 text-nowrap" style="cursor:pointer;" title="Upload Foto">
                            <i class="fas fa-upload mr-1"></i> ${hasImg ? 'Ganti' : 'Upload'}
                            <input type="file" accept="image/*" class="d-none lp-gal-upload" data-idx="${idx}">
                        </label>
                    </div>
                </div>
            `;
        }).join('');
    }

    function renderServiceItemsEditor() {
        const container = document.getElementById('lpServiceItemsContainer');
        if (!container) return;
        const items = Array.isArray(lpState.lp_layanan_items) ? lpState.lp_layanan_items : [];

        container.innerHTML = items.map(function(item, idx) {
            const opts = iconPresets.map(function(p) {
                return '<option value="' + p.val + '"' + (p.val === item.icon ? ' selected' : '') + '>' + p.label + '</option>';
            }).join('');

            return `
                <div class="lp-service-item-box" data-idx="${idx}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="font-weight-bold text-xs text-teal">Layanan #${idx + 1}</span>
                        <div class="d-flex align-items-center" style="gap: 4px;">
                            <button type="button" class="btn btn-xs btn-outline-secondary lp-srv-up" data-idx="${idx}" title="Naik"><i class="fas fa-arrow-up"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-secondary lp-srv-down" data-idx="${idx}" title="Turun"><i class="fas fa-arrow-down"></i></button>
                            <button type="button" class="btn btn-xs ${item.active !== false ? 'btn-success' : 'btn-secondary'} lp-srv-toggle" data-idx="${idx}" title="Aktif / Sembunyikan">
                                <i class="fas ${item.active !== false ? 'fa-eye' : 'fa-eye-slash'}"></i>
                            </button>
                            <button type="button" class="btn btn-xs btn-outline-danger lp-srv-del" data-idx="${idx}" title="Hapus"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <input type="text" class="form-control form-control-sm lp-srv-field" data-idx="${idx}" data-field="title" placeholder="Judul Layanan" value="${escapeHtml(item.title)}">
                    </div>
                    <div class="form-group mb-2">
                        <textarea class="form-control form-control-sm lp-srv-field" rows="2" data-idx="${idx}" data-field="desc" placeholder="Deskripsi singkat">${escapeHtml(item.desc)}</textarea>
                    </div>
                    <div class="form-row align-items-center">
                        <div class="col-6">
                            <select class="form-control form-control-sm lp-srv-field" data-idx="${idx}" data-field="icon">${opts}</select>
                        </div>
                        <div class="col-3">
                            <input type="color" class="form-control form-control-sm p-1 lp-srv-field" data-idx="${idx}" data-field="bg_color" value="${escapeHtml(item.bg_color || '#ccfbf1')}" title="Warna Latar Ikon">
                        </div>
                        <div class="col-3">
                            <input type="color" class="form-control form-control-sm p-1 lp-srv-field" data-idx="${idx}" data-field="text_color" value="${escapeHtml(item.text_color || '#0f766e')}" title="Warna Ikon">
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function renderAlurItemsEditor() {
        const container = document.getElementById('lpAlurItemsContainer');
        if (!container) return;
        const steps = Array.isArray(lpState.lp_alur_items) ? lpState.lp_alur_items : [];

        container.innerHTML = steps.map(function(step, idx) {
            return `
                <div class="lp-service-item-box">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="font-weight-bold text-xs text-teal">Langkah ${escapeHtml(step.num || ('0' + (idx + 1)))}</span>
                    </div>
                    <div class="form-group mb-1">
                        <input type="text" class="form-control form-control-sm lp-alur-field" data-idx="${idx}" data-field="title" value="${escapeHtml(step.title)}">
                    </div>
                    <div class="form-group mb-0">
                        <textarea class="form-control form-control-sm lp-alur-field" rows="2" data-idx="${idx}" data-field="desc">${escapeHtml(step.desc)}</textarea>
                    </div>
                </div>
            `;
        }).join('');
    }

    function syncFormFromState() {
        document.querySelectorAll('.lp-input').forEach(function(el) {
            const key = el.getAttribute('data-key');
            if (Object.prototype.hasOwnProperty.call(lpState, key)) {
                el.value = lpState[key] ?? '';
            }
        });
        document.querySelectorAll('.lp-toggle-input').forEach(function(el) {
            const key = el.getAttribute('data-key');
            if (Object.prototype.hasOwnProperty.call(lpState, key)) {
                el.checked = String(lpState[key]) === '1';
            }
        });
        renderUnitItemsEditor();
        renderServiceItemsEditor();
        renderGalleryItemsEditor();
        renderAlurItemsEditor();
    }

    function switchPreviewPage(page) {
        if (!frame || currentPreviewPage === page) return;
        currentPreviewPage = page;
        document.querySelectorAll('.lp-page-btn').forEach(b => {
            b.classList.toggle('active', b.getAttribute('data-page') === page);
        });
        frame.src = page === 'login' ? '<?= base_url('login?lp_preview=1') ?>' : '<?= base_url('?lp_preview=1') ?>';
    }

    document.querySelectorAll('.lp-page-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            switchPreviewPage(btn.getAttribute('data-page'));
        });
    });

    // Tab switching
    document.querySelectorAll('.lp-tab-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.lp-tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.lp-tab-panel').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            const tabId = btn.getAttribute('data-tab');
            const target = document.getElementById(tabId);
            if (target) target.classList.add('active');
            if (tabId === 'tab-login') {
                switchPreviewPage('login');
            }
        });
    });

    // Upload & Hapus Logo Resmi
    document.getElementById('lpLogoUploadInput')?.addEventListener('change', async function() {
        const file = this.files && this.files[0];
        if (!file) return;
        const formData = new FormData();
        formData.append('logo', file);
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const headers = { 'X-Requested-With': 'XMLHttpRequest' };
        if (csrfMeta) headers['X-CSRF-TOKEN'] = csrfMeta.getAttribute('content');

        try {
            const res = await fetch('<?= base_url('system/landing-page/upload-logo') ?>', {
                method: 'POST',
                headers: headers,
                body: formData
            });
            const data = await res.json();
            if (data.csrf_hash && csrfMeta) csrfMeta.setAttribute('content', data.csrf_hash);
            if (res.ok && data.status === 'success') {
                lpState.__clinic_logo_url = data.full_url;
                const prev = document.getElementById('studioLogoPreview');
                const emp = document.getElementById('studioLogoEmpty');
                const rem = document.getElementById('lpRemoveLogoBtn');
                if (prev) { prev.src = data.full_url; prev.style.display = 'block'; }
                if (emp) emp.style.display = 'none';
                if (rem) rem.style.display = '';
                pushPreview();
            } else {
                alert(data.message || 'Gagal mengunggah logo.');
            }
        } catch (err) {
            alert('Terjadi kesalahan saat mengunggah logo.');
        }
        this.value = '';
    });

    document.getElementById('lpRemoveLogoBtn')?.addEventListener('click', async function() {
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const headers = { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
        if (csrfMeta) headers['X-CSRF-TOKEN'] = csrfMeta.getAttribute('content');
        try {
            const res = await fetch('<?= base_url('system/landing-page/remove-logo') ?>', {
                method: 'POST',
                headers: headers,
                body: JSON.stringify({})
            });
            const data = await res.json();
            if (data.csrf_hash && csrfMeta) csrfMeta.setAttribute('content', data.csrf_hash);
            lpState.__clinic_logo_url = '';
            const prev = document.getElementById('studioLogoPreview');
            const emp = document.getElementById('studioLogoEmpty');
            if (prev) { prev.src = ''; prev.style.display = 'none'; }
            if (emp) emp.style.display = '';
            this.style.display = 'none';
            pushPreview();
        } catch (err) {
            alert('Gagal menghapus logo.');
        }
    });

    // Viewport switching
    document.querySelectorAll('.lp-vp-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.lp-vp-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const vp = btn.getAttribute('data-vp');
            frameWrap.classList.remove('tablet', 'mobile');
            if (vp === 'tablet' || vp === 'mobile') {
                frameWrap.classList.add(vp);
            }
        });
    });

    // Quick section jump
    document.querySelectorAll('.lp-jump-pill').forEach(function(pill) {
        pill.addEventListener('click', function() {
            if (frame && frame.contentWindow) {
                frame.contentWindow.postMessage({ type: 'lp_scroll', target: pill.getAttribute('data-jump') }, window.location.origin);
            }
        });
    });

    // Preview Light/Dark toggle
    document.getElementById('lpTogglePreviewTheme')?.addEventListener('click', function() {
        previewTheme = previewTheme === 'light' ? 'dark' : 'light';
        const span = this.querySelector('span');
        const icon = this.querySelector('i');
        if (previewTheme === 'dark') {
            if (span) span.textContent = 'Light';
            if (icon) icon.className = 'fas fa-sun mr-1';
        } else {
            if (span) span.textContent = 'Dark';
            if (icon) icon.className = 'fas fa-moon mr-1';
        }
        if (frame && frame.contentWindow) {
            frame.contentWindow.postMessage({ type: 'lp_theme', theme: previewTheme }, window.location.origin);
        }
    });

    // Reload iframe
    document.getElementById('lpReloadFrame')?.addEventListener('click', function() {
        if (frame) {
            frame.contentWindow.location.reload();
        }
    });

    // Push current edits when iframe finishes loading
    frame?.addEventListener('load', function() {
        pushPreview();
    });

    // Bind scalar inputs (input & select/range change)
    document.querySelectorAll('.lp-input').forEach(function(el) {
        const handler = function() {
            const key = el.getAttribute('data-key');
            lpState[key] = el.value;
            markDirty(true);
            pushPreview();
        };
        el.addEventListener('input', handler);
        el.addEventListener('change', handler);
    });

    // Bind section visibility switches
    document.querySelectorAll('.lp-toggle-input').forEach(function(el) {
        el.addEventListener('change', function() {
            const key = el.getAttribute('data-key');
            lpState[key] = el.checked ? '1' : '0';
            markDirty(true);
            pushPreview();
        });
    });

    // Bind dynamic unit business events
    const unitContainer = document.getElementById('lpUnitItemsContainer');
    unitContainer?.addEventListener('input', function(e) {
        const target = e.target;
        if (!target.classList.contains('lp-unit-field')) return;
        const idx = parseInt(target.getAttribute('data-idx'), 10);
        const field = target.getAttribute('data-field');
        if (lpState.lp_units_items[idx]) {
            lpState.lp_units_items[idx][field] = target.value;
            markDirty(true);
            pushPreview();
        }
    });
    unitContainer?.addEventListener('change', function(e) {
        const target = e.target;
        if (!target.classList.contains('lp-unit-field')) return;
        const idx = parseInt(target.getAttribute('data-idx'), 10);
        const field = target.getAttribute('data-field');
        if (lpState.lp_units_items[idx]) {
            lpState.lp_units_items[idx][field] = target.value;
            markDirty(true);
            pushPreview();
        }
    });
    unitContainer?.addEventListener('click', function(e) {
        const btn = e.target.closest('button');
        if (!btn) return;
        const idx = parseInt(btn.getAttribute('data-idx'), 10);
        const items = lpState.lp_units_items;
        if (!Array.isArray(items) || !items[idx]) return;
        if (btn.classList.contains('lp-unit-toggle')) {
            items[idx].active = items[idx].active === false;
        } else if (btn.classList.contains('lp-unit-del')) {
            items.splice(idx, 1);
        } else {
            return;
        }
        renderUnitItemsEditor();
        markDirty(true);
        pushPreview();
    });
    document.getElementById('lpAddUnitBtn')?.addEventListener('click', function() {
        if (!Array.isArray(lpState.lp_units_items)) lpState.lp_units_items = [];
        lpState.lp_units_items.push({
            name: 'UNIT BARU',
            subtitle: 'Subjudul Unit Bisnis',
            desc: 'Deskripsi unit bisnis terintegrasi di bawah PT. ARM ERA KORPORAT.',
            highlights: 'Keunggulan 1|Keunggulan 2|Keunggulan 3',
            badge: 'Unit Bisnis',
            icon: 'fas fa-building',
            accent: '#0B6F68',
            cta_text: 'Pelajari Lebih Lanjut',
            cta_link: '#layanan',
            active: true
        });
        renderUnitItemsEditor();
        markDirty(true);
        pushPreview();
    });

    // Bind dynamic gallery events & photo upload
    const galContainer = document.getElementById('lpGalleryItemsContainer');
    galContainer?.addEventListener('input', function(e) {
        const target = e.target;
        if (!target.classList.contains('lp-gal-field')) return;
        const idx = parseInt(target.getAttribute('data-idx'), 10);
        const field = target.getAttribute('data-field');
        if (lpState.lp_gallery_items[idx]) {
            lpState.lp_gallery_items[idx][field] = target.value;
            markDirty(true);
            pushPreview();
        }
    });
    galContainer?.addEventListener('change', async function(e) {
        const target = e.target;
        if (target.classList.contains('lp-gal-field')) {
            const idx = parseInt(target.getAttribute('data-idx'), 10);
            const field = target.getAttribute('data-field');
            if (lpState.lp_gallery_items[idx]) {
                lpState.lp_gallery_items[idx][field] = target.value;
                markDirty(true);
                pushPreview();
            }
            return;
        }
        if (target.classList.contains('lp-gal-upload') && target.files && target.files[0]) {
            const idx = parseInt(target.getAttribute('data-idx'), 10);
            const formData = new FormData();
            formData.append('image', target.files[0]);

            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const headers = { 'X-Requested-With': 'XMLHttpRequest' };
            if (csrfMeta) headers['X-CSRF-TOKEN'] = csrfMeta.getAttribute('content');

            try {
                const res = await fetch('<?= base_url('system/landing-page/upload-gallery') ?>', {
                    method: 'POST',
                    headers: headers,
                    body: formData
                });
                const data = await res.json();
                if (data.csrf_hash && csrfMeta) csrfMeta.setAttribute('content', data.csrf_hash);
                if (res.ok && data.status === 'success') {
                    lpState.lp_gallery_items[idx].image_url = data.image_url;
                    renderGalleryItemsEditor();
                    markDirty(true);
                    pushPreview();
                } else {
                    alert(data.message || 'Gagal mengunggah gambar.');
                }
            } catch (err) {
                alert('Terjadi kesalahan saat mengunggah gambar.');
            }
        }
    });
    galContainer?.addEventListener('click', function(e) {
        const btn = e.target.closest('button');
        if (!btn) return;
        const idx = parseInt(btn.getAttribute('data-idx'), 10);
        const items = lpState.lp_gallery_items;
        if (!Array.isArray(items) || !items[idx]) return;
        if (btn.classList.contains('lp-gal-up') && idx > 0) {
            [items[idx - 1], items[idx]] = [items[idx], items[idx - 1]];
        } else if (btn.classList.contains('lp-gal-down') && idx < items.length - 1) {
            [items[idx], items[idx + 1]] = [items[idx + 1], items[idx]];
        } else if (btn.classList.contains('lp-gal-toggle')) {
            items[idx].active = items[idx].active === false;
        } else if (btn.classList.contains('lp-gal-del')) {
            items.splice(idx, 1);
        } else {
            return;
        }
        renderGalleryItemsEditor();
        markDirty(true);
        pushPreview();
    });
    document.getElementById('lpAddGalleryBtn')?.addEventListener('click', function() {
        if (!Array.isArray(lpState.lp_gallery_items)) lpState.lp_gallery_items = [];
        lpState.lp_gallery_items.push({
            title: 'Area Fasilitas Baru',
            category: 'indoor',
            caption: 'Deskripsi singkat area indoor atau outdoor.',
            image_url: '',
            active: true
        });
        renderGalleryItemsEditor();
        markDirty(true);
        pushPreview();
    });

    // Bind dynamic service card events
    const srvContainer = document.getElementById('lpServiceItemsContainer');
    srvContainer?.addEventListener('input', function(e) {
        const target = e.target;
        if (!target.classList.contains('lp-srv-field')) return;
        const idx = parseInt(target.getAttribute('data-idx'), 10);
        const field = target.getAttribute('data-field');
        if (lpState.lp_layanan_items[idx]) {
            lpState.lp_layanan_items[idx][field] = target.value;
            markDirty(true);
            pushPreview();
        }
    });
    srvContainer?.addEventListener('change', function(e) {
        const target = e.target;
        if (!target.classList.contains('lp-srv-field')) return;
        const idx = parseInt(target.getAttribute('data-idx'), 10);
        const field = target.getAttribute('data-field');
        if (lpState.lp_layanan_items[idx]) {
            lpState.lp_layanan_items[idx][field] = target.value;
            markDirty(true);
            pushPreview();
        }
    });
    srvContainer?.addEventListener('click', function(e) {
        const btn = e.target.closest('button');
        if (!btn) return;
        const idx = parseInt(btn.getAttribute('data-idx'), 10);
        const items = lpState.lp_layanan_items;
        if (!Array.isArray(items) || !items[idx]) return;

        if (btn.classList.contains('lp-srv-up') && idx > 0) {
            [items[idx - 1], items[idx]] = [items[idx], items[idx - 1]];
        } else if (btn.classList.contains('lp-srv-down') && idx < items.length - 1) {
            [items[idx], items[idx + 1]] = [items[idx + 1], items[idx]];
        } else if (btn.classList.contains('lp-srv-toggle')) {
            items[idx].active = items[idx].active === false;
        } else if (btn.classList.contains('lp-srv-del')) {
            items.splice(idx, 1);
        } else {
            return;
        }

        renderServiceItemsEditor();
        markDirty(true);
        pushPreview();
    });

    // Add new service card
    document.getElementById('lpAddServiceBtn')?.addEventListener('click', function() {
        if (!Array.isArray(lpState.lp_layanan_items)) lpState.lp_layanan_items = [];
        lpState.lp_layanan_items.push({
            title: 'Layanan Baru',
            desc: 'Deskripsi layanan medis terbaru di Gitria Klinik.',
            icon: 'fas fa-heart-pulse',
            bg_color: '#ccfbf1',
            text_color: '#0f766e',
            active: true
        });
        renderServiceItemsEditor();
        markDirty(true);
        pushPreview();
    });

    // Bind Alur 4 Langkah inputs
    document.getElementById('lpAlurItemsContainer')?.addEventListener('input', function(e) {
        const target = e.target;
        if (!target.classList.contains('lp-alur-field')) return;
        const idx = parseInt(target.getAttribute('data-idx'), 10);
        const field = target.getAttribute('data-field');
        if (lpState.lp_alur_items[idx]) {
            lpState.lp_alur_items[idx][field] = target.value;
            markDirty(true);
            pushPreview();
        }
    });

    // Save button
    document.getElementById('lpSaveBtn')?.addEventListener('click', async function() {
        const btn = this;
        const origHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...';

        try {
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const headers = { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
            if (csrfMeta) headers['X-CSRF-TOKEN'] = csrfMeta.getAttribute('content');

            const res = await fetch('<?= base_url('system/landing-page/save') ?>', {
                method: 'POST',
                headers: headers,
                body: JSON.stringify(lpState)
            });
            const data = await res.json();

            if (data.csrf_hash && csrfMeta) {
                csrfMeta.setAttribute('content', data.csrf_hash);
            }

            if (res.ok && data.status === 'success') {
                markDirty(false);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'success', title: 'Berhasil Diterbitkan', text: data.message, timer: 2000, showConfirmButton: false });
                } else {
                    alert(data.message);
                }
            } else {
                throw new Error(data.message || 'Gagal menyimpan pengaturan.');
            }
        } catch (err) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'error', title: 'Gagal', text: err.message });
            } else {
                alert(err.message);
            }
        } finally {
            btn.disabled = false;
            btn.innerHTML = origHtml;
        }
    });

    // Reset button
    document.getElementById('lpResetBtn')?.addEventListener('click', async function() {
        const proceed = typeof Swal !== 'undefined'
            ? (await Swal.fire({
                icon: 'warning',
                title: 'Reset Pengaturan?',
                text: 'Semua teks dan daftar layanan akan dikembalikan ke bawaan awal.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Reset',
                cancelButtonText: 'Batal'
            })).isConfirmed
            : confirm('Reset semua pengaturan Landing Page ke default?');

        if (!proceed) return;

        try {
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const headers = { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
            if (csrfMeta) headers['X-CSRF-TOKEN'] = csrfMeta.getAttribute('content');

            const res = await fetch('<?= base_url('system/landing-page/reset') ?>', {
                method: 'POST',
                headers: headers,
                body: JSON.stringify({})
            });
            const data = await res.json();
            if (data.csrf_hash && csrfMeta) {
                csrfMeta.setAttribute('content', data.csrf_hash);
            }
            lpState = JSON.parse(JSON.stringify(data.config || defaultState));
            syncFormFromState();
            pushPreview();
            markDirty(false);
        } catch (err) {
            alert('Gagal mereset pengaturan.');
        }
    });

    // Initialize dynamic lists
    syncFormFromState();
})();
</script>
<?= $this->endSection() ?>
