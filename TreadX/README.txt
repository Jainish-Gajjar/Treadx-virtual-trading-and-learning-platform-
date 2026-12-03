TREADX - MYSQL DYNAMIC LEARNING + VIRTUAL TRADING
==================================================

This package is designed to work with your EXISTING MySQL database named:
    treadx

IMPORTANT:
- Do NOT import a new SQL file.
- Do NOT delete or recreate your existing database.
- Keep XAMPP Apache + MySQL running.
- Default config: host 127.0.0.1, database treadx, user root, empty password.
  Change config/config.php only if your MySQL credentials are different.

OPEN:
    http://localhost/projects/TreadX/

FEATURES IN THIS VERSION
------------------------
- MySQL-backed users, holdings, orders and watchlists
- Dynamic virtual market prices that refresh automatically
- Indian market stock search and exchange-qualified TradingView symbols
- TradingView Advanced Chart hosted widget with Indian BSE-qualified stock symbols where supported + candlestick style + volume
- Educational fallback candlestick chart if TradingView cannot load
- Chart timeframe controls and fullscreen chart button
- Responsive mobile navigation
- Page/scroll animations and hero/lesson sliders
- Learning Hub with 4 beginner lessons
- Beginner quiz with browser-only best score
- Virtual portfolio dashboard with live refresh
- Portfolio, watchlist and order history pages
- Virtual practice leaderboard
- Responsive login/register/profile pages
- Virtual-money-only BUY/SELL simulation

NOTE
----
The market price engine in TreadX is simulated for the college project. It is
not a live brokerage feed and does not place real-money trades.


CHART NOTE
----------
The chart page now embeds the official TradingView Advanced Chart widget directly
inside its widget container. For major Indian equities, the chart uses the BSE:
qualified symbol because the hosted widget may reject some NSE-qualified symbols
with the message "This symbol is only available on TradingView."

The TreadX BUY/SELL system remains virtual and uses the existing MySQL database.
The hosted TradingView widget supplies chart data; its real-time/delayed status
depends on TradingView's market-data availability and licensing for the symbol.
TradingView's Advanced Charts library itself does not provide market data; a custom
datafeed is required for a fully self-controlled live feed.

MARKET SESSION BEHAVIOR
- Indian equity session uses Asia/Kolkata (IST): pre-open 09:00-09:15, regular session 09:15-15:30 on weekdays, excluding the 2026 NSE holiday list in config/config.php.
- Markets page and chart page show the current session status and update every 5 seconds.
- Virtual BUY/SELL orders are accepted only during the regular simulated market session, so the project behaves more like a real exchange session.
- This remains an educational simulator. It does not execute real-money trades or provide a brokerage connection.
