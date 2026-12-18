<?php

declare(strict_types=1);

/**
 * Mengembalikan instance koneksi PDO ke database MySQL nara_db di XAMPP.
 * Mengembalikan null jika ekstensi pdo_mysql belum aktif atau server MySQL tidak dapat dijangkau.
 */
function nara_db(): ?PDO
{
    static $attempted = false;
    static $pdo = null;

    if ($attempted) {
        return $pdo;
    }
    $attempted = true;

    if (!extension_loaded('pdo_mysql')) {
        return null;
    }

    $configPath = __DIR__ . '/db_config.php';
    $config = is_file($configPath) ? require $configPath : [];
    if (!is_array($config)) {
        $config = [];
    }

    $host     = (string) ($config['host'] ?? '127.0.0.1');
    $port     = (int) ($config['port'] ?? 3306);
    $database = (string) ($config['database'] ?? 'nara_db');
    $username = (string) ($config['username'] ?? 'root');
    $password = (string) ($config['password'] ?? '');
    $charset  = (string) ($config['charset'] ?? 'utf8mb4');

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $database, $charset);

    try {
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 3,
        ]);
    } catch (Throwable $e) {
        $pdo = null;
    }

    return $pdo;
}

/**
 * Daftar email akun bawaan yang memiliki definisi fallback di bootstrap.php.
 */
function nara_db_builtin_account_defaults(string $emailLower): ?array
{
    $map = [
        'siswa@gmail.com'  => NARA_DEFAULT_USER,
        'saniyyah@nara.id' => array_merge(NARA_DEFAULT_USER, ['email' => 'saniyyah@nara.id']),
        'guru@gmail.com'   => NARA_DEFAULT_GURU,
        'ahmad@nara.id'    => array_merge(NARA_DEFAULT_GURU, ['email' => 'ahmad@nara.id']),
        'guru@nara.id'     => array_merge(NARA_DEFAULT_GURU, ['email' => 'guru@nara.id']),
        'ortu@gmail.com'   => NARA_DEFAULT_ORANGTUA,
        'ortu@nara.id'     => array_merge(NARA_DEFAULT_ORANGTUA, ['email' => 'ortu@nara.id']),
    ];

    return $map[$emailLower] ?? null;
}

/**
 * Menyisipkan atau memperbarui satu baris pengguna di tabel `users` dan mengembalikan ID-nya.
 */
function nara_db_upsert_user(PDO $pdo, array $account, int $isDeleted = 0, int $isVerified = 1): int
{
    $clamp = static function (string $val, int $maxLen): string {
        if (function_exists('mb_substr')) {
            return mb_substr($val, 0, $maxLen, 'UTF-8');
        }
        return substr($val, 0, $maxLen);
    };

    $email = $clamp(strtolower(trim((string) ($account['email'] ?? ''))), 191);
    if ($email === '') {
        return 0;
    }

    $peran = (string) ($account['peran'] ?? 'Siswa');
    if (!in_array($peran, ['Siswa', 'Guru', 'Orang Tua'], true)) {
        $peran = 'Siswa';
    }

    $nama = $clamp(trim((string) ($account['nama'] ?? 'Pengguna')), 120);
    $inisial = $clamp(trim((string) ($account['inisial'] ?? nara_initials($nama))), 10);
    $kelas = $clamp((string) ($account['kelas'] ?? ''), 50);
    $jenjang = $clamp((string) ($account['jenjang'] ?? ($peran === 'Siswa' ? 'Siswa · ' . $kelas : $peran)), 120);
    $telepon = $clamp((string) ($account['telepon'] ?? ''), 30);
    $sandi = $clamp((string) ($account['sandi'] ?? ''), 255);
    $poin = max(0, (int) ($account['poin'] ?? 0));
    $materi = max(0, (int) ($account['materi'] ?? (($peran === 'Guru') ? 5 : 4)));
    $kuis = max(0, (int) ($account['kuis'] ?? 0));
    $targetBintang = max(1, (int) ($account['target_bintang'] ?? 100));

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $existingId = $stmt->fetchColumn();

    if ($existingId !== false) {
        $upd = $pdo->prepare(
            'UPDATE users
             SET nama = :nama,
                 inisial = :inisial,
                 peran = :peran,
                 kelas = :kelas,
                 jenjang = :jenjang,
                 telepon = :telepon,
                 sandi = :sandi,
                 poin = :poin,
                 materi = :materi,
                 kuis = :kuis,
                 target_bintang = :target_bintang,
                 is_verified = :is_verified,
                 is_deleted = :is_deleted
             WHERE id = :id'
        );
        $upd->execute([
            ':nama'           => $nama,
            ':inisial'        => $inisial,
            ':peran'          => $peran,
            ':kelas'          => $kelas,
            ':jenjang'        => $jenjang,
            ':telepon'        => $telepon,
            ':sandi'          => $sandi,
            ':poin'           => $poin,
            ':materi'         => $materi,
            ':kuis'           => $kuis,
            ':target_bintang' => $targetBintang,
            ':is_verified'    => $isVerified,
            ':is_deleted'     => $isDeleted,
            ':id'             => (int) $existingId,
        ]);
        return (int) $existingId;
    }

    $ins = $pdo->prepare(
        'INSERT INTO users
         (email, nama, inisial, peran, kelas, jenjang, telepon, sandi, poin, materi, kuis, target_bintang, is_verified, is_deleted)
         VALUES
         (:email, :nama, :inisial, :peran, :kelas, :jenjang, :telepon, :sandi, :poin, :materi, :kuis, :target_bintang, :is_verified, :is_deleted)'
    );
    $ins->execute([
        ':email'          => $email,
        ':nama'           => $nama,
        ':inisial'        => $inisial,
        ':peran'          => $peran,
        ':kelas'          => $kelas,
        ':jenjang'        => $jenjang,
        ':telepon'        => $telepon,
        ':sandi'          => $sandi,
        ':poin'           => $poin,
        ':materi'         => $materi,
        ':kuis'           => $kuis,
        ':target_bintang' => $targetBintang,
        ':is_verified'    => $isVerified,
        ':is_deleted'     => $isDeleted,
    ]);

    return (int) $pdo->lastInsertId();
}

/**
 * Memigrasikan data awal dari includes/state.json ke nara_db satu kali saat tabel `users` masih kosong.
 */
function nara_db_seed_from_json_if_needed(PDO $pdo): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    $flagStmt = $pdo->prepare("SELECT setting_value FROM app_settings WHERE setting_key = 'migrated_from_state_json' LIMIT 1");
    $flagStmt->execute();
    if ($flagStmt->fetchColumn() === '1') {
        return;
    }

    $userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($userCount === 0) {
        $stateToSeed = [
            'nav_locked'                => false,
            'activities_read'           => false,
            'custom_modules'            => [],
            'accounts'                  => [],
            'student_progress_by_email' => [],
            'deleted_students'          => [],
            'parent_links'              => [],
        ];

        $jsonPath = __DIR__ . '/state.json';
        if (is_file($jsonPath)) {
            $raw = @file_get_contents($jsonPath);
            $decoded = is_string($raw) ? json_decode($raw, true) : null;
            if (is_array($decoded)) {
                if (empty($decoded['student_progress_by_email']) && !empty($decoded['student_progress']) && is_array($decoded['student_progress'])) {
                    $decoded['student_progress_by_email']['siswa@gmail.com'] = $decoded['student_progress'];
                }
                $stateToSeed = array_merge($stateToSeed, $decoded);
            }
        }

        // Pastikan akun bawaan (Siswa, Guru, Orang Tua) ikut tercatat di tabel `users`
        $deletedSeed = array_map('strtolower', (array) ($stateToSeed['deleted_students'] ?? []));
        foreach ([
            'siswa@gmail.com' => NARA_DEFAULT_USER,
            'guru@gmail.com'  => NARA_DEFAULT_GURU,
            'ortu@gmail.com'  => NARA_DEFAULT_ORANGTUA,
        ] as $defEmail => $defAcc) {
            if (!isset($stateToSeed['accounts'][$defEmail]) && !in_array($defEmail, $deletedSeed, true)) {
                $stateToSeed['accounts'][$defEmail] = $defAcc;
            }
        }
        if (empty($stateToSeed['parent_links']['ortu@gmail.com']) && !in_array('siswa@gmail.com', $deletedSeed, true)) {
            $stateToSeed['parent_links']['ortu@gmail.com'] = ['siswa@gmail.com'];
        }

        nara_db_save_state($pdo, $stateToSeed);
    }

    $markStmt = $pdo->prepare(
        "INSERT INTO app_settings (setting_key, setting_value)
         VALUES ('migrated_from_state_json', '1')
         ON DUPLICATE KEY UPDATE setting_value = '1'"
    );
    $markStmt->execute();
}

/**
 * Membaca seluruh state aplikasi dari database nara_db ke format array yang kompatibel dengan NARA.
 */
function nara_db_load_state(PDO $pdo): array
{
    nara_db_seed_from_json_if_needed($pdo);

    $state = [
        'nav_locked'                => false,
        'activities_read'           => false,
        'custom_modules'            => [],
        'accounts'                  => [],
        'student_progress_by_email' => [],
        'deleted_students'          => [],
        'parent_links'              => [],
    ];

    // 1. app_settings
    $settingsStmt = $pdo->query('SELECT setting_key, setting_value FROM app_settings');
    foreach ($settingsStmt->fetchAll() as $row) {
        $key = (string) ($row['setting_key'] ?? '');
        $val = (string) ($row['setting_value'] ?? '');
        if ($key === 'nav_locked') {
            $state['nav_locked'] = ($val === '1' || $val === 'true');
        } elseif ($key === 'activities_read') {
            $state['activities_read'] = ($val === '1' || $val === 'true');
        }
    }

    // 2. users
    $usersStmt = $pdo->query('SELECT * FROM users ORDER BY id ASC');
    $idToEmail = [];
    foreach ($usersStmt->fetchAll() as $row) {
        $emailLower = strtolower(trim((string) ($row['email'] ?? '')));
        if ($emailLower === '') {
            continue;
        }
        $idToEmail[(int) $row['id']] = $emailLower;

        if (!empty($row['is_deleted'])) {
            $state['deleted_students'][] = $emailLower;
            continue;
        }

        $state['accounts'][$emailLower] = [
            'nama'                 => (string) $row['nama'],
            'inisial'              => (string) $row['inisial'],
            'peran'                => (string) $row['peran'],
            'kelas'                => (string) $row['kelas'],
            'jenjang'              => (string) $row['jenjang'],
            'email'                => $emailLower,
            'telepon'              => (string) $row['telepon'],
            'sandi'                => (string) $row['sandi'],
            'poin'                 => (int) $row['poin'],
            'materi'               => (int) $row['materi'],
            'kuis'                 => (int) $row['kuis'],
            'target_bintang'       => (int) $row['target_bintang'],
            'linked_student_email' => '',
        ];
    }

    // 3. parent_student_links
    $linksStmt = $pdo->query(
        'SELECT p.email AS parent_email, s.email AS student_email
         FROM parent_student_links psl
         INNER JOIN users p ON p.id = psl.parent_user_id AND p.is_deleted = 0
         INNER JOIN users s ON s.id = psl.student_user_id AND s.is_deleted = 0
         ORDER BY psl.id ASC'
    );
    foreach ($linksStmt->fetchAll() as $row) {
        $pEmail = strtolower(trim((string) ($row['parent_email'] ?? '')));
        $sEmail = strtolower(trim((string) ($row['student_email'] ?? '')));
        if ($pEmail === '' || $sEmail === '') {
            continue;
        }
        $state['parent_links'][$pEmail] = [$sEmail];
        if (isset($state['accounts'][$pEmail])) {
            $state['accounts'][$pEmail]['linked_student_email'] = $sEmail;
        }
    }

    // 4. learning_modules + learning_module_items (custom modules)
    $modStmt = $pdo->query('SELECT id, slug, title, description FROM learning_modules WHERE is_builtin = 0 ORDER BY id ASC');
    $modRows = $modStmt->fetchAll();
    if (!empty($modRows)) {
        $itemStmt = $pdo->prepare(
            'SELECT item_type, name, color, image_url
             FROM learning_module_items
             WHERE module_id = :module_id
             ORDER BY sort_order ASC, id ASC'
        );

        foreach ($modRows as $modRow) {
            $itemStmt->execute([':module_id' => (int) $modRow['id']]);
            $items = [];
            foreach ($itemStmt->fetchAll() as $itemRow) {
                $items[] = [
                    'type'      => (($itemRow['item_type'] ?? 'color') === 'image') ? 'image' : 'color',
                    'name'      => (string) ($itemRow['name'] ?? ''),
                    'color'     => (string) ($itemRow['color'] ?? '#2196F3'),
                    'image_url' => (string) ($itemRow['image_url'] ?? ''),
                ];
            }

            $state['custom_modules'][] = [
                'slug'  => (string) $modRow['slug'],
                'title' => (string) $modRow['title'],
                'desc'  => (string) ($modRow['description'] ?? ''),
                'items' => $items,
            ];
        }
    }

    // 5. student_quiz_progress
    $progStmt = $pdo->query(
        'SELECT u.email, p.module_slug, p.soal_index
         FROM student_quiz_progress p
         INNER JOIN users u ON u.id = p.student_user_id AND u.is_deleted = 0
         WHERE p.is_solved = 1'
    );
    foreach ($progStmt->fetchAll() as $row) {
        $emailLower = strtolower(trim((string) ($row['email'] ?? '')));
        $modSlug = (string) ($row['module_slug'] ?? '');
        $soalIdx = (int) ($row['soal_index'] ?? 0);
        if ($emailLower === '' || $modSlug === '') {
            continue;
        }
        $state['student_progress_by_email'][$emailLower][$modSlug . ':' . $soalIdx] = true;
    }

    return $state;
}

/**
 * Menyimpan seluruh state aplikasi ke database nara_db secara atomik.
 */
function nara_db_save_state(PDO $pdo, array $state): void
{
    $startedTx = false;
    if (!$pdo->inTransaction()) {
        $pdo->beginTransaction();
        $startedTx = true;
    }

    try {
        // 1. app_settings
        $setStmt = $pdo->prepare(
            'INSERT INTO app_settings (setting_key, setting_value)
             VALUES (:k, :v)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        $setStmt->execute([':k' => 'nav_locked', ':v' => !empty($state['nav_locked']) ? '1' : '0']);
        $setStmt->execute([':k' => 'activities_read', ':v' => !empty($state['activities_read']) ? '1' : '0']);

        // 2. users (accounts aktif, deleted_students, dan fallback akun bawaan yang memiliki progres/tautan)
        $accounts = is_array($state['accounts'] ?? null) ? $state['accounts'] : [];
        $deletedRaw = is_array($state['deleted_students'] ?? null) ? $state['deleted_students'] : [];
        $deletedMap = [];
        foreach ($deletedRaw as $delEmail) {
            $delKey = strtolower(trim((string) $delEmail));
            if ($delKey !== '') {
                $deletedMap[$delKey] = true;
            }
        }

        $activeEmailSet = [];
        $emailToId = [];

        foreach ($accounts as $emailKey => $acc) {
            if (!is_array($acc)) {
                continue;
            }
            $emailLower = strtolower(trim((string) ($acc['email'] ?? $emailKey)));
            if ($emailLower === '' || isset($deletedMap[$emailLower])) {
                continue;
            }
            $acc['email'] = $emailLower;
            $activeEmailSet[$emailLower] = true;
            $emailToId[$emailLower] = nara_db_upsert_user($pdo, $acc, 0, 1);
        }

        foreach (array_keys($deletedMap) as $delEmail) {
            $fallback = nara_db_builtin_account_defaults($delEmail) ?? [
                'email'   => $delEmail,
                'nama'    => $delEmail,
                'inisial' => nara_initials($delEmail),
                'peran'   => 'Siswa',
                'kelas'   => '',
                'jenjang' => 'Siswa',
                'telepon' => '',
                'sandi'   => '',
            ];
            $emailToId[$delEmail] = nara_db_upsert_user($pdo, $fallback, 1, 1);
        }

        // Pastikan akun bawaan yang disebut dalam progress / parent_links ada di tabel users agar FK valid.
        $progressByEmail = is_array($state['student_progress_by_email'] ?? null) ? $state['student_progress_by_email'] : [];
        $parentLinks = is_array($state['parent_links'] ?? null) ? $state['parent_links'] : [];

        $referencedEmails = array_keys($progressByEmail);
        foreach ($parentLinks as $pEmail => $links) {
            $referencedEmails[] = (string) $pEmail;
            if (is_array($links)) {
                foreach ($links as $sEmail) {
                    $referencedEmails[] = (string) $sEmail;
                }
            }
        }
        foreach ($accounts as $acc) {
            if (is_array($acc) && !empty($acc['linked_student_email'])) {
                $referencedEmails[] = (string) $acc['linked_student_email'];
            }
        }

        foreach ($referencedEmails as $refRaw) {
            $refEmail = strtolower(trim((string) $refRaw));
            if ($refEmail === '' || isset($emailToId[$refEmail]) || isset($deletedMap[$refEmail])) {
                continue;
            }
            $defaultAcc = nara_db_builtin_account_defaults($refEmail);
            if ($defaultAcc !== null) {
                $activeEmailSet[$refEmail] = true;
                $emailToId[$refEmail] = nara_db_upsert_user($pdo, $defaultAcc, 0, 1);
            }
        }

        // Hapus akun non-bawaan yang sudah dihapus permanen dari state.
        $existingUsers = $pdo->query('SELECT id, email FROM users')->fetchAll();
        $delUserStmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
        foreach ($existingUsers as $uRow) {
            $uEmail = strtolower(trim((string) $uRow['email']));
            if (isset($activeEmailSet[$uEmail]) || isset($deletedMap[$uEmail])) {
                continue;
            }
            if (nara_db_builtin_account_defaults($uEmail) === null) {
                $delUserStmt->execute([':id' => (int) $uRow['id']]);
            }
        }

        // 3. parent_student_links
        $desiredPairs = [];
        foreach ($accounts as $emailKey => $acc) {
            if (!is_array($acc) || (($acc['peran'] ?? '') !== 'Orang Tua')) {
                continue;
            }
            $pEmail = strtolower(trim((string) ($acc['email'] ?? $emailKey)));
            $sEmail = strtolower(trim((string) ($acc['linked_student_email'] ?? '')));
            if ($pEmail !== '' && $sEmail !== '' && isset($emailToId[$pEmail], $emailToId[$sEmail]) && !isset($deletedMap[$sEmail])) {
                $desiredPairs[$pEmail] = $sEmail;
            }
        }
        foreach ($parentLinks as $pRaw => $links) {
            $pEmail = strtolower(trim((string) $pRaw));
            if (!is_array($links) || empty($links)) {
                continue;
            }
            $sEmail = strtolower(trim((string) reset($links)));
            if ($pEmail !== '' && $sEmail !== '' && isset($emailToId[$pEmail], $emailToId[$sEmail]) && !isset($deletedMap[$sEmail])) {
                $desiredPairs[$pEmail] = $sEmail;
            }
        }

        $pdo->exec('DELETE FROM parent_student_links');
        $insLink = $pdo->prepare(
            'INSERT INTO parent_student_links (parent_user_id, student_user_id)
             VALUES (:parent_id, :student_id)'
        );
        foreach ($desiredPairs as $pEmail => $sEmail) {
            $insLink->execute([
                ':parent_id'  => $emailToId[$pEmail],
                ':student_id' => $emailToId[$sEmail],
            ]);
        }

        // 4. learning_modules & learning_module_items (custom_modules)
        $customModules = is_array($state['custom_modules'] ?? null) ? $state['custom_modules'] : [];
        $activeModSlugs = [];
        $findModStmt = $pdo->prepare('SELECT id FROM learning_modules WHERE slug = :slug LIMIT 1');
        $insModStmt = $pdo->prepare(
            "INSERT INTO learning_modules (slug, title, description, pill_class, is_builtin)
             VALUES (:slug, :title, :description, 'pill-blue', 0)"
        );
        $updModStmt = $pdo->prepare(
            'UPDATE learning_modules
             SET title = :title, description = :description, is_builtin = 0
             WHERE id = :id'
        );
        $delItemsStmt = $pdo->prepare('DELETE FROM learning_module_items WHERE module_id = :module_id');
        $insItemStmt = $pdo->prepare(
            'INSERT INTO learning_module_items
             (module_id, item_type, code, name, hint, color, emoji, image_url, sort_order)
             VALUES
             (:module_id, :item_type, :code, :name, :hint, :color, :emoji, :image_url, :sort_order)'
        );

        foreach ($customModules as $mod) {
            if (!is_array($mod)) {
                continue;
            }
            $slug = trim((string) ($mod['slug'] ?? ''));
            if ($slug === '') {
                continue;
            }
            $activeModSlugs[$slug] = true;
            $title = (string) ($mod['title'] ?? 'MODUL');
            $desc = (string) ($mod['desc'] ?? '');

            $findModStmt->execute([':slug' => $slug]);
            $modId = $findModStmt->fetchColumn();
            if ($modId !== false) {
                $modId = (int) $modId;
                $updModStmt->execute([
                    ':title'       => $title,
                    ':description' => $desc,
                    ':id'          => $modId,
                ]);
            } else {
                $insModStmt->execute([
                    ':slug'        => $slug,
                    ':title'       => $title,
                    ':description' => $desc,
                ]);
                $modId = (int) $pdo->lastInsertId();
            }

            $delItemsStmt->execute([':module_id' => $modId]);
            $sortOrder = 0;
            foreach (($mod['items'] ?? []) as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $itemName = trim((string) ($item['name'] ?? ''));
                if ($itemName === '') {
                    continue;
                }
                $itemType = (($item['type'] ?? 'color') === 'image') ? 'image' : 'color';
                $code = function_exists('mb_strtoupper') && function_exists('mb_substr')
                    ? mb_strtoupper(mb_substr($itemName, 0, 2))
                    : strtoupper(substr($itemName, 0, 2));
                $insItemStmt->execute([
                    ':module_id'  => $modId,
                    ':item_type'  => $itemType,
                    ':code'       => $code,
                    ':name'       => $itemName,
                    ':hint'       => $itemType === 'image' ? 'Konten gambar & warna latar' : 'Ketuk untuk mendengarkan pengucapan',
                    ':color'      => (string) ($item['color'] ?? '#2196F3'),
                    ':emoji'      => '',
                    ':image_url'  => (string) ($item['image_url'] ?? ''),
                    ':sort_order' => $sortOrder++,
                ]);
            }
        }

        $existingMods = $pdo->query('SELECT id, slug FROM learning_modules WHERE is_builtin = 0')->fetchAll();
        $delModStmt = $pdo->prepare('DELETE FROM learning_modules WHERE id = :id');
        foreach ($existingMods as $mRow) {
            if (!isset($activeModSlugs[(string) $mRow['slug']])) {
                $delModStmt->execute([':id' => (int) $mRow['id']]);
            }
        }

        // 5. student_quiz_progress
        $pdo->exec('DELETE FROM student_quiz_progress');
        $insProg = $pdo->prepare(
            'INSERT INTO student_quiz_progress (student_user_id, module_slug, soal_index, is_solved)
             VALUES (:student_id, :module_slug, :soal_index, 1)'
        );
        foreach ($progressByEmail as $emailRaw => $itemsMap) {
            $emailLower = strtolower(trim((string) $emailRaw));
            if ($emailLower === '' || !isset($emailToId[$emailLower]) || isset($deletedMap[$emailLower]) || !is_array($itemsMap)) {
                continue;
            }
            $studentId = $emailToId[$emailLower];
            foreach ($itemsMap as $key => $solved) {
                if (empty($solved)) {
                    continue;
                }
                $parts = explode(':', (string) $key, 2);
                if (count($parts) !== 2) {
                    continue;
                }
                $modSlug = trim($parts[0]);
                $soalIdx = (int) $parts[1];
                if ($modSlug === '' || $soalIdx < 0) {
                    continue;
                }
                $insProg->execute([
                    ':student_id'  => $studentId,
                    ':module_slug' => $modSlug,
                    ':soal_index'  => $soalIdx,
                ]);
            }
        }

        if ($startedTx) {
            $pdo->commit();
        }
    } catch (Throwable $e) {
        if ($startedTx && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

/**
 * Menyimpan atau memperbarui catatan verifikasi OTP Gmail di tabel `email_verifications`.
 */
function nara_db_upsert_email_verification(array $pending): void
{
    $pdo = nara_db();
    if (!$pdo instanceof PDO) {
        return;
    }

    $email = strtolower(trim((string) ($pending['email'] ?? '')));
    if ($email === '') {
        return;
    }

    try {
        $del = $pdo->prepare('DELETE FROM email_verifications WHERE email = :email');
        $del->execute([':email' => $email]);

        $payload = json_encode([
            'nama'                 => (string) ($pending['nama'] ?? ''),
            'peran'                => (string) ($pending['peran'] ?? 'Siswa'),
            'kelas'                => (string) ($pending['kelas'] ?? ''),
            'telepon'              => (string) ($pending['telepon'] ?? ''),
            'linked_student_email' => (string) ($pending['linked_student_email'] ?? ''),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $ins = $pdo->prepare(
            'INSERT INTO email_verifications (email, pending_payload, otp_hash, attempts, expires_at, last_sent_at)
             VALUES (:email, :payload, :otp_hash, :attempts, :expires_at, :last_sent_at)'
        );
        $ins->execute([
            ':email'        => $email,
            ':payload'      => $payload ?: '{}',
            ':otp_hash'     => (string) ($pending['otp_hash'] ?? ''),
            ':attempts'     => (int) ($pending['attempts'] ?? 0),
            ':expires_at'   => date('Y-m-d H:i:s', (int) ($pending['expires_at'] ?? (time() + 600))),
            ':last_sent_at' => date('Y-m-d H:i:s', (int) ($pending['last_sent_at'] ?? time())),
        ]);
    } catch (Throwable $e) {
        // Tetap aman menggunakan session OTP jika tabel belum tersedia
    }
}

/**
 * Memperbarui jumlah percobaan gagal verifikasi OTP di tabel `email_verifications`.
 */
function nara_db_update_email_verification_attempts(string $email, int $attempts): void
{
    $pdo = nara_db();
    if (!$pdo instanceof PDO) {
        return;
    }

    try {
        $upd = $pdo->prepare('UPDATE email_verifications SET attempts = :attempts WHERE email = :email');
        $upd->execute([
            ':attempts' => $attempts,
            ':email'    => strtolower(trim($email)),
        ]);
    } catch (Throwable $e) {
        // Abaikan jika gagal non-kritis
    }
}

/**
 * Menghapus catatan verifikasi OTP Gmail setelah selesai atau dibatalkan.
 */
function nara_db_delete_email_verification(string $email): void
{
    $pdo = nara_db();
    if (!$pdo instanceof PDO) {
        return;
    }

    try {
        $del = $pdo->prepare('DELETE FROM email_verifications WHERE email = :email');
        $del->execute([':email' => strtolower(trim($email))]);
    } catch (Throwable $e) {
        // Abaikan jika gagal non-kritis
    }
}
