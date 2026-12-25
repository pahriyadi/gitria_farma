<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UpdateV2160Seeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect('default');

        // 1. Auto-SQL Schema Adaptation & Perbaikan Pemetaan COA RAWAT_JALAN_POLI
        try {
            if (class_exists(\App\Services\TarifSplitService::class)) {
                (new \App\Services\TarifSplitService($db))->ensureSchema();
            }
        } catch (\Throwable $e) {
            log_message('error', 'UpdateV2160Seeder schema sync error: ' . $e->getMessage());
        }

        if (!$db->tableExists('system_updates')) {
            return;
        }

        $releaseDate = '2026-12-25';
        $existingUpdate = $db->table('system_updates')->where('version', 'v2.16.0')->get()->getRow();

        $updateData = [
            'version'      => 'v2.16.0',
            'title'        => 'Komponen Tarif Fleksibel Per Tindakan, Perbaikan COA & Laporan Keuangan Standar SAK EMKM',
            'category'     => 'FINANCE, TARIFF & ACCOUNTING',
            'badge_color'  => 'teal',
            'release_date' => $releaseDate,
            'summary'      => 'Penambahan master komponen tarif fleksibel (Jasa Sarana, BHP, Dokter, Paramedis, KSO, Manajemen) dengan modal Pecah Tarif per tindakan, perbaikan akun COA RAWAT_JALAN_POLI, integrasi JournalEngine & Fee Dokter, serta penyelarasan Laporan Keuangan SAK EMKM dengan Neraca Saldo (Trial Balance).',
            'details'      => "• Komponen Tarif Fleksibel & Modal Pecah Tarif Per Tindakan: Penambahan tab Komponen Tarif (CRUD + pemetaan COA Pendapatan/Beban/Utang Jasa) di Master Referensi Klinik serta tombol Pecah Tarif di tiap layanan/tindakan dengan kalkulator live (% / Rp) dan guard Sisa Penyeimbang rupiah pasti.\n• Perbaikan Pemetaan COA & Integrasi JournalEngine: Memperbaiki aturan RAWAT_JALAN_POLI agar Pendapatan Jasa Medis Dokter mengarah ke 424 (Dokter) dan Sarana mengarah ke 425 (Fasilitas Klinik), serta mengintegrasikan TarifSplitService ke JournalEngine::postClinicSplitJournal().\n• Ringkasan Alokasi Komponen Jasa Pelayanan: Halaman Keuangan > Rekapitulasi & Fee Dokter kini menampilkan kartu ringkasan alokasi komponen Dokter, Paramedis, dan Manajemen beserta pintasan ke Komponen Tarif.\n• Standarisasi Laporan Keuangan SAK EMKM & Neraca Saldo: Menyatukan mesin laporan (buildFinancialStatementsData) untuk tampilan layar & cetak dengan klasifikasi HPP (5-* dan 51*) serta Aset Lancar (1, 1-1..1-3, 11xx–14xx) yang akurat, filter periode ketat dari journal_entry_details, Rincian Pecahan Komponen Tarif Klinik di Tab IV, dan Tab V Neraca Saldo (Trial Balance) dengan indikator SEIMBANG.\n• Auto-SQL & Auto-Seed v2.16.0: Tabel tarif_components, tindakan_tarif_components, perluasan fee_transactions, 6 komponen tarif default, dan catatan rilis v2.16.0 otomatis diterapkan saat sistem pertama kali dibuka.",
            'is_major'     => 1,
            'is_published' => 1,
            'created_by'   => 1,
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

        if ($existingUpdate) {
            $db->table('system_updates')->where('id', $existingUpdate->id)->update($updateData);
            echo "Log rilis versi v2.16.0 berhasil diperbarui.\n";
            return;
        }

        $updateData['created_at'] = date('Y-m-d H:i:s');
        $db->table('system_updates')->insert($updateData);
        echo "Log rilis versi v2.16.0 berhasil ditambahkan ke tabel system_updates.\n";
    }
}
