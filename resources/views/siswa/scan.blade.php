@extends('layouts.app', ['title' => 'Scan QR Presensi'])

@section('content')
<section class="scanner-panel">
    <div class="mb-5">
        <h2 class="role-panel-title">Scan QR Presensi</h2>
        <p class="role-panel-subtitle">Arahkan kamera HP ke QR Code yang ditampilkan guru. Jika kamera tidak membaca QR, gunakan token manual.</p>
    </div>

    <div class="overflow-hidden rounded-2xl bg-slate-950">
        <video id="preview" class="video max-w-none rounded-none" autoplay muted playsinline></video>
    </div>

    <canvas id="qr-canvas" class="hidden"></canvas>

    <div class="mt-4 rounded-xl border border-blue-100 bg-blue-50 px-4 py-3">
        <p id="camera-status" class="text-sm font-semibold leading-relaxed text-blue-800">Menyiapkan kamera...</p>
    </div>

    <div id="location-popup" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 px-4 backdrop-blur-sm">
        <div id="location-popup-panel" class="w-full max-w-sm rounded-3xl bg-white p-6 text-center shadow-2xl shadow-slate-950/30">
            <h3 class="text-xl font-bold text-slate-950">Peringatan</h3>
            <p id="location-status" class="mt-3 text-sm font-semibold leading-relaxed text-slate-600">Memeriksa lokasi presensi...</p>
            <button id="location-popup-close" class="btn mt-5 w-full" type="button">Mengerti</button>
        </div>
    </div>

    <button id="start-camera" class="btn light mt-4 w-full sm:w-auto" type="button">Aktifkan Kamera</button>

    <div class="mt-6 border-t border-slate-200 pt-5">
        <h3 class="text-base font-bold text-slate-950">Token Manual</h3>
        <p class="mt-1 text-sm leading-relaxed text-slate-500">Gunakan token dari guru jika kamera/scanner tidak tersedia.</p>

        <form id="scan-form" method="post" action="{{ route('siswa.scan.manual') }}" class="hidden">
            @csrf
            <input id="scan-token" name="token">
            <input class="location-latitude" name="latitude">
            <input class="location-longitude" name="longitude">
            <input class="location-accuracy" name="location_accuracy">
        </form>

        <form id="manual-form" method="post" action="{{ route('siswa.scan.manual') }}" class="mt-4 flex flex-col gap-3 sm:flex-row">
            @csrf
            <input class="location-latitude" name="latitude" type="hidden">
            <input class="location-longitude" name="longitude" type="hidden">
            <input class="location-accuracy" name="location_accuracy" type="hidden">
            <input class="input min-h-12 flex-1" name="token" placeholder="Token sesi presensi">
            <button id="manual-submit" class="btn min-h-12 sm:w-auto" type="submit">Presensi</button>
        </form>
    </div>
</section>

<script src="{{ asset('vendor/jsQR.js') }}"></script>
<script>
const video = document.getElementById('preview');
const canvas = document.getElementById('qr-canvas');
const canvasContext = canvas.getContext('2d', { willReadFrequently: true });
const statusText = document.getElementById('camera-status');
const startButton = document.getElementById('start-camera');
const scanForm = document.getElementById('scan-form');
const scanTokenInput = document.getElementById('scan-token');
const manualForm = document.getElementById('manual-form');
const manualSubmit = document.getElementById('manual-submit');
const locationPopup = document.getElementById('location-popup');
const locationPopupClose = document.getElementById('location-popup-close');
const locationStatus = document.getElementById('location-status');
const schoolLocation = {
    latitude: Number(@json((float) config('presensi.school_latitude'))),
    longitude: Number(@json((float) config('presensi.school_longitude'))),
    radius: Number(@json((int) config('presensi.allowed_radius_meters', 15))),
};
const initialScanError = @json($errors->first());
let detector = null;
let scanning = false;
let lastStatusAt = 0;
let lastLocationPopupAt = 0;
let lastScanHintAt = 0;
let currentLocation = null;
let locationAllowed = false;

function setStatus(message) {
    statusText.textContent = message;
}

function showLocationPopup(message, type = 'warning') {
    locationStatus.textContent = message;
    locationStatus.className = 'mt-3 text-sm font-semibold leading-relaxed ' + (type === 'danger' ? 'text-red-700' : 'text-slate-600');
    locationPopup.classList.remove('hidden');
    locationPopup.classList.add('flex');
}

function setLocationStatus(message, type = 'warning') {
    locationStatus.textContent = message;
    locationStatus.className = 'mt-3 text-sm font-semibold leading-relaxed ' + (type === 'danger' ? 'text-red-700' : 'text-slate-600');
}

function closeLocationPopup() {
    locationPopup.classList.add('hidden');
    locationPopup.classList.remove('flex');
}

function distanceInMeters(fromLatitude, fromLongitude, toLatitude, toLongitude) {
    const earthRadius = 6371000;
    const latFrom = fromLatitude * Math.PI / 180;
    const latTo = toLatitude * Math.PI / 180;
    const latDelta = (toLatitude - fromLatitude) * Math.PI / 180;
    const lonDelta = (toLongitude - fromLongitude) * Math.PI / 180;
    const angle = Math.sin(latDelta / 2) ** 2
        + Math.cos(latFrom) * Math.cos(latTo) * Math.sin(lonDelta / 2) ** 2;

    return earthRadius * 2 * Math.atan2(Math.sqrt(angle), Math.sqrt(1 - angle));
}

function syncLocationInputs(position) {
    document.querySelectorAll('.location-latitude').forEach((input) => input.value = position.latitude);
    document.querySelectorAll('.location-longitude').forEach((input) => input.value = position.longitude);
    document.querySelectorAll('.location-accuracy').forEach((input) => input.value = position.accuracy ?? '');
}

function setSubmitAvailability(isAllowed) {
    locationAllowed = isAllowed;
}

function requestLocation() {
    if (!navigator.geolocation) {
        setSubmitAvailability(false);
        setLocationStatus('Browser ini tidak mendukung akses lokasi. Gunakan Chrome atau Edge terbaru.', 'danger');
        return;
    }

    setLocationStatus('Meminta izin lokasi. Pilih Allow/Izinkan agar sistem dapat memastikan Anda berada di lingkup sekolah.', 'warning');
    navigator.geolocation.getCurrentPosition((position) => {
        currentLocation = {
            latitude: position.coords.latitude,
            longitude: position.coords.longitude,
            accuracy: position.coords.accuracy,
        };
        syncLocationInputs(currentLocation);

        const distance = distanceInMeters(
            currentLocation.latitude,
            currentLocation.longitude,
            schoolLocation.latitude,
            schoolLocation.longitude,
        );

        if (distance <= schoolLocation.radius) {
            setSubmitAvailability(true);
            setLocationStatus('Anda sedang di lingkup sekolah. Presensi dapat dilakukan.', 'success');
            return;
        }

        setSubmitAvailability(false);
        setLocationStatus('Anda sedang di luar lingkup sekolah.', 'danger');
    }, (error) => {
        setSubmitAvailability(false);
        if (error.code === error.PERMISSION_DENIED) {
            setLocationStatus('Izin lokasi ditolak. Aktifkan izin lokasi browser agar bisa melakukan presensi.', 'danger');
            return;
        }

        setLocationStatus('Lokasi belum terdeteksi. Aktifkan GPS/lokasi perangkat lalu refresh halaman ini.', 'danger');
    }, {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 0,
    });
}

function blockIfLocationInvalid() {
    if (!currentLocation) {
        showLocationPopup('Lokasi belum terdeteksi. Aktifkan GPS/lokasi browser, izinkan akses lokasi, lalu coba presensi lagi.', 'danger');
        return true;
    }

    if (!locationAllowed) {
        if (Date.now() - lastLocationPopupAt > 2500) {
            showLocationPopup('Anda sedang di luar lingkup sekolah.', 'danger');
            lastLocationPopupAt = Date.now();
        }
        return true;
    }

    return false;
}

function tokenFromQrValue(value) {
    if (!value.startsWith('http')) {
        return value;
    }

    try {
        const url = new URL(value);
        return decodeURIComponent(url.pathname.split('/').filter(Boolean).pop() || '');
    } catch (error) {
        return value;
    }
}

function explainCameraError(error) {
    if (error.name === 'NotAllowedError') {
        return 'Izin kamera ditolak. Klik ikon kamera/gembok di address bar, lalu Allow/Izinkan.';
    }

    if (error.name === 'NotFoundError') {
        return 'Kamera tidak ditemukan di perangkat ini.';
    }

    if (error.name === 'NotReadableError') {
        return 'Kamera sedang dipakai aplikasi lain. Tutup aplikasi kamera/meeting lalu coba lagi.';
    }

    if (location.protocol !== 'https:' && !['localhost', '127.0.0.1'].includes(location.hostname)) {
        return 'Browser memblokir kamera karena halaman bukan HTTPS. Buka dari localhost/127.0.0.1 atau gunakan HTTPS.';
    }

    return 'Kamera belum bisa dibuka: ' + error.message;
}

async function openCamera() {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        setStatus('Browser ini tidak mendukung akses kamera. Gunakan Chrome atau Edge terbaru.');
        return;
    }

    if ('BarcodeDetector' in window) {
        detector = new BarcodeDetector({ formats: ['qr_code'] });
    }

    try {
        let stream;

        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: { ideal: 'environment' },
                    width: { ideal: 1280 },
                    height: { ideal: 720 },
                },
                audio: false,
            });
        } catch (error) {
            stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
        }

        video.srcObject = stream;
        await video.play();
        startButton.style.display = 'none';
        setStatus('Arahkan kamera ke QR Code presensi. Pastikan QR masuk penuh ke area kamera.');

        if (!scanning) {
            scanning = true;
            scanLoop();
        }
    } catch (error) {
        setStatus(explainCameraError(error));
    }
}

async function scanLoop() {
    if (!video.srcObject || video.readyState < 2) {
        requestAnimationFrame(scanLoop);
        return;
    }

    try {
        let value = null;

        if (detector) {
            const codes = await detector.detect(video);
            if (codes.length) {
                value = codes[0].rawValue.trim();
            }
        }

        if (!value && typeof jsQR === 'function' && video.videoWidth && video.videoHeight) {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvasContext.drawImage(video, 0, 0, canvas.width, canvas.height);

            const imageData = canvasContext.getImageData(0, 0, canvas.width, canvas.height);
            const code = jsQR(imageData.data, imageData.width, imageData.height, {
                inversionAttempts: 'attemptBoth',
            });

            if (code) {
                value = code.data.trim();
            }
        }

        if (value) {
            if (blockIfLocationInvalid()) {
                setStatus('QR terbaca, tetapi presensi belum dapat diproses karena lokasi tidak valid.');
                requestAnimationFrame(scanLoop);
                return;
            }

            setStatus('QR terbaca. Memproses presensi...');
            scanTokenInput.value = tokenFromQrValue(value);
            syncLocationInputs(currentLocation);
            scanForm.submit();
            return;
        }

        if (Date.now() - lastScanHintAt > 3500) {
            setStatus('QR belum terbaca. Jauhkan sedikit kamera, pastikan QR tidak kepotong, dan cahaya cukup.');
            lastScanHintAt = Date.now();
        }
    } catch (error) {
        if (Date.now() - lastStatusAt > 2000) {
            setStatus('Scanner berjalan. Dekatkan QR, luruskan posisi, dan pastikan tidak terlalu gelap.');
            lastStatusAt = Date.now();
        }
    }

    requestAnimationFrame(scanLoop);
}

startButton.addEventListener('click', openCamera);
locationPopupClose.addEventListener('click', closeLocationPopup);
locationPopup.addEventListener('click', (event) => {
    if (event.target === locationPopup) {
        closeLocationPopup();
    }
});
manualForm.addEventListener('submit', (event) => {
    if (blockIfLocationInvalid()) {
        event.preventDefault();
    }
});
requestLocation();
openCamera();

if (initialScanError) {
    requestAnimationFrame(() => showLocationPopup(initialScanError, 'danger'));
}
</script>
@endsection
