<?php
declare(strict_types=1);

// Mengambil data pengguna, poin, dan ringkasan aktivitas bermain.
$user = nara_user();
$activeNav = 'reward';
$pageTitle = 'NARA — Reward';
$poin = (int) ($user['poin'] ?? 960);
$summary = nara_bermain_summary();
$bintang = $summary['bintang'];
$target = (int) ($user['target_bintang'] ?? 100);

// Menghitung jumlah bintang berdasarkan target yang telah dicapai.
$filledStars = $bintang >= $target ? 5 : max(0, min(4, (int) floor(($bintang / max(1, $target)) * 5)));

// Memanggil header halaman siswa.
require __DIR__ . '/../../includes/siswa/header.php';
?>

<!-- Menampilkan informasi reward dan jumlah bintang pengguna. -->
<section class="card reward-card">
    <div class="reward-avatar-ring" aria-hidden="true">
        <?= h((string) $user['inisial']) ?>
    </div>

    <div class="reward-stars-pill" aria-label="<?= $filledStars ?> dari 5 bintang">
        <?php for ($i = 1; $i <= 5; $i++): ?>
            <span><?= $i <= $filledStars ? '★' : '☆' ?></span>
        <?php endfor; ?>
    </div>

    <h1 class="reward-big-count"><?= $bintang ?> Bintang</h1>

    <span class="pill pill-blue">
        <span class="js-user-points"><?= h(nara_format_poin($poin)) ?></span> / 100 Poin Latihan &amp; Bermain
    </span>

    <!-- Menampilkan pesan dan progres pencapaian pengguna. -->
    <div class="reward-note-box">
        <h3>Hebat sekali, <?= h((string) $user['nama']) ?>!</h3>
        <p>
            <?php if ($bintang >= $target): ?>
                Target 100 bintangmu sudah tercapai! Semua latihan modul bermain sudah diselesaikan!
            <?php elseif ($bintang >= 50): ?>
                Bintangmu sudah hampir penuh. Terus semangat selesaikan latihan bermain ya!
            <?php else: ?>
                Ayo kerjakan latihan di menu Bermain untuk mengumpulkan hingga 100 bintang!
            <?php endif; ?>
        </p>
        <p style="margin-top: 8px; font-weight: 700; color: var(--primary);">
            Progres Bermain: <?= (int) $summary['solved_exercises'] ?>/<?= (int) $summary['total_exercises'] ?> latihan · <?= (int) $summary['completed_modules'] ?>/<?= (int) $summary['total_modules'] ?> modul selesai
        </p>
    </div>

    <!-- Menyediakan tombol menuju halaman pembelajaran dan bermain. -->
    <div class="reward-actions">
        <a href="<?= h(nara_url('pembelajaran')) ?>" class="btn-soft">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
            </svg>
            <span>Belajar</span>
        </a>
        <a href="<?= h(nara_url('bermain')) ?>" class="btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="6" x2="10" y1="11" y2="11"/>
                <line x1="8" x2="8" y1="9" y2="13"/>
                <line x1="15" x2="15.01" y1="12" y2="12"/>
                <line x1="18" x2="18.01" y1="10" y2="10"/>
                <path d="M17.32 5H6.68a4 4 0 0 0-3.978 3.59c-.006.052-.01.101-.017.152C2.604 9.416 2 14.456 2 16a3 3 0 0 0 3 3c1 0 1.5-.5 2-1l1.414-1.414A2 2 0 0 1 9.828 16h4.344a2 2 0 0 1 1.414.586L17 18c.5.5 1 1 2 1a3 3 0 0 0 3-3c0-1.545-.604-6.584-.685-7.258-.007-.05-.011-.1-.017-.151A4 4 0 0 0 17.32 5z"/>
            </svg>
            <span>Bermain</span>
        </a>
    </div>
</section>

<?php
// Memanggil footer halaman siswa.
require __DIR__ . '/../../includes/siswa/footer.php';