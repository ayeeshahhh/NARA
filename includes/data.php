<?php

declare(strict_types=1);

/**
 * Daftar seluruh topik pembelajaran (bawaan + modul tambahan guru).
 */
function nara_learning_topics(): array
{
    $topics = [
        [
            'slug'    => 'huruf',
            'label'   => 'HURUF',
            'pill'    => 'pill-pink',
            'href'    => nara_url('huruf-3d'),
            'title'   => 'Belajar Huruf 3D',
            'desc'    => 'Belajar mengenal huruf A-Z',
            'builtin' => true,
        ],
        [
            'slug'    => 'angka',
            'label'   => 'ANGKA',
            'pill'    => 'pill-blue',
            'href'    => nara_url('topik', ['topik' => 'angka']),
            'title'   => 'Belajar Angka 3D',
            'desc'    => 'Belajar mengenal angka 3D 0-9',
            'builtin' => true,
        ],
        [
            'slug'    => 'bentuk',
            'label'   => 'BENTUK',
            'pill'    => 'pill-peach',
            'href'    => nara_url('topik', ['topik' => 'bentuk']),
            'title'   => 'Belajar Bentuk 3D',
            'desc'    => 'Belajar mengenal berbagai bentuk 3D',
            'builtin' => true,
        ],
        [
            'slug'    => 'astronomi',
            'label'   => 'ASTRONOMI',
            'pill'    => 'pill-blue',
            'href'    => nara_url('topik', ['topik' => 'astronomi']),
            'title'   => 'Belajar Astronomi 3D',
            'desc'    => 'Belajar mengenal tata surya 3D',
            'builtin' => true,
        ],
        [
            'slug'    => 'buah',
            'label'   => 'BUAH',
            'pill'    => 'pill-pink',
            'href'    => nara_url('topik', ['topik' => 'buah']),
            'title'   => 'Belajar Buah 3D',
            'desc'    => 'Belajar mengenal buah-buahan 3D',
            'builtin' => true,
        ],
    ];

    $customModules = nara_shared_state()['custom_modules'] ?? [];
    foreach ($customModules as $mod) {
        $slug = (string) ($mod['slug'] ?? '');
        if ($slug === '') {
            continue;
        }
        $topics[] = [
            'slug'    => $slug,
            'label'   => strtoupper((string) ($mod['title'] ?? 'MODUL')),
            'pill'    => 'pill-blue',
            'href'    => nara_url('topik', ['topik' => $slug]),
            'title'   => (string) ($mod['title'] ?? 'Modul Baru'),
            'desc'    => (string) ($mod['desc'] ?? 'Modul pembelajaran tambahan'),
            'builtin' => false,
            'items'   => $mod['items'] ?? [],
        ];
    }

    return $topics;
}

/**
 * Detail item materi untuk setiap topik pembelajaran.
 */
function nara_topic_details(): array
{
    $details = [
        'angka' => [
            'title'    => 'BELAJAR ANGKA 3D',
            'subtitle' => 'Putar angka secara 3D dan pilih angka 0–9 untuk mendengarkan pengucapannya.',
            'items'    => [
                ['code' => '1', 'name' => 'Satu', 'hint' => '1 Bintang', 'color' => '#F59E0B', 'emoji' => '⭐'],
                ['code' => '2', 'name' => 'Dua', 'hint' => '2 Apel', 'color' => '#EF4444', 'emoji' => '🍎🍎'],
                ['code' => '3', 'name' => 'Tiga', 'hint' => '3 Balon', 'color' => '#3B82F6', 'emoji' => '🎈🎈🎈'],
                ['code' => '4', 'name' => 'Empat', 'hint' => '4 Buku', 'color' => '#10B981', 'emoji' => '📘📘📘📘'],
                ['code' => '5', 'name' => 'Lima', 'hint' => '5 Bunga', 'color' => '#EC4899', 'emoji' => '🌸🌸🌸🌸🌸'],
                ['code' => '6', 'name' => 'Enam', 'hint' => '6 Pensil', 'color' => '#8B5CF6', 'emoji' => '✏️✏️✏️✏️✏️✏️'],
                ['code' => '7', 'name' => 'Tujuh', 'hint' => '7 Pelangi', 'color' => '#06B6D4', 'emoji' => '🌈'],
                ['code' => '8', 'name' => 'Delapan', 'hint' => '8 Kue', 'color' => '#F97316', 'emoji' => '🧁'],
                ['code' => '9', 'name' => 'Sembilan', 'hint' => '9 Daun', 'color' => '#22C55E', 'emoji' => '🍃'],
                ['code' => '0', 'name' => 'Nol', 'hint' => 'Kosong / Tidak Ada', 'color' => '#64748B', 'emoji' => '⭕'],
            ],
        ],
        'bentuk' => [
            'title'    => 'BELAJAR BENTUK 3D',
            'subtitle' => 'Putar bangun secara 3D dan pilih bentuk untuk mengenal sifat-sifatnya.',
            'items'    => [
                ['code' => '■', 'name' => 'Persegi', 'hint' => 'Memiliki 4 sisi sama panjang', 'color' => '#6366F1', 'emoji' => '🟦'],
                ['code' => '●', 'name' => 'Lingkaran', 'hint' => 'Bulat sempurna tanpa sudut', 'color' => '#F43F5E', 'emoji' => '🔴'],
                ['code' => '▲', 'name' => 'Segitiga', 'hint' => 'Memiliki 3 sisi dan 3 sudut', 'color' => '#F59E0B', 'emoji' => '🔺'],
                ['code' => '▬', 'name' => 'Persegi Panjang', 'hint' => '2 pasang sisi sejajar sama panjang', 'color' => '#10B981', 'emoji' => '🟩'],
                ['code' => '◆', 'name' => 'Belah Ketupat', 'hint' => '4 sisi miring sama panjang', 'color' => '#8B5CF6', 'emoji' => '🔷'],
                ['code' => '★', 'name' => 'Bintang', 'hint' => 'Bentuk bersudut lima yang bersinar', 'color' => '#EAB308', 'emoji' => '⭐'],
            ],
        ],
        'astronomi' => [
            'title'    => 'BELAJAR ASTRONOMI 3D',
            'subtitle' => 'Putar planet dan benda langit secara 3D untuk mengenal tata surya.',
            'items'    => [
                ['code' => '☀️', 'name' => 'Matahari', 'hint' => 'Bintang pusat tata surya kita', 'color' => '#F59E0B', 'emoji' => '☀️'],
                ['code' => '🌍', 'name' => 'Bumi', 'hint' => 'Planet tempat kita tinggal', 'color' => '#0EA5E9', 'emoji' => '🌍'],
                ['code' => '🌙', 'name' => 'Bulan', 'hint' => 'Satelit alami yang mengelilingi Bumi', 'color' => '#64748B', 'emoji' => '🌙'],
                ['code' => '🪐', 'name' => 'Saturnus', 'hint' => 'Planet indah yang memiliki cincin', 'color' => '#D97706', 'emoji' => '🪐'],
                ['code' => '🔴', 'name' => 'Mars', 'hint' => 'Dikenal sebagai Planet Merah', 'color' => '#EF4444', 'emoji' => '🔴'],
                ['code' => '✨', 'name' => 'Bintang', 'hint' => 'Memancarkan cahaya di malam hari', 'color' => '#6366F1', 'emoji' => '✨'],
            ],
        ],
        'buah' => [
            'title'    => 'BELAJAR BUAH 3D',
            'subtitle' => 'Putar buah secara 3D dan klik buah favoritmu untuk mendengar namanya.',
            'items'    => [
                ['code' => '🍎', 'name' => 'Apel', 'hint' => 'Berwarna merah segar dan renyah', 'color' => '#EF4444', 'emoji' => '🍎'],
                ['code' => '🍌', 'name' => 'Pisang', 'hint' => 'Berwarna kuning dan manis', 'color' => '#EAB308', 'emoji' => '🍌'],
                ['code' => '🍊', 'name' => 'Jeruk', 'hint' => 'Kaya akan vitamin C', 'color' => '#F97316', 'emoji' => '🍊'],
                ['code' => '🍇', 'name' => 'Anggur', 'hint' => 'Buah kecil bergerombol ungu', 'color' => '#8B5CF6', 'emoji' => '🍇'],
                ['code' => '🍉', 'name' => 'Semangka', 'hint' => 'Besar, berair, dan menyegarkan', 'color' => '#10B981', 'emoji' => '🍉'],
                ['code' => '🍓', 'name' => 'Stroberi', 'hint' => 'Merah mungil dengan rasa asam manis', 'color' => '#EC4899', 'emoji' => '🍓'],
            ],
        ],
    ];

    $customModules = nara_shared_state()['custom_modules'] ?? [];
    foreach ($customModules as $mod) {
        $slug = (string) ($mod['slug'] ?? '');
        if ($slug === '') {
            continue;
        }
        $mappedItems = [];
        foreach (($mod['items'] ?? []) as $item) {
            $name = (string) ($item['name'] ?? 'Item');
            $color = (string) ($item['color'] ?? '#2196F3');
            $type = (($item['type'] ?? 'color') === 'image') ? 'image' : 'color';
            $imageUrl = (string) ($item['image_url'] ?? '');
            $code = function_exists('mb_strtoupper') && function_exists('mb_substr')
                ? mb_strtoupper(mb_substr($name, 0, 2))
                : strtoupper(substr($name, 0, 2));
            $mappedItems[] = [
                'code'      => $code,
                'name'      => $name,
                'hint'      => $type === 'image' ? 'Konten gambar & warna latar' : 'Ketuk untuk mendengarkan pengucapan',
                'color'     => $color,
                'emoji'     => '',
                'type'      => $type,
                'image_url' => $imageUrl,
                'is_custom' => true,
            ];
        }
        $details[$slug] = [
            'title'    => strtoupper((string) ($mod['title'] ?? 'MODUL TAMBAHAN')) . ' 3D',
            'subtitle' => (string) ($mod['desc'] ?? 'Putar objek materi secara 3D dan ketuk untuk mendengarkan pengucapannya.'),
            'items'    => $mappedItems,
        ];
    }

    return $details;
}

/**
 * Daftar modul kuis interaktif pada menu Bermain.
 * Nilai maksimal tiap modul otomatis menyesuaikan total maksimal 100 poin.
 */
function nara_game_modules(): array
{
    $modules = [
        'melengkapi-huruf' => [
            'slug'        => 'melengkapi-huruf',
            'title'       => 'Melengkapi Huruf',
            'poin'        => 10,
            'poin_label'  => '+10 Poin',
            'pill_class'  => 'pill-pink',
            'box_class'   => 'play-box-pink',
            'desc'        => 'Isi bagian huruf yang kosong untuk menebak kata!',
            'questions'   => [
                [
                    'badge'   => 'Tantangan Seru',
                    'display' => 'B _ K U',
                    'prompt'  => 'Pilih huruf yang tepat untuk melengkapi kata di atas!',
                    'options' => [
                        ['key' => 'A', 'label' => 'U'],
                        ['key' => 'B', 'label' => 'A'],
                        ['key' => 'C', 'label' => 'O'],
                    ],
                    'answer'  => 'A',
                ],
                [
                    'badge'   => 'Tantangan Seru',
                    'display' => 'M E _ A',
                    'prompt'  => 'Pilih huruf yang tepat untuk melengkapi kata benda di kelas!',
                    'options' => [
                        ['key' => 'A', 'label' => 'K'],
                        ['key' => 'B', 'label' => 'J'],
                        ['key' => 'C', 'label' => 'L'],
                    ],
                    'answer'  => 'B',
                ],
                [
                    'badge'   => 'Tantangan Seru',
                    'display' => 'A P _ L',
                    'prompt'  => 'Pilih huruf yang tepat untuk melengkapi nama buah di atas!',
                    'options' => [
                        ['key' => 'A', 'label' => 'I'],
                        ['key' => 'B', 'label' => 'U'],
                        ['key' => 'C', 'label' => 'E'],
                    ],
                    'answer'  => 'C',
                ],
            ],
        ],
        'menulis-kata' => [
            'slug'        => 'menulis-kata',
            'title'       => 'Menulis Kata',
            'poin'        => 15,
            'poin_label'  => '+15 Poin',
            'pill_class'  => 'pill-blue',
            'box_class'   => 'play-box-blue',
            'desc'        => 'Susun huruf acak menjadi kata yang benar!',
            'questions'   => [
                [
                    'badge'   => 'Susun Huruf Acak',
                    'display' => 'L - O - B - A',
                    'prompt'  => 'Susun huruf acak di atas menjadi kata benda yang tepat!',
                    'options' => [
                        ['key' => 'A', 'label' => 'BOLA'],
                        ['key' => 'B', 'label' => 'LABO'],
                        ['key' => 'C', 'label' => 'OBAL'],
                    ],
                    'answer'  => 'A',
                ],
                [
                    'badge'   => 'Susun Huruf Acak',
                    'display' => 'U - R - G - U',
                    'prompt'  => 'Susun huruf acak di atas menjadi kata yang benar!',
                    'options' => [
                        ['key' => 'A', 'label' => 'RUGU'],
                        ['key' => 'B', 'label' => 'GURU'],
                        ['key' => 'C', 'label' => 'URUG'],
                    ],
                    'answer'  => 'B',
                ],
                [
                    'badge'   => 'Susun Huruf Acak',
                    'display' => 'A - P - E - N',
                    'prompt'  => 'Susun huruf acak di atas menjadi kata alat tulis!',
                    'options' => [
                        ['key' => 'A', 'label' => 'APEN'],
                        ['key' => 'B', 'label' => 'NEPA'],
                        ['key' => 'C', 'label' => 'PENA'],
                    ],
                    'answer'  => 'C',
                ],
            ],
        ],
        'mengenal-hewan' => [
            'slug'        => 'mengenal-hewan',
            'title'       => 'Mengenal Hewan',
            'poin'        => 15,
            'poin_label'  => '+15 Poin',
            'pill_class'  => 'pill-peach',
            'box_class'   => 'play-box-peach',
            'desc'        => 'Tebak nama hewan berdasarkan kata pembelajaran!',
            'questions'   => [
                [
                    'badge'   => 'Tebak Hewan',
                    'display' => '🐱 Meong — Suka Ikan',
                    'prompt'  => 'Hewan lucu manakah yang memiliki suara "Meong"?',
                    'options' => [
                        ['key' => 'A', 'label' => 'KUCING'],
                        ['key' => 'B', 'label' => 'KELINCI'],
                        ['key' => 'C', 'label' => 'BEBEK'],
                    ],
                    'answer'  => 'A',
                ],
                [
                    'badge'   => 'Tebak Hewan',
                    'display' => '🐘 Belalai Panjang — Telinga Lebar',
                    'prompt'  => 'Hewan besar apakah yang memiliki belalai panjang?',
                    'options' => [
                        ['key' => 'A', 'label' => 'JERAPAH'],
                        ['key' => 'B', 'label' => 'GAJAH'],
                        ['key' => 'C', 'label' => 'KUDA'],
                    ],
                    'answer'  => 'B',
                ],
                [
                    'badge'   => 'Tebak Hewan',
                    'display' => '🐰 Telinga Panjang — Suka Wortel',
                    'prompt'  => 'Hewan apakah yang suka melompat dan makan wortel?',
                    'options' => [
                        ['key' => 'A', 'label' => 'RUSA'],
                        ['key' => 'B', 'label' => 'KOALA'],
                        ['key' => 'C', 'label' => 'KELINCI'],
                    ],
                    'answer'  => 'C',
                ],
            ],
        ],
        'menebak-warna' => [
            'slug'        => 'menebak-warna',
            'title'       => 'Menebak Warna',
            'poin'        => 10,
            'poin_label'  => '+10 Poin',
            'pill_class'  => 'pill-slate',
            'box_class'   => 'play-box-slate',
            'desc'        => 'Cocokkan warna box dengan namanya secara tepat!',
            'questions'   => [
                [
                    'badge'       => 'Tebak Warna',
                    'display'     => '',
                    'color_swatch' => '#2563EB',
                    'prompt'      => 'Apakah nama warna pada kotak di atas?',
                    'options'     => [
                        ['key' => 'A', 'label' => 'MERAH'],
                        ['key' => 'B', 'label' => 'BIRU'],
                        ['key' => 'C', 'label' => 'HIJAU'],
                    ],
                    'answer'      => 'B',
                ],
                [
                    'badge'       => 'Tebak Warna',
                    'display'     => '',
                    'color_swatch' => '#16A34A',
                    'prompt'      => 'Apakah nama warna pada kotak di atas?',
                    'options'     => [
                        ['key' => 'A', 'label' => 'HIJAU'],
                        ['key' => 'B', 'label' => 'KUNING'],
                        ['key' => 'C', 'label' => 'UNGU'],
                    ],
                    'answer'      => 'A',
                ],
                [
                    'badge'       => 'Tebak Warna',
                    'display'     => '',
                    'color_swatch' => '#F59E0B',
                    'prompt'      => 'Apakah nama warna pada kotak di atas?',
                    'options'     => [
                        ['key' => 'A', 'label' => 'HITAM'],
                        ['key' => 'B', 'label' => 'COKELAT'],
                        ['key' => 'C', 'label' => 'KUNING'],
                    ],
                    'answer'      => 'C',
                ],
            ],
        ],
    ];

    $moduleCount = max(1, count($modules));
    $perModuleMax = (int) round(100 / $moduleCount);
    foreach ($modules as &$mod) {
        $qCount = max(1, count($mod['questions'] ?? []));
        $mod['max_poin'] = $perModuleMax;
        $mod['poin'] = (int) round($perModuleMax / $qCount);
        $mod['poin_label'] = 'Maks. ' . $perModuleMax . ' Poin';
    }
    unset($mod);

    return $modules;
}

/**
 * Palet warna kartu untuk fitur Tambah Item modul guru.
 */
function nara_module_color_palette(): array
{
    return [
        ['hex' => '#EF4444', 'label' => 'Merah'],
        ['hex' => '#4CAF50', 'label' => 'Hijau'],
        ['hex' => '#E91E63', 'label' => 'Merah Muda'],
        ['hex' => '#2196F3', 'label' => 'Biru'],
        ['hex' => '#9C27B0', 'label' => 'Ungu'],
        ['hex' => '#FF9800', 'label' => 'Oranye'],
        ['hex' => '#00BCD4', 'label' => 'Biru Muda'],
        ['hex' => '#FFEB3B', 'label' => 'Kuning'],
        ['hex' => '#795548', 'label' => 'Cokelat'],
        ['hex' => '#607D8B', 'label' => 'Abu-abu'],
    ];
}

/**
 * Membangun data progres & analitik per modul untuk satu akun siswa tertentu.
 */
function nara_build_student_record(string $id, array $account, array $gameModules): array
{
    $email = strtolower(trim((string) ($account['email'] ?? '')));
    $progress = nara_student_progress_map($email);
    $summary = nara_bermain_summary($email);

    $bintang = (int) $summary['bintang'];
    if ($bintang >= 75) {
        $status = 'Aktif Belajar';
        $statusPill = 'pill-blue';
    } elseif ($bintang >= 40) {
        $status = 'Perlu Pendampingan';
        $statusPill = 'pill-peach';
    } elseif ($bintang > 0) {
        $status = 'Sedang Belajar';
        $statusPill = 'pill-blue';
    } else {
        $status = 'Belum Mulai';
        $statusPill = 'pill-slate';
    }

    $paletteMap = [
        'melengkapi-huruf' => ['bar' => '#06529E', 'icon_bg' => '#E5F2FE', 'icon_fg' => '#06529E'],
        'menulis-kata'     => ['bar' => '#F97316', 'icon_bg' => '#FDE5CE', 'icon_fg' => '#9A440E'],
        'mengenal-hewan'   => ['bar' => '#06529E', 'icon_bg' => '#E5F2FE', 'icon_fg' => '#06529E'],
        'menebak-warna'    => ['bar' => '#A62436', 'icon_bg' => '#FBE4E7', 'icon_fg' => '#A62436'],
    ];

    $moduleCount = max(1, count($gameModules));
    $modules = [];
    foreach ($gameModules as $slug => $mod) {
        $totalQ = count($mod['questions'] ?? []);
        $solvedQ = 0;
        for ($i = 0; $i < $totalQ; $i++) {
            if (!empty($progress[$slug . ':' . $i])) {
                $solvedQ++;
            }
        }
        $pct = $totalQ > 0 ? (int) round(($solvedQ / $totalQ) * 100) : 0;
        $starContribution = $totalQ > 0 ? (int) round((($solvedQ / $totalQ) * 100) / $moduleCount) : 0;

        if ($pct === 100) {
            $badge = 'Sempurna';
        } elseif ($pct >= 60) {
            $badge = 'Baik';
        } elseif ($pct > 0) {
            $badge = 'Berlangsung';
        } else {
            $badge = 'Belum Mulai';
        }

        $colors = $paletteMap[$slug] ?? ['bar' => '#06529E', 'icon_bg' => '#E5F2FE', 'icon_fg' => '#06529E'];
        $modules[] = [
            'slug'    => $slug,
            'title'   => $mod['title'],
            'desc'    => $mod['desc'],
            'pct'     => $pct,
            'detail'  => $solvedQ . ' dari ' . $totalQ . ' soal latihan selesai · Kontribusi +' . $starContribution . ' Bintang',
            'badge'   => $badge,
            'bar'     => $colors['bar'],
            'icon_bg' => $colors['icon_bg'],
            'icon_fg' => $colors['icon_fg'],
        ];
    }

    return [
        'id'                => $id,
        'email'             => $email,
        'inisial'           => (string) ($account['inisial'] ?? NARA_DEFAULT_USER['inisial']),
        'nama'              => (string) ($account['nama'] ?? NARA_DEFAULT_USER['nama']),
        'subjudul'          => (string) ($account['jenjang'] ?? NARA_DEFAULT_USER['jenjang']),
        'bintang'           => $bintang,
        'poin'              => (int) $summary['poin'],
        'progres'           => $bintang,
        'solved_exercises'  => (int) $summary['solved_exercises'],
        'total_exercises'   => (int) $summary['total_exercises'],
        'completed_modules' => (int) $summary['completed_modules'],
        'total_modules'     => (int) $summary['total_modules'],
        'status'            => $status,
        'status_pill'       => $statusPill,
        'is_registered'     => true,
        'modules'           => $modules,
    ];
}

/**
 * Data daftar siswa dan progres per modul untuk Portal Guru.
 * Setiap akun siswa terdaftar berdiri sendiri dan terhubung otomatis ke Portal Guru.
 */
function nara_guru_students(): array
{
    return nara_registered_students();
}

/**
 * Daftar feed aktivitas siswa untuk tab Aktivitas di Portal Guru.
 */
function nara_guru_activities(): array
{
    $students = nara_guru_students();
    $activities = [];

    foreach ($students as $stu) {
        $nama = (string) ($stu['nama'] ?? 'Siswa');
        $bintang = (int) ($stu['bintang'] ?? 0);
        $solved = (int) ($stu['solved_exercises'] ?? 0);
        $total = (int) ($stu['total_exercises'] ?? 0);

        if ($bintang > 0) {
            $activities[] = [
                'category'   => 'kuis',
                'icon'       => 'star',
                'title'      => $nama . ' mengumpulkan total ' . $bintang . ' Bintang',
                'desc'       => 'Menyelesaikan ' . $solved . ' dari ' . $total . ' soal latihan modul bermain',
                'badge'      => '+' . $bintang . ' Bintang',
                'badge_pill' => 'pill-peach',
                'time'       => 'Terintegrasi',
                'unread'     => true,
            ];
        }

        foreach (($stu['modules'] ?? []) as $mod) {
            $pct = (int) ($mod['pct'] ?? 0);
            if ($pct <= 0) {
                continue;
            }
            $isComplete = ($pct === 100);
            $activities[] = [
                'category'   => $isComplete ? 'modul' : 'kuis',
                'icon'       => $isComplete ? 'book' : 'quiz',
                'title'      => $nama . ($isComplete ? ' menyelesaikan modul ' : ' mengerjakan latihan ') . $mod['title'],
                'desc'       => (string) ($mod['detail'] ?? ('Progres ' . $pct . '%')),
                'badge'      => $isComplete ? 'Selesai' : 'Berlangsung',
                'badge_pill' => $isComplete ? 'pill-blue' : 'pill-slate',
                'time'       => $pct . '%',
                'unread'     => $isComplete,
            ];
        }
    }

    return $activities;
}

/**
 * Mengembalikan seluruh akun siswa terdaftar (akun bawaan + pendaftar baru) tanpa data dummy.
 */
function nara_registered_students(): array
{
    $allAccounts = nara_all_accounts();
    $gameModules = nara_game_modules();
    $students = [];

    if (isset($allAccounts['siswa@gmail.com']) && (($allAccounts['siswa@gmail.com']['peran'] ?? 'Siswa') === 'Siswa')) {
        $students['saniyyah'] = nara_build_student_record('saniyyah', $allAccounts['siswa@gmail.com'], $gameModules);
    }

    $registered = nara_shared_state()['accounts'] ?? [];
    if (is_array($registered)) {
        foreach ($registered as $emailKey => $acc) {
            if (!is_array($acc) || (($acc['peran'] ?? 'Siswa') !== 'Siswa')) {
                continue;
            }
            $emailLower = strtolower(trim((string) $emailKey));
            if ($emailLower === '' || $emailLower === 'siswa@gmail.com' || $emailLower === 'saniyyah@nara.id') {
                continue;
            }
            if (!isset($allAccounts[$emailLower])) {
                continue;
            }
            $id = 'acc-' . substr(md5($emailLower), 0, 8);
            $students[$id] = nara_build_student_record($id, $acc, $gameModules);
        }
    }

    return $students;
}

/**
 * Mengembalikan data siswa yang terhubung dengan akun Orang Tua saat ini.
 */
function nara_parent_linked_students(?array $parentUser = null): array
{
    $linkedEmail = nara_parent_linked_student_email($parentUser);
    if ($linkedEmail === '') {
        return [];
    }

    $allAccounts = nara_all_accounts();
    $targetAcc = $allAccounts[$linkedEmail] ?? null;
    if (!is_array($targetAcc) || (($targetAcc['peran'] ?? 'Siswa') !== 'Siswa')) {
        return [];
    }

    $id = ($linkedEmail === 'siswa@gmail.com')
        ? 'saniyyah'
        : ('acc-' . substr(md5($linkedEmail), 0, 8));

    return [
        $id => nara_build_student_record($id, $targetAcc, nara_game_modules()),
    ];
}

/**
 * Menghasilkan daftar aktivitas nyata dari progres belajar siswa yang terhubung ke Orang Tua.
 */
function nara_parent_activities(array $linkedStudents): array
{
    $activities = [];

    foreach ($linkedStudents as $stu) {
        $nama = (string) ($stu['nama'] ?? 'Siswa');
        $bintang = (int) ($stu['bintang'] ?? 0);
        $solved = (int) ($stu['solved_exercises'] ?? 0);
        $total = (int) ($stu['total_exercises'] ?? 0);

        if ($bintang > 0) {
            $activities[] = [
                'category'   => 'kuis',
                'icon'       => 'star',
                'title'      => $nama . ' mengumpulkan total ' . $bintang . ' Bintang',
                'desc'       => 'Menyelesaikan ' . $solved . ' dari ' . $total . ' soal latihan modul bermain',
                'badge'      => '+' . $bintang . ' Bintang',
                'badge_pill' => 'pill-peach',
                'time'       => 'Terintegrasi',
                'unread'     => true,
            ];
        }

        foreach (($stu['modules'] ?? []) as $mod) {
            $pct = (int) ($mod['pct'] ?? 0);
            if ($pct <= 0) {
                continue;
            }
            $isComplete = ($pct === 100);
            $activities[] = [
                'category'   => $isComplete ? 'modul' : 'kuis',
                'icon'       => $isComplete ? 'book' : 'quiz',
                'title'      => $nama . ($isComplete ? ' menyelesaikan modul ' : ' mengerjakan latihan ') . $mod['title'],
                'desc'       => (string) ($mod['detail'] ?? ('Progres ' . $pct . '%')),
                'badge'      => $isComplete ? 'Selesai' : 'Berlangsung',
                'badge_pill' => $isComplete ? 'pill-blue' : 'pill-slate',
                'time'       => $pct . '%',
                'unread'     => $isComplete,
            ];
        }
    }

    return $activities;
}
