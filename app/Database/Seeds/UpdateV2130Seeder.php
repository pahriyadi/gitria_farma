<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UpdateV2130Seeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect('default');
        if (!$db->tableExists('system_updates')) {
            return;
        }

        $releaseDate = '2026-12-11';
        $existingUpdate = $db->table('system_updates')->where('version', 'v2.13.0')->get()->getRow();

        $updateData = [
            'version'      => 'v2.13.0',
            'title'        => 'Transformasi UI Bee Honey Frosted Glass, Portal PT. ARM ERA CORPORAT & Penyelarasan Penuh Modul',
            'category'     => 'UI/UX & BRANDING',
            'badge_color'  => 'warning',
            'release_date' => $releaseDate,
            'summary'      => 'Pembaruan menyeluruh antarmuka sistem ke tema Bee Honey Frosted Glass & Dark Glass, penyelarasan Landing Page PT. ARM ERA CORPORAT (Gitria Klinik, Gitria Derma, Gitria Farma) beserta Pusat Pengaturan Live Preview, serta penghapusan latar putih solid di seluruh modul.',
            'details'      => "• Tema Global Bee Honey Frosted Glass & Dark Glass: Seluruh antarmuka sistem (Sidebar, Topbar, Footer, Modal, DataTables, Kiosk APM, dan Display TV) kini menggunakan efek kaca transparan berlatar pola sarang lebah (arm-era-theme.css) dengan latar fixed sehingga efek blur tetap aktif saat scroll.\n• Penyelarasan Penuh Modul Operasional & Keuangan: Pembersihan warna putih solid pada modul Pendaftaran & RME SOAP, seluruh menu Farmasi & Apotek (e-Resep, Kasir OTC, Stok & FEFO, Gudang & Mutasi, Kartu Stok, Stok Opname, Laporan), Resto & Dapur Gizi (POS, KDS, Display Antrean TV, Laporan), Keuangan & Kasir (Kasir Billing, Kas & Bank, Rekap Shift, Fee Dokter, Aging Report), serta Akuntansi & Jurnal (Jurnal Umum, Buku Besar, Laporan Keuangan, COA, Aturan Jurnal, Saldo Awal, Log Void).\n• Landing Page PT. ARM ERA CORPORAT: Menampilkan 3 unit bisnis terintegrasi (Gitria Klinik, Gitria Derma, dan Gitria Farma), galeri indoor/outdoor, serta Pusat Pengaturan Landing Page dengan Web Live Preview di sisi tengah dan panel kontrol di sisi kanan.\n• Halaman Login 1-Layar & Pengaturan Logo Fleksibel: Halaman login kini pas 1 layar tanpa scroll, menyatu dengan tema Bee Honey Glass lengkap dengan tombol Dark/Light Mode dan dukungan upload logo kustom yang ukurannya menyesuaikan otomatis.\n• Auto-Update Release Notes: Catatan rilis v2.13.0 otomatis ditambahkan ke database saat sistem pertama kali dibuka setelah pembaruan.",
            'is_major'     => 1,
            'is_published' => 1,
            'created_by'   => 1,
            'updated_at'   => date('Y-m-d H:i:s')
        ];

        if ($existingUpdate) {
            $db->table('system_updates')->where('id', $existingUpdate->id)->update($updateData);
            echo "Log rilis versi v2.13.0 berhasil diperbarui.\n";
            return;
        }

        $updateData['created_at'] = date('Y-m-d H:i:s');
        $db->table('system_updates')->insert($updateData);
        echo "Log rilis versi v2.13.0 berhasil ditambahkan ke tabel system_updates.\n";
    }
}
