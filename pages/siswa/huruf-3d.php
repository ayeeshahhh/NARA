<?php

declare(strict_types=1);

// Menentukan menu aktif dan judul halaman.
$activeNav = 'home';
$pageTitle = 'NARA — Belajar Huruf 3D';

// Mengambil huruf yang dipilih dari URL dan memvalidasi input.
$selectedLetter = strtoupper((string) ($_GET['huruf'] ?? ''));
if (!preg_match('/^[A-Z]$/', $selectedLetter)) {
    $selectedLetter = '';
}

// Menyiapkan daftar huruf alfabet A sampai Z.
$letters = range('A', 'Z');

// Memanggil header halaman siswa.
require __DIR__ . '/../../includes/siswa/header.php';
?>

<!-- Menampilkan judul halaman dan tombol kembali ke pembelajaran. -->
<div class="page-header">
    <div class="page-header-left">
        <a href="<?= h(nara_url('pembelajaran')) ?>" class="btn-back" aria-label="Kembali ke Pembelajaran">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6" />
                <path d="M19 12H9" />
            </svg>
        </a>
        <div>
            <h1 class="page-title">BELAJAR HURUF 3D</h1>
            <p class="page-subtitle">Putar huruf secara 3D dan pilih huruf A–Z untuk mempelajarinya.</p>
        </div>
    </div>
</div>

<!-- Menampilkan area model 3D dan pilihan huruf alfabet. -->
<section class="huruf3d-grid" data-huruf3d data-initial-letter="<?= h($selectedLetter) ?>">
    <!-- Left Panel: 3D Stage -->
    <div class="dark-panel stage-panel">
        <div class="stage-hint-pill" data-stage-hint>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3a9 9 0 1 0 9 9" />
                <path d="M17 3h4v4" />
                <path d="M21 3 12 12" />
            </svg>
            <span data-stage-hint-text>
                <?= $selectedLetter !== '' ? 'Klik &amp; geser huruf untuk memutar 3D!' : 'Pilih huruf di sebelah kanan untuk memulai!' ?>
            </span>
        </div>

        <!-- Menampilkan area kosong atau model huruf 3D sesuai pilihan. -->
        <div class="stage-canvas-wrap">
            <div data-stage-empty <?= $selectedLetter !== '' ? 'hidden' : '' ?>>
                <div class="stage-empty-box">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                    <span>Area Huruf 3D</span>
                </div>
                <p class="stage-empty-desc">
                    Belum ada huruf yang dipilih. Klik salah satu huruf A–Z di samping untuk menampilkan model 3D.
                </p>
            </div>

            <div class="stage-3d-viewport" data-stage-viewport <?= $selectedLetter === '' ? 'hidden' : '' ?>>
                <div class="letter-3d-object" data-letter-3d></div>
            </div>
        </div>

        <div>
            <h2 class="stage-title <?= $selectedLetter === '' ? 'is-muted' : '' ?>" data-stage-title>
                <?= $selectedLetter !== '' ? h($selectedLetter) : 'BELUM ADA HURUF DIPILIH' ?>
            </h2>

            <!-- Menyediakan tombol untuk mengatur dan mendengarkan huruf 3D. -->
            <div class="stage-controls">
                <button type="button" class="stage-btn <?= $selectedLetter !== '' ? 'is-primary' : '' ?>" data-btn-speak <?= $selectedLetter === '' ? 'disabled' : '' ?>>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" />
                        <path d="M15.54 8.46a5 5 0 0 1 0 7.07" />
                        <path d="M19.07 4.93a10 10 0 0 1 0 14.14" />
                    </svg>
                    <span>Dengarkan</span>
                </button>
                <button type="button" class="stage-btn" data-btn-autorotate <?= $selectedLetter === '' ? 'disabled' : '' ?>>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                        <path d="M3 3v5h5" />
                        <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                        <path d="M16 16h5v5" />
                    </svg>
                    <span>Putar Otomatis</span>
                </button>
                <button type="button" class="stage-btn" data-btn-reset <?= $selectedLetter === '' ? 'disabled' : '' ?>>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                        <path d="M3 3v5h5" />
                    </svg>
                    <span>Reset</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Right Panel: A-Z Picker -->
    <div class="dark-panel">
        <div class="picker-header">
            <span class="picker-title">PILIH HURUF:</span>
            <span class="picker-badge <?= $selectedLetter !== '' ? 'is-active' : '' ?>" data-active-badge>
                <?= $selectedLetter !== '' ? 'Aktif: ' . h($selectedLetter) : 'Belum Dipilih' ?>
            </span>
        </div>

        <!-- Menampilkan tombol pilihan huruf A sampai Z. -->
        <div class="az-grid" role="group" aria-label="Pilih Huruf A sampai Z">
            <?php foreach ($letters as $letter): ?>
                <button
                    type="button"
                    class="az-tile <?= $selectedLetter === $letter ? 'is-selected' : '' ?>"
                    data-letter-btn="<?= h($letter) ?>"
                    aria-pressed="<?= $selectedLetter === $letter ? 'true' : 'false' ?>">
                    <?= h($letter) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
// Memanggil footer halaman siswa.
require __DIR__ . '/../../includes/siswa/footer.php';
