@extends('layouts.app')

@section('title', 'Laporan & Rekap')
@section('header', 'Laporan & Rekap Akademik')
@section('subheader', 'Statistik kehadiran per kelas, rekap per siswa, dan pemantauan rekomendasi remedial')

@section('content')
<style>
    @media print {
        aside, nav, header, .no-print { display: none !important; }
        body { background: #ffffff !important; }
        main { padding: 0 !important; margin: 0 !important; max-width: 100% !important; }
        .print-header { display: block !important; }
    }
</style>

<div class="space-y-6">
    {{-- Header Khusus Saat Dicetak --}}
    <div class="print-header hidden border-b-2 border-emerald-600 pb-4 mb-4">
        <h1 class="text-xl font-extrabold text-slate-900">SAUNG ACADEMY — LAPORAN REKAPITULASI AKADEMIK</h1>
        <p class="text-xs text-slate-600 mt-1">
            Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
            &bull; Kelas: {{ $selectedCourse?->name ?? 'Semua Kelas' }}
        </p>
    </div>

    {{-- Filter & Tombol Export / Cetak --}}
    <div class="no-print bg-white rounded-2xl border border-slate-200 p-5">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
            <div class="lg:col-span-3">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div class="lg:col-span-3">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ $endDate }}"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div class="lg:col-span-3">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1">Filter Kelas</label>
                <select name="course_id" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Semua Kelas</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected($courseId === $course->id)>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-3 flex flex-wrap items-center gap-2">
                <button type="submit"
                        class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition cursor-pointer">
                    Terapkan Filter
                </button>
                <a href="{{ route('admin.reports.index') }}"
                   class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                    Reset
                </a>
            </div>
        </form>

        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs text-slate-500">
                Menampilkan data periode <strong>{{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }}</strong> &ndash; <strong>{{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</strong>
            </p>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.reports.export', ['start_date' => $startDate, 'end_date' => $endDate, 'course_id' => $courseId]) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Export CSV / Excel</span>
                </a>

                <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-800 text-xs font-bold transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Cetak Laporan</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Kartu Ringkasan Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-semibold text-slate-500">Total Sesi Terjadwal</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalSessions }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Pertemuan dalam rentang tanggal</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-semibold text-slate-500">Total Kehadiran Siswa</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $totalPresentAndLate }}</p>
            <p class="text-[11px] text-amber-600 font-medium mt-1">Termasuk {{ $totalLate }} kehadiran terlambat</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-semibold text-slate-500">Rata-rata Skor Pemahaman</p>
            <p class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $overallAverageScore !== null ? $overallAverageScore . ' / 100' : '-' }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Berdasarkan evaluasi capaian mentor</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-semibold text-slate-500">Siswa Butuh Remedial</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $studentsNeedRemedial }} Siswa</p>
            <p class="text-[11px] text-slate-400 mt-1">Direkomendasikan klinik penguatan</p>
        </div>
    </div>

    {{-- Tabel 1: Rekapitulasi Per Kelas --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="font-bold text-slate-900">1. Rekapitulasi Kehadiran & Capaian per Kelas</h2>
            <p class="text-xs text-slate-500">Perbandingan tingkat kehadiran dan rata-rata pemahaman antar program belajar</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase text-[11px]">
                        <th class="py-3 px-4 font-bold">Kelas / Program</th>
                        <th class="py-3 px-4 font-bold">Mentor</th>
                        <th class="py-3 px-4 font-bold text-center">Siswa</th>
                        <th class="py-3 px-4 font-bold text-center">Sesi</th>
                        <th class="py-3 px-4 font-bold text-center">Hadir</th>
                        <th class="py-3 px-4 font-bold text-center">Terlambat</th>
                        <th class="py-3 px-4 font-bold text-center">% Hadir</th>
                        <th class="py-3 px-4 font-bold text-center">Rata Skor</th>
                        <th class="py-3 px-4 font-bold text-center">Remedial</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($classSummaries as $row)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3 px-4">
                                <p class="font-bold text-slate-900">{{ $row->course_name }}</p>
                                <p class="text-[11px] text-slate-500">{{ $row->subject_name }}</p>
                            </td>
                            <td class="py-3 px-4 text-slate-700">{{ $row->mentor_name }}</td>
                            <td class="py-3 px-4 text-center font-semibold">{{ $row->active_students }}</td>
                            <td class="py-3 px-4 text-center font-semibold">{{ $row->sessions_count }}</td>
                            <td class="py-3 px-4 text-center text-emerald-700 font-bold">{{ $row->present_count }}</td>
                            <td class="py-3 px-4 text-center text-amber-700 font-bold">{{ $row->late_count }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full font-bold {{ $row->attendance_rate >= 80 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $row->attendance_rate }}%
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-slate-800">
                                {{ $row->average_score !== null ? $row->average_score : '-' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if ($row->remedial_count > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold">{{ $row->remedial_count }}</span>
                                @else
                                    <span class="text-slate-400">0</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-6 px-4 text-center text-slate-500">Belum ada data kelas pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel 2: Rekapitulasi Per Siswa --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="font-bold text-slate-900">2. Rekapitulasi Kehadiran & Capaian per Siswa</h2>
            <p class="text-xs text-slate-500">Detail kedisiplinan kehadiran, rata-rata skor, dan status rekomendasi remedial individu</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase text-[11px]">
                        <th class="py-3 px-4 font-bold">Siswa</th>
                        <th class="py-3 px-4 font-bold text-center">Total Sesi</th>
                        <th class="py-3 px-4 font-bold text-center">Hadir</th>
                        <th class="py-3 px-4 font-bold text-center">Terlambat</th>
                        <th class="py-3 px-4 font-bold text-center">Izin</th>
                        <th class="py-3 px-4 font-bold text-center">% Kehadiran</th>
                        <th class="py-3 px-4 font-bold text-center">Rata Skor</th>
                        <th class="py-3 px-4 font-bold text-center">Status Remedial</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($studentSummaries as $student)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3 px-4">
                                <p class="font-bold text-slate-900">{{ $student->full_name }}</p>
                                <p class="text-[11px] text-slate-500">NIS: {{ $student->nis }} &bull; {{ $student->education_level }} {{ $student->grade ? 'Kls '.$student->grade : '' }}</p>
                            </td>
                            <td class="py-3 px-4 text-center font-semibold">{{ $student->total_sessions }}</td>
                            <td class="py-3 px-4 text-center text-emerald-700 font-bold">{{ $student->present_count }}</td>
                            <td class="py-3 px-4 text-center text-amber-700 font-bold">{{ $student->late_count }}</td>
                            <td class="py-3 px-4 text-center text-sky-700 font-semibold">{{ $student->excused_count }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full font-bold {{ $student->attendance_rate >= 80 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $student->attendance_rate }}%
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-slate-800">
                                {{ $student->average_score !== null ? $student->average_score . '/100' : '-' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if ($student->remedial_count > 0)
                                    <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300 font-bold">
                                        Perlu Remedial ({{ $student->remedial_count }})
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold">
                                        Aman / Tuntas
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-6 px-4 text-center text-slate-500">Belum ada data siswa pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection