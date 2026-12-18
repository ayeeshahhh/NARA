<?php

declare(strict_types=1);

// Mengambil data pengguna dan menentukan mode tampilan akun
$user = nara_user();
$activeNav = 'akun';
$mode = (($_GET['mode'] ?? 'view') === 'edit') ? 'edit' : 'view';
$isEdit = ($mode === 'edit');
$isSiswa = (($user['peran'] ?? 'Siswa') === 'Siswa');
$kelas = (string) ($user['kelas'] ?? '');
$pageTitle = $isEdit ? 'NARA — Ubah Data Akun' : 'NARA — Akun Siswa';

// Menghitung jumlah bintang dan persentase pencapaian target
$poin = (int) ($user['poin'] ?? 960);
$bintang = nara_stars($poin);
$target = max(1, (int) ($user['target_bintang'] ?? 100));
$pct = min(100, (int) round(($bintang / $target) * 100));

// Mengambil pesan notifikasi dan menghapusnya dari session
$flash = $_SESSION['nara_flash'] ?? '';
$flashError = $_SESSION['nara_flash_error'] ?? '';
unset($_SESSION['nara_flash'], $_SESSION['nara_flash_error']);

require __DIR__ . '/../../includes/siswa/header.php';
?>

<section class="account-grid" data-akun-shell data-akun-mode="<?= h($mode) ?>">
    <!-- Menampilkan ringkasan profil dan statistik akun -->
    <aside class="card profile-card">
        <div class="profile-avatar-wrap">
            <div class="profile-avatar-ring" data-live-initials>
                <?= h((string) $user['inisial']) ?>
            </div>
            <span class="profile-star-badge" aria-hidden="true">★</span>
        </div>

        <h1 class="profile-name" data-live-name><?= h((string) $user['nama']) ?></h1>
        <span class="pill pill-blue" data-live-jenjang data-role-prefix="<?= $isSiswa ? 'Siswa · ' : '' ?>">
            🎓 <?= h((string) $user['jenjang']) ?>
        </span>

        <a href="<?= h(nara_url('reward')) ?>" class="profile-reward-link">
            <div class="profile-reward-left">
                <span aria-hidden="true">🏆</span>
                <div>
                    <strong><?= $bintang ?> Bintang</strong>
                    <span><?= h(nara_format_poin($poin)) ?> Poin Terkumpul</span>
                </div>
            </div>
            <span aria-hidden="true">→</span>
        </a>

        <div class="profile-stats">
            <div class="stat-mini">
                <span>📖</span>
                <strong><?= (int) $user['materi'] ?> Materi</strong>
                <span>Belajar</span>
            </div>
            <div class="stat-mini">
                <span>🎮</span>
                <strong><?= (int) $user['kuis'] ?> Kuis</strong>
                <span>Bermain</span>
            </div>
        </div>

        <!-- Menampilkan persentase pencapaian target bintang -->
        <div class="target-box">
            <div class="target-head">
                <span>Target <?= $target ?> Bintang</span>
                <span><?= $pct ?>%</span>
            </div>
            <div class="quiz-progress-track" style="margin-bottom: 0;">
                <div class="quiz-progress-fill" style="width: <?= $pct ?>%;"></div>
            </div>
        </div>

        <!-- Form untuk keluar dari akun -->
        <form method="post" action="index.php" style="width: 100%; margin-top: 4px;">
            <input type="hidden" name="action" value="logout">
            <button type="submit" class="btn-logout">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" x2="9" y1="12" y2="12" />
                </svg>
                <span>Keluar Akun</span>
            </button>
        </form>
    </aside>

    <!-- Bagian detail akun dan pengaturan data pengguna -->
    <div class="card account-detail-card">
        <?php if ($flash !== ''): ?>
            <div class="status-banner is-success">
                <span>✓</span>
                <span><?= h($flash) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($flashError !== ''): ?>
            <div class="status-banner is-error">
                <span>!</span>
                <span><?= h($flashError) ?></span>
            </div>
        <?php endif; ?>

        <div class="account-detail-head">
            <div>
                <h2 data-akun-heading><?= $isEdit ? 'Ubah Data Akun' : 'Kartu Akun Siswa' ?></h2>
                <p data-akun-subheading>
                    <?= $isEdit ? 'Perbarui data diri siswa dengan rapi dan benar.' : 'Data diri sesuai saat pendaftaran akun NARA.' ?>
                </p>
            </div>

            <!-- Navigasi antara tampilan ringkasan dan edit akun -->
            <div class="akun-tab-switch" role="tablist" aria-label="Mode Tampilan Akun">
                <a
                    href="<?= h(nara_url('akun')) ?>"
                    class="akun-tab-btn <?= !$isEdit ? 'is-active' : '' ?>"
                    data-akun-tab="view"
                    data-title="Kartu Akun Siswa"
                    data-subtitle="Data diri sesuai saat pendaftaran akun NARA.">
                    Ringkasan
                </a>
                <a
                    href="<?= h(nara_url('akun', ['mode' => 'edit'])) ?>"
                    class="akun-tab-btn <?= $isEdit ? 'is-active' : '' ?>"
                    data-akun-tab="edit"
                    data-title="Ubah Data Akun"
                    data-subtitle="Perbarui data diri siswa dengan rapi dan benar.">
                    ✎ Ubah Data
                </a>
            </div>
        </div>

        <!-- Panel untuk menampilkan informasi akun -->
        <div data-akun-panel="view" <?= $isEdit ? 'hidden' : '' ?>>
            <div class="akun-section-block">
                <div class="akun-section-label">Identitas Akun</div>
                <div class="info-grid">
                    <div class="info-tile <?= $isSiswa ? 'is-full' : '' ?>">
                        <span class="info-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </span>
                        <div class="info-body">
                            <div class="info-label">Nama Lengkap</div>
                            <div class="info-value"><?= h((string) $user['nama']) ?></div>
                        </div>
                    </div>

                    <div class="info-tile">
                        <span class="info-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                <path d="M6 12v5c3 3 9 3 12 0v-5" />
                            </svg>
                        </span>
                        <div class="info-body">
                            <div class="info-label">Peran Akun</div>
                            <div class="info-value"><?= h((string) $user['peran']) ?></div>
                        </div>
                    </div>

                    <?php if ($isSiswa): ?>
                        <div class="info-tile">
                            <span class="info-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" />
                                </svg>
                            </span>
                            <div class="info-body">
                                <div class="info-label">Kelas Siswa</div>
                                <div class="info-value"><?= h($kelas !== '' ? $kelas : '-') ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Menampilkan informasi kontak dan keamanan akun -->
            <div class="akun-section-block">
                <div class="akun-section-label">Kontak &amp; Keamanan</div>
                <div class="info-grid">
                    <div class="info-tile is-interactive">
                        <div class="info-tile-left">
                            <span class="info-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                            </span>
                            <div class="info-body">
                                <div class="info-label">Email</div>
                                <div class="info-value"><?= h((string) $user['email']) ?></div>
                            </div>
                        </div>
                        <button type="button" class="copy-chip-btn" data-copy-text="<?= h((string) $user['email']) ?>">Salin</button>
                    </div>

                    <div class="info-tile is-interactive">
                        <div class="info-tile-left">
                            <span class="info-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                            </span>
                            <div class="info-body">
                                <div class="info-label">Nomor Handphone</div>
                                <div class="info-value"><?= h((string) $user['telepon']) ?></div>
                            </div>
                        </div>
                        <button type="button" class="copy-chip-btn" data-copy-text="<?= h((string) $user['telepon']) ?>">Salin</button>
                    </div>

                    <div class="info-tile is-full is-interactive">
                        <div class="info-tile-left">
                            <span class="info-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                            </span>
                            <div class="info-body">
                                <div class="info-label">Kata Sandi</div>
                                <div
                                    class="info-value"
                                    data-masked-password
                                    data-real="<?= h((string) $user['sandi']) ?>"
                                    data-visible="0">••••••••</div>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="icon-toggle-btn"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            data-toggle-masked-password>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="status-banner">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06529E" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
                <span>Akun siswa aktif dan siap digunakan untuk belajar &amp; bermain.</span>
            </div>
        </div>

        <!-- Panel untuk mengubah data akun -->
        <div data-akun-panel="edit" <?= $isEdit ? '' : 'hidden' ?>>
            <form method="post" action="index.php" class="akun-edit-form">
                <input type="hidden" name="action" value="update_profile">

                <div class="akun-section-block">
                    <div class="akun-section-label">Identitas Akun</div>
                    <div class="form-grid">
                        <div class="form-field <?= $isSiswa ? 'is-full' : '' ?>">
                            <label for="field-nama">Nama Lengkap</label>
                            <input
                                id="field-nama"
                                name="nama"
                                type="text"
                                class="input-control"
                                value="<?= h((string) $user['nama']) ?>"
                                required
                                data-akun-nama-input>
                        </div>

                        <div class="form-field">
                            <label for="field-peran">Peran Akun</label>
                            <input
                                id="field-peran"
                                type="text"
                                class="input-control is-readonly"
                                value="<?= h((string) $user['peran']) ?>"
                                readonly>
                        </div>

                        <?php if ($isSiswa): ?>
                            <div class="form-field">
                                <label for="field-kelas">Kelas Siswa</label>
                                <input
                                    id="field-kelas"
                                    name="kelas"
                                    type="text"
                                    class="input-control"
                                    placeholder="Contoh: Kelas 3 SD / 4A"
                                    value="<?= h($kelas) ?>"
                                    required
                                    data-akun-kelas-input>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="akun-section-block">
                    <div class="akun-section-label">Kontak &amp; Keamanan</div>
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="field-email">Email</label>
                            <input
                                id="field-email"
                                name="email"
                                type="email"
                                class="input-control"
                                value="<?= h((string) $user['email']) ?>"
                                required>
                        </div>

                        <div class="form-field">
                            <label for="field-telepon">Nomor Handphone</label>
                            <input
                                id="field-telepon"
                                name="telepon"
                                type="text"
                                class="input-control"
                                value="<?= h((string) $user['telepon']) ?>"
                                required>
                        </div>

                        <div class="form-field is-full">
                            <label for="field-sandi">Kata Sandi</label>
                            <div class="input-with-icon">
                                <input
                                    id="field-sandi"
                                    name="sandi"
                                    type="password"
                                    class="input-control"
                                    value="<?= h((string) $user['sandi']) ?>"
                                    required
                                    data-password-input
                                    data-password-strength-input>
                                <button
                                    type="button"
                                    class="icon-toggle-btn"
                                    aria-label="Tampilkan kata sandi"
                                    data-toggle-input-password>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                            <div class="password-hint" data-password-strength></div>
                        </div>
                    </div>
                </div>

                <!-- Tombol untuk membatalkan atau menyimpan perubahan akun -->
                <div class="form-actions">
                    <a
                        href="<?= h(nara_url('akun')) ?>"
                        class="btn-soft"
                        data-akun-tab="view"
                        data-title="Kartu Akun Siswa"
                        data-subtitle="Data diri sesuai saat pendaftaran akun NARA.">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary">
                        💾 Simpan Perubahan
                    </button>
                </div>
            </form>

            <div class="status-banner">
                <span>✎</span>
                <span>Ubah data yang diperlukan, lalu tekan Simpan Perubahan.</span>
            </div>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/../../includes/siswa/footer.php';
