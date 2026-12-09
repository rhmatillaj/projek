document.addEventListener('DOMContentLoaded', () => {
    const game = document.querySelector(
        '[data-game="ayo-duduk"]'
    );

    if (!game) return;

    // DATA PERTANYAAN
    const questions = [
        {
            instruction: 'Mana gambar kursi?',
            target: '🪑',
            targetName: 'Kursi',
            answer: 'Kursi',
            options: [
                { name: 'Kursi', emoji: '🪑' },
                { name: 'Meja', emoji: '🪵' },
                { name: 'Tempat Tidur', emoji: '🛏️' },
            ],
        },
        {
            instruction: 'Mana gambar posisi siap belajar?',
            target: '📚',
            targetName: 'Buku dan alat belajar',
            answer: 'Siap Belajar',
            options: [
                { name: 'Bermain', emoji: '🧸' },
                { name: 'Siap Belajar', emoji: '📚' },
                { name: 'Tidur', emoji: '😴' },
            ],
        },
        {
            instruction: 'Mana gambar meja?',
            target: '🪵',
            targetName: 'Meja',
            answer: 'Meja',
            options: [
                { name: 'Kursi', emoji: '🪑' },
                { name: 'Meja', emoji: '🪵' },
                { name: 'Bola', emoji: '⚽' },
            ],
        },
        {
            instruction: 'Mana gambar alat tulis?',
            target: '✏️',
            targetName: 'Pensil',
            answer: 'Pensil',
            options: [
                { name: 'Buku', emoji: '📘' },
                { name: 'Tas', emoji: '🎒' },
                { name: 'Pensil', emoji: '✏️' },
            ],
        },
        {
            instruction: 'Mana gambar kegiatan membaca?',
            target: '📖',
            targetName: 'Membaca buku',
            answer: 'Membaca',
            options: [
                { name: 'Membaca', emoji: '📖' },
                { name: 'Bermain', emoji: '🧸' },
                { name: 'Makan', emoji: '🍽️' },
            ],
        },
    ];

    // AMBIL ELEMEN HTML
    const instruction = document.getElementById('ad-instruction');
    const target = document.getElementById('ad-target');
    const targetName = document.getElementById('ad-target-name');
    const optionsContainer = document.getElementById('ad-options');
    const feedback = document.getElementById('ad-feedback');
    const roundLabel = document.getElementById('ad-round');
    const totalLabel = document.getElementById('ad-total');
    const nextButton = document.getElementById('ad-next');
    const repeatButton = document.getElementById('ad-repeat');
    const audioButton = document.getElementById('ad-audio');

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

        instruction.textContent = question.instruction;

        target.textContent = question.target;
        targetName.textContent = question.targetName;

        feedback.textContent = 'Pilih jawaban yang sesuai.';
        feedback.className = 'kb-feedback';

        nextButton.disabled = true;
        nextButton.textContent =
            currentRound === questions.length - 1
                ? 'Selesai ✓'
                : 'Lanjut →';

        repeatButton.textContent = '↻ Ulangi';

        optionsContainer.innerHTML = '';

        question.options.forEach((option) => {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'ad-option';

            const emoji = document.createElement('span');
            emoji.className = 'ad-option-emoji';
            emoji.textContent = option.emoji;

            const name = document.createElement('span');
            name.className = 'ad-option-name';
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

        if (option.name === question.answer) {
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
