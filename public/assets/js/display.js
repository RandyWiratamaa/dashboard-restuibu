/* Ganti path media di sini saat file sudah tersedia pada folder public/assets. */
const DISPLAY_MEDIA = {
    photos: [
        'images/foto2.jpg',
        'images/foto3.png',
        'images/info-bpjs01.jpg',
    ],
    video: 'videos/videoedukasi.mp4',
    photoPlaceholder: 'images/promo-placeholder.svg',
    slideInterval: 6000,
};

const mediaUrl = (path) => new URL(path, window.DISPLAY_ASSET_BASE || document.baseURI).toString();

// Tambahkan, ubah, atau hapus item di daftar ini untuk memperbarui running text.
const RUNNING_TEXT_ITEMS = [
    { icon: 'instagram', label: 'Instagram', text: '@rsiarestuibu', href: 'https://www.instagram.com/rsiarestuibu/' },
    { icon: 'website', label: 'Website', text: 'official.rsiarestuibu.my.id', href: 'https://official.rsiarestuibu.my.id' },
    { icon: 'medical', label: 'IGD 24 JAM', text: 'Layanan gawat darurat siap membantu', href: 'tel:0751123456' },
    { icon: 'phone', label: 'Ambulans 24 Jam', text: '(0751) 123456', href: 'tel:0751123456' },
    { icon: 'clock', label: 'Jam Besuk', text: '11.00–13.00 WIB' },
    { icon: 'registration', label: 'Pendaftaran Rawat Jalan', text: 'Informasi pendaftaran tersedia di Customer Service' },
    { icon: 'bpjs', label: 'Layanan BPJS Kesehatan', text: 'Silakan hubungi Customer Service untuk informasi' },
];

const TICKER_ICONS = {
    instagram: '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
    website: '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>',
    medical: '<path d="M9 3H5a2 2 0 0 0-2 2v4m12-6h4a2 2 0 0 1 2 2v4M3 15v4a2 2 0 0 0 2 2h4m6 0h4a2 2 0 0 0 2-2v-4M12 7v10m-5-5h10"/>',
    phone: '<path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 11.2 19a19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 3a2 2 0 0 1-.6 1.7L7.1 10.3a16 16 0 0 0 6 6l1.9-1.9a2 2 0 0 1 1.7-.6l3 .5a2 2 0 0 1 1.7 2.6z"/>',
    clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    registration: '<path d="M8 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8l-5-5h-3M14 2v7h7M7 14h10M7 17h7"/>',
    bpjs: '<path d="M12 3v18M3 12h18"/>',
};

function renderTickerGroup(container, hidden = false) {
    const group = document.createElement('div');
    group.className = 'ticker-group';
    if (hidden) group.setAttribute('aria-hidden', 'true');

    RUNNING_TEXT_ITEMS.forEach((item, index) => {
        const message = document.createElement(item.href ? 'a' : 'span');
        message.className = `ticker-item${item.icon === 'medical' ? ' ticker-emphasis' : ''}`;
        if (item.href) {
            message.href = item.href;
            if (item.href.startsWith('https://')) {
                message.target = '_blank';
                message.rel = 'noopener noreferrer';
            }
            if (hidden) message.tabIndex = -1;
        }

        const icon = document.createElement('svg');
        icon.setAttribute('viewBox', '0 0 24 24');
        icon.setAttribute('aria-hidden', 'true');
        icon.innerHTML = TICKER_ICONS[item.icon] || TICKER_ICONS.website;
        message.append(icon);

        const text = document.createElement('span');
        text.className = 'ticker-message';
        const label = document.createElement('strong');
        label.textContent = item.label;
        const detail = document.createElement('span');
        detail.textContent = item.text;
        text.append(label, detail);
        message.append(text);
        group.append(message);

        if (index < RUNNING_TEXT_ITEMS.length - 1) {
            const separator = document.createElement('span');
            separator.className = 'ticker-separator';
            separator.textContent = '•';
            separator.setAttribute('aria-hidden', 'true');
            group.append(separator);
        }
    });

    container.append(group);
}

const ticker = document.getElementById('news-ticker');
if (ticker && RUNNING_TEXT_ITEMS.length) {
    renderTickerGroup(ticker);
    renderTickerGroup(ticker, true);
}

const slideContainer = document.getElementById('promo-slides');
const indicatorContainer = document.getElementById('slide-indicators');
let currentSlide = 0;
let slideTimer;

function showSlide(index) {
    const slides = slideContainer.querySelectorAll('.promo-slide');
    const indicators = indicatorContainer.querySelectorAll('.slide-indicator');
    slides.forEach((slide, slideIndex) => slide.classList.toggle('active', slideIndex === index));
    indicators.forEach((button, buttonIndex) => {
        button.classList.toggle('active', buttonIndex === index);
        button.setAttribute('aria-pressed', buttonIndex === index ? 'true' : 'false');
    });
    currentSlide = index;
}

DISPLAY_MEDIA.photos.slice(0, 3).forEach((photoPath, index) => {
    const slide = document.createElement('div');
    slide.className = `promo-slide${index === 0 ? ' active' : ''}`;
    slide.setAttribute('role', 'img');
    slide.setAttribute('aria-label', `Foto promosi ${index + 1}`);
    const fallback = `url("${mediaUrl(DISPLAY_MEDIA.photoPlaceholder)}")`;
    const photoUrl = mediaUrl(photoPath);
    slide.style.backgroundImage = `url("${photoUrl}"), ${fallback}`;
    // Use a real image probe so a missing configured photo switches cleanly to the placeholder.
    const probe = new Image();
    probe.onerror = () => { slide.style.backgroundImage = fallback; };
    probe.src = photoUrl;
    slideContainer.appendChild(slide);

    const indicator = document.createElement('button');
    indicator.type = 'button';
    indicator.className = `slide-indicator${index === 0 ? ' active' : ''}`;
    indicator.setAttribute('aria-label', `Tampilkan foto promosi ${index + 1}`);
    indicator.setAttribute('aria-pressed', index === 0 ? 'true' : 'false');
    indicator.addEventListener('click', () => {
        showSlide(index);
        window.clearInterval(slideTimer);
        slideTimer = window.setInterval(() => showSlide((currentSlide + 1) % DISPLAY_MEDIA.photos.length), DISPLAY_MEDIA.slideInterval);
    });
    indicatorContainer.appendChild(indicator);
});

if (DISPLAY_MEDIA.photos.length > 1) {
    slideTimer = window.setInterval(() => showSlide((currentSlide + 1) % Math.min(DISPLAY_MEDIA.photos.length, 3)), DISPLAY_MEDIA.slideInterval);
}

// Keep only a temporary play/pause overlay; a missing video leaves the clean black screen in place.
const videoElement = document.getElementById('education-video');
const videoScreen = document.getElementById('video-screen');
const videoToggle = document.getElementById('video-toggle');
videoElement.src = mediaUrl(DISPLAY_MEDIA.video);
videoElement.muted = false;

let videoToggleTimer;

function updateVideoToggle() {
    const isPaused = videoElement.paused || videoElement.ended;
    videoToggle.classList.toggle('is-paused', isPaused);
    videoToggle.setAttribute('aria-label', isPaused ? 'Putar video' : 'Jeda video');
    videoToggle.title = isPaused ? 'Putar video' : 'Jeda video';
}

function showVideoToggle() {
    window.clearTimeout(videoToggleTimer);
    videoToggle.classList.remove('is-hidden');
    updateVideoToggle();
    videoToggleTimer = window.setTimeout(() => {
        if (document.activeElement === videoToggle) videoToggle.blur();
        videoToggle.classList.add('is-hidden');
    }, 2800);
}

videoToggle.addEventListener('click', () => {
    if (videoElement.paused || videoElement.ended) {
        videoElement.play().catch(() => updateVideoToggle());
    } else {
        videoElement.pause();
    }
    showVideoToggle();
});

['play', 'pause', 'ended', 'error'].forEach((eventName) => {
    videoElement.addEventListener(eventName, () => {
        updateVideoToggle();
        if (eventName === 'error') showVideoToggle();
    });
});

videoScreen.addEventListener('pointermove', showVideoToggle);
videoScreen.addEventListener('pointerdown', showVideoToggle);
videoScreen.addEventListener('pointerleave', () => {
    window.clearTimeout(videoToggleTimer);
    videoToggleTimer = window.setTimeout(() => {
        if (document.activeElement === videoToggle) videoToggle.blur();
        videoToggle.classList.add('is-hidden');
    }, 700);
});
videoToggle.addEventListener('focus', showVideoToggle);
videoToggle.addEventListener('blur', showVideoToggle);

updateVideoToggle();
showVideoToggle();
videoElement.play().catch(() => {
    // Browser blocks autoplay with sound: leave the temporary Play button available for a user click.
    showVideoToggle();
});

const callDisplay = document.querySelector('[data-call-status-url]');
const callDisplayVoicePattern = /female|woman|girl|gadis|perempuan|putri|wanita|zira|aria|jenny|samantha|susan|hazel|sonia|ava/i;
const speechButton = document.getElementById('enable-queue-speech');
const pendingSpeechCalls = new Map();
let queueSpeechEnabled = false;

function enableQueueSpeech() {
    if (!('speechSynthesis' in window) || !('SpeechSynthesisUtterance' in window)) {
        if (speechButton) {
            speechButton.textContent = 'Browser TV tidak mendukung suara';
            speechButton.disabled = true;
        }
        return;
    }

    queueSpeechEnabled = true;
    window.speechSynthesis.getVoices();
    if (speechButton) speechButton.hidden = true;
    pendingSpeechCalls.forEach(({ key, text, eventId }) => speakDisplayCall(key, text, eventId));
    pendingSpeechCalls.clear();
}

function speakDisplayCall(key, text, eventId) {
    if (!queueSpeechEnabled) return;
    const utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = 'id-ID';
    utterance.rate = 0.9;

    const voices = window.speechSynthesis.getVoices();
    const indonesianVoices = voices.filter((voice) => voice.lang.toLowerCase().startsWith('id'));
    const voice = indonesianVoices.find((candidate) => callDisplayVoicePattern.test(candidate.name))
        || indonesianVoices[0];
    if (voice) {
        utterance.voice = voice;
    }

    localStorage.setItem(key, eventId);
    window.speechSynthesis.speak(utterance);
}

if (speechButton) {
    speechButton.addEventListener('click', enableQueueSpeech);
    // A click on the existing video control also counts as the TV remote's user gesture.
    videoToggle.addEventListener('click', enableQueueSpeech);
}

function renderDisplayCall(code, call, ticketDate) {
    const numberElement = document.getElementById(`called-number-${code}`);
    const patientElement = document.getElementById(`called-patient-${code}`);
    const clinicElement = document.getElementById(`called-clinic-${code}`);
    const statusElement = document.getElementById(`call-status-${code}`);

    if (!call) {
        numberElement.textContent = '—';
        patientElement.textContent = '';
        clinicElement.textContent = '';
        statusElement.textContent = 'Belum ada panggilan';
        return;
    }

    numberElement.textContent = call.number;
    patientElement.textContent = call.patient_name || '';
    clinicElement.textContent = call.clinic_name || '';
    statusElement.textContent = code === 'P'
        ? `Silakan menuju ${call.clinic_name}`
        : 'Silakan menuju loket administrasi';

    const announcedKey = `display-call-announced:${ticketDate}:${code}`;
    if (localStorage.getItem(announcedKey) === call.event_id) {
        return;
    }

    if (Date.now() / 1000 - call.published_at <= 60) {
        const text = call.patient_name && call.clinic_name
            ? `Pasien dengan nama ${call.patient_name} dengan nomor antrian ${call.number} silahkan menuju ke ${call.clinic_name}`
            : `Nomor antrean ${call.number.replace('-', ' ')}. Silakan menuju loket administrasi.`;
        if (queueSpeechEnabled) {
            speakDisplayCall(announcedKey, text, call.event_id);
        } else {
            pendingSpeechCalls.set(announcedKey, { key: announcedKey, text, eventId: call.event_id });
        }
    }
}

async function loadDisplayCalls() {
    try {
        const response = await fetch(callDisplay.dataset.callStatusUrl, {
            headers: { Accept: 'application/json' },
        });
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal memuat panggilan antrean.');
        }

        renderDisplayCall('P', result.calls.P, result.ticket_date);
        renderDisplayCall('A', result.calls.A, result.ticket_date);
    } catch (error) {
        document.getElementById('call-status-P').textContent = 'Status panggilan tidak tersedia';
        document.getElementById('call-status-A').textContent = 'Status panggilan tidak tersedia';
        console.error(error);
    }
}

if (callDisplay) {
    loadDisplayCalls();
    window.setInterval(loadDisplayCalls, 2000);
}
