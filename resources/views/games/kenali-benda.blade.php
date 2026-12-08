<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kenali Benda - TemanBelajar</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/games.css',
        'resources/js/games/kenali-benda.js'
    ])
</head>
<body class="kb-page">

    <main class="kb-container" data-game="kenali-benda">

        <header class="kb-header">
            <a href="/" class="kb-back">← Kembali</a>
            <div class="kb-brand">TemanBelajar</div>
            <div class="kb-progress">
                <span id="kb-round">1</span> /
                <span id="kb-total">5</span>
            </div>
        </header>

        <section class="kb-card">
            <div class="kb-tag">PERMAINAN 01</div>

            <h1>Kenali Benda</h1>
            <p class="kb-subtitle">
                Yuk, belajar mengenal benda di sekitar kita!
            </p>

            <div class="kb-instruction">
                <div class="kb-instruction-icon">👀</div>

                <div>
                    <strong id="kb-instruction">Mana gambar apel?</strong>
                    <p>Pilih gambar yang sesuai, ya.</p>
                </div>

                <button type="button" id="kb-audio"
                    class="kb-audio" aria-label="Dengarkan instruksi">
                    🔊
                </button>
            </div>

            <div class="kb-question">
                <div class="kb-question-label">CARI GAMBAR INI</div>
                <div id="kb-target" class="kb-target">🍎</div>
                <div id="kb-target-name" class="kb-target-name">Apel</div>
            </div>

            <div class="kb-options" id="kb-options"></div>

            <div id="kb-feedback" class="kb-feedback"
                role="status" aria-live="polite">
                Pilih salah satu gambar di atas.
            </div>

            <div class="kb-actions">
                <button type="button" id="kb-repeat" class="kb-secondary">
                    ↻ Ulangi
                </button>

                <button type="button" id="kb-next" class="kb-primary" disabled>
                    Lanjut →
                </button>
            </div>
        </section>

        <footer class="kb-footer">
            Tidak perlu terburu-buru. Belajar dengan nyaman, ya!
        </footer>

    </main>

</body>
</html>
