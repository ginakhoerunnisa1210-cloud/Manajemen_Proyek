@extends('layouts.app')

@section('title', 'Mulai Scan - Absensi Wajah')
@section('page-title', 'Absensi Wajah')
@section('back-url', route('absensi.index'))

@section('content')
<div class="max-w-3xl mx-auto space-y-4">

    {{-- ── Pilih Proyek (tanpa reload page) ──────────────────── --}}
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5">
        <p class="font-label-caps text-[11px] text-on-surface-variant uppercase mb-2">Pilih Proyek</p>
        <div class="flex flex-wrap gap-2">
            @foreach($proyeks as $p)
            <button type="button"
               onclick="pilihProyek({{ $p->id }}, {{ Js::from($p->nama) }})"
               id="btn-proyek-{{ $p->id }}"
               class="px-4 py-2 rounded-full text-sm font-medium border transition-colors border-outline-variant text-on-surface-variant hover:bg-surface-container-low">
                {{ $p->nama }}
            </button>
            @endforeach
            @if($proyeks->isEmpty())
            <p class="text-sm text-on-surface-variant">Tidak ada proyek yang tersedia.</p>
            @endif
        </div>
        <p id="label-proyek-aktif" class="text-xs text-primary font-semibold mt-2 hidden">
            Proyek aktif: <span id="nama-proyek-aktif"></span>
        </p>
    </div>

    {{-- Hint belum pilih proyek --}}
    <div id="hint-pilih-proyek" class="bg-amber-50 border border-amber-200 rounded-xl p-6 text-center">
        <span class="material-symbols-outlined text-amber-500 text-[40px] block mb-2">info</span>
        <p class="font-bold text-amber-800">Pilih proyek di atas untuk memulai scan wajah.</p>
        <p class="text-sm text-amber-700 mt-1">Absensi hanya bisa dilakukan untuk proyek yang sudah dipilih.</p>
    </div>

    {{-- Area scan (muncul setelah proyek dipilih) --}}
    <div id="scan-area" class="hidden space-y-4">

        {{-- Status banner --}}
        <div id="scan-status" class="p-4 rounded-lg bg-surface-container-low flex items-center gap-3">
            <span id="scan-status-icon" class="material-symbols-outlined animate-spin text-[22px]">progress_activity</span>
            <div>
                <p id="scan-status-title" class="font-body-lg font-semibold">Memuat model face recognition...</p>
                <p id="scan-status-desc" class="font-body-sm text-body-sm text-on-surface-variant">Mohon tunggu sebentar.</p>
            </div>
        </div>

        {{-- Kamera --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
            <div class="relative w-full aspect-video bg-black">
                <video id="scan-video" autoplay muted playsinline
                       class="w-full h-full object-cover" style="transform: scaleX(-1)"></video>
                <canvas id="scan-overlay" class="absolute top-0 left-0 w-full h-full"></canvas>
                {{-- Canvas tersembunyi untuk ambil foto snapshot --}}
                <canvas id="snap-canvas" class="hidden" width="320" height="240"></canvas>

                {{-- Overlay "Berhasil" setelah scan sukses --}}
                <div id="scan-done-overlay" class="hidden absolute inset-0 bg-black/75 flex flex-col items-center justify-center gap-4">
                    <div class="w-20 h-20 rounded-full bg-green-500 flex items-center justify-center shadow-lg">
                        <span class="material-symbols-outlined text-white text-[48px]">check_circle</span>
                    </div>
                    <p id="scan-done-name" class="text-white text-xl font-bold text-center px-4"></p>
                    <p id="scan-done-info" class="text-white/80 text-sm text-center px-4"></p>
                    <button onclick="resetScan()" class="mt-2 px-8 py-3 bg-white text-black rounded-lg font-bold hover:bg-gray-100 transition-colors">
                        Scan Pekerja Berikutnya
                    </button>
                </div>
            </div>

            <div class="p-4 flex justify-between items-center border-t border-outline-variant">
                <a href="{{ route('pekerja.index') }}" class="font-body-sm text-body-sm text-primary hover:underline flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">group</span> Kelola Data Pekerja & Wajah
                </a>
                <a id="btn-selesai" href="{{ route('absensi.index') }}">
                    <x-button variant="secondary">Selesai / Kembali</x-button>
                </a>
            </div>
        </div>

        {{-- Log scan --}}
        <div id="scan-log" class="space-y-2"></div>

    </div>

    <script src="{{ asset('vendor/face-api/face-api.min.js') }}"></script>
    <script>
    (function () {
        const MODEL_URL    = "{{ asset('models') }}";
        const DESCRIPTORS_URL = "{{ route('absensi.scan.known-descriptors') }}";
        const CATAT_URL    = "{{ route('absensi.scan.catat') }}";
        const ABSENSI_URL  = "{{ route('absensi.index') }}";
        const CSRF         = document.querySelector('meta[name="csrf-token"]').content;

        const video        = document.getElementById('scan-video');
        const overlay      = document.getElementById('scan-overlay');
        const snapCanvas   = document.getElementById('snap-canvas');
        const statusBox    = document.getElementById('scan-status');
        const statusIcon   = document.getElementById('scan-status-icon');
        const statusTitle  = document.getElementById('scan-status-title');
        const statusDesc   = document.getElementById('scan-status-desc');
        const logBox       = document.getElementById('scan-log');
        const doneOverlay  = document.getElementById('scan-done-overlay');
        const doneName     = document.getElementById('scan-done-name');
        const doneInfo     = document.getElementById('scan-done-info');
        const scanArea     = document.getElementById('scan-area');
        const hintEl       = document.getElementById('hint-pilih-proyek');
        const labelProyek  = document.getElementById('label-proyek-aktif');
        const namaProyek   = document.getElementById('nama-proyek-aktif');
        const btnSelesai   = document.getElementById('btn-selesai');

        const MATCH_THRESHOLD = 0.5;

        const RECOGNIZED_TODAY = new Set();

        let faceMatcher  = null;
        let busy         = false;
        let loopRunning  = false;
        let knownWorkers = [];
        let modelsLoaded = false;
        let currentProyekId = null;
        let cameraStarted    = false;

        // ── Pilih proyek (dipanggil dari tombol proyek) ─────────
        window.pilihProyek = async function(proyekId, proyekNama) {
            if (currentProyekId === proyekId) return;

            // Update tombol aktif
            document.querySelectorAll('[id^="btn-proyek-"]').forEach(btn => {
                btn.classList.remove('bg-primary', 'text-white', 'border-primary');
                btn.classList.add('border-outline-variant', 'text-on-surface-variant');
            });
            const activeBtn = document.getElementById('btn-proyek-' + proyekId);
            if (activeBtn) {
                activeBtn.classList.add('bg-primary', 'text-white', 'border-primary');
                activeBtn.classList.remove('border-outline-variant', 'text-on-surface-variant');
            }

            // Tampilkan label proyek aktif
            namaProyek.textContent = proyekNama;
            labelProyek.classList.remove('hidden');

            // Update link tombol selesai
            btnSelesai.href = ABSENSI_URL + '?proyek_id=' + proyekId;

            // Tampilkan area scan, sembunyikan hint
            hintEl.classList.add('hidden');
            scanArea.classList.remove('hidden');

            // Reset state scan
            currentProyekId = proyekId;
            RECOGNIZED_TODAY.clear();
            faceMatcher = null;
            loopRunning = false;
            busy = false;
            logBox.innerHTML = '';
            doneOverlay.classList.add('hidden');

            setStatus('Memuat data wajah pekerja...', 'Proyek: ' + proyekNama, null);
            statusIcon.classList.add('animate-spin');

            // Load models sekali saja
            if (!modelsLoaded) {
                setStatus('Memuat model face recognition...', 'Mohon tunggu sebentar.', null);
                statusIcon.classList.add('animate-spin');
                try {
                    await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
                    await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
                    await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
                    modelsLoaded = true;
                } catch (e) {
                    setStatus('Gagal memuat model face recognition.', e.message || '', 'error');
                    return;
                }
            }

            // Mulai kamera sekali saja
            if (!cameraStarted) {
                await startCamera();
            }

            // Load data wajah untuk proyek ini
            await loadKnownFaces(proyekId, proyekNama);
        };

        // ── UI helpers ─────────────────────────────────────────
        function setStatus(title, desc, type) {
            statusTitle.textContent = title;
            statusDesc.textContent  = desc || '';
            statusBox.classList.remove('bg-surface-container-low','bg-green-50','bg-red-50','bg-amber-50');
            statusBox.classList.add(
                type === 'success' ? 'bg-green-50'  :
                type === 'error'   ? 'bg-red-50'    :
                type === 'warn'    ? 'bg-amber-50'  : 'bg-surface-container-low'
            );
            statusIcon.classList.remove('animate-spin');
            statusIcon.textContent = type === 'success' ? 'check_circle' :
                                     type === 'error'   ? 'error'        :
                                     type === 'warn'    ? 'warning'      : 'face';
        }

        function pushLog(message, type) {
            const div   = document.createElement('div');
            const color = type === 'success' ? 'border-green-200 bg-green-50 text-green-800'
                        : type === 'error'   ? 'border-red-200 bg-red-50 text-red-800'
                        : 'border-surface-variant bg-surface-container-low';
            div.className = 'p-3 rounded-lg border font-body-sm text-body-sm flex items-center justify-between ' + color;
            const time  = new Date().toLocaleTimeString('id-ID');
            div.innerHTML = '<span>' + message + '</span><span class="opacity-60">' + time + '</span>';
            logBox.prepend(div);
        }

        // ── Reset setelah scan berhasil ─────────────────────────
        window.resetScan = function() {
            doneOverlay.classList.add('hidden');
            loopRunning = true;
            busy = false;
            setStatus('Kamera aktif. Mencari wajah...', 'Posisikan wajah pekerja berikutnya.', null);
        };

        // ── Ambil foto snapshot dari video ──────────────────────
        function captureSnapshot() {
            try {
                const ctx = snapCanvas.getContext('2d');
                ctx.drawImage(video, 0, 0, snapCanvas.width, snapCanvas.height);
                return snapCanvas.toDataURL('image/jpeg', 0.75);
            } catch (e) {
                console.warn('Gagal capture snapshot:', e);
                return null;
            }
        }

        // ── Load known faces untuk proyek tertentu ──────────────
        async function loadKnownFaces(proyekId, proyekNama) {
            loopRunning = false;
            faceMatcher = null;
            knownWorkers = [];

            try {
                const res = await fetch(DESCRIPTORS_URL + '?proyek_id=' + proyekId, {
                    headers: { 'Accept': 'application/json' }
                });
                knownWorkers = await res.json();
            } catch (e) {
                setStatus('Gagal memuat data wajah.', 'Periksa koneksi lalu coba lagi.', 'error');
                return;
            }

            if (!knownWorkers.length) {
                setStatus('Belum ada pekerja dengan wajah terdaftar di proyek ini.',
                          'Daftarkan wajah pekerja terlebih dahulu di menu Data Pekerja.', 'warn');
                return;
            }

            const labeledDescriptors = knownWorkers.map(w => new faceapi.LabeledFaceDescriptors(
                String(w.id),
                w.descriptors.map(d => new Float32Array(d))
            ));
            faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, MATCH_THRESHOLD);
            loopRunning = true;
            busy = false;
            setStatus('Kamera aktif. Mencari wajah...', 'Proyek: ' + proyekNama, null);
        }

        // ── Start camera ────────────────────────────────────────
        async function startCamera() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: { width: 640, height: 480 }, audio: false
                });
                video.srcObject = stream;
                cameraStarted = true;
            } catch (e) {
                setStatus('Tidak bisa mengakses kamera.',
                          'Izinkan akses kamera pada browser lalu muat ulang halaman.', 'error');
                console.error(e);
                return;
            }
            video.addEventListener('play', () => {
                overlay.width  = video.clientWidth;
                overlay.height = video.clientHeight;
                detectLoop();
            });
        }

        function findWorker(id) {
            return knownWorkers.find(w => String(w.id) === String(id));
        }

        // ── Handle recognized face ──────────────────────────────
        async function handleRecognized(worker) {
            if (busy) return;
            if (RECOGNIZED_TODAY.has(worker.id)) return;

            busy = true;

            const fotoSnapshot = captureSnapshot();

            let geoData = {};
            if (navigator.geolocation) {
                try {
                    const pos = await new Promise((resolve, reject) =>
                        navigator.geolocation.getCurrentPosition(resolve, reject, { timeout: 4000 })
                    );
                    geoData.latitude  = pos.coords.latitude;
                    geoData.longitude = pos.coords.longitude;
                } catch (e) { /* GPS opsional */ }
            }

            try {
                const payload = { pekerja_id: worker.id, ...geoData };
                if (fotoSnapshot) payload.foto_snapshot = fotoSnapshot;

                const res = await fetch(CATAT_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();

                if (data.success) {
                    RECOGNIZED_TODAY.add(worker.id);
                    loopRunning = false;
                    overlay.getContext('2d').clearRect(0, 0, overlay.width, overlay.height);
                    doneName.textContent = '✓ ' + data.nama;
                    doneInfo.textContent = (data.peran || '') + ' — ' + data.proyek + ' — Masuk: ' + data.jam_masuk;
                    doneOverlay.classList.remove('hidden');
                    setStatus('✓ ' + data.nama + ' berhasil diabsen',
                              (data.peran || '') + ' — Jam masuk ' + data.jam_masuk, 'success');
                    pushLog('<strong>' + data.nama + '</strong> berhasil dicatat hadir (' + data.jam_masuk + ')', 'success');

                } else if (data.already_recorded) {
                    RECOGNIZED_TODAY.add(worker.id);
                    setStatus('Wajah dikenali: ' + data.nama, data.message, 'warn');
                    pushLog(data.message, null);
                    setTimeout(() => { busy = false; }, 2000);

                } else {
                    setStatus('Gagal menyimpan absensi', data.message || 'Terjadi kesalahan.', 'error');
                    pushLog(data.message || 'Gagal menyimpan absensi.', 'error');
                    setTimeout(() => { busy = false; }, 2000);
                }

            } catch (e) {
                setStatus('Gagal menghubungi server.', 'Periksa koneksi lalu coba lagi.', 'error');
                console.error(e);
                setTimeout(() => { busy = false; }, 2000);
            }
        }

        // ── Detection loop ──────────────────────────────────────
        function detectLoop() {
            const options = new faceapi.TinyFaceDetectorOptions();
            const ctx     = overlay.getContext('2d');

            const loop = async () => {
                if (video.paused || video.ended) { requestAnimationFrame(loop); return; }

                if (!loopRunning || !faceMatcher) {
                    ctx.clearRect(0, 0, overlay.width, overlay.height);
                    requestAnimationFrame(loop);
                    return;
                }

                const results = await faceapi
                    .detectAllFaces(video, options)
                    .withFaceLandmarks()
                    .withFaceDescriptors();

                ctx.clearRect(0, 0, overlay.width, overlay.height);

                if (results.length) {
                    const dims    = faceapi.matchDimensions(overlay, video, true);
                    const resized = faceapi.resizeResults(results, dims);

                    resized.forEach((r, i) => {
                        const match      = faceMatcher ? faceMatcher.findBestMatch(results[i].descriptor) : null;
                        const isKnown    = match && match.label !== 'unknown';
                        const worker     = isKnown ? findWorker(match.label) : null;
                        const alreadyDone = isKnown && RECOGNIZED_TODAY.has(worker?.id);

                        const box = r.detection.box;
                        const mirroredBox = new faceapi.Box({
                            x: dims.width - box.x - box.width,
                            y: box.y,
                            width: box.width,
                            height: box.height,
                        });

                        const drawBox = new faceapi.draw.DrawBox(mirroredBox, {
                            label: isKnown
                                ? (worker?.nama || 'Dikenali') + (alreadyDone ? ' ✓' : '')
                                : 'Wajah tidak dikenali',
                            boxColor: alreadyDone ? '#9ca3af' : (isKnown ? '#16a34a' : '#dc2626'),
                        });
                        drawBox.draw(overlay);

                        if (isKnown && worker && !busy && !alreadyDone) {
                            handleRecognized(worker);
                        } else if (!isKnown && !busy) {
                            setStatus('Wajah tidak dikenali',
                                      'Pastikan pekerja sudah terdaftar di proyek ini.', 'error');
                        }
                    });
                } else if (!busy) {
                    setStatus('Kamera aktif. Mencari wajah...',
                              'Posisikan wajah pekerja di tengah kamera.', null);
                }

                requestAnimationFrame(loop);
            };
            loop();
        }

        // ── Auto-pilih proyek jika ada di URL ───────────────────
        const urlParams = new URLSearchParams(window.location.search);
        const initProyekId = urlParams.get('proyek_id');
        if (initProyekId) {
            const btn = document.getElementById('btn-proyek-' + initProyekId);
            if (btn) btn.click();
        }

    })();
    </script>

</div>
@endsection
