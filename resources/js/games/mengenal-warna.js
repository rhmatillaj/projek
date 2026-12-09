document.addEventListener('DOMContentLoaded', () => {
    const game = document.querySelector('[data-game="mengenal-warna"]');

    if (!game) return;

    // DATA PERTANYAAN
    const questions = [
        {
            name: 'Merah',
            color: '#EF4444',
            options: [
                { name: 'Biru', color: '#3B82F6' },
                { name: 'Merah', color: '#EF4444' },
                { name: 'Kuning', color: '#FACC15' },
            ],
        },
        {
            name: 'Biru',
            color: '#3B82F6',
            options: [
                { name: 'Hijau', color: '#22C55E' },
                { name: 'Kuning', color: '#FACC15' },
                { name: 'Biru', color: '#3B82F6' },
            ],
        },
        {
            name: 'Kuning',
            color: '#FACC15',
            options: [
                { name: 'Merah', color: '#EF4444' },
                { name: 'Kuning', color: '#FACC15' },
                { name: 'Ungu', color: '#A855F7' },
            ],
        },
        {
            name: 'Hijau',
            color: '#22C55E',
            options: [
                { name: 'Hijau', color: '#22C55E' },
                { name: 'Biru', color: '#3B82F6' },
                { name: 'Oranye', color: '#F97316' },
            ],
        },
        {
            name: 'Ungu',
            color: '#A855F7',
            options: [
                { name: 'Oranye', color: '#F97316' },
                { name: 'Merah', color: '#EF4444' },
                { name: 'Ungu', color: '#A855F7' },
            ],
        },
    ];

    // AMBIL ELEMEN HTML
    const instruction = document.getElementById('mw-instruction');
    const target = document.getElementById('mw-target');
    const targetName = document.getElementById('mw-target-name');
    const optionsContainer = document.getElementById('mw-options');
    const feedback = document.getElementById('mw-feedback');
    const roundLabel = document.getElementById('mw-round');
    const totalLabel = document.getElementById('mw-total');
    const nextButton = document.getElementById('mw-next');
    const repeatButton = document.getElementById('mw-repeat');
    const audioButton = document.getElementById('mw-audio');

    let currentRound = 0;
    let answered = false;
    let completed = false;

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
        completed = false;

        roundLabel.textContent = currentRound + 1;

        instruction.textContent =
            `Mana warna ${question.name.toLowerCase()}?`;

        target.style.backgroundColor = question.color;
        target.setAttribute('aria-label', `Warna ${question.name}`);

        targetName.textContent = question.name;

        feedback.textContent = 'Pilih salah satu warna di bawah.';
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
            button.className = 'mw-option';

            const colorCircle = document.createElement('span');
            colorCircle.className = 'mw-color-circle';
            colorCircle.style.backgroundColor = option.color;

            const name = document.createElement('span');
            name.className = 'mw-option-name';
            name.textContent = option.name;

            button.append(colorCircle, name);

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

            feedback.textContent = 'Hebat! Jawabanmu benar. ⭐';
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

        target.style.backgroundColor = 'transparent';
        target.textContent = '🎉';
        target.setAttribute('aria-label', 'Permainan selesai');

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

        target.textContent = '';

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
