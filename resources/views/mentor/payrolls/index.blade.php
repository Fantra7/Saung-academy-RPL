@extends('layouts.app')

@section('title', 'Slip Gaji & Honor')
@section('header', 'Slip Gaji & Pencairan Honor')
@section('subheader', 'Rincian honor sesi mengajar dan riwayat pencairan dana')

@section('content')
<div x-data="{
    slipModal: false,
    selected: null,
    openSlip(item) {
        this.selected = item;
        this.slipModal = true;
    }
}" class="space-y-6">

    {{-- Ringkasan Honor Mentor --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Total Honor Sudah Cair</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">
                Rp {{ number_format($summary['disbursed_total'], 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Menunggu Pencairan</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">
                Rp {{ number_format($summary['ready_total'], 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Total Sesi Terhitung</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">
                {{ $summary['total_sessions'] }} Sesi
            </p>
        </div>
    </div>

    {{-- Daftar Slip Gaji Mentor --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-900 text-sm">Riwayat Slip Gaji &mdash; {{ $mentor->full_name }}</h2>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($payrolls as $slip)
                @php
                    $payload = [
                        'slip_code' => $slip->slip_code,
                        'mentor_name' => $mentor->full_name,
                        'period_label' => $slip->period_label,
                        'total_sessions' => $slip->total_sessions,
                        'rate_formatted' => 'Rp ' . number_format($slip->rate_per_session, 0, ',', '.'),
                        'base_formatted' => 'Rp ' . number_format($slip->base_amount, 0, ',', '.'),
                        'bonus_formatted' => 'Rp ' . number_format($slip->bonus_amount, 0, ',', '.'),
                        'deduction_formatted' => 'Rp ' . number_format($slip->deduction_amount, 0, ',', '.'),
                        'net_formatted' => 'Rp ' . number_format($slip->net_amount, 0, ',', '.'),
                        'bank_name' => $slip->bank_name ?? '-',
                        'account_number' => $slip->account_number ?? '-',
                        'disbursement_reference' => $slip->disbursement_reference ?? '-',
                        'status' => $slip->status,
                        'disbursed_at' => $slip->disbursed_at?->translatedFormat('d M Y, H:i') . ' WIB',
                    ];
                @endphp
                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs font-bold bg-slate-100 text-slate-700 px-2.5 py-0.5 rounded-lg">
                                {{ $slip->slip_code }}
                            </span>
                            @if ($slip->status === 'disbursed')
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">
                                    Dana Cair
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">
                                    Proses Pencairan
                                </span>
                            @endif
                        </div>

                        <p class="font-bold text-slate-900 text-sm">Periode {{ $slip->period_label }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $slip->total_sessions }} Sesi Mengajar &bull;
                            @if ($slip->status === 'disbursed')
                                Dicairkan {{ $slip->disbursed_at?->translatedFormat('d M Y') }} ke {{ $slip->bank_name }} (Ref: {{ $slip->disbursement_reference }})
                            @else
                                Menunggu transfer pencairan dari Admin
                            @endif
                        </p>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-4 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                        <div class="sm:text-right">
                            <p class="text-[11px] text-slate-400">Honor Bersih</p>
                            <p class="text-base font-extrabold text-slate-900">
                                Rp {{ number_format($slip->net_amount, 0, ',', '.') }}
                            </p>
                        </div>
                        <button type="button" @click='openSlip(@json($payload))'
                                class="px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold transition cursor-pointer">
                            Lihat Slip
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">
                    Belum ada slip gaji yang diterbitkan untuk akun Anda.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Modal Slip Gaji Mentor --}}
    <div x-show="slipModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
        <div @click.away="slipModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                <div>
                    <p class="font-bold text-slate-900 text-base">Slip Gaji Mentor</p>
                    <p class="text-xs text-slate-500">Saung Academy &bull; <span x-text="selected?.period_label"></span></p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold"
                      :class="selected?.status === 'disbursed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                      x-text="selected?.status === 'disbursed' ? 'DANA CAIR' : 'PROSES CAIR'">
                </span>
            </div>

            <div class="py-4 space-y-2.5 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-500">No. Slip</span>
                    <span class="font-mono font-bold text-slate-800" x-text="selected?.slip_code"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Nama Mentor</span>
                    <span class="font-semibold text-slate-800" x-text="selected?.mentor_name"></span>
                </div>
                <div class="pt-2 border-t border-slate-100 flex justify-between">
                    <span class="text-slate-500" x-text="'Honor Pokok (' + selected?.total_sessions + ' sesi × ' + selected?.rate_formatted + ')'"></span>
                    <span class="font-semibold text-slate-800" x-text="selected?.base_formatted"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Bonus / Tunjangan</span>
                    <span class="font-semibold text-emerald-700" x-text="'+ ' + selected?.bonus_formatted"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Potongan</span>
                    <span class="font-semibold text-rose-600" x-text="'- ' + selected?.deduction_formatted"></span>
                </div>
                <div class="pt-3 border-t border-slate-200 flex justify-between items-center">
                    <span class="font-bold text-slate-800">Total Diterima</span>
                    <span class="text-lg font-extrabold text-emerald-700" x-text="selected?.net_formatted"></span>
                </div>
                <div class="pt-2 border-t border-slate-100 flex justify-between" x-show="selected?.status === 'disbursed'">
                    <span class="text-slate-500">Bukti Pencairan</span>
                    <span class="font-mono text-slate-800" x-text="selected?.bank_name + ' • ' + selected?.disbursement_reference"></span>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 no-print">
                <button type="button" @click="slipModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold cursor-pointer">Tutup</button>
                <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold cursor-pointer">Cetak Slip</button>
            </div>
        </div>
    </div>
</div>
@endsection