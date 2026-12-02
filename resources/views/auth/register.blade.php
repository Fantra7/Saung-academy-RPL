@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
<div class="bg-white rounded-3xl shadow-sm border border-stone-200/90 overflow-hidden grid grid-cols-1 lg:grid-cols-12"
     x-data="{ role: @js($role), showPassword: false, showConfirmation: false, parentName: @js(old('parent_name', '')) }">
    <aside class="lg:col-span-4 bg-emerald-800 text-white p-7 sm:p-9 flex flex-col justify-between">
        <div>
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center font-bold text-lg">SA</span>
                <span>
                    <span class="block font-bold text-lg leading-tight">Saung Academy</span>
                    <span class="block text-xs text-emerald-200">Bimbingan belajar yang dekat</span>
                </span>
            </a>
            <h1 class="mt-9 text-2xl font-bold leading-snug">Mulai belajar dan bertumbuh bersama kami.</h1>
            <p class="mt-3 text-sm text-emerald-100 leading-relaxed">Buat akun untuk mengakses jadwal, presensi, dan kabar belajar sesuai peran Anda.</p>
            <img src="{{ asset('images/saung-classroom.svg') }}" alt="" class="mt-7 w-full rounded-2xl">
        </div>
        <p class="mt-8 pt-5 border-t border-emerald-700 text-xs text-emerald-100">Kami memakai data ini untuk menyiapkan akun Anda.</p>
    </aside>

    <section class="lg:col-span-8 p-6 sm:p-9">
        <div class="mb-5">
            <h2 class="text-xl font-bold text-slate-900">Daftar akun</h2>
            <p class="mt-1 text-xs text-slate-500">Pilih jenis akun, lalu isi data Anda.</p>
        </div>

        <div class="grid grid-cols-3 gap-2 mb-5" role="group" aria-label="Jenis akun">
            <button type="button" @click="role = 'student'" :aria-pressed="role === 'student'" :class="role === 'student' ? 'bg-emerald-50 border-emerald-600 text-emerald-800 font-bold' : 'bg-stone-50 border-stone-200 text-slate-600'" class="py-2.5 px-2 rounded-xl border text-xs transition">Siswa Baru</button>
            <button type="button" @click="role = 'parent'" :aria-pressed="role === 'parent'" :class="role === 'parent' ? 'bg-emerald-50 border-emerald-600 text-emerald-800 font-bold' : 'bg-stone-50 border-stone-200 text-slate-600'" class="py-2.5 px-2 rounded-xl border text-xs transition">Orang Tua</button>
            <button type="button" @click="role = 'mentor'" :aria-pressed="role === 'mentor'" :class="role === 'mentor' ? 'bg-emerald-50 border-emerald-600 text-emerald-800 font-bold' : 'bg-stone-50 border-stone-200 text-slate-600'" class="py-2.5 px-2 rounded-xl border text-xs transition">Mentor</button>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ url('/register') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="role" :value="role">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input id="name" name="name" value="{{ old('name') }}" required autocomplete="name" maxlength="255" placeholder="Nama lengkap" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                </div>
                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor HP</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel" maxlength="30" placeholder="0812xxxxxxxx" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                </div>
                <div class="sm:col-span-2">
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" maxlength="255" placeholder="nama@email.com" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                </div>
            </div>

            <fieldset x-show="role === 'student'" x-cloak :disabled="role !== 'student'" class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-slate-100 pt-4">
                <legend class="sr-only">Data siswa</legend>
                <div>
                    <label for="education_level" class="block text-xs font-semibold text-slate-700 mb-1.5">Jenjang Sekolah</label>
                    <select id="education_level" name="education_level" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                        <option value="">Pilih jenjang</option>
                        @foreach (['TK', 'SD', 'SMP', 'SMA/SMK'] as $level)
                            <option value="{{ $level }}" @selected(old('education_level') === $level)>{{ $level }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="school_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Sekolah</label>
                    <input id="school_name" name="school_name" value="{{ old('school_name') }}" required maxlength="255" placeholder="Nama sekolah" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                </div>
                <div class="sm:col-span-2">
                    <label for="course_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Kelas <span class="font-normal text-slate-400">(opsional)</span></label>
                    <select id="course_id" name="course_id" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                        <option value="">Saya akan memilih kelas nanti</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected((string) old('course_id') === (string) $course->id)>{{ $course->name }} · {{ $course->education_level }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="parent_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Orang Tua / Wali <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input id="parent_name" name="parent_name" x-model="parentName" value="{{ old('parent_name') }}" maxlength="255" placeholder="Nama orang tua" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                </div>
                <div>
                    <label for="parent_phone" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor HP Orang Tua</label>
                    <input id="parent_phone" name="parent_phone" type="tel" value="{{ old('parent_phone') }}" :required="role === 'student' && !!parentName" maxlength="30" placeholder="0812xxxxxxxx" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                </div>
            </fieldset>

            <fieldset x-show="role === 'parent'" x-cloak :disabled="role !== 'parent'" class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-slate-100 pt-4">
                <legend class="sr-only">Data orang tua atau wali</legend>
                <div>
                    <label for="relationship" class="block text-xs font-semibold text-slate-700 mb-1.5">Hubungan dengan Siswa</label>
                    <select id="relationship" name="relationship" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                        <option value="">Pilih hubungan</option>
                        @foreach (['Ayah', 'Ibu', 'Wali'] as $relationship)
                            <option value="{{ $relationship }}" @selected(old('relationship') === $relationship)>{{ $relationship }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="student_nis" class="block text-xs font-semibold text-slate-700 mb-1.5">NIS Anak <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input id="student_nis" name="student_nis" value="{{ old('student_nis') }}" placeholder="NIS siswa" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                </div>
            </fieldset>

            <fieldset x-show="role === 'mentor'" x-cloak :disabled="role !== 'mentor'" class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-slate-100 pt-4">
                <legend class="sr-only">Data mentor</legend>
                <div>
                    <label for="specialization" class="block text-xs font-semibold text-slate-700 mb-1.5">Bidang yang Diajarkan</label>
                    <input id="specialization" name="specialization" value="{{ old('specialization') }}" required maxlength="255" placeholder="Matematika, Bahasa Inggris" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                </div>
                <div>
                    <label for="education" class="block text-xs font-semibold text-slate-700 mb-1.5">Pendidikan Terakhir <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input id="education" name="education" value="{{ old('education') }}" maxlength="255" placeholder="S1 Pendidikan Matematika" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                </div>
            </fieldset>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-slate-100 pt-4">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" name="password" :type="showPassword ? 'text' : 'password'" required minlength="8" autocomplete="new-password" placeholder="Buat kata sandi" class="w-full px-3.5 py-2.5 pr-12 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                        <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" :title="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition">
                            <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.036 12.322a1 1 0 010-.644C3.423 7.51 7.364 4.5 12 4.5s8.577 3.01 9.964 7.178a1 1 0 010 .644C20.577 16.49 16.636 19.5 12 19.5s-8.577-3.01-9.964-7.178Z"/><circle cx="12" cy="12" r="3" stroke-width="1.8"/></svg>
                            <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 3 18 18M10.584 10.587a2 2 0 002.828 2.828M9.88 5.09A10.7 10.7 0 0112 4.875c4.636 0 8.577 3.01 9.964 7.178a1 1 0 01-.06.77 10.9 10.9 0 01-3.04 3.98M6.228 6.23a10.9 10.9 0 00-4.192 5.448 1 1 0 000 .644 10.9 10.9 0 004.193 5.448A10.7 10.7 0 0012 19.125c.74 0 1.45-.075 2.13-.218"/></svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Ulangi Kata Sandi</label>
                    <div class="relative">
                        <input id="password_confirmation" name="password_confirmation" :type="showConfirmation ? 'text' : 'password'" required minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi" class="w-full px-3.5 py-2.5 pr-12 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                        <button type="button" @click="showConfirmation = !showConfirmation" :aria-label="showConfirmation ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" :title="showConfirmation ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition">
                            <svg x-show="!showConfirmation" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.036 12.322a1 1 0 010-.644C3.423 7.51 7.364 4.5 12 4.5s8.577 3.01 9.964 7.178a1 1 0 010 .644C20.577 16.49 16.636 19.5 12 19.5s-8.577-3.01-9.964-7.178Z"/><circle cx="12" cy="12" r="3" stroke-width="1.8"/></svg>
                            <svg x-show="showConfirmation" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 3 18 18M10.584 10.587a2 2 0 002.828 2.828M9.88 5.09A10.7 10.7 0 0112 4.875c4.636 0 8.577 3.01 9.964 7.178a1 1 0 01-.06.77 10.9 10.9 0 01-3.04 3.98M6.228 6.23a10.9 10.9 0 00-4.192 5.448 1 1 0 000 .644 10.9 10.9 0 004.193 5.448A10.7 10.7 0 0012 19.125c.74 0 1.45-.075 2.13-.218"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm">Buat Akun</button>
        </form>

        <p class="mt-5 text-center text-xs text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:text-emerald-800">Masuk di sini</a></p>
    </section>
</div>
@endsection
