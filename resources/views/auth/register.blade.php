@extends('layouts.gowes')

@section('title', 'Daftar - GOWES')

@section('content')
<div style="min-height: calc(100vh - 140px); display: flex; align-items: center; justify-content: center; padding: 24px 16px;">
    <div class="card" style="margin: 0; width: 100%; max-width: 480px; box-shadow: 0 20px 40px rgba(0,0,0,0.06); border-radius: 20px; border: 1px solid var(--line);">
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; border-radius: 14px; background: var(--ink); color: var(--lime); margin-bottom: 16px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="18.5" cy="17.5" r="3.5"/><path d="M5.5 14V7h9l3 7"/><path d="M5.5 14H15"/></svg>
            </div>
            <h1 style="font-size: 24px; font-weight: 800; letter-spacing: -0.5px; margin-bottom: 6px;">Gas daftar, GOWES.</h1>
            <p class="subtitle" style="margin-bottom: 0;">Buat akun Customer untuk mulai menyewa sepeda favoritmu.</p>
        </div>

        @if ($errors->any())
            <ul class="errors">
                @foreach ($errors->all() as $error)
                    <li class="error">{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="field">
                <label for="name">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" autocomplete="name" maxlength="255" required autofocus>
            </div>
            <div class="field">
                <label for="email">Alamat Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" maxlength="255" required>
            </div>
            <div class="form-grid" style="gap: 12px;">
                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <input id="password" name="password" type="password" placeholder="Min. 8 karakter" autocomplete="new-password" minlength="8" required>
                </div>
                <div class="field">
                    <label for="password_confirmation">Konfirmasi Sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi sandi" autocomplete="new-password" minlength="8" required>
                </div>
            </div>
            <div style="margin-top: 24px;">
                <button class="button" type="submit" style="padding: 13px; font-weight: 800; border-radius: 12px; cursor: pointer;">Daftar Akun Baru</button>
            </div>
        </form>

        <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--line); text-align: center; font-size: 14px; color: var(--muted);">
            Sudah punya akun? <a class="text-link" href="{{ route('login') }}" style="color: var(--ink); font-weight: 700;">Masuk di sini</a>
        </div>
    </div>
</div>
@endsection
