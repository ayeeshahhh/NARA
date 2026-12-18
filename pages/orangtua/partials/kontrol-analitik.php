<?php

declare(strict_types=1);
/**
 * Partial Analitik Detail Siswa untuk Portal Orang Tua.
 */

// Mengambil data siswa yang terhubung dengan akun orang tua
$students = $students ?? nara_parent_linked_students();

// Menentukan siswa yang akan ditampilkan berdasarkan ID
$siswaId = (string) ($_GET['siswa'] ?? '');
$firstStudent = !empty($students) ? reset($students) : null;
$student = ($siswaId !== '' && isset($students[$siswaId])) ? $students[$siswaId] : $firstStudent;

// Menentukan kombinasi warna untuk setiap progres modul
$barStyles = [
    ['bar' => '#8B5CF6', 'track' => '#F3E8FF', 'icon_bg' => '#F3E8FF', 'icon_fg' => '#7C3AED'],
    ['bar' => '#EA580C', 'track' => '#FFEDD5', 'icon_bg' => '#FFEDD5', 'icon_fg' => '#C2410C'],
    ['bar' => '#0D9488', 'track' => '#CCFBF1', 'icon_bg' => '#CCFBF1', 'icon_fg' => '#0F766E'],
    ['bar' => '#1D4ED8', 'track' => '#DBEAFE', 'icon_bg' => '#DBEAFE', 'icon_fg' => '#1D4ED8'],
    ['bar' => '#DC2626', 'track' => '#FEE2E2', 'icon_bg' => '#FEE2E2', 'icon_fg' => '#B91C1C'],
];
?>

<!-- Tombol untuk kembali ke halaman Kontrol Siswa -->
<div style="margin-bottom: 18px;">
    <a href="<?= h(nara_url('kontrol', ['tab' => 'siswa'])) ?>" class="back-pill-link">
        ← Kembali ke Kontrol Siswa
    </a>
</div>

<?php if (!$student): ?>
    <!-- Menampilkan pesan jika belum ada akun siswa yang terhubung -->
    <section class="card ortu-link-empty-card">
        <h3>Belum Ada Akun Siswa Terhubung</h3>
        <p>Hubungkan akun orang tua dengan akun siswa terlebih dahulu untuk melihat analitik detail modul belajar.</p>
        <a href="<?= h(nara_url('akun')) ?>" class="btn-primary" style="display: inline-flex; margin-top: 8px;">Hubungkan Akun Siswa</a>
    </section>
<?php else: ?>
    <!-- Menampilkan informasi dan analitik siswa -->
    <section class="card ortu-analytic-card">
        <div class="ortu-analytic-head">
            <div class="ortu-analytic-id">
                <span class="student-avatar-circle is-lg"><?= h($student['inisial']) ?></span>
                <div>
                    <h1><?= h($student['nama']) ?></h1>
                    <p><?= h($student['subjudul']) ?></p>
                </div>
            </div>

            <span class="pill pill-peach ortu-stars-badge">★ <?= (int) $student['bintang'] ?> Bintang</span>
        </div>

        <hr class="ortu-analytic-divider">

        <h2 class="ortu-analytic-section-title">Perkembangan Modul Belajar</h2>

        <!-- Menampilkan progres setiap modul dengan warna berbeda -->
        <div class="ortu-mod-list">
            <?php foreach ($student['modules'] as $idx => $mod): ?>
                <?php $style = $barStyles[$idx % count($barStyles)]; ?>
                <div class="ortu-mod-row">
                    <span
                        class="ortu-mod-icon"
                        style="background: <?= h($style['icon_bg']) ?>; color: <?= h($style['icon_fg']) ?>;"
                        aria-hidden="true">
                        <?= nara_module_icon_label($mod['slug']) ?>
                    </span>

                    <div class="ortu-mod-body">
                        <div class="ortu-mod-meta">
                            <span class="ortu-mod-title"><?= h($mod['title']) ?></span>
                            <strong class="ortu-mod-pct" style="color: <?= h($style['bar']) ?>;"><?= (int) $mod['pct'] ?>%</strong>
                        </div>
                        <div class="ortu-mod-track" style="background: <?= h($style['track']) ?>;">
                            <div
                                class="ortu-mod-fill"
                                style="width: <?= (int) $mod['pct'] ?>%; background: <?= h($style['bar']) ?>;"></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>