@extends('layouts.app')

@section('title', 'Data Siswa')
@section('header', 'Data Siswa & ID Card')
@section('subheader', 'Kelola data siswa, orang tua/wali, dan kartu QR')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 mb-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.students.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau NIS"
                   class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm w-full sm:w-56 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <select name="education_level" class="px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Semua Jenjang</option>
                @foreach (['TK', 'SD', 'SMP', 'SMA/SMK'] as $lvl)
                    <option value="{{ $lvl }}" @selected($level === $lvl)>{{ $lvl }}</option>
                @endforeach
            </select>
            <select name="status" class="px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Semua Status</option>
                <option value="active" @selected($status === 'active')>Aktif</option>
                <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900 transition cursor-pointer">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.students.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Siswa
        </a>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Siswa</th>
                    <th class="px-5 py-3.5 font-semibold">Jenjang</th>
                    <th class="px-5 py-3.5 font-semibold">Orang Tua / Wali</th>
                    <th class="px-5 py-3.5 font-semibold">ID Card QR</th>
                    <th class="px-5 py-3.5 font-semibold">Status</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($students as $student)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-slate-900">{{ $student->full_name }}</p>
                            <p class="text-xs text-slate-500">NIS: {{ $student->nis }} @if($student->nickname) &bull; {{ $student->nickname }} @endif</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                                {{ $student->education_level }} {{ $student->grade ? 'Kelas '.$student->grade : '' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            @forelse ($student->guardians as $guardian)
                                <div class="text-xs text-slate-700">
                                    <span class="font-medium">{{ $guardian->full_name }}</span>
                                    <span class="text-slate-400">({{ $guardian->relationship }})</span>
                                    @if ($guardian->pivot->is_primary)
                                        <span class="text-emerald-600 font-semibold">&bull; Utama</span>
                                    @endif
                                </div>
                            @empty
                                <span class="text-xs text-slate-400">Belum terhubung</span>
                            @endforelse
                        </td>
                        <td class="px-5 py-3.5">
                            @if ($student->activeIdCard)
                                <div class="flex flex-col gap-1">
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Kartu Aktif
                                    </span>
                                    <span class="text-[11px] font-mono text-slate-400">{{ \Illuminate\Support\Str::limit($student->activeIdCard->qr_code, 14) }}</span>
                                </div>
                            @else
                                <span class="text-xs text-rose-600 font-medium">Belum ada kartu</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $student->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $student->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.students.print-card', $student) }}"
                                   class="px-2.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold transition">
                                    Cetak ID Card
                                </a>
                                <form method="POST" action="{{ route('admin.students.reissue-card', $student) }}"
                                      onsubmit="return confirm('Nonaktifkan kartu lama dan terbitkan QR Code baru untuk {{ $student->full_name }}?')">
                                    @csrf
                                    <input type="hidden" name="reason" value="lost">
                                    <button type="submit"
                                            class="px-2.5 py-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 text-xs font-semibold transition cursor-pointer">
                                        Ganti Kartu
                                    </button>
                                </form>
                                <a href="{{ route('admin.students.edit', $student) }}"
                                   class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.students.destroy', $student) }}"
                                      onsubmit="return confirm('Hapus data siswa {{ $student->full_name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada siswa. Tambahkan siswa pertama Anda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($students->hasPages())
        <div class="px-5 py-4 border-t border-slate-200">
            {{ $students->links() }}
        </div>
    @endif
</div>
@endsection
