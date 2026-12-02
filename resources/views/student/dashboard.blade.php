<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#059669">
    <title>Ruang Siswa — Saung Academy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100/80 text-slate-800 antialiased min-h-screen">
    <header class="bg-white border-b border-stone-200 sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-700 text-white flex items-center justify-center font-bold text-sm">
                    SA
                </div>
                <div>
                    <p class="font-bold text-slate-900 text-sm leading-tight">Saung Academy</p>
                    <p class="text-[11px] text-slate-500">Ruang Belajar Siswa</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @if (auth()->user()->avatar_url)
                    <img src="{{ auth()->user()->avatar_url }}" alt="Foto profil {{ auth()->user()->name }}" class="w-9 h-9 rounded-full object-cover">
                @else
                    <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</div>
                @endif
                <a href="{{ route('profile.edit') }}" class="hidden sm:inline text-xs font-semibold text-emerald-700 hover:text-emerald-800">Profil &amp; Foto</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-stone-100 hover:bg-rose-50 text-slate-700 hover:text-rose-700 text-xs font-semibold cursor-pointer">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-6 space-y-6">
        @if (session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
        @endif

        <div class="rounded-3xl bg-gradient-to-r from-emerald-800 to-emerald-600 p-4 sm:p-5 text-white flex items-center justify-between gap-4 overflow-hidden">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-100">Ruang Belajar Siswa</p>
                <h2 class="mt-1 text-lg sm:text-xl font-extrabold">Terus bertumbuh, satu pelajaran setiap hari.</h2>
                <p class="mt-1 text-xs text-emerald-50">Kartu presensi dan capaian belajarmu siap dilihat di sini.</p>
            </div>
            <img src="{{ asset('images/saung-qr-attendance.svg') }}" alt="" class="hidden sm:block w-36 rounded-2xl">
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Kolom Kiri: Kartu QR Presensi Digital --}}
            <div class="lg:col-span-4 space-y-5">
                <div class="bg-white rounded-3xl border border-stone-200 p-6 text-center shadow-2xs">
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                        Kartu Presensi Digital
                    </span>

                    <h1 class="text-lg font-bold text-slate-900 mt-3">{{ $student->full_name }}</h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        NIS {{ $student->nis }} &bull; {{ $student->education_level }} {{ $student->grade ? 'Kelas '.$student->grade : '' }}
                    </p>

                    @if ($student->activeIdCard)
                        <div class="my-5 inline-flex p-4 rounded-2xl bg-white border-2 border-stone-200">
                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(176)->margin(1)->generate($student->activeIdCard->qr_code) !!}
                        </div>
                        <p class="font-mono text-xs font-semibold text-slate-700 bg-stone-100 py-1.5 px-3 rounded-lg inline-block">
                            {{ $student->activeIdCard->qr_code }}
                        </p>
                        <p class="text-[11px] text-slate-500 mt-3 leading-relaxed">
                            Tunjukkan kode QR ini ke mentor atau meja presensi saat tiba dan pulang kelas.
                        </p>
                    @else
                        <div class="my-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                            Kartu QR belum aktif. Hubungi Admin Saung Academy untuk bantuan.
                        </div>
                    @endif
                </div>

                {{-- Ringkasan Nilai --}}
                <div class="bg-white rounded-3xl border border-stone-200 p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500">Rata-rata Pemahaman</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-0.5">
                            {{ $averageScore !== null ? $averageScore : '-' }}
                            <span class="text-xs font-normal text-slate-400">/ 100</span>
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-slate-500">Kelas Aktif</p>
                        <p class="text-lg font-bold text-emerald-700 mt-0.5">{{ $student->enrollments->count() }} Kelas</p>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Jadwal & Catatan Belajar --}}
            <div class="lg:col-span-8 space-y-6">
                {{-- Jadwal Hari Ini --}}
                <div class="bg-white rounded-3xl border border-stone-200 overflow-hidden shadow-2xs">
                    <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between">
                        <h2 class="font-bold text-slate-900 text-sm">Jadwal Kelas Hari Ini</h2>
                        <span class="text-xs text-slate-500">{{ now()->translatedFormat('l, d M Y') }}</span>
                    </div>

                    <div class="divide-y divide-stone-100">
                        @forelse ($todaySessions as $session)
                            @php $att = $session->attendances->first(); @endphp
                            <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold text-emerald-700">
                                        {{ substr($session->start_time, 0, 5) }} &ndash; {{ substr($session->end_time, 0, 5) }} WIB
                                    </p>
                                    <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $session->course->name }}</p>
                                    <p class="text-xs text-slate-500">
                                        Materi: {{ $session->topic ?: 'Pertemuan Reguler' }} &bull; Mentor {{ $session->course->mentor->full_name }}
                                    </p>
                                </div>

                                @if ($att && $att->check_out_at)
                                    <span class="px-3 py-1 rounded-full bg-stone-100 text-slate-700 text-xs font-semibold w-fit">
                                        Selesai ({{ $att->check_in_at?->format('H:i') }} - {{ $att->check_out_at->format('H:i') }})
                                    </span>
                                @elseif ($att && $att->check_in_at)
                                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-semibold w-fit">
                                        Sudah Hadir ({{ $att->check_in_at->format('H:i') }})
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold w-fit">
                                        Belum Presensi
                                    </span>
                                @endif
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-500">
                                Tidak ada jadwal kelas hari ini.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Catatan Evaluasi Mentor --}}
                <div class="bg-white rounded-3xl border border-stone-200 overflow-hidden shadow-2xs">
                    <div class="px-5 py-4 border-b border-stone-100">
                        <h2 class="font-bold text-slate-900 text-sm">Catatan Belajar dari Mentor</h2>
                    </div>

                    <div class="divide-y divide-stone-100">
                        @forelse ($notes as $note)
                            <div class="p-4 sm:px-5 space-y-2">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="font-bold text-sm text-slate-900">{{ $note->classSession?->course?->name ?? 'Kelas Reguler' }}</p>
                                        <p class="text-[11px] text-slate-500">
                                            {{ $note->classSession?->session_date?->translatedFormat('d M Y') }} &bull; Mentor {{ $note->mentor?->full_name ?? '-' }}
                                        </p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-xl text-xs font-bold {{ $note->skor_pemahaman >= 75 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        Skor {{ $note->skor_pemahaman }}/100
                                    </span>
                                </div>

                                <p class="text-xs text-slate-700 leading-relaxed">{{ $note->materi_dikuasai }}</p>

                                @if ($note->area_perbaikan)
                                    <p class="text-xs text-slate-500">
                                        <span class="font-semibold text-slate-700">Latihan lanjutan:</span> {{ $note->area_perbaikan }}
                                    </p>
                                @endif

                                @if ($note->need_remedial)
                                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                                        <span class="font-bold">Jadwal Penguatan:</span>
                                        {{ $note->remedial_note ?: 'Mentor akan mengajakmu mengulang materi di pertemuan berikutnya.' }}
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-500">
                                Belum ada catatan evaluasi dari mentor.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Daftar Kelas & Jadwal Mendatang --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="bg-white rounded-3xl border border-stone-200 overflow-hidden shadow-2xs">
                        <div class="px-5 py-3.5 border-b border-stone-100">
                            <h3 class="font-bold text-slate-900 text-xs uppercase tracking-wider">Kelas yang Diikuti</h3>
                        </div>
                        <div class="divide-y divide-stone-100">
                            @forelse ($student->enrollments as $enr)
                                <div class="p-4">
                                    <p class="font-semibold text-sm text-slate-900">{{ $enr->course->name }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $enr->course->schedule_info ?: 'Jadwal reguler' }}</p>
                                </div>
                            @empty
                                <div class="p-5 text-xs text-slate-500 text-center">Belum terdaftar di kelas.</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl border border-stone-200 overflow-hidden shadow-2xs">
                        <div class="px-5 py-3.5 border-b border-stone-100">
                            <h3 class="font-bold text-slate-900 text-xs uppercase tracking-wider">Pertemuan Berikutnya</h3>
                        </div>
                        <div class="divide-y divide-stone-100">
                            @forelse ($upcomingSessions as $up)
                                <div class="p-4">
                                    <p class="text-[11px] font-semibold text-emerald-700">
                                        {{ $up->session_date->translatedFormat('D, d M Y') }} &bull; {{ substr($up->start_time, 0, 5) }} WIB
                                    </p>
                                    <p class="font-semibold text-sm text-slate-900 mt-0.5">{{ $up->course->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $up->topic ?: 'Materi menyusul' }}</p>
                                </div>
                            @empty
                                <div class="p-5 text-xs text-slate-500 text-center">Belum ada jadwal berikutnya.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer class="no-print border-t border-stone-200 bg-white py-4">
        <div class="max-w-5xl mx-auto px-4 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500">
            <nav class="flex items-center gap-4 font-semibold">
                <a href="{{ route('student.dashboard') }}" class="hover:text-emerald-700">Dashboard</a>
                <a href="{{ route('profile.edit') }}" class="hover:text-emerald-700">Profil &amp; Foto</a>
                <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda Utama</a>
            </nav>
            <div x-data="{ date: '', time: '', updateClock() { const now = new Date(); this.date = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' }).format(now); this.time = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }).format(now); } }" x-init="updateClock(); setInterval(() => updateClock(), 1000)">
                <span x-text="date"></span> &bull; <span x-text="time"></span> WIB
            </div>
        </div>
    </footer>
</body>
</html>
