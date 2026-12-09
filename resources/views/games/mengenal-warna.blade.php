<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengenal Warna - TemanBelajar</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/games.css',
        'resources/js/games/mengenal-warna.js'
    ])
</head>
<body class="kb-page">
    <main class="kb-container" data-game="mengenal-warna">

        <header class="kb-header">
            <a href="/" class="kb-back">← Kembali</a>
            <div class="kb-brand">TemanBelajar</div>
            <div class="kb-progress">
                <span id="mw-round">1</span> /
                <span id="mw-total">5</span>
            </div>
        </header>

        <section class="kb-card">
            <div class="kb-tag">PERMAINAN 02</div>

            <h1>Mengenal Warna</h1>

            <p class="kb-subtitle">
                Yuk, belajar mengenal berbagai warna!
            </p>

            <div class="kb-instruction">
                <div class="kb-instruction-icon">🎨</div>

                <div>
                    <strong id="mw-instruction">Mana warna merah?</strong>
                    <p>Pilih warna yang sesuai, ya.</p>
                </div>

                <button
                    type="button"
                    id="mw-audio"
                    class="kb-audio"
                    aria-label="Dengarkan instruksi"
                >🔊</button>
            </div>

            <div class="kb-question">
                <div class="kb-question-label">CARI WARNA INI</div>

                <div
                    id="mw-target"
                    class="mw-target"
                    aria-label="Warna merah"
                ></div>

                <div id="mw-target-name" class="kb-target-name">
                    Merah
                </div>
            </div>

            <div
                class="mw-options"
                id="mw-options"
                aria-label="Pilihan warna"
            ></div>

            <div
                id="mw-feedback"
                class="kb-feedback"
                role="status"
                aria-live="polite"
            >
                Pilih salah satu warna di atas.
            </div>

            <div class="kb-actions">
                <button
                    type="button"
                    id="mw-repeat"
                    class="kb-secondary"
                >↻ Ulangi</button>

                <button
                    type="button"
                    id="mw-next"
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
