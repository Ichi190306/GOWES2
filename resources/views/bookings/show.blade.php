@extends('layouts.gowes')

@section('title', 'Pemesanan #'.$booking->public_reference.' - GOWES')

@push('scripts')
<style>
    /* ══════════════════════════════════════════
       BOOKING DETAIL MODERN UI/UX
       ══════════════════════════════════════════ */
    .b-page {
        max-width: 1100px;
        margin: 0 auto;
        padding-bottom: 40px;
    }

    /* Back link */
    .b-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 16px;
        transition: color 140ms ease, transform 140ms ease;
    }
    .b-back:hover {
        color: #0f172a;
        transform: translateX(-2px);
    }

    /* Header Bar */
    .b-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }
    .b-title {
        font-size: 26px;
        font-weight: 900;
        letter-spacing: -0.6px;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .b-ref-pill {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 14px;
        font-weight: 700;
        background: #f1f5f9;
        color: #334155;
        padding: 4px 10px;
        border-radius: 8px;
        letter-spacing: 0.05em;
    }

    /* Status Badges */
    .b-badge-group {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }
    .b-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 999px;
        letter-spacing: 0.02em;
    }
    .b-pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
    }
    /* Status Themes */
    .b-pill--warning { background: #fef3c7; color: #b45309; }
    .b-pill--warning .b-pill-dot { background: #d97706; }

    .b-pill--success { background: #dcfce7; color: #15803d; }
    .b-pill--success .b-pill-dot { background: #16a34a; }

    .b-pill--danger { background: #fee2e2; color: #b91c1c; }
    .b-pill--danger .b-pill-dot { background: #dc2626; }

    .b-pill--info { background: #e0f2fe; color: #0369a1; }
    .b-pill--info .b-pill-dot { background: #0284c7; }

    .b-pill--neutral { background: #f1f5f9; color: #475569; }
    .b-pill--neutral .b-pill-dot { background: #64748b; }

    /* Status Alert Banner */
    .b-status-banner {
        border-radius: 18px;
        padding: 20px 24px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        border: 1px solid transparent;
    }
    .b-status-banner.is-expired, .b-status-banner.is-rejected {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }
    .b-status-banner.is-pending {
        background: #fffbeb;
        border-color: #fde68a;
        color: #92400e;
    }
    .b-status-banner.is-submitted {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #166534;
    }
    .b-status-banner.is-confirmed {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #065f46;
    }
    .b-status-banner-content {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .b-status-banner-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.85);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .b-status-banner-title {
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 2px;
    }
    .b-status-banner-desc {
        font-size: 13.5px;
        opacity: 0.9;
        line-height: 1.45;
    }
    .b-banner-btn {
        background: #0f172a;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        padding: 10px 18px;
        border-radius: 10px;
        text-decoration: none;
        white-space: nowrap;
        transition: transform 140ms ease, background 140ms ease;
    }
    .b-banner-btn:hover {
        background: #1e293b;
        color: #fff;
        transform: translateY(-1px);
    }

    /* 2-Column Layout */
    .b-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 380px;
        gap: 24px;
        align-items: start;
    }

    /* Card Box */
    .b-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 4px 16px -4px rgba(15, 23, 42, 0.04);
    }
    .b-card:last-child {
        margin-bottom: 0;
    }
    .b-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .b-card-title {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Bike Highlight Box */
    .b-bike-box {
        display: flex;
        align-items: center;
        gap: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 20px;
    }
    .b-bike-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }
    .b-bike-name {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .b-bike-cat {
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
    }

    /* Schedule Highlight Grid */
    .b-schedule-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    .b-schedule-item {
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 14px;
        padding: 14px 16px;
    }
    .b-schedule-label {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .b-schedule-val {
        font-size: 14.5px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.35;
    }

    /* Countdown Widget */
    .b-countdown-box {
        background: #fffbeb;
        border: 1px solid #fef08a;
        border-radius: 14px;
        padding: 12px 16px;
        margin-top: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        font-weight: 700;
        color: #92400e;
    }

    /* Receipt Breakdown (Right Side) */
    .b-receipt-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        font-size: 14px;
        color: #475569;
    }
    .b-receipt-row strong {
        color: #0f172a;
        font-weight: 700;
    }
    .b-receipt-divider {
        height: 1px;
        background: #e2e8f0;
        margin: 10px 0;
    }
    .b-receipt-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0 6px;
    }
    .b-receipt-total span {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
    }
    .b-receipt-total strong {
        font-size: 22px;
        font-weight: 900;
        color: #15803d;
        letter-spacing: -0.5px;
    }

    /* Modern Timeline Component */
    .b-timeline {
        position: relative;
        padding-left: 24px;
        margin-top: 10px;
    }
    .b-timeline::before {
        content: '';
        position: absolute;
        top: 6px;
        bottom: 6px;
        left: 7px;
        width: 2px;
        background: #e2e8f0;
    }
    .b-timeline-item {
        position: relative;
        margin-bottom: 20px;
    }
    .b-timeline-item:last-child {
        margin-bottom: 0;
    }
    .b-timeline-dot {
        position: absolute;
        left: -24px;
        top: 4px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #ffffff;
        border: 3px solid #94a3b8;
        z-index: 2;
    }
    .b-timeline-dot.success { border-color: #22c55e; }
    .b-timeline-dot.warning { border-color: #f59e0b; }
    .b-timeline-dot.danger { border-color: #ef4444; }
    .b-timeline-dot.info { border-color: #3b82f6; }

    .b-timeline-title {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }
    .b-timeline-time {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 2px;
    }
    .b-timeline-note {
        font-size: 12.5px;
        color: #475569;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 8px;
        padding: 6px 10px;
        margin-top: 6px;
        line-height: 1.4;
    }

    /* QRIS Section */
    .b-qris-wrap {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 22px;
        margin-bottom: 20px;
    }
    .b-qris-card {
        background: #ffffff;
        padding: 14px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(0,0,0,0.05);
        max-width: 260px;
        margin: 0 auto 16px;
    }
    .b-qris-card img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 8px;
    }

    /* Upload Proof Form */
    .b-upload-card {
        background: #ffffff;
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        margin-top: 16px;
        transition: border-color 160ms ease;
    }
    .b-upload-card:hover {
        border-color: #94a3b8;
    }
    .b-btn-upload {
        background: #b7ff18;
        color: #0f172a;
        font-weight: 800;
        font-size: 14.5px;
        padding: 12px 24px;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 140ms ease;
        margin-top: 12px;
    }
    .b-btn-upload:hover {
        background: #a3e800;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(183, 255, 24, 0.4);
    }

    /* Download proof pill button */
    .b-download-proof {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #f1f5f9;
        color: #0f172a;
        font-weight: 700;
        font-size: 13.5px;
        padding: 9px 16px;
        border-radius: 10px;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        transition: all 140ms ease;
    }
    .b-download-proof:hover {
        background: #e2e8f0;
    }

    @media (max-width: 860px) {
        .b-grid {
            grid-template-columns: 1fr;
        }
        .b-schedule-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="b-page">
    @php
        $bookingLabels = [
            'pending_payment' => 'Menunggu Pembayaran',
            'confirmed' => 'Dikonfirmasi',
            'cancelled' => 'Dibatalkan',
            'expired' => 'Kedaluwarsa',
            'fulfilled' => 'Selesai',
        ];
        $bookingTheme = [
            'pending_payment' => 'warning',
            'confirmed' => 'success',
            'cancelled' => 'neutral',
            'expired' => 'danger',
            'fulfilled' => 'success',
        ];
        $paymentLabels = [
            'unpaid' => 'Belum Dibayar',
            'submitted' => 'Menunggu Verifikasi',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            'expired' => 'Kedaluwarsa',
        ];
        $paymentTheme = [
            'unpaid' => 'warning',
            'submitted' => 'info',
            'verified' => 'success',
            'rejected' => 'danger',
            'expired' => 'neutral',
        ];
    @endphp

    {{-- Breadcrumb back --}}
    <a class="b-back" href="{{ route('bookings.index') }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        <span>Kembali ke Pemesanan Saya</span>
    </a>

    {{-- Header --}}
    <div class="b-header">
        <div>
            <h1 class="b-title">
                <span>Pemesanan</span>
                <span class="b-ref-pill">{{ $booking->public_reference }}</span>
            </h1>
        </div>

        <div class="b-badge-group">
            {{-- Booking Status Pill --}}
            <span class="b-pill b-pill--{{ $bookingTheme[$booking->status] ?? 'neutral' }}">
                <span class="b-pill-dot"></span>
                <span>{{ $bookingLabels[$booking->status] ?? $booking->status }}</span>
            </span>

            {{-- Payment Status Pill --}}
            <span class="b-pill b-pill--{{ $paymentTheme[$booking->payment->status] ?? 'neutral' }}">
                <span class="b-pill-dot"></span>
                <span>{{ $paymentLabels[$booking->payment->status] ?? $booking->payment->status }}</span>
            </span>
        </div>
    </div>

    {{-- Alerts if any --}}
    @if (session('success'))
        <div class="alert-success" role="status" style="border-radius: 14px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif
    @if (session('warning'))
        <div class="error" role="status" style="border-radius: 14px; margin-bottom: 20px;">
            {{ session('warning') }}
        </div>
    @endif
    @if (isset($errors) && $errors->any())
        <ul class="errors" style="margin-bottom: 20px;">
            @foreach ($errors->all() as $error)
                <li class="error" style="border-radius: 12px;">{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    {{-- Status Banner Callout --}}
    @if ($booking->status === \App\Models\Booking::STATUS_EXPIRED || $booking->payment->status === \App\Models\Payment::STATUS_REJECTED)
        <div class="b-status-banner is-expired">
            <div class="b-status-banner-content">
                <div class="b-status-banner-icon">⚠️</div>
                <div>
                    <div class="b-status-banner-title">
                        {{ $booking->status === \App\Models\Booking::STATUS_EXPIRED ? 'Pemesanan Kedaluwarsa' : 'Pembayaran Ditolak' }}
                    </div>
                    <div class="b-status-banner-desc">
                        @if ($booking->payment->status === \App\Models\Payment::STATUS_REJECTED)
                            Bukti pembayaran ditolak oleh Admin. Batas waktu pembayaran telah terlewati atau bukti tidak valid.
                        @else
                            Batas waktu pembayaran untuk pemesanan ini telah berakhir. Pemesanan tidak dapat dilanjutkan.
                        @endif
                    </div>
                </div>
            </div>
            <a href="{{ route('bikes.index') }}" class="b-banner-btn">Sewa Sepeda Baru →</a>
        </div>
    @elseif ($booking->payment->status === \App\Models\Payment::STATUS_SUBMITTED)
        <div class="b-status-banner is-submitted">
            <div class="b-status-banner-content">
                <div class="b-status-banner-icon">🔍</div>
                <div>
                    <div class="b-status-banner-title">Menunggu Verifikasi Admin</div>
                    <div class="b-status-banner-desc">Bukti pembayaran Anda telah diterima. Admin sedang memverifikasi transaksi. Mohon tunggu sesaat.</div>
                </div>
            </div>
        </div>
    @elseif ($booking->status === \App\Models\Booking::STATUS_CONFIRMED)
        <div class="b-status-banner is-confirmed">
            <div class="b-status-banner-content">
                <div class="b-status-banner-icon">🎉</div>
                <div>
                    <div class="b-status-banner-title">Pemesanan Dikonfirmasi</div>
                    <div class="b-status-banner-desc">Pembayaran telah terverifikasi. Sepeda Anda siap diambil sesuai jadwal sewa.</div>
                </div>
            </div>
        </div>
    @elseif ($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT)
        <div class="b-status-banner is-pending">
            <div class="b-status-banner-content">
                <div class="b-status-banner-icon">⏳</div>
                <div>
                    <div class="b-status-banner-title">Menunggu Pembayaran</div>
                    <div class="b-status-banner-desc">Silakan selesaikan pembayaran dan unggah bukti transfer sebelum batas waktu berakhir.</div>
                </div>
            </div>
        </div>
    @endif

    {{-- Main 2-Column Grid --}}
    <div class="b-grid">
        {{-- LEFT COLUMN: Details & Payment Action --}}
        <div>
            {{-- Detail Sepeda & Jadwal --}}
            <div class="b-card">
                <div class="b-card-header">
                    <div class="b-card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>Detail Pemesanan</span>
                    </div>
                    <span class="badge" style="background: #f1f5f9; color: #475569;">{{ $booking->duration_hours }} Jam Sewa</span>
                </div>

                {{-- Bike Info --}}
                <div class="b-bike-box">
                    <div class="b-bike-icon">🚲</div>
                    <div>
                        <div class="b-bike-name">{{ $booking->bike_brand_snapshot }} {{ $booking->bike_model_snapshot }}</div>
                        <div class="b-bike-cat">Kategori: <strong>{{ $booking->bike_category_snapshot }}</strong></div>
                    </div>
                </div>

                {{-- Schedule Grid --}}
                <div class="b-schedule-grid">
                    <div class="b-schedule-item">
                        <div class="b-schedule-label">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>Waktu Pengambilan</span>
                        </div>
                        <div class="b-schedule-val">
                            {{ $booking->pickup_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i') }} WIB
                        </div>
                    </div>

                    <div class="b-schedule-item">
                        <div class="b-schedule-label">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>Waktu Pengembalian</span>
                        </div>
                        <div class="b-schedule-val">
                            {{ $booking->due_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i') }} WIB
                        </div>
                    </div>
                </div>

                @if ($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT)
                    <div class="b-countdown-box">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <div>
                            <span>Batas Bayar: {{ $booking->payment_expires_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i:s') }} WIB</span>
                            @if (
                                in_array($booking->payment->status, [\App\Models\Payment::STATUS_UNPAID, \App\Models\Payment::STATUS_REJECTED], true)
                                && $booking->payment_expires_at->isFuture()
                            )
                                <div id="payment-countdown" data-deadline="{{ $booking->payment_expires_at->timestamp }}" data-server-now="{{ $serverNowEpoch }}" style="margin-top: 2px;"></div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            {{-- Pembayaran & Bukti Transfer Card --}}
            <div class="b-card">
                <div class="b-card-header">
                    <div class="b-card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                            <line x1="1" y1="10" x2="23" y2="10"></line>
                        </svg>
                        <span>Pembayaran & Bukti Transfer</span>
                    </div>
                </div>

                @if ($qrisImageUrl)
                    <div class="b-qris-wrap">
                        <div style="text-align: center; margin-bottom: 14px;">
                            <span style="font-size: 11.5px; font-weight: 800; text-transform: uppercase; color: #64748b; letter-spacing: 0.05em;">Merchant QRIS Resmi</span>
                            <div style="font-size: 17px; font-weight: 800; color: #0f172a;">Netnot Store</div>
                            <p style="font-size: 13px; color: #64748b; margin-top: 4px;">Pindai QRIS di bawah menggunakan e-wallet (GoPay, OVO, Dana) atau Mobile Banking apa pun.</p>
                        </div>

                        <div class="b-qris-card">
                            <img src="{{ $qrisImageUrl }}" alt="QRIS Netnot Store">
                        </div>

                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; max-width: 400px; margin: 0 auto;">
                            <div>
                                <span style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Nominal Transfer Tepat</span>
                                <div style="font-size: 20px; font-weight: 900; color: #15803d;">Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</div>
                            </div>
                            <div style="text-align: right;">
                                <span style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Kode Booking</span>
                                <div style="font-family: monospace; font-size: 13.5px; font-weight: 800; color: #0f172a;">{{ $booking->public_reference }}</div>
                            </div>
                        </div>
                    </div>
                @elseif ($paymentInstructions)
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; margin-bottom: 18px;">
                        {!! nl2br(e($paymentInstructions)) !!}
                    </div>
                @elseif ($booking->payment->status === \App\Models\Payment::STATUS_SUBMITTED)
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; margin-bottom: 18px; text-align: center;">
                        <div style="font-size: 28px; margin-bottom: 6px;">⏳</div>
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Bukti Pembayaran Sedang Ditinjau</h3>
                        <p style="font-size: 13.5px; color: #64748b; margin: 0;">Admin sedang memverifikasi transaksi Anda. Harap cek kembali secara berkala.</p>
                    </div>
                @elseif ($booking->payment->status === \App\Models\Payment::STATUS_VERIFIED)
                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 14px; padding: 16px 20px; margin-bottom: 18px; display: flex; align-items: center; gap: 12px;">
                        <span style="font-size: 22px;">✅</span>
                        <div>
                            <strong style="color: #166534; font-size: 15px; display: block;">Pembayaran Lunas & Terverifikasi</strong>
                            <span style="color: #15803d; font-size: 13px;">Transaksi Anda telah disetujui. Silakan tunjukkan kode booking ini saat mengambil unit.</span>
                        </div>
                    </div>
                @elseif (in_array($booking->status, [\App\Models\Booking::STATUS_EXPIRED, \App\Models\Booking::STATUS_CANCELLED], true))
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 20px; margin-bottom: 18px; color: #64748b; font-size: 13.5px;">
                        Pemesanan berstatus <strong>{{ $bookingLabels[$booking->status] ?? $booking->status }}</strong>. Pembayaran untuk pesanan ini sudah tidak dapat dilakukan.
                    </div>
                @endif

                {{-- Unduh Bukti Pembayaran jika ada --}}
                @if ($booking->payment->proof_path)
                    <div style="margin-bottom: 16px; padding: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="font-size: 20px;">📄</span>
                            <div>
                                <strong style="font-size: 14px; color: #0f172a; display: block;">Bukti Pembayaran Terkirim</strong>
                                <span style="font-size: 12px; color: #64748b;">File tersimpan di server</span>
                            </div>
                        </div>
                        <a class="b-download-proof" href="{{ route('payments.proof', $booking->payment) }}" target="_blank">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7 10 12 15 17 10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                            <span>Unduh Bukti</span>
                        </a>
                    </div>
                @endif

                {{-- Form Unggah Bukti --}}
                @if (
                    $paymentReady
                    && $booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT
                    && $booking->payment_expires_at->isFuture()
                    && in_array($booking->payment->status, [\App\Models\Payment::STATUS_UNPAID, \App\Models\Payment::STATUS_REJECTED], true)
                )
                    <form method="POST" action="{{ route('bookings.payment-proof.store', $booking) }}" enctype="multipart/form-data" class="b-upload-card">
                        @csrf
                        <div style="font-size: 32px; margin-bottom: 8px;">📤</div>
                        <label for="proof" style="display: block; font-size: 15px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">
                            Unggah Bukti Transfer QRIS
                        </label>
                        <p style="font-size: 12.5px; color: #64748b; margin-bottom: 16px;">
                            Format JPG, PNG, WebP atau PDF (maksimal 5 MB).
                        </p>

                        <input id="proof" type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf" required style="display: inline-block; font-size: 13px; margin-bottom: 8px;">

                        <div>
                            <button class="b-btn-upload" type="submit">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="16 16 12 12 8 16"></polyline>
                                    <line x1="12" y1="12" x2="12" y2="21"></line>
                                    <path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"></path>
                                </svg>
                                <span>Kirim Bukti Pembayaran</span>
                            </button>
                        </div>
                    </form>
                @endif

                {{-- Batalkan Pemesanan Action --}}
                @if ($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT && in_array($booking->payment->status, [\App\Models\Payment::STATUS_UNPAID, \App\Models\Payment::STATUS_REJECTED], true))
                    <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end;">
                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pemesanan ini?')">
                            @csrf
                            <button class="secondary-link" type="submit" style="color: #ef4444; font-size: 13.5px;">
                                Batalkan pemesanan ini
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        {{-- RIGHT COLUMN: Price Receipt & Activity Timeline --}}
        <div>
            {{-- Ringkasan Biaya (Receipt) --}}
            <div class="b-card">
                <div class="b-card-header">
                    <div class="b-card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                        <span>Ringkasan Harga</span>
                    </div>
                </div>

                <div class="b-receipt-row">
                    <span>Durasi Sewa</span>
                    <strong>{{ $booking->duration_hours }} Jam</strong>
                </div>

                <div class="b-receipt-row">
                    <span>Harga Sewa Armada</span>
                    <strong>Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</strong>
                </div>

                <div class="b-receipt-divider"></div>

                <div class="b-receipt-total">
                    <span>Total Pembayaran</span>
                    <strong>Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>

            {{-- Riwayat & Timeline Pemesanan --}}
            <div class="b-card">
                <div class="b-card-header">
                    <div class="b-card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span>Riwayat Pemesanan</span>
                    </div>
                </div>

                <div class="b-timeline">
                    @foreach ($booking->statusHistories as $history)
                        @php
                            $dotColor = match($history->to_status) {
                                'confirmed', 'fulfilled' => 'success',
                                'pending_payment' => 'warning',
                                'expired', 'cancelled' => 'danger',
                                default => 'info',
                            };
                        @endphp
                        <div class="b-timeline-item">
                            <div class="b-timeline-dot {{ $dotColor }}"></div>
                            <div class="b-timeline-title">{{ $bookingLabels[$history->to_status] ?? $history->to_status }}</div>
                            <div class="b-timeline-time">
                                {{ $history->created_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i') }} WIB
                            </div>
                            @if ($history->reason)
                                <div class="b-timeline-note">{{ $history->reason }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Riwayat Pembayaran --}}
            <div class="b-card">
                <div class="b-card-header">
                    <div class="b-card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                            <line x1="2" y1="10" x2="22" y2="10"></line>
                        </svg>
                        <span>Riwayat Pembayaran</span>
                    </div>
                </div>

                <div class="b-timeline">
                    @foreach ($booking->payment->statusHistories as $history)
                        @php
                            $pDotColor = match($history->to_status) {
                                'verified' => 'success',
                                'submitted' => 'info',
                                'unpaid' => 'warning',
                                'rejected', 'expired' => 'danger',
                                default => 'info',
                            };
                        @endphp
                        <div class="b-timeline-item">
                            <div class="b-timeline-dot {{ $pDotColor }}"></div>
                            <div class="b-timeline-title">{{ $paymentLabels[$history->to_status] ?? $history->to_status }}</div>
                            <div class="b-timeline-time">
                                {{ $history->created_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i') }} WIB
                            </div>
                            @if ($history->reason)
                                <div class="b-timeline-note">{{ $history->reason }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const countdown = document.getElementById('payment-countdown');
    if (countdown) {
        const deadline = Number(countdown.dataset.deadline);
        const serverNow = Number(countdown.dataset.serverNow);
        const startedAt = performance.now();
        let refreshed = false;
        const updateCountdown = () => {
            const remaining = deadline - serverNow - Math.floor((performance.now() - startedAt) / 1000);
            if (remaining <= 0) {
                countdown.textContent = 'Waktu pembayaran telah habis.';
                if (!refreshed) {
                    refreshed = true;
                    window.setTimeout(() => window.location.reload(), 1200);
                }
                return;
            }
            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;
            countdown.textContent = `Sisa waktu: ${minutes}m ${String(seconds).padStart(2, '0')}s`;
        };
        updateCountdown();
        window.setInterval(updateCountdown, 1000);
    }
</script>
@endpush