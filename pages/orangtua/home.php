<?php
declare(strict_types=1);

$user = nara_user();
$activeNav = 'home';
$pageTitle = 'NARA — Portal Orang Tua';
$materiCount = max(4, count(nara_learning_topics()) - 1);

require __DIR__ . '/../../includes/orangtua/header.php';
?>

<section class="card hero-banner">
    <div>
        <h1 class="hero-title">Halo, <?= h((string) $user['nama']) ?>!</h1>
        <p class="hero-subtitle"><?= h(nara_greeting()) ?></p>
    </div>
    <div class="mascot-box">
        <?= nara_render_mascot() ?>
    </div>
</section>

<section>
    <div class="section-heading">
        <h2>Belajar atau Bermain?</h2>
        <p>Pilih aktivitas belajarmu atau pantau perkembangan anak di menu Pencapaian &amp; Kontrol.</p>
    </div>

    <div class="home-grid">
        <a href="<?= h(nara_url('pembelajaran')) ?>" class="card activity-card">
            <div class="activity-media">
                <?= nara_render_home_card_media('belajar') ?>
            </div>
            <div class="activity-head">
                <h3>Belajar</h3>
                <span class="pill pill-blue"><?= $materiCount ?> Materi Baru</span>
            </div>
            <p class="activity-desc">
                Akses modul pelajaran, ringkasan materi, dan latihan soal kelas anak Anda.
            </p>
            <div class="activity-footer">
                <span>Mulai Belajar</span>
                <span aria-hidden="true">→</span>
            </div>
        </a>

        <a href="<?= h(nara_url('bermain')) ?>" class="card activity-card">
            <div class="activity-media">
                <?= nara_render_home_card_media('bermain') ?>
            </div>
            <div class="activity-head">
                <h3>Bermain</h3>
                <span class="pill pill-peach">+<?= nara_module_max_points() ?> Poin / Modul</span>
            </div>
            <p class="activity-desc">
                Lihat tantangan kuis interaktif dan pantau perolehan poin di menu Pencapaian.
            </p>
            <div class="activity-footer">
                <span>Main Sekarang</span>
                <span aria-hidden="true">→</span>
            </div>
        </a>
    </div>
</section>

<?php
require __DIR__ . '/../../includes/orangtua/footer.php';
