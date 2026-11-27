@extends('layouts.gowes')

@section('title', 'Daftar - GOWES')

@section('content')
<div class="card">
    <h1>Gas daftar, GOWES.</h1>
    <p class="subtitle">Buat akun Customer untuk mulai menyewa sepeda.</p>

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
            <label for="name">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="255" required>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
        </div>
        <div class="field">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
        </div>
        <button class="button" type="submit">Daftar sebagai Customer</button>
    </form>
    <p>Sudah punya akun? <a class="text-link" href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
