<?php
declare(strict_types=1);

$activeNav = 'home';
$details = nara_topic_details();
$slug = (string) ($_GET['topik'] ?? 'angka');
if (!isset($details[$slug])) {
    $slug = 'angka';
}
$topic = $details[$slug];
$items = $topic['items'] ?? [];
$pageTitle = 'NARA — ' . $topic['title'];

require __DIR__ . '/../../includes/siswa/header.php';
?>

<div class="page-header">
    <div class="page-header-left">
        <a href="<?= h(nara_url('pembelajaran')) ?>" class="btn-back" aria-label="Kembali ke Pembelajaran">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6" />
                <path d="M19 12H9" />
            </svg>
        </a>
        <div>
            <h1 class="page-title"><?= h($topic['title']) ?></h1>
            <p class="page-subtitle"><?= h($topic['subtitle']) ?></p>
        </div>
    </div>
</div>

<?php if (empty($items)): ?>
    <section class="card ortu-empty-activity">
        <strong>Belum ada materi di modul ini</strong>
        <p style="margin: 0;">Guru dapat menambahkan item materi melalui menu Kontrol → Kelola Modul.</p>
    </section>
<?php else: ?>
    <section class="huruf3d-grid" data-topic-3d>
        <!-- Panel Kiri: Stage Interaktif 3D -->
        <div class="dark-panel stage-panel">
            <div class="stage-hint-pill">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3a9 9 0 1 0 9 9" />
                    <path d="M17 3h4v4" />
                    <path d="M21 3 12 12" />
                </svg>
                <span data-stage-hint-text>Klik &amp; geser objek untuk memutar 3D!</span>
            </div>

            <div class="stage-canvas-wrap">
                <div data-stage-empty hidden>
                    <div class="stage-empty-box">
                        <span>Area Materi 3D</span>
                    </div>
                </div>

                <div class="stage-3d-viewport" data-stage-viewport>
                    <div class="topic-3d-object" data-topic-3d-object></div>
                </div>
            </div>

            <div class="topic-stage-meta">
                <h2 class="stage-title" data-stage-title><?= h((string) $items[0]['name']) ?></h2>
                <p class="topic-stage-sub" data-stage-hint-sub><?= h((string) $items[0]['hint']) ?></p>
                <div class="topic-stage-emoji" data-stage-emoji hidden></div>

                <div class="stage-controls">
                    <button type="button" class="stage-btn is-primary" data-btn-speak>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" />
                            <path d="M15.54 8.46a5 5 0 0 1 0 7.07" />
                            <path d="M19.07 4.93a10 10 0 0 1 0 14.14" />
                        </svg>
                        <span>Dengarkan</span>
                    </button>
                    <button type="button" class="stage-btn" data-btn-autorotate>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                            <path d="M3 3v5h5" />
                            <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                            <path d="M16 16h5v5" />
                        </svg>
                        <span>Putar Otomatis</span>
                    </button>
                    <button type="button" class="stage-btn" data-btn-reset>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                            <path d="M3 3v5h5" />
                        </svg>
                        <span>Reset</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Pilihan Item Materi 3D -->
        <div class="dark-panel">
            <div class="picker-header">
                <span class="picker-title">PILIH MATERI 3D:</span>
                <span class="picker-badge is-active" data-active-badge>Aktif: <?= h((string) $items[0]['name']) ?></span>
            </div>

            <div class="topic-3d-picker-grid" role="group" aria-label="Pilih materi pembelajaran 3D">
                <?php foreach ($items as $idx => $item): ?>
                    <button
                        type="button"
                        class="topic-3d-tile <?= $idx === 0 ? 'is-selected' : '' ?>"
                        aria-pressed="<?= $idx === 0 ? 'true' : 'false' ?>"
                        data-topic-item
                        data-item-slug="<?= h($slug) ?>"
                        data-item-code="<?= h((string) $item['code']) ?>"
                        data-item-name="<?= h((string) $item['name']) ?>"
                        data-item-hint="<?= h((string) $item['hint']) ?>"
                        data-item-color="<?= h((string) $item['color']) ?>"
                        data-item-emoji="<?= h((string) ($item['emoji'] ?? '')) ?>"
                        data-item-type="<?= h((string) ($item['type'] ?? 'default')) ?>"
                        data-item-image="<?= h((string) ($item['image_url'] ?? '')) ?>"
                        data-item-custom="<?= !empty($item['is_custom']) ? '1' : '0' ?>"
                    >
                        <?php if (!empty($item['is_custom']) && ($item['type'] ?? 'color') === 'image' && !empty($item['image_url'])): ?>
                            <span class="topic-3d-tile-thumb" style="background: <?= h((string) $item['color']) ?>;">
                                <img src="<?= h((string) $item['image_url']) ?>" alt="<?= h((string) $item['name']) ?>">
                            </span>
                        <?php else: ?>
                            <span class="topic-3d-tile-code" style="color: <?= h((string) $item['color']) ?>;">
                                <?= h((string) $item['code']) ?>
                            </span>
                        <?php endif; ?>
                        <span class="topic-3d-tile-name"><?= h((string) $item['name']) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php
require __DIR__ . '/../../includes/siswa/footer.php';
