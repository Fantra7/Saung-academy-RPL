<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#059669">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Saung Academy">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <title>@yield('title', 'Masuk') — Saung Academy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100/80 text-slate-800 antialiased min-h-screen flex flex-col justify-center items-center p-4 sm:p-6">
    <div class="w-full max-w-5xl">
        @yield('content')

        <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500 px-1">
            <a href="{{ url('/') }}" class="hover:text-emerald-700 transition">&larr; Kembali ke beranda</a>
            <span>&copy; {{ date('Y') }} Saung Academy &mdash; Ruang Belajar &amp; Pendampingan Siswa</span>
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
