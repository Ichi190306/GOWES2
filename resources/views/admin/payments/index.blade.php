@extends('layouts.gowes')

@section('title', 'Antrean Pembayaran - GOWES')

@section('content')
<div class="wide-card">
    <h1>Antrean Pembayaran</h1>
    <p class="subtitle">Cari pembayaran dan buka detail booking untuk meninjau bukti.</p>

    <form class="filter-form panel" method="GET" action="{{ route('admin.payments.index') }}">
        <div class="field">
            <label for="q">Cari</label>
            <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Referensi booking, nama, atau email">
        </div>
        <div class="field">
            <label for="status">Status pembayaran</label>
            <select id="status" name="status">
                <option value="all" @selected(($filters['status'] ?? '') === 'all')>Semua status</option>
                @foreach (['unpaid', 'submitted', 'verified', 'rejected', 'expired'] as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ['unpaid' => 'Belum dibayar', 'submitted' => 'Menunggu verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', 'expired' => 'Kedaluwarsa'][$status] }}</option>
                @endforeach
            </select>
        </div>
        <button class="action-link" type="submit">Terapkan</button>
        <a class="secondary-link" href="{{ route('admin.payments.index') }}">Hapus filter</a>
    </form>

    @if ($payments->isEmpty())
        <div class="panel">Tidak ada pembayaran yang cocok.</div>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Referensi</th><th>Customer</th><th>Jumlah</th><th>Status</th><th>Bukti dikirim</th><th></th></tr></thead>
                <tbody>
                @foreach ($payments as $payment)
                    <tr>
                        <td>{{ $payment->booking->public_reference }}</td>
                        <td>{{ $payment->booking->customer->name }}<br><span class="muted-text">{{ $payment->booking->customer->email }}</span></td>
                        <td>Rp {{ number_format((int) $payment->booking->total_amount, 0, ',', '.') }}</td>
                        <td>{{ ucfirst($payment->status) }}</td>
                        <td>{{ $payment->submitted_at?->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i:s') ?? '—' }} WIB</td>
                        <td><a class="secondary-link" href="{{ route('admin.bookings.show', $payment->booking) }}">Buka booking</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $payments->links() }}</div>
    @endif
</div>
@endsection
