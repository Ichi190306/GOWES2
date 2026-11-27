@extends('layouts.gowes')

@section('title', 'Pemesanan Saya - GOWES')

@section('content')
<div class="wide-card">
    @php
        $bookingLabels = ['pending_payment' => 'Menunggu pembayaran', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa', 'fulfilled' => 'Selesai'];
        $paymentLabels = ['unpaid' => 'Belum dibayar', 'submitted' => 'Menunggu verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', 'expired' => 'Kedaluwarsa'];
    @endphp
    <div class="page-heading">
        <div><h1>Pemesanan saya</h1><p class="subtitle">Riwayat pemesanan dan pembayaran Anda.</p></div>
        <a class="action-link" href="{{ route('bikes.index') }}">Jelajahi sepeda</a>
    </div>

    @if (session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
    @if (session('warning'))<div class="error" role="status">{{ session('warning') }}</div>@endif

    @if ($bookings->isEmpty())
        <div class="panel">Anda belum memiliki pemesanan.</div>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Referensi</th><th>Sepeda</th><th>Pengambilan (WIB)</th><th>Total</th><th>Pemesanan</th><th>Pembayaran</th><th></th></tr></thead>
                <tbody>
                @foreach ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->public_reference }}</td>
                        <td>{{ $booking->bike_brand_snapshot }} {{ $booking->bike_model_snapshot }}</td>
                        <td>{{ $booking->pickup_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i') }}</td>
                        <td>Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</td>
                        <td>{{ $bookingLabels[$booking->status] ?? $booking->status }}</td>
                        <td>{{ $paymentLabels[$booking->payment?->status ?? ''] ?? 'Tidak diketahui' }}</td>
                        <td><a class="secondary-link" href="{{ route('bookings.show', $booking) }}">Detail</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $bookings->links() }}</div>
    @endif
</div>
@endsection
