<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UpdateV2150Seeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect('default');

        // 1. Auto-SQL Schema Adaptation (otomatis jalan tanpa SQL manual setelah git pull / deploy)
        try {
            if ($db->tableExists('triage_records')) {
                if (!$db->fieldExists('spo2', 'triage_records')) {
                    $db->query("ALTER TABLE triage_records ADD COLUMN spo2 INT NULL AFTER respiration");
                }
                if (!$db->fieldExists('consciousness', 'triage_records')) {
                    $db->query("ALTER TABLE triage_records ADD COLUMN consciousness VARCHAR(30) NULL DEFAULT 'Alert' AFTER spo2");
                }
                if (!$db->fieldExists('pain_scale', 'triage_records')) {
                    $db->query("ALTER TABLE triage_records ADD COLUMN pain_scale TINYINT NULL DEFAULT 0 AFTER consciousness");
                }
                if (!$db->fieldExists('fall_risk', 'triage_records')) {
                    $db->query("ALTER TABLE triage_records ADD COLUMN fall_risk VARCHAR(30) NULL DEFAULT 'Tidak Berisiko' AFTER pain_scale");
                }
            }

            if ($db->tableExists('lab_results')) {
                $colStatus = $db->query("SHOW COLUMNS FROM lab_results LIKE 'status'")->getRow();
                if ($colStatus && isset($colStatus->Type) && strpos($colStatus->Type, "'critical'") === false) {
                    $db->query("ALTER TABLE lab_results MODIFY COLUMN status ENUM('normal','high','low','abnormal','critical') DEFAULT 'normal'");
                }
                if (!$db->fieldExists('order_status', 'lab_results')) {
                    $db->query("ALTER TABLE lab_results ADD COLUMN order_status ENUM('requested','completed') NOT NULL DEFAULT 'completed' AFTER status");
                }
            }

            if ($db->tableExists('medical_records')) {
                if (!$db->fieldExists('disposition', 'medical_records')) {
                    $db->query("ALTER TABLE medical_records ADD COLUMN disposition VARCHAR(40) NULL DEFAULT 'Pulang' AFTER doctor_notes");
                }
                if (!$db->fieldExists('follow_up_date', 'medical_records')) {
                    $db->query("ALTER TABLE medical_records ADD COLUMN follow_up_date DATE NULL AFTER disposition");
                }
                if (!$db->fieldExists('referral_note', 'medical_records')) {
                    $db->query("ALTER TABLE medical_records ADD COLUMN referral_note VARCHAR(255) NULL AFTER follow_up_date");
                }
            }

            if ($db->tableExists('prescriptions')) {
                if (!$db->fieldExists('telaah_checklist', 'prescriptions')) {
                    $db->query("ALTER TABLE prescriptions ADD COLUMN telaah_checklist TEXT NULL AFTER revision_note");
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'UpdateV2150Seeder schema sync error: ' . $e->getMessage());
        }

        if (!$db->tableExists('system_updates')) {
            return;
        }

        $releaseDate = '2026-12-25';
        $existingUpdate = $db->table('system_updates')->where('version', 'v2.15.0')->get()->getRow();

        $updateData = [
            'version'      => 'v2.15.0',
            'title'        => 'Penyelarasan Alur Klinis Standar Kemenkes & SIMRS (KMK 1423/2022, TTD Digital Consent, Lab Kritis & Defekta Farmasi)',
            'category'     => 'CLINICAL, LAB & PHARMACY',
            'badge_color'  => 'teal',
            'release_date' => $releaseDate,
            'summary'      => 'Penyempurnaan end-to-end alur pelayanan pasien dari skrining awal KMK 1423/2022, Informed Consent bertanda tangan digital ganda, order lab langsung dari SOAP dengan notifikasi nilai kritis & panggilan suara, telaah resep & edukasi pasien, hingga pengendalian Dead Stock & Defekta/Buffer stok farmasi.',
            'details'      => "• Asesmen Awal Keperawatan KMK 1423/2022 & Disposisi RME: Penambahan SpO2, kesadaran AVPU, skala nyeri, dan risiko jatuh pada triase serta sinkronisasi real-time ke strip TTV SOAP dan LiveSync. Penambahan Tindak Lanjut pasien (Pulang / Kontrol Ulang / Rujuk / Observasi) serta indikator SLA batas input RME 1x24 jam.\n• Informed Consent Digital Ganda & Pintasan Gizi: Modal persetujuan tindakan di SOAP kini mendukung kolom indikasi, prognosis, serta dua kanvas tanda tangan digital (Pasien/Keluarga dan Dokter/PPA) yang langsung tercetak pada lembar resmi Informed Consent. Ditambah pintasan Order Gizi (NutritionOrder) ke Resto/Dapur.\n• Order Laboratorium Terpadu, Panggil Sampel & Nilai Kritis: Dokter dapat mengirim order lab langsung dari SOAP (status ORDER MASUK), petugas lab dapat memanggil pasien dengan suara untuk ambil sampel, serta status NILAI KRITIS (K) memicu notifikasi prioritas tinggi ke DPJP.\n• Telaah Resep, Edukasi & Pengendalian Stok Farmasi: Checklist Telaah Resep (Administratif, Farmasetik, Klinis) dan Edukasi Pasien tersimpan saat dispensing dan tampil di Riwayat & Detail e-Resep. Penambahan tab Dead Stock (3/6/9/12 bulan) serta tab Defekta & Buffer Stok (rata-rata pemakaian 12 bulan ÷ 12 × 1,5) dengan pintasan Buat PO.\n• Tag SATUSEHAT FHIR & Polish UI: Peta alur Beranda kini menampilkan tag resource FHIR lengkap pada Langkah 1–7 serta perbaikan perataan header kolom KONTROL pada tabel e-Resep SOAP.\n• Auto-SQL & Auto-Seed v2.15.0: Penyesuaian skema tabel triage_records, lab_results, medical_records, dan prescriptions serta log rilis v2.15.0 otomatis diterapkan saat sistem pertama kali dibuka.",
            'is_major'     => 1,
            'is_published' => 1,
            'created_by'   => 1,
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

        if ($existingUpdate) {
            $db->table('system_updates')->where('id', $existingUpdate->id)->update($updateData);
            echo "Log rilis versi v2.15.0 berhasil diperbarui.\n";
            return;
        }

        $updateData['created_at'] = date('Y-m-d H:i:s');
        $db->table('system_updates')->insert($updateData);
        echo "Log rilis versi v2.15.0 berhasil ditambahkan ke tabel system_updates.\n";
    }
}
