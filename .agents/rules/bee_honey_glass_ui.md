# 🍯 Standar Desain UI: Bee Honey Frosted Glass & Dark Glass
**PT. ARM ERA CORPORAT — Gitria Klinik / Farma / Derma**

Aturan ini wajib diikuti saat membuat atau mengubah halaman di `app/Views/` dan stylesheet di `public/assets/css/` (menggantikan gaya lama *Paper White* `#ffffff`).

## 1. Token Warna & Efek Kaca (*Light Mode*)
- **Latar Utama:** Pola sarang lebah (*Bee Honey Honeycomb*) dari `public/assets/css/arm-era-theme.css` (`background-attachment: fixed`).
- **Kartu Utama (`.card`, `.info-box`, `.*-card`):**
  - `background: rgba(255, 254, 251, 0.34) !important;`
  - `backdrop-filter: blur(12px) !important; -webkit-backdrop-filter: blur(12px) !important;`
  - `border: 1px solid rgba(255, 255, 255, 0.65) !important;`
  - `border-radius: 14px !important;`
  - `box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;`
- **Header, Body, Footer di dalam Kartu:**
  - Wajib `background-color: transparent !important;` agar kaca tidak menumpuk menjadi putih pekat.
  - Gunakan spesifisitas tinggi `body:not(.dark-mode) .nama-kartu .card-header` / `.card-body` / `.card-footer` agar tidak kalah oleh aturan `#ffffff` di `custom.css`.
- **Sub-Kartu / Kotak Info / Filter (`.bg-light`, `.bg-white`, nested card):**
  - `background: rgba(255, 254, 251, 0.22)` s/d `0.28 !important;`
  - `border: 1px solid rgba(212, 168, 67, 0.30) !important;`
  - `border-radius: 12px !important;`
- **Input, Select & Input-Group:**
  - Default: `background-color: rgba(255, 254, 251, 0.38)` s/d `0.40 !important; border-color: rgba(13, 148, 136, 0.25) !important;`
  - Focus: `background-color: rgba(255, 255, 255, 0.70)` s/d `0.72 !important; border-color: #0d9488 !important;`

## 2. Tabel, Tab & Badge
- **Header (`thead th`) & Footer (`tfoot td`):**
  - `background: linear-gradient(135deg, rgba(254, 243, 199, 0.52), rgba(204, 251, 241, 0.42)) !important;`
  - Gunakan spesifisitas `body:not(.dark-mode) .parent .table thead th` / `tfoot td` bila perlu.
- **Sel Data (`tbody td`) & Hover:**
  - `background-color: rgba(255, 254, 251, 0.24) !important; border-color: rgba(212, 168, 67, 0.25) !important;`
  - Hover: `background-color: rgba(254, 243, 199, 0.35) !important;`
- **Tab Aktif & Badge Teal:**
  - Tab aktif (`nav-pills` / `nav-tabs`): gradasi `linear-gradient(135deg, #0d9488, #0f766e)` dengan teks `#ffffff`, atau pada `nav-tabs-modern` gunakan `rgba(255, 254, 251, 0.45)` + `border-bottom: 3px solid #0d9488`.
  - `.badge-teal` wajib memiliki latar `linear-gradient(135deg, #0d9488, #0f766e) !important; color: #ffffff !important;` agar kontras selalu terjaga.

## 3. Dark Mode & Layar Display Fullscreen
- **Dark Glass:** Kartu utama `rgba(15, 23, 42, 0.55)`, sub-kotak/input `rgba(30, 41, 59, 0.55)`–`0.65`, tabel header `rgba(15, 23, 42, 0.72)`, border `rgba(212, 168, 67, 0.25)`.
- **Display TV / Kiosk:** Latar gelap `#071917` dengan pola SVG sarang lebah + radial glow emas/teal dan panel *Dark Glass* (`rgba(15, 23, 42, 0.68)`, `blur(14px)`).

## 4. Larangan & Verifikasi Wajib
- **DILARANG** menulis `background-color: #ffffff !important` atau `#f8fafc !important` pada CSS view baru/diperbarui (kecuali blok `@media print`).
- Setelah mengubah view, wajib jalankan `php -l` dan verifikasi visual (Playwright / cek `getComputedStyle`) untuk memastikan tidak ada blok putih solid tersisa.
