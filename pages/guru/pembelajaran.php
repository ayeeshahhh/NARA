<?php

declare(strict_types=1);

// Menentukan halaman aktif dan mengambil daftar materi pembelajaran.
$activeNav = 'home';
$pageTitle = 'NARA — Pembelajaran (Portal Guru)';
$topics = nara_learning_topics();

// Memanggil header khusus portal guru.
require __DIR__ . '/../../includes/guru/header.php';
?>

<!-- Menampilkan judul halaman dan navigasi kembali ke Home. -->
<div class="page-header">
    <div class="page-header-left">
        <a href="<?= h(nara_url('home')) ?>" class="btn-back" aria-label="Kembali ke Home">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6" />
                <path d="M19 12H9" />
            </svg>
        </a>
        <div>
            <h1 class="page-title">Pembelajaran</h1>
            <p class="page-subtitle">Akses modul pelajaran dan tinjau materi kelas Anda.</p>
        </div>
    </div>

    <div class="header-circle-badge" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
        </svg>
    </div>
</div>

<!-- Menampilkan daftar modul pembelajaran yang tersedia. -->
<section class="topics-grid">
    <?php foreach ($topics as $topic): ?>
        <a href="<?= h($topic['href']) ?>" class="card topic-card">
            <div class="topic-media">
                <?= nara_render_topic_illustration($topic['slug']) ?>
            </div>
            <span class="pill topic-label <?= h($topic['pill']) ?>">
                <?= h($topic['label']) ?>
            </span>
        </a>
    <?php endforeach; ?>
</section>

<?php
// Memanggil footer khusus portal guru.
require __DIR__ . '/../../includes/guru/footer.php';
