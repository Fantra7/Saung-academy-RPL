<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transcript Report - {{ $student->full_name }} | Saung Academy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; }
            .sheet { box-shadow: none !important; border: none !important; margin: 0 !important; padding: 0 !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased py-6 px-4">
    {{-- Action Bar (Hilang saat dicetak / Save as PDF) --}}
    <div class="no-print max-w-4xl mx-auto mb-4 flex items-center justify-between gap-3">
        <a href="{{ route('parent.dashboard', ['student_id' => $student->id, 'tab' => 'history']) }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
            &larr; Kembali ke Portal
        </a>

        <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            <span>Cetak / Simpan sebagai PDF</span>
        </button>
    </div>

    {{-- Dokumen Transcript Report --}}
    <div class="sheet max-w-4xl mx-auto bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-10 space-y-6">
        {{-- Kop Surat Saung Academy --}}
        <div class="border-b-2 border-emerald-600 pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center font-bold text-2xl">
                    S
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">SAUNG ACADEMY</h1>
                    <p class="text-xs text-slate-500">Laporan Perkembangan Belajar & Transcript Capaian Siswa</p>
                </div>
            </div>
            <div class="text-left sm:text-right text-xs text-slate-500">
                <p class="font-bold text-slate-800 uppercase">Student Transcript Report</p>
                <p>Tanggal Cetak: {{ now()->translatedFormat('d F Y') }}</p>
            </div>
        </div>

        {{-- Biodata Siswa & Ringkasan Statistik --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 rounded-2xl p-4 border border-slate-200/80 text-xs">
            <div class="space-y-1.5">
                <p><span class="text-slate-500 inline-block w-28">Nama Siswa</span>: <strong class="text-slate-900">{{ $student->full_name }}</strong></p>
                <p><span class="text-slate-500 inline-block w-28">NIS</span>: <strong class="text-slate-900">{{ $student->nis }}</strong></p>
                <p><span class="text-slate-500 inline-block w-28">Jenjang / Kelas</span>: <strong class="text-slate-900">{{ $student->education_level }} {{ $student->grade ? 'Kelas '.$student->grade : '' }}</strong></p>
                <p><span class="text-slate-500 inline-block w-28">Orang Tua / Wali</span>: <strong class="text-slate-900">{{ $guardian->full_name }}</strong></p>
            </div>
            <div class="space-y-1.5">
                <p><span class="text-slate-500 inline-block w-36">Total Kehadiran</span>: <strong class="text-emerald-700">{{ $attendanceSummary['present'] + $attendanceSummary['late'] }} Pertemuan</strong> ({{ $attendanceSummary['late'] }} terlambat)</p>
                <p><span class="text-slate-500 inline-block w-36">Rata-rata Pemahaman</span>: <strong class="text-slate-900">{{ $averageScore !== null ? $averageScore . ' / 100' : '-' }}</strong></p>
                <p><span class="text-slate-500 inline-block w-36">Rekomendasi Remedial</span>:
                    @if ($remedialCount > 0)
                        <strong class="text-amber-700">{{ $remedialCount }} Catatan Penguatan</strong>
                    @else
                        <strong class="text-emerald-700">Tidak Ada (Tuntas)</strong>
                    @endif
                </p>
            </div>
        </div>

        {{-- Tabel Detail Capaian & Evaluasi Mentor --}}
        <div>
            <h2 class="font-bold text-sm text-slate-900 mb-3">Rincian Evaluasi & Capaian Materi</h2>
            <div class="overflow-x-auto border border-slate-200 rounded-2xl">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-100 text-slate-700 border-b border-slate-200">
                            <th class="py-3 px-3.5 font-bold">Tanggal & Kelas</th>
                            <th class="py-3 px-3.5 font-bold">Materi Dikuasai & Area Perbaikan</th>
                            <th class="py-3 px-3.5 font-bold text-center">Skor</th>
                            <th class="py-3 px-3.5 font-bold">Status / Rekomendasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($notes as $note)
                            <tr class="align-top">
                                <td class="py-3 px-3.5 whitespace-nowrap">
                                    <p class="font-bold text-slate-900">{{ $note->classSession?->session_date?->translatedFormat('d M Y') ?? $note->created_at?->translatedFormat('d M Y') }}</p>
                                    <p class="text-slate-600 mt-0.5">{{ $note->classSession?->course?->name ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-400">Mentor: {{ $note->mentor?->full_name ?? '-' }}</p>
                                </td>
                                <td class="py-3 px-3.5 space-y-1.5">
                                    <p><strong class="text-slate-800">Dikuasai:</strong> {{ $note->materi_dikuasai }}</p>
                                    @if ($note->area_perbaikan)
                                        <p class="text-slate-600"><strong class="text-slate-800">Perbaikan:</strong> {{ $note->area_perbaikan }}</p>
                                    @endif
                                </td>
                                <td class="py-3 px-3.5 text-center font-extrabold text-slate-900">
                                    {{ $note->skor_pemahaman }}/100
                                </td>
                                <td class="py-3 px-3.5">
                                    @if ($note->need_remedial)
                                        <span class="inline-block px-2 py-0.5 rounded-md bg-amber-100 text-amber-900 font-bold text-[11px]">
                                            Rekomendasi Remedial
                                        </span>
                                        @if ($note->remedial_note)
                                            <p class="text-amber-900 mt-1 leading-relaxed">{{ $note->remedial_note }}</p>
                                        @endif
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                                            Tuntas
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 px-4 text-center text-slate-500">
                                    Belum ada data evaluasi mentor yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kolom Tanda Tangan --}}
        <div class="pt-4 grid grid-cols-2 gap-8 text-xs text-slate-600">
            <div>
                <p>Mengetahui,</p>
                <p class="font-bold text-slate-800">Orang Tua / Wali Siswa</p>
                <div class="h-16"></div>
                <p class="font-semibold text-slate-900 underline">{{ $guardian->full_name }}</p>
            </div>
            <div class="text-right">
                <p>Depok, {{ now()->translatedFormat('d F Y') }}</p>
                <p class="font-bold text-slate-800">Koordinator Akademik Saung Academy</p>
                <div class="h-16"></div>
                <p class="font-semibold text-slate-900 underline">Admin Saung Academy</p>
            </div>
        </div>
    </div>
</body>
</html>