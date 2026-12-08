// PharmIntel page behaviour.
document.addEventListener('DOMContentLoaded', () => {
    // Single-choice groups ([data-pi-choice] holding [data-pi-option]s). An
    // option can also show one [data-pi-panel] in its [data-pi-scope]
    // (data-pi-show), or write its data-pi-value into the elements the group's
    // data-pi-target selector matches.
    document.querySelectorAll('[data-pi-choice]').forEach((group) => {
        const options = group.querySelectorAll('[data-pi-option]');

        options.forEach((option) => {
            option.addEventListener('click', () => {
                options.forEach((other) => {
                    const isActive = other === option;
                    other.classList.toggle('is-active', isActive);
                    other.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                });

                const scope = group.closest('[data-pi-scope]');
                if (scope && option.dataset.piShow) {
                    scope.querySelectorAll('[data-pi-panel]').forEach((panel) => {
                        panel.hidden = panel.dataset.piPanel !== option.dataset.piShow;
                    });
                }

                if (group.dataset.piTarget && option.dataset.piValue) {
                    document.querySelectorAll(group.dataset.piTarget).forEach((el) => {
                        el.textContent = option.dataset.piValue;
                    });
                }
            });
        });
    });

    // Sortable tables: a [data-pi-choice] group with data-pi-sort-target
    // reorders that tbody's rows by the clicked option's data-pi-sort
    // attribute (highest first) and renumbers the [data-pi-rank] cells.
    document.querySelectorAll('[data-pi-sort-target]').forEach((group) => {
        const body = document.querySelector(group.dataset.piSortTarget);
        if (!body) {
            return;
        }

        group.querySelectorAll('[data-pi-sort]').forEach((option) => {
            option.addEventListener('click', () => {
                const key = option.dataset.piSort;
                const rows = [...body.rows].sort((a, b) => parseFloat(b.dataset[key]) - parseFloat(a.dataset[key]));

                rows.forEach((row, i) => {
                    body.appendChild(row);
                    const rank = row.querySelector('[data-pi-rank]');
                    if (rank) {
                        rank.textContent = i + 1;
                    }
                });
            });
        });
    });

    // Sign-off: the approve button stays disabled until the check is ticked.
    document.querySelectorAll('[data-pi-signoff]').forEach((card) => {
        const ack = card.querySelector('[data-pi-ack]');
        const approve = card.querySelector('[data-pi-approve]');

        if (!ack || !approve) {
            return;
        }

        const sync = () => {
            approve.disabled = !ack.checked;
            approve.textContent = ack.checked ? approve.dataset.piLabelOn : approve.dataset.piLabelOff;
        };

        ack.addEventListener('change', sync);
        sync();
    });
});
