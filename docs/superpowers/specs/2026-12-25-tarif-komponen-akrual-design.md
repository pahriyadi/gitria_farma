# Desain Arsitektur: Komponen Tarif Fleksibel, Jasa Pelayanan & Jurnal Akrual

**Tanggal:** 2026-12-25  
**Status:** Disetujui (Pendekatan Hibrida + Perbaikan COA)

## 1. Tujuan & Masalah yang Diselesaikan
- Menyediakan sistem **pecahan komponen tarif** yang fleksibel dan bisa diatur per layanan/tindakan klinik (bukan hanya 1 split global `66.67% / 33.33%`).
- Menampung seluruh komponen aktivitas klinik: *Jasa Sarana*, *BHP / BMHP*, *Jasa Medis Dokter*, *Jasa Paramedis / Perawat*, *KSO Alat*, dan *Manajemen / Administrasi*, serta komponen kustom baru kapan saja.
- Memperbaiki pemetaan akun `RAWAT_JALAN_POLI` pada `journal_category_rules` yang sebelumnya salah mengarah ke `411 Obat Resep` (`102`) dan `412 Obat Bebas` (`103`), agar mengarah ke `424 Dokter` (`115`) dan `425 Fasilitas Klinik` (`174`).
- Menghubungkan pecahan tarif aktual ke:
  1. **Jurnal Akuntansi Double-Entry** (`JournalEngine::postClinicSplitJournal()` — seimbang 100%, selisih pembulatan otomatis masuk ke komponen *sisa / sarana*).
  2. **Rekap Jasa Pelayanan (`keuangan/fee-dokter`)** — menampilkan Jasa Medis Dokter + Jasa Paramedis secara akurat dari komponen tarif aktual (`fee_transactions`) selain *fallback* legacy (`patient_count × fee_per_pasien` + `5%` obat resep).

## 2. Skema Database (Idempotent & Auto-SQL)
1. **`tarif_components`** (Master komponen tarif fleksibel)
   - `id` INT PK AUTO_INCREMENT
   - `code` VARCHAR(40) UNIQUE (contoh: `JASA_SARANA`, `BHP`, `JASA_DOKTER`, `JASA_PARAMEDIS`, `KSO`, `MANAJEMEN`)
   - `name` VARCHAR(100)
   - `component_group` ENUM(`'sarana'`, `'bhp'`, `'dokter'`, `'paramedis'`, `'kso'`, `'manajemen'`, `'lainnya'`)
   - `revenue_account_id` INT NULL (FK logis ke `accounts.id`)
   - `expense_account_id` INT NULL (untuk beban jasa medis/paramedis bila diperlukan)
   - `payable_account_id` INT NULL (untuk utang jasa dokter/paramedis berbasis akrual)
   - `default_calc_type` ENUM(`'percentage'`, `'fixed'`) DEFAULT `'percentage'`
   - `default_value` DECIMAL(15,2) DEFAULT `0.00`
   - `is_remainder` TINYINT(1) DEFAULT `0` (jika `1`, menerima sisa rupiah agar total selalu 100% akurat)
   - `is_active` TINYINT(1) DEFAULT `1`
   - `sort_order` INT DEFAULT `0`

2. **`tindakan_tarif_components`** (Override pecahan per tindakan)
   - `id` INT PK AUTO_INCREMENT
   - `tindakan_id` INT NOT NULL (FK logis ke `tindakan.id`)
   - `component_id` INT NOT NULL (FK logis ke `tarif_components.id`)
   - `calc_type` ENUM(`'percentage'`, `'fixed'`) DEFAULT `'percentage'`
   - `value` DECIMAL(15,2) DEFAULT `0.00`
   - `UNIQUE KEY uq_tindakan_component (tindakan_id, component_id)`

3. **Perluasan `fee_transactions`** (Opsional, idempotent)
   - Tambah `component_code` VARCHAR(40) NULL, `tindakan_id` INT NULL, `recipient_type` ENUM(`'dokter'`,`'paramedis'`,`'manajemen'`) DEFAULT `'dokter'` agar pencatatan jasa pelayanan berbasis komponen tidak merusak baris legacy.

4. **Perbaikan Data `journal_category_rules`** (Kategori `RAWAT_JALAN_POLI`)
   - `Pendapatan Jasa Medis Dokter` → `account_id = 115` (`424 Dokter`)
   - `Pendapatan Sarana & Fasilitas Klinik` → `account_id = 174` (`425 Fasilitas Klinik`)

## 3. Logika Perhitungan Pasti (`app/Services/TarifSplitService.php`)
- **`calculateSplit(float $price, ?int $tindakanId = null): array`**
  1. Jika `$tindakanId` memiliki baris di `tindakan_tarif_components`, gunakan override tersebut.
  2. Jika tidak, gunakan seluruh komponen aktif di `tarif_components` sebagai template default.
  3. Hitung semua komponen `fixed` terlebih dahulu, lalu komponen `percentage` dari `$price`.
  4. Komponen dengan `is_remainder = 1` (atau komponen terakhir) otomatis menerima selisih `$price - $allocated`, sehingga **total alokasi dijamin selalu sama persis dengan `$price`** (nol selisih pembulatan).
  5. Kembalikan daftar item (`component_id`, `code`, `name`, `group`, `amount`, `percentage`, `revenue_account_id`, `expense_account_id`, `payable_account_id`).
- **Keamanan & Non-Destructive:**
  - `JournalEngine::postClinicSplitJournal()` tetap menerima signature lama agar seluruh pemanggil tidak ada yang rusak; parameter opsional `$tindakanId = null` ditambahkan di akhir.

## 4. Antarmuka Pengguna (Bee Honey Frosted Glass)
- Di **Master Klinik (`system/master-klinik`)** / pengaturan tarif:
  - Tab baru **Komponen Tarif** (`tarif_components`): CRUD lengkap tambah/edit/aktifkan/nonaktifkan komponen tarif + pilih akun COA Pendapatan / Beban / Utang Jasa.
  - Tombol **Pecah Tarif** di setiap baris layanan `tindakan` membuka modal **Pecah Komponen Tarif** yang menampilkan kalkulasi live (`Rp` / `%` → total langsung dicek sama dengan harga tindakan, sisa otomatis terhitung).
- Di **Keuangan → Jasa Dokter (`keuangan/fee-dokter`)**:
  - Menampilkan ringkasan **Alokasi Jasa Berbasis Komponen Tarif** (Dokter & Paramedis) di samping rekap legacy tanpa menghapus tabel yang sudah ada.
