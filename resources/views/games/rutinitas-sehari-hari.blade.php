<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rutinitas Sehari-hari - TemanBelajar</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/games.css',
        'resources/js/games/rutinitas-sehari-hari.js'
    ])
</head>
<body class="kb-page">
    <main class="kb-container" data-game="rutinitas-sehari-hari">

        <header class="kb-header">
            <a href="/" class="kb-back">← Kembali</a>
            <div class="kb-brand">TemanBelajar</div>
            <div class="kb-progress">
                <span id="rs-round">1</span> /
                <span id="rs-total">5</span>
            </div>
        </header>

        <section class="kb-card">
            <div class="kb-tag">PERMAINAN 03</div>

            <h1>Rutinitas Sehari-hari</h1>

            <p class="kb-subtitle">
                Yuk, kenali kegiatan sehari-hari!
            </p>

            <div class="kb-instruction">
                <div class="kb-instruction-icon">🌞</div>

                <div>
                    <strong id="rs-instruction">
                        Kegiatan apa ini?
                    </strong>
                    <p>Pilih jawaban yang sesuai, ya.</p>
                </div>

                <button
                    type="button"
                    id="rs-audio"
                    class="kb-audio"
                    aria-label="Dengarkan instruksi"
                >🔊</button>
            </div>

            <div class="kb-question">
                <div class="kb-question-label">
                    KENALI KEGIATAN INI
                </div>

                <div id="rs-target" class="rs-target">
                    🛏️
                </div>

                <div id="rs-target-name" class="kb-target-name">
                    Kegiatan sehari-hari
                </div>
            </div>

            <div
                id="rs-options"
                class="rs-options"
                aria-label="Pilihan kegiatan"
            ></div>

            <div
                id="rs-feedback"
                class="kb-feedback"
                role="status"
                aria-live="polite"
            >
                Pilih salah satu jawaban.
            </div>

            <div class="kb-actions">
                <button
                    type="button"
                    id="rs-repeat"
                    class="kb-secondary"
                >↻ Ulangi</button>

                <button
                    type="button"
                    id="rs-next"
                    class="kb-primary"
                    disabled
                >Lanjut →</button>
            </div>
        </section>

        <footer class="kb-footer">
            Belajar dengan nyaman. Tidak perlu terburu-buru!
        </footer>

    </main>
</body>
</html>
