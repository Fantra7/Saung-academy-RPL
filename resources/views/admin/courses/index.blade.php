@extends('layouts.app')

@section('title', 'Kelas & Program')
@section('header', 'Kelas & Program Belajar')
@section('subheader', 'Atur mata pelajaran, mentor, biaya, dan jumlah pertemuan')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <form method="GET" action="{{ route('admin.courses.index') }}" class="flex items-center gap-2">
        <select name="education_level" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua Jenjang</option>
            @foreach (['TK', 'SD', 'SMP', 'SMA/SMK'] as $lvl)
                <option value="{{ $lvl }}" @selected($level === $lvl)>{{ $lvl }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900 transition cursor-pointer">
            Filter
        </button>
    </form>

    <a href="{{ route('admin.courses.create') }}"
       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Kelas
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Nama Kelas</th>
                    <th class="px-5 py-3.5 font-semibold">Mapel & Mentor</th>
                    <th class="px-5 py-3.5 font-semibold">Tarif & Sesi</th>
                    <th class="px-5 py-3.5 font-semibold">Peserta</th>
                    <th class="px-5 py-3.5 font-semibold">Status</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($courses as $course)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-slate-900">{{ $course->name }}</p>
                            <p class="text-xs text-slate-500">{{ $course->education_level }} &bull; {{ $course->schedule_info ?: 'Jadwal fleksibel' }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="text-slate-800 font-medium">{{ $course->subject->name }}</p>
                            <p class="text-xs text-slate-500">{{ $course->mentor->full_name }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-slate-900">Rp {{ number_format($course->price, 0, ',', '.') }}</p>
                            <p class="text-xs text-slate-500">{{ $course->total_sessions }} Pertemuan</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                                {{ $course->enrollments_count }} Siswa
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $course->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $course->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.courses.edit', $course) }}"
                                   class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition">Edit</a>
                                <form method="POST" action="{{ route('admin.courses.destroy', $course) }}"
                                      onsubmit="return confirm('Hapus kelas {{ $course->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold transition cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada kelas. Tambahkan kelas pertama Anda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($courses->hasPages())
        <div class="px-5 py-4 border-t border-slate-200">{{ $courses->links() }}</div>
    @endif
</div>
@endsection
