<?php
declare(strict_types=1);

$user = nara_user();
$activeNav = 'home';
$modules = nara_game_modules();
$slug = (string) ($_GET['modul'] ?? 'melengkapi-huruf');
if (!isset($modules[$slug])) {
    $slug = 'melengkapi-huruf';
}
$module = $modules[$slug];
$questions = $module['questions'];
$total = count($questions);

$isDone = isset($_GET['selesai']) && $_GET['selesai'] === '1';
$no = max(1, min($total, (int) ($_GET['no'] ?? 1)));
$question = $questions[$no - 1];
$progressPct = (int) round(($no / $total) * 100);

$pageTitle = 'NARA — ' . $module['title'];

require __DIR__ . '/../../includes/orangtua/header.php';
?>

<div class="quiz-shell">
    <div class="page-header">
        <div class="page-header-left">
            <a href="<?= h(nara_url('bermain')) ?>" class="btn-back" aria-label="Kembali ke Bermain">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6"/>
                    <path d="M19 12H9"/>
                </svg>
            </a>
            <div>
                <h1 class="page-title"><?= h($module['title']) ?></h1>
                <p class="page-subtitle">
                    <?= $isDone ? 'Latihan Selesai!' : 'Soal ' . $no . ' dari ' . $total ?>
                </p>
            </div>
        </div>

        <span class="pill pill-slate">Mode Orang Tua · Tanpa Poin</span>
    </div>

    <?php if ($isDone): ?>
        <section class="card quiz-finish-card">
            <span class="pill pill-peach">🏆 Tinjauan Selesai!</span>
            <h2 class="reward-big-count" style="margin-top: 16px;">Hebat, <?= h((string) $user['nama']) ?>!</h2>
            <p class="page-subtitle" style="font-size: 14px; margin-bottom: 24px;">
                Anda telah meninjau semua soal di modul <strong><?= h($module['title']) ?></strong> tanpa mengubah progres poin siswa.
            </p>
            <div class="reward-actions">
                <a href="<?= h(nara_url('bermain')) ?>" class="btn-soft">Pilih Modul Lain</a>
                <a href="<?= h(nara_url('home')) ?>" class="btn-primary">Kembali ke Home →</a>
            </div>
        </section>
    <?php else: ?>
        <?php
        $nextUrl = $no < $total
            ? nara_url('soal', ['modul' => $slug, 'no' => $no + 1])
            : nara_url('soal', ['modul' => $slug, 'selesai' => 1]);
        ?>
        <section
            class="card quiz-card"
            data-quiz
            data-modul="<?= h($slug) ?>"
            data-soal-index="<?= $no - 1 ?>"
            data-answer="<?= h($question['answer']) ?>"
            data-points="0"
            data-is-last="<?= $no === $total ? '1' : '0' ?>"
            data-next-url="<?= h($nextUrl) ?>"
        >
            <div class="quiz-progress-meta">
                <span class="quiz-progress-label">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"/>
                    </svg>
                    Progres Latihan
                </span>
                <span class="pill pill-slate">Mode Orang Tua (Tanpa Poin)</span>
            </div>

            <div class="quiz-progress-track">
                <div class="quiz-progress-fill" style="width: <?= $progressPct ?>%;"></div>
            </div>

            <div class="quiz-question-box">
                <span class="quiz-badge">✨ <?= h($question['badge']) ?></span>

                <?php if (!empty($question['color_swatch'])): ?>
                    <div class="quiz-swatch-box" style="background: <?= h($question['color_swatch']) ?>;"></div>
                <?php else: ?>
                    <div class="quiz-word-card"><?= h($question['display']) ?></div>
                <?php endif; ?>

                <p class="quiz-prompt"><?= h($question['prompt']) ?></p>

                <?php
                $rawDisplay = (string) ($question['display'] ?? '');
                $cleanDisplay = trim(preg_replace('/\s+/', ' ', str_replace(['_', '-', '—'], [' kosong ', ' ', ', '], preg_replace('/[\x{1F300}-\x{1FAFF}]/u', '', $rawDisplay))));
                $speakQuestion = $cleanDisplay !== ''
                    ? $cleanDisplay . '. ' . $question['prompt']
                    : (string) $question['prompt'];
                ?>
                <div class="quiz-voice-bar">
                    <button
                        type="button"
                        class="quiz-voice-btn is-speak"
                        data-speak-text="<?= h($speakQuestion) ?>"
                    >
                        <span aria-hidden="true">🔊</span>
                        <span>Dengarkan</span>
                    </button>

                    <button
                        type="button"
                        class="quiz-voice-btn is-mic"
                        data-voice-note-btn
                    >
                        <span class="voice-mic-dot" aria-hidden="true">🎤</span>
                        <span data-voice-btn-label>Voice Note (Ucapkan)</span>
                    </button>
                </div>

                <div class="quiz-voice-status" data-voice-note-status>
                    Ketuk <strong>Voice Note</strong> lalu ucapkan kata, huruf, atau jawaban!
                </div>
                <audio class="quiz-voice-audio" controls hidden data-voice-playback></audio>
            </div>

            <div class="quiz-options">
                <?php foreach ($question['options'] as $opt): ?>
                    <?php
                    $completedWord = '';
                    if (strpos($rawDisplay, '_') !== false) {
                        $completedWord = str_replace([' ', '_'], ['', (string) $opt['label']], $rawDisplay);
                    }
                    ?>
                    <button
                        type="button"
                        class="quiz-option"
                        data-option-key="<?= h($opt['key']) ?>"
                        data-option-label="<?= h($opt['label']) ?>"
                        data-option-word="<?= h($completedWord) ?>"
                    >
                        <span class="option-key"><?= h($opt['key']) ?></span>
                        <span><?= h($opt['label']) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="quiz-bottom">
                <div class="quiz-tip" data-quiz-tip>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/>
                        <path d="M9 18h6"/>
                        <path d="M10 22h4"/>
                    </svg>
                    <span>Pilih salah satu jawaban di atas.</span>
                </div>

                <a href="<?= h($nextUrl) ?>" class="btn-primary" data-next-btn>
                    <?= $no < $total ? 'Soal Berikutnya →' : 'Selesaikan Latihan →' ?>
                </a>
            </div>
        </section>

        <!-- Modal Jawaban Salah -->
        <div class="modal-backdrop" data-modal-wrong hidden>
            <div class="feedback-modal is-wrong" role="dialog" aria-modal="true" aria-labelledby="wrong-title">
                <div class="feedback-badge">! Kurang Tepat</div>
                <h2 class="feedback-title" id="wrong-title">SALAH!</h2>
                <p class="feedback-sub">Ayo coba lagi!</p>
                <button type="button" class="btn-danger" data-close-wrong>
                    ↻ Coba Lagi
                </button>
            </div>
        </div>

        <!-- Modal Jawaban Benar -->
        <div class="modal-backdrop" data-modal-correct hidden>
            <div class="feedback-modal is-correct" role="dialog" aria-modal="true" aria-labelledby="correct-title">
                <div class="feedback-badge">✓ Jawaban Tepat</div>
                <h2 class="feedback-title" id="correct-title">BENAR!</h2>
                <p class="feedback-sub">Jawaban sesuai kunci soal.</p>
                <a href="<?= h($nextUrl) ?>" class="btn-primary">
                    <?= $no < $total ? 'Soal Berikutnya →' : 'Lihat Hasil →' ?>
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
require __DIR__ . '/../../includes/orangtua/footer.php';
