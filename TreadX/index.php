<?php
require_once __DIR__ . '/config/config.php';
$ready = (bool) db();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#070b14">
    <title>TreadX — Learn Trading</title>
    <link rel="stylesheet" href="assets/css/app.css?v=4">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">Tread<span>X</span></a>
    <button class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false">☰</button>
    <nav id="mainNav">
        <a href="#learn">Learn</a>
        <a href="market/markets.php">Markets</a>
        <a href="auth/login.php">Practice</a>
    </nav>
    <div class="top-user">
        <a class="ghost" href="auth/login.php">Login</a>
        <a class="btn small" href="auth/register.php">Get Started</a>
    </div>
</header>

<?php if (!$ready): ?>
<div class="container">
    <div class="notice">
        <strong>Database connection:</strong> Start MySQL in XAMPP and make sure your existing <b>treadx</b> database is available.
    </div>
</div>
<?php endif; ?>

<div class="pro-strip"><div><span class="pro-dot"></span><strong>TreadX PRO Learning Terminal</strong><span>MySQL • Dynamic Markets • Virtual Trading • Responsive UI</span></div><a href="learn/learn.php">Open Learning Hub →</a></div>
<main>
    <section class="hero">
        <section class="reveal">
            <span class="badge float-badge">MYSQL • DYNAMIC • RESPONSIVE</span>

            <div class="hero-slider">
                <div class="hero-slide active">
                    <h1>Trading made <span>simple.</span></h1>
                    <p>Learn markets, candlesticks, orders and portfolios through a beginner-friendly virtual trading platform.</p>
                </div>
                <div class="hero-slide">
                    <h1>Learn with <span>virtual money.</span></h1>
                    <p>Practice the complete order flow without placing real-money trades or connecting to a brokerage.</p>
                </div>
                <div class="hero-slide">
                    <h1>Explore the <span>Indian market.</span></h1>
                    <p>Search NSE/BSE symbols, open charts and watch your simulator update dynamically.</p>
                </div>
            </div>

            <div id="heroDots" class="hero-dots"></div>

            <div class="actions">
                <a class="btn" href="auth/register.php">Start Learning →</a>
                <a class="ghost" href="market/markets.php">View Markets</a><a class="ghost" href="learn/learn.php">Learning Hub</a>
            </div>
        </section>

        <section class="preview reveal">
            <div class="section-title">
                <strong>Indian Market View</strong>
                <span class="up">● LIVE UI</span>
            </div>
            <div class="mini-chart">
                <div class="floating-candle c1"></div>
                <div class="floating-candle c2"></div>
                <div class="floating-candle c3"></div>
                <div class="floating-candle c4"></div>
                <div class="floating-candle c5"></div>
            </div>
            <div class="grid grid3">
                <div>
                    <small class="muted">NIFTY 50</small>
                    <strong>Market</strong>
                    <div class="up">Explore ↗</div>
                </div>
                <div>
                    <small class="muted">DATABASE</small>
                    <strong>MySQL</strong>
                    <div class="muted">Users • Orders</div>
                </div>
                <div>
                    <small class="muted">ORDERS</small>
                    <strong>Virtual</strong>
                    <div class="muted">Practice safely</div>
                </div>
            </div>
        </section>
    </section>

    <section class="container" id="learn">
        <div class="section-title reveal">
            <div>
                <span class="tag">BEGINNER ROADMAP</span>
                <h2>Learn step by step</h2>
                <p class="muted">Short lessons before your first practice order.</p>
            </div>
        </div>

        <div class="ticker reveal">
            <div class="ticker-item"><strong>NIFTY 50</strong> <span class="up">+0.82%</span></div>
            <div class="ticker-item"><strong>RELIANCE</strong> <span class="up">+0.82%</span></div>
            <div class="ticker-item"><strong>TCS</strong> <span class="up">+0.38%</span></div>
            <div class="ticker-item"><strong>ITC</strong> <span class="down">-0.12%</span></div>
            <div class="ticker-item"><strong>INFY</strong> <span class="up">+0.45%</span></div>
        </div>

        <div class="grid grid4 stagger">
            <div class="card reveal"><span class="badge">01</span><h3>Markets</h3><p class="muted">Understand stocks, indices and prices.</p></div>
            <div class="card reveal"><span class="badge">02</span><h3>Candlesticks</h3><p class="muted">Read Open, High, Low and Close.</p></div>
            <div class="card reveal"><span class="badge">03</span><h3>Orders</h3><p class="muted">See BUY and SELL order flow using virtual money.</p></div>
            <div class="card reveal"><span class="badge">04</span><h3>Portfolio</h3><p class="muted">Track holdings, average price and practice P&amp;L.</p></div>
        </div>
    </section>

    <section class="container"><div class="section-title reveal"><div><span class="tag">MARKET PULSE</span><h2>Indian market simulator</h2><p class="muted">Prices refresh automatically from the TreadX virtual market engine.</p></div><span class="live-status"><span class="live-dot"></span><span data-market-updated>Updating…</span></span></div><div class="market-pulse reveal"><a class="pulse-card" href="market/chart.php?symbol=NIFTY"><small>NIFTY 50</small><div class="pulse-price"><strong data-pulse-symbol="NIFTY">—</strong><span class="up">SIM</span></div></a><a class="pulse-card" href="market/chart.php?symbol=RELIANCE"><small>RELIANCE</small><div class="pulse-price"><strong data-pulse-symbol="RELIANCE">—</strong><span class="up">SIM</span></div></a><a class="pulse-card" href="market/chart.php?symbol=TCS"><small>TCS</small><div class="pulse-price"><strong data-pulse-symbol="TCS">—</strong><span class="up">SIM</span></div></a><a class="pulse-card" href="market/chart.php?symbol=INFY"><small>INFY</small><div class="pulse-price"><strong data-pulse-symbol="INFY">—</strong><span class="up">SIM</span></div></a></div></section><section class="container learning-slides">
        <div class="slide active">
            <span class="tag">LESSON 1</span>
            <h2>What is a candlestick?</h2>
            <p>A candle summarizes price movement for a selected time period. The body shows the Open-to-Close range and the wick shows the High-to-Low range.</p>
            <a class="ghost" href="market/chart.php?symbol=RELIANCE">Open Reliance chart →</a>
        </div>
        <div class="slide">
            <span class="tag">LESSON 2</span>
            <h2>Why watch volume?</h2>
            <p>Volume describes trading activity during a period. It can add context when learning how price and activity move together.</p>
        </div>
        <div class="slide">
            <span class="tag">LESSON 3</span>
            <h2>Practice before real decisions</h2>
            <p>TreadX uses virtual capital for education. It does not place real-money orders or connect to a brokerage account.</p>
        </div>
        <div class="slide-controls">
            <button id="prevSlide" class="ghost" type="button">←</button>
            <div id="slideDots"></div>
            <button id="nextSlide" class="ghost" type="button">→</button>
        </div>
    </section>
</main>

<footer>
    <div><strong>Tread<span>X</span></strong><p>Educational virtual trading platform.</p></div>
    <div>© <?= date('Y') ?> TreadX • MySQL data • Virtual money only</div>
</footer>
<script src="assets/js/app.js?v=4"></script>
</body>
</html>
