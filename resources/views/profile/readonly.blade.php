@extends('layouts.gowes')

@section('title', 'Profil - GOWES')

@section('content')
<div class="wide-card">
    <h1>Profil</h1>
    <p class="subtitle">Informasi akun bersifat baca-saja pada Phase 1.</p>
    <div class="profile-row">
        <strong>Nama</strong>
        <span>{{ auth()->user()->name }}</span>
    </div>
    <div class="profile-row">
        <strong>Email</strong>
        <span>{{ auth()->user()->email }}</span>
    </div>
    <div class="profile-row">
        <strong>Role</strong>
        <span>{{ auth()->user()->isAdmin() ? 'Administrator' : 'Customer' }}</span>
    </div>
</div>
@endsection
