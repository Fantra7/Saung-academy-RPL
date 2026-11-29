@extends('layouts.app')

@section('title', 'Mata Pelajaran')
@section('header', 'Mata Pelajaran')
@section('subheader', 'Daftar bidang studi yang tersedia di Saung Academy')

@section('content')
<div class="mb-5 flex justify-end">
    <a href="{{ route('admin.subjects.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Mata Pelajaran
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Nama Mata Pelajaran</th>
                    <th class="px-5 py-3.5 font-semibold">Deskripsi</th>
                    <th class="px-5 py-3.5 font-semibold">Jumlah Kelas</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($subjects as $subject)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $subject->name }}</td>
                        <td class="px-5 py-3.5 text-slate-600 max-w-md">{{ $subject->description ?: '-' }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                                {{ $subject->courses_count }} Kelas
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.subjects.edit', $subject) }}"
                                   class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition">Edit</a>
                                <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}"
                                      onsubmit="return confirm('Hapus mata pelajaran {{ $subject->name }}?')">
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
                        <td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada mata pelajaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($subjects->hasPages())
        <div class="px-5 py-4 border-t border-slate-200">{{ $subjects->links() }}</div>
    @endif
</div>
@endsection
