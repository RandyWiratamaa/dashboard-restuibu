(() => {
    const viewport = document.querySelector('.doctors-panel .table-wrap');
    const tableBody = viewport?.querySelector('.doctors-table tbody');

    if (!viewport || !tableBody || tableBody.querySelector('.empty-state')) return;

    const rows = Array.from(tableBody.rows);
    if (!rows.length) return;

    const cycleHeight = rows.reduce((total, row) => total + row.getBoundingClientRect().height, 0);
    if (!cycleHeight) return;

    const copiesNeeded = Math.ceil(viewport.clientHeight / cycleHeight) + 2;
    for (let copy = 1; copy < copiesNeeded; copy += 1) {
        rows.forEach((row) => {
            const duplicate = row.cloneNode(true);
            duplicate.setAttribute('aria-hidden', 'true');
            tableBody.appendChild(duplicate);
        });
    }

    let pauseUntil = 0;

    const pauseForUserScroll = () => {
        pauseUntil = performance.now() + 3000;
    };

    viewport.addEventListener('wheel', pauseForUserScroll, { passive: true });
    viewport.addEventListener('touchstart', pauseForUserScroll, { passive: true });
    viewport.addEventListener('keydown', pauseForUserScroll);

    window.setInterval(() => {
        if (document.hidden || performance.now() < pauseUntil) return;

        viewport.scrollTop += 1;
        if (viewport.scrollTop >= cycleHeight) {
            viewport.scrollTop -= cycleHeight;
        }
    }, 50);
})();
