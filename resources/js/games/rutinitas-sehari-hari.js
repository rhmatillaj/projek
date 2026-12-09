document.addEventListener('DOMContentLoaded', () => {
    const game = document.querySelector(
        '[data-game="rutinitas-sehari-hari"]'
    );

    if (!game) return;

    // DATA PERTANYAAN
    const questions = [
        {
            name: 'Bangun Tidur',
            emoji: '🛏️',
            options: [
                { name: 'Bangun Tidur', emoji: '🛏️' },
                { name: 'Makan', emoji: '🍽️' },
                { name: 'Mandi', emoji: '🛁' },
            ],
        },
        {
            name: 'Menggosok Gigi',
            emoji: '🪥',
            options: [
                { name: 'Tidur', emoji: '😴' },
                { name: 'Menggosok Gigi', emoji: '🪥' },
                { name: 'Makan', emoji: '🍎' },
            ],
        },
        {
            name: 'Mandi',
            emoji: '🛁',
            options: [
                { name: 'Membaca', emoji: '📖' },
                { name: 'Mandi', emoji: '🛁' },
                { name: 'Tidur', emoji: '😴' },
            ],
        },
        {
            name: 'Makan',
            emoji: '🍽️',
            options: [
                { name: 'Makan', emoji: '🍽️' },
                { name: 'Menyapu', emoji: '🧹' },
                { name: 'Mandi', emoji: '🛁' },
            ],
        },
        {
            name: 'Tidur',
            emoji: '😴',
            options: [
                { name: 'Bermain', emoji: '🧸' },
                { name: 'Makan', emoji: '🍽️' },
                { name: 'Tidur', emoji: '😴' },
            ],
        },
    ];

    // AMBIL ELEMEN HTML
    const instruction = document.getElementById('rs-instruction');
    const target = document.getElementById('rs-target');
    const targetName = document.getElementById('rs-target-name');
    const optionsContainer = document.getElementById('rs-options');
    const feedback = document.getElementById('rs-feedback');
    const roundLabel = document.getElementById('rs-round');
    const totalLabel = document.getElementById('rs-total');
    const nextButton = document.getElementById('rs-next');
    const repeatButton = document.getElementById('rs-repeat');
    const audioButton = document.getElementById('rs-audio');

    let currentRound = 0;
    let answered = false;
    let completed = false;

    totalLabel.textContent = questions.length;

    // AUDIO INSTRUKSI
    function speakInstruction() {
        if (!('speechSynthesis' in window)) {
            feedback.textContent =
                'Audio tidak tersedia di perangkat ini.';
            return;
        }

        window.speechSynthesis.cancel();

        const speech = new SpeechSynthesisUtterance(
            instruction.textContent
        );

        speech.lang = 'id-ID';
        speech.rate = 0.85;

        window.speechSynthesis.speak(speech);
    }

    // MENAMPILKAN PERTANYAAN
    function loadQuestion() {
        const question = questions[currentRound];

        answered = false;
        completed = false;

        roundLabel.textContent = currentRound + 1;

        instruction.textContent =
            `Kegiatan apa ini?`;

        target.textContent = question.emoji;
        targetName.textContent = 'Kegiatan sehari-hari';

        feedback.textContent = 'Pilih salah satu jawaban.';
        feedback.className = 'kb-feedback';

        nextButton.disabled = true;

        nextButton.textContent =
            currentRound === questions.length - 1
                ? 'Selesai ✓'
                : 'Lanjut →';

        optionsContainer.innerHTML = '';

        question.options.forEach((option) => {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'rs-option';

            const emoji = document.createElement('span');
            emoji.className = 'rs-option-emoji';
            emoji.textContent = option.emoji;

            const name = document.createElement('span');
            name.className = 'rs-option-name';
            name.textContent = option.name;

            button.append(emoji, name);

            button.addEventListener('click', () => {
                checkAnswer(button, option, question);
            });

            optionsContainer.appendChild(button);
        });
    }

    // MEMERIKSA JAWABAN
    function checkAnswer(button, option, question) {
        if (answered || completed) return;

        if (option.name === question.name) {
            answered = true;

            button.classList.add('correct');

            optionsContainer.querySelectorAll('button').forEach((item) => {
                item.disabled = true;
            });

            feedback.textContent =
                'Hebat! Jawabanmu benar. ⭐';

            feedback.className = 'kb-feedback success';

            nextButton.disabled = false;
        } else {
            button.classList.add('incorrect');
            button.disabled = true;

            feedback.textContent =
                'Belum tepat. Tidak apa-apa, coba lagi!';

            feedback.className = 'kb-feedback retry';
        }
    }

    // PINDAH PERTANYAAN
    function nextQuestion() {
        if (!answered || completed) return;

        if (currentRound < questions.length - 1) {
            currentRound++;
            loadQuestion();
            return;
        }

        showCompletion();
    }

    // TAMPILAN SELESAI
    function showCompletion() {
        completed = true;

        instruction.textContent =
            'Kamu sudah menyelesaikan permainan!';

        target.textContent = '🎉';
        targetName.textContent = 'Hebat sekali!';

        optionsContainer.innerHTML = '';

        feedback.textContent =
            'Terima kasih sudah belajar bersama TemanBelajar.';

        feedback.className = 'kb-feedback success';

        nextButton.disabled = true;
        nextButton.textContent = 'Selesai';

        repeatButton.textContent = '↻ Main Lagi';

        roundLabel.textContent = questions.length;
    }

    // MENGULANG PERMAINAN
    function restartGame() {
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }

        currentRound = 0;
        repeatButton.textContent = '↻ Ulangi';

        loadQuestion();
    }

    // EVENT BUTTON
    nextButton.addEventListener('click', nextQuestion);

    repeatButton.addEventListener('click', () => {
        if (completed) {
            restartGame();
            return;
        }

        loadQuestion();
    });

    audioButton.addEventListener('click', speakInstruction);

    // MULAI GAME
    loadQuestion();
});
