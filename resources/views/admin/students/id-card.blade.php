@extends('layouts.app')

@section('title', 'Cetak ID Card - ' . $student->full_name)
@section('header', 'Cetak ID Card Siswa')
@section('subheader', 'Pratinjau kartu identitas fisik dengan QR Code unik siap cetak atau simpan PDF')

@section('content')
<div class="no-print mb-6 flex flex-wrap items-center justify-between gap-3 bg-white rounded-2xl border border-slate-200 p-4">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.students.index') }}"
           class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-sm font-semibold transition">
            &larr; Kembali ke Data Siswa
        </a>
    </div>
    <div class="flex items-center gap-2">
        <form method="POST" action="{{ route('admin.students.reissue-card', $student) }}"
              onsubmit="return confirm('Nonaktifkan QR Code saat ini dan terbitkan QR Code baru?')">
            @csrf
            <input type="hidden" name="reason" value="replaced">
            <button type="submit"
                    class="px-3.5 py-2 rounded-xl bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 text-sm font-semibold transition cursor-pointer">
                Regenerasi QR Baru
            </button>
        </form>
        <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 text-sm font-semibold shadow-xs transition cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print / Simpan PDF
        </button>
    </div>
</div>

{{-- Kartu ID Fisik Siap Cetak (Depan & Belakang) --}}
<div class="flex flex-col md:flex-row items-center justify-center gap-8 py-4">
    {{-- Sisi Depan --}}
    <div class="print-card-container w-[340px] rounded-3xl bg-white border border-slate-200 shadow-lg overflow-hidden">
        {{-- Header Brand --}}
        <div class="bg-gradient-to-r from-emerald-700 to-teal-600 px-5 py-4 text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-white/20 backdrop-blur-xs flex items-center justify-center font-bold text-lg">
                    S
                </div>
                <div>
                    <p class="font-bold text-sm leading-tight">SAUNG ACADEMY</p>
                    <p class="text-[10px] tracking-widest uppercase text-emerald-100">Kartu Pelajar & Absensi</p>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-white/20 text-[11px] font-bold">
                {{ $student->education_level }}
            </span>
        </div>

        {{-- Student Profile --}}
        <div class="px-6 py-5 text-center">
            <div class="w-20 h-20 mx-auto rounded-2xl bg-emerald-50 border-2 border-emerald-200 flex items-center justify-center text-emerald-700 font-bold text-2xl mb-3">
                {{ collect(explode(' ', $student->full_name))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}
            </div>

            <h2 class="text-lg font-bold text-slate-900 leading-snug">{{ $student->full_name }}</h2>
            <p class="text-xs font-semibold text-emerald-700 mt-0.5">
                NIS: {{ $student->nis }} &bull; {{ $student->education_level }} {{ $student->grade ? 'Kelas '.$student->grade : '' }}
            </p>

            {{-- QR Code SVG --}}
            <div class="mt-4 inline-flex flex-col items-center p-3 rounded-2xl bg-white border border-slate-200 shadow-xs">
                <div class="w-[170px] h-[170px] flex items-center justify-center">
                    {!! $qrSvg !!}
                </div>
            </div>

            <p class="mt-2.5 text-[10px] font-mono text-slate-400 break-all">{{ $idCard->qr_code }}</p>
        </div>

        {{-- Footer --}}
        <div class="bg-slate-50 px-5 py-3 border-t border-slate-200 flex items-center justify-between text-[11px] text-slate-500">
            <span>Diterbitkan: {{ $idCard->issued_at->format('d M Y') }}</span>
            <span class="font-semibold text-emerald-700">STATUS: AKTIF</span>
        </div>
    </div>

    {{-- Sisi Belakang --}}
    <div class="print-card-container w-[340px] rounded-3xl bg-white border border-slate-200 shadow-lg overflow-hidden flex flex-col justify-between min-h-[476px]">
        <div class="bg-slate-900 px-5 py-4 text-white">
            <p class="font-bold text-sm">PETUNJUK PENGGUNAAN KARTU</p>
            <p class="text-[11px] text-slate-300">Saung Academy Attendance Card</p>
        </div>

        <div class="p-6 space-y-3 text-xs text-slate-600 flex-1">
            <div class="flex gap-2.5">
                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center shrink-0">1</span>
                <p>Pindai QR Code pada kartu ini saat tiba di kelas (<strong>Check-In</strong>) dan saat kelas selesai (<strong>Check-Out</strong>).</p>
            </div>
            <div class="flex gap-2.5">
                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center shrink-0">2</span>
                <p>Orang tua/wali akan otomatis menerima notifikasi kehadiran secara real-time setiap kali kartu dipindai.</p>
            </div>
            <div class="flex gap-2.5">
                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center shrink-0">3</span>
                <p>Jika kartu hilang atau rusak, segera hubungi Admin Saung Academy untuk penerbitan kartu baru.</p>
            </div>

            @if ($student->guardians->isNotEmpty())
                <div class="mt-4 pt-3 border-t border-slate-200">
                    <p class="text-[11px] font-bold text-slate-700 uppercase mb-1">Kontak Orang Tua / Wali</p>
                    @foreach ($student->guardians as $g)
                        <p class="text-xs text-slate-600">{{ $g->full_name }} ({{ $g->relationship }}): {{ $g->phone }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-emerald-50 px-5 py-3 border-t border-emerald-100 text-center text-[11px] text-emerald-800 font-medium">
            www.saungacademy.test &bull; Belajar Nyaman, Terpantau Aman
        </div>
    </div>
</div>

<p class="no-print text-center text-xs text-slate-500 mt-4">
    Tips: Tekan tombol <strong>Print / Simpan PDF</strong> lalu pilih printer atau tujuan <em>Save as PDF</em> pada dialog browser Anda.
</p>
@endsection
