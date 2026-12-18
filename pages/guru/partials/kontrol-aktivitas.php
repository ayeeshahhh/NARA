<?php

declare(strict_types=1);
/**
 * Partial tab Aktivitas Siswa untuk Kontrol Siswa (Portal Guru).
 */
// Mengambil data aktivitas siswa.
// Jika variabel $activities belum tersedia, data diambil melalui fungsi nara_guru_activities().
$activities = $activities ?? nara_guru_activities();
$activitiesRead = $activitiesRead ?? !empty(nara_shared_state()['activities_read']); // Memeriksa apakah seluruh aktivitas sudah dibaca. Jika variabel $activitiesRead belum tersedia, status dibaca diambil dari shared state.
?>

<!-- Toolbar untuk filter aktivitas dan menandai aktivitas sebagai sudah dibaca -->
<div class="activity-toolbar">
    <div class="activity-filters">
        <button type="button" class="filter-pill is-active" data-activity-filter="all">Semua Aktivitas</button>
        <button type="button" class="filter-pill" data-activity-filter="kuis">Kuis &amp; Bintang</button>
        <button type="button" class="filter-pill" data-activity-filter="modul">Modul Belajar</button>
    </div>
    <!-- Form untuk mengirim permintaan agar semua aktivitas ditandai sudah dibaca -->
    <form method="post" action="index.php" style="margin:0;">
        <input type="hidden" name="action" value="mark_activities_read">
        <button type="submit" class="btn-mark-read">✓ Tandai Semua Dibaca</button>
    </form>
</div>
<!-- Card utama yang menampilkan daftar aktivitas siswa -->
<section class="card activity-feed-card">
    <?php if (empty($activities)): ?>
        <div class="ortu-empty-activity">
            <strong>Belum ada aktivitas belajar siswa</strong>
            <p style="margin: 0;">Aktivitas akan muncul otomatis saat siswa menyelesaikan latihan modul bermain.</p>
        </div>
    <?php else: ?>
    <?php foreach ($activities as $act): ?> <!-- Melakukan perulangan untuk menampilkan setiap data aktivitas -->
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
                        <?php if (!$activitiesRead && !empty($act['unread'])): ?>
                            <span class="unread-dot" aria-label="Belum dibaca"></span>
                        <?php endif; ?>
                    </div>
                    <p><?= h($act['desc']) ?></p>
                </div>
            </div>

            <div class="activity-feed-right">
                <span class="pill <?= h($act['badge_pill']) ?>"><?= h($act['badge']) ?></span>
                <span class="activity-time"><?= h($act['time']) ?></span>
            </div>
        </div>
    <?php endforeach; ?> <!-- Mengakhiri perulangan seluruh data aktivitas -->
    <?php endif; ?>
</section>