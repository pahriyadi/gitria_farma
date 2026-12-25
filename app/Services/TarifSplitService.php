<?php

namespace App\Services;

class TarifSplitService
{
    protected $db;

    public function __construct($db = null)
    {
        $this->db = $db ?: \Config\Database::connect('default');
    }

    /**
     * Pastikan tabel komponen tarif fleksibel tersedia, default komponen terisi,
     * dan pemetaan akun RAWAT_JALAN_POLI yang salah sasaran diperbaiki secara idempotent.
     */
    public function ensureSchema(): void
    {
        try {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `tarif_components` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `code` VARCHAR(40) NOT NULL,
                    `name` VARCHAR(100) NOT NULL,
                    `component_group` ENUM('sarana','bhp','dokter','paramedis','kso','manajemen','lainnya') NOT NULL DEFAULT 'lainnya',
                    `revenue_account_id` INT(11) NULL,
                    `expense_account_id` INT(11) NULL,
                    `payable_account_id` INT(11) NULL,
                    `default_calc_type` ENUM('percentage','fixed') NOT NULL DEFAULT 'percentage',
                    `default_value` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                    `is_remainder` TINYINT(1) NOT NULL DEFAULT 0,
                    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                    `sort_order` INT(11) NOT NULL DEFAULT 0,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uq_tarif_comp_code` (`code`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            $this->db->query("
                CREATE TABLE IF NOT EXISTS `tindakan_tarif_components` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `tindakan_id` INT(11) NOT NULL,
                    `component_id` INT(11) NOT NULL,
                    `calc_type` ENUM('percentage','fixed') NOT NULL DEFAULT 'percentage',
                    `value` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uq_tindakan_component` (`tindakan_id`, `component_id`),
                    KEY `idx_ttc_tindakan` (`tindakan_id`),
                    KEY `idx_ttc_component` (`component_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            // Perluasan opsional fee_transactions agar bisa menampung alokasi komponen tarif
            if ($this->db->tableExists('fee_transactions')) {
                if (!$this->db->fieldExists('component_code', 'fee_transactions')) {
                    $this->db->query("ALTER TABLE fee_transactions ADD COLUMN component_code VARCHAR(40) NULL AFTER fee_rule_id");
                }
                if (!$this->db->fieldExists('tindakan_id', 'fee_transactions')) {
                    $this->db->query("ALTER TABLE fee_transactions ADD COLUMN tindakan_id INT(11) NULL AFTER component_code");
                }
                if (!$this->db->fieldExists('recipient_type', 'fee_transactions')) {
                    $this->db->query("ALTER TABLE fee_transactions ADD COLUMN recipient_type ENUM('dokter','paramedis','manajemen') NOT NULL DEFAULT 'dokter' AFTER tindakan_id");
                }
            }

            // Seed default 6 komponen fleksibel bila tabel masih kosong
            $count = (int)$this->db->table('tarif_components')->countAllResults();
            if ($count === 0) {
                $acc = fn($code) => $this->findAccountIdByCode($code);
                $defaults = [
                    [
                        'code'               => 'JASA_DOKTER',
                        'name'               => 'Jasa Medis Dokter',
                        'component_group'    => 'dokter',
                        'revenue_account_id' => $acc('424'),
                        'expense_account_id' => $acc('534'),
                        'payable_account_id' => $acc('241'),
                        'default_calc_type'  => 'percentage',
                        'default_value'      => 50.00,
                        'is_remainder'       => 0,
                        'is_active'          => 1,
                        'sort_order'         => 1,
                    ],
                    [
                        'code'               => 'JASA_PARAMEDIS',
                        'name'               => 'Jasa Paramedis / Perawat',
                        'component_group'    => 'paramedis',
                        'revenue_account_id' => $acc('423'),
                        'expense_account_id' => $acc('535'),
                        'payable_account_id' => $acc('231'),
                        'default_calc_type'  => 'percentage',
                        'default_value'      => 10.00,
                        'is_remainder'       => 0,
                        'is_active'          => 1,
                        'sort_order'         => 2,
                    ],
                    [
                        'code'               => 'BHP',
                        'name'               => 'BHP / BMHP Habis Pakai',
                        'component_group'    => 'bhp',
                        'revenue_account_id' => $acc('415'),
                        'expense_account_id' => $acc('513'),
                        'payable_account_id' => null,
                        'default_calc_type'  => 'percentage',
                        'default_value'      => 10.00,
                        'is_remainder'       => 0,
                        'is_active'          => 1,
                        'sort_order'         => 3,
                    ],
                    [
                        'code'               => 'MANAJEMEN',
                        'name'               => 'Manajemen & Administrasi',
                        'component_group'    => 'manajemen',
                        'revenue_account_id' => $acc('421'),
                        'expense_account_id' => null,
                        'payable_account_id' => null,
                        'default_calc_type'  => 'percentage',
                        'default_value'      => 10.00,
                        'is_remainder'       => 0,
                        'is_active'          => 1,
                        'sort_order'         => 4,
                    ],
                    [
                        'code'               => 'KSO',
                        'name'               => 'KSO Alat / Mitra',
                        'component_group'    => 'kso',
                        'revenue_account_id' => $acc('425'),
                        'expense_account_id' => null,
                        'payable_account_id' => null,
                        'default_calc_type'  => 'percentage',
                        'default_value'      => 0.00,
                        'is_remainder'       => 0,
                        'is_active'          => 1,
                        'sort_order'         => 5,
                    ],
                    [
                        'code'               => 'JASA_SARANA',
                        'name'               => 'Jasa Sarana & Fasilitas Klinik',
                        'component_group'    => 'sarana',
                        'revenue_account_id' => $acc('425'),
                        'expense_account_id' => null,
                        'payable_account_id' => null,
                        'default_calc_type'  => 'percentage',
                        'default_value'      => 20.00,
                        'is_remainder'       => 1,
                        'is_active'          => 1,
                        'sort_order'         => 6,
                    ],
                ];
                $this->db->table('tarif_components')->insertBatch($defaults);
            }

            // Perbaikan pemetaan COA salah sasaran pada RAWAT_JALAN_POLI di journal_category_rules
            $this->fixRawatJalanPoliAccounts();
        } catch (\Throwable $e) {
            log_message('error', 'TarifSplitService::ensureSchema error: ' . $e->getMessage());
        }
    }

    /**
     * Memperbaiki akun kredit RAWAT_JALAN_POLI yang sebelumnya mengarah ke 411/412 (Obat Resep/Bebas)
     * menjadi 424 (Pendapatan Jasa Dokter) dan 425 (Fasilitas Klinik).
     */
    public function fixRawatJalanPoliAccounts(): void
    {
        if (!$this->db->tableExists('journal_categories') || !$this->db->tableExists('journal_category_rules')) {
            return;
        }
        $cat = $this->db->table('journal_categories')->where('category_code', 'RAWAT_JALAN_POLI')->get()->getRow();
        if (!$cat) {
            return;
        }
        $accDoc = $this->findAccountIdByCode('424');
        $accSarana = $this->findAccountIdByCode('425');

        if ($accDoc) {
            $this->db->table('journal_category_rules')
                ->where('category_id', $cat->id)
                ->where('position', 'credit')
                ->groupStart()
                    ->where('formula_code', 'DOCTOR_FEE_PCT')
                    ->orLike('item_name', 'Dokter')
                ->groupEnd()
                ->where('account_id', 102)
                ->update(['account_id' => $accDoc]);
        }

        if ($accSarana) {
            $this->db->table('journal_category_rules')
                ->where('category_id', $cat->id)
                ->where('position', 'credit')
                ->like('item_name', 'Sarana')
                ->where('account_id', 103)
                ->update(['account_id' => $accSarana]);
        }
    }

    protected function findAccountIdByCode(string $code): ?int
    {
        if (!$this->db->tableExists('accounts')) {
            return null;
        }
        $row = $this->db->table('accounts')->select('id')->where('code', $code)->get()->getRow();
        return $row ? (int)$row->id : null;
    }

    /**
     * Daftar master komponen tarif (opsional hanya yang aktif) beserta nama akun COA.
     */
    public function getComponents(bool $activeOnly = false): array
    {
        if (!$this->db->tableExists('tarif_components')) {
            return [];
        }
        $builder = $this->db->table('tarif_components tc')
            ->select('tc.*,
                ar.code as rev_code, ar.name as rev_name,
                ae.code as exp_code, ae.name as exp_name,
                ap.code as pay_code, ap.name as pay_name')
            ->join('accounts ar', 'ar.id = tc.revenue_account_id', 'left')
            ->join('accounts ae', 'ae.id = tc.expense_account_id', 'left')
            ->join('accounts ap', 'ap.id = tc.payable_account_id', 'left')
            ->orderBy('tc.sort_order', 'ASC')
            ->orderBy('tc.id', 'ASC');

        if ($activeOnly) {
            $builder->where('tc.is_active', 1);
        }

        return $builder->get()->getResult();
    }

    /**
     * Cek apakah sebuah tindakan memiliki konfigurasi pecahan tarif khusus.
     */
    public function hasCustomSplit(int $tindakanId): bool
    {
        if ($tindakanId <= 0 || !$this->db->tableExists('tindakan_tarif_components')) {
            return false;
        }
        return $this->db->table('tindakan_tarif_components')
            ->where('tindakan_id', $tindakanId)
            ->countAllResults() > 0;
    }

    /**
     * Hitung pecahan komponen tarif secara pasti (selalu seimbang 100% dengan $price).
     *
     * Urutan prioritas:
     * 1. Override pada `tindakan_tarif_components` jika tersedia untuk `$tindakanId`.
     * 2. Template default pada `tarif_components` yang aktif.
     */
    public function calculateSplit(float $price, ?int $tindakanId = null): array
    {
        $price = round(max(0.0, $price), 2);
        if ($price <= 0) {
            return [];
        }

        $components = $this->getComponents(true);
        if (empty($components)) {
            return [];
        }

        $overrides = [];
        $usedCustom = false;
        if ($tindakanId && $tindakanId > 0 && $this->db->tableExists('tindakan_tarif_components')) {
            $rows = $this->db->table('tindakan_tarif_components')
                ->where('tindakan_id', $tindakanId)
                ->get()->getResult();
            foreach ($rows as $r) {
                $overrides[(int)$r->component_id] = $r;
            }
            $usedCustom = !empty($overrides);
        }

        $items = [];
        $allocated = 0.0;
        $remainderIdx = -1;

        foreach ($components as $idx => $c) {
            $ov = $overrides[(int)$c->id] ?? null;
            if ($usedCustom && !$ov) {
                // Jika tindakan punya override khusus, komponen yang tidak dipilih dilewati (nilai 0)
                continue;
            }

            $calcType = $ov ? $ov->calc_type : $c->default_calc_type;
            $val = $ov ? (float)$ov->value : (float)$c->default_value;

            $amount = 0.0;
            if ($calcType === 'fixed') {
                $amount = round(max(0.0, $val), 2);
            } else {
                $amount = round($price * (max(0.0, $val) / 100.0), 2);
            }

            $items[] = [
                'component_id'       => (int)$c->id,
                'code'               => $c->code,
                'name'               => $c->name,
                'component_group'    => $c->component_group,
                'calc_type'          => $calcType,
                'input_value'        => $val,
                'amount'             => $amount,
                'percentage'         => $price > 0 ? round(($amount / $price) * 100.0, 2) : 0.0,
                'revenue_account_id' => $c->revenue_account_id ? (int)$c->revenue_account_id : null,
                'expense_account_id' => $c->expense_account_id ? (int)$c->expense_account_id : null,
                'payable_account_id' => $c->payable_account_id ? (int)$c->payable_account_id : null,
                'is_remainder'       => (int)$c->is_remainder,
                'source'             => $usedCustom ? 'custom' : 'default',
            ];

            $allocated = round($allocated + $amount, 2);
            if ((int)$c->is_remainder === 1) {
                $remainderIdx = count($items) - 1;
            }
        }

        if (empty($items)) {
            return [];
        }

        // Guard penyeimbang rupiah pasti (selisih pembulatan atau sisa persentase < 100%)
        $diff = round($price - $allocated, 2);
        if (abs($diff) > 0.0001) {
            $targetIdx = ($remainderIdx >= 0) ? $remainderIdx : (count($items) - 1);
            $items[$targetIdx]['amount'] = round($items[$targetIdx]['amount'] + $diff, 2);

            if ($items[$targetIdx]['amount'] < 0) {
                $overflow = abs($items[$targetIdx]['amount']);
                $items[$targetIdx]['amount'] = 0.00;
                for ($k = count($items) - 1; $k >= 0 && $overflow > 0.0001; $k--) {
                    if ($k === $targetIdx) continue;
                    $deduct = min($items[$k]['amount'], $overflow);
                    $items[$k]['amount'] = round($items[$k]['amount'] - $deduct, 2);
                    $overflow = round($overflow - $deduct, 2);
                }
            }
        }

        // Recalculate effective percentages
        foreach ($items as &$it) {
            $it['percentage'] = $price > 0 ? round(($it['amount'] / $price) * 100.0, 2) : 0.0;
        }
        unset($it);

        return $items;
    }

    /**
     * Catat alokasi jasa komponen (dokter / paramedis / manajemen) ke `fee_transactions`.
     */
    public function recordFeeAllocations(int $visitId, int $doctorId, float $price, ?int $tindakanId = null): array
    {
        if (!$this->db->tableExists('fee_transactions') || $visitId <= 0 || $price <= 0) {
            return [];
        }
        $split = $this->calculateSplit($price, $tindakanId);
        $recorded = [];

        foreach ($split as $item) {
            if ($item['amount'] <= 0) continue;
            if (!in_array($item['component_group'], ['dokter', 'paramedis', 'manajemen'], true)) {
                continue;
            }
            $row = [
                'visit_id'       => $visitId,
                'doctor_id'      => $doctorId,
                'fee_rule_id'    => null,
                'component_code' => $item['code'],
                'tindakan_id'    => $tindakanId,
                'recipient_type' => $item['component_group'],
                'amount'         => $item['amount'],
            ];
            $this->db->table('fee_transactions')->insert($row);
            $recorded[] = $row;
        }

        return $recorded;
    }
}
