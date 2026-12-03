(function () {

    const fmt = n => {
        return '₹' + Number(n || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    };

    async function refresh() {
        try {
            const r = await fetch(
                '../api/dashboard_data.php',
                {
                    cache: 'no-store'
                }
            );

            const j = await r.json();

            if (!j.ok) {
                return;
            }

            const balance =
                document.getElementById('balance');

            if (balance) {
                balance.textContent = fmt(j.balance);
            }

            const portfolio =
                document.querySelector(
                    '[data-stat="portfolio"]'
                );

            if (portfolio) {
                portfolio.textContent = fmt(j.portfolio);
            }

            const holdings =
                document.querySelector(
                    '[data-stat="holdings"]'
                );

            if (holdings) {
                holdings.textContent = j.holdings;
            }

            const orders =
                document.querySelector(
                    '[data-stat="orders"]'
                );

            if (orders) {
                orders.textContent = j.orders;
            }

            const watchlist =
                document.querySelector(
                    '[data-stat="watchlist"]'
                );

            if (watchlist) {
                watchlist.textContent = j.watchlist;
            }

            const dashboardUpdated =
                document.getElementById(
                    'dashboardUpdated'
                );

            if (dashboardUpdated) {
                dashboardUpdated.textContent =
                    'Updated ' + j.updated_at;
            }

        } catch (e) {
            // Ignore refresh errors
        }
    }

    refresh();

    setInterval(refresh, 20000);

})();