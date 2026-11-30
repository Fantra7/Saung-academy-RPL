@extends('layouts.app')

@section('title', 'Pembayaran Siswa')
@section('header', 'Pembayaran Biaya Belajar Siswa')
@section('subheader', 'Kelola tagihan kelas dan verifikasi pembayaran dari orang tua')

@section('content')
<div x-data="{ createModal: false }" class="space-y-6">
    {{-- Statistik Keuangan --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Total Pemasukan Lunas</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">
                Rp {{ number_format($stats['paid_total'], 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Perlu Verifikasi Admin</p>
            <p class="text-2xl font-extrabold text-sky-600 mt-1">
                {{ $stats['pending_count'] }} Transaksi
            </p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Piutang Belum Dibayar</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">
                Rp {{ number_format($stats['unpaid_total'], 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Bar Aksi & Filter --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5 text-xs">
            @foreach ([
                'all' => 'Semua',
                'pending_verification' => 'Menunggu Verifikasi',
                'unpaid' => 'Belum Dibayar',
                'paid' => 'Sudah Lunas',
            ] as $key => $label)
                <a href="{{ route('admin.payments.index', ['status' => $key]) }}"
                   class="px-3 py-1.5 rounded-xl font-semibold transition {{ $statusFilter === $key ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="POST" action="{{ route('admin.payments.generate-monthly') }}">
                @csrf
                <button type="submit"
                        class="px-3.5 py-2 rounded-xl border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-semibold transition cursor-pointer">
                    Terbitkan Tagihan Bulan Ini
                </button>
            </form>
            <button type="button" @click="createModal = true"
                    class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition cursor-pointer">
                + Buat Tagihan
            </button>
        </div>
    </div>

    {{-- Tabel Transaksi --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Kode &amp; Siswa</th>
                    <th class="px-4 py-3">Kelas &amp; Periode</th>
                    <th class="px-4 py-3">Nominal</th>
                    <th class="px-4 py-3">Detail Bayar</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($payments as $pay)
                    <tr>
                        <td class="px-4 py-3.5">
                            <span class="font-mono font-bold text-slate-700 block">{{ $pay->invoice_code }}</span>
                            <span class="font-semibold text-slate-900">{{ $pay->student->full_name }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <p class="font-semibold text-slate-800">{{ $pay->course->name }}</p>
                            <p class="text-slate-500">{{ $pay->billing_period }} ({{ $pay->sessions_count }} sesi)</p>
                        </td>
                        <td class="px-4 py-3.5 font-bold text-slate-900">
                            Rp {{ number_format($pay->amount, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3.5 text-slate-600">
                            @if ($pay->payment_method)
                                <p class="font-semibold text-slate-800">{{ $pay->payment_method }}</p>
                                <p>Ref: {{ $pay->proof_reference ?? '-' }} ({{ $pay->sender_name }})</p>
                                @if ($pay->proof_image)
                                    <a href="{{ asset('storage/' . $pay->proof_image) }}" target="_blank" class="text-emerald-700 underline">
                                        Lihat Bukti Foto
                                    </a>
                                @endif
                            @else
                                <span class="text-slate-400">Belum ada konfirmasi</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            @if ($pay->status === 'paid')
                                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold">Lunas</span>
                            @elseif ($pay->status === 'pending_verification')
                                <span class="px-2.5 py-1 rounded-full bg-sky-100 text-sky-800 font-semibold">Menunggu Verifikasi</span>
                            @elseif ($pay->status === 'rejected')
                                <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-800 font-semibold">Ditolak</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-semibold">Belum Dibayar</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            @if ($pay->status !== 'paid')
                                <div class="inline-flex items-center gap-1.5">
                                    <form method="POST" action="{{ route('admin.payments.verify', $pay) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold cursor-pointer">
                                            Konfirmasi Lunas
                                        </button>
                                    </form>
                                    @if ($pay->status === 'pending_verification')
                                        <form method="POST" action="{{ route('admin.payments.verify', $pay) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold cursor-pointer">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @else
                                <span class="text-slate-400">Terverifikasi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data transaksi pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Buat Tagihan Manual --}}
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl">
            <h3 class="font-bold text-slate-900 text-base pb-3 border-b border-slate-100">Buat Tagihan Siswa</h3>
            <form method="POST" action="{{ route('admin.payments.store') }}" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Siswa &amp; Kelas Aktif</label>
                    <select name="enrollment_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        @foreach ($enrollments as $enr)
                            <option value="{{ $enr->id }}">
                                {{ $enr->student->full_name }} — {{ $enr->course->name }} (Rp {{ number_format($enr->course->price, 0, ',', '.') }}/sesi)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Periode Tagihan</label>
                    <input type="text" name="billing_period" required value="{{ now()->translatedFormat('F Y') }}"
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Sesi</label>
                        <input type="number" name="sessions_count" required value="4" min="1"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Total Tagihan (Rp)</label>
                        <input type="number" name="amount" required value="200000" min="1000"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold cursor-pointer">Simpan Tagihan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection