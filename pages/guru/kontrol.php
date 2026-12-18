<?php

declare(strict_types=1);

// Menentukan menu aktif dan tab kontrol yang sedang dibuka.
$activeNav = 'kontrol';
$tab = (string) ($_GET['tab'] ?? 'siswa');
$allowedTabs = ['siswa', 'aktivitas', 'modul', 'analitik'];
if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'siswa';
}

// Mengambil data siswa, aktivitas, modul, dan pengaturan navigasi.
$state          = nara_shared_state();
$navLocked      = !empty($state['nav_locked']);
$activitiesRead = !empty($state['activities_read']);
$students       = nara_guru_students();
$activities     = nara_guru_activities();
$topics         = nara_learning_topics();
$builtinTopics  = array_values(array_filter($topics, static fn(array $t): bool => !empty($t['builtin'])));
$customTopics   = array_values(array_filter($topics, static fn(array $t): bool => empty($t['builtin'])));
$palette        = nara_module_color_palette();

// Mengambil pesan notifikasi dari session.
$flash      = $_SESSION['nara_flash'] ?? '';
$flashError = $_SESSION['nara_flash_error'] ?? '';
unset($_SESSION['nara_flash'], $_SESSION['nara_flash_error']);

// Menentukan judul halaman berdasarkan tab yang dipilih.
$tabTitles = [
    'siswa'     => 'NARA — Kontrol Siswa',
    'aktivitas' => 'NARA — Kontrol (Aktivitas)',
    'modul'     => 'NARA — Kontrol (Kelola Modul)',
    'analitik'  => 'NARA — Analitik Detail Siswa',
];
$pageTitle = $tabTitles[$tab];

// Memanggil header khusus portal guru.
require __DIR__ . '/../../includes/guru/header.php';
?>

<?php if ($tab !== 'analitik'): ?>
    <!-- Menampilkan judul halaman dan pengaturan navigasi siswa. -->
    <div class="kontrol-header">
        <div class="page-header-left">
            <div class="header-circle-badge" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                </svg>
            </div>
            <div>
                <h1 class="page-title">Kontrol Siswa</h1>
                <p class="page-subtitle">Data analitik, aktivitas belajar, dan pengelolaan modul kelas Anda.</p>
            </div>
        </div>

        <div class="card nav-lock-card">
            <div class="nav-lock-left">
                <span class="nav-lock-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                </span>
                <div>
                    <div class="nav-lock-title">Kunci Navigasi Siswa</div>
                    <div class="nav-lock-sub" data-nav-lock-label>
                        <?= $navLocked ? 'Semua fitur portal siswa sedang dikunci' : 'Siswa bebas mengakses semua halaman' ?>
                    </div>
                </div>
            </div>

            <!-- Toggle untuk mengatur akses navigasi siswa. -->
            <label class="switch-toggle" aria-label="Kunci Navigasi Siswa">
                <input
                    type="checkbox"
                    <?= $navLocked ? 'checked' : '' ?>
                    data-nav-lock-toggle
                    data-tab="<?= h($tab) ?>">
                <span class="switch-slider"></span>
            </label>
        </div>
    </div>

    <!-- Menu navigasi untuk berpindah antarhalaman kontrol. -->
    <div class="kontrol-tabs-wrap">
        <nav class="kontrol-tabs" aria-label="Menu Kontrol Siswa">
            <a href="<?= h(nara_url('kontrol', ['tab' => 'siswa'])) ?>" class="kontrol-tab <?= $tab === 'siswa' ? 'is-active' : '' ?>">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                <span>Daftar Siswa</span>
            </a>
            <a href="<?= h(nara_url('kontrol', ['tab' => 'aktivitas'])) ?>" class="kontrol-tab <?= $tab === 'aktivitas' ? 'is-active' : '' ?>">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                    <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                </svg>
                <span>Aktivitas</span>
            </a>
            <a href="<?= h(nara_url('kontrol', ['tab' => 'modul'])) ?>" class="kontrol-tab <?= $tab === 'modul' ? 'is-active' : '' ?>">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" />
                </svg>
                <span>Kelola Modul</span>
            </a>
        </nav>
    </div>
<?php endif; ?>

<!-- Menampilkan notifikasi ketika proses berhasil. -->
<?php if ($flash !== ''): ?>
    <div class="status-banner is-success" style="margin-bottom: 18px;">
        <span>✓</span>
        <span><?= h($flash) ?></span>
    </div>
<?php endif; ?>

<!-- Menampilkan pesan apabila terjadi kesalahan. -->
<?php if ($flashError !== ''): ?>
    <div class="status-banner is-error">
        <span>!</span>
        <span><?= h($flashError) ?></span>
    </div>
<?php endif; ?>

<?php
// Memanggil konten sesuai tab yang sedang dipilih dan menampilkan footer.
require __DIR__ . '/partials/kontrol-' . $tab . '.php';
require __DIR__ . '/../../includes/guru/footer.php';
