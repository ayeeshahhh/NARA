<?php
declare(strict_types=1);

$user = nara_user();
$activeNav = $activeNav ?? 'home';
$pageTitle = $pageTitle ?? 'NARA — Portal Siswa';
$poin = (int) ($user['poin'] ?? 960);
$nama = (string) ($user['nama'] ?? 'Saniyyah');
$inisial = (string) ($user['inisial'] ?? 'SN');
$isNavLocked = nara_nav_locked();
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
    <link rel="stylesheet" href="assets/css/style.css?v=13">
</head>
<body>
<div class="app-shell<?= $isNavLocked ? ' is-nav-locked' : '' ?>" data-siswa-portal data-nav-locked="<?= $isNavLocked ? '1' : '0' ?>">
    <header class="topbar">
        <div class="topbar-inner">
            <?php if ($isNavLocked): ?>
                <span class="brand is-locked" aria-disabled="true" title="Portal Siswa dikunci oleh Guru">
                    <span class="brand-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                        </svg>
                    </span>
                    <span class="brand-text">NARA</span>
                    <span class="brand-badge">Portal Siswa</span>
                </span>
            <?php else: ?>
                <a href="<?= h(nara_url('home')) ?>" class="brand">
                    <span class="brand-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                        </svg>
                    </span>
                    <span class="brand-text">NARA</span>
                    <span class="brand-badge">Portal Siswa</span>
                </a>
            <?php endif; ?>

            <nav class="main-nav" aria-label="Navigasi Utama">
                <?php if ($isNavLocked): ?>
                    <span class="nav-item is-locked" aria-disabled="true" title="Navigasi dikunci oleh Guru">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 3.172 3 10.757V20a1 1 0 0 0 1 1h5.5v-6.5h5V21H20a1 1 0 0 0 1-1v-9.243L12 3.172Z"/>
                        </svg>
                        <span>HOME</span>
                        <span class="nav-lock-mini" aria-hidden="true">🔒</span>
                    </span>
                    <span class="nav-item is-locked" aria-disabled="true" title="Navigasi dikunci oleh Guru">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                            <path d="M4 22h16"/>
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                        </svg>
                        <span>REWARD</span>
                        <span class="nav-lock-mini" aria-hidden="true">🔒</span>
                    </span>
                    <span class="nav-item is-locked" aria-disabled="true" title="Navigasi dikunci oleh Guru">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <span>AKUN</span>
                        <span class="nav-lock-mini" aria-hidden="true">🔒</span>
                    </span>
                <?php else: ?>
                    <a href="<?= h(nara_url('home')) ?>" class="nav-item <?= $activeNav === 'home' ? 'is-active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 3.172 3 10.757V20a1 1 0 0 0 1 1h5.5v-6.5h5V21H20a1 1 0 0 0 1-1v-9.243L12 3.172Z"/>
                        </svg>
                        <span>HOME</span>
                    </a>
                    <a href="<?= h(nara_url('reward')) ?>" class="nav-item <?= $activeNav === 'reward' ? 'is-active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                            <path d="M4 22h16"/>
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                        </svg>
                        <span>REWARD</span>
                    </a>
                    <a href="<?= h(nara_url('akun')) ?>" class="nav-item <?= $activeNav === 'akun' ? 'is-active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <span>AKUN</span>
                    </a>
                <?php endif; ?>
            </nav>

            <div class="topbar-actions">
                <?php if ($isNavLocked): ?>
                    <span class="points-pill is-locked" aria-disabled="true" title="Fitur dikunci oleh Guru">
                        <span class="points-star" aria-hidden="true">★</span>
                        <span class="js-user-points"><?= h(nara_format_poin($poin)) ?></span> Poin
                    </span>
                <?php else: ?>
                    <a href="<?= h(nara_url('reward')) ?>" class="points-pill" title="Lihat Bintang & Reward">
                        <span class="points-star" aria-hidden="true">★</span>
                        <span class="js-user-points"><?= h(nara_format_poin($poin)) ?></span> Poin
                    </a>
                <?php endif; ?>

                <div class="user-dropdown" data-dropdown>
                    <button type="button" class="user-pill" aria-expanded="false" data-dropdown-toggle>
                        <span class="user-avatar"><?= h($inisial) ?></span>
                        <span class="user-name"><?= h($nama) ?></span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>
                    <div class="dropdown-menu" data-dropdown-menu hidden>
                        <?php if ($isNavLocked): ?>
                            <span class="dropdown-link is-locked" aria-disabled="true">🔒 Profil Siswa</span>
                            <span class="dropdown-link is-locked" aria-disabled="true">🔒 Reward &amp; Bintang</span>
                        <?php else: ?>
                            <a href="<?= h(nara_url('akun')) ?>" class="dropdown-link">Profil Siswa</a>
                            <a href="<?= h(nara_url('reward')) ?>" class="dropdown-link">Reward &amp; Bintang</a>
                        <?php endif; ?>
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
