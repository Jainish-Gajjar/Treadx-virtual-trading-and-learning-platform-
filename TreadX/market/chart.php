<?php
require_once __DIR__.'/../config/config.php';
require_login();

$symbol = strtoupper($_GET['symbol'] ?? 'RELIANCE');
$s = stock($symbol);
if (!$s) redirect('markets.php');

$price = current_price($symbol);
$page_title = $s['name'];
$all = stocks();
$isWatched = watched($_SESSION['user_id'], $symbol);

// TradingView's hosted widget has better coverage for many Indian equities
// when the BSE-qualified symbol is used. Keep NSE/MCX/index symbols unchanged.
$tvWidgetSymbol = $s['tv_symbol'];
$equitySymbols = ['RELIANCE','TATAMOTORS','HDFCBANK','INFY','ADANIENT','ITC','ICICIBANK','TCS','SBIN','AXISBANK','KOTAKBANK','LT','WIPRO','ASIANPAINT','TATASTEEL','BAJFINANCE','MARUTI','HINDUNILVR','BHARTIARTL','SUNPHARMA','HCLTECH','ULTRACEMCO','TITAN','POWERGRID','NTPC','ONGC','COALINDIA','M&M','M_M'];
if (in_array($symbol, $equitySymbols, true) && str_starts_with($tvWidgetSymbol, 'NSE:')) {
    $tvWidgetSymbol = 'BSE:' . substr($tvWidgetSymbol, 4);
}

$allowedIntervals = ['1','5','15','30','60','D','W','M'];
$interval = $_GET['interval'] ?? '5';
if (!in_array($interval, $allowedIntervals, true)) $interval = '5';

include __DIR__.'/../config/page_top.php';
?>

<?php if ($m = flash('success')): ?>
<div class="container"><div class="success"><?= h($m) ?></div></div>
<?php endif; ?>
<?php if ($m = flash('error')): ?>
<div class="container"><div class="error"><?= h($m) ?></div></div>
<?php endif; ?>

<main class="container chart-page">
    <div class="section-title reveal">
        <div>
            <span class="tag"><?= h($s['exchange']) ?> • <?= h($symbol) ?></span>
            <h1><?= h($s['name']) ?></h1>
            <p class="muted">TradingView chart • TreadX orders are <strong>virtual only</strong>.</p>
        </div>
        <div class="chart-head-actions">
            <form method="post" action="../api/watchlist.php">
                <input type="hidden" name="symbol" value="<?= h($symbol) ?>">
                <input type="hidden" name="action" value="<?= $isWatched ? 'REMOVE' : 'ADD' ?>">
                <button class="ghost" type="submit"><?= $isWatched ? '★ Remove Watchlist' : '☆ Add Watchlist' ?></button>
            </form>
            <a class="ghost" href="markets.php">← Markets</a>
        </div>
    </div>

    <div class="beginner-tip reveal">
        <div class="tip-icon">💡</div>
        <div><strong>New to candlesticks?</strong><span>A candle shows Open, High, Low and Close (OHLC). Green usually means the close is above the open; red means the close is below.</span></div>
        <button type="button" class="ghost small" onclick="document.getElementById('learnCandles').scrollIntoView({behavior:'smooth'})">Learn</button>
    </div>

    <div id="chartMarketStatus" class="market-session-banner reveal">Checking Indian market session…</div>

    <div class="chart-toolbar reveal">
        <div class="chart-title"><span class="live-dot"></span> TradingView Indian market chart <span class="muted">• <?= h($tvWidgetSymbol) ?></span></div>
        <div class="chart-actions">
            <button type="button" class="ghost small" id="chartFullscreen">⛶ Fullscreen</button>
            <?php
            $intervals = ['5'=>'5m','15'=>'15m','60'=>'1H','D'=>'1D'];
            foreach ($intervals as $key=>$label):
            ?>
                <a class="time-btn <?= $interval === $key ? 'active' : '' ?>" href="chart.php?symbol=<?= urlencode($symbol) ?>&interval=<?= urlencode($key) ?>"><?= h($label) ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <section class="panel reveal indian-search-panel">
        <div class="beginner-search-copy"><strong>🔎 Search an Indian stock</strong><span class="muted">Choose a company or ticker from your TreadX stock list.</span></div>
        <div class="indian-search-row">
            <input id="indianStockSearch" class="input" list="indianStocks" placeholder="Try Reliance, TCS, Infosys, HDFC Bank…" autocomplete="off">
            <datalist id="indianStocks">
                <?php foreach ($all as $x): ?>
                    <option value="<?= h($x['symbol']) ?>"><?= h($x['name']) ?></option>
                <?php endforeach; ?>
            </datalist>
            <button type="button" class="btn" id="indianStockSearchBtn">Open Chart</button>
        </div>
        <div class="quick-stocks" aria-label="Popular Indian stocks">
            <?php foreach (array_slice($all, 3, 8) as $x): ?>
                <a href="chart.php?symbol=<?= urlencode($x['symbol']) ?>"><?= h($x['symbol']) ?></a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="tv-chart-wrap panel reveal">
        <div class="tradingview-widget-container" style="height:100%;width:100%;">
            <div class="tradingview-widget-container__widget" style="height:calc(100% - 32px);width:100%;"></div>
            <div class="tradingview-widget-copyright">
                <a href="https://www.tradingview.com/" target="_blank" rel="noopener nofollow">Charts by TradingView</a>
            </div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js" async>
            {
                "autosize": true,
                "symbol": <?= json_encode($tvWidgetSymbol) ?>,
                "interval": <?= json_encode($interval) ?>,
                "timezone": "Asia/Kolkata",
                "theme": "dark",
                "style": "1",
                "locale": "en",
                "allow_symbol_change": true,
                "hide_top_toolbar": false,
                "hide_legend": false,
                "hide_side_toolbar": false,
                "withdateranges": true,
                "save_image": true,
                "details": true,
                "hotlist": false,
                "calendar": false,
                "studies": ["Volume@tv-basicstudies"],
                "support_host": "https://www.tradingview.com"
            }
            </script>
        </div>
    </section>

    <div class="grid grid4 quote-strip reveal">
        <div class="stat"><span>Current virtual price</span><strong id="livePrice"><?= money($price) ?></strong></div>
        <div class="stat"><span>Open reference</span><strong><?= money($price * .997) ?></strong></div>
        <div class="stat"><span>High reference</span><strong><?= money($price * 1.012) ?></strong></div>
        <div class="stat"><span>Low reference</span><strong><?= money($price * .985) ?></strong></div>
    </div>

    <div class="chart-layout reveal">
        <section class="panel trade-panel">
            <span class="tag">PRACTICE TRADE</span>
            <h2>Try a virtual order</h2>
            <p class="muted">Balance: <strong><?= money(user()['balance']) ?></strong></p>
            <form method="post" action="../api/trade.php">
                <input type="hidden" name="symbol" value="<?= h($symbol) ?>">
                <div class="form-group"><label>Quantity</label><input class="input" type="number" min="1" max="100000" name="qty" value="1" required></div>
                <div class="form-group"><label>Order Type</label><select class="select" name="order_type"><option>MARKET</option><option>LIMIT</option></select></div>
                <div class="notice">Estimated virtual price: <strong><?= money($price) ?></strong></div>
                <div class="actions"><button class="btn green" name="side" value="BUY">BUY VIRTUAL</button><button class="btn red" name="side" value="SELL">SELL VIRTUAL</button></div>
            </form>
        </section>

        <section class="panel learning-panel" id="learnCandles">
            <span class="tag">LEARN</span><h2>How to read a candle</h2>
            <div class="candle-lesson"><div class="candle-demo green-candle"><i></i></div><div><strong>Body</strong><p class="muted">Open ↔ Close. A larger body means a larger move during that candle.</p></div></div>
            <div class="candle-lesson"><div class="candle-demo red-candle"><i></i></div><div><strong>Wick</strong><p class="muted">The thin line shows the High and Low reached during the candle.</p></div></div>
            <div class="notice">This project is for learning. BUY/SELL buttons only change your virtual MySQL portfolio.</div>
        </section>
    </div>
</main>

<script>
window.TREADX = {
    symbol: <?= json_encode($symbol) ?>,
    tvSymbol: <?= json_encode($tvWidgetSymbol) ?>,
    price: <?= json_encode($price) ?>
};

document.getElementById('chartFullscreen')?.addEventListener('click', function(){
    const chart = document.querySelector('.tv-chart-wrap');
    if (chart?.requestFullscreen) chart.requestFullscreen();
});

document.getElementById('indianStockSearchBtn')?.addEventListener('click', function(){
    const input = document.getElementById('indianStockSearch');
    const value = (input?.value || '').trim().toUpperCase();
    if (!value) return;
    window.location.href = 'chart.php?symbol=' + encodeURIComponent(value);
});

document.getElementById('indianStockSearch')?.addEventListener('keydown', function(e){
    if (e.key === 'Enter') document.getElementById('indianStockSearchBtn')?.click();
});
</script>

<?php include __DIR__.'/../config/footer.php'; ?>
