document.addEventListener('DOMContentLoaded', () => {
    const game = document.querySelector('[data-game="kenali-benda"]');

    if (!game) return;

    // DATA PERTANYAAN
    const questions = [
        {
            name: 'Apel',
            emoji: '🍎',
            options: [
                { name: 'Pisang', emoji: '🍌' },
                { name: 'Apel', emoji: '🍎' },
                { name: 'Jeruk', emoji: '🍊' },
            ],
        },
        {
            name: 'Bola',
            emoji: '⚽',
            options: [
                { name: 'Bola', emoji: '⚽' },
                { name: 'Buku', emoji: '📘' },
                { name: 'Sepatu', emoji: '👟' },
            ],
        },
        {
            name: 'Kucing',
            emoji: '🐱',
            options: [
                { name: 'Ayam', emoji: '🐔' },
                { name: 'Ikan', emoji: '🐟' },
                { name: 'Kucing', emoji: '🐱' },
            ],
        },
        {
            name: 'Buku',
            emoji: '📘',
            options: [
                { name: 'Pensil', emoji: '✏️' },
                { name: 'Buku', emoji: '📘' },
                { name: 'Tas', emoji: '🎒' },
            ],
        },
        {
            name: 'Mobil',
            emoji: '🚗',
            options: [
                { name: 'Bus', emoji: '🚌' },
                { name: 'Sepeda', emoji: '🚲' },
                { name: 'Mobil', emoji: '🚗' },
            ],
        },
    ];

    // AMBIL ELEMEN HTML
    const instruction = document.getElementById('kb-instruction');
    const target = document.getElementById('kb-target');
    const targetName = document.getElementById('kb-target-name');
    const optionsContainer = document.getElementById('kb-options');
    const feedback = document.getElementById('kb-feedback');
    const roundLabel = document.getElementById('kb-round');
    const totalLabel = document.getElementById('kb-total');
    const nextButton = document.getElementById('kb-next');
    const repeatButton = document.getElementById('kb-repeat');
    const audioButton = document.getElementById('kb-audio');

    let currentRound = 0;
    let answered = false;

    totalLabel.textContent = questions.length;

    // AUDIO INSTRUKSI
    function speakInstruction() {
        if (!('speechSynthesis' in window)) {
            feedback.textContent = 'Audio tidak tersedia di perangkat ini.';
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

        roundLabel.textContent = currentRound + 1;
        instruction.textContent =
            `Mana gambar ${question.name.toLowerCase()}?`;

        target.textContent = question.emoji;
        targetName.textContent = question.name;

        feedback.textContent = 'Pilih salah satu gambar di bawah.';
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
            button.className = 'kb-option';

            const emoji = document.createElement('span');
            emoji.className = 'kb-option-emoji';
            emoji.textContent = option.emoji;

            const name = document.createElement('span');
            name.className = 'kb-option-name';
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
        if (answered) return;

        if (option.name === question.name) {
            answered = true;

            button.classList.add('correct');

            optionsContainer.querySelectorAll('button').forEach((item) => {
                item.disabled = true;
            });

            feedback.textContent = 'Hebat! Jawabanmu benar. ⭐';
            feedback.className = 'kb-feedback success';

            nextButton.disabled = false;
        } else {
            button.classList.add('incorrect');

            feedback.textContent =
                'Belum tepat. Tidak apa-apa, coba lagi!';

            feedback.className = 'kb-feedback retry';

            button.disabled = true;
        }
    }

    // PINDAH PERTANYAAN
    function nextQuestion() {
        if (!answered) return;

        if (currentRound < questions.length - 1) {
            currentRound++;
            loadQuestion();
            return;
        }

        showCompletion();
    }

    // TAMPILAN SELESAI
    function showCompletion() {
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
        if (currentRound === questions.length - 1 && answered) {
            restartGame();
            return;
        }

        loadQuestion();
    });

    audioButton.addEventListener('click', speakInstruction);

    // MULAI GAME
    loadQuestion();
});
