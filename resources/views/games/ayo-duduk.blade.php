<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayo Duduk - TemanBelajar</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/games.css',
        'resources/js/games/ayo-duduk.js'
    ])
</head>
<body class="kb-page">
    <main class="kb-container" data-game="ayo-duduk">

        <header class="kb-header">
            <a href="/" class="kb-back">← Kembali</a>
            <div class="kb-brand">TemanBelajar</div>
            <div class="kb-progress">
                <span id="ad-round">1</span> /
                <span id="ad-total">5</span>
            </div>
        </header>

        <section class="kb-card">
            <div class="kb-tag">PERMAINAN 05</div>

            <h1>Ayo Duduk</h1>

            <p class="kb-subtitle">
                Yuk, belajar mengikuti instruksi sederhana!
            </p>

            <div class="kb-instruction">
                <div class="kb-instruction-icon">🪑</div>

                <div>
                    <strong id="ad-instruction">
                        Ayo bersiap belajar!
                    </strong>
                    <p>Perhatikan gambar dan pilih jawaban yang sesuai.</p>
                </div>

                <button
                    type="button"
                    id="ad-audio"
                    class="kb-audio"
                    aria-label="Dengarkan instruksi"
                >🔊</button>
            </div>

            <div class="kb-question">
                <div class="kb-question-label">
                    PERHATIKAN GAMBAR
                </div>

                <div id="ad-target" class="ad-target">
                    🪑
                </div>

                <div id="ad-target-name" class="kb-target-name">
                    Posisi siap belajar
                </div>
            </div>

            <div
                id="ad-options"
                class="ad-options"
                aria-label="Pilihan jawaban"
            ></div>

            <div
                id="ad-feedback"
                class="kb-feedback"
                role="status"
                aria-live="polite"
            >
                Pilih jawaban yang sesuai.
            </div>

            <div class="kb-actions">
                <button
                    type="button"
                    id="ad-repeat"
                    class="kb-secondary"
                >↻ Ulangi</button>

                <button
                    type="button"
                    id="ad-next"
                    class="kb-primary"
                    disabled
                >Lanjut →</button>
            </div>
        </section>

        <footer class="kb-footer">
            Belajar dengan nyaman. Boleh beristirahat kapan saja!
        </footer>

    </main>
</body>
</html>
