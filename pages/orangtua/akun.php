<?php
declare(strict_types=1);

$user = nara_user();
$activeNav = 'akun';
$mode = (($_GET['mode'] ?? 'view') === 'edit') ? 'edit' : 'view';
$isEdit = ($mode === 'edit');
$pageTitle = $isEdit ? 'NARA — Ubah Data Akun' : 'NARA — Profil Saya';

$linkedStudents = nara_parent_linked_students($user);
$linkedStudent = !empty($linkedStudents) ? reset($linkedStudents) : null;

$flash = $_SESSION['nara_flash'] ?? '';
$flashError = $_SESSION['nara_flash_error'] ?? '';
unset($_SESSION['nara_flash'], $_SESSION['nara_flash_error']);

require __DIR__ . '/../../includes/orangtua/header.php';
?>

<div class="page-header">
    <div class="page-header-left">
        <div class="header-circle-badge is-solid-blue" aria-hidden="true">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect width="18" height="18" x="3" y="4" rx="2"/>
                <circle cx="12" cy="10" r="2.5"/>
                <path d="M7.5 18a4.5 4.5 0 0 1 9 0"/>
            </svg>
        </div>
        <div>
            <h1 class="page-title">Profil Saya</h1>
        </div>
    </div>
</div>

<section class="ortu-account-grid" data-akun-shell data-akun-mode="<?= h($mode) ?>">
    <!-- Left Column: Profile Card & App Settings -->
    <aside class="ortu-account-sidebar">
        <div class="card ortu-profile-card">
            <div class="ortu-avatar-ring" data-live-initials>
                <?= h((string) $user['inisial']) ?>
            </div>
            <h2 class="ortu-profile-name" data-live-name><?= h((string) $user['nama']) ?></h2>
            <span class="pill pill-blue">Orang Tua</span>
        </div>

        <div class="card ortu-settings-card">
            <div class="ortu-settings-head">
                <span class="ortu-settings-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" x2="20" y1="6" y2="6"/>
                        <line x1="4" x2="20" y1="12" y2="12"/>
                        <line x1="4" x2="20" y1="18" y2="18"/>
                        <circle cx="9" cy="6" r="2" fill="#FFFFFF"/>
                        <circle cx="15" cy="12" r="2" fill="#FFFFFF"/>
                        <circle cx="10" cy="18" r="2" fill="#FFFFFF"/>
                    </svg>
                </span>
                <strong>Pengaturan Aplikasi</strong>
                <span class="ortu-settings-caret" aria-hidden="true">⌃</span>
            </div>

            <div class="ortu-settings-actions">
                <a
                    href="<?= h(nara_url('akun', ['mode' => $isEdit ? 'view' : 'edit'])) ?>"
                    class="ortu-settings-item"
                    data-akun-tab="<?= $isEdit ? 'view' : 'edit' ?>"
                    data-title="<?= $isEdit ? 'Informasi Akun' : 'Ubah Data Akun' ?>"
                    data-subtitle="<?= $isEdit ? 'Data diri sesuai pendaftaran akun NARA.' : 'Perbarui data profil akun orang tua.' ?>"
                >
                    <span class="ortu-settings-badge is-blue" aria-hidden="true">✎</span>
                    <span><?= $isEdit ? 'Kembali ke Ringkasan' : 'Ubah Data Akun' ?></span>
                </a>

                <form method="post" action="index.php" style="margin: 0;">
                    <input type="hidden" name="action" value="logout">
                    <button type="submit" class="ortu-settings-item is-danger">
                        <span class="ortu-settings-badge is-red" aria-hidden="true">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <polyline points="16 17 21 12 16 7"/>
                                <line x1="21" x2="9" y1="12" y2="12"/>
                            </svg>
                        </span>
                        <span>Keluar dari Akun</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Right Column: Informasi Akun + Hubungkan Akun Siswa -->
    <div class="ortu-account-main">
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

        <div class="card ortu-info-card">
            <div class="ortu-info-head">
                <div class="ortu-info-title-wrap">
                    <span class="ortu-info-head-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
                            <path d="M14 2v6h6"/>
                            <circle cx="12" cy="13" r="2"/>
                            <path d="M9 18a3 3 0 0 1 6 0"/>
                        </svg>
                    </span>
                    <div>
                        <h2 data-akun-heading><?= $isEdit ? 'Ubah Data Akun' : 'Informasi Akun' ?></h2>
                    </div>
                </div>

                <div class="akun-tab-switch" role="tablist" aria-label="Mode Tampilan Akun">
                    <a
                        href="<?= h(nara_url('akun')) ?>"
                        class="akun-tab-btn <?= !$isEdit ? 'is-active' : '' ?>"
                        data-akun-tab="view"
                        data-title="Informasi Akun"
                    >
                        Ringkasan
                    </a>
                    <a
                        href="<?= h(nara_url('akun', ['mode' => 'edit'])) ?>"
                        class="akun-tab-btn <?= $isEdit ? 'is-active' : '' ?>"
                        data-akun-tab="edit"
                        data-title="Ubah Data Akun"
                    >
                        ✎ Ubah Data
                    </a>
                </div>
            </div>

            <!-- View Panel matching UI design -->
            <div data-akun-panel="view" <?= $isEdit ? 'hidden' : '' ?>>
                <div class="ortu-info-rows">
                    <div class="ortu-info-row">
                        <span class="ortu-row-icon is-blue" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </span>
                        <div class="ortu-row-body">
                            <div class="ortu-row-label">Nama Anak</div>
                            <div class="ortu-row-val"><?= h((string) $user['nama']) ?></div>
                        </div>
                    </div>

                    <div class="ortu-info-row">
                        <span class="ortu-row-icon is-peach" aria-hidden="true">#</span>
                        <div class="ortu-row-body">
                            <div class="ortu-row-label">Hubungan</div>
                            <div class="ortu-row-val"><?= h((string) $user['jenjang']) ?></div>
                        </div>
                    </div>

                    <div class="ortu-info-row">
                        <span class="ortu-row-icon is-teal" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                        </span>
                        <div class="ortu-row-body">
                            <div class="ortu-row-label">Email</div>
                            <div class="ortu-row-val"><?= h((string) $user['email']) ?></div>
                        </div>
                        <button type="button" class="copy-chip-btn" data-copy-text="<?= h((string) $user['email']) ?>">Salin</button>
                    </div>

                    <div class="ortu-info-row">
                        <span class="ortu-row-icon is-purple" aria-hidden="true">@</span>
                        <div class="ortu-row-body">
                            <div class="ortu-row-label">Nomor Telepon Orang Tua</div>
                            <div class="ortu-row-val"><?= h((string) $user['telepon']) ?></div>
                        </div>
                        <button type="button" class="copy-chip-btn" data-copy-text="<?= h((string) $user['telepon']) ?>">Salin</button>
                    </div>

                    <div class="ortu-info-row">
                        <span class="ortu-row-icon is-green" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                            </svg>
                        </span>
                        <div class="ortu-row-body">
                            <div class="ortu-row-label">Peran Pengguna</div>
                            <div class="ortu-row-val"><?= h((string) $user['peran']) ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Panel -->
            <div data-akun-panel="edit" <?= $isEdit ? '' : 'hidden' ?>>
                <form method="post" action="index.php" class="akun-edit-form">
                    <input type="hidden" name="action" value="update_profile">

                    <div class="form-grid">
                        <div class="form-field">
                            <label for="field-nama">Nama Lengkap</label>
                            <input
                                id="field-nama"
                                name="nama"
                                type="text"
                                class="input-control"
                                value="<?= h((string) $user['nama']) ?>"
                                required
                                data-akun-nama-input
                            >
                        </div>

                        <div class="form-field">
                            <label for="field-telepon">Nomor Handphone</label>
                            <input
                                id="field-telepon"
                                name="telepon"
                                type="tel"
                                class="input-control"
                                value="<?= h((string) $user['telepon']) ?>"
                                required
                            >
                        </div>

                        <div class="form-field">
                            <label for="field-email">Email</label>
                            <input
                                id="field-email"
                                name="email"
                                type="email"
                                class="input-control"
                                value="<?= h((string) $user['email']) ?>"
                                required
                            >
                        </div>

                        <div class="form-field">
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
                                    data-password-strength-input
                                >
                                <button
                                    type="button"
                                    class="icon-toggle-btn"
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                    data-toggle-input-password
                                >
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            </div>
                            <span class="pw-strength-text" data-password-strength></span>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Simpan Perubahan</button>
                        <a href="<?= h(nara_url('akun')) ?>" class="btn-soft">Batal</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card Koneksi Akun Orang Tua <-> Akun Siswa -->
        <div class="card ortu-link-card">
            <div class="ortu-link-card-head">
                <div>
                    <h3>Akun Siswa Terhubung</h3>
                    <p>Data bintang, poin, dan progres belajar anak yang terhubung langsung dengan akun orang tua.</p>
                </div>
                <span class="pill <?= $linkedStudent ? 'pill-blue' : 'pill-slate' ?>">
                    <?= $linkedStudent ? 'Terhubung' : 'Belum Terhubung' ?>
                </span>
            </div>

            <?php if ($linkedStudent): ?>
                <div class="ortu-linked-preview" style="margin-bottom: 0;">
                    <div class="ortu-linked-left">
                        <span class="student-avatar-circle"><?= h((string) $linkedStudent['inisial']) ?></span>
                        <div>
                            <strong><?= h((string) $linkedStudent['nama']) ?></strong>
                            <span><?= h((string) $linkedStudent['subjudul']) ?> · <?= h((string) $linkedStudent['email']) ?></span>
                        </div>
                    </div>

                    <div class="ortu-linked-right">
                        <span class="pill pill-peach">★ <?= (int) $linkedStudent['bintang'] ?> Bintang</span>
                        <a href="<?= h(nara_url('kontrol', ['tab' => 'analitik', 'siswa' => $linkedStudent['id']])) ?>" class="pill pill-blue analytic-link">
                            Analitik ›
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <p style="margin: 0; font-size: 13px; color: var(--text-muted);">
                    Belum ada akun siswa yang terhubung dengan akun orang tua ini.
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/../../includes/orangtua/footer.php';
