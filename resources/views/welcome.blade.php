<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#047857">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Saung Academy">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <title>Saung Academy — Bimbingan Belajar &amp; Ruang Pendampingan Siswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50/50 text-slate-800 antialiased"
      x-data="{
          mobileMenuOpen: false,
          qrModalOpen: false,
          qrInput: '',
          selectedLevel: 'Semua',
          goCheckQr() {
              let code = this.qrInput.trim();
              if (!code) return;
              const match = code.match(/([0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12})/i);
              if (match) code = match[1];
              window.location.href = '/cek-siswa/' + encodeURIComponent(code);
          }
      }">

    @php
        $user = auth()->user();
        $dashboardRoute = match ($user?->role) {
            'admin' => route('admin.dashboard'),
            'mentor' => route('mentor.dashboard'),
            'parent' => route('parent.dashboard'),
            'student' => route('student.dashboard'),
            default => route('login'),
        };
        $roleLabel = match ($user?->role) {
            'admin' => 'Admin',
            'mentor' => 'Mentor',
            'parent' => 'Orang Tua',
            'student' => 'Siswa',
            default => 'Akun',
        };
    @endphp

    {{-- Navbar --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-xl bg-emerald-700 text-white flex items-center justify-center font-bold text-sm shadow-2xs">
                    SA
                </div>
                <div>
                    <span class="font-bold text-slate-900 text-base tracking-tight block leading-none">Saung Academy</span>
                    <span class="text-[11px] font-medium text-emerald-700">Bimbingan Belajar &amp; Klinik Akademik</span>
                </div>
            </a>

            {{-- Desktop Nav Links --}}
            <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-600">
                <a href="#tentang" class="hover:text-emerald-700 transition">Tentang Kami</a>
                <a href="#program" class="hover:text-emerald-700 transition">Program &amp; Kelas</a>
                <a href="#cara-kerja" class="hover:text-emerald-700 transition">Alur Presensi</a>
            </nav>

            {{-- Desktop Right Actions --}}
            <div class="hidden md:flex items-center gap-2.5 shrink-0">
                <button type="button" @click="qrModalOpen = true"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-slate-700 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800 text-xs font-semibold transition cursor-pointer">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                    </svg>
                    Cek Kartu QR
                </button>

                @auth
                    <a href="{{ $dashboardRoute }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition">
                        Ruang {{ $roleLabel }} &rarr;
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-3 py-2 rounded-xl border border-stone-200 hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 text-slate-600 text-xs font-semibold transition cursor-pointer">
                            Ganti Akun
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition">
                        Login
                    </a>
                @endauth
            </div>

            {{-- Mobile Actions --}}
            <div class="flex md:hidden items-center gap-2">
                <button type="button" @click="qrModalOpen = true"
                        class="px-2.5 py-1.5 rounded-xl bg-stone-100 text-slate-700 border border-stone-200 text-xs font-semibold cursor-pointer">
                    Cek QR
                </button>
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                        class="p-2 rounded-xl text-slate-600 hover:bg-stone-100 cursor-pointer" aria-label="Buka Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Dropdown Menu --}}
        <div x-show="mobileMenuOpen" x-cloak x-transition class="md:hidden border-t border-stone-200 bg-white px-4 py-3 space-y-2">
            <a href="#tentang" @click="mobileMenuOpen = false" class="block py-2 text-sm font-medium text-slate-700">Tentang Kami</a>
            <a href="#program" @click="mobileMenuOpen = false" class="block py-2 text-sm font-medium text-slate-700">Program &amp; Kelas</a>
            <a href="#cara-kerja" @click="mobileMenuOpen = false" class="block py-2 text-sm font-medium text-slate-700">Alur Presensi</a>
            <div class="pt-2 border-t border-stone-100 space-y-2">
                @auth
                    <a href="{{ $dashboardRoute }}" class="block w-full text-center py-2.5 rounded-xl bg-emerald-700 text-white text-sm font-semibold">
                        Buka Ruang {{ $roleLabel }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-center py-2 rounded-xl bg-stone-100 text-slate-700 text-xs font-semibold">
                            Keluar / Ganti Akun
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center py-2.5 rounded-xl bg-emerald-700 text-white text-sm font-semibold">
                        Masuk Akun
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-stone-100/90 via-white to-white pt-12 pb-16 sm:pt-16 sm:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                        Kelas TK, SD, SMP &amp; SMA/SMK
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Belajar Lebih Terarah,
                        <span class="text-emerald-700">Kehadiran Anak Terpantau Jelas.</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        Saung Academy mendampingi siswa jenjang TK/SD, SMP, hingga SMA/SMK dengan biaya yang ramah di kantong. Setiap siswa dibekali Kartu QR sehingga orang tua langsung tahu kapan anak tiba, materi apa yang dipelajari, dan kapan waktunya dijemput.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="#program"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm sm:text-base transition">
                            Lihat Daftar Kelas
                        </a>
                    </div>

                    {{-- Quick Stats --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-5 border-t border-stone-200/80 max-w-xl">
                        <div>
                            <p class="text-2xl font-extrabold text-slate-900">{{ $stats['subjects'] }}</p>
                            <p class="text-xs text-slate-500 font-medium">Mata Pelajaran</p>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-900">{{ $stats['courses'] }}</p>
                            <p class="text-xs text-slate-500 font-medium">Kelas Berjalan</p>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-900">{{ $stats['mentors'] }}</p>
                            <p class="text-xs text-slate-500 font-medium">Mentor Aktif</p>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-emerald-700">Rp50rb</p>
                            <p class="text-xs text-slate-500 font-medium">Mulai per Pertemuan</p>
                        </div>
                    </div>
                </div>

                {{-- Pratinjau Kartu Status Orang Tua --}}
                <div class="lg:col-span-5">
                    <img src="{{ asset('images/saung-classroom.svg') }}" alt="Ilustrasi suasana belajar bersama mentor di Saung Academy" class="w-full max-w-md mx-auto mb-5 rounded-3xl border border-emerald-100 shadow-sm">
                    <div class="bg-white rounded-3xl border border-stone-200 shadow-lg p-5 sm:p-6 max-w-md mx-auto">
                        <div class="flex items-center justify-between pb-4 border-b border-stone-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-emerald-700 text-white flex items-center justify-center font-bold text-xs">SA</div>
                                <div>
                                    <p class="text-xs font-bold text-slate-900">Kabar Kelas Anak</p>
                                    <p class="text-[11px] text-slate-500">Tampilan Portal Orang Tua</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">Terbaru</span>
                        </div>

                        <div class="mt-4 rounded-2xl bg-emerald-700 p-4 text-white">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/15 text-[11px] font-semibold">
                                <span class="w-2 h-2 rounded-full bg-emerald-300"></span>
                                Sedang di Kelas
                            </span>
                            <p class="font-bold text-base mt-2.5">Matematika SD &amp; Dasar Pemrograman</p>
                            <p class="text-xs text-emerald-100 mt-0.5">Topik: Operasi Pecahan &amp; Layout Web</p>
                            <div class="mt-3 pt-2.5 border-t border-white/15 flex items-center justify-between text-xs">
                                <span>Tiba: <strong>08:55 WIB</strong></span>
                                <span>Pulang: <strong>10:30 WIB</strong></span>
                            </div>
                        </div>

                        <div class="mt-3 rounded-2xl bg-stone-50 border border-stone-200/80 p-3.5 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-900">Pemberitahuan Masuk &amp; Pulang</p>
                                <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">
                                    Orang tua menerima kabar otomatis saat kartu dipindai masuk dan ketika sesi selesai untuk penjemputan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Tentang Saung Academy --}}
    <section id="tentang" class="py-14 sm:py-20 bg-white border-t border-stone-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Tentang Kami</span>
                <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">Suasana Belajar Nyaman dengan Biaya Terjangkau</h2>
                <p class="mt-3 text-sm sm:text-base text-slate-600">
                    Kami menjaga kelompok belajar tetap kondusif agar setiap siswa leluasa bertanya, sementara orang tua tetap tenang memantau kehadiran dari rumah.
                </p>
            </div>

            <div class="max-w-3xl mx-auto mb-10 rounded-3xl overflow-hidden border border-emerald-100 shadow-sm">
                <img src="{{ asset('images/saung-learning-progress.svg') }}" alt="Ilustrasi perkembangan belajar siswa yang dapat dipantau orang tua" class="w-full h-auto">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 rounded-3xl bg-stone-50 border border-stone-200/80">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900">Biaya Ramah &amp; Subsidi</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Biaya belajar mulai dari <strong>Rp50.000</strong> per pertemuan, dilengkapi opsi keringanan biaya bagi siswa yang membutuhkan dukungan pendidikan.
                    </p>
                </div>

                <div class="p-6 rounded-3xl bg-stone-50 border border-stone-200/80">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900">Materi Sesuai Jenjang</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Pendampingan mencakup jenjang <strong>TK, SD, SMP, hingga SMA/SMK</strong> untuk pelajaran sekolah maupun kelas praktik komputer dan pemrograman.
                    </p>
                </div>

                <div class="p-6 rounded-3xl bg-stone-50 border border-stone-200/80">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900">Catatan Belajar &amp; Presensi QR</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Setiap siswa memegang <strong>Kartu QR pribadi</strong>. Riwayat hadir, skor pemahaman, hingga saran latihan tambahan bisa dilihat langsung oleh siswa dan wali.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Daftar Program & Kelas --}}
    <section id="program" class="py-14 sm:py-20 bg-stone-50 border-t border-stone-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Program &amp; Kelas</span>
                    <h2 class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-slate-900">Pilihan Kelas Sesuai Jenjang Sekolah</h2>
                    <p class="mt-2 text-sm text-slate-600">
                        Pilih jenjang untuk melihat kelas yang sesuai.
                    </p>
                </div>

                {{-- Filter Jenjang --}}
                <div class="flex flex-wrap items-center gap-1.5 bg-white p-1.5 rounded-2xl border border-stone-200 w-fit">
                    @foreach ($educationLevels as $lvl)
                        <button type="button" @click="selectedLevel = @js($lvl)"
                                :class="selectedLevel === @js($lvl) ? 'bg-emerald-700 text-white shadow-2xs' : 'text-slate-600 hover:bg-stone-100'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer">
                            {{ $lvl }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Info Banner Keringanan Biaya --}}
            <div class="mb-8 rounded-2xl bg-emerald-800 text-white p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="p-2 rounded-xl bg-white/15 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <div>
                        <p class="font-bold text-sm sm:text-base">Keringanan Biaya &amp; Beasiswa Pendampingan</p>
                        <p class="text-xs sm:text-sm text-emerald-100 mt-0.5">
                            Biaya mulai dari Rp50.000/pertemuan. Orang tua dapat mengajukan program keringanan biaya langsung melalui admin saung.
                        </p>
                    </div>
                </div>
                <a href="#kontak" class="px-4 py-2 rounded-xl bg-white text-emerald-800 font-bold text-xs sm:text-sm hover:bg-emerald-50 transition shrink-0 text-center">
                    Hubungi Admin
                </a>
            </div>

            {{-- Grid Kelas --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($courses as $course)
                    <div x-show="selectedLevel === 'Semua' || selectedLevel === @js($course->education_level)"
                         class="bg-white rounded-3xl border border-stone-200 p-6 flex flex-col justify-between shadow-2xs hover:border-emerald-300 transition">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-semibold">
                                    {{ $course->subject->name }}
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-stone-100 text-slate-700 text-xs font-semibold">
                                    {{ $course->education_level }}
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-slate-900">{{ $course->name }}</h3>
                            @if ($course->subject->description)
                                <p class="text-xs text-slate-500 mt-1.5 line-clamp-2">{{ $course->subject->description }}</p>
                            @endif

                            <div class="mt-4 pt-4 border-t border-stone-100 space-y-2 text-xs text-slate-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span>Mentor: <strong class="text-slate-800">{{ $course->mentor->full_name }}</strong></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>{{ $course->schedule_info ?: 'Jadwal menyesuaikan' }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 0 012-2h2a2 2 0 012 2"/></svg>
                                    <span>{{ $course->total_sessions }} Pertemuan &bull; {{ $course->enrollments_count }} Siswa Aktif</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Biaya per Sesi</span>
                                <span class="text-lg font-extrabold text-emerald-700">
                                    Rp {{ number_format($course->price, 0, ',', '.') }}
                                </span>
                            </div>
                            <a href="{{ auth()->check() ? $dashboardRoute : route('login') }}"
                               class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
                                {{ auth()->check() ? 'Buka Ruang ' . $roleLabel : 'Masuk Kelas' }}
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-3xl border border-stone-200 p-10 text-center text-sm text-slate-500">
                        Kelas akan muncul di sini setelah tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Alur Presensi & Kabar Belajar (3 Langkah) --}}
    <section id="cara-kerja" class="py-14 sm:py-20 bg-white border-t border-stone-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Alur Presensi</span>
                <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">Dari Pintu Masuk Sampai Waktu Jemput</h2>
                <p class="mt-3 text-sm sm:text-base text-slate-600">
                    Pencatatan kehadiran dibuat ringkas agar jam belajar tidak terpotong urusan administrasi.
                </p>
            </div>

            <div class="max-w-xl mx-auto mb-8">
                <img src="{{ asset('images/saung-qr-attendance.svg') }}" alt="Ilustrasi kartu QR siswa yang dipindai untuk mencatat presensi" class="w-full h-auto rounded-3xl border border-stone-200 shadow-sm">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative">
                {{-- Step 1 --}}
                <div class="p-6 rounded-3xl bg-stone-50 border border-stone-200/80">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-9 h-9 rounded-xl bg-emerald-700 text-white font-bold text-sm flex items-center justify-center">
                            1
                        </span>
                        <svg class="w-6 h-6 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900">Pindai Kartu QR saat Tiba</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Siswa menunjukkan Kartu ID fisik atau kode QR dari akun siswanya untuk dipindai mentor saat masuk ruang belajar.
                    </p>
                </div>

                {{-- Step 2 --}}
                <div class="p-6 rounded-3xl bg-stone-50 border border-stone-200/80">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-9 h-9 rounded-xl bg-emerald-700 text-white font-bold text-sm flex items-center justify-center">
                            2
                        </span>
                        <svg class="w-6 h-6 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900">Mentor Isi Materi &amp; Evaluasi</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Selama atau setelah sesi, mentor mencatat materi yang dibahas, skor pemahaman siswa, serta jadwal klinik penguatan bila diperlukan.
                    </p>
                </div>

                {{-- Step 3 --}}
                <div class="p-6 rounded-3xl bg-stone-50 border border-stone-200/80">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-9 h-9 rounded-xl bg-emerald-700 text-white font-bold text-sm flex items-center justify-center">
                            3
                        </span>
                        <svg class="w-6 h-6 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900">Kabar Pulang &amp; Rapor ke Orang Tua</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Begitu kelas ditutup, status di akun orang tua berubah menjadi siap dijemput dan catatan evaluasi tersimpan di halaman rapor.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer id="kontak" class="bg-slate-900 text-slate-300 pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pb-10 border-b border-slate-800">
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-700 text-white flex items-center justify-center font-bold text-sm">SA</div>
                        <div>
                            <span class="font-bold text-white text-base block leading-none">Saung Academy</span>
                            <span class="text-[11px] text-emerald-400">Belajar Nyaman, Terpantau Aman</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed max-w-sm">
                        Bimbingan belajar untuk TK hingga SMA/SMK, lengkap dengan presensi QR dan kabar belajar untuk orang tua.
                    </p>
                    <p class="mt-4 text-xs text-slate-400">Senin–Sabtu, 08.00–20.00 WIB</p>
                    <a href="mailto:info@saungacademy.id" class="mt-1 inline-block text-xs text-emerald-300 hover:text-emerald-200">info@saungacademy.id</a>
                </div>

                <div>
                    <h4 class="font-bold text-white text-sm mb-3">Navigasi Cepat</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="#tentang" class="hover:text-emerald-300 transition">Tentang Kami</a></li>
                        <li><a href="#program" class="hover:text-emerald-300 transition">Program &amp; Kelas</a></li>
                        <li><a href="#cara-kerja" class="hover:text-emerald-300 transition">Alur Presensi</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-white text-sm mb-3">Akses Portal</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="{{ route('login') }}" class="hover:text-emerald-300 transition">Login Portal</a></li>
                        <li><button type="button" @click="qrModalOpen = true" class="hover:text-emerald-300 transition cursor-pointer">Cek Kartu QR</button></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-white text-sm mb-3">Layanan Cepat</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="mailto:info@saungacademy.id" class="hover:text-emerald-300 transition">Hubungi Saung Academy</a></li>
                        <li><button type="button" @click="window.scrollTo({ top: 0, behavior: 'smooth' })" class="hover:text-emerald-300 transition">Kembali ke Atas ↑</button></li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} Saung Academy &mdash; Tim Zingiber</p>
                <span>Belajar Nyaman, Terpantau Aman</span>
            </div>
        </div>
    </footer>

    {{-- Modal Cek Kartu QR Cepat --}}
    <div x-show="qrModalOpen" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="qrModalOpen = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-bold text-slate-900">Cek Kartu QR Siswa</h3>
                <button type="button" @click="qrModalOpen = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <p class="text-xs text-slate-500 mb-4 leading-relaxed">
                Masukkan kode kartu siswa untuk melihat status kelas terkini, atau pindai langsung QR Code pada kartu menggunakan kamera ponsel.
            </p>
            <form @submit.prevent="goCheckQr()" class="space-y-3">
                <input type="text" x-model="qrInput" required placeholder="Masukkan kode kartu siswa"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                <div class="flex items-center justify-end gap-2">
                    <button type="button" @click="qrModalOpen = false"
                            class="px-4 py-2 rounded-xl bg-stone-100 text-slate-700 text-xs font-semibold hover:bg-stone-200 cursor-pointer">
                        Tutup
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800 cursor-pointer">
                        Cek Status
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
    </script>
</body>
</html>
