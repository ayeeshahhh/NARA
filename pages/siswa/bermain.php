<?php

declare(strict_types=1);

// Mengambil data pengguna, modul permainan, dan jumlah poin.
$user = nara_user();
$activeNav = 'home';
$pageTitle = 'NARA — Bermain';
$modules = nara_game_modules();
$poin = (int) ($user['poin'] ?? 960);

// Memanggil header halaman siswa.
require __DIR__ . '/../../includes/siswa/header.php';
?>

<!-- Menampilkan banner halaman bermain dan informasi poin pengguna. -->
<section class="card play-banner">
    <div class="play-banner-left">
        <a href="<?= h(nara_url('home')) ?>" class="btn-back btn-back-soft" aria-label="Kembali ke Home">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6" />
                <path d="M19 12H9" />
            </svg>
        </a>
        <span class="play-icon-circle" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="6" x2="10" y1="11" y2="11" />
                <line x1="8" x2="8" y1="9" y2="13" />
                <line x1="15" x2="15.01" y1="12" y2="12" />
                <line x1="18" x2="18.01" y1="10" y2="10" />
                <path d="M17.32 5H6.68a4 4 0 0 0-3.978 3.59c-.006.052-.01.101-.017.152C2.604 9.416 2 14.456 2 16a3 3 0 0 0 3 3c1 0 1.5-.5 2-1l1.414-1.414A2 2 0 0 1 9.828 16h4.344a2 2 0 0 1 1.414.586L17 18c.5.5 1 1 2 1a3 3 0 0 0 3-3c0-1.545-.604-6.584-.685-7.258-.007-.05-.011-.1-.017-.151A4 4 0 0 0 17.32 5z" />
            </svg>
        </span>
        <div>
            <h1>NARA BERMAIN</h1>
            <p>Belajar Sambil Bermain - Pilih modul latihan di bawah</p>
        </div>
    </div>

    <a href="<?= h(nara_url('reward')) ?>" class="points-pill">
        <span class="points-star" aria-hidden="true">★</span>
        <span class="js-user-points"><?= h(nara_format_poin($poin)) ?></span> Poin
    </a>
</section>

<!-- Menampilkan daftar modul latihan yang tersedia. -->
<section class="play-grid">
    <?php foreach ($modules as $mod): ?>
        <a href="<?= h(nara_url('soal', ['modul' => $mod['slug'], 'no' => 1])) ?>" class="card play-card">
            <div class="play-thumb <?= h($mod['box_class']) ?>">
                <?= nara_render_play_thumb($mod['slug']) ?>
            </div>
            <div class="activity-head">
                <h3><?= h($mod['title']) ?></h3>
                <span class="pill <?= h($mod['pill_class']) ?>"><?= h($mod['poin_label']) ?></span>
            </div>
            <p class="activity-desc"><?= h($mod['desc']) ?></p>
            <div class="activity-footer">
                <span>Mulai Latihan</span>
                <span class="arrow-circle" aria-hidden="true">→</span>
            </div>
        </a>
    <?php endforeach; ?>
</section>

<?php
// Memanggil footer halaman siswa.
require __DIR__ . '/../../includes/siswa/footer.php';
