<?php
declare(strict_types=1);

/**
 * Render gambar atau SVG maskot NARA.
 */
function nara_render_mascot(): string
{
    foreach (['mascot.jpg', 'mascot.png'] as $file) {
        $fullPath = __DIR__ . '/../assets/images/' . $file;
        if (file_exists($fullPath)) {
            $ver = (int) @filemtime($fullPath);
            return '<img src="assets/images/' . $file . '?v=' . $ver . '" alt="Maskot NARA" class="mascot-img">';
        }
    }
    return <<<'HTML'
    <svg class="mascot-svg" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Maskot NARA">
        <ellipse cx="60" cy="72" rx="34" ry="30" fill="#FFFFFF" stroke="#B7DCF6" stroke-width="2.5"/>
        <circle cx="34" cy="40" r="10" fill="#FFFFFF" stroke="#B7DCF6" stroke-width="2.5"/>
        <circle cx="86" cy="40" r="10" fill="#FFFFFF" stroke="#B7DCF6" stroke-width="2.5"/>
        <circle cx="34" cy="40" r="5" fill="#9BD0F5"/>
        <circle cx="86" cy="40" r="5" fill="#9BD0F5"/>
        <circle cx="60" cy="54" r="24" fill="#FFFFFF" stroke="#B7DCF6" stroke-width="2.5"/>
        <ellipse cx="60" cy="57" rx="16" ry="12" fill="#DDF0FD"/>
        <circle cx="53" cy="54" r="2.8" fill="#0F2942"/>
        <circle cx="67" cy="54" r="2.8" fill="#0F2942"/>
        <path d="M55 61c2 2.5 8 2.5 10 0" stroke="#0F2942" stroke-width="2.2" stroke-linecap="round"/>
        <path d="M40 73c12 5 28 5 40 0v12c-12 5-28 5-40 0V73Z" fill="#B6243A"/>
        <path d="M62 79h11v18l-5.5-3.5L62 97V79Z" fill="#981B2E"/>
    </svg>
    HTML;
}

/**
 * Render gambar ilustrasi kartu Belajar/Bermain pada beranda.
 */
function nara_render_home_card_media(string $type): string
{
    $config = ($type === 'belajar')
        ? [
            'files'    => ['card-belajar.jpg', 'card-belajar.png'],
            'alt'      => 'Ilustrasi Belajar',
            'fallback' => '👧🏻📖 ⭐ 👦🏻📘',
        ]
        : [
            'files'    => ['card-bermain.jpg', 'card-bermain.png'],
            'alt'      => 'Ilustrasi Bermain',
            'fallback' => '🧒🏽📱👧🏻 🅰️🅱️',
        ];

    foreach ($config['files'] as $file) {
        $fullPath = __DIR__ . '/../assets/images/' . $file;
        if (file_exists($fullPath)) {
            $ver = (int) @filemtime($fullPath);
            return '<img src="assets/images/' . $file . '?v=' . $ver . '" alt="' . h($config['alt']) . '" class="home-card-img">';
        }
    }

    return '<div class="home-card-svg-wrap"><span class="emoji-scene">' . $config['fallback'] . '</span></div>';
}

/**
 * Render ilustrasi SVG untuk kartu topik pembelajaran.
 */
function nara_render_topic_illustration(string $slug): string
{
    $imageMap = [
        'huruf'     => ['file' => 'topic-huruf.jpg', 'alt' => 'Ilustrasi Huruf'],
        'angka'     => ['file' => 'topic-angka.jpg', 'alt' => 'Ilustrasi Angka'],
        'bentuk'    => ['file' => 'topic-bentuk.jpg', 'alt' => 'Ilustrasi Bentuk'],
        'astronomi' => ['file' => 'topic-astronomi.jpg', 'alt' => 'Ilustrasi Astronomi'],
        'buah'      => ['file' => 'topic-buah.jpg', 'alt' => 'Ilustrasi Buah'],
    ];

    if ($slug === 'html' || strpos($slug, 'custom-html-') === 0) {
        $imageMap[$slug] = ['file' => 'topic-html.jpg', 'alt' => 'Ilustrasi HTML'];
    }

    if (isset($imageMap[$slug])) {
        $file = $imageMap[$slug]['file'];
        $fullPath = __DIR__ . '/../assets/images/' . $file;
        if (file_exists($fullPath)) {
            $ver = (int) @filemtime($fullPath);
            return '<img src="assets/images/' . $file . '?v=' . $ver . '" alt="' . h($imageMap[$slug]['alt']) . '" class="topic-img">';
        }
    }

    switch ($slug) {
        case 'huruf':
            return <<<'HTML'
            <svg viewBox="0 0 220 140" class="topic-svg" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <g transform="translate(52,16)">
                    <polygon points="58,6 108,30 58,54 8,30" fill="#B5E5CF" stroke="#475569" stroke-width="2.2" stroke-linejoin="round"/>
                    <polygon points="8,30 58,54 58,108 8,84" fill="#F8C7CE" stroke="#475569" stroke-width="2.2" stroke-linejoin="round"/>
                    <polygon points="58,54 108,30 108,84 58,108" fill="#FBE6A2" stroke="#475569" stroke-width="2.2" stroke-linejoin="round"/>
                    <text x="58" y="37" text-anchor="middle" font-size="22" font-weight="800" fill="#0F4C81" transform="skewX(-20) translate(12,0)">C</text>
                    <text x="33" y="79" text-anchor="middle" font-size="28" font-weight="800" fill="#0F4C81">A</text>
                    <text x="83" y="79" text-anchor="middle" font-size="28" font-weight="800" fill="#0F4C81">B</text>
                </g>
            </svg>
            HTML;

        case 'angka':
            return <<<'HTML'
            <svg viewBox="0 0 220 140" class="topic-svg" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <g transform="translate(18,46)">
                    <rect x="0" y="4" width="40" height="40" rx="10" fill="#FBBF24" stroke="#F59E0B" stroke-width="2"/>
                    <text x="20" y="32" text-anchor="middle" font-size="22" font-weight="800" fill="#FFFFFF">2</text>
                    <rect x="48" y="4" width="40" height="40" rx="10" fill="#FB923C" stroke="#EA580C" stroke-width="2"/>
                    <text x="68" y="32" text-anchor="middle" font-size="22" font-weight="800" fill="#FFFFFF">8</text>
                    <rect x="96" y="4" width="40" height="40" rx="10" fill="#A3E635" stroke="#65A30D" stroke-width="2"/>
                    <text x="116" y="32" text-anchor="middle" font-size="22" font-weight="800" fill="#FFFFFF">4</text>
                    <rect x="144" y="4" width="40" height="40" rx="10" fill="#EC4899" stroke="#DB2777" stroke-width="2"/>
                    <text x="164" y="32" text-anchor="middle" font-size="22" font-weight="800" fill="#FFFFFF">0</text>
                </g>
            </svg>
            HTML;

        case 'bentuk':
            return <<<'HTML'
            <svg viewBox="0 0 220 140" class="topic-svg" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <rect x="42" y="74" width="32" height="32" rx="4" fill="#A5B4FC"/>
                <polygon points="42,74 52,66 84,66 74,74" fill="#C7D2FE"/>
                <polygon points="74,74 84,66 84,98 74,106" fill="#818CF8"/>
                <rect x="96" y="28" width="18" height="78" rx="4" fill="#FED7AA"/>
                <circle cx="84" cy="94" r="14" fill="#FDA4AF"/>
                <polygon points="124,42 106,106 142,106" fill="#FDE68A"/>
                <rect x="148" y="48" width="26" height="58" rx="10" fill="#A7F3D0"/>
                <ellipse cx="161" cy="51" rx="13" ry="5" fill="#D1FAE5"/>
            </svg>
            HTML;

        case 'astronomi':
            return <<<'HTML'
            <svg viewBox="0 0 220 140" class="topic-svg" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="planetGrad" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#FDE68A"/>
                        <stop offset="50%" stop-color="#FBCFE8"/>
                        <stop offset="100%" stop-color="#BAE6FD"/>
                    </linearGradient>
                </defs>
                <circle cx="54" cy="36" r="5" fill="#F9A8D4"/>
                <circle cx="166" cy="34" r="4" fill="#93C5FD"/>
                <circle cx="172" cy="96" r="6" fill="#C4B5FD"/>
                <circle cx="48" cy="102" r="4" fill="#FCD34D"/>
                <circle cx="110" cy="70" r="34" fill="url(#planetGrad)" stroke="#94A3B8" stroke-width="1.5"/>
                <ellipse cx="110" cy="70" rx="58" ry="15" transform="rotate(-18 110 70)" stroke="#A5B4FC" stroke-width="6" opacity="0.85"/>
                <ellipse cx="110" cy="70" rx="52" ry="12" transform="rotate(-18 110 70)" stroke="#F9A8D4" stroke-width="2.5" opacity="0.85"/>
            </svg>
            HTML;

        case 'buah':
            return <<<'HTML'
            <svg viewBox="0 0 220 140" class="topic-svg" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <!-- Cute Apple, Orange, Banana pastel composition -->
                <path d="M56 84c-8-18 10-34 26-26 16-8 34 8 26 26-7 16-18 24-26 22-8 2-19-6-26-22Z" fill="#FDA4AF" stroke="#E11D48" stroke-width="2"/>
                <path d="M82 54c2-8 8-12 14-12" stroke="#15803D" stroke-width="2.5" stroke-linecap="round"/>
                <ellipse cx="90" cy="48" rx="8" ry="4" transform="rotate(-25 90 48)" fill="#86EFAC" stroke="#15803D" stroke-width="1.5"/>
                <circle cx="136" cy="82" r="24" fill="#FDBA74" stroke="#EA580C" stroke-width="2"/>
                <ellipse cx="144" cy="56" rx="8" ry="4" transform="rotate(20 144 56)" fill="#86EFAC" stroke="#15803D" stroke-width="1.5"/>
                <path d="M104 96c16 14 44 12 58-6-10 22-44 26-58 6Z" fill="#FDE047" stroke="#CA8A04" stroke-width="2"/>
            </svg>
            HTML;

        default:
            return <<<'HTML'
            <svg viewBox="0 0 220 140" class="topic-svg" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <rect x="44" y="28" width="132" height="84" rx="18" fill="#E5F2FE" stroke="#93C5FD" stroke-width="2"/>
                <circle cx="82" cy="70" r="20" fill="#60A5FA"/>
                <circle cx="114" cy="70" r="20" fill="#FBBF24"/>
                <circle cx="146" cy="70" r="20" fill="#F472B6"/>
            </svg>
            HTML;
    }
}

/**
 * Render thumbnail mini untuk kartu modul kuis Bermain.
 */
function nara_render_play_thumb(string $slug): string
{
    switch ($slug) {
        case 'melengkapi-huruf':
            return <<<'HTML'
            <div class="play-thumb-inner">
                <div class="mini-tiles">
                    <span class="mini-tile">B</span>
                    <span class="mini-tile is-blank">_</span>
                    <span class="mini-tile">K</span>
                    <span class="mini-tile">U</span>
                </div>
            </div>
            HTML;
        case 'menulis-kata':
            return <<<'HTML'
            <div class="play-thumb-inner">
                <div class="mini-tiles">
                    <span class="mini-tile is-blue">L</span>
                    <span class="mini-tile is-blue">O</span>
                    <span class="mini-tile is-blue">B</span>
                    <span class="mini-tile is-blue">A</span>
                </div>
            </div>
            HTML;
        case 'mengenal-hewan':
            return <<<'HTML'
            <div class="play-thumb-inner">
                <div class="mini-animal-row">
                    <span>🐱</span><span>🐘</span><span>🐰</span>
                </div>
            </div>
            HTML;
        case 'menebak-warna':
        default:
            return <<<'HTML'
            <div class="play-thumb-inner">
                <div class="mini-swatches">
                    <span style="background:#2563EB"></span>
                    <span style="background:#16A34A"></span>
                    <span style="background:#F59E0B"></span>
                    <span style="background:#EC4899"></span>
                </div>
            </div>
            HTML;
    }
}

/**
 * Mengembalikan label/ikon singkat untuk kartu modul guru.
 */
function nara_module_icon_label(string $slug): string
{
    $icons = [
        'huruf'            => 'Tt',
        'angka'            => '🔢',
        'bentuk'           => '▲',
        'astronomi'        => '🪐',
        'buah'             => '🍎',
        'melengkapi-huruf' => 'Tt',
        'menulis-kata'     => '✏️',
        'mengenal-hewan'   => '🐾',
        'menebak-warna'    => '🎨',
    ];
    return $icons[$slug] ?? '📘';
}
