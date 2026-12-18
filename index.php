<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/illustrations.php';

nara_handle_requests();

$page = (string) ($_GET['page'] ?? 'register');

if (!nara_is_logged_in() && !in_array($page, ['login', 'register'], true)) {
    $page = 'login';
}

if ($page === 'register') {
    $_GET['mode'] = 'register';
    $page = 'login';
}

if ($page === 'login') {
    require __DIR__ . '/pages/login.php';
} elseif (nara_is_guru()) {
    $guruPages = [
        'home',
        'pembelajaran',
        'huruf-3d',
        'topik',
        'bermain',
        'soal',
        'pencapaian',
        'kontrol',
        'akun',
    ];
    if (!in_array($page, $guruPages, true)) {
        $page = 'home';
    }
    require __DIR__ . '/pages/guru/' . $page . '.php';
} elseif (nara_is_orangtua()) {
    $orangtuaPages = [
        'home',
        'pembelajaran',
        'huruf-3d',
        'topik',
        'bermain',
        'soal',
        'pencapaian',
        'kontrol',
        'akun',
    ];
    if (!in_array($page, $orangtuaPages, true)) {
        $page = 'home';
    }
    require __DIR__ . '/pages/orangtua/' . $page . '.php';
} else {
    $siswaPages = [
        'home',
        'pembelajaran',
        'huruf-3d',
        'topik',
        'bermain',
        'soal',
        'reward',
        'akun',
    ];
    if (!in_array($page, $siswaPages, true)) {
        $page = 'home';
    }

    if (nara_nav_locked()) {
        $page = 'home';
    }

    require __DIR__ . '/pages/siswa/' . $page . '.php';
}
