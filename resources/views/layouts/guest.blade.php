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
    <title>@yield('title', 'Masuk') - Saung Academy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-emerald-50 via-white to-teal-50 text-slate-800 antialiased min-h-screen flex flex-col justify-center items-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-emerald-600 text-white font-bold text-2xl shadow-md mb-3">
                S
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Saung Academy</h1>
            <p class="text-sm text-slate-500 mt-1">Sistem Absensi QR Code & Monitoring Belajar</p>
        </div>

        @yield('content')

        <p class="text-center text-xs text-slate-400 mt-6">
            &copy; {{ date('Y') }} Saung Academy &bull; Platform Pendidikan Terpadu
        </p>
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
