(function () {

    const search = document.getElementById('marketSearch');

    const items = [
        ...document.querySelectorAll('.market-item')
    ];

    const empty = document.getElementById('noMarkets');

    let filter = 'ALL';

    function apply() {
        const q = (search?.value || '')
            .toLowerCase()
            .trim();

        let count = 0;

        items.forEach(x => {
            const ok =
                (filter === 'ALL' ||
                    x.dataset.exchange === filter) &&
                (
                    !q ||
                    x.dataset.symbol
                        .toLowerCase()
                        .includes(q) ||
                    x.dataset.name.includes(q)
                );

            x.style.display = ok
                ? 'flex'
                : 'none';

            if (ok) {
                count++;
            }
        });

        if (empty) {
            empty.style.display =
                count ? 'none' : 'block';
        }
    }

    search?.addEventListener(
        'input',
        apply
    );

    document
        .querySelectorAll('.filter-pill')
        .forEach(b => {
            b.addEventListener(
                'click',
                () => {
                    document
                        .querySelectorAll('.filter-pill')
                        .forEach(x =>
                            x.classList.remove('active')
                        );

                    b.classList.add('active');

                    filter = b.dataset.filter;

                    apply();
                }
            );
        });

})();