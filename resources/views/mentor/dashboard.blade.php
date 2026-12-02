@extends('layouts.app')

@section('title', 'Dashboard Mentor')
@section('header', 'Dashboard Mentor')
@section('subheader', 'Halo, ' . $mentor->full_name . ' — lihat jadwal dan catatan belajar siswa hari ini')

@section('content')
<div x-data="{
    modalOpen: false,
    form: {
        student_id: '',
        student_name: '',
        materi_dikuasai: '',
        area_perbaikan: '',
        skor_pemahaman: 85,
        need_remedial: false,
        remedial_note: ''
    },
    openModal(payload) {
        this.form = {
            student_id: payload.student_id,
            student_name: payload.student_name,
            materi_dikuasai: payload.materi_dikuasai || '',
            area_perbaikan: payload.area_perbaikan || '',
            skor_pemahaman: payload.skor_pemahaman || 85,
            need_remedial: Boolean(payload.need_remedial),
            remedial_note: payload.remedial_note || ''
        };
        this.modalOpen = true;
    }
}">
    <div class="mb-6 rounded-3xl bg-gradient-to-r from-emerald-800 to-emerald-600 p-5 sm:p-6 text-white flex items-center justify-between gap-4 overflow-hidden">
        <div class="max-w-xl">
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-100">Ruang Mentor</p>
            <h2 class="mt-1 text-xl sm:text-2xl font-extrabold">Halo, {{ $mentor->full_name }}!</h2>
            <p class="mt-2 text-xs sm:text-sm text-emerald-50">Dampingi proses belajar dan rayakan kemajuan setiap siswa.</p>
        </div>
        <img src="{{ asset('images/saung-classroom.svg') }}" alt="" class="hidden sm:block w-40 lg:w-52 rounded-2xl">
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Kolom Kiri: Jadwal Mengajar Hari Ini & Mendatang --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="font-bold text-slate-900">Jadwal Hari Ini</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                        {{ $todaySessions->count() }} Sesi
                    </span>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($todaySessions as $session)
                        @php
                            $isSelected = $activeSession && $activeSession->id === $session->id;
                            $badge = match ($session->status) {
                                'ongoing' => 'bg-emerald-100 text-emerald-700',
                                'scheduled' => 'bg-sky-100 text-sky-700',
                                'completed' => 'bg-slate-100 text-slate-600',
                                default => 'bg-rose-100 text-rose-700',
                            };
                        @endphp
                        <a href="{{ route('mentor.dashboard', ['session_id' => $session->id]) }}"
                           class="block p-4 transition {{ $isSelected ? 'bg-emerald-50/70 border-l-4 border-emerald-600' : 'hover:bg-slate-50' }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-slate-500">
                                    {{ substr($session->start_time, 0, 5) }} - {{ substr($session->end_time, 0, 5) }} WIB
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $badge }}">
                                    {{ $session->status }}
                                </span>
                            </div>
                            <p class="font-bold text-slate-900 mt-1">{{ $session->course->name }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $session->topic ?: 'Pertemuan Reguler' }}</p>
                        </a>
                    @empty
                        <div class="p-6 text-center text-sm text-slate-500">
                            Belum ada jadwal mengajar hari ini.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Jadwal Mendatang --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200">
                    <h2 class="font-bold text-slate-900 text-sm">Jadwal Mendatang</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($upcomingSessions as $up)
                        <div class="p-4">
                            <p class="text-xs font-semibold text-emerald-700">{{ $up->session_date->translatedFormat('D, d M Y') }} &bull; {{ substr($up->start_time, 0, 5) }} WIB</p>
                            <p class="font-semibold text-sm text-slate-900 mt-0.5">{{ $up->course->name }}</p>
                            <p class="text-xs text-slate-500">{{ $up->topic ?: 'Materi akan diperbarui' }}</p>
                        </div>
                    @empty
                        <div class="p-5 text-center text-xs text-slate-500">Belum ada jadwal mendatang.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Detail Sesi Aktif, Absensi & Laporan Capaian Siswa --}}
        <div class="lg:col-span-8 space-y-6">
            @if ($activeSession)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase
                                    {{ $activeSession->status === 'ongoing' ? 'bg-emerald-100 text-emerald-700' : ($activeSession->status === 'scheduled' ? 'bg-sky-100 text-sky-700' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $activeSession->status }}
                                </span>
                                <span class="text-xs font-medium text-slate-500">
                                    {{ $activeSession->course->subject->name }} &bull; {{ substr($activeSession->start_time, 0, 5) }} - {{ substr($activeSession->end_time, 0, 5) }} WIB
                                </span>
                            </div>
                            <h2 class="text-xl font-bold text-slate-900 mt-2">{{ $activeSession->course->name }}</h2>
                            <p class="text-sm text-slate-600 mt-1">
                                <span class="font-semibold">Materi Hari Ini:</span> {{ $activeSession->topic ?: 'Pertemuan Reguler' }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="{{ route('scanner.index', ['session_id' => $activeSession->id]) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                Scan QR
                            </a>

                            @if ($activeSession->status === 'scheduled')
                                <form method="POST" action="{{ route('mentor.sessions.start', $activeSession) }}">
                                    @csrf
                                    <button type="submit"
                                            class="px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold transition cursor-pointer">
                                        Mulai Sesi
                                    </button>
                                </form>
                            @endif

                            @if (in_array($activeSession->status, ['scheduled', 'ongoing'], true))
                                <form method="POST" action="{{ route('mentor.sessions.complete', $activeSession) }}"
                                      onsubmit="return confirm('Selesaikan sesi ini? Semua siswa yang sudah Check-In akan otomatis di-Check-Out dan orang tua menerima notifikasi.')">
                                    @csrf
                                    <button type="submit"
                                            class="px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold transition cursor-pointer">
                                        Selesaikan Sesi Kelas
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Daftar Siswa, Absensi Manual & Input Capaian Belajar --}}
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h3 class="font-bold text-slate-900">Daftar Kehadiran & Capaian Siswa</h3>
                            <p class="text-xs text-slate-500">Catat perkembangan materi & rekomendasi remedial untuk siswa yang hadir.</p>
                        </div>
                        <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-3 py-1 rounded-lg w-fit">
                            {{ $enrolledRows->filter(fn($r) => $r->attendance?->check_in_at !== null)->count() }} / {{ $enrolledRows->count() }} Hadir
                        </span>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse ($enrolledRows as $row)
                            @php
                                $student = $row->student;
                                $att = $row->attendance;
                                $note = $row->note;
                                $hasAttended = $att && $att->check_in_at !== null;
                            @endphp
                            <div class="p-4 sm:px-5 space-y-3">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 font-bold text-sm flex items-center justify-center shrink-0">
                                            {{ collect(explode(' ', $student->full_name))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <p class="font-semibold text-slate-900">{{ $student->full_name }}</p>
                                                @if ($note)
                                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-bold {{ $note->skor_pemahaman >= 75 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                                        Skor: {{ $note->skor_pemahaman }}/100
                                                    </span>
                                                    @if ($note->need_remedial)
                                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                            Rekomendasi Remedial
                                                        </span>
                                                    @endif
                                                @endif
                                            </div>
                                            <p class="text-xs text-slate-500">
                                                NIS: {{ $student->nis }} &bull; {{ $student->education_level }} {{ $student->grade ? 'Kls '.$student->grade : '' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($att && $att->check_out_at)
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                                Selesai ({{ $att->check_in_at?->format('H:i') }} - {{ $att->check_out_at->format('H:i') }})
                                            </span>
                                        @elseif ($att && $att->check_in_at)
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $att->status === 'late' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">
                                                {{ $att->status === 'late' ? 'Terlambat' : 'Hadir' }} ({{ $att->check_in_at->format('H:i') }})
                                            </span>
                                            @if ($activeSession->status !== 'completed' && $activeSession->status !== 'cancelled')
                                                <form method="POST" action="{{ route('mentor.sessions.manual-attendance', $activeSession) }}">
                                                    @csrf
                                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                    <input type="hidden" name="action" value="check_out">
                                                    <button type="submit"
                                                            class="px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 text-xs font-semibold transition cursor-pointer">
                                                        Check-Out Manual
                                                    </button>
                                                </form>
                                            @endif
                                        @elseif ($att && $att->status === 'excused')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-700">
                                                Izin
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-600">
                                                Belum Hadir
                                            </span>
                                            @if ($activeSession->status !== 'completed' && $activeSession->status !== 'cancelled')
                                                <div class="inline-flex items-center gap-1">
                                                    <form method="POST" action="{{ route('mentor.sessions.manual-attendance', $activeSession) }}">
                                                        @csrf
                                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                        <input type="hidden" name="action" value="check_in">
                                                        <button type="submit"
                                                                class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition cursor-pointer">
                                                            Hadir
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('mentor.sessions.manual-attendance', $activeSession) }}">
                                                        @csrf
                                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                        <input type="hidden" name="action" value="late">
                                                        <button type="submit"
                                                                class="px-2.5 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-800 text-xs font-semibold transition cursor-pointer">
                                                            Terlambat
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('mentor.sessions.manual-attendance', $activeSession) }}">
                                                        @csrf
                                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                        <input type="hidden" name="action" value="excused">
                                                        <button type="submit"
                                                                class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition cursor-pointer">
                                                            Izin
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        @endif

                                        {{-- Tombol Isi / Edit Laporan & Capaian Siswa --}}
                                        @if ($hasAttended)
                                            @php
                                                $modalPayload = [
                                                    'student_id' => $student->id,
                                                    'student_name' => $student->full_name,
                                                    'materi_dikuasai' => $note?->materi_dikuasai ?? ($activeSession->topic ?? ''),
                                                    'area_perbaikan' => $note?->area_perbaikan ?? '',
                                                    'skor_pemahaman' => $note?->skor_pemahaman ?? 85,
                                                    'need_remedial' => (bool) ($note?->need_remedial ?? false),
                                                    'remedial_note' => $note?->remedial_note ?? '',
                                                ];
                                            @endphp
                                            <button type="button"
                                                    @click="openModal(@js($modalPayload))"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer {{ $note ? 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200' : 'bg-slate-900 text-white hover:bg-slate-800' }}">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                {{ $note ? 'Edit Capaian' : 'Isi Laporan & Capaian' }}
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                {{-- Ringkasan Catatan Capaian Jika Sudah Diisi --}}
                                @if ($note)
                                    <div class="ml-0 sm:ml-13 p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-xs text-slate-600 space-y-1">
                                        <p><span class="font-semibold text-slate-800">Materi Dikuasai:</span> {{ $note->materi_dikuasai }}</p>
                                        @if ($note->area_perbaikan)
                                            <p><span class="font-semibold text-slate-800">Area Perbaikan:</span> {{ $note->area_perbaikan }}</p>
                                        @endif
                                        @if ($note->need_remedial && $note->remedial_note)
                                            <p class="text-rose-700"><span class="font-semibold">Catatan Remedial:</span> {{ $note->remedial_note }}</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="p-8 text-center text-sm text-slate-500">
                                Belum ada siswa terdaftar di kelas ini.
                            </div>
                        @endforelse
                    </div>
                </div>
            @else
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
                    <p class="font-bold text-slate-800">Tidak Ada Sesi Mengajar Hari Ini</p>
                    <p class="text-sm text-slate-500 mt-1">Pilih jadwal di sebelah kiri atau minta Admin membuat sesi baru.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Form Laporan & Capaian Siswa --}}
    @if ($activeSession)
        <div x-show="modalOpen"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div @click.outside="modalOpen = false"
                 class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900">Laporan & Capaian Belajar Siswa</h3>
                        <p class="text-xs text-slate-500 mt-0.5" x-text="'Siswa: ' + form.student_name"></p>
                    </div>
                    <button type="button" @click="modalOpen = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('mentor.sessions.notes.save', $activeSession) }}" class="p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="student_id" :value="form.student_id">

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1">
                            Materi yang Sudah Dikuasai *
                        </label>
                        <textarea name="materi_dikuasai" rows="3" required
                                  x-model="form.materi_dikuasai"
                                  placeholder="Materi yang dipelajari hari ini"
                                  class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1">
                            Area yang Perlu Dilatih / Diperbaiki
                        </label>
                        <textarea name="area_perbaikan" rows="2"
                                  x-model="form.area_perbaikan"
                                  placeholder="Materi yang masih perlu dilatih"
                                  class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1">
                            Skor Pemahaman Materi (1 - 100) *
                        </label>
                        <input type="number" name="skor_pemahaman" min="1" max="100" required
                               x-model="form.skor_pemahaman"
                               class="w-32 rounded-xl border-slate-300 text-sm font-bold focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div class="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200 space-y-2.5">
                        <label class="inline-flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="need_remedial" value="1"
                                   x-model="form.need_remedial"
                                   class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                            <span class="text-sm font-semibold text-slate-800">Rekomendasikan Sesi Remedial / Klinik Belajar</span>
                        </label>

                        <div x-show="form.need_remedial">
                            <label class="block text-xs font-semibold text-amber-900 mb-1">
                                Catatan Jadwal / Materi Penguatan Remedial
                            </label>
                            <textarea name="remedial_note" rows="2"
                                      x-model="form.remedial_note"
                                      placeholder="Saran latihan atau jadwal"
                                      class="w-full rounded-xl border-amber-300 bg-white text-sm focus:border-amber-500 focus:ring-amber-500"></textarea>
                        </div>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2">
                        <button type="button" @click="modalOpen = false"
                                class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition cursor-pointer">
                            Simpan Laporan Capaian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
