@extends('layouts.app')

@section('title', 'Slip Gaji & Pencairan Mentor')
@section('header', 'Slip Gaji & Pencairan Honor Mentor')
@section('subheader', 'Hitung honor mengajar per sesi, terbitkan slip gaji, dan catat pencairan dana')

@section('content')
<div x-data="{
    createModal: false,
    disburseModal: false,
    slipModal: false,
    selected: null,
    openDisburse(item) {
        this.selected = item;
        this.disburseModal = true;
    },
    openSlip(item) {
        this.selected = item;
        this.slipModal = true;
    }
}" class="space-y-6">

    {{-- Ringkasan Penggajian --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Siap Dicairkan</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">
                Rp {{ number_format($stats['ready_total'], 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Total Sudah Dicairkan</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">
                Rp {{ number_format($stats['disbursed_total'], 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Total Slip Diterbitkan</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['slip_count'] }} Slip</p>
            </div>
            <button type="button" @click="createModal = true"
                    class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition cursor-pointer">
                + Buat Slip Gaji
            </button>
        </div>
    </div>

    {{-- Daftar Slip Gaji --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3">No. Slip &amp; Mentor</th>
                    <th class="px-4 py-3">Periode &amp; Sesi</th>
                    <th class="px-4 py-3">Rincian Honor</th>
                    <th class="px-4 py-3">Total Diterima</th>
                    <th class="px-4 py-3">Status Pencairan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($payrolls as $slip)
                    @php
                        $slipPayload = [
                            'slip_code' => $slip->slip_code,
                            'mentor_name' => $slip->mentor->full_name,
                            'specialization' => $slip->mentor->specialization ?? 'Mentor Pengajar',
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
                            'disburse_url' => route('admin.payrolls.disburse', $slip),
                        ];
                    @endphp
                    <tr>
                        <td class="px-4 py-3.5">
                            <span class="font-mono font-bold text-slate-700 block">{{ $slip->slip_code }}</span>
                            <span class="font-semibold text-slate-900">{{ $slip->mentor->full_name }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <p class="font-semibold text-slate-800">{{ $slip->period_label }}</p>
                            <p class="text-slate-500">{{ $slip->total_sessions }} sesi &times; Rp {{ number_format($slip->rate_per_session, 0, ',', '.') }}</p>
                        </td>
                        <td class="px-4 py-3.5 text-slate-600">
                            <p>Pokok: Rp {{ number_format($slip->base_amount, 0, ',', '.') }}</p>
                            <p>Bonus: +Rp {{ number_format($slip->bonus_amount, 0, ',', '.') }} | Potongan: -Rp {{ number_format($slip->deduction_amount, 0, ',', '.') }}</p>
                        </td>
                        <td class="px-4 py-3.5 font-extrabold text-slate-900">
                            Rp {{ number_format($slip->net_amount, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3.5">
                            @if ($slip->status === 'disbursed')
                                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold">Sudah Dicairkan</span>
                                <p class="text-[11px] text-slate-500 mt-1">{{ $slip->bank_name }} &bull; Ref: {{ $slip->disbursement_reference }}</p>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-semibold">Siap Dicairkan</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" @click='openSlip(@json($slipPayload))'
                                        class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold cursor-pointer">
                                    Slip Gaji
                                </button>
                                @if ($slip->status !== 'disbursed')
                                    <button type="button" @click='openDisburse(@json($slipPayload))'
                                            class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold cursor-pointer">
                                        Cairkan Dana
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada slip gaji mentor yang dibuat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Buat Slip Gaji --}}
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl">
            <h3 class="font-bold text-slate-900 text-base pb-3 border-b border-slate-100">Buat Slip Gaji Mentor</h3>
            <form method="POST" action="{{ route('admin.payrolls.store') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Mentor</label>
                    <select name="mentor_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        @foreach ($mentors as $m)
                            <option value="{{ $m->id }}">
                                {{ $m->full_name }} ({{ $m->completed_sessions_count }} sesi selesai tercatat)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Periode Penggajian</label>
                    <input type="text" name="period_label" required value="{{ now()->translatedFormat('F Y') }}"
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Sesi Mengajar</label>
                        <input type="number" name="total_sessions" required value="8" min="1"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Honor per Sesi (Rp)</label>
                        <input type="number" name="rate_per_session" required value="75000" min="10000"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Bonus / Tunjangan (Rp)</label>
                        <input type="number" name="bonus_amount" value="50000" min="0"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Potongan (Rp)</label>
                        <input type="number" name="deduction_amount" value="0" min="0"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Bank / Metode</label>
                        <input type="text" name="bank_name" placeholder="BCA / BRI / Tunai"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Rekening</label>
                        <input type="text" name="account_number" placeholder="Nomor rekening mentor"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold cursor-pointer">Terbitkan Slip</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Pencairan Dana Mentor --}}
    <div x-show="disburseModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
        <div @click.away="disburseModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl">
            <h3 class="font-bold text-slate-900 text-base">Pencairan Honor Mentor</h3>
            <p class="text-xs text-slate-500 mt-0.5" x-text="selected?.mentor_name + ' • ' + selected?.net_formatted"></p>

            <form :action="selected?.disburse_url" method="POST" class="mt-4 space-y-3.5">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Saluran Pencairan</label>
                    <select name="bank_name" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                        <option value="Transfer Bank BRI">Transfer Bank BRI</option>
                        <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                        <option value="Tunai di Saung">Tunai di Saung</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Rekening Tujuan Mentor</label>
                    <input type="text" name="account_number" :value="selected?.account_number !== '-' ? selected?.account_number : ''"
                           placeholder="Masukkan nomor rekening tujuan"
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Referensi Transfer / Bukti Cair</label>
                    <input type="text" name="disbursement_reference" required placeholder="Nomor referensi transaksi pencairan"
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" @click="disburseModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold cursor-pointer">Konfirmasi Pencairan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Preview & Cetak Slip Gaji --}}
    <div x-show="slipModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
        <div @click.away="slipModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                <div>
                    <p class="font-bold text-slate-900 text-base">Slip Honor Mentor</p>
                    <p class="text-xs text-slate-500">Saung Academy &bull; <span x-text="selected?.period_label"></span></p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold"
                      :class="selected?.status === 'disbursed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                      x-text="selected?.status === 'disbursed' ? 'SUDAH DICAIRKAN' : 'SIAP DICAIRKAN'">
                </span>
            </div>

            <div class="py-4 space-y-2.5 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-500">Kode Slip</span>
                    <span class="font-mono font-bold text-slate-800" x-text="selected?.slip_code"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Nama Mentor</span>
                    <span class="font-semibold text-slate-800" x-text="selected?.mentor_name"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Bidang Mengajar</span>
                    <span class="text-slate-800" x-text="selected?.specialization"></span>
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
                <div class="pt-2 border-t border-slate-100 flex justify-between">
                    <span class="text-slate-500">Rekening / Saluran</span>
                    <span class="text-slate-800" x-text="selected?.bank_name + ' (' + selected?.account_number + ')'"></span>
                </div>
                <div class="flex justify-between" x-show="selected?.status === 'disbursed'">
                    <span class="text-slate-500">Referensi Pencairan</span>
                    <span class="font-mono text-slate-800" x-text="selected?.disbursement_reference"></span>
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