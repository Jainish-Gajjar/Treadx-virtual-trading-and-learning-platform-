(function () {
    'use strict';

    const lessons = [
        [
            'Markets',
            'A stock represents ownership in a company. An index groups selected securities to represent part of a market. TreadX shows Indian-market symbols and uses a virtual price engine for practice.',
            'Tip: Start by comparing price, percentage change and the exchange before opening a chart.'
        ],
        [
            'Candlesticks',
            'A candle summarizes price movement for a selected period. Open and Close form the body; High and Low are represented by the wick.',
            'Tip: One candle is only one piece of information. Learn to read several candles together.'
        ],
        [
            'Orders',
            'TreadX lets you submit BUY and SELL orders using virtual capital. Completed orders are stored in MySQL for your project dashboard.',
            'Tip: Practice the order flow before making any real-world financial decision.'
        ],
        [
            'Portfolio',
            'Your portfolio combines your virtual cash and holdings. Market value is calculated from TreadX simulator prices and your current quantities.',
            'Tip: Review quantity, average price, current value and P&L together.'
        ]
    ];

    const list = document.querySelectorAll('.lesson-item');
    const content = document.getElementById('lessonContent');
    const progress = document.getElementById('lessonProgress');
    const counter = document.getElementById('lessonCounter');

    function show(n) {
        list.forEach((b, i) => {
            b.classList.toggle('active', i === n);
        });

        const l = lessons[n];

        content.querySelector('.tag').textContent =
            'LESSON ' + (n + 1);

        content.querySelector('h2').textContent =
            l[0];

        content.querySelector('p.muted').textContent =
            l[1];

        content.querySelector('.notice').textContent =
            l[2];

        progress.style.width =
            ((n + 1) / lessons.length * 100) + '%';

        counter.textContent =
            (n + 1) + ' of ' + lessons.length;
    }

    list.forEach((b, i) => {
        b.addEventListener('click', () => show(i));
    });

    const questions = [
        {
            q: 'What does OHLC stand for?',
            a: [
                'Open, High, Low, Close',
                'Order, Holding, Limit, Cash',
                'Open, History, Last, Change'
            ],
            c: 0
        },
        {
            q: 'What is a candlestick body mainly showing?',
            a: [
                'Open-to-Close range',
                'Only the day high',
                'Trading account balance'
            ],
            c: 0
        },
        {
            q: 'What kind of money does TreadX use for orders?',
            a: [
                'Virtual practice capital',
                'Your bank balance',
                'Broker funds'
            ],
            c: 0
        },
        {
            q: 'Where are TreadX orders stored?',
            a: [
                'MySQL',
                'Browser bookmarks',
                'A stock exchange'
            ],
            c: 0
        },
        {
            q: 'What is a portfolio?',
            a: [
                'A collection of your holdings and cash/value',
                'A password',
                'A chart interval'
            ],
            c: 0
        }
    ];

    const body = document.getElementById('quizBody');

    let qi = 0;
    let score = 0;
    let answered = false;

    function render() {
        if (qi >= questions.length) {
            const pct = Math.round(
                score / questions.length * 100
            );

            localStorage.setItem(
                'treadxQuizBest',
                Math.max(
                    Number(
                        localStorage.getItem(
                            'treadxQuizBest'
                        ) || 0
                    ),
                    pct
                )
            );

            body.innerHTML = `
                <div class="tag">QUIZ COMPLETE</div>

                <h2>Nice work 🎉</h2>

                <p class="quiz-score">
                    ${score}/${questions.length}
                </p>

                <p class="muted">
                    Score: ${pct}% · Best in this browser:
                    ${localStorage.getItem('treadxQuizBest')}%
                </p>

                <button class="btn" id="retryQuiz">
                    Try Again
                </button>
            `;

            document.getElementById(
                'retryQuiz'
            ).onclick = () => {
                qi = 0;
                score = 0;
                render();
            };

            return;
        }

        const q = questions[qi];

        body.innerHTML = `
            <div class="progress-ring">
                Question ${qi + 1} of ${questions.length}
            </div>

            <h2>${q.q}</h2>

            <div>
                ${q.a
                    .map(
                        (x, i) =>
                            `<button class="quiz-option" data-i="${i}">
                                ${x}
                            </button>`
                    )
                    .join('')}
            </div>

            <p class="muted" id="quizHint"></p>
        `;

        body
            .querySelectorAll('.quiz-option')
            .forEach(b => {
                b.onclick = () => {
                    if (answered) {
                        return;
                    }

                    answered = true;

                    const i = Number(b.dataset.i);

                    body
                        .querySelectorAll('.quiz-option')
                        .forEach((o, k) => {
                            if (k === q.c) {
                                o.classList.add('correct');
                            }

                            if (
                                k === i &&
                                i !== q.c
                            ) {
                                o.classList.add('wrong');
                            }
                        });

                    if (i === q.c) {
                        score++;
                    }

                    document.getElementById(
                        'quizHint'
                    ).textContent =
                        i === q.c
                            ? 'Correct!'
                            : 'Review the highlighted answer.';

                    setTimeout(() => {
                        answered = false;
                        qi++;
                        render();
                    }, 700);
                };
            });
    }

    render();

})();