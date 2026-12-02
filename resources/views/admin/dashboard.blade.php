@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Admin')
@section('subheader', 'Ringkasan aktivitas belajar & absensi Saung Academy hari ini')

@section('content')
<div class="mb-6 rounded-3xl bg-gradient-to-r from-emerald-800 to-emerald-600 p-5 sm:p-6 text-white flex items-center justify-between gap-4 overflow-hidden">
    <div class="max-w-xl">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-100">Saung Academy</p>
        <h2 class="mt-1 text-xl sm:text-2xl font-extrabold">Pantau belajar, dukung setiap kemajuan.</h2>
        <p class="mt-2 text-xs sm:text-sm text-emerald-50">Lihat jadwal kelas dan perkembangan siswa hari ini.</p>
    </div>
    <img src="{{ asset('images/saung-learning-progress.svg') }}" alt="" class="hidden sm:block w-40 lg:w-52 rounded-2xl">
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Siswa Aktif</span>
            <span class="p-2 rounded-xl bg-emerald-50 text-emerald-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
            </span>
        </div>
        <p class="mt-3 text-2xl sm:text-3xl font-bold text-slate-900">{{ $stats['students_active'] }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ $stats['guardians_total'] }} Orang Tua terdaftar</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kelas Aktif</span>
            <span class="p-2 rounded-xl bg-sky-50 text-sky-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2"/></svg>
            </span>
        </div>
        <p class="mt-3 text-2xl sm:text-3xl font-bold text-slate-900">{{ $stats['courses_active'] }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ $stats['mentors_total'] }} Mentor aktif</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Sesi Hari Ini</span>
            <span class="p-2 rounded-xl bg-amber-50 text-amber-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </span>
        </div>
        <p class="mt-3 text-2xl sm:text-3xl font-bold text-slate-900">{{ $stats['sessions_today'] }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ $todaySessions->where('status', 'ongoing')->count() }} sedang berlangsung</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Hadir Hari Ini</span>
            <span class="p-2 rounded-xl bg-teal-50 text-teal-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <p class="mt-3 text-2xl sm:text-3xl font-bold text-slate-900">{{ $stats['attendances_today'] }}</p>
        <p class="mt-1 text-xs text-slate-500">Check-in tercatat</p>
    </div>
</div>

{{-- Session notification scheduler --}}
<div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-sm font-bold text-slate-800">Scheduler Notifikasi Kelas Berakhir</h2>
        <p class="mt-1 text-xs text-slate-500">Pemeriksaan otomatis berjalan setiap menit (everyMinute).</p>
    </div>
    <form method="POST" action="{{ route('admin.scheduler.run-session-check') }}">
        @csrf
        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition font-semibold text-sm">
            Jalankan Cek Sesi Sekarang
        </button>
    </form>
</div>

{{-- Quick Actions --}}
<div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 mb-6">
    <h2 class="text-sm font-bold text-slate-800 mb-3">Aksi Cepat</h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <a href="{{ route('scanner.index') }}" class="flex items-center gap-2.5 p-3 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition font-semibold text-sm">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
            <span>Buka QR Scanner</span>
        </a>
        <a href="{{ route('admin.students.create') }}" class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 transition font-semibold text-sm">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            <span>Tambah Siswa</span>
        </a>
        <a href="{{ route('admin.class-sessions.create') }}" class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 transition font-semibold text-sm">
            <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            <span>Buat Sesi Kelas</span>
        </a>
        <a href="{{ route('admin.enrollments.index') }}" class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 transition font-semibold text-sm">
            <svg class="w-5 h-5 text-sky-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <span>Daftarkan Siswa</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Jadwal Sesi Hari Ini --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-900">Jadwal Sesi Hari Ini</h2>
            <a href="{{ route('admin.class-sessions.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Kelola Semua &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($todaySessions as $session)
                @php
                    $badge = match ($session->status) {
                        'ongoing' => 'bg-emerald-100 text-emerald-700',
                        'scheduled' => 'bg-sky-100 text-sky-700',
                        'completed' => 'bg-slate-100 text-slate-600',
                        'cancelled' => 'bg-rose-100 text-rose-700',
                        default => 'bg-slate-100 text-slate-600',
                    };
                @endphp
                <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold uppercase {{ $badge }}">{{ $session->status }}</span>
                            <span class="text-xs font-medium text-slate-500">
                                {{ substr($session->start_time, 0, 5) }} - {{ substr($session->end_time, 0, 5) }} WIB
                            </span>
                        </div>
                        <p class="font-semibold text-slate-900 mt-1">{{ $session->course->name }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Mentor: {{ $session->mentor->full_name }} &bull; Topik: {{ $session->topic ?: '-' }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700">
                            {{ $session->checked_in_count }} Hadir / {{ $session->checked_out_count }} Pulang
                        </span>
                        <a href="{{ route('scanner.index', ['session_id' => $session->id]) }}"
                           class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold transition">
                            Scan
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">
                    Belum ada sesi pertemuan dijadwalkan untuk hari ini.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Aktivitas Absensi Terbaru --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="font-bold text-slate-900">Absensi Terbaru Hari Ini</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($recentAttendances as $att)
                <div class="p-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-semibold text-sm text-slate-900 truncate">{{ $att->student->full_name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $att->classSession->course->name }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        @if ($att->check_out_at)
                            <span class="inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">
                                Pulang {{ $att->check_out_at->format('H:i') }}
                            </span>
                        @elseif ($att->check_in_at)
                            <span class="inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">
                                Masuk {{ $att->check_in_at->format('H:i') }}
                            </span>
                        @else
                            <span class="inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-700">
                                {{ ucfirst($att->status) }}
                            </span>
                        @endif
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $att->scan_method }}</p>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">
                    Belum ada aktivitas absensi hari ini.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
