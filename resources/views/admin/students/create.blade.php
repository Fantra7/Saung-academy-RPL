@extends('layouts.app')

@section('title', 'Tambah Siswa')
@section('header', 'Tambah Siswa Baru')
@section('subheader', 'ID Card dengan QR Code unik akan dibuat otomatis saat siswa disimpan')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('admin.students.store') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">NIS *</label>
                <input type="text" name="nis" value="{{ old('nis', $suggestedNis) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status *</label>
                <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="active" @selected(old('status', 'active') === 'active')>Aktif</option>
                    <option value="inactive" @selected(old('status') === 'inactive')>Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap *</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Panggilan</label>
                <input type="text" name="nickname" value="{{ old('nickname') }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jenjang Pendidikan *</label>
                <select name="education_level" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @foreach (['TK', 'SD', 'SMP', 'SMA/SMK'] as $lvl)
                        <option value="{{ $lvl }}" @selected(old('education_level') === $lvl)>{{ $lvl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kelas (Grade)</label>
                <input type="text" name="grade" value="{{ old('grade') }}" placeholder="Contoh: 5, 8, 11"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200">
            <label class="block text-sm font-semibold text-slate-700 mb-2">Hubungkan Orang Tua / Wali</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-56 overflow-y-auto p-3 rounded-xl border border-slate-200 bg-slate-50">
                @forelse ($guardians as $guardian)
                    <label class="flex items-center justify-between gap-2 p-2.5 rounded-lg bg-white border border-slate-200 cursor-pointer hover:border-emerald-300">
                        <div class="flex items-center gap-2 min-w-0">
                            <input type="checkbox" name="guardian_ids[]" value="{{ $guardian->id }}"
                                   @checked(in_array($guardian->id, old('guardian_ids', [])))
                                   class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-slate-800 truncate">{{ $guardian->full_name }}</p>
                                <p class="text-xs text-slate-500">{{ $guardian->relationship }} &bull; {{ $guardian->phone }}</p>
                            </div>
                        </div>
                        <label class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 shrink-0">
                            <input type="radio" name="primary_guardian_id" value="{{ $guardian->id }}"
                                   @checked((int) old('primary_guardian_id') === $guardian->id)
                                   class="border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            Utama
                        </label>
                    </label>
                @empty
                    <p class="text-xs text-slate-500 col-span-2">Belum ada data orang tua. Tambahkan di menu Orang Tua / Wali.</p>
                @endforelse
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.students.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition cursor-pointer">
                Simpan Siswa & Buat ID Card
            </button>
        </div>
    </form>
</div>
@endsection
