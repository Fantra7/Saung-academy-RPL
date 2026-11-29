@extends('layouts.app')

@section('title', 'Orang Tua / Wali')
@section('header', 'Data Orang Tua / Wali')
@section('subheader', 'Kelola akun login orang tua dan hubungan ke siswa')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <form method="GET" action="{{ route('admin.guardians.index') }}" class="flex items-center gap-2 flex-1">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, no HP, atau email..."
               class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm w-full sm:w-72 focus:outline-none focus:ring-2 focus:ring-emerald-500">
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900 transition cursor-pointer">
            Cari
        </button>
    </form>

    <a href="{{ route('admin.guardians.create') }}"
       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Orang Tua
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Nama & Hubungan</th>
                    <th class="px-5 py-3.5 font-semibold">Kontak & Akun</th>
                    <th class="px-5 py-3.5 font-semibold">Siswa Terhubung</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($guardians as $guardian)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-slate-900">{{ $guardian->full_name }}</p>
                            <span class="inline-block mt-0.5 px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-xs font-medium">
                                {{ $guardian->relationship }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="text-slate-700">{{ $guardian->phone }}</p>
                            <p class="text-xs text-slate-500">{{ $guardian->user?->email ?? '-' }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            @forelse ($guardian->students as $student)
                                <div class="text-xs text-slate-700">
                                    <span class="font-medium">{{ $student->full_name }}</span>
                                    <span class="text-slate-400">({{ $student->education_level }})</span>
                                </div>
                            @empty
                                <span class="text-xs text-slate-400">Belum dihubungkan</span>
                            @endforelse
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.guardians.edit', $guardian) }}"
                                   class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.guardians.destroy', $guardian) }}"
                                      onsubmit="return confirm('Hapus data orang tua {{ $guardian->full_name }} beserta akunnya?')">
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
                        <td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada data orang tua.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($guardians->hasPages())
        <div class="px-5 py-4 border-t border-slate-200">{{ $guardians->links() }}</div>
    @endif
</div>
@endsection
