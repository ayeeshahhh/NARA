<?php

declare(strict_types=1);

// Menentukan halaman aktif dan mengambil data pencapaian seluruh siswa.
$activeNav = 'pencapaian';
$pageTitle = 'NARA — Pencapaian Siswa';
$allStudents = nara_guru_students();

// Memfilter data untuk mengambil siswa yang sudah terdaftar.
$realStudents = array_values(array_filter(
    $allStudents,
    static fn(array $s): bool => !empty($s['is_registered'])
));

// Menghitung jumlah siswa, total bintang, rata-rata progres, dan latihan.
$studentCount = count($realStudents);
$totalBintang = array_sum(array_map(static fn(array $s): int => (int) $s['bintang'], $realStudents));
$avgProgres   = $studentCount > 0
    ? (int) round(array_sum(array_map(static fn(array $s): int => (int) $s['progres'], $realStudents)) / $studentCount)
    : 0;
$totalExercises = array_sum(array_map(static fn(array $s): int => (int) ($s['total_exercises'] ?? 0), $realStudents));
$solvedExercises = array_sum(array_map(static fn(array $s): int => (int) ($s['solved_exercises'] ?? 0), $realStudents));

// Mengurutkan siswa berdasarkan jumlah bintang untuk menentukan peringkat teratas.
$sortedByStars = $realStudents;
usort($sortedByStars, static fn(array $a, array $b): int => ((int) $b['bintang']) <=> ((int) $a['bintang']));
$topStudent = $sortedByStars[0] ?? (!empty($allStudents) ? reset($allStudents) : null);

// Memanggil header khusus portal guru.
require __DIR__ . '/../../includes/guru/header.php';
?>

<!-- Menampilkan judul dan status integrasi pencapaian siswa. -->
<div class="page-header">
    <div class="page-header-left">
        <div class="header-circle-badge" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6" />
                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18" />
                <path d="M4 22h16" />
                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22" />
                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22" />
                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z" />
            </svg>
        </div>
        <div>
            <h1 class="page-title">Pencapaian Siswa</h1>
            <p class="page-subtitle">Ringkasan total bintang, siswa aktif, dan rata-rata progres belajar kelas Anda.</p>
        </div>
    </div>

    <span class="pill pill-blue integration-pill">
        <span class="status-dot" aria-hidden="true"></span>
        Terintegrasi Aktif
    </span>
</div>

<!-- Menampilkan ringkasan total bintang dan latihan seluruh siswa. -->
<section class="card guru-hero-card">
    <div class="guru-hero-content">
        <div class="guru-hero-badges">
            <span class="guru-star-square" aria-hidden="true">★</span>
            <span class="pill pill-blue">Terintegrasi Aktif</span>
        </div>
        <div class="guru-hero-label">Total Bintang Siswa</div>
        <div class="guru-hero-value"><?= $totalBintang ?> <span>Bintang</span></div>
        <p class="guru-hero-desc">
            Akumulasi bintang dari modul belajar dan tantangan kuis interaktif yang telah diselesaikan seluruh siswa terdaftar
            (<?= $solvedExercises ?>/<?= $totalExercises ?> latihan · <?= $studentCount ?> akun siswa).
        </p>
    </div>

    <div class="guru-hero-media">
        <?= nara_render_home_card_media('bermain') ?>
    </div>
</section>

<!-- Menampilkan statistik pencapaian siswa dalam beberapa kategori. -->
<section class="guru-stats-grid">
    <div class="card guru-stat-card">
        <div class="guru-stat-top">
            <span>Siswa Aktif</span>
            <span class="guru-stat-icon is-blue" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
            </span>
        </div>
        <div class="guru-stat-number"><?= $studentCount ?></div>
        <div class="guru-stat-sub">Akun siswa terdaftar aktif</div>
    </div>

    <div class="card guru-stat-card">
        <div class="guru-stat-top">
            <span>Rata-rata Progres</span>
            <span class="guru-stat-icon is-blue" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                    <polyline points="16 7 22 7 22 13" />
                </svg>
            </span>
        </div>
        <div class="guru-stat-number"><?= $avgProgres ?>%</div>
        <div class="quiz-progress-track guru-stat-bar">
            <div class="quiz-progress-fill" style="width: <?= $avgProgres ?>%;"></div>
        </div>
    </div>

    <div class="card guru-stat-card">
        <div class="guru-stat-top">
            <span>Siswa Berprestasi</span>
            <span class="guru-stat-icon is-peach" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="6" />
                    <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11" />
                </svg>
            </span>
        </div>
        <div class="guru-stat-number"><?= h($topStudent ? (string) $topStudent['nama'] : '-') ?></div>
        <div class="guru-stat-sub">Peringkat teratas kelas</div>
    </div>

    <div class="card guru-stat-card">
        <div class="guru-stat-top">
            <span>Bintang Terkumpul</span>
            <span class="guru-stat-icon is-blue" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" />
                </svg>
            </span>
        </div>
        <div class="guru-stat-number"><?= $totalBintang ?></div>
        <div class="guru-stat-sub">Akumulasi poin &amp; bintang siswa</div>
    </div>
</section>

<!-- Menampilkan daftar pencapaian setiap siswa yang sudah terdaftar. -->
<section class="guru-list-section">
    <div class="guru-section-head">
        <h2>Daftar Pencapaian Siswa</h2>
        <span class="pill pill-blue"><?= $studentCount ?> Siswa Aktif</span>
    </div>

    <div style="display: flex; flex-direction: column; gap: 12px;">
        <?php foreach ($realStudents as $stu): ?>
            <div class="card guru-achievement-row">
                <div class="guru-ach-left">
                    <span class="student-avatar-circle"><?= h($stu['inisial']) ?></span>
                    <div>
                        <div class="guru-ach-title">
                            <strong><?= h($stu['nama']) ?></strong>
                            <span class="pill <?= h($stu['status_pill']) ?>"><?= h($stu['status']) ?></span>
                        </div>
                        <p><?= h($stu['subjudul']) ?> · Menyelesaikan <?= (int) $stu['solved_exercises'] ?>/<?= (int) $stu['total_exercises'] ?> latihan (<?= (int) $stu['completed_modules'] ?>/<?= (int) $stu['total_modules'] ?> modul)</p>
                    </div>
                </div>

                <div class="guru-ach-right">
                    <div class="guru-ach-progress">
                        <div class="guru-progress-meta">
                            <span>Progres</span>
                            <strong><?= (int) $stu['progres'] ?>%</strong>
                        </div>
                        <div class="quiz-progress-track" style="margin-bottom: 0;">
                            <div class="quiz-progress-fill" style="width: <?= (int) $stu['progres'] ?>%;"></div>
                        </div>
                    </div>

                    <!-- Tautan untuk melihat analitik detail setiap siswa. -->
                    <a href="<?= h(nara_url('kontrol', ['tab' => 'analitik', 'siswa' => $stu['id']])) ?>" class="guru-star-box" title="Lihat Analitik Detail">
                        <span class="guru-star-icon" aria-hidden="true">★</span>
                        <div>
                            <div class="guru-star-box-label">Total Bintang</div>
                            <div class="guru-star-box-val"><?= (int) $stu['bintang'] ?></div>
                        </div>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php
// Memanggil footer khusus portal guru.
require __DIR__ . '/../../includes/guru/footer.php';
