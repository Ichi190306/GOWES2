@extends('layouts.gowes')

@section('title', 'Booking '.$booking->public_reference.' - GOWES')

@section('content')
<div class="wide-card">
    @php
        $bookingLabels = [
            'pending_payment' => 'Menunggu pembayaran',
            'confirmed' => 'Dikonfirmasi',
            'cancelled' => 'Dibatalkan',
            'expired' => 'Kedaluwarsa',
            'fulfilled' => 'Selesai',
        ];
        $paymentLabels = [
            'unpaid' => 'Belum dibayar',
            'submitted' => 'Menunggu verifikasi',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            'expired' => 'Kedaluwarsa',
        ];
    @endphp
    <p><a class="secondary-link" href="{{ route('bookings.index') }}">← Pemesanan saya</a></p>
    <h1>Pemesanan {{ $booking->public_reference }}</h1>
    <p class="subtitle">Pemesanan: {{ $bookingLabels[$booking->status] ?? $booking->status }} · Pembayaran: {{ $paymentLabels[$booking->payment->status] ?? $booking->payment->status }}</p>

    @if (session('success'))<div class="alert-success" role="status">{{ session('success') }}</div>@endif
    @if (session('warning'))<div class="error" role="status">{{ session('warning') }}</div>@endif
    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)<li class="error">{{ $error }}</li>@endforeach
        </ul>
    @endif

    <section class="panel" id="booking-details">
        <h2>Detail pemesanan</h2>
        <p>{{ $booking->bike_brand_snapshot }} {{ $booking->bike_model_snapshot }} · {{ $booking->bike_category_snapshot }}</p>
        <p>Pengambilan: {{ $booking->pickup_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i') }} WIB</p>
        <p>Pengembalian: {{ $booking->due_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i') }} WIB</p>
        <p>Durasi: {{ $booking->duration_hours }} jam</p>
        @if ($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT)
            <p>Batas pembayaran: <strong>{{ $booking->payment_expires_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i:s') }} WIB</strong></p>
            @if (
                in_array($booking->payment->status, [\App\Models\Payment::STATUS_UNPAID, \App\Models\Payment::STATUS_REJECTED], true)
                && $booking->payment_expires_at->isFuture()
            )
                <p id="payment-countdown" class="subtitle" data-deadline="{{ $booking->payment_expires_at->timestamp }}" data-server-now="{{ $serverNowEpoch }}" aria-live="polite"></p>
            @endif
        @endif
    </section>

    <section class="panel">
        <h2>Ringkasan harga</h2>
        <p>Durasi sewa: {{ $booking->duration_hours }} jam</p>
        <p>Harga sewa: <strong>Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</strong></p>
        <p>Total pembayaran: <strong>Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</strong></p>
    </section>

    <section class="panel">
        <h2>Pembayaran</h2>
        @if ($qrisImageUrl)
            <div style="background: #fafafa; border: 1px solid var(--line); border-radius: 14px; padding: 20px; margin-bottom: 20px;">
                <p style="margin: 0 0 6px;">Merchant QRIS: <strong>Netnot Store</strong></p>
                <p class="muted-text" style="margin: 0 0 16px;">Ini QRIS statis. Masukkan nominal pembayaran sesuai total pemesanan secara manual pada aplikasi e-wallet / mobile banking Anda.</p>
                <div style="display: flex; gap: 20px; align-items: flex-start; flex-wrap: wrap;">
                    <div style="background: #fff; padding: 14px; border-radius: 16px; border: 1px solid var(--line); box-shadow: 0 4px 16px rgba(0,0,0,0.06); max-width: 300px; width: 100%;">
                        <img src="{{ $qrisImageUrl }}" alt="QRIS statis untuk merchant Netnot Store" style="display:block; width:100%; height:auto; border-radius: 8px;">
                    </div>
                    <div style="flex: 1 1 220px; display: flex; flex-direction: column; gap: 10px;">
                        <div style="background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 14px;">
                            <span class="muted-text" style="font-size: 11px; text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 2px;">Kode Booking</span>
                            <div style="font-size: 16px; font-weight: 800; color: var(--ink); font-family: monospace;">{{ $booking->public_reference }}</div>
                        </div>
                        <div style="background: #ecfccb; border: 1px solid #d9f99d; border-radius: 12px; padding: 14px;">
                            <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #365314; display: block; margin-bottom: 2px;">Nominal Transfer Tepat</span>
                            <div style="font-size: 22px; font-weight: 900; color: #166534;">Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($paymentInstructions)
            <p>{!! nl2br(e($paymentInstructions)) !!}</p>
        @elseif ($booking->payment->status === \App\Models\Payment::STATUS_SUBMITTED)
            <div class="payment-review-status" role="status" aria-live="polite">
                <h3>Menunggu Verifikasi</h3>
                <p>Bukti pembayaran sudah diterima dan sedang diperiksa Admin. Booking belum dikonfirmasi.</p>
                <p>Kode booking: <strong>{{ $booking->public_reference }}</strong></p>
                <p>Nominal pembayaran: <strong>Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</strong></p>
                <a class="action-link" href="#booking-details">Lihat detail booking</a>
            </div>
        @elseif ($booking->payment->status === \App\Models\Payment::STATUS_VERIFIED)
            <p role="status">Pembayaran telah diverifikasi Admin.</p>
        @elseif (in_array($booking->status, [\App\Models\Booking::STATUS_EXPIRED, \App\Models\Booking::STATUS_CANCELLED], true))
            <p role="status">Pemesanan {{ $bookingLabels[$booking->status] ?? $booking->status }}. Pembayaran tidak dapat dilanjutkan.</p>
        @else
            <p class="error" role="status">Informasi pembayaran belum tersedia. Jangan melakukan pembayaran. Hubungi Admin.</p>
        @endif

        @if ($booking->payment->proof_path)
            <p><a class="secondary-link" href="{{ route('payments.proof', $booking->payment) }}">Unduh bukti pembayaran yang dikirim</a></p>
        @endif

        @if (
            $paymentReady
            && $booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT
            && $booking->payment_expires_at->isFuture()
            && in_array($booking->payment->status, [\App\Models\Payment::STATUS_UNPAID, \App\Models\Payment::STATUS_REJECTED], true)
        )
            <form method="POST" action="{{ route('bookings.payment-proof.store', $booking) }}" enctype="multipart/form-data" class="panel">
                @csrf
                <label for="proof">Bukti pembayaran (JPG, PNG, WebP atau PDF; maks. 5 MB)</label>
                <input id="proof" type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
                <p class="muted-text">Unggah bukti tidak otomatis mengonfirmasi pembayaran; Admin akan memverifikasi transaksi. Bukti yang ditolak dapat dikirim ulang sebelum batas pembayaran.</p>
                <button class="action-link" type="submit">Kirim bukti pembayaran</button>
            </form>
        @endif

        @if ($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT && in_array($booking->payment->status, [\App\Models\Payment::STATUS_UNPAID, \App\Models\Payment::STATUS_REJECTED], true))
            <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan pemesanan ini?')">
                @csrf
                <button class="secondary-link" type="submit">Batalkan pemesanan</button>
            </form>
        @elseif ($booking->payment->status === \App\Models\Payment::STATUS_SUBMITTED)
            <p class="muted-text">Untuk pembatalan setelah bukti dikirim, hubungi Admin.</p>
        @endif
    </section>

    <section class="panel">
        <h2>Riwayat pemesanan</h2>
        <ol>
            @foreach ($booking->statusHistories as $history)
                <li>{{ $bookingLabels[$history->to_status] ?? $history->to_status }} · {{ $history->created_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i:s') }} WIB
                    @if ($history->reason) — {{ $history->reason }} @endif
                </li>
            @endforeach
        </ol>
    </section>

    <section class="panel">
        <h2>Riwayat pembayaran</h2>
        <ol>
            @foreach ($booking->payment->statusHistories as $history)
                <li>{{ $paymentLabels[$history->to_status] ?? $history->to_status }} · {{ $history->created_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i:s') }} WIB
                    @if ($history->reason) — {{ $history->reason }} @endif
                </li>
            @endforeach
        </ol>
    </section>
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
                countdown.textContent = 'Waktu pembayaran telah habis. Status akan diperbarui dari server.';
                if (!refreshed) {
                    refreshed = true;
                    window.setTimeout(() => window.location.reload(), 1200);
                }
                return;
            }
            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;
            countdown.textContent = `Sisa waktu pembayaran: ${minutes}:${String(seconds).padStart(2, '0')}`;
        };
        updateCountdown();
        window.setInterval(updateCountdown, 1000);
    }
</script>
@endpush
