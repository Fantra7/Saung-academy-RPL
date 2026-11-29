@extends('layouts.app')

@section('title', 'Tambah Orang Tua')
@section('header', 'Tambah Orang Tua / Wali')
@section('subheader', 'Otomatis membuat akun login Portal Orang Tua')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('admin.guardians.store') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap *</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Hubungan *</label>
                <select name="relationship" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @foreach (['Ayah', 'Ibu', 'Wali'] as $rel)
                        <option value="{{ $rel }}" @selected(old('relationship') === $rel)>{{ $rel }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">No. WhatsApp / HP *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0812..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email Login *</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="ortu@email.com"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password Awal *</label>
            <input type="password" name="password" value="password" required
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <p class="text-xs text-slate-400 mt-1">Default diisi "password" (min. 6 karakter).</p>
        </div>

        <div class="pt-4 border-t border-slate-200">
            <div class="flex items-center justify-between mb-2">
                <label class="block text-sm font-semibold text-slate-700">Hubungkan dengan Siswa</label>
                <label class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600">
                    <input type="checkbox" name="is_primary" value="1" checked class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    Jadikan Wali Utama
                </label>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-56 overflow-y-auto p-3 rounded-xl border border-slate-200 bg-slate-50">
                @forelse ($students as $student)
                    <label class="flex items-center gap-2 p-2.5 rounded-lg bg-white border border-slate-200 cursor-pointer hover:border-emerald-300">
                        <input type="checkbox" name="student_ids[]" value="{{ $student->id }}"
                               @checked(in_array($student->id, old('student_ids', [])))
                               class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <div>
                            <p class="text-sm font-medium text-slate-800">{{ $student->full_name }}</p>
                            <p class="text-xs text-slate-500">{{ $student->nis }} &bull; {{ $student->education_level }}</p>
                        </div>
                    </label>
                @empty
                    <p class="text-xs text-slate-500 col-span-2">Belum ada siswa terdaftar.</p>
                @endforelse
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.guardians.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition cursor-pointer">
                Simpan Orang Tua
            </button>
        </div>
    </form>
</div>
@endsection
