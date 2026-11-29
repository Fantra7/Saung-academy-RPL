@extends('layouts.app')

@section('title', 'Edit Siswa')
@section('header', 'Edit Data Siswa')
@section('subheader', 'Perbarui profil siswa, relasi orang tua, dan kelola riwayat kartu QR')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('admin.students.update', $student) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">NIS *</label>
                    <input type="text" name="nis" value="{{ old('nis', $student->nis) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status *</label>
                    <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="active" @selected(old('status', $student->status) === 'active')>Aktif</option>
                        <option value="inactive" @selected(old('status', $student->status) === 'inactive')>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $student->full_name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Panggilan</label>
                    <input type="text" name="nickname" value="{{ old('nickname', $student->nickname) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jenjang Pendidikan *</label>
                    <select name="education_level" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @foreach (['TK', 'SD', 'SMP', 'SMA/SMK'] as $lvl)
                            <option value="{{ $lvl }}" @selected(old('education_level', $student->education_level) === $lvl)>{{ $lvl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kelas (Grade)</label>
                    <input type="text" name="grade" value="{{ old('grade', $student->grade) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Orang Tua / Wali Terhubung</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-56 overflow-y-auto p-3 rounded-xl border border-slate-200 bg-slate-50">
                    @foreach ($guardians as $guardian)
                        <div class="flex items-center justify-between gap-2 p-2.5 rounded-lg bg-white border border-slate-200">
                            <label class="flex items-center gap-2 min-w-0 cursor-pointer">
                                <input type="checkbox" name="guardian_ids[]" value="{{ $guardian->id }}"
                                       @checked(in_array($guardian->id, old('guardian_ids', $selectedGuardianIds)))
                                       class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-slate-800 truncate">{{ $guardian->full_name }}</p>
                                    <p class="text-xs text-slate-500">{{ $guardian->relationship }} &bull; {{ $guardian->phone }}</p>
                                </div>
                            </label>
                            <label class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 shrink-0 cursor-pointer">
                                <input type="radio" name="primary_guardian_id" value="{{ $guardian->id }}"
                                       @checked((int) old('primary_guardian_id', $primaryGuardianId) === $guardian->id)
                                       class="border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                Utama
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4">
                <a href="{{ route('admin.students.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">Kembali</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Riwayat Kartu ID --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 h-fit">
        <h2 class="font-bold text-slate-900 mb-3">Kartu ID Siswa</h2>
        <div class="flex flex-col gap-2 mb-4">
            <a href="{{ route('admin.students.print-card', $student) }}"
               class="w-full text-center px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                Lihat & Cetak ID Card
            </a>
            <form method="POST" action="{{ route('admin.students.reissue-card', $student) }}"
                  onsubmit="return confirm('Terbitkan ulang kartu QR baru? Kartu lama akan dinonaktifkan.')">
                @csrf
                <input type="hidden" name="reason" value="lost">
                <button type="submit"
                        class="w-full px-4 py-2.5 rounded-xl bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 text-sm font-semibold transition cursor-pointer">
                    Kartu Hilang / Terbitkan Baru
                </button>
            </form>
        </div>

        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Riwayat Kartu</p>
        <div class="space-y-2">
            @forelse ($student->idCards as $card)
                <div class="p-3 rounded-xl border border-slate-200 text-xs">
                    <div class="flex items-center justify-between mb-1">
                        <span class="px-2 py-0.5 rounded-full font-semibold uppercase text-[10px]
                            {{ $card->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $card->status }}
                        </span>
                        <span class="text-slate-400">{{ $card->issued_at->format('d M Y') }}</span>
                    </div>
                    <p class="font-mono text-[11px] text-slate-600 break-all">{{ $card->qr_code }}</p>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada kartu diterbitkan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
