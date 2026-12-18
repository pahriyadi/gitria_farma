<?php
/**
 * Reusable Left Slide-Over Drawer for Module Settings (Bee Honey Frosted Glass & Dark Glass)
 * Expected variables:
 *   $drawerId        (string)
 *   $drawerTitle     (string)
 *   $drawerSubtitle  (string)
 *   $triggerSelector (string)
 *   $quickLinks      (array of ['label' => '', 'url' => '', 'icon' => ''])
 *   $fields          (array of ['key' => '', 'label' => '', 'type' => 'number|text|select|textarea|date', 'default' => '', 'suffix' => '', 'help' => '', 'options' => [...]])
 */
$drawerId        = $drawerId ?? 'moduleSettingsDrawer';
$backdropId      = $drawerId . 'Backdrop';
$formId          = $drawerId . 'Form';
$closeBtnId      = $drawerId . 'Close';
$cancelBtnId     = $drawerId . 'Cancel';
$saveBtnId       = $drawerId . 'Save';
$triggerSelector = $triggerSelector ?? '#btnOpenModuleDrawer';
$quickLinks      = $quickLinks ?? [];
$fields          = $fields ?? [];
?>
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
        left: -460px;
        width: 440px;
        max-width: 92vw;
        height: 100vh;
        z-index: 1060;
        display: flex;
        flex-direction: column;
        transition: left 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 8px 0 32px rgba(15, 23, 42, 0.16);
    }
    .module-left-drawer.open { left: 0; }
    body:not(.dark-mode) .module-left-drawer {
        background: linear-gradient(160deg, rgba(255, 254, 251, 0.90), rgba(254, 243, 199, 0.76));
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-right: 1.5px solid rgba(212, 168, 67, 0.38);
        color: #1f2937;
    }
    body.dark-mode .module-left-drawer,
    .dark-mode .module-left-drawer {
        background: rgba(15, 23, 42, 0.92);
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
        margin-bottom: 12px;
    }
    body.dark-mode .drawer-section-box,
    .dark-mode .drawer-section-box {
        background: rgba(30, 41, 59, 0.65);
        border: 1px solid rgba(212, 168, 67, 0.24);
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 12px;
    }
</style>

<div class="module-left-drawer-backdrop" id="<?= esc($backdropId) ?>"></div>
<aside class="module-left-drawer" id="<?= esc($drawerId) ?>" aria-hidden="true">
    <div class="module-left-drawer-header">
        <div>
            <h6 class="font-weight-bold mb-0"><i class="fas fa-sliders text-teal mr-2"></i><?= esc($drawerTitle) ?></h6>
            <small class="text-muted" style="font-size: 11px;"><?= esc($drawerSubtitle) ?></small>
        </div>
        <button type="button" class="btn btn-xs btn-outline-secondary" id="<?= esc($closeBtnId) ?>" title="Tutup Panel">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <form id="<?= esc($formId) ?>" class="d-flex flex-column flex-grow-1" style="min-height: 0;">
        <?= csrf_field() ?>
        <div class="module-left-drawer-body">
            <?php if (!empty($quickLinks)): ?>
            <div class="drawer-section-box">
                <div class="text-xs font-weight-bold text-teal text-uppercase mb-2">
                    <i class="fas fa-bolt mr-1"></i> Akses Cepat Terkait
                </div>
                <div class="d-flex flex-wrap" style="gap: 6px;">
                    <?php foreach ($quickLinks as $ql): ?>
                    <a href="<?= base_url($ql['url']) ?>" class="btn btn-xs btn-outline-teal font-weight-bold">
                        <i class="fas <?= esc($ql['icon']) ?> mr-1"></i> <?= esc($ql['label']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="drawer-section-box">
                <div class="text-xs font-weight-bold text-teal text-uppercase mb-2">
                    <i class="fas fa-cog mr-1"></i> Parameter Operasional Modul
                </div>
                <?php foreach ($fields as $f): ?>
                    <?php
                        $key     = $f['key'];
                        $type    = $f['type'] ?? 'text';
                        $default = $f['default'] ?? '';
                        $val     = clinic_setting($key, $default);
                    ?>
                    <div class="form-group mb-2">
                        <label class="text-xs font-weight-bold mb-1"><?= esc($f['label']) ?></label>
                        <?php if ($type === 'select'): ?>
                            <select name="settings[<?= esc($key) ?>]" class="form-control form-control-sm no-select2 font-weight-bold">
                                <?php foreach (($f['options'] ?? []) as $optVal => $optLabel): ?>
                                    <option value="<?= esc($optVal) ?>" <?= (string)$val === (string)$optVal ? 'selected' : '' ?>><?= esc($optLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php elseif ($type === 'textarea'): ?>
                            <textarea name="settings[<?= esc($key) ?>]" rows="2" class="form-control form-control-sm"><?= esc($val) ?></textarea>
                        <?php elseif (!empty($f['suffix'])): ?>
                            <div class="input-group input-group-sm">
                                <input type="<?= esc($type) ?>" name="settings[<?= esc($key) ?>]" class="form-control font-weight-bold" value="<?= esc($val) ?>" <?= $type === 'number' ? 'min="0" step="any"' : '' ?>>
                                <div class="input-group-append">
                                    <span class="input-group-text font-weight-bold"><?= esc($f['suffix']) ?></span>
                                </div>
                            </div>
                        <?php else: ?>
                            <input type="<?= esc($type) ?>" name="settings[<?= esc($key) ?>]" class="form-control form-control-sm font-weight-bold" value="<?= esc($val) ?>" <?= $type === 'number' ? 'min="0" step="any"' : '' ?>>
                        <?php endif; ?>
                        <?php if (!empty($f['help'])): ?>
                            <small class="text-muted d-block mt-1" style="font-size: 10.5px;"><?= esc($f['help']) ?></small>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="module-left-drawer-footer">
            <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold" id="<?= esc($cancelBtnId) ?>">Tutup</button>
            <button type="submit" class="btn btn-sm btn-teal font-weight-bold flex-grow-1 shadow-sm" id="<?= esc($saveBtnId) ?>">
                <i class="fas fa-save mr-1"></i> Simpan Pengaturan Modul
            </button>
        </div>
    </form>
</aside>

<script>
(function() {
    function initModuleLeftDrawer() {
        if (typeof jQuery === 'undefined') return;
        var $ = jQuery;
        var $drawer   = $('#<?= esc($drawerId) ?>');
        var $backdrop = $('#<?= esc($backdropId) ?>');

        function openDrawer() {
            $backdrop.fadeIn(180);
            $drawer.addClass('open').attr('aria-hidden', 'false');
        }
        function closeDrawer() {
            $drawer.removeClass('open').attr('aria-hidden', 'true');
            $backdrop.fadeOut(180);
        }

        $(document).off('click.mld_<?= esc($drawerId) ?>', '<?= esc($triggerSelector) ?>')
            .on('click.mld_<?= esc($drawerId) ?>', '<?= esc($triggerSelector) ?>', openDrawer);
        $('#<?= esc($closeBtnId) ?>, #<?= esc($cancelBtnId) ?>, #<?= esc($backdropId) ?>')
            .off('click.mld_close').on('click.mld_close', closeDrawer);

        $('#<?= esc($formId) ?>').off('submit.mld_save').on('submit.mld_save', function(e) {
            e.preventDefault();
            var $btn = $('#<?= esc($saveBtnId) ?>');
            var origHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

            $.ajax({
                url: '<?= base_url('system/save-module-settings') ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(resp) {
                    if (resp && resp.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(resp.csrf_hash);
                    }
                    if (resp && resp.status === 'success') {
                        if (typeof toastr !== 'undefined') toastr.success(resp.message || 'Pengaturan modul disimpan.');
                        else alert(resp.message || 'Pengaturan modul disimpan.');
                        closeDrawer();
                    } else {
                        alert((resp && resp.message) ? resp.message : 'Gagal menyimpan pengaturan modul.');
                    }
                },
                error: function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan jaringan.';
                    alert(msg);
                },
                complete: function() {
                    $btn.prop('disabled', false).html(origHtml);
                }
            });
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initModuleLeftDrawer);
    } else {
        initModuleLeftDrawer();
    }
})();
</script>
