@extends('layouts.guest')

@section('title', 'Masuk Akun')

@section('content')
<div class="bg-white rounded-3xl shadow-sm border border-stone-200/90 overflow-hidden grid grid-cols-1 lg:grid-cols-12"
     x-data="{
         activeRole: 'student',
         email: @js(old('email', '')),
         password: '',
         showPassword: false,
         roles: {
             student: {
                 label: 'Siswa',
                 hint: 'Buka kartu QR presensi, jadwal kelas hari ini, dan catatan evaluasi dari mentor.',
                 placeholder: 'Masukkan email atau NIS siswa',
                 demoEmail: 'siswa@saungacademy.test'
             },
             parent: {
                 label: 'Orang Tua',
                 hint: 'Cek status kehadiran anak di kelas, notifikasi kepulangan, dan rapor perkembangan.',
                 placeholder: 'nama@email.com',
                 demoEmail: 'ortu@saungacademy.test'
             },
             mentor: {
                 label: 'Mentor',
                 hint: 'Kelola sesi kelas harian, presensi peserta didik, dan catatan capaian materi.',
                 placeholder: 'nama@saungacademy.test',
                 demoEmail: 'mentor@saungacademy.test'
             },
             admin: {
                 label: 'Admin',
                 hint: 'Atur jadwal kelas, cetak kartu QR siswa, dan rekap kehadiran bulanan.',
                 placeholder: 'admin@saungacademy.test',
                 demoEmail: 'admin@saungacademy.test'
             }
         },
         selectRole(roleKey, autoFill = true) {
             this.activeRole = roleKey;
             if (autoFill) {
                 this.email = this.roles[roleKey].demoEmail;
                 this.password = 'password';
             }
         }
     }">

    {{-- Sisi Kiri: Informasi Ruang Belajar --}}
    <div class="lg:col-span-5 bg-emerald-800 text-white p-7 sm:p-9 flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center font-bold text-lg">
                    SA
                </div>
                <div>
                    <p class="font-bold text-lg leading-tight tracking-tight">Saung Academy</p>
                    <p class="text-xs text-emerald-200">Bimbingan Belajar &amp; Klinik Akademik</p>
                </div>
            </div>

            <h1 class="text-2xl font-bold leading-snug mt-8">
                Satu pintu untuk jadwal kelas, presensi, dan catatan belajar.
            </h1>
            <p class="text-sm text-emerald-100/90 mt-3 leading-relaxed" x-text="roles[activeRole].hint"></p>
        </div>

        <div class="mt-8 pt-6 border-t border-emerald-700/80 space-y-2.5 text-xs text-emerald-100">
            <div class="flex items-center justify-between">
                <span class="text-emerald-300">Jam Operasional</span>
                <span class="font-medium">Senin &ndash; Sabtu, 13.00 &ndash; 20.30 WIB</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-emerald-300">Akses Cepat</span>
                <span class="font-medium">Pilih peran di samping untuk masuk</span>
            </div>
        </div>
    </div>

    {{-- Sisi Kanan: Form Masuk --}}
    <div class="lg:col-span-7 p-6 sm:p-9">
        <div class="mb-5">
            <h2 class="text-xl font-bold text-slate-900">Masuk ke Akun</h2>
            <p class="text-xs text-slate-500 mt-1">Pilih jenis akun Anda, lalu lengkapi data masuk di bawah ini.</p>
        </div>

        {{-- Pemilih Peran (Termasuk Siswa) --}}
        <div class="mb-5">
            <span class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">Masuk Sebagai</span>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <template x-for="(info, key) in roles" :key="key">
                    <button type="button"
                            @click="selectRole(key, true)"
                            :class="activeRole === key
                                ? 'bg-emerald-50 border-emerald-600 text-emerald-800 font-bold shadow-2xs'
                                : 'bg-stone-50 border-stone-200 text-slate-600 hover:bg-stone-100 font-medium'"
                            class="py-2 px-3 rounded-xl border text-xs transition cursor-pointer text-center"
                            x-text="info.label">
                    </button>
                </template>
            </div>
        </div>

        @if (session('status'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5"
                       x-text="activeRole === 'student' ? 'Email atau NIS Siswa' : 'Alamat Email'"></label>
                <input
                    id="email"
                    type="text"
                    name="email"
                    x-model="email"
                    required
                    autofocus
                    autocomplete="username"
                    :placeholder="roles[activeRole].placeholder"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <input
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        x-model="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="w-full px-3.5 py-2.5 pr-16 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600"
                    >
                    <button type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-3 text-xs font-medium text-slate-500 hover:text-slate-800 cursor-pointer"
                            x-text="showPassword ? 'Sembunyikan' : 'Lihat'">
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between pt-0.5">
                <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-stone-300 text-emerald-700 focus:ring-emerald-600">
                    <span>Tetap masuk di perangkat ini</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm transition cursor-pointer">
                Masuk
            </button>
        </form>
    </div>
</div>
@endsection