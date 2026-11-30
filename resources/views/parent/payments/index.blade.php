@extends('layouts.app')

@section('title', 'Pembayaran Belajar')
@section('header', 'Pembayaran Biaya Belajar')
@section('subheader', 'Rincian tagihan kelas anak, konfirmasi pembayaran, dan bukti lunas')

@section('content')
<div x-data="{
    payModal: false,
    receiptModal: false,
    selected: null,
    openPay(item) {
        this.selected = item;
        this.payModal = true;
    },
    openReceipt(item) {
        this.selected = item;
        this.receiptModal = true;
    }
}" class="space-y-6">

    {{-- Ringkasan Tagihan --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Tagihan Belum Dibayar</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">
                Rp {{ number_format($summary['unpaid_total'], 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Menunggu Verifikasi Admin</p>
            <p class="text-2xl font-extrabold text-sky-600 mt-1">
                {{ $summary['pending_count'] }} Tagihan
            </p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Total Sudah Lunas</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">
                Rp {{ number_format($summary['paid_total'], 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Daftar Tagihan --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-bold text-slate-900 text-sm">Daftar Tagihan &amp; Riwayat Pembayaran</h2>
            <span class="text-xs text-slate-500">Rekening Saung Academy: BCA 8410-293-812</span>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($payments as $pay)
                @php
                    $payload = [
                        'id' => $pay->id,
                        'invoice_code' => $pay->invoice_code,
                        'student_name' => $pay->student->full_name,
                        'student_nis' => $pay->student->nis,
                        'course_name' => $pay->course->name,
                        'billing_period' => $pay->billing_period,
                        'sessions_count' => $pay->sessions_count,
                        'amount_formatted' => 'Rp ' . number_format($pay->amount, 0, ',', '.'),
                        'payment_method' => $pay->payment_method,
                        'sender_name' => $pay->sender_name,
                        'proof_reference' => $pay->proof_reference,
                        'paid_at' => $pay->paid_at?->translatedFormat('d M Y, H:i') . ' WIB',
                        'verified_at' => $pay->verified_at?->translatedFormat('d M Y, H:i') . ' WIB',
                        'verifier_name' => $pay->verifier?->name ?? 'Admin Saung Academy',
                        'action_url' => route('parent.payments.submit', $pay),
                    ];
                @endphp
                <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold text-slate-700 bg-slate-100 px-2.5 py-0.5 rounded-lg">
                                {{ $pay->invoice_code }}
                            </span>
                            @if ($pay->status === 'paid')
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">
                                    Lunas
                                </span>
                            @elseif ($pay->status === 'pending_verification')
                                <span class="px-2.5 py-0.5 rounded-full bg-sky-100 text-sky-800 text-xs font-semibold">
                                    Menunggu Verifikasi Admin
                                </span>
                            @elseif ($pay->status === 'rejected')
                                <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 text-xs font-semibold">
                                    Perlu Konfirmasi Ulang
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">
                                    Belum Dibayar
                                </span>
                            @endif
                        </div>

                        <p class="font-bold text-slate-900 text-sm pt-0.5">
                            {{ $pay->student->full_name }} &mdash; {{ $pay->course->name }}
                        </p>
                        <p class="text-xs text-slate-500">
                            Periode {{ $pay->billing_period }} ({{ $pay->sessions_count }} Pertemuan)
                            @if ($pay->status === 'paid' && $pay->verified_at)
                                &bull; Diverifikasi {{ $pay->verified_at->translatedFormat('d M Y') }} via {{ $pay->payment_method }}
                            @endif
                        </p>

                        @if ($pay->status === 'rejected' && $pay->admin_note)
                            <p class="text-xs text-rose-600 pt-1">Catatan Admin: {{ $pay->admin_note }}</p>
                        @endif
                    </div>

                    <div class="flex items-center justify-between md:justify-end gap-4 pt-3 md:pt-0 border-t md:border-t-0 border-slate-100">
                        <div class="md:text-right">
                            <p class="text-[11px] text-slate-400">Nominal</p>
                            <p class="text-base font-extrabold text-slate-900">
                                Rp {{ number_format($pay->amount, 0, ',', '.') }}
                            </p>
                        </div>

                        @if ($pay->status === 'paid')
                            <button type="button"
                                    @click='openReceipt(@json($payload))'
                                    class="px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold transition cursor-pointer">
                                Bukti Lunas
                            </button>
                        @elseif ($pay->status === 'pending_verification')
                            <span class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-500 text-xs font-medium">
                                Sedang Dicek
                            </span>
                        @else
                            <button type="button"
                                    @click='openPay(@json($payload))'
                                    class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition cursor-pointer">
                                Bayar Sekarang
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">
                    Belum ada tagihan biaya belajar untuk akun ini.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Modal Form Pembayaran Orang Tua --}}
    <div x-show="payModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
        <div @click.away="payModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Konfirmasi Pembayaran</h3>
                    <p class="text-xs text-slate-500" x-text="selected?.invoice_code + ' • ' + selected?.amount_formatted"></p>
                </div>
                <button type="button" @click="payModal = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">&times;</button>
            </div>

            <form :action="selected?.action_url" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Metode Pembayaran</label>
                    <select name="payment_method" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        <option value="Transfer Bank BCA">Transfer Bank BCA (8410-293-812 a.n. Saung Academy)</option>
                        <option value="QRIS Saung Academy">QRIS Saung Academy</option>
                        <option value="Tunai di Saung">Tunai di Meja Admin Saung</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pengirim / Wali</label>
                    <input type="text" name="sender_name" required value="{{ $guardian->full_name }}"
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Referensi / Keterangan</label>
                    <input type="text" name="proof_reference" required placeholder="Nomor referensi transfer atau keterangan bayar"
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Bukti Bayar (Opsional)</label>
                    <input type="file" name="proof_image" accept="image/*"
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-emerald-50 file:text-emerald-700 file:font-semibold">
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" @click="payModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold cursor-pointer">
                        Kirim Konfirmasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Kuitansi Lunas --}}
    <div x-show="receiptModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
        <div @click.away="receiptModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                <div>
                    <p class="font-bold text-slate-900 text-base">Saung Academy</p>
                    <p class="text-xs text-slate-500">Bukti Pembayaran Biaya Belajar</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-extrabold uppercase">
                    LUNAS
                </span>
            </div>

            <div class="py-4 space-y-2.5 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-500">No. Tagihan</span>
                    <span class="font-mono font-bold text-slate-800" x-text="selected?.invoice_code"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Nama Siswa</span>
                    <span class="font-semibold text-slate-800" x-text="selected?.student_name + ' (' + selected?.student_nis + ')'"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Kelas &amp; Periode</span>
                    <span class="font-semibold text-slate-800" x-text="selected?.course_name + ' — ' + selected?.billing_period"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Metode Bayar</span>
                    <span class="font-semibold text-slate-800" x-text="selected?.payment_method"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">No. Referensi</span>
                    <span class="font-mono text-slate-800" x-text="selected?.proof_reference || '-'"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Waktu Verifikasi</span>
                    <span class="text-slate-800" x-text="selected?.verified_at"></span>
                </div>
                <div class="pt-3 border-t border-slate-200 flex justify-between items-center">
                    <span class="font-bold text-slate-700">Total Dibayar</span>
                    <span class="text-lg font-extrabold text-emerald-700" x-text="selected?.amount_formatted"></span>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 no-print">
                <button type="button" @click="receiptModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold cursor-pointer">
                    Tutup
                </button>
                <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold cursor-pointer">
                    Cetak Kuitansi
                </button>
            </div>
        </div>
    </div>
</div>
@endsection