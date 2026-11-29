@extends('layouts.app')

@section('title', 'Pendaftaran Kelas')
@section('header', 'Pendaftaran Siswa ke Kelas')
@section('subheader', 'Kelola daftar peserta aktif pada masing-masing kelas/program')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form Pendaftaran --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-5 h-fit">
        <h2 class="font-bold text-slate-900 mb-4">Daftarkan Siswa Baru</h2>
        <form method="POST" action="{{ route('admin.enrollments.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Siswa *</label>
                <select name="student_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}">{{ $student->full_name }} ({{ $student->nis }} - {{ $student->education_level }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kelas / Program *</label>
                <select name="course_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->name }} ({{ $course->education_level }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status *</label>
                <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="dropped">Dropped</option>
                </select>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition cursor-pointer">
                Daftarkan ke Kelas
            </button>
        </form>
    </div>

    {{-- Daftar Enrollments --}}
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <form method="GET" action="{{ route('admin.enrollments.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="course_id" class="px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Kelas</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((int) $courseId === $course->id)>{{ $course->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Status</option>
                    @foreach (['active', 'completed', 'dropped'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900 transition cursor-pointer">
                    Filter
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold">Siswa</th>
                            <th class="px-5 py-3.5 font-semibold">Kelas</th>
                            <th class="px-5 py-3.5 font-semibold">Status</th>
                            <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($enrollments as $enrollment)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $enrollment->student->full_name }}</p>
                                    <p class="text-xs text-slate-500">NIS: {{ $enrollment->student->nis }} &bull; {{ $enrollment->enrolled_at->format('d M Y') }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium text-slate-800">{{ $enrollment->course->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $enrollment->course->mentor->full_name }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <form method="POST" action="{{ route('admin.enrollments.update', $enrollment) }}">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" onchange="this.form.submit()"
                                                class="px-2.5 py-1 rounded-lg border border-slate-300 text-xs font-semibold
                                                    {{ $enrollment->status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($enrollment->status === 'completed' ? 'bg-sky-50 text-sky-700' : 'bg-rose-50 text-rose-700') }}">
                                            @foreach (['active', 'completed', 'dropped'] as $st)
                                                <option value="{{ $st }}" @selected($enrollment->status === $st)>{{ ucfirst($st) }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <form method="POST" action="{{ route('admin.enrollments.destroy', $enrollment) }}"
                                          onsubmit="return confirm('Hapus pendaftaran siswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada data pendaftaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($enrollments->hasPages())
                <div class="px-5 py-4 border-t border-slate-200">{{ $enrollments->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
