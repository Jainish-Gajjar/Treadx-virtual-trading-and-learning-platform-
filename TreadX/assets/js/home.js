(function () {
    'use strict';

    const fmt = n => {
        return '₹' + Number(n || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    };

    async function update() {
        try {
            const r = await fetch(
                'api/market_data.php',
                {
                    cache: 'no-store'
                }
            );

            const j = await r.json();

            if (!j.ok) {
                return;
            }

            (j.data || []).forEach(x => {
                document
                    .querySelectorAll(
                        '[data-pulse-symbol="' +
                        CSS.escape(x.symbol) +
                        '"]'
                    )
                    .forEach(e => {
                        e.textContent = fmt(x.price);
                        e.classList.add('updated-pulse');
                    });
            });

            document
                .querySelectorAll('[data-market-updated]')
                .forEach(e => {
                    e.textContent =
                        'Updated ' + j.updated_at;
                });

        } catch (e) {
            // Ignore update errors
        }
    }

    update();

    setInterval(update, 10000);

})();