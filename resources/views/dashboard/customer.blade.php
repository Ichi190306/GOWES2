@extends('layouts.gowes')

@section('title', 'Dasbor Customer - GOWES')

@section('content')
<div class="wide-card" style="border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    {{-- Welcome Banner --}}
    <div style="background: linear-gradient(135deg, var(--ink) 0%, #2a2a2a 100%); color: #fff; padding: 32px 28px; border-radius: 16px; margin-bottom: 28px; position: relative; overflow: hidden;">
        <div style="position: relative; z-index: 1;">
            <span class="badge" style="background: rgba(183,255,24,0.15); color: var(--lime); margin-bottom: 12px;">Akun Customer</span>
            <h1 style="color: #fff; font-size: 26px; font-weight: 800; letter-spacing: -0.6px; margin-bottom: 6px;">Halo, {{ auth()->user()->name }}! 👋</h1>
            <p style="color: rgba(255,255,255,0.7); max-width: 500px; font-size: 14px; margin-bottom: 20px;">Selamat datang di dashboard GOWES. Mau sewa sepeda untuk keliling kota hari ini?</p>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <a class="action-link" href="{{ route('bikes.index') }}" style="border-radius: 10px; font-weight: 800;">
                    🚴 Jelajahi Sepeda
                </a>
                <a href="{{ route('bookings.index') }}" style="display: inline-flex; align-items: center; padding: 9px 16px; border-radius: 10px; background: rgba(255,255,255,0.1); color: #fff; font-weight: 600; font-size: 14px; border: 1px solid rgba(255,255,255,0.15);">
                    Riwayat Pemesanan
                </a>
            </div>
        </div>
    </div>

    {{-- Quick Shortcuts --}}
    <h2 style="font-size: 18px; font-weight: 800; margin-bottom: 16px;">Aksi Cepat</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
        <div class="panel" style="border-radius: 16px; margin: 0; display: flex; flex-direction: column; justify-content: space-between; border: 1px solid var(--line);">
            <div>
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #ecfccb; color: #365314; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 12px;">
                    🚲
                </div>
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">Sewa Sepeda Baru</h3>
                <p class="muted-text" style="margin-bottom: 16px;">Lihat pilihan armada sepeda, pilih jam sewa, dan lakukan reservasi.</p>
            </div>
            <a class="action-link" href="{{ route('bikes.index') }}" style="border-radius: 8px; justify-content: center;">Buka Katalog</a>
        </div>

        <div class="panel" style="border-radius: 16px; margin: 0; display: flex; flex-direction: column; justify-content: space-between; border: 1px solid var(--line);">
            <div>
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #e0f2fe; color: #0369a1; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 12px;">
                    📋
                </div>
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">Status Pemesanan</h3>
                <p class="muted-text" style="margin-bottom: 16px;">Periksa status verifikasi pembayaran dan tiket pengambilan sepedamu.</p>
            </div>
            <a href="{{ route('bookings.index') }}" class="secondary-link" style="font-weight: 700; padding: 10px 0;">Lihat Pemesanan Saya →</a>
        </div>

        <div class="panel" style="border-radius: 16px; margin: 0; display: flex; flex-direction: column; justify-content: space-between; border: 1px solid var(--line);">
            <div>
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #f3f4f6; color: #374151; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 12px;">
                    👤
                </div>
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">Profil Saya</h3>
                <p class="muted-text" style="margin-bottom: 16px;">Informasi akun dan detail kontak yang terdaftar di GOWES.</p>
            </div>
            <a href="{{ route('profile') }}" class="secondary-link" style="font-weight: 700; padding: 10px 0;">Buka Profil →</a>
        </div>
    </div>
</div>
@endsection
