<?php

declare(strict_types=1);
/**
 * Partial tab Aktivitas Siswa untuk Kontrol Siswa (Portal Orang Tua).
 */

// Mengambil data siswa yang terhubung dan aktivitas belajarnya
$students = $students ?? nara_parent_linked_students();
$activities = $activities ?? nara_parent_activities($students);
?>

<!-- Tombol filter untuk mengelompokkan aktivitas siswa -->
<div class="activity-toolbar">
    <div class="activity-filters">
        <button type="button" class="filter-pill is-active" data-activity-filter="all">Semua Aktivitas</button>
        <button type="button" class="filter-pill" data-activity-filter="kuis">Kuis &amp; Bintang</button>
        <button type="button" class="filter-pill" data-activity-filter="modul">Modul Belajar</button>
    </div>
</div>

<section class="card activity-feed-card">
    <?php if (empty($activities)): ?>
        <!-- Menampilkan pesan jika belum ada aktivitas belajar -->
        <div class="ortu-empty-activity">
            <strong>Belum ada aktivitas belajar</strong>
            <p>
                <?= empty($students)
                    ? 'Hubungkan akun orang tua dengan akun siswa terlebih dahulu untuk melihat aktivitas belajar.'
                    : 'Aktivitas akan otomatis muncul setelah siswa menyelesaikan latihan atau modul bermain.' ?>
            </p>
        </div>
    <?php else: ?>
        <!-- Menampilkan daftar aktivitas belajar siswa -->
        <?php foreach ($activities as $act): ?>
            <div class="activity-feed-row" data-activity-item data-activity-category="<?= h($act['category']) ?>">
                <div class="activity-feed-left">
                    <span class="activity-feed-icon is-<?= h($act['icon']) ?>" aria-hidden="true">
                        <?php if ($act['icon'] === 'star'): ?>
                            ★
                        <?php elseif ($act['icon'] === 'book'): ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" />
                            </svg>
                        <?php else: ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                            </svg>
                        <?php endif; ?>
                    </span>
                    <div>
                        <div class="activity-feed-title">
                            <strong><?= h($act['title']) ?></strong>
                        </div>
                        <p><?= h($act['desc']) ?></p>
                    </div>
                </div>

                <div class="activity-feed-right">
                    <span class="pill <?= h($act['badge_pill']) ?>"><?= h($act['badge']) ?></span>
                    <span class="activity-time"><?= h($act['time']) ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>