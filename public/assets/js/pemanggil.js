const dashboard = document.querySelector('[data-caller-dashboard]');
const currentNumber = document.getElementById('current-number');
const currentPatient = document.getElementById('current-patient');
const currentClinic = document.getElementById('current-clinic');
const currentTime = document.getElementById('current-time');
const waitingCount = document.getElementById('waiting-count');
const waitingList = document.getElementById('waiting-list');
const callNextButton = document.getElementById('call-next');
const recallButton = document.getElementById('recall-current');
const statusMessage = document.getElementById('caller-status');
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
let latestSnapshot = null;

function ticketNumber(ticket) {
    return typeof ticket === 'string' ? ticket : ticket.number;
}

function renderSnapshot(snapshot) {
    latestSnapshot = snapshot;
    const stateKey = `queue-caller:${snapshot.service_code}:${snapshot.ticket_date}`;
    const currentKey = `${stateKey}:current`;
    const timeKey = `${stateKey}:called-at`;
    let current = localStorage.getItem(currentKey);
    let currentIndex = snapshot.tickets.findIndex((ticket) => ticketNumber(ticket) === current);

    if (currentIndex === -1) {
        current = null;
        localStorage.removeItem(currentKey);
        localStorage.removeItem(timeKey);
    }

    const waitingNumbers = snapshot.tickets.slice(currentIndex + 1);
    const currentTicket = current ? snapshot.tickets[currentIndex] : null;
    currentNumber.textContent = current || '—';
    currentPatient.textContent = currentTicket && currentTicket.patient_name
        ? currentTicket.patient_name
        : '';
    currentClinic.textContent = currentTicket && currentTicket.clinic_name
        ? currentTicket.clinic_name
        : '';
    currentTime.textContent = current
        ? `Dipanggil pukul ${localStorage.getItem(timeKey) || '—'}`
        : 'Belum ada nomor dipanggil';
    waitingCount.textContent = `${waitingNumbers.length} nomor`;
    callNextButton.disabled = waitingNumbers.length === 0;
    recallButton.disabled = !current;
    waitingList.replaceChildren();

    if (waitingNumbers.length === 0) {
        const empty = document.createElement('li');
        empty.className = 'empty-state';
        empty.textContent = 'Belum ada antrean menunggu.';
        waitingList.append(empty);
        return;
    }

    waitingNumbers.forEach((ticket) => {
        const item = document.createElement('li');
        const number = document.createElement('strong');
        number.textContent = ticketNumber(ticket);
        item.append(number);

        if (typeof ticket !== 'string') {
            const details = document.createElement('small');
            details.textContent = `${ticket.patient_name} · ${ticket.clinic_name}`;
            item.append(details);
        }

        waitingList.append(item);
    });
}

async function loadSnapshot() {
    try {
        const response = await fetch(dashboard.dataset.statusUrl, {
            headers: { Accept: 'application/json' },
        });
        const snapshot = await response.json();

        if (!response.ok) {
            throw new Error(snapshot.message || 'Gagal memuat status antrean.');
        }

        renderSnapshot(snapshot);
    } catch (error) {
        statusMessage.textContent = error.message || 'Gagal memuat status antrean.';
    }
}

function publishCurrentCall() {
    const number = currentNumber.textContent;
    if (!number || number === '—') {
        return;
    }

    publishCall(number);
}

async function publishCall(number) {
    statusMessage.textContent = `Mengirim panggilan ${number} ke display...`;

    try {
        const response = await fetch(dashboard.dataset.publishUrl, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ number }),
        });
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Panggilan tidak dapat dikirim ke display.');
        }

        statusMessage.textContent = `Panggilan ${number} dikirim ke display.`;
    } catch (error) {
        statusMessage.textContent = error.message || 'Panggilan tidak dapat dikirim ke display.';
    }
}

callNextButton.addEventListener('click', () => {
    if (!latestSnapshot) {
        return;
    }

    const key = `queue-caller:${latestSnapshot.service_code}:${latestSnapshot.ticket_date}`;
    const current = localStorage.getItem(`${key}:current`);
    const currentIndex = latestSnapshot.tickets.findIndex((ticket) => ticketNumber(ticket) === current);
    const nextTicket = latestSnapshot.tickets[currentIndex + 1];

    if (!nextTicket) {
        return;
    }

    const nextNumber = ticketNumber(nextTicket);
    const calledAt = new Date().toLocaleTimeString('id-ID', { hour12: false });
    localStorage.setItem(`${key}:current`, nextNumber);
    localStorage.setItem(`${key}:called-at`, calledAt);
    renderSnapshot(latestSnapshot);
    publishCurrentCall();
});
recallButton.addEventListener('click', publishCurrentCall);

loadSnapshot().catch((error) => {
    statusMessage.textContent = error.message || 'Gagal memuat status antrean.';
});
window.setInterval(loadSnapshot, 5000);
