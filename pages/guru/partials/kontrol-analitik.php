<?php
declare(strict_types=1);
/**
 * Partial Analitik Detail Siswa untuk Kontrol Siswa (Portal Guru).
 */
// Mengambil data aktivitas siswa.
// Jika variabel $activities belum tersedia, data diambil melalui fungsi nara_guru_activities().
$students = $students ?? nara_guru_students();
// Mengambil ID siswa dari parameter URL.
// Jika parameter siswa tidak tersedia, secara default menggunakan ID 'saniyyah'.
$siswaId  = (string) ($_GET['siswa'] ?? 'saniyyah');
$firstStudent = !empty($students) ? reset($students) : null;
$student  = $students[$siswaId] ?? $firstStudent;
$firstMod = ($student && !empty($student['modules'])) ? $student['modules'][0] : null;
?>
<!-- Bagian navigasi untuk kembali ke halaman Kontrol Siswa -->
<div style="margin-bottom: 18px;">
    <a href="<?= h(nara_url('kontrol', ['tab' => 'siswa'])) ?>" class="back-pill-link"> <!-- Membuat tautan kembali ke tab siswa pada halaman kontrol -->
        ← Kembali ke Kontrol Siswa
    </a>
</div>

<?php if (!$student || !$firstMod): ?>
    <section class="card ortu-empty-activity">
        <strong>Data analitik siswa belum tersedia</strong>
        <p style="margin: 0;">Siswa belum terdaftar atau telah dihapus dari daftar siswa.</p>
    </section>
<?php else: ?>
<section class="card analytic-student-header">
    <div class="analytic-student-left">
        <div class="analytic-avatar-wrap">
            <span class="student-avatar-circle is-lg"><?= h($student['inisial']) ?></span>
            <span class="analytic-star-mini" aria-hidden="true">★</span>
        </div>
        <!-- Menampilkan nama dan status siswa -->
        <div>
            <div class="analytic-name-row">
                <h1><?= h($student['nama']) ?></h1>
                <span class="pill <?= h($student['status_pill']) ?>"><?= h($student['status']) ?></span>
            </div>
            <p><?= h($student['subjudul']) ?></p>
        </div>
    </div>
    <!-- Bagian ringkasan yang menampilkan total bintang dan rata-rata progres modul -->
    <div class="analytic-summary-boxes">
        <div class="analytic-box is-peach">
            <span class="analytic-box-icon" aria-hidden="true">★</span>
            <div>
                <div class="analytic-box-label">Total Bintang</div>
                <div class="analytic-box-val"><?= (int) $student['bintang'] ?></div>
            </div>
        </div>
         <!-- Kotak informasi rata-rata progres modul belajar siswa -->
        <div class="analytic-box is-blue">
            <span class="analytic-box-icon" aria-hidden="true">📈</span>
            <div>
                <div class="analytic-box-label">Rata-rata Modul</div>
                <div class="analytic-box-val"><?= (int) $student['progres'] ?>%</div>
            </div>
        </div>
    </div>
</section>
<!-- Bagian judul dan informasi jumlah modul belajar siswa -->
<div class="modul-header-row" style="margin-top: 26px;">
    <div>
        <h2 class="modul-section-title">Perkembangan Modul Belajar</h2>
        <p class="page-subtitle">Klik salah satu modul untuk melihat detail capaian siswa.</p>
    </div>
    <span class="pill pill-slate"><?= count($student['modules']) ?> Modul Aktif</span>
</div>
<!-- Banner yang menampilkan ringkasan modul yang sedang dipilih -->
<!-- Atribut data-analytic-banner digunakan sebagai penanda untuk interaksi JavaScript -->
<div class="card analytic-highlight-banner" data-analytic-banner>
    <div class="analytic-banner-left">
        <span class="analytic-banner-icon" aria-hidden="true">📈</span>
        <div>
            <!-- Menampilkan nama modul pertama dan persentase penyelesaiannya -->
            <!-- Atribut data-banner-title digunakan JavaScript untuk memperbarui judul banner -->
            <strong data-banner-title><?= h($firstMod['title']) ?> — <?= (int) $firstMod['pct'] ?>% Selesai</strong>
            <p data-banner-detail><?= h($firstMod['detail']) ?></p>
        </div>
    </div>
    <span class="pill pill-blue" data-banner-badge><?= h($firstMod['badge']) ?></span>
</div>

<section class="analytic-modules-grid">
    <?php foreach ($student['modules'] as $idx => $mod): ?>
        <button
            type="button"
            class="card analytic-module-card <?= $idx === 0 ? 'is-selected' : '' ?>"
            data-analytic-module
            data-mod-title="<?= h($mod['title']) ?>"
            data-mod-pct="<?= (int) $mod['pct'] ?>"
            data-mod-detail="<?= h($mod['detail']) ?>"
            data-mod-badge="<?= h($mod['badge']) ?>"
        >
            <div class="analytic-module-top">
                <div class="analytic-module-left">
                    <span class="modul-icon-box" style="background: <?= h($mod['icon_bg']) ?>; color: <?= h($mod['icon_fg']) ?>;" aria-hidden="true">
                        <?= nara_module_icon_label($mod['slug']) ?>
                    </span>
                    <div style="text-align: left;"> <!-- Menampilkan nama dan deskripsi modul -->
                        <h3><?= h($mod['title']) ?></h3>
                        <p><?= h($mod['desc']) ?></p>
                    </div>
                </div>
                <strong class="analytic-module-pct" style="color: <?= h($mod['bar']) ?>;"><?= (int) $mod['pct'] ?>%</strong> <!-- Menampilkan persentase penyelesaian modul dengan warna sesuai data modul -->
            </div>

            <div class="quiz-progress-track" style="margin: 14px 0 0; height: 8px;">  <!-- Bagian indikator visual untuk menunjukkan progres penyelesaian modul -->
                <div class="quiz-progress-fill" style="width: <?= (int) $mod['pct'] ?>%; background: <?= h($mod['bar']) ?>;"></div>
            </div>
        </button>
    <?php endforeach; ?>  <!-- Mengakhiri perulangan seluruh modul belajar siswa -->
</section>
<?php endif; ?>
