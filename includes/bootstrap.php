<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/mailer.php';

date_default_timezone_set('Asia/Jakarta');

const NARA_DEFAULT_USER = [
    'nama'      => 'Saniyyah',
    'inisial'   => 'SN',
    'peran'     => 'Siswa',
    'kelas'     => 'Kelas 3 SD',
    'jenjang'   => 'Siswa · Kelas 3 SD',
    'email'     => 'siswa@gmail.com',
    'telepon'   => '081234567890',
    'sandi'     => 'niya1234',
    'poin'      => 0,
    'materi'    => 4,
    'kuis'      => 0,
    'target_bintang' => 100,
];

const NARA_DEFAULT_GURU = [
    'nama'      => 'Pak Ahmad',
    'inisial'   => 'PA',
    'peran'     => 'Guru',
    'kelas'     => '',
    'jenjang'   => 'Guru Pendamping',
    'email'     => 'guru@gmail.com',
    'telepon'   => '081234567890',
    'sandi'     => 'guru123',
    'poin'      => 0,
    'materi'    => 5,
    'kuis'      => 0,
    'target_bintang' => 100,
];

const NARA_DEFAULT_ORANGTUA = [
    'nama'                 => 'Orang Tua',
    'inisial'              => 'AD',
    'peran'                => 'Orang Tua',
    'kelas'                => '',
    'jenjang'              => 'Wali Murid / Orang Tua',
    'email'                => 'ortu@gmail.com',
    'telepon'              => '081234567891',
    'sandi'                => 'ortu123',
    'poin'                 => 0,
    'materi'               => 4,
    'kuis'                 => 0,
    'target_bintang'       => 100,
    'linked_student_email' => 'siswa@gmail.com',
];

if (!isset($_SESSION['nara_init'])) {
    $_SESSION['nara_init'] = true;
    $_SESSION['nara_logged_in'] = true;
    $_SESSION['nara_user'] = NARA_DEFAULT_USER;
    $_SESSION['nara_quiz_progress'] = [];
}

function nara_user_email(): string
{
    $user = $_SESSION['nara_user'] ?? NARA_DEFAULT_USER;
    return strtolower(trim((string) ($user['email'] ?? NARA_DEFAULT_USER['email'])));
}

function nara_role_defaults(string $peran): array
{
    if ($peran === 'Guru') {
        return NARA_DEFAULT_GURU;
    }
    if ($peran === 'Orang Tua') {
        return NARA_DEFAULT_ORANGTUA;
    }
    return NARA_DEFAULT_USER;
}

function nara_user(): array
{
    $user = $_SESSION['nara_user'] ?? NARA_DEFAULT_USER;
    $peran = (string) ($user['peran'] ?? 'Siswa');
    $defaults = nara_role_defaults($peran);
    $merged = array_merge($defaults, $user);

    if ($peran === 'Siswa') {
        $email = strtolower(trim((string) ($merged['email'] ?? NARA_DEFAULT_USER['email'])));
        $summary = nara_bermain_summary($email);
        $merged['poin'] = $summary['poin'];
        $merged['kuis'] = $summary['completed_modules'];
    } elseif ($peran === 'Orang Tua') {
        $linkedEmail = nara_parent_linked_student_email($merged);
        $merged['linked_student_email'] = $linkedEmail;
        if ($linkedEmail !== '') {
            $summary = nara_bermain_summary($linkedEmail);
            $merged['poin'] = $summary['poin'];
            $merged['kuis'] = $summary['completed_modules'];
        } else {
            $merged['poin'] = 0;
            $merged['kuis'] = 0;
        }
    }

    return $merged;
}

function nara_is_guru(): bool
{
    return (nara_user()['peran'] ?? 'Siswa') === 'Guru';
}

function nara_is_orangtua(): bool
{
    return (nara_user()['peran'] ?? 'Siswa') === 'Orang Tua';
}

function nara_normalize_student_email(string $email): string
{
    $lower = strtolower(trim($email));
    if ($lower === 'saniyyah@nara.id') {
        return 'siswa@gmail.com';
    }
    return $lower;
}

function nara_parent_linked_student_email(?array $parentUser = null): string
{
    $user = $parentUser ?? ($_SESSION['nara_user'] ?? []);
    if (!is_array($user) || (($user['peran'] ?? '') !== 'Orang Tua')) {
        return '';
    }

    $parentEmail = strtolower(trim((string) ($user['email'] ?? '')));
    $state = nara_shared_state();
    $raw = '';

    if ($parentEmail !== '' && isset($state['accounts'][$parentEmail]) && array_key_exists('linked_student_email', $state['accounts'][$parentEmail])) {
        $raw = (string) $state['accounts'][$parentEmail]['linked_student_email'];
    } elseif (array_key_exists('linked_student_email', $user)) {
        $raw = (string) $user['linked_student_email'];
    } elseif ($parentEmail !== '' && !empty($state['parent_links'][$parentEmail])) {
        $links = (array) $state['parent_links'][$parentEmail];
        $raw = (string) reset($links);
    } elseif ($parentEmail === 'ortu@gmail.com' || $parentEmail === 'ortu@nara.id') {
        $raw = (string) NARA_DEFAULT_ORANGTUA['linked_student_email'];
    }

    $normalized = nara_normalize_student_email($raw);
    if ($normalized === '') {
        return '';
    }

    $accounts = nara_all_accounts();
    $target = $accounts[$normalized] ?? null;
    if (!is_array($target) || (($target['peran'] ?? 'Siswa') !== 'Siswa')) {
        return '';
    }

    return $normalized;
}

function nara_is_logged_in(): bool
{
    return !empty($_SESSION['nara_logged_in']);
}

function nara_state_path(): string
{
    return __DIR__ . '/state.json';
}

function &nara_request_state_cache(): ?array
{
    static $cache = null;
    return $cache;
}

function nara_shared_state(): array
{
    $cache = &nara_request_state_cache();
    if (is_array($cache)) {
        return $cache;
    }

    $default = [
        'nav_locked'                => false,
        'activities_read'           => false,
        'custom_modules'            => [],
        'accounts'                  => [],
        'student_progress_by_email' => [],
        'deleted_students'          => [],
        'parent_links'              => [],
    ];

    $pdo = nara_db();
    if ($pdo instanceof PDO) {
        try {
            $cache = array_merge($default, nara_db_load_state($pdo));
            return $cache;
        } catch (Throwable $e) {
            // Fallback aman ke state.json jika tabel belum siap atau DB sementara bermasalah
        }
    }

    $path = nara_state_path();
    $state = $default;
    if (is_file($path)) {
        $raw = @file_get_contents($path);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        if (is_array($decoded)) {
            $state = array_merge($default, $decoded);
        }
    } elseif (isset($_SESSION['nara_shared']) && is_array($_SESSION['nara_shared'])) {
        $state = array_merge($default, $_SESSION['nara_shared']);
    }

    // Migrasi aman data lama ke akun default siswa@gmail.com saja (tidak dibagi ke akun baru)
    if (empty($state['student_progress_by_email']) && !empty($state['student_progress']) && is_array($state['student_progress'])) {
        $state['student_progress_by_email']['siswa@gmail.com'] = $state['student_progress'];
    }

    $cache = $state;
    return $cache;
}

function nara_save_shared_state(array $state): void
{
    $cache = &nara_request_state_cache();
    $cache = $state;

    $pdo = nara_db();
    if ($pdo instanceof PDO) {
        try {
            nara_db_save_state($pdo, $state);
        } catch (Throwable $e) {
            // Tetap simpan cadangan ke state.json bila penulisan DB gagal
        }
    }

    $_SESSION['nara_shared'] = $state;
    @file_put_contents(
        nara_state_path(),
        json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
    );
}

function nara_nav_locked(): bool
{
    return !empty(nara_shared_state()['nav_locked']);
}

function nara_initials(string $name): string
{
    $name = trim($name);
    if ($name === '') {
        return 'SN';
    }
    $parts = preg_split('/\s+/', $name);
    if (count($parts) >= 2) {
        return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
    }
    // Match "Saniyyah" -> "SN" if single word matching screenshot, else first 2 chars
    if (strcasecmp($name, 'Saniyyah') === 0) {
        return 'SN';
    }
    return strtoupper(substr($name, 0, 2));
}

function nara_greeting(): string
{
    $hour = (int) date('G');
    if ($hour >= 4 && $hour < 11) {
        return 'Selamat Pagi';
    }
    if ($hour >= 11 && $hour < 15) {
        return 'Selamat Siang';
    }
    if ($hour >= 15 && $hour < 18) {
        return 'Selamat Sore';
    }
    return 'Selamat Malam';
}

function nara_format_poin(int $poin): string
{
    return number_format($poin, 0, ',', '.');
}

/**
 * Mengambil peta progres latihan bermain milik satu akun siswa tertentu (berdasarkan email).
 */
function nara_student_progress_map(?string $email = null): array
{
    $targetEmail = $email !== null ? strtolower(trim($email)) : nara_user_email();
    if ($targetEmail === 'saniyyah@nara.id') {
        $targetEmail = 'siswa@gmail.com';
    }

    $byEmail = nara_shared_state()['student_progress_by_email'] ?? [];
    return is_array($byEmail[$targetEmail] ?? null) ? $byEmail[$targetEmail] : [];
}

/**
 * Mengonversi jumlah bintang siswa (0-100) menjadi poin (maksimal 100 poin).
 */
function nara_points_from_stars(int $bintang): int
{
    return min(100, max(0, $bintang));
}

/**
 * Menghitung nilai maksimal per modul bermain agar total seluruh modul tepat 100.
 */
function nara_module_max_points(): int
{
    if (!function_exists('nara_game_modules')) {
        return 25;
    }
    $moduleCount = max(1, count(nara_game_modules()));
    return (int) round(100 / $moduleCount);
}

function nara_stars(int $poin = 0, ?string $email = null): int
{
    if (!function_exists('nara_game_modules')) {
        return (int) floor($poin / 10);
    }

    $modules = nara_game_modules();
    $moduleCount = count($modules);
    if ($moduleCount === 0) {
        return 0;
    }

    $progress = nara_student_progress_map($email);
    $totalModuleScore = 0.0;

    foreach ($modules as $slug => $mod) {
        $questions = $mod['questions'] ?? [];
        $totalQ = count($questions);
        if ($totalQ === 0) {
            continue;
        }
        $solvedQ = 0;
        for ($i = 0; $i < $totalQ; $i++) {
            if (!empty($progress[$slug . ':' . $i])) {
                $solvedQ++;
            }
        }
        $totalModuleScore += ($solvedQ / $totalQ) * 100;
    }

    return min(100, (int) round($totalModuleScore / $moduleCount));
}

function nara_bermain_summary(?string $email = null): array
{
    $modules = function_exists('nara_game_modules') ? nara_game_modules() : [];
    $progress = nara_student_progress_map($email);
    $totalModules = count($modules);
    $completedModules = 0;
    $totalExercises = 0;
    $solvedExercises = 0;

    foreach ($modules as $slug => $mod) {
        $totalQ = count($mod['questions'] ?? []);
        $totalExercises += $totalQ;
        $solvedInMod = 0;
        for ($i = 0; $i < $totalQ; $i++) {
            if (!empty($progress[$slug . ':' . $i])) {
                $solvedInMod++;
            }
        }
        $solvedExercises += $solvedInMod;
        if ($totalQ > 0 && $solvedInMod === $totalQ) {
            $completedModules++;
        }
    }

    $bintang = nara_stars(0, $email);
    return [
        'bintang'           => $bintang,
        'poin'              => nara_points_from_stars($bintang),
        'total_modules'     => $totalModules,
        'completed_modules' => $completedModules,
        'total_exercises'   => $totalExercises,
        'solved_exercises'  => $solvedExercises,
    ];
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function nara_url(string $page, array $params = []): string
{
    $query = array_merge(['page' => $page], $params);
    return 'index.php?' . http_build_query($query);
}

/**
 * Redirect ke halaman NARA tertentu dan hentikan eksekusi.
 */
function nara_redirect(string $page, array $params = []): void
{
    header('Location: ' . nara_url($page, $params));
    exit;
}

/**
 * Dispatcher utama untuk seluruh request POST & AJAX.
 */
function nara_handle_requests(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    $action = (string) ($_POST['action'] ?? '');

    switch ($action) {
        case 'update_profile':
            nara_handle_update_profile();
            break;
        case 'logout':
            nara_handle_logout();
            break;
        case 'login':
            nara_handle_login();
            break;
        case 'register':
            nara_handle_register();
            break;
        case 'verify_register_otp':
            nara_handle_verify_register_otp();
            break;
        case 'resend_register_otp':
            nara_handle_resend_register_otp();
            break;
        case 'cancel_register_otp':
            nara_handle_cancel_register_otp();
            break;
        case 'toggle_nav_lock':
            nara_handle_toggle_nav_lock();
            break;
        case 'check_nav_lock':
            nara_handle_check_nav_lock();
            break;
        case 'mark_activities_read':
            nara_handle_mark_activities_read();
            break;
        case 'create_module':
            nara_handle_create_module();
            break;
        case 'delete_module':
            nara_handle_delete_module();
            break;
        case 'delete_student':
            nara_handle_delete_student();
            break;
        case 'award_points':
            nara_handle_award_points();
            break;
        case 'link_student':
            nara_handle_link_student();
            break;
        case 'unlink_student':
            nara_handle_unlink_student();
            break;
    }
}

/**
 * Memperbarui data profil akun yang sedang masuk.
 */
function nara_names_match(string $a, string $b): bool
{
    $norm = static function (string $val): string {
        $collapsed = trim((string) preg_replace('/\s+/', ' ', $val));
        return function_exists('mb_strtolower') ? mb_strtolower($collapsed, 'UTF-8') : strtolower($collapsed);
    };

    $normA = $norm($a);
    return $normA !== '' && $normA === $norm($b);
}

function nara_handle_update_profile(): void
{
    if (!nara_is_guru() && !nara_is_orangtua() && nara_nav_locked()) {
        $_SESSION['nara_flash_error'] = 'Semua fitur portal siswa sedang dikunci oleh guru.';
        nara_redirect('home');
    }

    $nama    = trim((string) ($_POST['nama'] ?? ''));
    $email   = trim((string) ($_POST['email'] ?? ''));
    $telepon = trim((string) ($_POST['telepon'] ?? ''));
    $sandi   = (string) ($_POST['sandi'] ?? '');
    $kelas   = trim((string) ($_POST['kelas'] ?? ''));
    $peran   = (string) ($_SESSION['nara_user']['peran'] ?? 'Siswa');
    $isSiswa = ($peran === 'Siswa');

    if ($nama === '' || $email === '' || $telepon === '' || $sandi === '' || ($isSiswa && $kelas === '')) {
        $_SESSION['nara_flash_error'] = 'Mohon lengkapi semua kolom data diri.';
        nara_redirect('akun');
    }

    $oldEmail = strtolower(trim((string) ($_SESSION['nara_user']['email'] ?? '')));
    $newEmail = strtolower($email);

    $_SESSION['nara_user']['nama']    = $nama;
    $_SESSION['nara_user']['inisial'] = nara_initials($nama);
    $_SESSION['nara_user']['email']   = $email;
    $_SESSION['nara_user']['telepon'] = $telepon;
    $_SESSION['nara_user']['sandi']   = $sandi;

    $state = nara_shared_state();
    if ($oldEmail !== '' && $oldEmail !== $newEmail) {
        unset($state['accounts'][$oldEmail]);
        if (isset($state['student_progress_by_email'][$oldEmail])) {
            $state['student_progress_by_email'][$newEmail] = $state['student_progress_by_email'][$oldEmail];
            unset($state['student_progress_by_email'][$oldEmail]);
        }
    }
    if ($isSiswa) {
        $_SESSION['nara_user']['kelas']   = $kelas;
        $_SESSION['nara_user']['jenjang'] = 'Siswa · ' . $kelas;

        if (isset($state['accounts']) && is_array($state['accounts'])) {
            foreach ($state['accounts'] as $accEmail => $accData) {
                if (is_array($accData) && ($accData['peran'] ?? '') === 'Orang Tua' && ($accData['linked_student_email'] ?? '') === $oldEmail) {
                    $state['accounts'][$accEmail]['linked_student_email'] = $newEmail;
                    $state['accounts'][$accEmail]['nama'] = $nama;
                    $state['accounts'][$accEmail]['inisial'] = nara_initials($nama);
                    $state['accounts'][$accEmail]['jenjang'] = 'Wali dari ' . $nama;
                }
            }
        }
        if ($oldEmail !== '' && $oldEmail !== $newEmail && isset($state['parent_links']) && is_array($state['parent_links'])) {
            foreach ($state['parent_links'] as $pEmail => $links) {
                if (is_array($links) && in_array($oldEmail, $links, true)) {
                    $state['parent_links'][$pEmail] = [$newEmail];
                }
            }
        }
    }
    $state['accounts'][$newEmail] = nara_user();
    nara_save_shared_state($state);

    $_SESSION['nara_flash'] = 'Data akun berhasil diperbarui!';
    nara_redirect('akun');
}

/**
 * Mengembalikan daftar akun bawaan & akun terdaftar (key: email huruf kecil).
 */
function nara_all_accounts(): array
{
    $defaults = [
        'siswa@gmail.com'  => NARA_DEFAULT_USER,
        'saniyyah@nara.id' => array_merge(NARA_DEFAULT_USER, ['email' => 'saniyyah@nara.id']),
        'guru@gmail.com'   => NARA_DEFAULT_GURU,
        'ahmad@nara.id'    => array_merge(NARA_DEFAULT_GURU, ['email' => 'ahmad@nara.id']),
        'guru@nara.id'     => array_merge(NARA_DEFAULT_GURU, ['email' => 'guru@nara.id']),
        'ortu@gmail.com'   => NARA_DEFAULT_ORANGTUA,
        'ortu@nara.id'     => array_merge(NARA_DEFAULT_ORANGTUA, ['email' => 'ortu@nara.id']),
    ];

    $state = nara_shared_state();
    $registered = $state['accounts'] ?? [];
    if (!is_array($registered)) {
        $registered = [];
    }

    $merged = array_merge($defaults, $registered);
    $deleted = $state['deleted_students'] ?? [];
    if (is_array($deleted)) {
        foreach ($deleted as $delEmail) {
            $delKey = strtolower(trim((string) $delEmail));
            if ($delKey !== '') {
                unset($merged[$delKey]);
            }
        }
    }

    return $merged;
}

/**
 * Mengakhiri sesi login pengguna.
 */
function nara_handle_logout(): void
{
    $_SESSION['nara_logged_in'] = false;
    $_SESSION['nara_quiz_progress'] = [];
    nara_redirect('login');
}

/**
 * Memproses login akun Siswa maupun Guru berdasarkan email & password yang cocok.
 */
function nara_handle_login(): void
{
    $email = trim((string) ($_POST['email'] ?? ''));
    $sandi = (string) ($_POST['sandi'] ?? '');

    if ($email === '' || $sandi === '') {
        $_SESSION['nara_flash_error'] = 'Mohon masukkan email dan password Anda.';
        nara_redirect('login');
    }

    $emailLower = strtolower($email);
    $accounts = nara_all_accounts();
    $account = $accounts[$emailLower] ?? null;

    if (!is_array($account) || !hash_equals((string) ($account['sandi'] ?? ''), $sandi)) {
        $_SESSION['nara_flash_error'] = 'Email atau password salah. Pastikan akun dan kata sandi sesuai.';
        nara_redirect('login');
    }

    $defaults = nara_role_defaults((string) ($account['peran'] ?? 'Siswa'));
    $_SESSION['nara_user'] = array_merge($defaults, $account);

    // Muat progres hanya milik akun ini agar tidak tercampur dengan akun lain
    $progressKey = ($emailLower === 'saniyyah@nara.id') ? 'siswa@gmail.com' : $emailLower;
    $byEmail = nara_shared_state()['student_progress_by_email'] ?? [];
    $_SESSION['nara_quiz_progress'] = is_array($byEmail[$progressKey] ?? null) ? $byEmail[$progressKey] : [];

    $_SESSION['nara_logged_in'] = true;
    nara_redirect('home');
}

/**
 * Menyelesaikan pembuatan akun baru setelah verifikasi Gmail berhasil.
 */
function nara_complete_registration(array $pending): void
{
    $peran              = (string) ($pending['peran'] ?? 'Siswa');
    $isSiswa            = ($peran === 'Siswa');
    $isOrangTua         = ($peran === 'Orang Tua');
    $displayName        = (string) ($pending['nama'] ?? '');
    $kelas              = (string) ($pending['kelas'] ?? '');
    $email              = (string) ($pending['email'] ?? '');
    $emailLower         = strtolower($email);
    $telepon            = (string) ($pending['telepon'] ?? '');
    $sandi              = (string) ($pending['sandi'] ?? '');
    $linkedStudentEmail = (string) ($pending['linked_student_email'] ?? '');

    $jenjangMap = [
        'Siswa'     => 'Siswa · ' . $kelas,
        'Guru'      => 'Guru Pendamping',
        'Orang Tua' => 'Wali dari ' . $displayName,
    ];

    $newAccount = [
        'nama'                 => $displayName,
        'inisial'              => nara_initials($displayName),
        'peran'                => $peran,
        'kelas'                => $isSiswa ? $kelas : '',
        'jenjang'              => $jenjangMap[$peran] ?? ('Siswa · ' . $kelas),
        'email'                => $email,
        'telepon'              => $telepon,
        'sandi'                => $sandi,
        'poin'                 => 0,
        'materi'               => ($isSiswa || $isOrangTua) ? 4 : 5,
        'kuis'                 => 0,
        'target_bintang'       => 100,
        'linked_student_email' => $linkedStudentEmail,
    ];

    $_SESSION['nara_user'] = $newAccount;
    $_SESSION['nara_quiz_progress'] = [];

    $state = nara_shared_state();
    $state['accounts'][$emailLower] = $newAccount;
    if ($isSiswa) {
        $state['student_progress_by_email'][$emailLower] = [];
        if (!empty($state['deleted_students']) && is_array($state['deleted_students'])) {
            $state['deleted_students'] = array_values(array_filter(
                $state['deleted_students'],
                static fn($item): bool => strtolower(trim((string) $item)) !== $emailLower
            ));
        }
    }
    if ($isOrangTua && $linkedStudentEmail !== '') {
        $state['parent_links'][$emailLower] = [$linkedStudentEmail];
    }
    nara_save_shared_state($state);

    nara_db_delete_email_verification($email);
    unset($_SESSION['nara_pending_register'], $_SESSION['nara_register_old']);
    $_SESSION['nara_logged_in'] = true;
    nara_redirect('home');
}

/**
 * Memproses langkah awal pendaftaran: validasi data dan kirim kode verifikasi ke Gmail asli.
 * Setiap akun baru selalu dimulai dari 0 (bintang, poin, kuis, dan progres kosong).
 */
function nara_handle_register(): void
{
    $nama    = trim((string) ($_POST['nama'] ?? ''));
    $telepon = trim((string) ($_POST['telepon'] ?? ''));
    $email   = trim((string) ($_POST['email'] ?? ''));
    $sandi   = (string) ($_POST['sandi'] ?? '');
    $peran        = trim((string) ($_POST['peran'] ?? 'Siswa'));
    $kelas        = trim((string) ($_POST['kelas'] ?? ''));
    $studentEmail = trim((string) ($_POST['student_email'] ?? ''));

    $allowedRoles = ['Siswa', 'Guru', 'Orang Tua'];
    if (!in_array($peran, $allowedRoles, true)) {
        $peran = 'Siswa';
    }

    $_SESSION['nara_register_old'] = [
        'nama'          => $nama,
        'telepon'       => $telepon,
        'email'         => $email,
        'peran'         => $peran,
        'kelas'         => $kelas,
        'student_email' => $studentEmail,
    ];

    $isSiswa = ($peran === 'Siswa');
    $isOrangTua = ($peran === 'Orang Tua');
    if ($nama === '' || $telepon === '' || $email === '' || $sandi === '' || ($isSiswa && $kelas === '') || ($isOrangTua && $studentEmail === '')) {
        if ($isSiswa && $kelas === '') {
            $_SESSION['nara_flash_error'] = 'Mohon isi kelas siswa dan semua kolom pendaftaran.';
        } elseif ($isOrangTua && $studentEmail === '') {
            $_SESSION['nara_flash_error'] = 'Mohon isi nama anak, email anak, nomor telepon orang tua, email login, dan password.';
        } else {
            $_SESSION['nara_flash_error'] = 'Mohon lengkapi semua kolom pendaftaran.';
        }
        nara_redirect('login', ['mode' => 'register']);
    }

    if (!nara_is_gmail_address($email)) {
        $_SESSION['nara_flash_error'] = 'Gunakan alamat Gmail asli (@gmail.com) yang aktif untuk verifikasi pendaftaran.';
        nara_redirect('login', ['mode' => 'register']);
    }

    $emailLower = strtolower($email);
    $existingAccounts = nara_all_accounts();
    if (isset($existingAccounts[$emailLower])) {
        $_SESSION['nara_flash_error'] = 'Email sudah terdaftar. Silakan masuk atau gunakan email lain.';
        nara_redirect('login', ['mode' => 'register']);
    }

    $linkedStudentEmail = '';
    $verifiedChildName = $nama;
    if ($isOrangTua) {
        $normalizedChild = nara_normalize_student_email($studentEmail);
        $childAcc = $existingAccounts[$normalizedChild] ?? null;
        if (!is_array($childAcc) || (($childAcc['peran'] ?? 'Siswa') !== 'Siswa')) {
            $_SESSION['nara_flash_error'] = 'Verifikasi gagal: Email anak tidak ditemukan sebagai akun siswa terdaftar.';
            nara_redirect('login', ['mode' => 'register']);
        }
        if (!nara_names_match($nama, (string) ($childAcc['nama'] ?? ''))) {
            $_SESSION['nara_flash_error'] = 'Verifikasi gagal: Nama anak tidak sesuai dengan akun siswa untuk email tersebut.';
            nara_redirect('login', ['mode' => 'register']);
        }
        $linkedStudentEmail = $normalizedChild;
        $verifiedChildName = (string) ($childAcc['nama'] ?? $nama);
    }

    $displayName = $isOrangTua ? $verifiedChildName : $nama;
    $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $mailResult = nara_send_gmail_otp($email, $displayName, $otp);

    if (empty($mailResult['ok'])) {
        $_SESSION['nara_flash_error'] = 'Gagal mengirim kode verifikasi ke Gmail: ' . ($mailResult['error'] ?? 'Terjadi kesalahan pengiriman.');
        nara_redirect('login', ['mode' => 'register']);
    }

    $_SESSION['nara_pending_register'] = [
        'nama'                 => $displayName,
        'peran'                => $peran,
        'kelas'                => $isSiswa ? $kelas : '',
        'email'                => $email,
        'email_lower'          => $emailLower,
        'telepon'              => $telepon,
        'sandi'                => $sandi,
        'linked_student_email' => $linkedStudentEmail,
        'otp_hash'             => password_hash($otp, PASSWORD_DEFAULT),
        'expires_at'           => time() + 600,
        'last_sent_at'         => time(),
        'attempts'             => 0,
    ];
    nara_db_upsert_email_verification($_SESSION['nara_pending_register']);

    $_SESSION['nara_flash'] = 'Kode verifikasi 6 digit telah dikirim ke ' . $email . '. Periksa kotak masuk atau folder Spam Gmail Anda.';
    nara_redirect('login', ['mode' => 'register']);
}

/**
 * Memverifikasi kode OTP Gmail dan menyelesaikan pendaftaran akun baru.
 */
function nara_handle_verify_register_otp(): void
{
    $pending = $_SESSION['nara_pending_register'] ?? null;
    if (!is_array($pending) || empty($pending['email']) || empty($pending['otp_hash'])) {
        $_SESSION['nara_flash_error'] = 'Sesi verifikasi Gmail tidak ditemukan. Silakan isi kembali formulir pendaftaran.';
        nara_redirect('login', ['mode' => 'register']);
    }

    if (time() > (int) ($pending['expires_at'] ?? 0)) {
        $_SESSION['nara_flash_error'] = 'Kode verifikasi sudah kedaluwarsa (lebih dari 10 menit). Silakan kirim ulang kode baru.';
        nara_redirect('login', ['mode' => 'register']);
    }

    $attempts = (int) ($pending['attempts'] ?? 0);
    if ($attempts >= 5) {
        $_SESSION['nara_flash_error'] = 'Terlalu banyak percobaan kode salah. Silakan kirim ulang kode verifikasi baru.';
        nara_redirect('login', ['mode' => 'register']);
    }

    $otpCode = preg_replace('/\D+/', '', (string) ($_POST['otp_code'] ?? ''));
    if (strlen($otpCode) !== 6 || !password_verify($otpCode, (string) $pending['otp_hash'])) {
        $attempts++;
        $_SESSION['nara_pending_register']['attempts'] = $attempts;
        nara_db_update_email_verification_attempts((string) $pending['email'], $attempts);
        if ($attempts >= 5) {
            $_SESSION['nara_flash_error'] = 'Kode verifikasi salah 5 kali. Silakan klik Kirim Ulang Kode untuk mendapatkan kode baru.';
        } else {
            $_SESSION['nara_flash_error'] = 'Kode verifikasi tidak cocok. Sisa percobaan: ' . (5 - $attempts) . '.';
        }
        nara_redirect('login', ['mode' => 'register']);
    }

    $emailLower = strtolower((string) $pending['email']);
    $existingAccounts = nara_all_accounts();
    if (isset($existingAccounts[$emailLower])) {
        unset($_SESSION['nara_pending_register']);
        $_SESSION['nara_flash_error'] = 'Email sudah terdaftar. Silakan masuk menggunakan akun tersebut.';
        nara_redirect('login');
    }

    nara_complete_registration($pending);
}

/**
 * Mengirim ulang kode verifikasi OTP ke Gmail pendaftar dengan jeda 60 detik.
 */
function nara_handle_resend_register_otp(): void
{
    $pending = $_SESSION['nara_pending_register'] ?? null;
    if (!is_array($pending) || empty($pending['email'])) {
        $_SESSION['nara_flash_error'] = 'Sesi verifikasi tidak ditemukan. Silakan isi formulir pendaftaran kembali.';
        nara_redirect('login', ['mode' => 'register']);
    }

    $elapsed = time() - (int) ($pending['last_sent_at'] ?? 0);
    if ($elapsed < 60) {
        $_SESSION['nara_flash_error'] = 'Tunggu ' . (60 - $elapsed) . ' detik sebelum mengirim ulang kode verifikasi.';
        nara_redirect('login', ['mode' => 'register']);
    }

    $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $mailResult = nara_send_gmail_otp((string) $pending['email'], (string) ($pending['nama'] ?? ''), $otp);
    if (empty($mailResult['ok'])) {
        $_SESSION['nara_flash_error'] = 'Gagal mengirim ulang kode verifikasi: ' . ($mailResult['error'] ?? 'Terjadi kesalahan pengiriman.');
        nara_redirect('login', ['mode' => 'register']);
    }

    $_SESSION['nara_pending_register']['otp_hash'] = password_hash($otp, PASSWORD_DEFAULT);
    $_SESSION['nara_pending_register']['expires_at'] = time() + 600;
    $_SESSION['nara_pending_register']['last_sent_at'] = time();
    $_SESSION['nara_pending_register']['attempts'] = 0;
    nara_db_upsert_email_verification($_SESSION['nara_pending_register']);

    $_SESSION['nara_flash'] = 'Kode verifikasi baru telah dikirim ulang ke ' . (string) $pending['email'] . '.';
    nara_redirect('login', ['mode' => 'register']);
}

/**
 * Membatalkan langkah OTP agar pendaftar dapat mengubah data atau alamat Gmail.
 */
function nara_handle_cancel_register_otp(): void
{
    $pendingEmail = (string) ($_SESSION['nara_pending_register']['email'] ?? '');
    if ($pendingEmail !== '') {
        nara_db_delete_email_verification($pendingEmail);
    }
    unset($_SESSION['nara_pending_register']);
    nara_redirect('login', ['mode' => 'register']);
}

/**
 * Mengatur status kunci navigasi siswa dari Portal Guru.
 */
function nara_handle_toggle_nav_lock(): void
{
    if (!nara_is_guru()) {
        nara_redirect('home');
    }

    $state = nara_shared_state();
    $locked = isset($_POST['locked'])
        ? ($_POST['locked'] === '1' || $_POST['locked'] === 'true')
        : empty($state['nav_locked']);
    $state['nav_locked'] = $locked;
    nara_save_shared_state($state);

    if (!empty($_POST['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => true, 'nav_locked' => $locked]);
        exit;
    }

    $tab = (string) ($_POST['tab'] ?? 'siswa');
    nara_redirect('kontrol', ['tab' => $tab]);
}

/**
 * Mengembalikan status kunci navigasi siswa dalam format JSON.
 */
function nara_handle_check_nav_lock(): void
{
    header('Content-Type: application/json');
    echo json_encode([
        'ok'         => true,
        'nav_locked' => nara_nav_locked(),
    ]);
    exit;
}

/**
 * Menandai seluruh feed aktivitas guru sebagai sudah dibaca.
 */
function nara_handle_mark_activities_read(): void
{
    if (nara_is_guru()) {
        $state = nara_shared_state();
        $state['activities_read'] = true;
        nara_save_shared_state($state);
    }
    nara_redirect('kontrol', ['tab' => 'aktivitas']);
}

/**
 * Menyimpan modul pembelajaran tambahan yang dibuat guru.
 */
function nara_handle_create_module(): void
{
    if (!nara_is_guru()) {
        nara_redirect('home');
    }

    $title     = trim((string) ($_POST['title'] ?? ''));
    $desc      = trim((string) ($_POST['desc'] ?? ''));
    $itemsJson = (string) ($_POST['items_json'] ?? '[]');
    $rawItems  = json_decode($itemsJson, true);

    if ($title === '') {
        $_SESSION['nara_flash_error'] = 'Mohon masukkan nama modul terlebih dahulu.';
        nara_redirect('kontrol', ['tab' => 'modul']);
    }

    $items = [];
    if (is_array($rawItems)) {
        foreach ($rawItems as $item) {
            if (!is_array($item)) {
                continue;
            }
            $itemName = trim((string) ($item['name'] ?? ''));
            if ($itemName === '') {
                continue;
            }
            $itemType = (($item['type'] ?? 'color') === 'image') ? 'image' : 'color';
            $color = (string) ($item['color'] ?? '#2196F3');
            if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
                $color = '#2196F3';
            }
            $items[] = [
                'type'      => $itemType,
                'name'      => $itemName,
                'color'     => $color,
                'image_url' => trim((string) ($item['image_url'] ?? '')),
            ];
        }
    }

    $baseSlug = trim(strtolower((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $title)), '-');
    if ($baseSlug === '') {
        $baseSlug = 'modul';
    }
    $slug = 'custom-' . $baseSlug . '-' . substr((string) time(), -4);

    $state = nara_shared_state();
    $state['custom_modules'][] = [
        'slug'  => $slug,
        'title' => strtoupper($title),
        'desc'  => $desc !== '' ? $desc : ('Belajar mengenal ' . strtolower($title)),
        'items' => $items,
    ];
    nara_save_shared_state($state);

    $_SESSION['nara_flash'] = 'Modul "' . strtoupper($title) . '" berhasil ditambahkan!';
    nara_redirect('kontrol', ['tab' => 'modul']);
}

/**
 * Menghapus modul tambahan berdasarkan slug.
 */
function nara_handle_delete_module(): void
{
    if (nara_is_guru()) {
        $slug = trim((string) ($_POST['slug'] ?? ''));
        $state = nara_shared_state();
        $state['custom_modules'] = array_values(array_filter(
            $state['custom_modules'] ?? [],
            static fn(array $mod): bool => ($mod['slug'] ?? '') !== $slug
        ));
        nara_save_shared_state($state);
        $_SESSION['nara_flash'] = 'Modul tambahan berhasil dihapus.';
    }
    nara_redirect('kontrol', ['tab' => 'modul']);
}

/**
 * Mencatat progres soal bermain dan memperbarui poin serta bintang siswa.
 */
function nara_handle_award_points(): void
{
    header('Content-Type: application/json');
    if (nara_is_guru() || nara_is_orangtua()) {
        echo json_encode([
            'ok'          => true,
            'poin'        => 0,
            'poin_format' => '0',
            'bintang'     => 0,
            'already'     => false,
            'guru_mode'   => true,
        ]);
        exit;
    }

    if (nara_nav_locked()) {
        http_response_code(403);
        echo json_encode([
            'ok'      => false,
            'locked'  => true,
            'message' => 'Semua fitur portal siswa sedang dikunci oleh guru.',
        ]);
        exit;
    }

    $modul         = (string) ($_POST['modul'] ?? '');
    $soalIndex     = (int) ($_POST['soal_index'] ?? -1);
    $completedQuiz = !empty($_POST['completed_quiz']);

    $key = $modul . ':' . $soalIndex;
    $emailLower = nara_user_email();
    $progressKey = ($emailLower === 'saniyyah@nara.id') ? 'siswa@gmail.com' : $emailLower;

    $progress = nara_student_progress_map($progressKey);
    $alreadyAwarded = !empty($progress[$key]);

    $prevBintang = nara_stars(0, $progressKey);
    $prevPoin    = nara_points_from_stars($prevBintang);

    if (!$alreadyAwarded && $modul !== '' && $soalIndex >= 0) {
        $_SESSION['nara_quiz_progress'][$key] = true;
        $state = nara_shared_state();
        $state['student_progress_by_email'][$progressKey][$key] = true;
        nara_save_shared_state($state);
    }

    $summary      = nara_bermain_summary($progressKey);
    $newBintang   = $summary['bintang'];
    $newPoin      = $summary['poin'];
    $earnedStars  = max(0, $newBintang - $prevBintang);
    $earnedPoints = max(0, $newPoin - $prevPoin);

    $_SESSION['nara_user']['poin'] = $newPoin;
    $_SESSION['nara_user']['kuis'] = $summary['completed_modules'];

    $state = nara_shared_state();
    if (isset($state['accounts'][$progressKey])) {
        $state['accounts'][$progressKey]['poin'] = $newPoin;
        $state['accounts'][$progressKey]['kuis'] = $summary['completed_modules'];
        nara_save_shared_state($state);
    }

    echo json_encode([
        'ok'            => true,
        'poin'          => $newPoin,
        'poin_format'   => nara_format_poin($newPoin),
        'bintang'       => $newBintang,
        'earned_stars'  => $earnedStars,
        'earned_points' => $earnedPoints,
        'already'       => $alreadyAwarded,
    ]);
    exit;
}

/**
 * Menghubungkan akun Orang Tua dengan satu akun Siswa berdasarkan email siswa.
 */
function nara_handle_link_student(): void
{
    $redirectPage = trim((string) ($_POST['redirect_page'] ?? 'akun'));
    if (!in_array($redirectPage, ['akun', 'kontrol', 'pencapaian'], true)) {
        $redirectPage = 'akun';
    }

    if (!nara_is_orangtua()) {
        nara_redirect('home');
    }

    $studentEmailRaw = trim((string) ($_POST['student_email'] ?? ''));
    $studentNameRaw  = trim((string) ($_POST['student_name'] ?? ''));
    if ($studentEmailRaw === '' || $studentNameRaw === '') {
        $_SESSION['nara_flash_error'] = 'Mohon masukkan email anak dan nama anak untuk verifikasi.';
        nara_redirect($redirectPage);
    }

    $studentEmail = nara_normalize_student_email($studentEmailRaw);
    $accounts = nara_all_accounts();
    $targetStudent = $accounts[$studentEmail] ?? null;

    if (!is_array($targetStudent) || (($targetStudent['peran'] ?? 'Siswa') !== 'Siswa')) {
        $_SESSION['nara_flash_error'] = 'Verifikasi gagal: Akun anak dengan email "' . $studentEmailRaw . '" tidak ditemukan.';
        nara_redirect($redirectPage);
    }

    if (!nara_names_match($studentNameRaw, (string) ($targetStudent['nama'] ?? ''))) {
        $_SESSION['nara_flash_error'] = 'Verifikasi gagal: Nama anak tidak sesuai dengan akun siswa untuk email "' . $studentEmailRaw . '".';
        nara_redirect($redirectPage);
    }

    $childName = (string) ($targetStudent['nama'] ?? $studentNameRaw);
    $parentEmail = nara_user_email();
    $_SESSION['nara_user']['nama'] = $childName;
    $_SESSION['nara_user']['inisial'] = nara_initials($childName);
    $_SESSION['nara_user']['jenjang'] = 'Wali dari ' . $childName;
    $_SESSION['nara_user']['linked_student_email'] = $studentEmail;

    $state = nara_shared_state();
    $currentParent = nara_user();
    $currentParent['nama'] = $childName;
    $currentParent['inisial'] = nara_initials($childName);
    $currentParent['jenjang'] = 'Wali dari ' . $childName;
    $currentParent['linked_student_email'] = $studentEmail;
    $state['accounts'][$parentEmail] = $currentParent;
    $state['parent_links'][$parentEmail] = [$studentEmail];
    nara_save_shared_state($state);

    $_SESSION['nara_flash'] = 'Verifikasi berhasil! Akun orang tua terhubung dengan anak "' . $childName . '".';
    nara_redirect($redirectPage);
}

/**
 * Memutuskan tautan akun Siswa dari akun Orang Tua saat ini.
 */
function nara_handle_unlink_student(): void
{
    $redirectPage = trim((string) ($_POST['redirect_page'] ?? 'akun'));
    if (!in_array($redirectPage, ['akun', 'kontrol'], true)) {
        $redirectPage = 'akun';
    }

    if (!nara_is_orangtua()) {
        nara_redirect('home');
    }

    $parentEmail = nara_user_email();
    $_SESSION['nara_user']['linked_student_email'] = '';

    $state = nara_shared_state();
    $currentParent = nara_user();
    $currentParent['linked_student_email'] = '';
    $state['accounts'][$parentEmail] = $currentParent;
    unset($state['parent_links'][$parentEmail]);
    nara_save_shared_state($state);

    $_SESSION['nara_flash'] = 'Tautan akun siswa dilepaskan. Anda dapat menghubungkan akun siswa lain.';
    nara_redirect($redirectPage);
}

/**
 * Menghapus akun siswa dari daftar siswa pada Portal Guru.
 */
function nara_handle_delete_student(): void
{
    if (!nara_is_guru()) {
        nara_redirect('home');
    }

    $studentEmailRaw = trim((string) ($_POST['student_email'] ?? ''));
    if ($studentEmailRaw === '') {
        $_SESSION['nara_flash_error'] = 'Data email siswa tidak valid untuk dihapus.';
        nara_redirect('kontrol', ['tab' => 'siswa']);
    }

    $studentEmail = nara_normalize_student_email($studentEmailRaw);
    $accounts = nara_all_accounts();
    $targetStudent = $accounts[$studentEmail] ?? null;

    if (!is_array($targetStudent) || (($targetStudent['peran'] ?? 'Siswa') !== 'Siswa')) {
        $_SESSION['nara_flash_error'] = 'Siswa tidak ditemukan atau sudah dihapus.';
        nara_redirect('kontrol', ['tab' => 'siswa']);
    }

    $state = nara_shared_state();
    unset($state['accounts'][$studentEmail]);
    unset($state['student_progress_by_email'][$studentEmail]);

    if ($studentEmail === 'siswa@gmail.com') {
        unset($state['accounts']['saniyyah@nara.id']);
        $deleted = is_array($state['deleted_students'] ?? null) ? $state['deleted_students'] : [];
        foreach (['siswa@gmail.com', 'saniyyah@nara.id'] as $defEmail) {
            if (!in_array($defEmail, $deleted, true)) {
                $deleted[] = $defEmail;
            }
        }
        $state['deleted_students'] = $deleted;
    }

    if (isset($state['accounts']) && is_array($state['accounts'])) {
        foreach ($state['accounts'] as $accEmail => $accData) {
            if (is_array($accData) && ($accData['peran'] ?? '') === 'Orang Tua' && nara_normalize_student_email((string) ($accData['linked_student_email'] ?? '')) === $studentEmail) {
                $state['accounts'][$accEmail]['linked_student_email'] = '';
            }
        }
    }
    if (isset($state['parent_links']) && is_array($state['parent_links'])) {
        foreach ($state['parent_links'] as $pEmail => $links) {
            if (is_array($links)) {
                $remaining = array_values(array_filter(
                    $links,
                    static fn($link): bool => nara_normalize_student_email((string) $link) !== $studentEmail
                ));
                if (empty($remaining)) {
                    unset($state['parent_links'][$pEmail]);
                } else {
                    $state['parent_links'][$pEmail] = $remaining;
                }
            }
        }
    }

    nara_save_shared_state($state);

    $_SESSION['nara_flash'] = 'Siswa "' . ($targetStudent['nama'] ?? $studentEmail) . '" berhasil dihapus dari daftar siswa.';
    nara_redirect('kontrol', ['tab' => 'siswa']);
}
