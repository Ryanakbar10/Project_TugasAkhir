@extends('layouts.app', ['title' => 'Profil Guru'])

@section('content')
<div class="profile-grid">
    <form class="role-panel" method="post" action="{{ route('guru.profil.update') }}" enctype="multipart/form-data">
        @csrf
        @method('put')

        <div class="mb-5">
            <h2 class="role-panel-title">Data Profil</h2>
            <p class="role-panel-subtitle">Perbarui nomor HP dan alamat guru.</p>
        </div>

        <div class="mb-5 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:flex-row sm:items-center">
            @if(auth()->user()->profile_photo_url)
                <img class="h-20 w-20 rounded-2xl object-cover ring-4 ring-white" src="{{ auth()->user()->profile_photo_url }}" alt="Foto profil {{ auth()->user()->name }}">
            @else
                <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-blue-600 text-2xl font-bold text-white ring-4 ring-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endif
            <div class="min-w-0 flex-1">
                <label class="mb-2 block text-sm font-semibold text-slate-700">Foto Profil</label>
                <input class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-blue-700" type="file" name="profile_photo" accept="image/png,image/jpeg">
                <p class="mt-2 text-xs text-slate-500">Format JPG, JPEG, atau PNG. Maksimal 2MB.</p>
                <button class="btn mt-3 w-full sm:w-auto" type="submit">Upload Foto Profil</button>
            </div>
        </div>

        <div class="form-row">
            <label>Nama</label>
            <input class="input" value="{{ $guru->nama ?? '' }}" disabled>
        </div>
        <div class="form-row">
            <label>NIP</label>
            <input class="input" value="{{ $guru->nip ?? '' }}" disabled>
        </div>
        <div class="form-row">
            <label>Email Login</label>
            <input class="input" value="{{ auth()->user()->email }}" disabled>
        </div>
        <div class="form-row">
            <label>No HP</label>
            <input class="input" name="no_hp" value="{{ old('no_hp', $guru->no_hp ?? '') }}">
        </div>
        <div class="form-row">
            <label>Alamat</label>
            <textarea name="alamat" rows="4">{{ old('alamat', $guru->alamat ?? '') }}</textarea>
        </div>

        <button class="btn w-full sm:w-auto" type="submit">Simpan Profil</button>
    </form>

    <form class="role-panel" method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="mb-5">
            <h2 class="role-panel-title">Ganti Kata Sandi</h2>
            <p class="role-panel-subtitle">Gunakan kata sandi baru yang mudah diingat namun tetap aman.</p>
        </div>

        <div class="form-row">
            <label>Kata Sandi Lama</label>
            <input class="input" type="password" name="current_password" required>
        </div>
        <div class="form-row">
            <label>Kata Sandi Baru</label>
            <input class="input" type="password" name="password" required>
        </div>
        <div class="form-row">
            <label>Konfirmasi Kata Sandi Baru</label>
            <input class="input" type="password" name="password_confirmation" required>
        </div>

        <button class="btn w-full sm:w-auto" type="submit">Ubah Kata Sandi</button>
    </form>
</div>
@endsection
