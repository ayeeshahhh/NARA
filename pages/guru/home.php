<?php

declare(strict_types=1);

// Mengambil data pengguna dan menyiapkan informasi halaman portal guru.
$user = nara_user();
$activeNav = 'home';
$pageTitle = 'NARA — Portal Guru';
$materiCount = max(4, count(nara_learning_topics()) - 1);

// Memanggil header khusus portal guru.
require __DIR__ . '/../../includes/guru/header.php';
?>

<!-- Menampilkan sapaan dan maskot pada halaman utama. -->
<section class="card hero-banner">
    <div>
        <h1 class="hero-title">Halo, <?= h((string) $user['nama']) ?>!</h1>
        <p class="hero-subtitle"><?= h(nara_greeting()) ?></p>
    </div>
    <div class="mascot-box">
        <?= nara_render_mascot() ?>
    </div>
</section>

<!-- Menampilkan pilihan aktivitas belajar dan bermain. -->
<section>
    <div class="section-heading">
        <h2>Belajar atau Bermain?</h2>
        <p>Pilih aktivitas belajar atau mainkan kuis kelas (khusus guru tanpa perolehan poin reward).</p>
    </div>

    <div class="home-grid">
        <!-- Kartu untuk mengakses materi pembelajaran. -->
        <a href="<?= h(nara_url('pembelajaran')) ?>" class="card activity-card">
            <div class="activity-media">
                <?= nara_render_home_card_media('belajar') ?>
            </div>
            <div class="activity-head">
                <h3>Belajar</h3>
                <span class="pill pill-blue"><?= $materiCount ?> Materi Baru</span>
            </div>
            <p class="activity-desc">
                Akses modul pelajaran, ringkasan materi, dan latihan soal kelas Anda.
            </p>
            <div class="activity-footer">
                <span>Mulai Belajar</span>
                <span aria-hidden="true">→</span>
            </div>
        </a>

        <!-- Kartu untuk mengakses permainan kuis tanpa poin reward. -->
        <a href="<?= h(nara_url('bermain')) ?>" class="card activity-card">
            <div class="activity-media">
                <?= nara_render_home_card_media('bermain') ?>
            </div>
            <div class="activity-head">
                <h3>Bermain</h3>
                <span class="pill pill-slate">Tanpa Poin Reward</span>
            </div>
            <p class="activity-desc">
                Mainkan tantangan kuis interaktif kelas tanpa mendapatkan poin atau bintang di menu Reward.
            </p>
            <div class="activity-footer">
                <span>Main Sekarang</span>
                <span aria-hidden="true">→</span>
            </div>
        </a>
    </div>
</section>

<?php
// Memanggil footer khusus portal guru.
require __DIR__ . '/../../includes/guru/footer.php';
