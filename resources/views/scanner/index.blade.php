@extends('layouts.app')

@section('title', 'QR Scanner Absensi')
@section('header', 'QR Scanner Absensi')
@section('subheader', 'Scan kartu ID siswa via kamera laptop/HP, scanner USB, atau ketik NIS/kode QR')

@section('content')
<div x-data="qrScannerApp({
        scanUrl: @js(route('scanner.scan')),
        csrfToken: @js(csrf_token()),
        initialSessionId: @js($selectedSessionId),
        initialLogs: @js($recentLogs->map(fn($att) => [
            'student_name' => $att->student->full_name,
            'nis' => $att->student->nis,
            'course_name' => $att->classSession->course->name,
            'check_in_at' => $att->check_in_at?->format('H:i'),
            'check_out_at' => $att->check_out_at?->format('H:i'),
            'status' => $att->status,
            'scan_method' => $att->scan_method,
        ])->values())
    })"
    x-init="init()"
    class="space-y-6">

    {{-- Mode Switcher (Check-In vs Check-Out) --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="grid grid-cols-2 gap-2 p-1.5 rounded-2xl bg-slate-100 w-full md:w-auto">
                <button type="button" @click="setMode('check_in')"
                        :class="mode === 'check_in' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-5 py-2.5 rounded-xl text-sm font-bold transition cursor-pointer flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Check-In (Masuk)
                </button>
                <button type="button" @click="setMode('check_out')"
                        :class="mode === 'check_out' ? 'bg-amber-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-5 py-2.5 rounded-xl text-sm font-bold transition cursor-pointer flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Check-Out (Pulang)
                </button>
            </div>

            {{-- Filter / Target Sesi Opsional --}}
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full md:w-auto">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider shrink-0">Target Sesi:</label>
                <select x-model="selectedSessionId" @change="focusInput()"
                        class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Otomatis (Deteksi dari Siswa)</option>
                    @foreach ($sessions as $session)
                        <option value="{{ $session->id }}">
                            {{ $session->course->name }} ({{ substr($session->start_time, 0, 5) }} - {{ strtoupper($session->status) }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Left Column: Camera Scanner & USB/Manual Input --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- Input USB Scanner / Manual NIS --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h2 class="font-bold text-slate-900 text-sm sm:text-base">Scanner USB / Input Manual NIS</h2>
                        <p class="text-xs text-slate-500">Kolom otomatis fokus untuk scanner barcode/QR USB atau ketik NIS siswa.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold"
                          :class="mode === 'check_in' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'"
                          x-text="mode === 'check_in' ? 'MODE: CHECK-IN' : 'MODE: CHECK-OUT'"></span>
                </div>

                <form @submit.prevent="submitManual()" class="flex gap-2">
                    <input
                        x-ref="manualInput"
                        x-model="manualCode"
                        type="text"
                        autocomplete="off"
                        placeholder="Arahkan scanner USB ke sini atau ketik NIS (mis. 2026001)..."
                        class="flex-1 px-4 py-3 rounded-xl border-2 border-slate-200 text-sm font-mono focus:outline-none focus:border-emerald-500"
                    >
                    <button type="submit" :disabled="processing"
                            class="px-5 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 disabled:opacity-50 text-white text-sm font-semibold transition cursor-pointer shrink-0">
                        <span x-show="!processing">Proses</span>
                        <span x-show="processing" x-cloak>Memproses...</span>
                    </button>
                </form>
            </div>

            {{-- Kamera QR Code --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 class="font-bold text-slate-900 text-sm sm:text-base">Kamera QR Code (Laptop / HP)</h2>
                        <p class="text-xs text-slate-500">Arahkan kartu ID siswa ke kamera untuk absensi otomatis.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <select x-show="cameras.length > 1" x-cloak x-model="selectedCameraId" @change="restartCameraIfRunning()"
                                class="px-2.5 py-1.5 rounded-xl border border-slate-300 text-xs bg-white">
                            <template x-for="cam in cameras" :key="cam.id">
                                <option :value="cam.id" x-text="cam.label || ('Kamera ' + cam.id)"></option>
                            </template>
                        </select>
                        <button type="button" x-show="!cameraRunning" @click="startCamera()"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Nyalakan Kamera
                        </button>
                        <button type="button" x-show="cameraRunning" x-cloak @click="stopCamera()"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-semibold transition cursor-pointer">
                            Matikan Kamera
                        </button>
                    </div>
                </div>

                <div class="relative rounded-2xl overflow-hidden bg-slate-900 min-h-[280px] flex items-center justify-center">
                    <div id="qr-reader" class="w-full"></div>
                    <div x-show="!cameraRunning" class="absolute inset-0 flex flex-col items-center justify-center text-center p-6 text-slate-300">
                        <svg class="w-12 h-12 text-slate-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                        <p class="text-sm font-semibold text-white">Kamera Belum Aktif</p>
                        <p class="text-xs text-slate-400 mt-1 max-w-xs">Klik "Nyalakan Kamera" untuk memindai QR Code kartu siswa, atau langsung gunakan input USB scanner di atas.</p>
                    </div>
                </div>
                <p x-show="cameraError" x-cloak class="mt-3 text-xs text-rose-600 font-medium" x-text="cameraError"></p>
            </div>
        </div>

        {{-- Right Column: Scan Result Card & Today's Sessions --}}
        <div class="lg:col-span-5 space-y-6">
            {{-- Feedback / Hasil Scan --}}
            <div x-show="scanResult !== null" x-cloak
                 class="rounded-2xl border p-5 transition-all"
                 :class="{
                     'bg-emerald-50 border-emerald-200': scanResult?.status === 'success' && scanResult?.mode === 'check_in',
                     'bg-amber-50 border-amber-200': scanResult?.status === 'success' && scanResult?.mode === 'check_out',
                     'bg-sky-50 border-sky-200': scanResult?.status === 'warning',
                     'bg-rose-50 border-rose-200': scanResult?.status === 'error'
                 }">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase"
                              :class="{
                                  'bg-emerald-600 text-white': scanResult?.status === 'success' && scanResult?.mode === 'check_in',
                                  'bg-amber-600 text-white': scanResult?.status === 'success' && scanResult?.mode === 'check_out',
                                  'bg-sky-600 text-white': scanResult?.status === 'warning',
                                  'bg-rose-600 text-white': scanResult?.status === 'error'
                              }"
                              x-text="scanResult?.status === 'error' ? 'GAGAL' : (scanResult?.mode === 'check_out' ? 'CHECK-OUT' : 'CHECK-IN')"></span>
                    </div>
                    <button type="button" @click="scanResult = null" class="text-slate-400 hover:text-slate-600 text-xs">Tutup</button>
                </div>

                <p class="mt-3 text-sm font-semibold text-slate-900" x-text="scanResult?.message"></p>

                {{-- Kartu Profil Siswa & Materi --}}
                <template x-if="scanResult?.student">
                    <div class="mt-4 p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 font-bold text-lg flex items-center justify-center shrink-0"
                                 x-text="scanResult.student.initials"></div>
                            <div class="min-w-0">
                                <p class="font-bold text-slate-900 truncate" x-text="scanResult.student.full_name"></p>
                                <p class="text-xs text-slate-500">
                                    NIS: <span x-text="scanResult.student.nis"></span> &bull;
                                    <span x-text="scanResult.student.education_level"></span>
                                    <template x-if="scanResult.student.grade">
                                        <span> Kelas <span x-text="scanResult.student.grade"></span></span>
                                    </template>
                                </p>
                            </div>
                        </div>

                        <template x-if="scanResult?.session">
                            <div class="mt-3 pt-3 border-t border-slate-100 text-xs space-y-1">
                                <p class="text-slate-700">
                                    <span class="font-semibold">Kelas:</span>
                                    <span x-text="scanResult.session.course_name"></span>
                                </p>
                                <p class="text-slate-700">
                                    <span class="font-semibold">Materi:</span>
                                    <span x-text="scanResult.session.topic"></span>
                                </p>
                                <p class="text-slate-500">
                                    Mentor: <span x-text="scanResult.session.mentor_name"></span>
                                    (<span x-text="scanResult.session.time_range"></span>)
                                </p>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            {{-- Sesi Hari Ini & Tombol Selesaikan Sesi --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="font-bold text-slate-900 text-sm">Sesi Kelas Hari Ini</h2>
                    <span class="text-xs text-slate-500">{{ $sessions->count() }} sesi</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($sessions as $session)
                        <div class="p-4 flex flex-col gap-2">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="font-semibold text-sm text-slate-900">{{ $session->course->name }}</p>
                                    <p class="text-xs text-slate-500">{{ substr($session->start_time, 0, 5) }} - {{ substr($session->end_time, 0, 5) }} WIB &bull; {{ $session->topic ?: 'Pertemuan Reguler' }}</p>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase shrink-0
                                    {{ $session->status === 'ongoing' ? 'bg-emerald-100 text-emerald-700' : ($session->status === 'scheduled' ? 'bg-sky-100 text-sky-700' : 'bg-slate-100 text-slate-600') }}">
                                    {{ $session->status }}
                                </span>
                            </div>

                            @if ($session->status !== 'completed' && $session->status !== 'cancelled')
                                <div class="flex items-center justify-between pt-1">
                                    <span class="text-xs text-slate-500">{{ $session->checked_in_count }} hadir</span>
                                    <form method="POST" action="{{ route('scanner.sessions.complete', $session) }}"
                                          onsubmit="return confirm('Selesaikan sesi {{ $session->course->name }} dan kirim notifikasi pulang ke orang tua siswa yang hadir?')">
                                        @csrf
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 text-xs font-semibold transition cursor-pointer">
                                            Selesaikan Sesi Kelas
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-500">
                            Tidak ada jadwal sesi hari ini.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Riwayat Scan Terbaru --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200">
                    <h2 class="font-bold text-slate-900 text-sm">Log Absensi Hari Ini</h2>
                </div>
                <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
                    <template x-if="logs.length === 0">
                        <div class="p-6 text-center text-xs text-slate-500">Belum ada absensi tercatat hari ini.</div>
                    </template>
                    <template x-for="(log, idx) in logs" :key="idx">
                        <div class="px-4 py-3 flex items-center justify-between gap-2 text-xs">
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-900 truncate" x-text="log.student_name"></p>
                                <p class="text-slate-500 truncate" x-text="log.course_name"></p>
                            </div>
                            <div class="text-right shrink-0">
                                <template x-if="log.check_out_at">
                                    <span class="inline-block px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 font-semibold"
                                          x-text="'Pulang ' + log.check_out_at"></span>
                                </template>
                                <template x-if="!log.check_out_at && log.check_in_at">
                                    <span class="inline-block px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-semibold"
                                          x-text="'Masuk ' + log.check_in_at"></span>
                                </template>
                                <p class="text-[10px] text-slate-400 mt-0.5" x-text="log.scan_method"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Pilihan Sesi Jika Siswa Punya > 1 Sesi Hari Ini --}}
    <div x-show="sessionChoices.length > 0" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-slate-900">Pilih Sesi Kelas</h3>
            <p class="text-xs text-slate-500 mt-1">
                <span class="font-semibold text-slate-700" x-text="pendingStudent?.full_name"></span> memiliki beberapa jadwal hari ini. Pilih sesi yang dimaksud:
            </p>

            <div class="mt-4 space-y-2">
                <template x-for="sess in sessionChoices" :key="sess.id">
                    <button type="button" @click="chooseSession(sess.id)"
                            class="w-full text-left p-3.5 rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50 transition cursor-pointer">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-sm text-slate-900" x-text="sess.course_name"></span>
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700" x-text="sess.status"></span>
                        </div>
                        <p class="text-xs text-slate-600 mt-1" x-text="sess.topic"></p>
                        <p class="text-[11px] text-slate-400 mt-0.5" x-text="sess.time_range + ' • ' + sess.mentor_name"></p>
                    </button>
                </template>
            </div>

            <button type="button" @click="cancelSessionChoice()"
                    class="mt-4 w-full py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200 cursor-pointer">
                Batal
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function qrScannerApp(config) {
    return {
        mode: 'check_in',
        selectedSessionId: config.initialSessionId ? String(config.initialSessionId) : '',
        manualCode: '',
        processing: false,
        scanResult: null,
        logs: config.initialLogs || [],

        // Camera state
        html5QrCode: null,
        cameras: [],
        selectedCameraId: '',
        cameraRunning: false,
        cameraError: '',
        lastScannedCode: '',
        lastScannedAt: 0,

        // Multi-session modal state
        pendingCode: '',
        pendingMethod: 'qr_camera',
        pendingStudent: null,
        sessionChoices: [],

        init() {
            this.focusInput();
            if (window.Html5Qrcode) {
                window.Html5Qrcode.getCameras().then(devices => {
                    this.cameras = devices || [];
                    if (this.cameras.length > 0) {
                        const backCam = this.cameras.find(c => /back|rear|environment/i.test(c.label));
                        this.selectedCameraId = backCam ? backCam.id : this.cameras[0].id;
                    }
                }).catch(() => {});
            }
        },

        setMode(newMode) {
            this.mode = newMode;
            this.focusInput();
        },

        focusInput() {
            this.$nextTick(() => {
                if (this.$refs.manualInput) {
                    this.$refs.manualInput.focus();
                }
            });
        },

        async startCamera() {
            this.cameraError = '';
            if (!window.Html5Qrcode) {
                this.cameraError = 'Library html5-qrcode belum termuat.';
                return;
            }

            try {
                if (!this.html5QrCode) {
                    this.html5QrCode = new window.Html5Qrcode('qr-reader');
                }

                const cameraConfig = this.selectedCameraId
                    ? { deviceId: { exact: this.selectedCameraId } }
                    : { facingMode: 'environment' };

                await this.html5QrCode.start(
                    cameraConfig,
                    { fps: 10, qrbox: { width: 240, height: 240 } },
                    (decodedText) => this.handleCameraDecode(decodedText),
                    () => {}
                );
                this.cameraRunning = true;
            } catch (err) {
                this.cameraError = 'Tidak dapat mengakses kamera: ' + (err?.message || err);
                this.cameraRunning = false;
            }
        },

        async stopCamera() {
            if (this.html5QrCode && this.cameraRunning) {
                try {
                    await this.html5QrCode.stop();
                } catch (_) {}
            }
            this.cameraRunning = false;
            this.focusInput();
        },

        async restartCameraIfRunning() {
            if (this.cameraRunning) {
                await this.stopCamera();
                await this.startCamera();
            }
        },

        handleCameraDecode(decodedText) {
            const now = Date.now();
            if (decodedText === this.lastScannedCode && (now - this.lastScannedAt) < 3000) {
                return;
            }
            if (this.processing) return;

            this.lastScannedCode = decodedText;
            this.lastScannedAt = now;
            this.sendScan(decodedText, 'qr_camera', this.selectedSessionId || null);
        },

        submitManual() {
            const code = this.manualCode.trim();
            if (!code || this.processing) return;

            const isUuid = /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i.test(code);
            const method = isUuid ? 'barcode_scanner' : 'manual';

            this.manualCode = '';
            this.sendScan(code, method, this.selectedSessionId || null);
        },

        chooseSession(sessionId) {
            const code = this.pendingCode;
            const method = this.pendingMethod;
            this.sessionChoices = [];
            this.pendingStudent = null;
            this.pendingCode = '';
            this.sendScan(code, method, sessionId);
        },

        cancelSessionChoice() {
            this.sessionChoices = [];
            this.pendingStudent = null;
            this.pendingCode = '';
            this.focusInput();
        },

        async sendScan(code, scanMethod, sessionId = null) {
            this.processing = true;
            try {
                const response = await fetch(config.scanUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken,
                    },
                    body: JSON.stringify({
                        code: code,
                        mode: this.mode,
                        scan_method: scanMethod,
                        class_session_id: sessionId,
                    }),
                });

                const data = await response.json();

                if (data.status === 'select_session') {
                    this.pendingCode = code;
                    this.pendingMethod = scanMethod;
                    this.pendingStudent = data.student;
                    this.sessionChoices = data.sessions || [];
                    this.playTone('warning');
                    return;
                }

                this.scanResult = data;

                if (response.ok && data.status === 'success') {
                    this.playTone('success');
                    this.logs.unshift({
                        student_name: data.student.full_name,
                        nis: data.student.nis,
                        course_name: data.session.course_name,
                        check_in_at: data.attendance.check_in_at,
                        check_out_at: data.attendance.check_out_at,
                        status: data.attendance.status,
                        scan_method: data.attendance.scan_method,
                    });
                    if (this.logs.length > 20) this.logs.pop();
                } else if (data.status === 'warning') {
                    this.playTone('warning');
                } else {
                    this.playTone('error');
                }
            } catch (error) {
                this.scanResult = {
                    status: 'error',
                    message: 'Terjadi kesalahan jaringan saat memproses scan.',
                };
                this.playTone('error');
            } finally {
                this.processing = false;
                this.focusInput();
            }
        },

        playTone(type) {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);

                if (type === 'success') {
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(660, ctx.currentTime);
                    osc.frequency.exponentialRampToValueAtTime(990, ctx.currentTime + 0.14);
                    gain.gain.setValueAtTime(0.18, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.25);
                    osc.start();
                    osc.stop(ctx.currentTime + 0.25);
                } else if (type === 'warning') {
                    osc.type = 'triangle';
                    osc.frequency.setValueAtTime(520, ctx.currentTime);
                    gain.gain.setValueAtTime(0.16, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.22);
                    osc.start();
                    osc.stop(ctx.currentTime + 0.22);
                } else {
                    osc.type = 'sawtooth';
                    osc.frequency.setValueAtTime(220, ctx.currentTime);
                    osc.frequency.linearRampToValueAtTime(140, ctx.currentTime + 0.28);
                    gain.gain.setValueAtTime(0.18, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.32);
                    osc.start();
                    osc.stop(ctx.currentTime + 0.32);
                }
            } catch (_) {}
        }
    };
}
</script>
@endpush
