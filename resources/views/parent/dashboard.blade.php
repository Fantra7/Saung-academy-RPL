<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#059669">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Saung Academy">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <title>Portal Orang Tua - Saung Academy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen"
      x-data="parentPortal({
          initialData: @js($initialData),
          initialStudentId: @js($initialStudentId),
          initialTab: @js($initialTab),
          liveStatusUrl: @js(route('parent.live-status')),
          readAllUrl: @js(route('parent.notifications.read-all')),
          csrfToken: @js(csrf_token())
      })"
      x-init="init()">

    {{-- Sticky Top App Header --}}
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-4xl mx-auto px-4 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-lg shadow-xs shrink-0">
                    S
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-slate-900 text-sm sm:text-base leading-tight truncate">Saung Academy</p>
                    <p class="text-[11px] text-slate-500 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>Live &bull; <span x-text="serverTime"></span></span>
                    </p>
                </div>
            </div>

            {{-- Desktop Navigation Tabs --}}
            <nav class="hidden md:flex items-center gap-1 bg-slate-100 p-1 rounded-xl text-xs font-semibold">
                <button type="button" @click="activeTab = 'home'"
                        :class="activeTab === 'home' ? 'bg-white text-emerald-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-lg transition cursor-pointer">
                    Beranda
                </button>
                <button type="button" @click="activeTab = 'history'"
                        :class="activeTab === 'history' ? 'bg-white text-emerald-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-lg transition cursor-pointer flex items-center gap-1.5">
                    <span>Transcript & Riwayat</span>
                    <span x-show="currentStudent && currentStudent.remedial_count > 0" x-cloak
                          class="px-1.5 py-0.5 rounded-full bg-amber-500 text-white text-[10px] leading-none"
                          x-text="currentStudent.remedial_count"></span>
                </button>
                <button type="button" @click="activeTab = 'notifications'"
                        :class="activeTab === 'notifications' ? 'bg-white text-emerald-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-lg transition cursor-pointer flex items-center gap-1.5">
                    <span>Notifikasi</span>
                    <span x-show="unreadCount > 0" x-cloak
                          class="px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px] leading-none"
                          x-text="unreadCount"></span>
                </button>
                <button type="button" @click="activeTab = 'profile'"
                        :class="activeTab === 'profile' ? 'bg-white text-emerald-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-lg transition cursor-pointer">
                    Profil
                </button>
            </nav>

            {{-- Right Actions: Refresh + Notification Bell --}}
            <div class="flex items-center gap-1.5 shrink-0">
                <button type="button" @click="fetchLiveStatus(true)" title="Perbarui Status"
                        class="p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" :class="syncing ? 'animate-spin text-emerald-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </button>

                <button type="button" @click="activeTab = 'notifications'"
                        class="relative p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span x-show="unreadCount > 0" x-cloak
                          class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center shadow-xs"
                          x-text="unreadCount > 9 ? '9+' : unreadCount"></span>
                </button>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="max-w-4xl mx-auto px-4 pt-4 pb-24 md:pb-10 space-y-5">
        @if (session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
        @endif

        <div class="rounded-3xl bg-gradient-to-r from-emerald-800 to-emerald-600 p-4 sm:p-5 text-white flex items-center justify-between gap-4 overflow-hidden">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-100">Portal Orang Tua</p>
                <h1 class="mt-1 text-lg sm:text-xl font-extrabold">Pantau belajar Ananda dengan tenang.</h1>
                <a href="{{ route('profile.edit') }}" class="mt-2 inline-flex text-xs font-semibold text-white underline decoration-white/50 underline-offset-4">Profil &amp; Foto</a>
            </div>
            <img src="{{ asset('images/saung-learning-progress.svg') }}" alt="" class="hidden sm:block w-32 rounded-2xl">
        </div>

        {{-- PWA Install Banner --}}
        <div x-show="canInstall" x-cloak
             class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3.5 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold shrink-0">S</div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-emerald-900">Pasang Saung Academy di HP</p>
                    <p class="text-[11px] text-emerald-700 truncate">Akses cepat status belajar anak dari layar utama.</p>
                </div>
            </div>
            <button type="button" @click="installPwa()"
                    class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 shrink-0 cursor-pointer">
                Pasang
            </button>
        </div>

        {{-- Child Switcher --}}
        <template x-if="students.length > 0">
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                <template x-for="student in students" :key="student.id">
                    <button type="button" @click="selectedStudentId = student.id"
                            :class="selectedStudentId === student.id
                                ? 'bg-slate-900 text-white border-slate-900 shadow-xs'
                                : 'bg-white text-slate-700 border-slate-200 hover:border-emerald-300'"
                            class="flex items-center gap-2.5 px-3.5 py-2 rounded-2xl border text-left transition shrink-0 cursor-pointer">
                        <span class="w-7 h-7 rounded-full text-xs font-bold flex items-center justify-center shrink-0"
                              :class="selectedStudentId === student.id ? 'bg-emerald-500 text-white' : 'bg-emerald-100 text-emerald-700'"
                              x-text="student.initials"></span>
                        <div>
                            <p class="text-xs font-bold leading-tight" x-text="student.nickname"></p>
                            <p class="text-[10px] opacity-75" x-text="student.education_level + (student.grade ? ' Kls ' + student.grade : '')"></p>
                        </div>
                    </button>
                </template>
            </div>
        </template>

        <template x-if="students.length === 0">
            <div class="bg-white rounded-3xl border border-slate-200 p-8 text-center">
                <p class="font-bold text-slate-900">Belum Ada Data Anak Terhubung</p>
                <p class="text-sm text-slate-500 mt-1">Akun ini belum terhubung dengan profil siswa. Hubungi Admin untuk bantuan.</p>
            </div>
        </template>

        {{-- TAB 1: BERANDA (Live Status Card + Jadwal & Kelas) --}}
        <section x-show="activeTab === 'home' && currentStudent" class="space-y-5">
            <template x-if="currentStudent">
                <div class="space-y-5">
                    {{-- LIVE STATUS CARD --}}
                    <div class="rounded-3xl p-5 sm:p-6 shadow-md transition-colors duration-300"
                         :class="{
                             'bg-gradient-to-br from-emerald-600 to-teal-600 text-white': currentStudent.live_status.state === 'active_learning',
                             'bg-gradient-to-br from-sky-600 to-blue-600 text-white': currentStudent.live_status.state === 'ready_for_pickup',
                             'bg-gradient-to-br from-slate-700 to-slate-800 text-white': currentStudent.live_status.state === 'idle'
                         }">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 text-xs font-bold">
                                <span x-show="currentStudent.live_status.state === 'active_learning'" class="w-2 h-2 rounded-full bg-emerald-200 animate-pulse"></span>
                                <span x-text="currentStudent.live_status.badge"></span>
                            </span>
                            <span class="text-xs opacity-85 font-medium" x-text="currentStudent.full_name"></span>
                        </div>

                        {{-- State: Hijau (Sedang Aktif Belajar) --}}
                        <template x-if="currentStudent.live_status.state === 'active_learning'">
                            <div class="mt-4">
                                <h2 class="text-xl sm:text-2xl font-bold leading-snug" x-text="currentStudent.live_status.course_name"></h2>
                                <p class="text-sm text-white/90 mt-1">
                                    Materi: <span class="font-semibold" x-text="currentStudent.live_status.topic"></span>
                                </p>
                                <p class="text-xs text-white/80 mt-0.5">
                                    Mentor: <span x-text="currentStudent.live_status.mentor_name"></span>
                                </p>

                                <div class="mt-5 pt-4 border-t border-white/20 grid grid-cols-2 gap-3">
                                    <div class="bg-white/10 rounded-2xl p-3">
                                        <span class="text-[11px] uppercase tracking-wider text-white/75 block">Jam Masuk</span>
                                        <span class="text-base font-bold mt-0.5 block" x-text="currentStudent.live_status.check_in_at + ' WIB'"></span>
                                    </div>
                                    <div class="bg-white/10 rounded-2xl p-3">
                                        <span class="text-[11px] uppercase tracking-wider text-white/75 block">Estimasi Selesai</span>
                                        <span class="text-base font-bold mt-0.5 block" x-text="currentStudent.live_status.estimated_end_time + ' WIB'"></span>
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{-- State: Biru (Kelas Selesai / Siap Dijemput) --}}
                        <template x-if="currentStudent.live_status.state === 'ready_for_pickup'">
                            <div class="mt-4">
                                <h2 class="text-xl sm:text-2xl font-bold leading-snug" x-text="currentStudent.live_status.course_name"></h2>
                                <p class="text-sm text-white/90 mt-1">
                                    Materi dipelajari: <span class="font-semibold" x-text="currentStudent.live_status.topic"></span>
                                </p>
                                <p class="text-xs text-white/80 mt-0.5">
                                    Mentor: <span x-text="currentStudent.live_status.mentor_name"></span>
                                </p>

                                <div class="mt-5 pt-4 border-t border-white/20 flex items-center justify-between gap-3">
                                    <div>
                                        <span class="text-[11px] uppercase tracking-wider text-white/75 block">Selesai Pukul</span>
                                        <span class="text-lg font-bold" x-text="currentStudent.live_status.check_out_at + ' WIB'"></span>
                                    </div>
                                    <span class="px-3.5 py-2 rounded-2xl bg-white text-sky-700 text-xs font-bold shadow-xs">
                                        Siap Dijemput
                                    </span>
                                </div>
                            </div>
                        </template>

                        {{-- State: Abu-abu (Tidak Ada Sesi Berlangsung) --}}
                        <template x-if="currentStudent.live_status.state === 'idle'">
                            <div class="mt-4">
                                <p class="text-sm text-white/90">Ananda sedang tidak berada dalam sesi kelas saat ini.</p>

                                <template x-if="currentStudent.live_status.next_schedule">
                                    <div class="mt-4 p-4 rounded-2xl bg-white/10 border border-white/15">
                                        <p class="text-[11px] uppercase tracking-wider text-white/75 font-semibold">Jadwal Kelas Terdekat Berikutnya</p>
                                        <p class="text-base font-bold mt-1" x-text="currentStudent.live_status.next_schedule.course_name"></p>
                                        <p class="text-xs text-white/90 mt-0.5"
                                           x-text="currentStudent.live_status.next_schedule.date_label + ' • ' + currentStudent.live_status.next_schedule.time_range"></p>
                                        <p class="text-xs text-white/75 mt-1"
                                           x-text="'Mentor: ' + currentStudent.live_status.next_schedule.mentor_name + ' • ' + currentStudent.live_status.next_schedule.topic"></p>
                                    </div>
                                </template>
                                <template x-if="!currentStudent.live_status.next_schedule">
                                    <div class="mt-4 p-3.5 rounded-2xl bg-white/10 text-xs text-white/80">
                                        Belum ada jadwal kelas yang akan datang.
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>

                    {{-- Banner Peringatan Jika Ada Rekomendasi Remedial --}}
                    <template x-if="currentStudent.remedial_count > 0">
                        <div class="rounded-3xl bg-amber-50 border border-amber-200 p-4 flex items-center justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold shrink-0">!</div>
                                <div>
                                    <p class="text-xs font-bold text-amber-950" x-text="currentStudent.remedial_count + ' Rekomendasi Sesi Remedial dari Mentor'"></p>
                                    <p class="text-xs text-amber-800 mt-0.5">Cek detail catatan capaian dan materi penguatan pada tab Transcript & Riwayat.</p>
                                </div>
                            </div>
                            <button type="button" @click="activeTab = 'history'"
                                    class="px-3 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold shrink-0 cursor-pointer">
                                Lihat Detail
                            </button>
                        </div>
                    </template>

                    {{-- Ringkasan Notifikasi Terbaru --}}
                    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
                        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                            <h3 class="font-bold text-sm text-slate-900">Aktivitas & Notifikasi Terbaru</h3>
                            <button type="button" @click="activeTab = 'notifications'"
                                    class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 cursor-pointer">
                                Lihat Semua &rarr;
                            </button>
                        </div>
                        <div class="divide-y divide-slate-100">
                            <template x-if="notifications.length === 0">
                                <div class="p-6 text-center text-xs text-slate-500">Belum ada notifikasi.</div>
                            </template>
                            <template x-for="notif in notifications.slice(0, 3)" :key="notif.id">
                                <div class="p-4 flex items-start gap-3" :class="!notif.is_read ? 'bg-emerald-50/40' : ''">
                                    <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 mt-0.5"
                                         :class="{
                                             'bg-emerald-100 text-emerald-700': notif.type === 'check_in',
                                             'bg-sky-100 text-sky-700': notif.type === 'check_out',
                                             'bg-slate-100 text-slate-600': notif.type === 'info'
                                         }">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-bold text-xs text-slate-900 truncate" x-text="notif.title"></p>
                                            <span class="text-[10px] text-slate-400 shrink-0" x-text="notif.sent_at_human"></span>
                                        </div>
                                        <p class="text-xs text-slate-600 mt-0.5" x-text="notif.message"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Kelas yang Diikuti --}}
                    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
                        <div class="px-5 py-4 border-b border-slate-100">
                            <h3 class="font-bold text-sm text-slate-900">Kelas Aktif Diikuti</h3>
                        </div>
                        <div class="divide-y divide-slate-100">
                            <template x-if="currentStudent.courses.length === 0">
                                <div class="p-6 text-center text-xs text-slate-500">Belum terdaftar di kelas aktif.</div>
                            </template>
                            <template x-for="(course, idx) in currentStudent.courses" :key="idx">
                                <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-sm text-slate-900" x-text="course.name"></p>
                                        <p class="text-xs text-slate-500" x-text="course.subject + ' • Mentor: ' + course.mentor"></p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-xl bg-slate-100 text-slate-700 text-[11px] font-semibold shrink-0"
                                          x-text="course.schedule_info"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </section>

        {{-- TAB 2: TRANSCRIPT REPORT, CAPAIAN MENTOR & RIWAYAT KEHADIRAN --}}
        <section x-show="activeTab === 'history' && currentStudent" x-cloak class="space-y-5">
            <template x-if="currentStudent">
                <div class="space-y-5">
                    {{-- Header Transcript & Tombol Cetak / Simpan PDF --}}
                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="font-bold text-base text-slate-900">Transcript Capaian Belajar</h2>
                            <p class="text-xs text-slate-500 mt-0.5" x-text="'Evaluasi materi, skor pemahaman & rekomendasi remedial untuk ' + currentStudent.full_name"></p>
                            <div class="flex flex-wrap items-center gap-2 mt-2.5">
                                <span class="px-2.5 py-1 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold"
                                      x-text="'Rata-rata Skor: ' + (currentStudent.average_score !== null ? currentStudent.average_score + ' / 100' : 'Belum ada')"></span>
                                <span x-show="currentStudent.remedial_count > 0"
                                      class="px-2.5 py-1 rounded-xl bg-amber-100 text-amber-800 border border-amber-300 text-xs font-bold"
                                      x-text="currentStudent.remedial_count + ' Rekomendasi Remedial'"></span>
                            </div>
                        </div>

                        <a :href="currentStudent.transcript_url" target="_blank"
                           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            <span>Cetak / Simpan PDF Transcript Report</span>
                        </a>
                    </div>

                    {{-- Daftar Catatan Capaian & Evaluasi Mentor --}}
                    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
                        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-sm text-slate-900">Catatan Capaian Mentor per Pertemuan</h3>
                                <p class="text-xs text-slate-500">Laporan materi yang dikuasai dan tindak lanjut belajar</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold"
                                  x-text="currentStudent.transcript_notes.length + ' Laporan'"></span>
                        </div>

                        <div class="divide-y divide-slate-100">
                            <template x-if="currentStudent.transcript_notes.length === 0">
                                <div class="p-8 text-center text-sm text-slate-500">
                                    Mentor belum membagikan catatan belajar untuk siswa ini.
                                </div>
                            </template>

                            <template x-for="note in currentStudent.transcript_notes" :key="note.id">
                                <div class="p-4 sm:px-5 space-y-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="text-xs font-bold text-emerald-700" x-text="note.date"></span>
                                                <span class="text-[11px] text-slate-400">&bull;</span>
                                                <span class="text-xs font-semibold text-slate-700" x-text="note.subject_name"></span>
                                            </div>
                                            <p class="font-bold text-sm text-slate-900 mt-0.5" x-text="note.course_name"></p>
                                            <p class="text-[11px] text-slate-500" x-text="'Topik: ' + note.topic + ' • Mentor: ' + note.mentor_name"></p>
                                        </div>

                                        <div class="flex flex-col items-end gap-1.5 shrink-0">
                                            <span class="px-2.5 py-1 rounded-xl text-xs font-bold"
                                                  :class="note.skor_pemahaman >= 75 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                                                  x-text="'Skor: ' + note.skor_pemahaman + '/100'"></span>

                                            <span x-show="note.need_remedial"
                                                  class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-400/30 text-amber-900 border border-amber-400">
                                                &#9888; Rekomendasi Remedial
                                            </span>
                                        </div>
                                    </div>

                                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-2 text-xs">
                                        <div>
                                            <span class="font-bold text-slate-700 block">Materi yang Dikuasai:</span>
                                            <p class="text-slate-600 mt-0.5 leading-relaxed" x-text="note.materi_dikuasai"></p>
                                        </div>
                                        <template x-if="note.area_perbaikan">
                                            <div class="pt-1.5 border-t border-slate-200/70">
                                                <span class="font-bold text-slate-700 block">Area Perbaikan / Latihan Lanjutan:</span>
                                                <p class="text-slate-600 mt-0.5 leading-relaxed" x-text="note.area_perbaikan"></p>
                                            </div>
                                        </template>
                                    </div>

                                    <template x-if="note.need_remedial">
                                        <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-300 text-xs text-amber-950">
                                            <p class="font-bold flex items-center gap-1.5">
                                                <span>&#9888; Tindak Lanjut Sesi Remedial</span>
                                            </p>
                                            <p class="mt-1 text-amber-900 leading-relaxed"
                                               x-text="note.remedial_note || 'Disarankan mengikuti sesi penguatan materi tambahan bersama mentor.'"></p>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Log Kehadiran QR --}}
                    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
                        <div class="px-5 py-4 border-b border-slate-100">
                            <h3 class="font-bold text-sm text-slate-900">Log Kehadiran QR</h3>
                            <p class="text-xs text-slate-500">Riwayat jam masuk dan pulang kelas</p>
                        </div>

                        <div class="divide-y divide-slate-100">
                            <template x-if="currentStudent.history.length === 0">
                                <div class="p-6 text-center text-xs text-slate-500">
                                    Belum ada riwayat presensi.
                                </div>
                            </template>

                            <template x-for="item in currentStudent.history" :key="item.id">
                                <div class="p-4 sm:px-5 space-y-2">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="text-xs font-bold text-emerald-700" x-text="item.date"></span>
                                                <span class="text-[11px] text-slate-400">&bull;</span>
                                                <span class="text-xs font-semibold text-slate-700" x-text="item.subject_name"></span>
                                            </div>
                                            <p class="font-bold text-sm text-slate-900 mt-0.5" x-text="item.course_name"></p>
                                        </div>

                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase shrink-0"
                                              :class="{
                                                  'bg-emerald-100 text-emerald-700': item.status === 'present',
                                                  'bg-amber-100 text-amber-700': item.status === 'late',
                                                  'bg-sky-100 text-sky-700': item.status === 'excused'
                                              }"
                                              x-text="item.status === 'present' ? 'Hadir' : (item.status === 'late' ? 'Terlambat' : 'Izin')"></span>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500 pt-0.5">
                                        <span>Check-In: <strong class="text-slate-800" x-text="item.check_in_at ? item.check_in_at + ' WIB' : '-'"></strong></span>
                                        <span>Check-Out: <strong class="text-slate-800" x-text="item.check_out_at ? item.check_out_at + ' WIB' : '-'"></strong></span>
                                        <span class="ml-auto text-[11px] text-slate-400" x-text="'Mentor: ' + item.mentor_name"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </section>

        {{-- TAB 3: PUSAT NOTIFIKASI --}}
        <section x-show="activeTab === 'notifications'" x-cloak class="space-y-4">
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-base text-slate-900">Pusat Notifikasi</h2>
                        <p class="text-xs text-slate-500">
                            <span x-text="unreadCount"></span> notifikasi belum dibaca
                        </p>
                    </div>
                    <button type="button" x-show="unreadCount > 0" @click="markAllRead()"
                            class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold transition cursor-pointer">
                        Tandai Semua Dibaca
                    </button>
                </div>

                <div class="divide-y divide-slate-100">
                    <template x-if="notifications.length === 0">
                        <div class="p-8 text-center text-sm text-slate-500">
                            Belum ada notifikasi masuk.
                        </div>
                    </template>

                    <template x-for="notif in notifications" :key="notif.id">
                        <div class="p-4 sm:px-5 transition" :class="!notif.is_read ? 'bg-emerald-50/50' : 'bg-white'">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3 min-w-0">
                                    <span class="mt-1.5 w-2.5 h-2.5 rounded-full shrink-0"
                                          :class="!notif.is_read ? 'bg-emerald-500' : 'bg-slate-200'"></span>
                                    <div class="min-w-0">
                                        <p class="font-bold text-sm text-slate-900" x-text="notif.title"></p>
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed" x-text="notif.message"></p>
                                        <p class="text-[11px] text-slate-400 mt-1.5" x-text="notif.sent_at_formatted + ' (' + notif.sent_at_human + ')'"></p>
                                    </div>
                                </div>

                                <button type="button" x-show="!notif.is_read" @click="markRead(notif)"
                                        class="px-2.5 py-1.5 rounded-xl bg-white border border-emerald-200 text-emerald-700 hover:bg-emerald-50 text-[11px] font-semibold shrink-0 transition cursor-pointer">
                                    Tandai Dibaca
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        {{-- TAB 4: PROFIL & AKSES CEPAT --}}
        <section x-show="activeTab === 'profile'" x-cloak class="space-y-4">
            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
                <div class="flex items-center gap-3.5">
                    @if (auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" alt="Foto profil {{ auth()->user()->name }}" class="w-12 h-12 rounded-full object-cover shrink-0">
                    @else
                        <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 font-bold text-lg flex items-center justify-center shrink-0">
                            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <h2 class="font-bold text-slate-900">{{ $guardian?->full_name ?? auth()->user()->name }}</h2>
                        <p class="text-xs text-slate-500">{{ $guardian?->relationship ?? 'Wali' }} &bull; {{ $guardian?->phone ?? auth()->user()->phone }}</p>
                        <p class="text-xs text-slate-400">{{ auth()->user()->email }}</p>
                        <a href="{{ route('profile.edit') }}" class="inline-block mt-1 text-xs font-semibold text-emerald-700 hover:text-emerald-800">Profil &amp; Foto</a>
                    </div>
                </div>
            </div>

            <template x-if="currentStudent">
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs flex items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-sm text-slate-900">Transcript Report Siswa (PDF)</p>
                        <p class="text-xs text-slate-500 mt-0.5" x-text="'Unduh atau cetak rapor perkembangan ' + currentStudent.full_name"></p>
                    </div>
                    <a :href="currentStudent.transcript_url" target="_blank"
                       class="px-3.5 py-2 rounded-xl bg-slate-900 text-white hover:bg-slate-800 text-xs font-semibold shrink-0 transition">
                        Cetak PDF
                    </a>
                </div>
            </template>

            <template x-if="currentStudent && currentStudent.quick_check_url">
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs flex items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-sm text-slate-900">Tautan Kartu QR Anak</p>
                        <p class="text-xs text-slate-500 mt-0.5" x-text="'Halaman cek cepat untuk ' + currentStudent.full_name"></p>
                    </div>
                    <a :href="currentStudent.quick_check_url"
                       class="px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold shrink-0 transition">
                        Buka Link
                    </a>
                </div>
            </template>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full py-3 px-4 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-sm transition cursor-pointer">
                    Keluar dari Akun
                </button>
            </form>
        </section>
    </main>

    <footer class="no-print border-t border-slate-200 bg-white py-4 mb-16 md:mb-0">
        <div class="max-w-4xl mx-auto px-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-500">
            <nav class="flex flex-wrap items-center gap-x-4 gap-y-2 font-semibold">
                <a href="{{ route('parent.dashboard') }}" class="hover:text-emerald-700">Dashboard</a>
                <a href="{{ route('profile.edit') }}" class="hover:text-emerald-700">Profil &amp; Foto</a>
                <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda Utama</a>
            </nav>
            <div x-data="{ date: '', time: '', updateClock() { const now = new Date(); this.date = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' }).format(now); this.time = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }).format(now); } }" x-init="updateClock(); setInterval(() => updateClock(), 1000)" class="sm:text-right">
                <span x-text="date"></span> &bull; <span x-text="time"></span> WIB
            </div>
        </div>
    </footer>

    {{-- Mobile Bottom Navigation Bar --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200">
        <div class="grid grid-cols-4 h-16 max-w-md mx-auto text-[11px] font-semibold">
            <button type="button" @click="activeTab = 'home'"
                    :class="activeTab === 'home' ? 'text-emerald-600' : 'text-slate-500'"
                    class="flex flex-col items-center justify-center gap-1 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Beranda</span>
            </button>

            <button type="button" @click="activeTab = 'history'"
                    :class="activeTab === 'history' ? 'text-emerald-600' : 'text-slate-500'"
                    class="relative flex flex-col items-center justify-center gap-1 cursor-pointer">
                <div class="relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span x-show="currentStudent && currentStudent.remedial_count > 0" x-cloak
                          class="absolute -top-1 -right-2 min-w-[16px] h-[16px] px-1 rounded-full bg-amber-500 text-white text-[9px] font-bold flex items-center justify-center"
                          x-text="currentStudent.remedial_count"></span>
                </div>
                <span>Transcript</span>
            </button>

            <button type="button" @click="activeTab = 'notifications'"
                    :class="activeTab === 'notifications' ? 'text-emerald-600' : 'text-slate-500'"
                    class="relative flex flex-col items-center justify-center gap-1 cursor-pointer">
                <div class="relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span x-show="unreadCount > 0" x-cloak
                          class="absolute -top-1 -right-2 min-w-[16px] h-[16px] px-1 rounded-full bg-rose-500 text-white text-[9px] font-bold flex items-center justify-center"
                          x-text="unreadCount > 9 ? '9+' : unreadCount"></span>
                </div>
                <span>Notifikasi</span>
            </button>

            <button type="button" @click="activeTab = 'profile'"
                    :class="activeTab === 'profile' ? 'text-emerald-600' : 'text-slate-500'"
                    class="flex flex-col items-center justify-center gap-1 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Profil</span>
            </button>
        </div>
    </nav>

    <script>
        function parentPortal(config) {
            return {
                activeTab: config.initialTab || 'home',
                students: config.initialData.students || [],
                notifications: config.initialData.notifications || [],
                unreadCount: config.initialData.unread_count || 0,
                serverTime: config.initialData.server_time || '',
                selectedStudentId: config.initialStudentId,
                syncing: false,
                pollTimer: null,
                deferredInstallPrompt: null,
                canInstall: false,

                get currentStudent() {
                    if (this.students.length === 0) return null;
                    return this.students.find(s => s.id === this.selectedStudentId) || this.students[0];
                },

                init() {
                    if ('serviceWorker' in navigator) {
                        navigator.serviceWorker.register('/sw.js').catch(() => {});
                    }

                    window.addEventListener('beforeinstallprompt', (e) => {
                        e.preventDefault();
                        this.deferredInstallPrompt = e;
                        this.canInstall = true;
                    });

                    this.pollTimer = setInterval(() => {
                        if (!document.hidden) {
                            this.fetchLiveStatus(false);
                        }
                    }, 20000);
                },

                async installPwa() {
                    if (!this.deferredInstallPrompt) return;
                    this.deferredInstallPrompt.prompt();
                    await this.deferredInstallPrompt.userChoice;
                    this.deferredInstallPrompt = null;
                    this.canInstall = false;
                },

                async fetchLiveStatus(showSpinner = false) {
                    if (showSpinner) this.syncing = true;
                    try {
                        const res = await fetch(config.liveStatusUrl, {
                            headers: { 'Accept': 'application/json' }
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        this.students = data.students || [];
                        this.notifications = data.notifications || [];
                        this.unreadCount = data.unread_count || 0;
                        this.serverTime = data.server_time || '';
                    } catch (_) {
                    } finally {
                        this.syncing = false;
                    }
                },

                async markRead(notif) {
                    if (notif.is_read) return;
                    try {
                        const res = await fetch(`/parent/notifications/${notif.id}/read`, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': config.csrfToken
                            }
                        });
                        if (res.ok) {
                            const data = await res.json();
                            notif.is_read = true;
                            this.unreadCount = data.unread_count;
                        }
                    } catch (_) {}
                },

                async markAllRead() {
                    try {
                        const res = await fetch(config.readAllUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': config.csrfToken
                            }
                        });
                        if (res.ok) {
                            this.notifications.forEach(n => n.is_read = true);
                            this.unreadCount = 0;
                        }
                    } catch (_) {}
                }
            };
        }
    </script>
</body>
</html>
