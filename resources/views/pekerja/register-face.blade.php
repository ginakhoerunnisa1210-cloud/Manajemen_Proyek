@extends('layouts.app')

@section('title', 'Daftarkan Wajah - ' . $pekerja->nama)
@section('page-title', 'Pendaftaran Wajah')
@section('back-url', route('pekerja.index'))

@section('content')
<div class="max-w-2xl mx-auto">
    <x-card title="Daftarkan Wajah: {{ $pekerja->nama }}">
        <p class="font-body-sm text-body-sm text-on-surface-variant mb-4">
            Minta {{ $pekerja->nama }} menghadap kamera dengan pencahayaan cukup. Sistem akan mendeteksi wajah,
            membuat descriptor wajah, lalu menyimpannya sehingga dapat dikenali otomatis saat Absensi &rarr; Mulai Scan.
        </p>

        <div id="fd-status" class="mb-4 p-3 rounded-lg bg-surface-container-low font-body-sm text-body-sm flex items-center gap-2">
            <span class="material-symbols-outlined animate-spin text-[18px]">progress_activity</span>
            <span id="fd-status-text">Memuat model face recognition...</span>
        </div>

        <div class="relative w-full aspect-video bg-black rounded-lg overflow-hidden mb-4">
            <video id="fd-video" autoplay muted playsinline class="w-full h-full object-cover"></video>
            <canvas id="fd-overlay" class="absolute top-0 left-0 w-full h-full"></canvas>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('pekerja.index') }}"><x-button variant="secondary">Batal</x-button></a>
            <button id="fd-capture-btn" disabled
                    class="bg-primary text-on-primary px-6 py-2.5 rounded-lg font-body-lg flex items-center justify-center gap-2 hover:bg-[#222222] transition-colors active:scale-95 duration-150 disabled:opacity-40 disabled:cursor-not-allowed">
                <span class="material-symbols-outlined">face</span>
                Ambil &amp; Simpan Wajah
            </button>
        </div>
    </x-card>
</div>

<script src="{{ asset('vendor/face-api/face-api.min.js') }}"></script>
<script>
(function () {
    const MODEL_URL = "{{ asset('models') }}";
    const video = document.getElementById('fd-video');
    const overlay = document.getElementById('fd-overlay');
    const statusEl = document.getElementById('fd-status');
    const statusText = document.getElementById('fd-status-text');
    const captureBtn = document.getElementById('fd-capture-btn');

    let currentDetection = null;
    let detecting = false;

    function setStatus(text, type) {
        statusText.textContent = text;
        statusEl.classList.remove('bg-surface-container-low', 'bg-green-50', 'bg-red-50', 'bg-amber-50');
        statusEl.classList.add(
            type === 'success' ? 'bg-green-50' :
            type === 'error' ? 'bg-red-50' :
            type === 'warn' ? 'bg-amber-50' : 'bg-surface-container-low'
        );
    }

    async function init() {
        try {
            await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
            await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
            await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
        } catch (e) {
            setStatus('Gagal memuat model face recognition. Periksa koneksi lalu muat ulang halaman.', 'error');
            console.error(e);
            return;
        }

        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: { width: 640, height: 480 }, audio: false });
            video.srcObject = stream;
        } catch (e) {
            setStatus('Tidak bisa mengakses kamera. Izinkan akses kamera pada browser lalu muat ulang halaman.', 'error');
            console.error(e);
            return;
        }

        video.addEventListener('play', () => {
            overlay.width = video.clientWidth;
            overlay.height = video.clientHeight;
            setStatus('Mencari wajah...', null);
            detectLoop();
        });
    }

    async function detectLoop() {
        if (detecting) return;
        detecting = true;

        const options = new faceapi.TinyFaceDetectorOptions();
        const ctx = overlay.getContext('2d');

        const loop = async () => {
            if (video.paused || video.ended) { requestAnimationFrame(loop); return; }

            const result = await faceapi
                .detectSingleFace(video, options)
                .withFaceLandmarks()
                .withFaceDescriptor();

            ctx.clearRect(0, 0, overlay.width, overlay.height);

            if (result) {
                currentDetection = result;
                const dims = faceapi.matchDimensions(overlay, video, true);
                const resized = faceapi.resizeResults(result, dims);
                faceapi.draw.drawDetections(overlay, resized);
                setStatus('Wajah terdeteksi. Silakan klik "Ambil & Simpan Wajah".', 'success');
                captureBtn.disabled = false;
            } else {
                currentDetection = null;
                captureBtn.disabled = true;
                setStatus('Mencari wajah... posisikan wajah di tengah kamera.', 'warn');
            }

            requestAnimationFrame(loop);
        };
        loop();
    }

    captureBtn.addEventListener('click', async () => {
        if (!currentDetection) return;
        captureBtn.disabled = true;
        setStatus('Menyimpan data wajah...', null);

        const descriptor = Array.from(currentDetection.descriptor);

        try {
            const res = await fetch("{{ route('pekerja.storeFaceDescriptor', $pekerja) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ descriptor }),
            });
            const data = await res.json();

            if (res.ok && data.success) {
                setStatus(data.message, 'success');
                setTimeout(() => { window.location.href = "{{ route('pekerja.index') }}"; }, 1200);
            } else {
                setStatus(data.message || 'Gagal menyimpan data wajah.', 'error');
                captureBtn.disabled = false;
            }
        } catch (e) {
            setStatus('Gagal menghubungi server. Coba lagi.', 'error');
            captureBtn.disabled = false;
            console.error(e);
        }
    });

    init();
})();
</script>
@endsection
