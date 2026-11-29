@extends('layouts.app')

@section('title', 'Buat Sesi Pertemuan')
@section('header', 'Buat Sesi Pertemuan')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('admin.class-sessions.store') }}" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kelas / Program *</label>
                <select name="course_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((int) old('course_id') === $course->id)>{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mentor Pengajar *</label>
                <select name="mentor_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">-- Pilih Mentor --</option>
                    @foreach ($mentors as $mentor)
                        <option value="{{ $mentor->id }}" @selected((int) old('mentor_id') === $mentor->id)>{{ $mentor->full_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Sesi *</label>
                <input type="date" name="session_date" value="{{ old('session_date', now()->toDateString()) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jam Mulai *</label>
                <input type="time" name="start_time" value="{{ old('start_time', '09:00') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jam Selesai *</label>
                <input type="time" name="end_time" value="{{ old('end_time', '10:30') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Topik Materi Hari Ini</label>
            <input type="text" name="topic" value="{{ old('topic') }}" placeholder="Contoh: Pengenalan Aljabar Linear"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status Awal *</label>
            <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="scheduled" @selected(old('status', 'scheduled') === 'scheduled')>Scheduled (Terjadwal)</option>
                <option value="ongoing" @selected(old('status') === 'ongoing')>Ongoing (Sedang Berlangsung)</option>
                <option value="completed" @selected(old('status') === 'completed')>Completed (Selesai)</option>
                <option value="cancelled" @selected(old('status') === 'cancelled')>Cancelled (Dibatalkan)</option>
            </select>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.class-sessions.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition cursor-pointer">
                Simpan Sesi
            </button>
        </div>
    </form>
</div>
@endsection
