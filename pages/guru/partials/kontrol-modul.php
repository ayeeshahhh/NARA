<?php

declare(strict_types=1);

/**
 * Partial tab Kelola Modul & modal Tambah Modul / Item (Portal Guru).
 */

// Mengambil data modul bawaan, modul tambahan, dan pilihan warna
$topics = $topics ?? nara_learning_topics();
$builtinTopics = $builtinTopics ?? array_values(array_filter($topics, static fn(array $t): bool => !empty($t['builtin'])));
$customTopics = $customTopics ?? array_values(array_filter($topics, static fn(array $t): bool => empty($t['builtin'])));
$palette = $palette ?? nara_module_color_palette();
?>

<div class="modul-header-row">
    <div>
        <h2 class="modul-section-title">Modul Pembelajaran</h2>
        <p class="page-subtitle">Kelola modul bawaan atau tambahkan modul baru sesuai kebutuhan kelas.</p>
    </div>

    <button type="button" class="btn-primary" data-open-module-modal>
        + Tambah Modul
    </button>
</div>

<!-- Menampilkan daftar modul bawaan -->
<div class="modul-subhead">
    <span>Modul Bawaan</span>
    <span><?= count($builtinTopics) ?> Modul Tersedia</span>
</div>

<section class="modul-grid">
    <?php foreach ($builtinTopics as $top): ?>
        <div class="card modul-row-card">
            <div class="modul-row-left">
                <span class="modul-icon-box is-<?= h($top['slug']) ?>" aria-hidden="true">
                    <?= nara_module_icon_label($top['slug']) ?>
                </span>
                <div>
                    <h3><?= h($top['label']) ?></h3>
                    <p><?= h($top['desc']) ?></p>
                </div>
            </div>
            <span class="pill pill-blue">Bawaan</span>
        </div>
    <?php endforeach; ?>
</section>

<?php if (!empty($customTopics)): ?>
    <!-- Menampilkan modul tambahan yang dibuat oleh guru -->
    <div class="modul-subhead" style="margin-top: 26px;">
        <span>Modul Tambahan</span>
        <span><?= count($customTopics) ?> Modul Ditambahkan</span>
    </div>

    <section class="modul-grid">
        <?php foreach ($customTopics as $top): ?>
            <div class="card modul-row-card">
                <div class="modul-row-left">
                    <span class="modul-icon-box is-custom" aria-hidden="true">📘</span>
                    <div>
                        <h3><?= h($top['label']) ?></h3>
                        <p><?= h($top['desc']) ?> (<?= count($top['items'] ?? []) ?> item)</p>
                    </div>
                </div>
                <div class="modul-row-actions">
                    <a href="<?= h($top['href']) ?>" class="pill pill-blue">Buka</a>

                    <!-- Form untuk menghapus modul tambahan -->
                    <form method="post" action="index.php" style="margin:0;">
                        <input type="hidden" name="action" value="delete_module">
                        <input type="hidden" name="slug" value="<?= h($top['slug']) ?>">
                        <button type="submit" class="pill pill-pink" style="border:0;cursor:pointer;">Hapus</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<!-- Modal 1: Form untuk menambahkan modul baru -->
<div class="modal-backdrop" data-modal-module hidden>
    <div class="modal-card guru-modal-card" role="dialog" aria-modal="true" aria-labelledby="modal-module-title">
        <div class="guru-modal-head">
            <div class="guru-modal-title-wrap">
                <span class="guru-modal-icon" aria-hidden="true">+</span>
                <h2 id="modal-module-title">Tambah Modul Baru</h2>
            </div>
            <button type="button" class="modal-close-x" aria-label="Tutup" data-close-module-modal>×</button>
        </div>

        <form method="post" action="index.php" class="guru-modal-form" data-module-form>
            <input type="hidden" name="action" value="create_module">
            <input type="hidden" name="items_json" value="[]" data-module-items-json>

            <div class="form-field">
                <label for="new-module-title">Nama Modul</label>
                <input
                    id="new-module-title"
                    name="title"
                    type="text"
                    class="input-control modal-pill-input"
                    placeholder="Contoh: WARNA"
                    required>
            </div>

            <div class="form-field">
                <label for="new-module-desc">Deskripsi (Opsional)</label>
                <input
                    id="new-module-desc"
                    name="desc"
                    type="text"
                    class="input-control modal-pill-input"
                    placeholder="Belajar mengenal warna...">
            </div>

            <div class="form-field">
                <div class="konten-modul-head">
                    <label>Konten Modul</label>
                    <button type="button" class="link-add-item" data-open-item-modal>+ Tambah Item</button>
                </div>

                <!-- Tempat menampilkan item yang ditambahkan ke modul -->
                <div class="konten-items-box" data-module-items-list>
                    <p class="konten-empty-text">Belum ada item. Klik "Tambah Item" untuk menambahkan.</p>
                </div>
            </div>

            <div class="guru-modal-actions">
                <button type="button" class="btn-outline-pill" data-close-module-modal>Batal</button>
                <button type="submit" class="btn-primary">Simpan Modul</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Form untuk menambahkan item ke dalam modul -->
<div class="modal-backdrop" data-modal-item hidden>
    <div class="modal-card guru-modal-card" role="dialog" aria-modal="true" aria-labelledby="modal-item-title">
        <div class="guru-modal-head">
            <h2 id="modal-item-title">Tambah Item</h2>
            <button type="button" class="modal-close-x" aria-label="Tutup" data-close-item-modal>×</button>
        </div>

        <div class="guru-modal-form">
            <div class="form-field">
                <label>Tipe Konten</label>
                <div class="content-type-toggle">
                    <button type="button" class="type-pill is-active" data-item-type-btn="color">Hanya Warna</button>
                    <button type="button" class="type-pill" data-item-type-btn="image">Gambar</button>
                </div>
            </div>

            <div class="form-field">
                <label for="item-name-input">Nama Item</label>
                <input
                    id="item-name-input"
                    type="text"
                    class="input-control modal-pill-input"
                    placeholder="Contoh: Apel / A / Merah"
                    data-item-name>
            </div>

            <!-- Input gambar ditampilkan jika tipe konten berupa gambar -->
            <div class="item-image-fields" data-item-image-fields hidden>
                <div class="form-field">
                    <label>Pilih Gambar Konten</label>
                    <label class="upload-drop-box">
                        <input type="file" accept="image/*" hidden data-item-file>
                        <span class="upload-icon" aria-hidden="true">🖼️</span>
                        <span class="upload-text" data-item-file-label>Ketuk untuk memilih dari galeri</span>
                    </label>
                </div>

                <div class="form-field">
                    <label for="item-url-input">Atau Masukkan URL Gambar (Opsional)</label>
                    <input
                        id="item-url-input"
                        type="url"
                        class="input-control modal-pill-input"
                        placeholder="Contoh: https://link-gambar..."
                        data-item-url>
                </div>
            </div>

            <!-- Menampilkan pilihan warna dari palette -->
            <div class="form-field">
                <label data-item-color-label>Pilih Warna</label>
                <div class="color-swatch-grid">
                    <?php foreach ($palette as $idx => $swatch): ?>
                        <button
                            type="button"
                            class="color-swatch-btn <?= $idx === 0 ? 'is-selected' : '' ?>"
                            style="background: <?= h($swatch['hex']) ?>;"
                            aria-label="<?= h($swatch['label']) ?>"
                            data-item-swatch="<?= h($swatch['hex']) ?>">
                            <span aria-hidden="true">✓</span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="guru-modal-actions is-right">
                <button type="button" class="btn-text-cancel" data-close-item-modal>Batal</button>
                <button type="button" class="btn-primary" data-confirm-add-item>Tambah</button>
            </div>
        </div>
    </div>
</div>