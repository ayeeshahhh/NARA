<?php

declare(strict_types=1);

// Mengambil data pengguna yang sedang login.
$user = nara_user();
$activeNav = 'home';
$pageTitle = 'NARA — Home';
$isNavLocked = nara_nav_locked();
$flashError = $_SESSION['nara_flash_error'] ?? '';
unset($_SESSION['nara_flash_error']);

// Memanggil header halaman siswa.
require __DIR__ . '/../../includes/siswa/header.php';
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

<?php if ($flashError !== ''): ?>
    <div class="status-banner is-error" style="margin-bottom: 18px;">
        <span>!</span>
        <span><?= h($flashError) ?></span>
    </div>
<?php endif; ?>

<?php if ($isNavLocked): ?>
    <!-- Menampilkan status bahwa seluruh fitur portal siswa dikunci oleh guru. -->
    <section class="card nav-locked-banner" role="alert">
        <div class="nav-locked-banner-left">
            <span class="nav-locked-badge-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
            </span>
            <div>
                <h2 class="nav-locked-banner-title">Portal Siswa Sedang Dikunci</h2>
                <p class="nav-locked-banner-desc">
                    Guru mengaktifkan <strong>Kunci Navigasi</strong>. Seluruh fitur belajar, bermain, reward, dan akun tidak dapat dimainkan atau diakses sementara hingga guru membukanya kembali.
                </p>
            </div>
        </div>
        <div class="nav-locked-banner-actions">
            <button type="button" class="btn-soft" data-refresh-lock-status>
                ↻ Muat Ulang Status
            </button>
        </div>
    </section>
<?php endif; ?>

<section>
    <!-- Menampilkan pilihan aktivitas belajar dan bermain. -->
    <div class="section-heading">
        <h2>Belajar atau Bermain?</h2>
        <p>
            <?= $isNavLocked
                ? 'Seluruh aktivitas belajar dan bermain sedang dikunci oleh guru.'
                : 'Pilih aktivitas belajarmu untuk mengumpulkan poin reward.' ?>
        </p>
    </div>

    <div class="home-grid">
        <?php if ($isNavLocked): ?>
            <!-- Kartu belajar dalam kondisi terkunci. -->
            <div class="card activity-card is-locked" aria-disabled="true">
                <div class="activity-media">
                    <?= nara_render_home_card_media('belajar') ?>
                    <span class="lock-overlay-pill">🔒 Terkunci</span>
                </div>
                <div class="activity-head">
                    <h3>Belajar</h3>
                    <span class="pill pill-slate">🔒 Terkunci</span>
                </div>
                <p class="activity-desc">
                    Akses modul pelajaran, ringkasan materi, dan latihan soal kelasmu.
                </p>
                <div class="activity-footer">
                    <span>Dikunci oleh Guru</span>
                    <span aria-hidden="true">🔒</span>
                </div>
            </div>

            <!-- Kartu bermain dalam kondisi terkunci. -->
            <div class="card activity-card is-locked" aria-disabled="true">
                <div class="activity-media">
                    <?= nara_render_home_card_media('bermain') ?>
                    <span class="lock-overlay-pill">🔒 Terkunci</span>
                </div>
                <div class="activity-head">
                    <h3>Bermain</h3>
                    <span class="pill pill-slate">🔒 Terkunci</span>
                </div>
                <p class="activity-desc">
                    Mainkan tantangan kuis interaktif dan tukarkan poin di menu Reward.
                </p>
                <div class="activity-footer">
                    <span>Dikunci oleh Guru</span>
                    <span aria-hidden="true">🔒</span>
                </div>
            </div>
        <?php else: ?>
            <!-- Kartu untuk mengakses materi pembelajaran. -->
            <a href="<?= h(nara_url('pembelajaran')) ?>" class="card activity-card">
                <div class="activity-media">
                    <?= nara_render_home_card_media('belajar') ?>
                </div>
                <div class="activity-head">
                    <h3>Belajar</h3>
                    <span class="pill pill-blue"><?= (int) $user['materi'] ?> Materi Baru</span>
                </div>
                <p class="activity-desc">
                    Akses modul pelajaran, ringkasan materi, dan latihan soal kelasmu.
                </p>
                <div class="activity-footer">
                    <span>Mulai Belajar</span>
                    <span aria-hidden="true">→</span>
                </div>
            </a>

            <!-- Kartu untuk mengakses permainan dan mendapatkan poin. -->
            <a href="<?= h(nara_url('bermain')) ?>" class="card activity-card">
                <div class="activity-media">
                    <?= nara_render_home_card_media('bermain') ?>
                </div>
                <div class="activity-head">
                    <h3>Bermain</h3>
                    <span class="pill pill-peach">+<?= nara_module_max_points() ?> Poin / Modul</span>
                </div>
                <p class="activity-desc">
                    Mainkan tantangan kuis interaktif dan tukarkan poin di menu Reward.
                </p>
                <div class="activity-footer">
                    <span>Main Sekarang</span>
                    <span aria-hidden="true">→</span>
                </div>
            </a>
        <?php endif; ?>
    </div>
</section>

<?php
// Memanggil footer halaman siswa.
require __DIR__ . '/../../includes/siswa/footer.php';
