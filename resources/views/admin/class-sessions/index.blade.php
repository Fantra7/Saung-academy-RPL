@extends('layouts.app')

@section('title', 'Sesi Pertemuan')
@section('header', 'Jadwal Sesi Pertemuan')
@section('subheader', 'Kelola jadwal sesi harian yang menjadi pusat absensi QR Code')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 mb-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <form method="GET" action="{{ route('admin.class-sessions.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="date" name="date" value="{{ $date }}"
               class="px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        <select name="course_id" class="px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua Kelas</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}" @selected((int) $courseId === $course->id)>{{ $course->name }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua Status</option>
            @foreach (['scheduled', 'ongoing', 'completed', 'cancelled'] as $st)
                <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900 transition cursor-pointer">
            Filter
        </button>
    </form>

    <a href="{{ route('admin.class-sessions.create') }}"
       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Buat Sesi Pertemuan
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Tanggal & Jam</th>
                    <th class="px-5 py-3.5 font-semibold">Kelas & Topik Materi</th>
                    <th class="px-5 py-3.5 font-semibold">Mentor</th>
                    <th class="px-5 py-3.5 font-semibold">Hadir</th>
                    <th class="px-5 py-3.5 font-semibold">Status</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($sessions as $session)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <p class="font-semibold text-slate-900">{{ $session->session_date->format('d M Y') }}</p>
                            <p class="text-xs text-slate-500">{{ substr($session->start_time, 0, 5) }} - {{ substr($session->end_time, 0, 5) }} WIB</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-slate-900">{{ $session->course->name }}</p>
                            <p class="text-xs text-slate-500">{{ $session->topic ?: 'Belum ada topik' }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-slate-700">{{ $session->mentor->full_name }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                                {{ $session->present_count }} Siswa
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <form method="POST" action="{{ route('admin.class-sessions.status', $session) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                        class="px-2.5 py-1 rounded-lg border border-slate-300 text-xs font-semibold
                                            {{ $session->status === 'ongoing' ? 'bg-emerald-50 text-emerald-700' : ($session->status === 'scheduled' ? 'bg-sky-50 text-sky-700' : ($session->status === 'cancelled' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-700')) }}">
                                    @foreach (['scheduled', 'ongoing', 'completed', 'cancelled'] as $st)
                                        <option value="{{ $st }}" @selected($session->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.class-sessions.edit', $session) }}"
                                   class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition">Edit</a>
                                <form method="POST" action="{{ route('admin.class-sessions.destroy', $session) }}"
                                      onsubmit="return confirm('Hapus sesi pertemuan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada sesi pertemuan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($sessions->hasPages())
        <div class="px-5 py-4 border-t border-slate-200">{{ $sessions->links() }}</div>
    @endif
</div>
@endsection
