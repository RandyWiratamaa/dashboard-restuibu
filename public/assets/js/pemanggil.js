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
const instruction = dashboard.dataset.instruction;
let latestSnapshot = null;

const femaleVoiceName = /female|woman|girl|gadis|perempuan|putri|wanita|zira|aria|jenny|samantha|susan|hazel|sonia|ava/i;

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

function selectVoice() {
    const voices = window.speechSynthesis.getVoices();
    const indonesianVoices = voices.filter((voice) => voice.lang.toLowerCase().startsWith('id'));

    return indonesianVoices.find((voice) => femaleVoiceName.test(voice.name))
        || indonesianVoices[0]
        || null;
}

function announce(ticket, instruction) {
    const number = ticketNumber(ticket);
    const text = typeof ticket === 'string'
        ? `Nomor antrean ${number.replace('-', ' ').split('').join(' ')}. ${instruction}.`
        : `Pasien dengan nama ${ticket.patient_name} dengan nomor antrian ${number} silahkan menuju ke ${ticket.clinic_name}`;

    if (!('speechSynthesis' in window) || !('SpeechSynthesisUtterance' in window)) {
        statusMessage.textContent = text;
        return;
    }

    window.speechSynthesis.cancel();
    const utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = 'id-ID';
    utterance.rate = 0.9;

    const voice = selectVoice();
    if (voice) {
        utterance.voice = voice;
    }

    if (!voice) {
        statusMessage.textContent = 'Voice Bahasa Indonesia tidak ditemukan; browser memakai suara bawaan perangkat.';
    } else if (!femaleVoiceName.test(voice.name)) {
        statusMessage.textContent = 'Voice wanita Bahasa Indonesia tidak ditemukan; memakai voice Bahasa Indonesia yang tersedia.';
    }

    window.speechSynthesis.speak(utterance);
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

function announceCurrent() {
    const number = currentNumber.textContent;
    if (!number || number === '—') {
        return;
    }

    const currentTicket = latestSnapshot.tickets.find((ticket) => ticketNumber(ticket) === number);
    if (!currentTicket) {
        return;
    }

    announce(currentTicket, instruction);
    statusMessage.textContent = `Memanggil ${number}.`;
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
    announceCurrent();
});
recallButton.addEventListener('click', announceCurrent);

loadSnapshot().catch((error) => {
    statusMessage.textContent = error.message || 'Gagal memuat status antrean.';
});
window.setInterval(loadSnapshot, 5000);
