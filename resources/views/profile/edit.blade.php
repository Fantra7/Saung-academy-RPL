@extends('layouts.app')

@section('title', 'Profil & Foto')
@section('header', 'Profil & Foto')
@section('subheader', 'Perbarui informasi akun dan foto profil Anda')

@section('content')
<div class="max-w-3xl space-y-6" x-data="profilePhotoPreview(@js($user->avatar_url))">
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-7 space-y-6">
        @csrf
        @method('PATCH')

        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-24 h-24 rounded-full overflow-hidden bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-2xl shrink-0 ring-4 ring-emerald-50">
                <template x-if="previewUrl">
                    <img :src="previewUrl" alt="Pratinjau foto profil" class="w-full h-full object-cover">
                </template>
                <span x-show="!previewUrl">{{ mb_strtoupper(mb_substr($user->name, 0, 2)) }}</span>
            </div>
            <div class="space-y-2">
                <h2 class="font-bold text-slate-900">Foto Profil</h2>
                <p class="text-xs text-slate-500">Pilih foto JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.</p>
                <div class="flex flex-wrap items-center gap-2">
                    <label class="inline-flex items-center px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold cursor-pointer">
                        Pilih Foto
                        <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="sr-only" @change="selectPhoto($event)">
                    </label>
                    <button type="button" x-show="previewUrl" @click="clearPreview()" class="px-3.5 py-2 rounded-xl bg-stone-100 text-slate-700 hover:bg-stone-200 text-xs font-semibold">Batalkan Pilihan</button>
                    @if ($user->avatar)
                        <button type="submit" form="remove-profile-photo" class="px-3.5 py-2 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold">Hapus Foto</button>
                    @endif
                </div>
                @error('avatar') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-slate-100 pt-5">
            <div class="sm:col-span-2">
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                <input id="name" name="name" type="text" required maxlength="255" value="{{ old('name', $user->name) }}" placeholder="Nama lengkap" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Akun</label>
                <input id="email" name="email" type="email" required maxlength="255" value="{{ old('email', $user->email) }}" placeholder="nama@email.com" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="border-t border-slate-100 pt-5 space-y-4">
            <div>
                <h3 class="font-bold text-sm text-slate-900">Ganti Kata Sandi <span class="font-normal text-slate-500">(opsional)</span></h3>
                <p class="mt-1 text-xs text-slate-500">Kosongkan jika Anda tidak ingin mengganti kata sandi.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" x-data="{ showCurrent: false, showNew: false, showConfirmation: false }">
                <div class="sm:col-span-2">
                    <label for="current_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Saat Ini</label>
                    <div class="relative">
                        <input id="current_password" name="current_password" :type="showCurrent ? 'text' : 'password'" autocomplete="current-password" placeholder="Kata sandi saat ini" class="w-full px-3.5 py-2.5 pr-12 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                        <button type="button" @click="showCurrent = !showCurrent" :aria-label="showCurrent ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" :title="showCurrent ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition"><svg x-show="!showCurrent" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.036 12.322a1 1 0 010-.644C3.423 7.51 7.364 4.5 12 4.5s8.577 3.01 9.964 7.178a1 1 0 010 .644C20.577 16.49 16.636 19.5 12 19.5s-8.577-3.01-9.964-7.178Z"/><circle cx="12" cy="12" r="3" stroke-width="1.8"/></svg><svg x-show="showCurrent" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 3 18 18M10.584 10.587a2 2 0 002.828 2.828M9.88 5.09A10.7 10.7 0 0112 4.875c4.636 0 8.577 3.01 9.964 7.178a1 1 0 01-.06.77 10.9 10.9 0 01-3.04 3.98M6.228 6.23a10.9 10.9 0 00-4.192 5.448 1 1 0 000 .644 10.9 10.9 0 004.193 5.448A10.7 10.7 0 0012 19.125c.74 0 1.45-.075 2.13-.218"/></svg></button>
                    </div>
                    @error('current_password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                    <div class="relative">
                        <input id="password" name="password" :type="showNew ? 'text' : 'password'" autocomplete="new-password" minlength="8" placeholder="Kata sandi baru" class="w-full px-3.5 py-2.5 pr-12 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                        <button type="button" @click="showNew = !showNew" :aria-label="showNew ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" :title="showNew ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition"><svg x-show="!showNew" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.036 12.322a1 1 0 010-.644C3.423 7.51 7.364 4.5 12 4.5s8.577 3.01 9.964 7.178a1 1 0 010 .644C20.577 16.49 16.636 19.5 12 19.5s-8.577-3.01-9.964-7.178Z"/><circle cx="12" cy="12" r="3" stroke-width="1.8"/></svg><svg x-show="showNew" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 3 18 18M10.584 10.587a2 2 0 002.828 2.828M9.88 5.09A10.7 10.7 0 0112 4.875c4.636 0 8.577 3.01 9.964 7.178a1 1 0 01-.06.77 10.9 10.9 0 01-3.04 3.98M6.228 6.23a10.9 10.9 0 00-4.192 5.448 1 1 0 000 .644 10.9 10.9 0 004.193 5.448A10.7 10.7 0 0012 19.125c.74 0 1.45-.075 2.13-.218"/></svg></button>
                    </div>
                    @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Ulangi Kata Sandi Baru</label>
                    <div class="relative">
                        <input id="password_confirmation" name="password_confirmation" :type="showConfirmation ? 'text' : 'password'" autocomplete="new-password" minlength="8" placeholder="Ulangi kata sandi" class="w-full px-3.5 py-2.5 pr-12 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600">
                        <button type="button" @click="showConfirmation = !showConfirmation" :aria-label="showConfirmation ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" :title="showConfirmation ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition"><svg x-show="!showConfirmation" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.036 12.322a1 1 0 010-.644C3.423 7.51 7.364 4.5 12 4.5s8.577 3.01 9.964 7.178a1 1 0 010 .644C20.577 16.49 16.636 19.5 12 19.5s-8.577-3.01-9.964-7.178Z"/><circle cx="12" cy="12" r="3" stroke-width="1.8"/></svg><svg x-show="showConfirmation" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 3 18 18M10.584 10.587a2 2 0 002.828 2.828M9.88 5.09A10.7 10.7 0 0112 4.875c4.636 0 8.577 3.01 9.964 7.178a1 1 0 01-.06.77 10.9 10.9 0 01-3.04 3.98M6.228 6.23a10.9 10.9 0 00-4.192 5.448 1 1 0 000 .644 10.9 10.9 0 004.193 5.448A10.7 10.7 0 0012 19.125c.74 0 1.45-.075 2.13-.218"/></svg></button>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end border-t border-slate-100 pt-5">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 font-semibold text-sm">Simpan Perubahan</button>
        </div>
    </form>

    @if ($user->avatar)
        <form id="remove-profile-photo" method="POST" action="{{ route('profile.photo.destroy') }}" onsubmit="return confirm('Hapus foto profil Anda?')">
            @csrf
            @method('DELETE')
        </form>
    @endif
</div>

@push('scripts')
<script>
    function profilePhotoPreview(initialUrl) {
        return {
            previewUrl: initialUrl,
            objectUrl: null,
            selectPhoto(event) {
                const file = event.target.files?.[0];
                if (!file) return;
                const allowed = ['image/jpeg', 'image/png', 'image/webp'];
                if (!allowed.includes(file.type) || file.size > 2 * 1024 * 1024) {
                    event.target.value = '';
                    alert('Pilih foto JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB.');
                    return;
                }
                if (this.objectUrl) URL.revokeObjectURL(this.objectUrl);
                this.objectUrl = URL.createObjectURL(file);
                this.previewUrl = this.objectUrl;
            },
            clearPreview() {
                const input = this.$root.querySelector('input[name="avatar"]');
                if (input) input.value = '';
                if (this.objectUrl) URL.revokeObjectURL(this.objectUrl);
                this.objectUrl = null;
                this.previewUrl = @js($user->avatar_url);
            },
        };
    }
</script>
@endpush
@endsection
