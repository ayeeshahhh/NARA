(() => {
    'use strict';

    /**
     * Mengucapkan teks berbahasa Indonesia menggunakan Web Speech API.
     */
    function speakIndonesian(text) {
        if (!('speechSynthesis' in window) || !text) return;
        try {
            window.speechSynthesis.cancel();
            const utter = new SpeechSynthesisUtterance(text);
            utter.lang = 'id-ID';
            utter.rate = 0.92;
            window.speechSynthesis.speak(utter);
        } catch (_) {
            // Abaikan error speech synthesis di browser yang membatasi audio
        }
    }

    /**
     * 1. Dropdown profil pengguna pada topbar.
     */
    function initNavbarDropdown() {
        const dropdown = document.querySelector('[data-dropdown]');
        if (!dropdown) return;

        const toggle = dropdown.querySelector('[data-dropdown-toggle]');
        const menu = dropdown.querySelector('[data-dropdown-menu]');

        toggle?.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !menu.hasAttribute('hidden');
            if (isOpen) {
                menu.setAttribute('hidden', '');
                toggle.setAttribute('aria-expanded', 'false');
            } else {
                menu.removeAttribute('hidden');
                toggle.setAttribute('aria-expanded', 'true');
            }
        });

        document.addEventListener('click', (e) => {
            if (!dropdown.contains(e.target)) {
                menu.setAttribute('hidden', '');
                toggle?.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /**
     * 2. Tombol suara pada kartu materi pembelajaran.
     */
    function initSpeakButtons() {
        document.querySelectorAll('[data-speak-text]').forEach((btn) => {
            btn.addEventListener('click', () => {
                speakIndonesian(btn.getAttribute('data-speak-text') || '');
            });
        });
    }

    /**
     * Helper warna & pengontrol drag/putar otomatis untuk stage 3D Pembelajaran.
     */
    function shadeHexColor(hex, factor) {
        const clean = String(hex || '#3B82F6').replace('#', '');
        if (!/^[0-9a-fA-F]{6}$/.test(clean)) return 'rgb(40, 80, 140)';
        const r = Math.min(255, Math.max(0, Math.round(parseInt(clean.slice(0, 2), 16) * factor)));
        const g = Math.min(255, Math.max(0, Math.round(parseInt(clean.slice(2, 4), 16) * factor)));
        const b = Math.min(255, Math.max(0, Math.round(parseInt(clean.slice(4, 6), 16) * factor)));
        return `rgb(${r}, ${g}, ${b})`;
    }

    function create3DStageController({ viewportEl, objectEl, btnAuto, btnReset, canRotate }) {
        let rotX = -12;
        let rotY = -18;
        let autoRotate = false;
        let rafId = null;
        let isDragging = false;
        let lastX = 0;
        let lastY = 0;

        function applyTransform() {
            if (!objectEl) return;
            objectEl.style.transform = `rotateX(${rotX}deg) rotateY(${rotY}deg)`;
        }

        function stopAutoRotate() {
            autoRotate = false;
            btnAuto?.classList.remove('is-active');
            if (rafId) {
                cancelAnimationFrame(rafId);
                rafId = null;
            }
        }

        function tickAutoRotate() {
            if (!autoRotate) return;
            rotY = (rotY + 0.8) % 360;
            applyTransform();
            rafId = requestAnimationFrame(tickAutoRotate);
        }

        function resetView() {
            stopAutoRotate();
            rotX = -12;
            rotY = -18;
            applyTransform();
        }

        viewportEl?.addEventListener('pointerdown', (e) => {
            if (!canRotate()) return;
            isDragging = true;
            lastX = e.clientX;
            lastY = e.clientY;
            viewportEl.setPointerCapture(e.pointerId);
        });

        viewportEl?.addEventListener('pointermove', (e) => {
            if (!isDragging) return;
            const dx = e.clientX - lastX;
            const dy = e.clientY - lastY;
            lastX = e.clientX;
            lastY = e.clientY;
            rotY += dx * 0.7;
            rotX = Math.max(-65, Math.min(65, rotX - dy * 0.55));
            applyTransform();
        });

        const endDrag = () => {
            isDragging = false;
        };
        viewportEl?.addEventListener('pointerup', endDrag);
        viewportEl?.addEventListener('pointercancel', endDrag);

        btnAuto?.addEventListener('click', () => {
            if (!canRotate()) return;
            if (autoRotate) {
                stopAutoRotate();
            } else {
                autoRotate = true;
                btnAuto.classList.add('is-active');
                tickAutoRotate();
            }
        });

        btnReset?.addEventListener('click', () => {
            if (!canRotate()) return;
            resetView();
        });

        return { applyTransform, resetView, stopAutoRotate };
    }

    /**
     * 3. Stage interaktif Belajar Huruf 3D.
     */
    function initHuruf3D() {
        const huruf3d = document.querySelector('[data-huruf3d]');
        if (!huruf3d) return;

        const emptyEl = huruf3d.querySelector('[data-stage-empty]');
        const viewportEl = huruf3d.querySelector('[data-stage-viewport]');
        const objectEl = huruf3d.querySelector('[data-letter-3d]');
        const titleEl = huruf3d.querySelector('[data-stage-title]');
        const hintTextEl = huruf3d.querySelector('[data-stage-hint-text]');
        const activeBadgeEl = huruf3d.querySelector('[data-active-badge]');
        const btnSpeak = huruf3d.querySelector('[data-btn-speak]');
        const btnAuto = huruf3d.querySelector('[data-btn-autorotate]');
        const btnReset = huruf3d.querySelector('[data-btn-reset]');
        const letterButtons = huruf3d.querySelectorAll('[data-letter-btn]');

        let currentLetter = huruf3d.getAttribute('data-initial-letter') || '';
        const stage = create3DStageController({
            viewportEl,
            objectEl,
            btnAuto,
            btnReset,
            canRotate: () => Boolean(currentLetter),
        });

        function build3DExtrudedLetter(letter) {
            objectEl.innerHTML = '';
            const layers = 16;
            for (let i = 0; i < layers; i++) {
                const span = document.createElement('span');
                span.className = 'letter-3d-layer ' + (i === layers - 1 ? 'is-front' : 'is-back');
                span.textContent = letter;
                const z = (i - layers / 2) * 1.4;
                span.style.transform = `translateZ(${z}px)`;
                if (i < layers - 1) {
                    const shade = Math.round(70 + (i / layers) * 60);
                    span.style.color = `rgb(${shade + 50}, ${Math.round(shade * 0.58)}, ${Math.round(shade * 0.25)})`;
                }
                objectEl.appendChild(span);
            }
        }

        function selectLetter(letter) {
            currentLetter = letter;
            emptyEl.setAttribute('hidden', '');
            viewportEl.removeAttribute('hidden');
            build3DExtrudedLetter(letter);
            stage.applyTransform();

            titleEl.textContent = letter;
            titleEl.classList.remove('is-muted');
            hintTextEl.textContent = 'Klik & geser huruf untuk memutar 3D!';
            activeBadgeEl.textContent = `Aktif: ${letter}`;
            activeBadgeEl.classList.add('is-active');

            btnSpeak.disabled = false;
            btnSpeak.classList.add('is-primary');
            btnAuto.disabled = false;
            btnReset.disabled = false;

            letterButtons.forEach((btn) => {
                const isMatch = btn.getAttribute('data-letter-btn') === letter;
                btn.classList.toggle('is-selected', isMatch);
                btn.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
            });
        }

        letterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const letter = btn.getAttribute('data-letter-btn') || '';
                if (letter) selectLetter(letter);
            });
        });

        btnSpeak?.addEventListener('click', () => {
            if (!currentLetter) return;
            speakIndonesian(currentLetter);
        });

        if (currentLetter) {
            selectLetter(currentLetter);
        }
    }

    /**
     * 3b. Stage interaktif 3D untuk seluruh modul Pembelajaran (Angka, Bentuk, Astronomi, Buah, & Modul Tambahan).
     */
    function build3DShapeMarkup(name, fill, stroke, isFront) {
        const lower = String(name || '').toLowerCase();
        const strokeAttr = isFront ? `stroke="#ffffff" stroke-width="2.5"` : `stroke="${stroke}" stroke-width="1.5"`;
        const shine = isFront
            ? '<ellipse cx="44" cy="40" rx="16" ry="7" transform="rotate(-25 44 40)" fill="rgba(255,255,255,0.28)"/>'
            : '';

        if (lower.includes('lingkaran')) {
            return `<svg viewBox="0 0 120 120" class="topic-3d-svg"><circle cx="60" cy="60" r="44" fill="${fill}" ${strokeAttr}/>${shine}</svg>`;
        }
        if (lower.includes('segitiga')) {
            return `<svg viewBox="0 0 120 120" class="topic-3d-svg"><polygon points="60,14 108,100 12,100" fill="${fill}" stroke-linejoin="round" ${strokeAttr}/>${shine}</svg>`;
        }
        if (lower.includes('persegi panjang')) {
            return `<svg viewBox="0 0 120 120" class="topic-3d-svg"><rect x="8" y="30" width="104" height="60" rx="10" fill="${fill}" ${strokeAttr}/>${shine}</svg>`;
        }
        if (lower.includes('belah ketupat')) {
            return `<svg viewBox="0 0 120 120" class="topic-3d-svg"><polygon points="60,10 108,60 60,110 12,60" fill="${fill}" stroke-linejoin="round" ${strokeAttr}/>${shine}</svg>`;
        }
        if (lower.includes('bintang')) {
            return `<svg viewBox="0 0 120 120" class="topic-3d-svg"><polygon points="60,10 74,42 108,45 82,68 90,102 60,84 30,102 38,68 12,45 46,42" fill="${fill}" stroke-linejoin="round" ${strokeAttr}/>${shine}</svg>`;
        }
        return `<svg viewBox="0 0 120 120" class="topic-3d-svg"><rect x="18" y="18" width="84" height="84" rx="12" fill="${fill}" ${strokeAttr}/>${shine}</svg>`;
    }

    function build3DAstroMarkup(name, fill, isFront) {
        const lower = String(name || '').toLowerCase();
        if (lower.includes('matahari')) {
            return `<svg viewBox="0 0 120 120" class="topic-3d-svg">
                <g fill="${fill}">
                    <circle cx="60" cy="60" r="34" ${isFront ? 'stroke="#FEF08A" stroke-width="3"' : ''}/>
                    <polygon points="60,6 66,22 54,22"/>
                    <polygon points="60,114 66,98 54,98"/>
                    <polygon points="6,60 22,54 22,66"/>
                    <polygon points="114,60 98,54 98,66"/>
                    <polygon points="22,22 36,30 28,38"/>
                    <polygon points="98,98 84,90 92,82"/>
                    <polygon points="98,22 84,30 92,38"/>
                    <polygon points="22,98 36,90 28,82"/>
                </g>
                ${isFront ? '<circle cx="48" cy="48" r="10" fill="rgba(255,255,255,0.35)"/>' : ''}
            </svg>`;
        }
        if (lower.includes('bumi')) {
            return `<svg viewBox="0 0 120 120" class="topic-3d-svg">
                <circle cx="60" cy="60" r="44" fill="${fill}" ${isFront ? 'stroke="#BAE6FD" stroke-width="2.5"' : ''}/>
                ${isFront ? '<path d="M36 42c10-6 18 2 24 10 5 7-4 18-14 16-8-2-16-18-10-26Zm34 14c10-4 20 6 16 18-3 10-16 14-22 6-5-7-2-20 6-24Z" fill="#22C55E"/><ellipse cx="44" cy="36" rx="14" ry="6" transform="rotate(-25 44 36)" fill="rgba(255,255,255,0.28)"/>' : ''}
            </svg>`;
        }
        if (lower.includes('bulan')) {
            return `<svg viewBox="0 0 120 120" class="topic-3d-svg">
                <circle cx="60" cy="60" r="42" fill="${fill}" ${isFront ? 'stroke="#E2E8F0" stroke-width="2.5"' : ''}/>
                ${isFront ? '<circle cx="46" cy="48" r="8" fill="rgba(15,23,42,0.18)"/><circle cx="72" cy="70" r="10" fill="rgba(15,23,42,0.16)"/><circle cx="68" cy="38" r="5" fill="rgba(15,23,42,0.16)"/>' : ''}
            </svg>`;
        }
        if (lower.includes('mars')) {
            return `<svg viewBox="0 0 120 120" class="topic-3d-svg">
                <circle cx="60" cy="60" r="42" fill="${fill}" ${isFront ? 'stroke="#FECACA" stroke-width="2.5"' : ''}/>
                ${isFront ? '<ellipse cx="52" cy="54" rx="14" ry="7" fill="rgba(127,29,29,0.28)"/><circle cx="72" cy="72" r="7" fill="rgba(127,29,29,0.22)"/><ellipse cx="44" cy="38" rx="12" ry="5" transform="rotate(-25 44 38)" fill="rgba(255,255,255,0.25)"/>' : ''}
            </svg>`;
        }
        if (lower.includes('bintang')) {
            return build3DShapeMarkup('bintang', fill, '#FDE047', isFront);
        }
        return `<svg viewBox="0 0 120 120" class="topic-3d-svg">
            <circle cx="60" cy="60" r="36" fill="${fill}" ${isFront ? 'stroke="#FDE68A" stroke-width="2.5"' : ''}/>
            ${isFront ? '<ellipse cx="46" cy="44" rx="12" ry="5" transform="rotate(-25 46 44)" fill="rgba(255,255,255,0.3)"/>' : ''}
        </svg>`;
    }

    function build3DTopicObject(objectEl, item) {
        objectEl.innerHTML = '';
        const slug = item.slug || '';
        const color = item.color || '#3B82F6';

        if (slug === 'angka') {
            objectEl.className = 'topic-3d-object is-digit';
            const layers = 16;
            for (let i = 0; i < layers; i++) {
                const isFront = i === layers - 1;
                const layer = document.createElement('span');
                layer.className = 'topic-3d-layer ' + (isFront ? 'is-front' : 'is-back');
                layer.textContent = item.code;
                const z = (i - layers / 2) * 1.45;
                layer.style.transform = `translateZ(${z}px)`;
                if (isFront) {
                    layer.style.color = color;
                } else {
                    const shadeFactor = 0.35 + (i / layers) * 0.35;
                    layer.style.color = shadeHexColor(color, shadeFactor);
                }
                objectEl.appendChild(layer);
            }
            return;
        }

        if (slug === 'bentuk' || slug === 'astronomi') {
            objectEl.className = 'topic-3d-object is-svg';
            const layers = 16;
            const darkStroke = shadeHexColor(color, 0.45);
            for (let i = 0; i < layers; i++) {
                const isFront = i === layers - 1;
                const layer = document.createElement('div');
                layer.className = 'topic-3d-svg-layer ' + (isFront ? 'is-front' : 'is-back');
                const z = (i - layers / 2) * 1.45;
                layer.style.transform = `translateZ(${z}px)`;
                const fill = isFront ? color : shadeHexColor(color, 0.36 + (i / layers) * 0.36);
                layer.innerHTML = slug === 'bentuk'
                    ? build3DShapeMarkup(item.name, fill, darkStroke, isFront)
                    : build3DAstroMarkup(item.name, fill, isFront);
                objectEl.appendChild(layer);
            }
            if (slug === 'astronomi' && String(item.name || '').toLowerCase().includes('saturnus')) {
                const ring = document.createElement('div');
                ring.className = 'topic-3d-saturn-ring';
                objectEl.appendChild(ring);
            }
            return;
        }

        // Buah, modul tambahan guru (warna/gambar), dan topik lainnya -> Prisma Medali 3D berlapis
        objectEl.className = 'topic-3d-object is-prism';
        const layers = 14;
        for (let i = 0; i < layers; i++) {
            const isFront = i === layers - 1;
            const isBackFace = i === 0;
            const layer = document.createElement('div');
            layer.className = 'topic-3d-prism-layer ' + (isFront ? 'is-front' : 'is-back');
            const z = (i - layers / 2) * 1.5;
            layer.style.transform = `translateZ(${z}px)`;

            if (isFront || isBackFace) {
                layer.style.background = `linear-gradient(145deg, ${shadeHexColor(color, 1.05)}, ${shadeHexColor(color, 0.72)})`;
                layer.style.borderColor = shadeHexColor(color, 1.25);
                if (item.type === 'image' && item.imageUrl) {
                    const img = document.createElement('img');
                    img.src = item.imageUrl;
                    img.alt = item.name || '';
                    img.className = 'topic-3d-prism-img';
                    layer.appendChild(img);
                } else {
                    const symbol = document.createElement('span');
                    symbol.className = 'topic-3d-prism-code';
                    symbol.textContent = item.code || '';
                    layer.appendChild(symbol);
                }
            } else {
                layer.style.background = shadeHexColor(color, 0.34 + (i / layers) * 0.3);
            }
            objectEl.appendChild(layer);
        }
    }

    function initTopic3D() {
        const topic3d = document.querySelector('[data-topic-3d]');
        if (!topic3d) return;

        const emptyEl = topic3d.querySelector('[data-stage-empty]');
        const viewportEl = topic3d.querySelector('[data-stage-viewport]');
        const objectEl = topic3d.querySelector('[data-topic-3d-object]');
        const titleEl = topic3d.querySelector('[data-stage-title]');
        const hintSubEl = topic3d.querySelector('[data-stage-hint-sub]');
        const emojiEl = topic3d.querySelector('[data-stage-emoji]');
        const hintTextEl = topic3d.querySelector('[data-stage-hint-text]');
        const activeBadgeEl = topic3d.querySelector('[data-active-badge]');
        const btnSpeak = topic3d.querySelector('[data-btn-speak]');
        const btnAuto = topic3d.querySelector('[data-btn-autorotate]');
        const btnReset = topic3d.querySelector('[data-btn-reset]');
        const itemButtons = topic3d.querySelectorAll('[data-topic-item]');

        let currentItem = null;
        const stage = create3DStageController({
            viewportEl,
            objectEl,
            btnAuto,
            btnReset,
            canRotate: () => Boolean(currentItem),
        });

        function selectItem(btn, shouldSpeak) {
            const item = {
                slug: btn.getAttribute('data-item-slug') || '',
                code: btn.getAttribute('data-item-code') || '',
                name: btn.getAttribute('data-item-name') || '',
                hint: btn.getAttribute('data-item-hint') || '',
                color: btn.getAttribute('data-item-color') || '#3B82F6',
                emoji: btn.getAttribute('data-item-emoji') || '',
                type: btn.getAttribute('data-item-type') || 'default',
                imageUrl: btn.getAttribute('data-item-image') || '',
                isCustom: btn.getAttribute('data-item-custom') === '1',
            };
            currentItem = item;

            emptyEl?.setAttribute('hidden', '');
            viewportEl?.removeAttribute('hidden');
            build3DTopicObject(objectEl, item);
            stage.applyTransform();

            if (titleEl) {
                titleEl.textContent = item.name;
                titleEl.classList.remove('is-muted');
            }
            if (hintSubEl) {
                hintSubEl.textContent = item.hint;
            }
            if (emojiEl) {
                if (item.emoji && item.emoji !== item.code) {
                    emojiEl.textContent = item.emoji;
                    emojiEl.removeAttribute('hidden');
                } else {
                    emojiEl.textContent = '';
                    emojiEl.setAttribute('hidden', '');
                }
            }
            if (hintTextEl) {
                hintTextEl.textContent = 'Klik & geser objek untuk memutar 3D!';
            }
            if (activeBadgeEl) {
                activeBadgeEl.textContent = `Aktif: ${item.name}`;
                activeBadgeEl.classList.add('is-active');
            }

            if (btnSpeak) {
                btnSpeak.disabled = false;
                btnSpeak.classList.add('is-primary');
            }
            if (btnAuto) btnAuto.disabled = false;
            if (btnReset) btnReset.disabled = false;

            itemButtons.forEach((tile) => {
                const isMatch = tile === btn;
                tile.classList.toggle('is-selected', isMatch);
                tile.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
            });

            if (shouldSpeak && item.name) {
                speakIndonesian(item.name);
            }
        }

        itemButtons.forEach((btn) => {
            btn.addEventListener('click', () => selectItem(btn, true));
        });

        btnSpeak?.addEventListener('click', () => {
            if (!currentItem?.name) return;
            speakIndonesian(currentItem.name);
        });

        if (itemButtons.length > 0) {
            selectItem(itemButtons[0], false);
        }
    }

    /**
     * Memutar rangkaian nada Web Audio untuk efek suara notifikasi jawaban.
     */
    function playToneSequence(notes, oscType = 'triangle', stepSec = 0.075, peakGain = 0.22) {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return;

        try {
            const ctx = new AudioCtx();
            const now = ctx.currentTime;

            notes.forEach((freq, idx) => {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                const startAt = now + idx * stepSec;
                const duration = idx === notes.length - 1 ? 0.32 : 0.14;

                osc.type = oscType;
                osc.frequency.setValueAtTime(freq, startAt);

                gain.gain.setValueAtTime(0.001, startAt);
                gain.gain.exponentialRampToValueAtTime(peakGain, startAt + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.001, startAt + duration);

                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(startAt);
                osc.stop(startAt + duration + 0.02);
            });

            setTimeout(() => {
                if (typeof ctx.close === 'function') ctx.close();
            }, 950);
        } catch (_) {
            // Abaikan jika browser memblokir AudioContext
        }
    }

    /**
     * Memutar efek suara notifikasi ceria saat jawaban benar.
     */
    function playCorrectSound() {
        playToneSequence([523.25, 659.25, 783.99, 1046.5], 'triangle', 0.075, 0.22);
    }

    /**
     * Memutar efek suara notifikasi buzzer "tet-tot" yang kuat saat jawaban salah.
     */
    function playWrongSound() {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return;

        try {
            const ctx = new AudioCtx();
            const now = ctx.currentTime;
            const filter = ctx.createBiquadFilter();
            filter.type = 'lowpass';
            filter.frequency.setValueAtTime(2400, now);
            filter.connect(ctx.destination);

            const tones = [
                { freq: 370, endFreq: 330, start: 0, dur: 0.16 },
                { freq: 260, endFreq: 195, start: 0.19, dur: 0.34 },
            ];

            tones.forEach((tone) => {
                const oscMain = ctx.createOscillator();
                const oscLayer = ctx.createOscillator();
                const gain = ctx.createGain();
                const t0 = now + tone.start;
                const holdUntil = t0 + tone.dur * 0.65;

                oscMain.type = 'sawtooth';
                oscMain.frequency.setValueAtTime(tone.freq, t0);
                oscMain.frequency.exponentialRampToValueAtTime(tone.endFreq, t0 + tone.dur);

                oscLayer.type = 'square';
                oscLayer.frequency.setValueAtTime(tone.freq * 1.01, t0);
                oscLayer.frequency.exponentialRampToValueAtTime(tone.endFreq * 1.01, t0 + tone.dur);

                gain.gain.setValueAtTime(0.001, t0);
                gain.gain.exponentialRampToValueAtTime(0.34, t0 + 0.015);
                gain.gain.setValueAtTime(0.34, holdUntil);
                gain.gain.exponentialRampToValueAtTime(0.001, t0 + tone.dur);

                oscMain.connect(gain);
                oscLayer.connect(gain);
                gain.connect(filter);

                oscMain.start(t0);
                oscLayer.start(t0);
                oscMain.stop(t0 + tone.dur + 0.02);
                oscLayer.stop(t0 + tone.dur + 0.02);
            });

            setTimeout(() => {
                if (typeof ctx.close === 'function') ctx.close();
            }, 750);
        } catch (_) {
            // Abaikan jika browser memblokir AudioContext
        }
    }

    /**
     * Menyamakan teks ucapan (huruf, kata, atau angka Indonesia) untuk pencocokan Voice Note.
     */
    function normalizeSpokenText(raw) {
        const numberWords = {
            nol: '0', kosong: '0', satu: '1', dua: '2', tiga: '3', empat: '4',
            lima: '5', enam: '6', tujuh: '7', delapan: '8', sembilan: '9', sepuluh: '10',
        };
        const cleaned = String(raw || '')
            .toLowerCase()
            .replace(/[^a-z0-9\s]/g, ' ')
            .replace(/\s+/g, ' ')
            .trim();
        return cleaned
            .split(' ')
            .map((tok) => numberWords[tok] ?? tok)
            .join(' ');
    }

    /**
     * 4. Logika kuis interaktif pada halaman soal Bermain (+ Voice Note & efek suara).
     */
    function initQuiz() {
        const quizEl = document.querySelector('[data-quiz]');
        if (!quizEl) return;

        const answer = quizEl.getAttribute('data-answer');
        const modul = quizEl.getAttribute('data-modul');
        const soalIndex = quizEl.getAttribute('data-soal-index');
        const points = quizEl.getAttribute('data-points');
        const isLast = quizEl.getAttribute('data-is-last') === '1';

        const modalWrong = document.querySelector('[data-modal-wrong]');
        const modalCorrect = document.querySelector('[data-modal-correct]');
        const closeWrongBtn = document.querySelector('[data-close-wrong]');
        const options = quizEl.querySelectorAll('[data-option-key]');

        let solved = false;

        async function awardPoints() {
            const body = new URLSearchParams({
                action: 'award_points',
                modul: modul || '',
                soal_index: soalIndex || '0',
                points: points || '10',
                completed_quiz: isLast ? '1' : '0',
            });

            try {
                const res = await fetch('index.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: body.toString(),
                });
                const data = await res.json();
                if (data && data.locked) {
                    window.location.reload();
                    return;
                }
                if (data && data.ok && data.poin_format) {
                    document.querySelectorAll('.js-user-points').forEach((el) => {
                        el.textContent = data.poin_format;
                    });
                    const correctBadge = modalCorrect?.querySelector('[data-correct-badge]');
                    if (correctBadge && !data.guru_mode) {
                        if (data.already) {
                            correctBadge.textContent = '✓ Soal Sudah Tersimpan';
                        } else {
                            correctBadge.textContent = `🏆 +${data.earned_points} Poin (+${data.earned_stars} Bintang)`;
                        }
                    }
                }
            } catch (_) {
                // Tetap jaga UI responsif saat gangguan jaringan sementara
            }
        }

        options.forEach((optBtn) => {
            optBtn.addEventListener('click', () => {
                if (solved) return;
                const chosen = optBtn.getAttribute('data-option-key');

                options.forEach((b) => b.classList.remove('is-wrong', 'is-correct'));

                if (chosen === answer) {
                    solved = true;
                    optBtn.classList.add('is-correct');
                    playCorrectSound();
                    awardPoints();
                    modalCorrect?.removeAttribute('hidden');
                } else {
                    optBtn.classList.add('is-wrong');
                    playWrongSound();
                    modalWrong?.removeAttribute('hidden');
                }
            });
        });

        closeWrongBtn?.addEventListener('click', () => {
            modalWrong?.setAttribute('hidden', '');
            options.forEach((b) => b.classList.remove('is-wrong'));
        });

        modalWrong?.addEventListener('click', (e) => {
            if (e.target === modalWrong) {
                modalWrong.setAttribute('hidden', '');
                options.forEach((b) => b.classList.remove('is-wrong'));
            }
        });

        // Voice Note: mengucapkan kata/huruf/angka untuk memilih jawaban
        const micBtn = quizEl.querySelector('[data-voice-note-btn]');
        const micLabel = quizEl.querySelector('[data-voice-btn-label]');
        const voiceStatus = quizEl.querySelector('[data-voice-note-status]');
        const voiceAudio = quizEl.querySelector('[data-voice-playback]');

        function setVoiceState(text, modeClass = '') {
            if (!voiceStatus) return;
            voiceStatus.textContent = text;
            voiceStatus.classList.remove('is-match', 'is-error');
            if (modeClass) voiceStatus.classList.add(modeClass);
        }

        function matchSpokenOption(transcript) {
            const spoken = normalizeSpokenText(transcript);
            if (!spoken) return null;
            const tokens = spoken.split(' ');

            for (const optBtn of options) {
                const label = normalizeSpokenText(optBtn.getAttribute('data-option-label') || '');
                const word = normalizeSpokenText(optBtn.getAttribute('data-option-word') || '');
                const key = normalizeSpokenText(optBtn.getAttribute('data-option-key') || '');

                if (word && (spoken === word || tokens.includes(word))) return optBtn;
                if (label && (spoken === label || tokens.includes(label))) return optBtn;
                if (key && (spoken === key || spoken === `pilihan ${key}` || spoken === `huruf ${key}`)) return optBtn;
            }
            return null;
        }

        if (micBtn) {
            const VOICE_DURATION_SEC = 10;
            const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
            let activeRec = null;
            let mediaRecorder = null;
            let recordedChunks = [];
            let voiceTimerId = null;

            function stopVoiceTimer() {
                if (voiceTimerId) {
                    clearInterval(voiceTimerId);
                    voiceTimerId = null;
                }
            }

            function startVoiceTimer(labelPrefix, onExpire) {
                stopVoiceTimer();
                let remaining = VOICE_DURATION_SEC;
                if (micLabel) micLabel.textContent = `${labelPrefix} (${remaining}d)`;

                voiceTimerId = setInterval(() => {
                    remaining -= 1;
                    if (remaining <= 0) {
                        stopVoiceTimer();
                        onExpire();
                        return;
                    }
                    if (micLabel) micLabel.textContent = `${labelPrefix} (${remaining}d)`;
                }, 1000);
            }

            micBtn.addEventListener('click', async () => {
                if (solved) return;

                // Mode 1: Speech Recognition (batas waktu 10 detik untuk mengucapkan jawaban)
                if (SpeechRec) {
                    if (activeRec) {
                        stopVoiceTimer();
                        activeRec.stop();
                        return;
                    }
                    try {
                        const rec = new SpeechRec();
                        activeRec = rec;
                        rec.lang = 'id-ID';
                        rec.continuous = true;
                        rec.interimResults = true;
                        rec.maxAlternatives = 3;

                        micBtn.classList.add('is-listening');
                        setVoiceState('Silakan ucapkan kata, huruf, atau angka (waktu 10 detik)...');
                        startVoiceTimer('Mendengarkan', () => {
                            if (activeRec === rec) rec.stop();
                        });

                        let finalTranscript = '';
                        let lastInterim = '';
                        let hasError = false;

                        rec.onresult = (event) => {
                            let interim = '';
                            for (let i = event.resultIndex; i < event.results.length; i++) {
                                const text = event.results[i][0]?.transcript || '';
                                if (event.results[i].isFinal) {
                                    finalTranscript += ` ${text}`;
                                } else {
                                    interim += ` ${text}`;
                                }
                            }
                            lastInterim = interim;
                            const preview = (finalTranscript || interim).trim();
                            if (preview) {
                                setVoiceState(`Terdengar: "${preview}"`);
                                const instantMatch = matchSpokenOption(preview);
                                if (instantMatch) {
                                    finalTranscript = preview;
                                    stopVoiceTimer();
                                    rec.stop();
                                }
                            }
                        };

                        rec.onerror = () => {
                            hasError = true;
                            stopVoiceTimer();
                            setVoiceState('Suara tidak terdengar atau izin mikrofon ditolak.', 'is-error');
                        };

                        rec.onend = () => {
                            stopVoiceTimer();
                            activeRec = null;
                            micBtn.classList.remove('is-listening');
                            if (micLabel) micLabel.textContent = 'Voice Note (Ucapkan)';

                            const spokenText = (finalTranscript || lastInterim).trim();
                            if (!spokenText) {
                                if (!hasError) {
                                    setVoiceState('Waktu 10 detik selesai. Ketuk Voice Note untuk mencoba lagi.');
                                }
                                return;
                            }

                            const matchedBtn = matchSpokenOption(spokenText);
                            if (matchedBtn) {
                                const chosenLabel = matchedBtn.getAttribute('data-option-label') || '';
                                setVoiceState(`Terdengar: "${spokenText}" → Memilih ${chosenLabel}`, 'is-match');
                                matchedBtn.click();
                            } else {
                                setVoiceState(`Terdengar: "${spokenText}" (coba ucapkan salah satu pilihan jawaban)`, 'is-error');
                            }
                        };

                        rec.start();
                    } catch (_) {
                        stopVoiceTimer();
                        activeRec = null;
                        micBtn.classList.remove('is-listening');
                        if (micLabel) micLabel.textContent = 'Voice Note (Ucapkan)';
                        setVoiceState('Tidak dapat mengakses mikrofon di browser ini.', 'is-error');
                    }
                    return;
                }

                // Mode 2 (Fallback): Rekam Voice Note maksimal 10 detik & putar ulang
                if (navigator.mediaDevices?.getUserMedia && window.MediaRecorder) {
                    if (mediaRecorder && mediaRecorder.state === 'recording') {
                        stopVoiceTimer();
                        mediaRecorder.stop();
                        return;
                    }
                    try {
                        const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                        recordedChunks = [];
                        const recorder = new MediaRecorder(stream);
                        mediaRecorder = recorder;

                        micBtn.classList.add('is-listening');
                        setVoiceState('Sedang merekam voice note (maks. 10 detik)...');
                        startVoiceTimer('Merekam', () => {
                            if (recorder.state === 'recording') recorder.stop();
                        });

                        recorder.ondataavailable = (e) => {
                            if (e.data.size > 0) recordedChunks.push(e.data);
                        };
                        recorder.onstop = () => {
                            stopVoiceTimer();
                            stream.getTracks().forEach((t) => t.stop());
                            micBtn.classList.remove('is-listening');
                            if (micLabel) micLabel.textContent = 'Voice Note (Ucapkan)';
                            const blob = new Blob(recordedChunks, { type: 'audio/webm' });
                            if (voiceAudio) {
                                voiceAudio.src = URL.createObjectURL(blob);
                                voiceAudio.removeAttribute('hidden');
                            }
                            setVoiceState('Voice note tersimpan! Putar rekaman atau pilih jawaban.', 'is-match');
                        };
                        recorder.start();
                    } catch (_) {
                        stopVoiceTimer();
                        micBtn.classList.remove('is-listening');
                        if (micLabel) micLabel.textContent = 'Voice Note (Ucapkan)';
                        setVoiceState('Izinkan akses mikrofon untuk merekam voice note.', 'is-error');
                    }
                } else {
                    setVoiceState('Browser ini belum mendukung fitur mikrofon / Voice Note.', 'is-error');
                }
            });
        }
    }

    /**
     * 5. Toggle tampil/sembunyikan kata sandi (tampilan ringkasan & form input).
     */
    function initPasswordToggles() {
        const maskedToggle = document.querySelector('[data-toggle-masked-password]');
        const maskedValue = document.querySelector('[data-masked-password]');
        if (maskedToggle && maskedValue) {
            maskedToggle.addEventListener('click', () => {
                const visible = maskedValue.getAttribute('data-visible') === '1';
                if (visible) {
                    maskedValue.textContent = '••••••••';
                    maskedValue.setAttribute('data-visible', '0');
                } else {
                    maskedValue.textContent = maskedValue.getAttribute('data-real') || '';
                    maskedValue.setAttribute('data-visible', '1');
                }
            });
        }

        document.querySelectorAll('[data-toggle-input-password]').forEach((toggleBtn) => {
            const wrapper = toggleBtn.closest('.input-with-icon');
            const targetInput = wrapper?.querySelector('[data-password-input]');
            if (!targetInput) return;

            toggleBtn.addEventListener('click', () => {
                const isHidden = targetInput.type === 'password';
                targetInput.type = isHidden ? 'text' : 'password';
                toggleBtn.classList.toggle('is-visible', isHidden);
                toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            });
        });
    }

    /**
     * 6. Halaman Auth: switch Login/Buat Akun dan field Kelas khusus Siswa.
     */
    function initAuthSwitcher() {
        const authContainer = document.querySelector('[data-auth-container]');
        if (!authContainer) return;

        const panels = authContainer.querySelectorAll('[data-auth-panel]');
        const switchLinks = authContainer.querySelectorAll('[data-auth-switch]');

        function setAuthMode(mode) {
            const isRegister = mode === 'register';
            authContainer.classList.toggle('is-register', isRegister);
            authContainer.classList.toggle('is-login', !isRegister);
            authContainer.setAttribute('data-auth-mode', mode);

            panels.forEach((panel) => {
                const match = panel.getAttribute('data-auth-panel') === mode;
                if (match) {
                    panel.removeAttribute('hidden');
                } else {
                    panel.setAttribute('hidden', '');
                }
            });

            document.title = isRegister ? 'NARA — Buat Akun' : 'NARA — Welcome';
        }

        switchLinks.forEach((link) => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const targetMode = link.getAttribute('data-auth-switch') || 'login';
                setAuthMode(targetMode);
                const nextUrl = link.getAttribute('href');
                if (nextUrl && window.history?.replaceState) {
                    window.history.replaceState(null, '', nextUrl);
                }
            });
        });

        const roleRadios = authContainer.querySelectorAll('[data-register-role]');
        const kelasField = authContainer.querySelector('[data-register-kelas-field]');
        const kelasInput = authContainer.querySelector('[data-register-kelas-input]');
        const parentStudentField = authContainer.querySelector('[data-register-parent-student-field]');
        const parentStudentInput = authContainer.querySelector('[data-register-parent-student-input]');
        const namaLabel = authContainer.querySelector('[data-register-nama-label]');
        const namaInput = authContainer.querySelector('[data-register-nama-input]');
        const teleponLabel = authContainer.querySelector('[data-register-telepon-label]');
        const teleponInput = authContainer.querySelector('[data-register-telepon-input]');
        const emailLabel = authContainer.querySelector('[data-register-email-label]');
        const emailInput = authContainer.querySelector('[data-register-email-input]');

        function syncKelasField() {
            const selected = authContainer.querySelector('[data-register-role]:checked');
            const roleVal = selected ? selected.value : 'Siswa';
            const isSiswa = roleVal === 'Siswa';
            const isOrangTua = roleVal === 'Orang Tua';

            if (kelasField && kelasInput) {
                if (isSiswa) {
                    kelasField.removeAttribute('hidden');
                    kelasField.style.display = '';
                    kelasInput.disabled = false;
                    kelasInput.required = true;
                } else {
                    kelasField.setAttribute('hidden', '');
                    kelasField.style.display = 'none';
                    kelasInput.disabled = true;
                    kelasInput.required = false;
                    kelasInput.value = '';
                }
            }

            if (parentStudentField && parentStudentInput) {
                if (isOrangTua) {
                    parentStudentField.removeAttribute('hidden');
                    parentStudentField.style.display = '';
                    parentStudentInput.disabled = false;
                    parentStudentInput.required = true;
                } else {
                    parentStudentField.setAttribute('hidden', '');
                    parentStudentField.style.display = 'none';
                    parentStudentInput.disabled = true;
                    parentStudentInput.required = false;
                    parentStudentInput.value = '';
                }
            }

            if (namaLabel && namaInput) {
                namaLabel.textContent = isOrangTua ? 'Nama Anak (Sesuai Akun Siswa)' : 'Nama Lengkap';
                namaInput.placeholder = isOrangTua
                    ? 'Masukkan nama lengkap anak....'
                    : 'Masukkan nama lengkap Anda....';
            }

            if (teleponLabel && teleponInput) {
                teleponLabel.textContent = isOrangTua ? 'Nomor Telepon Orang Tua' : 'Nomor Handphone';
                teleponInput.placeholder = isOrangTua
                    ? 'Masukkan nomor telepon orang tua....'
                    : 'Masukkan nomor Anda....';
            }

            if (emailLabel && emailInput) {
                emailLabel.textContent = isOrangTua ? 'Email Gmail Orang Tua (Untuk Login)' : 'Email Gmail';
                emailInput.placeholder = isOrangTua
                    ? 'orangtua@gmail.com'
                    : 'nama@gmail.com';
            }
        }

        roleRadios.forEach((radio) => {
            radio.addEventListener('change', syncKelasField);
        });
        syncKelasField();

        const resendBtn = authContainer.querySelector('[data-otp-resend-btn]');
        if (resendBtn) {
            let remaining = parseInt(resendBtn.getAttribute('data-cooldown') || '0', 10);
            if (remaining > 0) {
                const timer = setInterval(() => {
                    remaining -= 1;
                    if (remaining <= 0) {
                        clearInterval(timer);
                        resendBtn.disabled = false;
                        resendBtn.textContent = '↻ Kirim Ulang Kode';
                        return;
                    }
                    resendBtn.textContent = `Kirim Ulang (${remaining}d)`;
                }, 1000);
            }
        }
    }

    /**
     * 7. Kontrol Portal Guru: Kunci Navigasi, Pencarian Siswa, Filter Aktivitas, Analitik.
     */
    function initGuruControls() {
        const navLockToggle = document.querySelector('[data-nav-lock-toggle]');
        const navLockLabel = document.querySelector('[data-nav-lock-label]');
        if (navLockToggle) {
            navLockToggle.addEventListener('change', async () => {
                const isLocked = navLockToggle.checked;
                if (navLockLabel) {
                    navLockLabel.textContent = isLocked
                        ? 'Semua fitur portal siswa sedang dikunci'
                        : 'Siswa bebas mengakses semua halaman';
                }
                try {
                    await fetch('index.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: new URLSearchParams({
                            action: 'toggle_nav_lock',
                            locked: isLocked ? '1' : '0',
                            ajax: '1',
                        }).toString(),
                    });
                } catch (_) {
                    // Tetap jaga responsivitas toggle
                }
            });
        }

        const studentSearch = document.querySelector('[data-student-search]');
        const studentCards = document.querySelectorAll('[data-student-card]');
        if (studentSearch && studentCards.length) {
            studentSearch.addEventListener('input', () => {
                const q = studentSearch.value.trim().toLowerCase();
                studentCards.forEach((card) => {
                    const name = card.getAttribute('data-student-name') || '';
                    if (!q || name.includes(q)) {
                        card.removeAttribute('hidden');
                    } else {
                        card.setAttribute('hidden', '');
                    }
                });
            });
        }

        const activityFilters = document.querySelectorAll('[data-activity-filter]');
        const activityItems = document.querySelectorAll('[data-activity-item]');
        if (activityFilters.length && activityItems.length) {
            activityFilters.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const cat = btn.getAttribute('data-activity-filter') || 'all';
                    activityFilters.forEach((b) => b.classList.toggle('is-active', b === btn));
                    activityItems.forEach((item) => {
                        const itemCat = item.getAttribute('data-activity-category') || '';
                        if (cat === 'all' || itemCat === cat) {
                            item.removeAttribute('hidden');
                        } else {
                            item.setAttribute('hidden', '');
                        }
                    });
                });
            });
        }

        const analyticCards = document.querySelectorAll('[data-analytic-module]');
        const bannerTitle = document.querySelector('[data-banner-title]');
        const bannerDetail = document.querySelector('[data-banner-detail]');
        const bannerBadge = document.querySelector('[data-banner-badge]');
        if (analyticCards.length && bannerTitle && bannerDetail && bannerBadge) {
            analyticCards.forEach((card) => {
                card.addEventListener('click', () => {
                    analyticCards.forEach((c) => c.classList.remove('is-selected'));
                    card.classList.add('is-selected');
                    const title = card.getAttribute('data-mod-title') || '';
                    const pct = card.getAttribute('data-mod-pct') || '0';
                    bannerTitle.textContent = `${title} — ${pct}% Selesai`;
                    bannerDetail.textContent = card.getAttribute('data-mod-detail') || '';
                    bannerBadge.textContent = card.getAttribute('data-mod-badge') || '';
                });
            });
        }
    }

    /**
     * 8. Modal Tambah Modul Baru & Tambah Item di Kelola Modul (Portal Guru).
     */
    function initGuruModuleModals() {
        const modalModule = document.querySelector('[data-modal-module]');
        const modalItem = document.querySelector('[data-modal-item]');
        if (!modalModule || !modalItem) return;

        const itemsJsonInput = modalModule.querySelector('[data-module-items-json]');
        const itemsListEl = modalModule.querySelector('[data-module-items-list]');
        const itemTypeBtns = modalItem.querySelectorAll('[data-item-type-btn]');
        const itemNameInput = modalItem.querySelector('[data-item-name]');
        const itemImageFields = modalItem.querySelector('[data-item-image-fields]');
        const itemFileInput = modalItem.querySelector('[data-item-file]');
        const itemFileLabel = modalItem.querySelector('[data-item-file-label]');
        const itemUrlInput = modalItem.querySelector('[data-item-url]');
        const itemColorLabel = modalItem.querySelector('[data-item-color-label]');
        const itemSwatches = modalItem.querySelectorAll('[data-item-swatch]');
        const confirmItemBtn = modalItem.querySelector('[data-confirm-add-item]');

        let moduleItems = [];
        let currentItemType = 'color';
        let currentColor = '#EF4444';
        let uploadedDataUrl = '';

        function renderModuleItems() {
            if (!itemsListEl || !itemsJsonInput) return;
            itemsJsonInput.value = JSON.stringify(moduleItems);
            itemsListEl.innerHTML = '';

            if (!moduleItems.length) {
                const p = document.createElement('p');
                p.className = 'konten-empty-text';
                p.textContent = 'Belum ada item. Klik "Tambah Item" untuk menambahkan.';
                itemsListEl.appendChild(p);
                return;
            }

            moduleItems.forEach((item, idx) => {
                const row = document.createElement('div');
                row.className = 'konten-item-chip';

                const left = document.createElement('div');
                left.className = 'konten-item-chip-left';

                const swatch = document.createElement('span');
                swatch.className = 'konten-item-swatch';
                swatch.style.background = item.color;
                if (item.type === 'image' && item.image_url) {
                    const img = document.createElement('img');
                    img.src = item.image_url;
                    img.alt = item.name;
                    swatch.appendChild(img);
                }

                const label = document.createElement('span');
                label.textContent = item.name;

                left.appendChild(swatch);
                left.appendChild(label);

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'konten-item-remove';
                removeBtn.textContent = '×';
                removeBtn.setAttribute('aria-label', 'Hapus item');
                removeBtn.addEventListener('click', () => {
                    moduleItems.splice(idx, 1);
                    renderModuleItems();
                });

                row.appendChild(left);
                row.appendChild(removeBtn);
                itemsListEl.appendChild(row);
            });
        }

        function setItemType(type) {
            currentItemType = type === 'image' ? 'image' : 'color';
            itemTypeBtns.forEach((btn) => {
                btn.classList.toggle('is-active', btn.getAttribute('data-item-type-btn') === currentItemType);
            });
            if (currentItemType === 'image') {
                itemImageFields?.removeAttribute('hidden');
                if (itemColorLabel) itemColorLabel.textContent = 'Pilih Warna Latar Belakang Kartu';
            } else {
                itemImageFields?.setAttribute('hidden', '');
                if (itemColorLabel) itemColorLabel.textContent = 'Pilih Warna';
            }
        }

        function resetItemForm() {
            if (itemNameInput) itemNameInput.value = '';
            if (itemUrlInput) itemUrlInput.value = '';
            if (itemFileInput) itemFileInput.value = '';
            if (itemFileLabel) itemFileLabel.textContent = 'Ketuk untuk memilih dari galeri';
            uploadedDataUrl = '';
            setItemType('color');
            currentColor = '#EF4444';
            itemSwatches.forEach((s, i) => s.classList.toggle('is-selected', i === 0));
        }

        document.querySelectorAll('[data-open-module-modal]').forEach((btn) => {
            btn.addEventListener('click', () => modalModule.removeAttribute('hidden'));
        });
        document.querySelectorAll('[data-close-module-modal]').forEach((btn) => {
            btn.addEventListener('click', () => modalModule.setAttribute('hidden', ''));
        });
        modalModule.addEventListener('click', (e) => {
            if (e.target === modalModule) modalModule.setAttribute('hidden', '');
        });

        document.querySelectorAll('[data-open-item-modal]').forEach((btn) => {
            btn.addEventListener('click', () => {
                resetItemForm();
                modalItem.removeAttribute('hidden');
            });
        });
        document.querySelectorAll('[data-close-item-modal]').forEach((btn) => {
            btn.addEventListener('click', () => modalItem.setAttribute('hidden', ''));
        });
        modalItem.addEventListener('click', (e) => {
            if (e.target === modalItem) modalItem.setAttribute('hidden', '');
        });

        itemTypeBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                setItemType(btn.getAttribute('data-item-type-btn') || 'color');
            });
        });

        itemSwatches.forEach((swatch) => {
            swatch.addEventListener('click', () => {
                currentColor = swatch.getAttribute('data-item-swatch') || '#EF4444';
                itemSwatches.forEach((s) => s.classList.toggle('is-selected', s === swatch));
            });
        });

        itemFileInput?.addEventListener('change', () => {
            const file = itemFileInput.files?.[0];
            if (!file) return;
            if (itemFileLabel) itemFileLabel.textContent = file.name;
            const reader = new FileReader();
            reader.onload = () => {
                uploadedDataUrl = typeof reader.result === 'string' ? reader.result : '';
            };
            reader.readAsDataURL(file);
        });

        confirmItemBtn?.addEventListener('click', () => {
            const name = itemNameInput?.value.trim() || '';
            if (!name) {
                itemNameInput?.focus();
                return;
            }
            const urlVal = itemUrlInput?.value.trim() || '';
            const imageSrc = currentItemType === 'image' ? (uploadedDataUrl || urlVal) : '';

            moduleItems.push({
                type: currentItemType,
                name,
                color: currentColor,
                image_url: imageSrc,
            });
            renderModuleItems();
            modalItem.setAttribute('hidden', '');
        });
    }

    /**
     * 9. Halaman Akun: tab Ringkasan/Ubah Data, live preview, salin kontak, dan indikator sandi.
     */
    function initAkunPage() {
        const akunShell = document.querySelector('[data-akun-shell]');
        if (!akunShell) return;

        const headingEl = akunShell.querySelector('[data-akun-heading]');
        const subheadingEl = akunShell.querySelector('[data-akun-subheading]');
        const panels = akunShell.querySelectorAll('[data-akun-panel]');
        const tabLinks = akunShell.querySelectorAll('[data-akun-tab]');

        function setAkunMode(mode, trigger) {
            akunShell.setAttribute('data-akun-mode', mode);
            panels.forEach((panel) => {
                if (panel.getAttribute('data-akun-panel') === mode) {
                    panel.removeAttribute('hidden');
                } else {
                    panel.setAttribute('hidden', '');
                }
            });
            tabLinks.forEach((btn) => {
                if (btn.classList.contains('akun-tab-btn')) {
                    btn.classList.toggle('is-active', btn.getAttribute('data-akun-tab') === mode);
                }
            });
            const title = trigger?.getAttribute('data-title');
            const subtitle = trigger?.getAttribute('data-subtitle');
            if (headingEl && title) headingEl.textContent = title;
            if (subheadingEl && subtitle) subheadingEl.textContent = subtitle;
        }

        tabLinks.forEach((link) => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const mode = link.getAttribute('data-akun-tab') || 'view';
                setAkunMode(mode, link);
                const href = link.getAttribute('href');
                if (href && window.history?.replaceState) {
                    window.history.replaceState(null, '', href);
                }
            });
        });

        const namaInput = akunShell.querySelector('[data-akun-nama-input]');
        const liveName = akunShell.querySelector('[data-live-name]');
        const liveInitials = akunShell.querySelector('[data-live-initials]');
        if (namaInput && liveName && liveInitials) {
            namaInput.addEventListener('input', () => {
                const val = namaInput.value.trim();
                liveName.textContent = val || 'Pengguna';
                const parts = val.split(/\s+/).filter(Boolean);
                let init = 'NR';
                if (parts.length >= 2) {
                    init = (parts[0][0] + parts[1][0]).toUpperCase();
                } else if (val.toLowerCase() === 'saniyyah') {
                    init = 'SN';
                } else if (val.length > 0) {
                    init = val.slice(0, 2).toUpperCase();
                }
                liveInitials.textContent = init;
            });
        }

        const kelasInput = akunShell.querySelector('[data-akun-kelas-input]');
        const liveJenjang = akunShell.querySelector('[data-live-jenjang]');
        if (kelasInput && liveJenjang) {
            const prefix = liveJenjang.getAttribute('data-role-prefix') || '';
            kelasInput.addEventListener('input', () => {
                const val = kelasInput.value.trim();
                liveJenjang.textContent = `🎓 ${prefix}${val || '-'}`;
            });
        }

        akunShell.querySelectorAll('[data-copy-text]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const text = btn.getAttribute('data-copy-text') || '';
                if (!text) return;
                try {
                    if (navigator.clipboard?.writeText) {
                        await navigator.clipboard.writeText(text);
                    }
                    const prev = btn.textContent;
                    btn.textContent = 'Tersalin!';
                    btn.classList.add('is-copied');
                    setTimeout(() => {
                        btn.textContent = prev;
                        btn.classList.remove('is-copied');
                    }, 1500);
                } catch (_) {
                    // Abaikan jika izin clipboard dibatasi
                }
            });
        });

        const pwInput = akunShell.querySelector('[data-password-strength-input]');
        const pwHint = akunShell.querySelector('[data-password-strength]');
        if (pwInput && pwHint) {
            function syncPwHint() {
                const len = pwInput.value.length;
                pwHint.classList.remove('is-weak', 'is-good');
                if (len === 0) {
                    pwHint.textContent = '';
                } else if (len < 6) {
                    pwHint.textContent = 'Minimal 6 karakter agar kata sandi lebih aman.';
                    pwHint.classList.add('is-weak');
                } else if (len < 8) {
                    pwHint.textContent = 'Kekuatan sandi: Cukup baik.';
                    pwHint.classList.add('is-good');
                } else {
                    pwHint.textContent = 'Kekuatan sandi: Kuat.';
                    pwHint.classList.add('is-good');
                }
            }
            pwInput.addEventListener('input', syncPwHint);
            syncPwHint();
        }
    }

    /**
     * 10. Sinkronisasi status kunci navigasi secara real-time di Portal Siswa.
     */
    function initSiswaLockSync() {
        const siswaShell = document.querySelector('[data-siswa-portal]');
        if (!siswaShell) return;

        const currentLocked = siswaShell.getAttribute('data-nav-locked') === '1';
        const refreshBtn = document.querySelector('[data-refresh-lock-status]');
        let checking = false;

        async function checkLockStatus() {
            if (checking) return;
            checking = true;
            try {
                const res = await fetch('index.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ action: 'check_nav_lock' }).toString(),
                });
                if (!res.ok) return;
                const data = await res.json();
                if (data && typeof data.nav_locked === 'boolean' && data.nav_locked !== currentLocked) {
                    window.location.reload();
                }
            } catch (_) {
                // Abaikan error jaringan sementara
            } finally {
                checking = false;
            }
        }

        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => {
                window.location.reload();
            });
        }

        setInterval(checkLockStatus, 3000);
        window.addEventListener('focus', checkLockStatus);
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                checkLockStatus();
            }
        });
    }

    initNavbarDropdown();
    initSpeakButtons();
    initHuruf3D();
    initTopic3D();
    initQuiz();
    initPasswordToggles();
    initAuthSwitcher();
    initGuruControls();
    initGuruModuleModals();
    initAkunPage();
    initSiswaLockSync();
})();
