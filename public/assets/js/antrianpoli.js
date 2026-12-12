const clock = document.getElementById('poli-clock');
const date = document.getElementById('poli-date');
const jakartaFormatter = (options) => new Intl.DateTimeFormat('id-ID', {
    timeZone: 'Asia/Jakarta',
    ...options,
});

function updateDateTime() {
    const now = new Date();
    clock.textContent = `${jakartaFormatter({ hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }).format(now)} WIB`;
    date.textContent = jakartaFormatter({ weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(now);
}

updateDateTime();
window.setInterval(updateDateTime, 1000);

const registrationModal = document.getElementById('registration-modal');
const registrationForm = registrationModal.querySelector('form');
const serviceCodeInput = document.getElementById('registration-service-code');
const serviceName = document.getElementById('registration-service-name');
const clinicSelect = document.getElementById('kd-poli');
const doctorSelect = document.getElementById('kd-dokter');
const doctorOptions = Array.from(doctorSelect.options).filter((option) => option.dataset.poli);
const medicalRecordInput = document.getElementById('no-rkm-medis');
const medicalRecordCheck = document.getElementById('check-medical-record');
const recordCheckStatus = document.getElementById('record-check-status');
const touchNumpad = document.querySelector('.touch-numpad');

touchNumpad.addEventListener('click', (event) => {
    const button = event.target.closest('button');
    if (!button) {
        return;
    }

    const value = medicalRecordInput.value;
    const start = medicalRecordInput.selectionStart ?? value.length;
    const end = medicalRecordInput.selectionEnd ?? value.length;
    let updatedValue = value;
    let cursor = start;

    if (button.dataset.numpadDigit !== undefined && value.length < medicalRecordInput.maxLength) {
        updatedValue = `${value.slice(0, start)}${button.dataset.numpadDigit}${value.slice(end)}`;
        cursor = start + 1;
    } else if (button.dataset.numpadAction === 'clear') {
        updatedValue = '';
        cursor = 0;
    } else if (button.dataset.numpadAction === 'backspace') {
        if (start !== end) {
            updatedValue = `${value.slice(0, start)}${value.slice(end)}`;
        } else if (start > 0) {
            updatedValue = `${value.slice(0, start - 1)}${value.slice(end)}`;
            cursor = start - 1;
        }
    } else {
        return;
    }

    medicalRecordInput.value = updatedValue;
    medicalRecordInput.focus();
    medicalRecordInput.setSelectionRange(cursor, cursor);
    medicalRecordInput.dispatchEvent(new Event('input', { bubbles: true }));
});

medicalRecordInput.addEventListener('input', () => {
    recordCheckStatus.textContent = '';
    recordCheckStatus.className = 'record-check-status';
});

medicalRecordCheck.addEventListener('click', async () => {
    const number = medicalRecordInput.value.trim();
    if (!number) {
        recordCheckStatus.textContent = 'Masukkan nomor rekam medis terlebih dahulu.';
        recordCheckStatus.className = 'record-check-status is-error';
        medicalRecordInput.focus();
        return;
    }

    medicalRecordCheck.disabled = true;
    medicalRecordCheck.textContent = 'Memeriksa…';

    try {
        const response = await fetch(medicalRecordCheck.dataset.checkUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': registrationForm.querySelector('input[name="_token"]').value,
            },
            body: JSON.stringify({ no_rkm_medis: number }),
        });
        const result = await response.json();

        if (!response.ok) {
            throw new Error(response.status === 429
                ? 'Terlalu banyak pemeriksaan. Silakan coba kembali sebentar lagi.'
                : result.message || 'Pemeriksaan nomor rekam medis gagal.');
        }

        recordCheckStatus.textContent = result.exists
            ? 'Nomor rekam medis ditemukan dan siap didaftarkan.'
            : 'Nomor rekam medis tidak ditemukan. Periksa kembali nomor yang dimasukkan.';
        recordCheckStatus.className = `record-check-status ${result.exists ? 'is-success' : 'is-error'}`;
    } catch (error) {
        recordCheckStatus.textContent = error.message || 'Pemeriksaan nomor rekam medis gagal.';
        recordCheckStatus.className = 'record-check-status is-error';
    } finally {
        medicalRecordCheck.disabled = false;
        medicalRecordCheck.textContent = 'Cek No. RM';
    }
});

const jknModal = document.getElementById('jkn-checkin-modal');
const jknForm = document.getElementById('jkn-checkin-form');
const jknCardNumber = document.getElementById('jkn-card-number');
const jknStatus = document.getElementById('jkn-checkin-status');
const jknSubmit = document.getElementById('jkn-checkin-submit');

function setJknStatus(message, state = '') {
    jknStatus.textContent = message;
    jknStatus.className = `record-check-status${state ? ` is-${state}` : ''}`;
}

document.querySelector('[data-open-jkn-checkin]').addEventListener('click', () => {
    setJknStatus('');
    jknModal.showModal();
    jknCardNumber.focus();
});

document.querySelector('[data-close-jkn-checkin]').addEventListener('click', () => jknModal.close());

jknModal.addEventListener('click', (event) => {
    if (event.target === jknModal) {
        jknModal.close();
    }
});

jknCardNumber.addEventListener('input', () => {
    jknCardNumber.value = jknCardNumber.value.replace(/\D/g, '').slice(0, 13);
    setJknStatus('');
});

jknModal.querySelector('.jkn-numpad').addEventListener('click', (event) => {
    const button = event.target.closest('button');
    if (!button) {
        return;
    }

    const value = jknCardNumber.value;
    const start = jknCardNumber.selectionStart ?? value.length;
    const end = jknCardNumber.selectionEnd ?? value.length;
    let updatedValue = value;
    let cursor = start;

    if (button.dataset.jknDigit !== undefined && value.length < 13) {
        updatedValue = `${value.slice(0, start)}${button.dataset.jknDigit}${value.slice(end)}`;
        cursor = start + 1;
    } else if (button.dataset.jknAction === 'clear') {
        updatedValue = '';
        cursor = 0;
    } else if (button.dataset.jknAction === 'backspace') {
        if (start !== end) {
            updatedValue = `${value.slice(0, start)}${value.slice(end)}`;
        } else if (start > 0) {
            updatedValue = `${value.slice(0, start - 1)}${value.slice(end)}`;
            cursor = start - 1;
        }
    } else {
        return;
    }

    jknCardNumber.value = updatedValue;
    jknCardNumber.focus();
    jknCardNumber.setSelectionRange(cursor, cursor);
    jknCardNumber.dispatchEvent(new Event('input', { bubbles: true }));
});

jknForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!jknCardNumber.reportValidity()) {
        return;
    }

    jknSubmit.disabled = true;
    jknSubmit.textContent = 'Memeriksa...';
    setJknStatus('Memeriksa jadwal kunjungan...');

    try {
        const response = await fetch(jknForm.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': jknForm.querySelector('input[name="_token"]').value,
            },
            body: JSON.stringify({ nomorkartu: jknCardNumber.value }),
        });
        const result = await response.json();

        if (!response.ok) {
            throw new Error(response.status === 429
                ? 'Terlalu banyak percobaan. Silakan coba kembali sebentar lagi.'
                : result.errors?.nomorkartu?.[0] || result.message || 'Pemeriksaan Check-in JKN gagal.');
        }

        if (result.exists && result.redirect_url) {
            window.location.assign(result.redirect_url);
            return;
        }

        setJknStatus(result.message, 'error');
    } catch (error) {
        setJknStatus(error.message || 'Pemeriksaan Check-in JKN gagal.', 'error');
    } finally {
        jknSubmit.disabled = false;
        jknSubmit.textContent = 'Periksa & Check-in';
    }
});

function filterDoctors() {
    const clinicCode = clinicSelect.value;
    let hasDoctor = false;

    doctorOptions.forEach((option) => {
        const available = option.dataset.poli === clinicCode;
        option.hidden = !available;
        option.disabled = !available;
        hasDoctor = hasDoctor || available;
    });

    if (!doctorSelect.selectedOptions[0] || doctorSelect.selectedOptions[0].disabled) {
        doctorSelect.value = '';
    }

    doctorSelect.options[0].textContent = hasDoctor ? 'Pilih dokter' : 'Tidak ada jadwal dokter hari ini';
    doctorSelect.disabled = !hasDoctor;
}

document.querySelectorAll('[data-open-registration]').forEach((button) => {
    button.addEventListener('click', () => {
        serviceCodeInput.value = button.dataset.serviceCode;
        serviceName.textContent = button.dataset.serviceName;
        registrationModal.showModal();
        document.getElementById('no-rkm-medis').focus();
    });
});

document.querySelectorAll('[data-close-registration]').forEach((button) => {
    button.addEventListener('click', () => registrationModal.close());
});

clinicSelect.addEventListener('change', filterDoctors);
filterDoctors();

if (registrationModal.dataset.reopen === 'true') {
    const selectedService = Array.from(document.querySelectorAll('[data-open-registration]'))
        .find((button) => button.dataset.serviceCode === serviceCodeInput.value);
    if (selectedService) {
        serviceName.textContent = selectedService.dataset.serviceName;
        registrationModal.showModal();
    }
}
