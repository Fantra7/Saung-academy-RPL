@extends('layouts.app')

@section('title', 'Edit Orang Tua')
@section('header', 'Edit Data Orang Tua / Wali')
@section('subheader', 'Perbarui kontak dan siswa yang terhubung')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('admin.guardians.update', $guardian) }}" class="space-y-5" x-data="{ showPassword: false }">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap *</label>
                <input type="text" name="full_name" value="{{ old('full_name', $guardian->full_name) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Hubungan *</label>
                <select name="relationship" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @foreach (['Ayah', 'Ibu', 'Wali'] as $rel)
                        <option value="{{ $rel }}" @selected(old('relationship', $guardian->relationship) === $rel)>{{ $rel }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">No. WhatsApp / HP *</label>
                <input type="text" name="phone" value="{{ old('phone', $guardian->phone) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email Login *</label>
                <input type="email" name="email" value="{{ old('email', $guardian->user?->email) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ganti Kata Sandi <span class="font-normal text-slate-400">(opsional)</span></label>
            <div class="relative">
                <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Kata sandi baru"
                       class="w-full px-3.5 py-2.5 pr-12 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" :title="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition"><svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.036 12.322a1 1 0 010-.644C3.423 7.51 7.364 4.5 12 4.5s8.577 3.01 9.964 7.178a1 1 0 010 .644C20.577 16.49 16.636 19.5 12 19.5s-8.577-3.01-9.964-7.178Z"/><circle cx="12" cy="12" r="3" stroke-width="1.8"/></svg><svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 3 18 18M10.584 10.587a2 2 0 002.828 2.828M9.88 5.09A10.7 10.7 0 0112 4.875c4.636 0 8.577 3.01 9.964 7.178a1 1 0 01-.06.77 10.9 10.9 0 01-3.04 3.98M6.228 6.23a10.9 10.9 0 00-4.192 5.448 1 1 0 000 .644 10.9 10.9 0 004.193 5.448A10.7 10.7 0 0012 19.125c.74 0 1.45-.075 2.13-.218"/></svg></button>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200">
            <div class="flex items-center justify-between mb-2">
                <label class="block text-sm font-semibold text-slate-700">Siswa Terhubung</label>
                <label class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600">
                    <input type="checkbox" name="is_primary" value="1"
                           @checked($guardian->students->contains(fn($s) => $s->pivot->is_primary))
                           class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    Jadikan Wali Utama
                </label>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-56 overflow-y-auto p-3 rounded-xl border border-slate-200 bg-slate-50">
                @foreach ($students as $student)
                    <label class="flex items-center gap-2 p-2.5 rounded-lg bg-white border border-slate-200 cursor-pointer hover:border-emerald-300">
                        <input type="checkbox" name="student_ids[]" value="{{ $student->id }}"
                               @checked(in_array($student->id, old('student_ids', $selectedStudentIds)))
                               class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <div>
                            <p class="text-sm font-medium text-slate-800">{{ $student->full_name }}</p>
                            <p class="text-xs text-slate-500">{{ $student->nis }} &bull; {{ $student->education_level }}</p>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.guardians.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
