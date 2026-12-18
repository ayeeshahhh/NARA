<?php
declare(strict_types=1);

$activeNav = 'pencapaian';
$pageTitle = 'NARA — Pencapaian Siswa';
$linkedStudents = nara_parent_linked_students();
$studentCount = count($linkedStudents);
$totalBintang = array_sum(array_map(static fn (array $s): int => (int) $s['bintang'], $linkedStudents));
$avgProgres = $studentCount > 0
    ? (int) round(array_sum(array_map(static fn (array $s): int => (int) $s['progres'], $linkedStudents)) / $studentCount)
    : 0;

$sortedByStars = array_values($linkedStudents);
usort($sortedByStars, static fn (array $a, array $b): int => ((int) $b['bintang']) <=> ((int) $a['bintang']));
$topStudent = $sortedByStars[0] ?? null;
$topFirstName = $topStudent ? explode(' ', trim((string) $topStudent['nama']))[0] : '-';

require __DIR__ . '/../../includes/orangtua/header.php';
?>

<div class="page-header">
    <div class="page-header-left">
        <div class="header-circle-badge" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                <path d="M4 22h16"/>
                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
            </svg>
        </div>
        <div>
            <h1 class="page-title">Pencapaian Siswa</h1>
        </div>
    </div>

    <?php if ($studentCount === 0): ?>
        <a href="<?= h(nara_url('akun')) ?>" class="pill pill-peach" style="text-decoration: none;">
            Hubungkan Akun Siswa →
        </a>
    <?php endif; ?>
</div>

<section class="card ortu-ach-hero">
    <div class="ortu-ach-star-circle" aria-hidden="true">★</div>
    <div class="ortu-ach-hero-label">Total Bintang Siswa</div>
    <div class="ortu-ach-hero-value"><?= $totalBintang ?></div>
    <span class="ortu-ach-status-pill <?= $studentCount > 0 ? 'is-active' : 'is-unlinked' ?>">
        <?= $studentCount > 0 ? 'Terintegrasi Aktif' : 'Belum Terhubung ke Siswa' ?>
    </span>
</section>

<section class="ortu-stats-grid">
    <article class="card ortu-stat-card">
        <span class="ortu-stat-icon is-blue" aria-hidden="true">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </span>
        <div class="ortu-stat-val"><?= $studentCount ?></div>
        <div class="ortu-stat-label">Siswa Aktif</div>
    </article>

    <article class="card ortu-stat-card">
        <span class="ortu-stat-icon is-purple" aria-hidden="true">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/>
                <polyline points="16 7 22 7 22 13"/>
            </svg>
        </span>
        <div class="ortu-stat-val"><?= $avgProgres ?>%</div>
        <div class="ortu-stat-label">Rata-rata Progres</div>
    </article>

    <article class="card ortu-stat-card">
        <span class="ortu-stat-icon is-peach" aria-hidden="true">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="6"/>
                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
            </svg>
        </span>
        <div class="ortu-stat-val"><?= h($topFirstName) ?></div>
        <div class="ortu-stat-label">Siswa Berprestasi</div>
    </article>

    <article class="card ortu-stat-card">
        <span class="ortu-stat-icon is-teal" aria-hidden="true">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                <path d="m12 8 1.2 2.4 2.6.4-1.9 1.8.5 2.6-2.4-1.2-2.4 1.2.5-2.6-1.9-1.8 2.6-.4Z"/>
            </svg>
        </span>
        <div class="ortu-stat-val"><?= $totalBintang ?></div>
        <div class="ortu-stat-label">Bintang Terkumpul</div>
    </article>
</section>

<?php
require __DIR__ . '/../../includes/orangtua/footer.php';
