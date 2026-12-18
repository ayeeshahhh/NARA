<?php

declare(strict_types=1);
/**
 * Partial tab Daftar Siswa untuk Kontrol Siswa (Portal Guru).
 */

// Mengambil data daftar siswa
$students = $students ?? nara_guru_students();
?>

<!-- Kolom pencarian siswa berdasarkan nama -->
<div class="search-pill-wrap">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="11" cy="11" r="8" />
        <path d="m21 21-4.3-4.3" />
    </svg>
    <input type="search" class="search-pill-input" placeholder="Cari nama siswa.." data-student-search>
</div>

<!-- Menampilkan daftar siswa dalam bentuk card -->
<?php if (empty($students)): ?>
    <section class="card ortu-empty-activity">
        <strong>Belum ada siswa di daftar siswa</strong>
        <p style="margin: 0;">Siswa yang mendaftar melalui Buat Akun akan otomatis tampil di sini.</p>
    </section>
<?php else: ?>
    <section class="students-grid">
        <?php foreach ($students as $stu): ?>
            <article class="card student-card" data-student-card data-student-name="<?= h(strtolower($stu['nama'] . ' ' . $stu['subjudul'])) ?>">
                <div class="student-card-top">
                    <div class="student-card-id">
                        <span class="student-avatar-circle"><?= h($stu['inisial']) ?></span>
                        <div>
                            <h3><?= h($stu['nama']) ?></h3>
                            <p><?= h($stu['subjudul']) ?></p>
                        </div>
                    </div>
                    <span class="pill pill-peach">★ <?= (int) $stu['bintang'] ?></span>
                </div>

                <!-- Menampilkan progres belajar siswa -->
                <div class="student-progress-block">
                    <div class="guru-progress-meta">
                        <span>Progres Belajar</span>
                        <strong><?= (int) $stu['progres'] ?>%</strong>
                    </div>
                    <div class="quiz-progress-track" style="margin-bottom: 0;">
                        <div class="quiz-progress-fill" style="width: <?= (int) $stu['progres'] ?>%;"></div>
                    </div>
                </div>

                <!-- Menampilkan status, tombol analitik detail, dan tombol hapus siswa -->
                <div class="student-card-foot">
                    <span class="pill <?= h($stu['status_pill']) ?>"><?= h($stu['status']) ?></span>
                    <div class="student-card-actions">
                        <a href="<?= h(nara_url('kontrol', ['tab' => 'analitik', 'siswa' => $stu['id']])) ?>" class="pill pill-blue analytic-link">
                            Analitik Detail ›
                        </a>
                        <form
                            method="post"
                            action="index.php"
                            style="margin: 0;"
                            onsubmit="return confirm('Hapus siswa <?= h((string) $stu['nama']) ?> dari daftar siswa?');"
                        >
                            <input type="hidden" name="action" value="delete_student">
                            <input type="hidden" name="student_email" value="<?= h((string) ($stu['email'] ?? '')) ?>">
                            <button type="submit" class="pill pill-pink student-delete-btn">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>