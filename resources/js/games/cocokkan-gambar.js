document.addEventListener('DOMContentLoaded', () => {
    const game = document.querySelector(
        '[data-game="cocokkan-gambar"]'
    );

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
            name: 'Kucing',
            emoji: '🐱',
            options: [
                { name: 'Anjing', emoji: '🐶' },
                { name: 'Burung', emoji: '🐦' },
                { name: 'Kucing', emoji: '🐱' },
            ],
        },
        {
            name: 'Mobil',
            emoji: '🚗',
            options: [
                { name: 'Mobil', emoji: '🚗' },
                { name: 'Pesawat', emoji: '✈️' },
                { name: 'Sepeda', emoji: '🚲' },
            ],
        },
        {
            name: 'Bola',
            emoji: '⚽',
            options: [
                { name: 'Buku', emoji: '📘' },
                { name: 'Bola', emoji: '⚽' },
                { name: 'Tas', emoji: '🎒' },
            ],
        },
        {
            name: 'Rumah',
            emoji: '🏠',
            options: [
                { name: 'Pohon', emoji: '🌳' },
                { name: 'Sekolah', emoji: '🏫' },
                { name: 'Rumah', emoji: '🏠' },
            ],
        },
    ];

    // AMBIL ELEMEN HTML
    const instruction = document.getElementById('cg-instruction');
    const target = document.getElementById('cg-target');
    const optionsContainer = document.getElementById('cg-options');
    const feedback = document.getElementById('cg-feedback');
    const roundLabel = document.getElementById('cg-round');
    const totalLabel = document.getElementById('cg-total');
    const nextButton = document.getElementById('cg-next');
    const repeatButton = document.getElementById('cg-repeat');
    const audioButton = document.getElementById('cg-audio');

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

    // TAMPILKAN PERTANYAAN
    function loadQuestion() {
        const question = questions[currentRound];

        answered = false;
        completed = false;

        roundLabel.textContent = currentRound + 1;
        instruction.textContent = 'Cari gambar yang sama.';

        target.textContent = question.emoji;

        feedback.textContent = 'Pilih gambar yang sama.';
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
            button.className = 'cg-option';
            button.setAttribute(
                'aria-label',
                `Pilihan ${option.name}`
            );

            const emoji = document.createElement('span');
            emoji.className = 'cg-option-emoji';
            emoji.textContent = option.emoji;

            const name = document.createElement('span');
            name.className = 'cg-option-name';
            name.textContent = option.name;

            button.append(emoji, name);

            button.addEventListener('click', () => {
                checkAnswer(button, option, question);
            });

            optionsContainer.appendChild(button);
        });
    }

    // PERIKSA JAWABAN
    function checkAnswer(button, option, question) {
        if (answered || completed) return;

        if (option.name === question.name) {
            answered = true;

            button.classList.add('correct');

            optionsContainer.querySelectorAll('button').forEach((item) => {
                item.disabled = true;
            });

            feedback.textContent =
                'Hebat! Gambarnya cocok. ⭐';

            feedback.className = 'kb-feedback success';

            nextButton.disabled = false;
        } else {
            button.classList.add('incorrect');
            button.disabled = true;

            feedback.textContent =
                'Belum cocok. Tidak apa-apa, coba lagi!';

            feedback.className = 'kb-feedback retry';
        }
    }

    // PINDAH KE PERTANYAAN BERIKUTNYA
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

        optionsContainer.innerHTML = '';

        feedback.textContent =
            'Hebat! Terima kasih sudah belajar bersama TemanBelajar.';

        feedback.className = 'kb-feedback success';

        nextButton.disabled = true;
        nextButton.textContent = 'Selesai';

        repeatButton.textContent = '↻ Main Lagi';

        roundLabel.textContent = questions.length;
    }

    // ULANGI PERMAINAN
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

    // MULAI PERMAINAN
    loadQuestion();
});
