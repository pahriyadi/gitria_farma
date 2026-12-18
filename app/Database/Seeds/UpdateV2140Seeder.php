<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UpdateV2140Seeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect('default');

        // 1. Auto-SQL Schema Adaptation (agar tidak perlu jalankan SQL manual setelah git pull)
        try {
            if ($db->tableExists('prescriptions')) {
                $colInfo = $db->query("SHOW COLUMNS FROM prescriptions LIKE 'status'")->getRow();
                if ($colInfo && isset($colInfo->Type) && (strpos($colInfo->Type, "'pending'") === false || strpos($colInfo->Type, "'revision'") === false)) {
                    $db->query("ALTER TABLE prescriptions MODIFY COLUMN status ENUM('waiting','processing','pending','revision','completed','cancelled') DEFAULT 'waiting'");
                }
                if (!$db->fieldExists('racik_image', 'prescriptions')) {
                    $db->query("ALTER TABLE prescriptions ADD COLUMN racik_image VARCHAR(255) NULL AFTER status");
                }
                if (!$db->fieldExists('revision_note', 'prescriptions')) {
                    $db->query("ALTER TABLE prescriptions ADD COLUMN revision_note TEXT NULL AFTER status");
                }
                if (!$db->fieldExists('is_revised', 'prescriptions')) {
                    $db->query("ALTER TABLE prescriptions ADD COLUMN is_revised TINYINT(1) NOT NULL DEFAULT 0 AFTER revision_note");
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'UpdateV2140Seeder schema sync error: ' . $e->getMessage());
        }

        if (!$db->tableExists('system_updates')) {
            return;
        }

        $releaseDate = '2026-12-18';
        $existingUpdate = $db->table('system_updates')->where('version', 'v2.14.0')->get()->getRow();

        $updateData = [
            'version'      => 'v2.14.0',
            'title'        => 'Compact Clinical & Pharmacy Cockpit, Kanvas iPad Racik Dinamis & Alur Revisi Resep Dua Arah',
            'category'     => 'CLINICAL & PHARMACY WORKFLOW',
            'badge_color'  => 'teal',
            'release_date' => $releaseDate,
            'summary'      => 'Penyederhanaan alur kerja berbasis peran, pengaturan modul terpusat via Left Drawer, perombakan RME SOAP & Apotek Resep menjadi Compact Cockpit, kanvas resep racik iPad yang dapat diperluas penuh & memanjang otomatis, serta alur pengembalian resep untuk tinjau & revisi dokter.',
            'details'      => "• Beranda Alur Kerja Interaktif & Sidebar Adaptif Per Peran: Peta alur kerja 7 langkah (Pasien Datang hingga Laporan Terbit), daftar Tugas Hari Ini per peran, pemfilteran menu sidebar otomatis sesuai peran aktif, serta switcher Pratinjau Peran untuk Super Admin/IT.\n• Pengaturan Terpusat di Setiap Modul (Left Drawer) & Pendaftaran Kemenkes: Left Drawer Pengaturan Modul hadir langsung di Pendaftaran & Antrean, Apotek, Kasir, Resto, dan Jurnal; relasi Kategori Kunjungan ke Layanan/Dokter/Ruangan, CRUD Layanan & Harga, serta tab Riwayat & cetak ulang tiket antrean thermal.\n• Compact Clinical Cockpit RME SOAP & Kanvas iPad Racik Dinamis: Tampilan SOAP diringkas sepadan Apotek Resep dengan header & strip TTV sebaris, grid klinis 2x2 (S, O, A, P), tabel e-Resep fokus dokter, serta kanvas tulisan tangan Apple Pencil/Pen dengan garis bantu kertas, mode Perluas Area Tulis layar penuh, perpanjangan otomatis saat menulis, tarik/ringkas panjang, dan mode Sentuh Geser Kertas.\n• Compact Pharmacy Cockpit & Revisi Resep Dua Arah: Penyatuan navigasi Pelayanan Resep & Penjualan OTC, perbaikan navigasi antar-menu, input multi-baris bahan racik, edit/hapus/tahan item, arsip gambar racik permanen, serta fitur Kembalikan ke Dokter (Revisi) dari Apotek ke SOAP lengkap dengan catatan revisi dan pre-fill otomatis.\n• Auto-SQL & Auto-Seed Pembaruan: Penyesuaian kolom tabel prescriptions (status enum pending/revision, racik_image, revision_note, is_revised) dan catatan rilis v2.14.0 otomatis diterapkan saat sistem pertama kali dibuka.",
            'is_major'     => 1,
            'is_published' => 1,
            'created_by'   => 1,
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

        if ($existingUpdate) {
            $db->table('system_updates')->where('id', $existingUpdate->id)->update($updateData);
            echo "Log rilis versi v2.14.0 berhasil diperbarui.\n";
            return;
        }

        $updateData['created_at'] = date('Y-m-d H:i:s');
        $db->table('system_updates')->insert($updateData);
        echo "Log rilis versi v2.14.0 berhasil ditambahkan ke tabel system_updates.\n";
    }
}
