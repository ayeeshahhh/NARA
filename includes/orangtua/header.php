<?php
declare(strict_types=1);

$user = nara_user();
$activeNav = $activeNav ?? 'home';
$pageTitle = $pageTitle ?? 'NARA — Portal Orang Tua';
$nama = (string) ($user['nama'] ?? 'Adit');
$inisial = (string) ($user['inisial'] ?? 'AD');
$poin = (int) ($user['poin'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=12">
</head>
<body>
<div class="app-shell">
    <header class="topbar">
        <div class="topbar-inner">
            <a href="<?= h(nara_url('home')) ?>" class="brand">
                <span class="brand-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                    </svg>
                </span>
                <span class="brand-text">NARA</span>
                <span class="brand-badge">Portal Orang Tua</span>
            </a>

            <nav class="main-nav" aria-label="Navigasi Utama">
                <a href="<?= h(nara_url('home')) ?>" class="nav-item <?= $activeNav === 'home' ? 'is-active' : '' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 3.172 3 10.757V20a1 1 0 0 0 1 1h5.5v-6.5h5V21H20a1 1 0 0 0 1-1v-9.243L12 3.172Z"/>
                    </svg>
                    <span>HOME</span>
                </a>
                <a href="<?= h(nara_url('pencapaian')) ?>" class="nav-item <?= $activeNav === 'pencapaian' ? 'is-active' : '' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                        <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                        <path d="M4 22h16"/>
                        <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                        <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                        <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                    </svg>
                    <span>PENCAPAIAN</span>
                </a>
                <a href="<?= h(nara_url('kontrol')) ?>" class="nav-item <?= $activeNav === 'kontrol' ? 'is-active' : '' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                    </svg>
                    <span>KONTROL</span>
                </a>
                <a href="<?= h(nara_url('akun')) ?>" class="nav-item <?= $activeNav === 'akun' ? 'is-active' : '' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <span>AKUN</span>
                </a>
            </nav>

            <div class="topbar-actions">
                <a href="<?= h(nara_url('pencapaian')) ?>" class="points-pill" title="Poin siswa yang terhubung">
                    <span class="star" aria-hidden="true">★</span>
                    <span><span class="js-user-points"><?= h(nara_format_poin($poin)) ?></span> Poin</span>
                </a>

                <div class="user-dropdown" data-dropdown>
                    <button type="button" class="user-pill" aria-expanded="false" data-dropdown-toggle>
                        <span class="user-avatar"><?= h($inisial) ?></span>
                        <span class="user-name"><?= h($nama) ?></span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>
                    <div class="dropdown-menu" data-dropdown-menu hidden>
                        <a href="<?= h(nara_url('akun')) ?>" class="dropdown-link">Profil Saya</a>
                        <a href="<?= h(nara_url('pencapaian')) ?>" class="dropdown-link">Pencapaian Siswa</a>
                        <a href="<?= h(nara_url('kontrol')) ?>" class="dropdown-link">Kontrol Siswa</a>
                        <form method="post" action="index.php" class="dropdown-form">
                            <input type="hidden" name="action" value="logout">
                            <button type="submit" class="dropdown-link dropdown-btn is-danger">Keluar Akun</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
