@extends('layouts.gowes')

@section('title', 'Masuk - GOWES')

@section('content')
<div class="card">
    <h1>Ride time.</h1>
    <p class="subtitle">Masuk ke akun GOWES Anda.</p>

    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)
                <li class="error">{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button class="button" type="submit">Masuk</button>
    </form>
    <p>Belum punya akun? <a class="text-link" href="{{ route('register') }}">Daftar Customer</a></p>
</div>
@endsection
