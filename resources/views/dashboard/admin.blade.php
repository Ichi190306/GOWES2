@extends('layouts.gowes')

@section('title', 'Dashboard Admin - GOWES')

@section('content')
<div class="wide-card" style="border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    {{-- Header Banner --}}
    <div style="background: linear-gradient(135deg, var(--ink) 0%, #1f2937 100%); color: #fff; padding: 32px 28px; border-radius: 16px; margin-bottom: 28px;">
        <span class="badge" style="background: rgba(183,255,24,0.15); color: var(--lime); margin-bottom: 12px;">Admin Center</span>
        <h1 style="color: #fff; font-size: 26px; font-weight: 800; letter-spacing: -0.6px; margin-bottom: 6px;">Dasbor Operasional</h1>
        <p style="color: rgba(255,255,255,0.7); max-width: 520px; font-size: 14px; margin-bottom: 20px;">Kelola antrean pembayaran masuk, verifikasi bukti transfer, dan monitor seluruh pemesanan sepeda.</p>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a class="action-link" href="{{ route('admin.payments.index') }}" style="border-radius: 10px; font-weight: 800;">
                💳 Antrean Pembayaran
            </a>
            <a href="{{ route('admin.bookings.index') }}" style="display: inline-flex; align-items: center; padding: 9px 16px; border-radius: 10px; background: rgba(255,255,255,0.1); color: #fff; font-weight: 600; font-size: 14px; border: 1px solid rgba(255,255,255,0.15);">
                Daftar Pemesanan
            </a>
        </div>
    </div>

    {{-- Grid Modul Manajemen --}}
    <h2 style="font-size: 18px; font-weight: 800; margin-bottom: 16px;">Modul Manajemen</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
        <div class="panel" style="border-radius: 16px; margin: 0; border: 1px solid var(--line);">
            <div style="font-size: 24px; margin-bottom: 10px;">📋</div>
            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">Pemesanan</h3>
            <p class="muted-text" style="margin-bottom: 14px;">Monitor pesanan masuk, status aktif, konfirmasi, dan penyelesaian sewa.</p>
            <a class="action-link" href="{{ route('admin.bookings.index') }}" style="border-radius: 8px; font-size: 13px;">Buka Pemesanan</a>
        </div>

        <div class="panel" style="border-radius: 16px; margin: 0; border: 1px solid var(--line);">
            <div style="font-size: 24px; margin-bottom: 10px;">💳</div>
            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">Pembayaran</h3>
            <p class="muted-text" style="margin-bottom: 14px;">Tinjau bukti pembayaran QRIS dan verifikasi transaksi pelanggan.</p>
            <a class="action-link" href="{{ route('admin.payments.index') }}" style="border-radius: 8px; font-size: 13px;">Antrean Pembayaran</a>
        </div>

        <div class="panel" style="border-radius: 16px; margin: 0; border: 1px solid var(--line);">
            <div style="font-size: 24px; margin-bottom: 10px;">🚲</div>
            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">Armada & Unit</h3>
            <p class="muted-text" style="margin-bottom: 14px;">Kelola kategori, model sepeda, serta nomor inventaris unit fisik.</p>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a class="secondary-link" href="{{ route('admin.bike-models.index') }}" style="font-weight: 700; font-size: 13px;">Model Sepeda</a>
                <span style="color: var(--line);">•</span>
                <a class="secondary-link" href="{{ route('admin.bike-units.index') }}" style="font-weight: 700; font-size: 13px;">Unit Fisik</a>
            </div>
        </div>
    </div>
</div>
@endsection
