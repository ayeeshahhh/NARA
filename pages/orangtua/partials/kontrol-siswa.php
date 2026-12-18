<?php

declare(strict_types=1);
/**
 * Partial tab Daftar Siswa untuk Kontrol Siswa (Portal Orang Tua).
 */

// Mengambil data siswa yang terhubung dan siswa yang sudah terdaftar
$students = $students ?? nara_parent_linked_students();
$registeredStudents = $registeredStudents ?? nara_registered_students();
?>

<?php if (empty($students)): ?>
    <!-- Menampilkan form untuk menghubungkan akun siswa -->
    <section class="card ortu-link-empty-card">
        <h3>Belum Ada Akun Siswa Terhubung</h3>
        <p>Masukkan atau pilih email akun siswa anak Anda untuk memantau bintang, progres, dan aktivitas belajarnya.</p>

        <form method="post" action="index.php" class="ortu-link-inline-form">
            <input type="hidden" name="action" value="link_student">
            <input type="hidden" name="redirect_page" value="kontrol">

            <div class="ortu-link-fields">
                <input
                    type="text"
                    name="student_name"
                    class="input-control"
                    placeholder="Verifikasi nama lengkap anak"
                    required>
                <input
                    type="email"
                    name="student_email"
                    list="ortu-student-options"
                    class="input-control"
                    placeholder="Verifikasi email anak (contoh: siswa@gmail.com)"
                    required>

                <!-- Menampilkan pilihan email siswa yang sudah terdaftar -->
                <datalist id="ortu-student-options">
                    <?php foreach ($registeredStudents as $regStu): ?>
                        <option value="<?= h((string) $regStu['email']) ?>">
                            <?= h((string) $regStu['nama'] . ' — ' . (string) $regStu['subjudul']) ?>
                        </option>
                    <?php endforeach; ?>
                </datalist>
                <button type="submit" class="btn-primary">Verifikasi &amp; Hubungkan Anak</button>
            </div>
        </form>
    </section>
<?php else: ?>
    <!-- Menampilkan daftar siswa yang sudah terhubung -->
    <section class="ortu-students-stack">
        <?php foreach ($students as $stu): ?>
            <article class="card ortu-student-card" data-student-card data-student-name="<?= h(strtolower($stu['nama'] . ' ' . $stu['subjudul'])) ?>">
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

                <!-- Menampilkan status siswa dan tautan analitik detail -->
                <div class="student-card-foot">
                    <span class="pill <?= h($stu['status_pill']) ?>"><?= h($stu['status']) ?></span>
                    <a href="<?= h(nara_url('kontrol', ['tab' => 'analitik', 'siswa' => $stu['id']])) ?>" class="pill pill-blue analytic-link">
                        Analitik Detail ›
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>