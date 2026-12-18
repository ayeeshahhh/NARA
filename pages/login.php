<?php

declare(strict_types=1);

// Mengambil data pengguna dan menentukan halaman yang akan ditampilkan.
$user = nara_user();
$mode = (($_GET['mode'] ?? '') === 'register') ? 'register' : 'login';
$isRegister = ($mode === 'register');
$pageTitle = $isRegister ? 'NARA — Buat Akun' : 'NARA — Welcome';

// Mengambil pesan notifikasi dari session jika ada.
$flash = $_SESSION['nara_flash'] ?? '';
$flashError = $_SESSION['nara_flash_error'] ?? '';
unset($_SESSION['nara_flash'], $_SESSION['nara_flash_error']);

$pendingRegister = (isset($_SESSION['nara_pending_register']) && is_array($_SESSION['nara_pending_register']))
    ? $_SESSION['nara_pending_register']
    : null;
$regOld = (isset($_SESSION['nara_register_old']) && is_array($_SESSION['nara_register_old']))
    ? $_SESSION['nara_register_old']
    : [];
$oldPeran = (string) ($regOld['peran'] ?? 'Siswa');
if (!in_array($oldPeran, ['Siswa', 'Guru', 'Orang Tua'], true)) {
    $oldPeran = 'Siswa';
}
$resendCooldown = $pendingRegister !== null
    ? max(0, 60 - (time() - (int) ($pendingRegister['last_sent_at'] ?? 0)))
    : 0;

// Menyiapkan ikon untuk tombol tampil/sembunyikan password.
$eyeIcon = <<<'HTML'
<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
    <circle cx="12" cy="12" r="3"/>
</svg>
HTML;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=14">
</head>

<body class="auth-body">
    <div class="auth-screen">
        <!-- Decorative sky clouds & bubbles matching NARA theme -->
        <div class="auth-bg-decor" aria-hidden="true">
            <span class="sky-orb sky-orb-1"></span>
            <span class="sky-orb sky-orb-2"></span>
            <span class="sky-orb sky-orb-3"></span>
            <span class="sky-orb sky-orb-4"></span>
            <span class="sky-bubble sky-bubble-1"></span>
            <span class="sky-bubble sky-bubble-2"></span>
            <span class="sky-bubble sky-bubble-3"></span>
            <span class="sky-bubble sky-bubble-4"></span>
            <svg class="sky-cloud sky-cloud-left" viewBox="0 0 320 140" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M46 124h228c24 0 42-16 42-37 0-19-14-34-33-37-6-26-30-45-58-45-19 0-37 9-47 24-8-6-18-9-29-9-26 0-48 20-50 46-21 3-37 19-37 39 0 11 5 19 16 19Z" fill="rgba(255,255,255,0.58)" />
            </svg>
            <svg class="sky-cloud sky-cloud-right" viewBox="0 0 300 130" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M38 114h220c22 0 38-15 38-34 0-17-12-31-29-34-5-24-27-41-53-41-17 0-33 8-43 21-8-5-17-8-27-8-23 0-43 18-45 41-19 3-33 18-33 36 0 11 4 19 12 19Z" fill="rgba(255,255,255,0.52)" />
            </svg>
        </div>

        <header class="auth-topbar">
            <a href="<?= h(nara_url('login')) ?>" class="auth-brand">
                <span class="brand-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                    </svg>
                </span>
                <div class="auth-brand-copy">
                    <div class="auth-brand-row">
                        <span class="brand-text">NARA</span>
                    </div>
                    <span class="auth-brand-tagline">Nurturing, Adaptive, Responsive, Accessible Learning</span>
                </div>
            </a>
        </header>

        <main class="auth-main">
            <section
                class="auth-bubble <?= $isRegister ? 'is-register' : 'is-login' ?>"
                data-auth-container
                data-auth-mode="<?= h($mode) ?>">
                <?php if ($flash !== ''): ?>
                    <div class="auth-alert is-success" role="status">
                        <span>✓</span>
                        <span><?= h($flash) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashError !== ''): ?>
                    <div class="auth-alert" role="alert">
                        <span>!</span>
                        <span><?= h($flashError) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Panel Login (Welcome) -->
                <div class="auth-panel" data-auth-panel="login" <?= $isRegister ? 'hidden' : '' ?>>
                    <div class="auth-head">
                        <h1>Welcome</h1>
                        <p>Masuk untuk melanjutkan belajar dan mengumpulkan poin bintang.</p>
                    </div>

                    <!-- Form untuk memasukkan email dan password akun. -->
                    <form method="post" action="index.php" class="auth-form">
                        <input type="hidden" name="action" value="login">

                        <div class="form-field">
                            <label for="login-email">Email</label>
                            <input
                                id="login-email"
                                name="email"
                                type="email"
                                class="input-control auth-input"
                                placeholder="Masukkan email Anda...."
                                value="<?= h((string) $user['email']) ?>"
                                required>
                        </div>

                        <div class="form-field">
                            <label for="login-password">Password</label>
                            <div class="input-with-icon">
                                <input
                                    id="login-password"
                                    name="sandi"
                                    type="password"
                                    class="input-control auth-input"
                                    placeholder="Masukkan password Anda...."
                                    value="<?= h((string) $user['sandi']) ?>"
                                    required
                                    data-password-input>
                                <button
                                    type="button"
                                    class="icon-toggle-btn"
                                    aria-label="Tampilkan password"
                                    data-toggle-input-password>
                                    <?= $eyeIcon ?>
                                </button>
                            </div>
                        </div>

                        <div class="auth-submit-wrap">
                            <button type="submit" class="btn-primary auth-submit-btn">Login</button>
                        </div>
                    </form>

                    <p class="auth-switch">
                        Belum punya akun?
                        <a href="<?= h(nara_url('login', ['mode' => 'register'])) ?>" data-auth-switch="register">Buat Akun</a>
                    </p>
                </div>

                <!-- Panel Register (Buat Akun) -->
                <div class="auth-panel" data-auth-panel="register" <?= $isRegister ? '' : 'hidden' ?>>
                    <?php if ($pendingRegister !== null): ?>
                        <div class="auth-head">
                            <h1>Verifikasi Gmail</h1>
                            <p>Masukkan kode verifikasi 6 digit yang telah dikirim ke <strong><?= h((string) $pendingRegister['email']) ?></strong>.</p>
                        </div>

                        <form method="post" action="index.php" class="auth-form">
                            <input type="hidden" name="action" value="verify_register_otp">

                            <div class="auth-otp-box">
                                <span class="auth-otp-badge">✉ Kode Terkirim ke Gmail</span>
                                <div class="form-field" style="margin-top: 10px;">
                                    <label for="reg-otp">Kode Verifikasi (6 Digit)</label>
                                    <input
                                        id="reg-otp"
                                        name="otp_code"
                                        type="text"
                                        inputmode="numeric"
                                        pattern="[0-9]{6}"
                                        maxlength="6"
                                        autocomplete="one-time-code"
                                        class="input-control auth-input auth-otp-input"
                                        placeholder="000000"
                                        required>
                                </div>
                                <p class="auth-field-hint">
                                    Kode berlaku 10 menit. Periksa kotak masuk atau folder Spam Gmail Anda.
                                </p>
                            </div>

                            <div class="auth-submit-wrap">
                                <button type="submit" class="btn-primary auth-submit-btn">Verifikasi &amp; Buat Akun</button>
                            </div>
                        </form>

                        <div class="auth-otp-actions">
                            <form method="post" action="index.php" class="auth-inline-form">
                                <input type="hidden" name="action" value="resend_register_otp">
                                <button
                                    type="submit"
                                    class="btn-soft auth-otp-secondary-btn"
                                    data-otp-resend-btn
                                    data-cooldown="<?= $resendCooldown ?>"
                                    <?= $resendCooldown > 0 ? 'disabled' : '' ?>>
                                    <?= $resendCooldown > 0 ? 'Kirim Ulang (' . $resendCooldown . 'd)' : '↻ Kirim Ulang Kode' ?>
                                </button>
                            </form>

                            <form method="post" action="index.php" class="auth-inline-form">
                                <input type="hidden" name="action" value="cancel_register_otp">
                                <button type="submit" class="btn-soft auth-otp-secondary-btn">
                                    ✎ Ubah Data / Gmail
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="auth-head">
                            <h1>Buat Akun</h1>
                            <p>Lengkapi data diri dan verifikasi Gmail asli Anda untuk mendaftar.</p>
                        </div>

                        <!-- Form pendaftaran akun berdasarkan peran pengguna. -->
                        <form method="post" action="index.php" class="auth-form">
                            <input type="hidden" name="action" value="register">

                            <div class="form-field auth-role-field">
                                <span class="auth-role-label">Pilih peran</span>
                                <div class="role-pills" role="radiogroup" aria-label="Pilih peran">
                                    <label class="role-pill">
                                        <input type="radio" name="peran" value="Siswa" <?= $oldPeran === 'Siswa' ? 'checked' : '' ?> data-register-role>
                                        <span>Siswa</span>
                                    </label>
                                    <label class="role-pill">
                                        <input type="radio" name="peran" value="Guru" <?= $oldPeran === 'Guru' ? 'checked' : '' ?> data-register-role>
                                        <span>Guru</span>
                                    </label>
                                    <label class="role-pill">
                                        <input type="radio" name="peran" value="Orang Tua" <?= $oldPeran === 'Orang Tua' ? 'checked' : '' ?> data-register-role>
                                        <span>Orang Tua</span>
                                    </label>
                                </div>
                            </div>

                            <div class="auth-grid-2">
                                <div class="form-field">
                                    <label for="reg-nama" data-register-nama-label>Nama Lengkap</label>
                                    <input
                                        id="reg-nama"
                                        name="nama"
                                        type="text"
                                        class="input-control auth-input"
                                        placeholder="Masukkan nama lengkap Anda...."
                                        value="<?= h((string) ($regOld['nama'] ?? '')) ?>"
                                        required
                                        data-register-nama-input>
                                </div>

                                <div class="form-field">
                                    <label for="reg-telepon" data-register-telepon-label>Nomor Handphone</label>
                                    <input
                                        id="reg-telepon"
                                        name="telepon"
                                        type="tel"
                                        class="input-control auth-input"
                                        placeholder="Masukkan nomor Anda...."
                                        value="<?= h((string) ($regOld['telepon'] ?? '')) ?>"
                                        required
                                        data-register-telepon-input>
                                </div>

                                <div class="form-field">
                                    <label for="reg-email" data-register-email-label>Email Gmail</label>
                                    <input
                                        id="reg-email"
                                        name="email"
                                        type="email"
                                        class="input-control auth-input"
                                        placeholder="nama@gmail.com"
                                        value="<?= h((string) ($regOld['email'] ?? '')) ?>"
                                        required
                                        data-register-email-input>
                                    <small class="auth-field-hint">Gunakan Gmail aktif (@gmail.com) untuk menerima kode verifikasi.</small>
                                </div>

                                <div class="form-field">
                                    <label for="reg-password">Password</label>
                                    <div class="input-with-icon">
                                        <input
                                            id="reg-password"
                                            name="sandi"
                                            type="password"
                                            class="input-control auth-input"
                                            placeholder="Masukkan password Anda...."
                                            required
                                            data-password-input>
                                        <button
                                            type="button"
                                            class="icon-toggle-btn"
                                            aria-label="Tampilkan password"
                                            data-toggle-input-password>
                                            <?= $eyeIcon ?>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-field" data-register-kelas-field>
                                <label for="reg-kelas">Kelas Siswa</label>
                                <input
                                    id="reg-kelas"
                                    name="kelas"
                                    type="text"
                                    class="input-control auth-input"
                                    placeholder="Contoh: Kelas 3 SD / 4A...."
                                    value="<?= h((string) ($regOld['kelas'] ?? '')) ?>"
                                    required
                                    data-register-kelas-input>
                            </div>

                            <div class="form-field" data-register-parent-student-field hidden style="display: none;">
                                <label for="reg-student-email">Email Anak (Verifikasi Akun Siswa)</label>
                                <input
                                    id="reg-student-email"
                                    name="student_email"
                                    type="email"
                                    class="input-control auth-input"
                                    placeholder="Masukkan email akun anak yang sudah terdaftar...."
                                    value="<?= h((string) ($regOld['student_email'] ?? '')) ?>"
                                    disabled
                                    data-register-parent-student-input>
                            </div>

                            <div class="auth-submit-wrap">
                                <button type="submit" class="btn-primary auth-submit-btn">Kirim Kode Verifikasi</button>
                            </div>
                        </form>
                    <?php endif; ?>

                    <p class="auth-switch">
                        Sudah punya akun?
                        <a href="<?= h(nara_url('login')) ?>" data-auth-switch="login">Masuk</a>
                    </p>
                </div>
            </section>
        </main>
    </div>
    <script src="assets/js/app.js?v=18"></script>
</body>

</html>