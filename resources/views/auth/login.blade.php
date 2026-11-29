@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8"
     x-data="{
         email: @js(old('email', '')),
         password: '',
         fillDemo(demoEmail) {
             this.email = demoEmail;
             this.password = 'password';
         }
     }">

    @if (session('status'))
        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                x-model="email"
                required
                autofocus
                autocomplete="email"
                placeholder="nama@saungacademy.test"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
            >
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                x-model="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
            >
        </div>

        <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit"
                class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow-xs transition cursor-pointer">
            Masuk ke Dashboard
        </button>
    </form>

    {{-- Quick Demo Login Helpers --}}
    <div class="mt-6 pt-5 border-t border-slate-100">
        <p class="text-xs font-medium text-slate-500 text-center mb-3">Akun Demo Cepat (Klik untuk mengisi):</p>
        <div class="grid grid-cols-3 gap-2">
            <button type="button" @click="fillDemo('admin@saungacademy.test')"
                    class="px-2.5 py-2 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50 text-xs font-semibold text-slate-700 transition cursor-pointer">
                Admin
            </button>
            <button type="button" @click="fillDemo('mentor@saungacademy.test')"
                    class="px-2.5 py-2 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50 text-xs font-semibold text-slate-700 transition cursor-pointer">
                Mentor
            </button>
            <button type="button" @click="fillDemo('ortu@saungacademy.test')"
                    class="px-2.5 py-2 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50 text-xs font-semibold text-slate-700 transition cursor-pointer">
                Orang Tua
            </button>
        </div>
    </div>
</div>
@endsection
