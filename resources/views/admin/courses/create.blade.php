@extends('layouts.app')

@section('title', 'Tambah Kelas')
@section('header', 'Tambah Kelas / Program Baru')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('admin.courses.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Kelas / Program *</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Matematika SD Kelas 5"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mata Pelajaran *</label>
                <select name="subject_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected((int) old('subject_id') === $subject->id)>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mentor Pengajar *</label>
                <select name="mentor_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">-- Pilih Mentor --</option>
                    @foreach ($mentors as $mentor)
                        <option value="{{ $mentor->id }}" @selected((int) old('mentor_id') === $mentor->id)>{{ $mentor->full_name }} ({{ $mentor->specialty }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jenjang *</label>
                <select name="education_level" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @foreach (['TK', 'SD', 'SMP', 'SMA/SMK'] as $lvl)
                        <option value="{{ $lvl }}" @selected(old('education_level') === $lvl)>{{ $lvl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Harga / Sesi (Rp) *</label>
                <input type="number" name="price" value="{{ old('price', 50000) }}" min="0" step="1000" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Total Pertemuan *</label>
                <input type="number" name="total_sessions" value="{{ old('total_sessions', 12) }}" min="1" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Informasi Jadwal</label>
            <input type="text" name="schedule_info" value="{{ old('schedule_info') }}" placeholder="Contoh: Senin & Rabu, 15:00 - 16:30 WIB"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>

        <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
            <span>Kelas Aktif</span>
        </label>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.courses.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition cursor-pointer">
                Simpan Kelas
            </button>
        </div>
    </form>
</div>
@endsection
