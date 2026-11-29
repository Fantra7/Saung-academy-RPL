<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#059669">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Saung Academy">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <title>Cek Status Siswa - Saung Academy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-20">
        <div class="max-w-md mx-auto px-4 h-14 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-base">
                    S
                </div>
                <div>
                    <p class="font-bold text-sm text-slate-900 leading-none">Saung Academy</p>
                    <p class="text-[11px] text-emerald-600 font-medium">Cek Status Cepat QR</p>
                </div>
            </div>

            @auth
                <a href="{{ url('/') }}" class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                    Masuk
                </a>
            @endauth
        </div>
    </header>

    <main class="flex-1 max-w-md w-full mx-auto px-4 py-5 space-y-4">
        @if (! $found || $inactiveCard)
            <div class="bg-white rounded-3xl border border-rose-200 p-6 text-center shadow-xs">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mb-3">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
                    </svg>
                </div>
                <h1 class="text-lg font-bold text-slate-900">
                    {{ $inactiveCard ? 'Kartu Tidak Aktif' : 'QR Code Tidak Dikenali' }}
                </h1>
                <p class="text-sm text-slate-600 mt-1.5">{{ $reason }}</p>
                <a href="{{ route('login') }}"
                   class="mt-5 inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold">
                    Masuk ke Portal
                </a>
            </div>
        @else
            {{-- Ringkasan Identitas Aman (Privasi Terjaga) --}}
            <div class="bg-white rounded-3xl border border-slate-200 p-4 flex items-center gap-3.5 shadow-xs">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 font-bold text-lg flex items-center justify-center shrink-0">
                    {{ $initials }}
                </div>
                <div class="min-w-0 flex-1">
                    <h1 class="font-bold text-slate-900 text-base truncate">{{ $displayName }}</h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        NIS: {{ $maskedNis }} &bull; {{ $educationLevel }} {{ $grade ? 'Kelas '.$grade : '' }}
                    </p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold shrink-0">
                    Aktif
                </span>
            </div>

            {{-- Live Status Card --}}
            @php
                $state = $liveStatus['state'];
                $cardClasses = match ($state) {
                    'active_learning' => 'bg-gradient-to-br from-emerald-600 to-teal-600 text-white',
                    'ready_for_pickup' => 'bg-gradient-to-br from-sky-600 to-blue-600 text-white',
                    default => 'bg-slate-800 text-white',
                };
            @endphp
            <div class="rounded-3xl p-5 shadow-md {{ $cardClasses }}">
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 text-xs font-bold">
                        @if ($state === 'active_learning')
                            <span class="w-2 h-2 rounded-full bg-emerald-200 animate-pulse"></span>
                        @endif
                        {{ $liveStatus['badge'] }}
                    </span>
                    <span class="text-xs opacity-80">{{ now()->translatedFormat('d M Y') }}</span>
                </div>

                @if ($state === 'active_learning')
                    <h2 class="text-xl font-bold mt-4">{{ $liveStatus['course_name'] }}</h2>
                    <p class="text-sm opacity-90 mt-1">Materi: {{ $liveStatus['topic'] }}</p>
                    <p class="text-xs opacity-80 mt-0.5">Mentor: {{ $liveStatus['mentor_name'] }}</p>

                    <div class="mt-4 pt-3 border-t border-white/20 grid grid-cols-2 gap-3 text-xs">
                        <div>
                            <span class="opacity-75 block">Jam Masuk</span>
                            <span class="font-bold text-sm">{{ $liveStatus['check_in_at'] }} WIB</span>
                        </div>
                        <div>
                            <span class="opacity-75 block">Estimasi Selesai</span>
                            <span class="font-bold text-sm">{{ $liveStatus['estimated_end_time'] }} WIB</span>
                        </div>
                    </div>
                @elseif ($state === 'ready_for_pickup')
                    <h2 class="text-xl font-bold mt-4">{{ $liveStatus['course_name'] }}</h2>
                    <p class="text-sm opacity-90 mt-1">Materi: {{ $liveStatus['topic'] }}</p>
                    <div class="mt-4 pt-3 border-t border-white/20 flex items-center justify-between">
                        <div>
                            <span class="text-xs opacity-75 block">Selesai Pukul</span>
                            <span class="font-bold text-base">{{ $liveStatus['check_out_at'] }} WIB</span>
                        </div>
                        <span class="px-3 py-1.5 rounded-xl bg-white/20 text-xs font-semibold">
                            Siap Dijemput
                        </span>
                    </div>
                @else
                    <p class="text-sm opacity-85 mt-3">Saat ini belum ada sesi belajar yang berlangsung.</p>
                    @if ($liveStatus['next_schedule'])
                        <div class="mt-4 p-3.5 rounded-2xl bg-white/10 text-xs space-y-1">
                            <p class="uppercase tracking-wider text-[10px] opacity-75 font-semibold">Jadwal Terdekat Berikutnya</p>
                            <p class="font-bold text-sm">{{ $liveStatus['next_schedule']['course_name'] }}</p>
                            <p class="opacity-90">{{ $liveStatus['next_schedule']['date_label'] }} &bull; {{ $liveStatus['next_schedule']['time_range'] }}</p>
                        </div>
                    @endif
                @endif
            </div>

            {{-- Jadwal Kelas Terdaftar --}}
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
                <div class="px-4 py-3.5 border-b border-slate-100">
                    <h2 class="font-bold text-sm text-slate-900">Jadwal Belajar Terdaftar</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($schedules as $item)
                        <div class="px-4 py-3">
                            <p class="font-semibold text-sm text-slate-900">{{ $item['course_name'] }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $item['subject_name'] }} &bull; {{ $item['schedule_info'] }}</p>
                        </div>
                    @empty
                        <div class="px-4 py-5 text-center text-xs text-slate-500">Belum ada kelas terdaftar.</div>
                    @endforelse
                </div>
            </div>

            {{-- Ringkasan Kehadiran Terakhir --}}
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
                <div class="px-4 py-3.5 border-b border-slate-100">
                    <h2 class="font-bold text-sm text-slate-900">Kehadiran Terakhir</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($recentHistory as $row)
                        <div class="px-4 py-3 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-semibold text-xs text-slate-900 truncate">{{ $row['course_name'] }}</p>
                                <p class="text-[11px] text-slate-500">{{ $row['date'] }}</p>
                            </div>
                            <div class="text-right shrink-0 text-[11px] font-semibold">
                                @if ($row['check_out_at'])
                                    <span class="px-2 py-0.5 rounded-full bg-sky-100 text-sky-700">{{ $row['check_in_at'] }} - {{ $row['check_out_at'] }}</span>
                                @elseif ($row['check_in_at'])
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">Masuk {{ $row['check_in_at'] }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ ucfirst($row['status']) }}</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-5 text-center text-xs text-slate-500">Belum ada riwayat kehadiran.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 text-center">
                <p class="text-xs text-emerald-800">
                    Untuk melihat catatan materi lengkap & pusat notifikasi, masuk ke Portal Orang Tua.
                </p>
                <a href="{{ route('login') }}"
                   class="mt-2.5 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                    Buka Portal Orang Tua
                </a>
            </div>
        @endif
    </main>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
    </script>
</body>
</html>
