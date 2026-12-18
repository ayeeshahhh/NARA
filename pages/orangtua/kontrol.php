<?php
declare(strict_types=1);

$activeNav = 'kontrol';
$tab = (string) ($_GET['tab'] ?? 'siswa');
$allowedTabs = ['siswa', 'aktivitas', 'analitik'];
if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'siswa';
}

$students           = nara_parent_linked_students();
$registeredStudents = nara_registered_students();
$activities         = nara_parent_activities($students);

$flash      = $_SESSION['nara_flash'] ?? '';
$flashError = $_SESSION['nara_flash_error'] ?? '';
unset($_SESSION['nara_flash'], $_SESSION['nara_flash_error']);

$tabTitles = [
    'siswa'     => 'NARA — Kontrol Siswa',
    'aktivitas' => 'NARA — Kontrol (Aktivitas)',
    'analitik'  => 'NARA — Analitik Detail Siswa',
];
$pageTitle = $tabTitles[$tab];

require __DIR__ . '/../../includes/orangtua/header.php';
?>

<?php if ($tab !== 'analitik'): ?>
    <div class="page-header">
        <div class="page-header-left">
            <div class="header-circle-badge" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                </svg>
            </div>
            <div>
                <h1 class="page-title">Kontrol Siswa</h1>
                <p class="page-subtitle">Data Analitik &amp; Perkembangan Belajar</p>
            </div>
        </div>
    </div>

    <div class="ortu-kontrol-toolbar">
        <nav class="kontrol-tabs" aria-label="Menu Kontrol Orang Tua">
            <a href="<?= h(nara_url('kontrol', ['tab' => 'siswa'])) ?>" class="kontrol-tab <?= $tab === 'siswa' ? 'is-active' : '' ?>">
                <span>Daftar Siswa</span>
            </a>
            <a href="<?= h(nara_url('kontrol', ['tab' => 'aktivitas'])) ?>" class="kontrol-tab <?= $tab === 'aktivitas' ? 'is-active' : '' ?>">
                <span>Aktivitas</span>
            </a>
        </nav>
    </div>
<?php endif; ?>

<?php if ($flash !== ''): ?>
    <div class="status-banner is-success" style="margin-bottom: 18px;">
        <span>✓</span>
        <span><?= h($flash) ?></span>
    </div>
<?php endif; ?>

<?php if ($flashError !== ''): ?>
    <div class="status-banner is-error" style="margin-bottom: 18px;">
        <span>!</span>
        <span><?= h($flashError) ?></span>
    </div>
<?php endif; ?>

<?php
if ($tab === 'aktivitas') {
    require __DIR__ . '/partials/kontrol-aktivitas.php';
} elseif ($tab === 'analitik') {
    require __DIR__ . '/partials/kontrol-analitik.php';
} else {
    require __DIR__ . '/partials/kontrol-siswa.php';
}

require __DIR__ . '/../../includes/orangtua/footer.php';
