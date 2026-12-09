<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cocokkan Gambar - TemanBelajar</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/games.css',
        'resources/js/games/cocokkan-gambar.js'
    ])
</head>
<body class="kb-page">
    <main class="kb-container" data-game="cocokkan-gambar">

        <header class="kb-header">
            <a href="/" class="kb-back">← Kembali</a>
            <div class="kb-brand">TemanBelajar</div>
            <div class="kb-progress">
                <span id="cg-round">1</span> /
                <span id="cg-total">5</span>
            </div>
        </header>

        <section class="kb-card">
            <div class="kb-tag">PERMAINAN 04</div>

            <h1>Cocokkan Gambar</h1>

            <p class="kb-subtitle">
                Yuk, cari gambar yang sama!
            </p>

            <div class="kb-instruction">
                <div class="kb-instruction-icon">🧩</div>

                <div>
                    <strong id="cg-instruction">
                        Cari gambar yang sama.
                    </strong>
                    <p>Pilih satu gambar yang cocok.</p>
                </div>

                <button
                    type="button"
                    id="cg-audio"
                    class="kb-audio"
                    aria-label="Dengarkan instruksi"
                >🔊</button>
            </div>

            <div class="kb-question">
                <div class="kb-question-label">
                    CARI PASANGANNYA
                </div>

                <div id="cg-target" class="cg-target">
                    🍎
                </div>

                <div class="kb-target-name">
                    Gambar contoh
                </div>
            </div>

            <div
                id="cg-options"
                class="cg-options"
                aria-label="Pilihan gambar"
            ></div>

            <div
                id="cg-feedback"
                class="kb-feedback"
                role="status"
                aria-live="polite"
            >
                Pilih gambar yang sama.
            </div>

            <div class="kb-actions">
                <button
                    type="button"
                    id="cg-repeat"
                    class="kb-secondary"
                >↻ Ulangi</button>

                <button
                    type="button"
                    id="cg-next"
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
