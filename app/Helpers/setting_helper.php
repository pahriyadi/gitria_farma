<?php

if (!function_exists('clinic_setting')) {
    /**
     * Ambil nilai konfigurasi identitas klinik / sistem secara dinamis & cached
     */
    function clinic_setting($key, $default = '')
    {
        static $cachedSettings = null;

        if ($key === '__clear_cache__') {
            $cachedSettings = null;
            return null;
        }

        if ($cachedSettings === null) {
            $cachedSettings = [];
            try {
                $db = \Config\Database::connect('default');
                if ($db->tableExists('system_settings')) {
                    $rows = $db->table('system_settings')->get()->getResult();
                    foreach ($rows as $r) {
                        $cachedSettings[$r->setting_key] = $r->setting_value;
                    }

                    // Auto-migrate brand identity from legacy Sawamawa to Gitria Klinik on first load
                    if (isset($cachedSettings['clinic_name']) && stripos($cachedSettings['clinic_name'], 'sawamawa') !== false) {
                        $db->table('system_settings')->where('setting_key', 'clinic_name')->update(['setting_value' => 'Gitria Klinik']);
                        $cachedSettings['clinic_name'] = 'Gitria Klinik';
                    }
                    if (isset($cachedSettings['clinic_address']) && stripos($cachedSettings['clinic_address'], 'kebangsaan') !== false) {
                        $db->table('system_settings')->where('setting_key', 'clinic_address')->update(['setting_value' => 'Kelurahan Brang Biji, Sumbawa Besar, NTB']);
                        $cachedSettings['clinic_address'] = 'Kelurahan Brang Biji, Sumbawa Besar, NTB';
                    }
                    if (isset($cachedSettings['clinic_watermark']) && stripos($cachedSettings['clinic_watermark'], 'sawamawa') !== false) {
                        $db->table('system_settings')->where('setting_key', 'clinic_watermark')->update(['setting_value' => 'GITRIA KLINIK']);
                        $cachedSettings['clinic_watermark'] = 'GITRIA KLINIK';
                    }
                    if (isset($cachedSettings['clinic_footer_note']) && stripos($cachedSettings['clinic_footer_note'], 'sawamawa') !== false) {
                        $newNote = 'Dokumen resmi ini diterbitkan secara digital oleh SIM-Klinik Gitria Klinik.';
                        $db->table('system_settings')->where('setting_key', 'clinic_footer_note')->update(['setting_value' => $newNote]);
                        $cachedSettings['clinic_footer_note'] = $newNote;
                    }
                    if (isset($cachedSettings['clinic_email']) && stripos($cachedSettings['clinic_email'], 'sawamawa') !== false) {
                        $db->table('system_settings')->where('setting_key', 'clinic_email')->update(['setting_value' => 'gitriaclinic@gmail.com']);
                        $cachedSettings['clinic_email'] = 'gitriaclinic@gmail.com';
                    }
                    if (isset($cachedSettings['clinic_website']) && stripos($cachedSettings['clinic_website'], 'sawamawa') !== false) {
                        $db->table('system_settings')->where('setting_key', 'clinic_website')->update(['setting_value' => 'www.gitriaclinic.com']);
                        $cachedSettings['clinic_website'] = 'www.gitriaclinic.com';
                    }
                }
            } catch (\Exception $e) {
                // Fallback default
            }
        }

        // Global default fallbacks if not yet in database (Gitria Klinik Single Source of Truth)
        $defaults = [
            // Identitas & Profil Resmi
            'clinic_name'           => 'Gitria Klinik',
            'clinic_tagline'        => 'Pusat Layanan Medis Terpadu & Terpercaya',
            'clinic_address'        => 'Kelurahan Brang Biji, Sumbawa Besar, NTB',
            'clinic_phone'          => '(0371) 23456 / 081122334455',
            'clinic_email'          => 'gitriaclinic@gmail.com',
            'clinic_website'        => 'www.gitriaclinic.com',
            'clinic_license_number' => '445/012/DINKES/2024',
            'clinic_license'        => '445/012/DINKES/2024',
            'clinic_faskes_code'    => '52040101',
            'clinic_director'       => 'dr. Andi Wijaya, Sp.PD',
            'clinic_head_doctor'    => 'dr. Andi Wijaya, Sp.PD',
            'clinic_head_sip'       => '503/449/SIP-D/2022',
            'clinic_bpjs_active'    => 'true',
            
            // Branding & Dokumen Legal
            'clinic_logo'           => '',
            'clinic_favicon'        => '',
            'clinic_stamp'          => '',
            'clinic_watermark'      => 'GITRIA KLINIK',
            'clinic_footer_note'    => 'Dokumen resmi ini diterbitkan secara digital oleh SIM-Gitria Klinik Medical Center.',
            
            // Parameter Bisnis Farmasi & Resto
            'pharmacy_min_stock_alert'       => '10',
            'pharmacy_profit_margin_percent' => '20',
            'pharmacy_tax_percent'           => '10',
            'resto_tax_percent'              => '10',
            'resto_service_charge_percent'   => '5',
            'resto_auto_billing_inpatient'   => 'true',

            // Integrasi WhatsApp Gateway
            'wa_gateway_provider'   => 'fonnte',
            'wa_api_token'          => '',
            'wa_sender_number'      => '081122334455',

            // Pendaftaran Mandiri Online
            'online_registration_active'         => 'true',
            'online_registration_open_time'      => '06:00',
            'online_registration_close_time'     => '21:00',
            'online_registration_closed_message' => 'Pendaftaran online saat ini sedang ditutup di luar jam operasional. Jam pendaftaran online dibuka setiap hari pukul 06.00 - 21.00 WITA. Untuk penanganan medis darurat 24 Jam atau pendaftaran via WhatsApp, silakan hubungi kontak resmi klinik kami.',

            // Display TV Antrean & Pemanggil Suara
            'tv_media_type'         => 'slideshow',
            'tv_video_url'          => '',
            'tv_youtube_id'         => 'dQw4w9WgXcQ',
            'voice_gender'          => 'female',
            'voice_chime_type'      => 'hospital_2tone',
            'voice_rate'            => '0.85',
            'voice_pitch'           => '1.0',
            'voice_volume'          => '1.0',

            // Integrasi Login Akun Google (OAuth 2.0)
            'google_login_enabled'  => '0',
            'google_login_mode'     => 'both',
            'google_client_id'      => ''
        ];

        return $cachedSettings[$key] ?? ($defaults[$key] ?? $default);
    }
}

if (!function_exists('clear_setting_cache')) {
    /**
     * Kosongkan cache pengaturan dinamis (berguna saat admin baru saja menyimpan perubahan)
     */
    function clear_setting_cache()
    {
        // Re-trigger static reload next time clinic_setting() is invoked
        clinic_setting('__clear_cache__');
    }
}

if (!function_exists('is_online_registration_open')) {
    /**
     * Memeriksa apakah pendaftaran online saat ini dibuka berdasarkan setting & jam operasional
     */
    function is_online_registration_open()
    {
        $active = clinic_setting('online_registration_active', 'true');
        if ($active === 'false' || $active === '0' || $active === false) {
            return false;
        }

        $openTime  = clinic_setting('online_registration_open_time', '06:00');
        $closeTime = clinic_setting('online_registration_close_time', '21:00');

        if (!empty($openTime) && !empty($closeTime)) {
            $currentTime = date('H:i');
            if ($currentTime < $openTime || $currentTime > $closeTime) {
                return false;
            }
        }

        return true;
    }
}

if (!function_exists('clinic_logo')) {
    /**
     * Dapatkan URL logo resmi klinik
     */
    function clinic_logo()
    {
        $path = clinic_setting('clinic_logo', '');
        if (!empty($path)) {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
                return $path;
            }
            if (file_exists(FCPATH . $path)) {
                return base_url($path);
            }
        }
        return null;
    }
}

if (!function_exists('clinic_stamp')) {
    /**
     * Dapatkan URL stempel resmi klinik (untuk e-resep, surat sakit, rujukan, lab)
     */
    function clinic_stamp()
    {
        $path = clinic_setting('clinic_stamp', '');
        if (!empty($path)) {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
                return $path;
            }
            if (file_exists(FCPATH . $path)) {
                return base_url($path);
            }
        }
        return null;
    }
}

if (!function_exists('clinic_latest_version')) {
    /**
     * Dapatkan versi sistem terkini dari database system_updates
     */
    function clinic_latest_version()
    {
        $info = clinic_latest_update_info();
        return $info ? ($info->version ?? 'v2.10.0') : 'v2.10.0';
    }
}

if (!function_exists('clinic_latest_update_info')) {
    /**
     * Dapatkan objek rilis pembaruan terkini dari database system_updates
     */
    function clinic_latest_update_info()
    {
        static $cachedInfo = null;
        if ($cachedInfo === null) {
            try {
                $db = \Config\Database::connect('default');
                if ($db->tableExists('system_updates')) {
                    // Auto-seed log rilis v2.13.0, v2.14.0 & v2.15.0 otomatis saat sistem pertama kali dibuka setelah deploy
                    $hasV2130 = $db->table('system_updates')->where('version', 'v2.13.0')->countAllResults();
                    if ($hasV2130 === 0 && class_exists(\App\Database\Seeds\UpdateV2130Seeder::class)) {
                        try {
                            ob_start();
                            \Config\Database::seeder()->call(\App\Database\Seeds\UpdateV2130Seeder::class);
                            ob_end_clean();
                        } catch (\Throwable $se) {
                            if (ob_get_level() > 0) {
                                ob_end_clean();
                            }
                        }
                    }

                    $hasV2140 = $db->table('system_updates')->where('version', 'v2.14.0')->countAllResults();
                    if ($hasV2140 === 0 && class_exists(\App\Database\Seeds\UpdateV2140Seeder::class)) {
                        try {
                            ob_start();
                            \Config\Database::seeder()->call(\App\Database\Seeds\UpdateV2140Seeder::class);
                            ob_end_clean();
                        } catch (\Throwable $se) {
                            if (ob_get_level() > 0) {
                                ob_end_clean();
                            }
                        }
                    }

                    $hasV2150 = $db->table('system_updates')->where('version', 'v2.15.0')->countAllResults();
                    if ($hasV2150 === 0 && class_exists(\App\Database\Seeds\UpdateV2150Seeder::class)) {
                        try {
                            ob_start();
                            \Config\Database::seeder()->call(\App\Database\Seeds\UpdateV2150Seeder::class);
                            ob_end_clean();
                        } catch (\Throwable $se) {
                            if (ob_get_level() > 0) {
                                ob_end_clean();
                            }
                        }
                    }

                    $hasV2160 = $db->table('system_updates')->where('version', 'v2.16.0')->countAllResults();
                    if ($hasV2160 === 0 && class_exists(\App\Database\Seeds\UpdateV2160Seeder::class)) {
                        try {
                            ob_start();
                            \Config\Database::seeder()->call(\App\Database\Seeds\UpdateV2160Seeder::class);
                            ob_end_clean();
                        } catch (\Throwable $se) {
                            if (ob_get_level() > 0) {
                                ob_end_clean();
                            }
                        }
                    }

                    $row = $db->table('system_updates')
                              ->where('is_published', 1)
                              ->orderBy('release_date', 'DESC')
                              ->orderBy('id', 'DESC')
                              ->get(1)
                              ->getRow();
                    if ($row) {
                        $cachedInfo = $row;
                    }
                }
            } catch (\Exception $e) {
                // fallback
            }
        }
        return $cachedInfo;
    }
}

if (!function_exists('clinic_favicon')) {
    /**
     * Dapatkan URL favicon resmi klinik
     */
    function clinic_favicon()
    {
        $path = clinic_setting('clinic_favicon', '');
        if (!empty($path)) {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
                return $path;
            }
            if (file_exists(FCPATH . $path)) {
                return base_url($path);
            }
        }
        return null;
    }
}

if (!function_exists('user_avatar')) {
    /**
     * Dapatkan URL foto profil pengguna saat ini atau berdasarkan user_id
     */
    function user_avatar($userId = null)
    {
        if ($userId === null) {
            $userId = session('user_id');
        }
        if (!$userId) {
            return null;
        }

        static $userAvatars = [];
        if (!isset($userAvatars[$userId])) {
            try {
                $db = \Config\Database::connect('default');
                $fields = $db->getFieldNames('users');
                if (in_array('avatar', $fields)) {
                    $user = $db->table('users')->select('avatar')->where('id', $userId)->get()->getRow();
                    $userAvatars[$userId] = $user->avatar ?? null;
                } else {
                    $userAvatars[$userId] = null;
                }
            } catch (\Exception $e) {
                $userAvatars[$userId] = null;
            }
        }

        $avatarPath = $userAvatars[$userId];
        if (!empty($avatarPath) && file_exists(FCPATH . $avatarPath)) {
            return base_url($avatarPath);
        }
        return null;
    }
}

if (!function_exists('current_user_data')) {
    /**
     * Dapatkan objek lengkap data pengguna yang sedang login
     */
    function current_user_data()
    {
        $userId = session('user_id');
        if (!$userId) {
            return null;
        }
        try {
            $db = \Config\Database::connect('default');
            return $db->table('users')
                      ->select('users.*, roles.name as role_name')
                      ->join('roles', 'roles.id = users.role_id')
                      ->where('users.id', $userId)
                      ->get()
                      ->getRow();
        } catch (\Exception $e) {
            return null;
        }
    }
}

if (!function_exists('datatable_server_side')) {
    /**
     * Helper Standar Terpadu DataTables Server-Side Processing (Sesuai Panduan Arsitektur)
     *
     * @param string $tableName Nama tabel utama (contoh: 'patients p' atau 'medicines')
     * @param array $columns Map indeks kolom: [0 => 'p.id', 1 => 'p.no_rm', 2 => 'p.name', ...]
     * @param array $options Konfigurasi tambahan:
     *      - 'select'         => 'p.*, b.name as badge_name'
     *      - 'joins'          => [['table' => 'roles r', 'cond' => 'r.id = p.role_id', 'type' => 'left']]
     *      - 'where'          => ['p.deleted_at' => null] atau string SQL
     *      - 'search_columns' => ['p.no_rm', 'p.name', 'p.nik', 'p.phone']
     *      - 'default_order'  => ['p.id', 'DESC']
     *      - 'row_formatter'  => function($row, $no) { return [$no, ...]; }
     * @return \CodeIgniter\HTTP\ResponseInterface|void
     */
    function datatable_server_side(string $tableName, array $columns, array $options = [])
    {
        // Preserve any session flashdata so background DataTables calls do not discard user messages
        if (session_status() === PHP_SESSION_ACTIVE) {
            $sess = session();
            $keys = $sess->getFlashKeys();
            if (!empty($keys)) {
                $sess->keepFlashdata($keys);
            }
        }

        $request = \Config\Services::request();
        $response = \Config\Services::response();
        $db = \Config\Database::connect('default');

        $draw        = intval($request->getGet('draw') ?? 1);
        $start       = intval($request->getGet('start') ?? 0);
        $length      = intval($request->getGet('length') ?? 10);
        $searchParam = $request->getGet('search');
        $searchValue = trim(is_array($searchParam) ? ($searchParam['value'] ?? '') : '');

        // 1. Sorting Order
        $orderParam = $request->getGet('order');
        $orderColumnIndex = intval(is_array($orderParam) ? ($orderParam[0]['column'] ?? 0) : 0);
        $orderDir = strtolower(is_array($orderParam) ? ($orderParam[0]['dir'] ?? 'desc') : 'desc');
        if (!in_array($orderDir, ['asc', 'desc'])) {
            $orderDir = 'desc';
        }

        $orderColumn = $columns[$orderColumnIndex] ?? ($options['default_order'][0] ?? $columns[0] ?? 'id');
        if (isset($options['default_order']) && !isset($columns[$orderColumnIndex])) {
            $orderColumn = $options['default_order'][0];
            $orderDir = $options['default_order'][1] ?? $orderDir;
        }

        // 2. Base Builder for Counting Total Records
        $baseBuilder = $db->table($tableName);
        if (!empty($options['joins'])) {
            foreach ($options['joins'] as $join) {
                $baseBuilder->join($join['table'], $join['cond'], $join['type'] ?? 'left');
            }
        }
        if (!empty($options['where'])) {
            if (is_array($options['where'])) {
                foreach ($options['where'] as $wKey => $wVal) {
                    if (is_int($wKey)) {
                        $baseBuilder->where($wVal, null, false);
                    } else {
                        $baseBuilder->where($wKey, $wVal);
                    }
                }
            } else {
                $baseBuilder->where($options['where'], null, false);
            }
        }
        $totalRecords = $baseBuilder->countAllResults(false);

        // 3. Search Filter
        $searchColumns = $options['search_columns'] ?? [];
        if (!empty($searchValue) && !empty($searchColumns)) {
            $baseBuilder->groupStart();
            foreach ($searchColumns as $idx => $sCol) {
                if ($idx === 0) {
                    $baseBuilder->like($sCol, $searchValue);
                } else {
                    $baseBuilder->orLike($sCol, $searchValue);
                }
            }
            $baseBuilder->groupEnd();
        }

        $totalRecordwithFilter = $baseBuilder->countAllResults(false);

        // 4. Fetch Paginated Records
        if (!empty($options['select'])) {
            $baseBuilder->select($options['select']);
        }
        $baseBuilder->orderBy($orderColumn, $orderDir);
        if (!empty($options['secondary_order'])) {
            $secCol = $options['secondary_order'][0];
            $secDir = $options['secondary_order'][1] ?? $orderDir;
            if ($secCol !== $orderColumn) {
                $baseBuilder->orderBy($secCol, $secDir);
            }
        }
        if ($length > 0) {
            $baseBuilder->limit($length, $start);
        }

        $rows = $baseBuilder->get()->getResultArray();
        $data = [];
        $no = $start + 1;

        $formatter = $options['row_formatter'] ?? null;

        foreach ($rows as $row) {
            if (is_callable($formatter)) {
                $data[] = $formatter((object)$row, $no++);
            } else {
                $item = [$no++];
                foreach ($columns as $c) {
                    $cKey = str_contains($c, '.') ? explode('.', $c)[1] : $c;
                    $item[] = $row[$cKey] ?? '';
                }
                $data[] = $item;
            }
        }

        return $response->setJSON([
            'draw'            => $draw,
            'recordsTotal'    => $totalRecords,
            'recordsFiltered' => $totalRecordwithFilter,
            'data'            => $data
        ]);
    }
}

if (!function_exists('clinic_active_queue_count')) {
    /**
     * Hitung total antrean aktif hari ini (waiting & in_progress)
     */
    function clinic_active_queue_count()
    {
        try {
            $db = \Config\Database::connect('default');
            return $db->table('patient_visits')
                      ->where('visit_date', date('Y-m-d'))
                      ->whereIn('status', ['waiting', 'in_progress'])
                      ->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}

if (!function_exists('landing_page_defaults')) {
    /**
     * Default konfigurasi seluruh section pada Landing Page publik.
     */
    function landing_page_defaults(): array
    {
        return [
            'lp_topbar_visible'        => '1',
            'lp_topbar_badge'          => 'IGD 24 JAM',
            'lp_topbar_satusehat'      => 'SATUSEHAT Kemenkes RI',
            'lp_hero_badge'            => 'Ekosistem Kesehatan & Estetika PT. ARM ERA KORPORAT',
            'lp_hero_title_line1'      => 'Kesehatan & Kecantikan Terpadu,',
            'lp_hero_title_highlight'  => 'Klinik, Derma & Farma Modern',
            'lp_hero_subtitle'         => 'Di bawah naungan PT. ARM ERA KORPORAT, kami menghadirkan layanan kesehatan terintegrasi: Gitria Klinik (Poli & Tindakan Medis), Gitria Derma (Skincare racikan resmi online & offline), dan Gitria Farma (Instalasi Farmasi terpadu).',
            'lp_hero_stat1_val'        => '24 Jam',
            'lp_hero_stat1_label'      => 'Siaga Medis & IGD',
            'lp_hero_stat2_label'      => 'Spesialis & Umum',
            'lp_hero_stat3_val'        => '3 Unit',
            'lp_hero_stat3_label'      => 'Klinik • Derma • Farma',
            'lp_units_visible'         => '1',
            'lp_units_tag'             => 'PT. ARM ERA KORPORAT',
            'lp_units_title'           => '3 Unit Terintegrasi Dalam Satu Ekosistem',
            'lp_units_desc'            => 'Sinergi layanan kesehatan, perawatan kulit klinis, dan farmasi modern untuk memberikan solusi menyeluruh bagi keluarga Anda.',
            'lp_units_items'           => [
                [
                    'name'       => 'GITRIA KLINIK',
                    'subtitle'   => 'Layanan Medis & Poliklinik Terpadu',
                    'desc'       => 'Unit pelayanan kesehatan utama dengan poliklinik umum & spesialis, tindakan medis, laboratorium diagnostik, rawat inap observasi, serta IGD 24 jam.',
                    'highlights' => 'Poliklinik Spesialis & Umum|Tindakan Medis & Lab|IGD 24 Jam & Rawat Inap',
                    'badge'      => 'Unit Layanan Klinik',
                    'icon'       => 'fas fa-hospital-user',
                    'accent'     => '#0B6F68',
                    'cta_text'   => 'Daftar Antrean Poli',
                    'cta_link'   => '#layanan',
                    'active'     => true,
                ],
                [
                    'name'       => 'GITRIA DERMA',
                    'subtitle'   => 'Skincare & Estetika Buatan Sendiri',
                    'desc'       => 'Unit kecantikan dan perawatan kulit dengan formulasi produk skincare racikan sendiri yang aman dan teruji. Melayani pembelian langsung (offline) di klinik maupun pemesanan online.',
                    'highlights' => 'Produk Skincare Buatan Sendiri|Penjualan Online & Offline|Konsultasi Estetika Klinis',
                    'badge'      => 'Unit Skincare & Estetika',
                    'icon'       => 'fas fa-spa',
                    'accent'     => '#D97706',
                    'cta_text'   => 'Konsultasi & Order',
                    'cta_link'   => 'https://api.whatsapp.com/send?text=Halo%20Gitria%20Derma,%20saya%20ingin%20konsultasi%20produk%20skincare.',
                    'active'     => true,
                ],
                [
                    'name'       => 'GITRIA FARMA',
                    'subtitle'   => 'Instalasi Farmasi & Apotek Modern',
                    'desc'       => 'Unit farmasi terintegrasi e-Resep langsung dari ruang dokter, penyediaan obat resmi terjamin keasliannya, konseling apoteker, serta distribusi stok farmasi.',
                    'highlights' => 'Terhubung e-Resep Dokter|Obat Resmi & Teruji BPOM|Konseling Apoteker Profesional',
                    'badge'      => 'Unit Farmasi & Apotek',
                    'icon'       => 'fas fa-prescription-bottle-medical',
                    'accent'     => '#0F766E',
                    'cta_text'   => 'Info Layanan Farmasi',
                    'cta_link'   => '#layanan',
                    'active'     => true,
                ],
            ],
            'lp_layanan_visible'       => '1',
            'lp_layanan_tag'           => 'Fasilitas & Layanan',
            'lp_layanan_title'         => 'Layanan Medis Terintegrasi Modern',
            'lp_layanan_desc'          => 'Pusat kesehatan komprehensif didukung fasilitas mutakhir dan tenaga medis berdedikasi tinggi.',
            'lp_layanan_items'         => [
                [
                    'title'      => 'Poliklinik Spesialis & Umum',
                    'desc'       => 'Pelayanan rawat jalan dokter spesialis penyakit dalam, anak, gigi, dan umum dengan rekam medis digital terintegrasi.',
                    'icon'       => 'fas fa-stethoscope',
                    'bg_color'   => '#ccfbf1',
                    'text_color' => '#0f766e',
                    'active'     => true,
                ],
                [
                    'title'      => 'Instalasi Farmasi E-Resep',
                    'desc'       => 'Resep obat digital langsung terhubung dari ruang dokter ke instalasi farmasi. Cepat, tepat dosis, dan bebas antre lama.',
                    'icon'       => 'fas fa-pills',
                    'bg_color'   => '#e0e7ff',
                    'text_color' => '#4338ca',
                    'active'     => true,
                ],
                [
                    'title'      => 'Laboratorium Diagnostik',
                    'desc'       => 'Pemeriksaan darah lengkap, tes urin, profil lipid, gula darah, dan uji diagnostik akurat standar Kemenkes RI.',
                    'icon'       => 'fas fa-microscope',
                    'bg_color'   => '#fee2e2',
                    'text_color' => '#b91c1c',
                    'active'     => true,
                ],
                [
                    'title'      => 'Rawat Inap & Observasi',
                    'desc'       => 'Ruang observasi dan rawat inap berstandar higienis dengan monitoring tanda vital perawat 24 jam.',
                    'icon'       => 'fas fa-bed-pulse',
                    'bg_color'   => '#fef3c7',
                    'text_color' => '#b45309',
                    'active'     => true,
                ],
                [
                    'title'      => 'Resto Gizi & Diet Medis',
                    'desc'       => 'Penyediaan menu bergizi terukur oleh ahli gizi klinis untuk mendukung pemulihan pasien dan santapan keluarga.',
                    'icon'       => 'fas fa-utensils',
                    'bg_color'   => '#dcfce7',
                    'text_color' => '#15803d',
                    'active'     => true,
                ],
                [
                    'title'      => 'IGD 24 Jam & Homecare',
                    'desc'       => 'Penanganan kegawatdaruratan medis darurat 24 jam setiap hari serta layanan perawat homecare ke rumah pasien.',
                    'icon'       => 'fas fa-truck-medical',
                    'bg_color'   => '#f3e8ff',
                    'text_color' => '#7e22ce',
                    'active'     => true,
                ],
            ],
            'lp_dokter_visible'        => '1',
            'lp_dokter_tag'            => 'Tim Medis Profesional',
            'lp_dokter_title'          => 'Jadwal Praktek Dokter',
            'lp_dokter_desc'           => 'Dokter spesialis dan dokter umum bersertifikat resmi Surat Izin Praktik (SIP) siap memberikan pelayanan medis prima.',
            'lp_artikel_visible'       => '1',
            'lp_artikel_tag'           => 'Informasi & Edukasi',
            'lp_artikel_title'         => 'Artikel & Berita Kesehatan',
            'lp_artikel_desc'          => 'Tips kesehatan terpercaya dan pembaruan informasi layanan dari tim medis kami.',
            'lp_alur_visible'          => '1',
            'lp_alur_tag'              => 'Alur Pelayanan Pasien',
            'lp_alur_title'            => 'Panduan 4 Langkah Pendaftaran Berobat',
            'lp_alur_desc'             => 'Kemudahan pendaftaran mandiri dari rumah untuk pasien baru maupun pasien lama yang telah memiliki Nomor Rekam Medis (No. RM).',
            'lp_alur_items'            => [
                [
                    'num'   => '01',
                    'title' => 'Daftar Mandiri',
                    'desc'  => 'Daftar melalui formulir online di website ini atau lewat Kiosk APM Mandiri saat tiba di klinik.',
                    'icon'  => 'fas fa-laptop-medical',
                ],
                [
                    'num'   => '02',
                    'title' => 'Nomor Antrean & QR',
                    'desc'  => 'Dapatkan tiket nomor antrean digital lengkap dengan estimasi jam pelayanan dokter.',
                    'icon'  => 'fas fa-qrcode',
                ],
                [
                    'num'   => '03',
                    'title' => 'Pemeriksaan Medis',
                    'desc'  => 'Skrining tanda vital oleh perawat, dilanjutkan konsultasi & tindakan medis oleh dokter.',
                    'icon'  => 'fas fa-stethoscope',
                ],
                [
                    'num'   => '04',
                    'title' => 'E-Resep & Kasir',
                    'desc'  => 'Resep otomatis tersalurkan ke Instalasi Farmasi. Pembayaran mudah via Tunai, QRIS, atau Kartu Debit.',
                    'icon'  => 'fas fa-prescription-bottle-medical',
                ],
            ],
            'lp_tarif_visible'         => '1',
            'lp_tarif_tag'             => 'Transparansi Biaya',
            'lp_tarif_title'           => 'Katalog Tarif Layanan & Tindakan',
            'lp_tarif_desc'            => 'Biaya pelayanan terstandar, transparan, dan terjangkau untuk seluruh masyarakat.',
            'lp_gallery_visible'       => '1',
            'lp_gallery_tag'           => 'Galeri Fasilitas',
            'lp_gallery_title'         => 'Suasana Indoor & Outdoor Kami',
            'lp_gallery_desc'          => 'Kenali kenyamanan ruang pelayanan indoor dan area outdoor lingkungan PT. ARM ERA KORPORAT sebelum berkunjung.',
            'lp_gallery_items'         => [
                [
                    'title'     => 'Fasad Gedung Utama PT. ARM ERA KORPORAT',
                    'category'  => 'outdoor',
                    'caption'   => 'Tampak depan gedung terpadu Gitria Klinik, Gitria Derma & Gitria Farma di Kelurahan Brang Biji, Sumbawa Besar.',
                    'image_url' => '',
                    'active'    => true,
                ],
                [
                    'title'     => 'Area Parkir & Akses IGD 24 Jam',
                    'category'  => 'outdoor',
                    'caption'   => 'Akses kendaraan yang luas, ramah kursi roda, dan jalur khusus kegawatdaruratan 24 jam.',
                    'image_url' => '',
                    'active'    => true,
                ],
                [
                    'title'     => 'Lobby & Ruang Tunggu Eksekutif',
                    'category'  => 'indoor',
                    'caption'   => 'Ruang tunggu ber-AC yang bersih, nyaman, dan dilengkapi layar monitor antrean real-time.',
                    'image_url' => '',
                    'active'    => true,
                ],
                [
                    'title'     => 'Ruang Poli & Tindakan Gitria Klinik',
                    'category'  => 'indoor',
                    'caption'   => 'Ruang pemeriksaan dokter umum dan spesialis berstandar higienis dengan rekam medis digital.',
                    'image_url' => '',
                    'active'    => true,
                ],
                [
                    'title'     => 'Showroom & Konsultasi Gitria Derma',
                    'category'  => 'indoor',
                    'caption'   => 'Galeri produk skincare buatan sendiri serta ruang konsultasi perawatan kulit profesional.',
                    'image_url' => '',
                    'active'    => true,
                ],
                [
                    'title'     => 'Instalasi Farmasi Modern Gitria Farma',
                    'category'  => 'indoor',
                    'caption'   => 'Area penyiapan obat e-Resep cepat, penyimpanan terkendali suhu, dan layanan informasi obat.',
                    'image_url' => '',
                    'active'    => true,
                ],
            ],
            'lp_footer_desc'           => 'Unit usaha terintegrasi di bawah PT. ARM ERA KORPORAT: Gitria Klinik (Poliklinik & Tindakan), Gitria Derma (Skincare Online & Offline), serta Gitria Farma (Instalasi Farmasi) di Sumbawa Besar, NTB.',
            'lp_footer_satusehat'      => 'Terintegrasi SATUSEHAT Kemenkes RI',
            'lp_footer_copyright'      => '2026 PT. ARM ERA KORPORAT',
            'lp_wa_greeting'           => 'Halo Admin Gitria Klinik, saya ingin berkonsultasi mengenai layanan medis.',
            'lp_logo_mode'             => 'logo_and_text',
            'lp_logo_shape'            => 'auto',
            'lp_logo_height'           => '42',
            'lp_login_corp_badge'      => 'PT. ARM ERA KORPORAT',
            'lp_login_heading_line1'   => 'Portal Manajemen',
            'lp_login_heading_highlight' => 'Klinik, Derma & Farma',
            'lp_login_subtext'         => 'Sistem informasi terintegrasi untuk operasional harian, Rekam Medis Elektronik (RME), produk skincare, farmasi e-Resep, dan akuntansi.',
            'lp_login_form_title'      => 'Selamat Datang',
            'lp_login_form_subtitle'   => 'Masukkan username dan kata sandi akun petugas Anda.',
            'lp_login_trust_title'     => 'Autentikasi Terproteksi & Terenkripsi',
            'lp_login_trust_desc'      => 'Proteksi Brute-Force, CSRF Token, dan Audit Log Terverifikasi.',
        ];
    }
}

if (!function_exists('ensure_landing_page_settings')) {
    /**
     * Memastikan tabel system_settings dan seluruh default pengaturan Landing Page
     * otomatis tersedia di database saat halaman pertama kali dibuka.
     */
    function ensure_landing_page_settings(): void
    {
        static $ensured = false;
        if ($ensured) {
            return;
        }
        $ensured = true;

        try {
            $db = \Config\Database::connect('default');

            if (!$db->tableExists('system_settings')) {
                $db->query("CREATE TABLE IF NOT EXISTS system_settings (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    setting_group VARCHAR(50) NOT NULL,
                    setting_key VARCHAR(50) NOT NULL UNIQUE,
                    setting_value TEXT NULL,
                    description VARCHAR(255) NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
            }

            $defaults     = landing_page_defaults();
            $existingRows = $db->table('system_settings')
                               ->select('setting_key')
                               ->like('setting_key', 'lp_', 'after')
                               ->get()
                               ->getResult();

            $existingMap = [];
            foreach ($existingRows as $row) {
                $existingMap[$row->setting_key] = true;
            }

            $toInsert = [];
            $now      = date('Y-m-d H:i:s');
            foreach ($defaults as $key => $val) {
                if (isset($existingMap[$key])) {
                    continue;
                }
                $storeVal = is_array($val)
                    ? (json_encode($val, JSON_UNESCAPED_UNICODE) ?: '[]')
                    : (string) $val;

                $toInsert[] = [
                    'setting_group' => 'landing_page',
                    'setting_key'   => $key,
                    'setting_value' => $storeVal,
                    'description'   => 'Landing Page Studio: ' . $key,
                    'created_at'    => $now,
                ];
            }

            if (!empty($toInsert)) {
                $db->table('system_settings')->insertBatch($toInsert);
                clear_setting_cache();
            }
        } catch (\Throwable $e) {
            // Abaikan error DB agar halaman publik tetap dapat dirender dengan nilai default
        }
    }
}

if (!function_exists('landing_page_config')) {
    /**
     * Mengambil konfigurasi Landing Page tergabung dengan default.
     */
    function landing_page_config(): array
    {
        ensure_landing_page_settings();

        $defaults = landing_page_defaults();
        $config   = [];

        foreach ($defaults as $key => $defaultVal) {
            if (is_array($defaultVal)) {
                $raw = clinic_setting($key, '');
                if (is_string($raw) && trim($raw) !== '') {
                    $decoded = json_decode($raw, true);
                    $config[$key] = is_array($decoded) ? $decoded : $defaultVal;
                } else {
                    $config[$key] = $defaultVal;
                }
            } else {
                $val = clinic_setting($key, $defaultVal);
                $config[$key] = ($val === '' && in_array($key, ['lp_topbar_visible', 'lp_units_visible', 'lp_layanan_visible', 'lp_dokter_visible', 'lp_artikel_visible', 'lp_alur_visible', 'lp_tarif_visible', 'lp_gallery_visible'], true))
                    ? $defaultVal
                    : $val;
            }
        }

        return $config;
    }
}
