@extends('layouts.gowes')

@section('title', 'Manajemen Pemesanan - GOWES Admin')

@section('content')
<div class="wide-card" style="border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    <div class="page-heading">
        <div>
            <span class="badge" style="margin-bottom: 8px;">Operasional Admin</span>
            <h1 style="font-size: 26px; font-weight: 800; letter-spacing: -0.8px;">Manajemen Pemesanan</h1>
            <p class="subtitle" style="margin-bottom: 0;">Monitor seluruh transaksi pemesanan sepeda dan verifikasi status pembayaran pelanggan.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert-success" role="status" style="border-radius: 12px;">{{ session('success') }}</div>
    @endif
    @if (session('warning'))
        <div class="error" role="status" style="border-radius: 12px;">{{ session('warning') }}</div>
    @endif

    {{-- Filter Form --}}
    <form class="filter-form panel" method="GET" action="{{ route('admin.bookings.index') }}" style="background: #fafafa; border-radius: 16px; padding: 18px;">
        <div class="field" style="flex: 2 1 200px;">
            <label for="q">Pencarian</label>
            <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Kode referensi, nama, atau email...">
        </div>
        <div class="field" style="flex: 1 1 180px;">
            <label for="status">Status Pemesanan</label>
            <select id="status" name="status">
                <option value="">Semua Status</option>
                @foreach (['pending_payment', 'confirmed', 'cancelled', 'expired', 'fulfilled'] as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>
                        {{ ['pending_payment' => 'Menunggu Pembayaran', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa', 'fulfilled' => 'Selesai'][$status] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="field" style="flex: 1 1 140px;">
            <label for="from">Dari Tanggal</label>
            <input id="from" type="date" name="from" value="{{ $filters['from'] ?? '' }}">
        </div>
        <div class="field" style="flex: 1 1 140px;">
            <label for="to">Sampai Tanggal</label>
            <input id="to" type="date" name="to" value="{{ $filters['to'] ?? '' }}">
        </div>
        <div style="display: flex; gap: 8px; align-items: center;">
            <button class="action-link" type="submit" style="padding: 10px 18px; border-radius: 10px; font-weight: 800;">Terapkan</button>
            <a class="secondary-link" href="{{ route('admin.bookings.index') }}" style="padding: 10px 14px; background: #fff; border: 1px solid var(--line); border-radius: 10px;">Reset</a>
        </div>
    </form>

    @if ($bookings->isEmpty())
        <div class="panel" style="text-align: center; padding: 48px 24px; border-radius: 16px;">
            <div style="font-size: 32px; margin-bottom: 8px;">📋</div>
            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">Pemesanan tidak ditemukan</h3>
            <p class="muted-text">Belum ada pemesanan yang sesuai dengan kriteria filter pencarian Anda.</p>
        </div>
    @else
        <div class="table-wrap" style="border-radius: 14px; overflow: hidden; border: 1px solid var(--line);">
            <table>
                <thead>
                    <tr>
                        <th>Referensi</th>
                        <th>Pelanggan</th>
                        <th>Sepeda</th>
                        <th>Jadwal Pengambilan</th>
                        <th>Total</th>
                        <th>Status Booking</th>
                        <th>Status Bayar</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($bookings as $booking)
                    @php
                        $bookingBadge = match($booking->status) {
                            'pending_payment' => 'background: #fef3c7; color: #92400e;',
                            'confirmed' => 'background: #dbeafe; color: #1e40af;',
                            'fulfilled' => 'background: #dcfce7; color: #166534;',
                            'cancelled' => 'background: #fee2e2; color: #991b1b;',
                            default => 'background: #f3f4f6; color: #374151;',
                        };
                        $paymentBadge = match($booking->payment?->status) {
                            'unpaid' => 'background: #fef3c7; color: #92400e;',
                            'submitted' => 'background: #e0f2fe; color: #075985; border: 1px solid #bae6fd;',
                            'verified' => 'background: #dcfce7; color: #166534;',
                            'rejected' => 'background: #fee2e2; color: #991b1b;',
                            default => 'background: #f3f4f6; color: #374151;',
                        };
                    @endphp
                    <tr>
                        <td>
                            <code style="font-weight: 800; font-size: 13px; color: var(--ink);">{{ $booking->public_reference }}</code>
                        </td>
                        <td>
                            <strong>{{ $booking->customer->name }}</strong><br>
                            <span class="muted-text" style="font-size: 12px;">{{ $booking->customer->email }}</span>
                        </td>
                        <td>
                            <strong>{{ $booking->bike_brand_snapshot }}</strong> {{ $booking->bike_model_snapshot }}
                        </td>
                        <td>
                            {{ $booking->pickup_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i') }} WIB
                        </td>
                        <td>
                            <strong style="color: var(--ink);">Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            <span class="badge" style="{{ $bookingBadge }}">
                                {{ ['pending_payment' => 'Menunggu Pembayaran', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa', 'fulfilled' => 'Selesai'][$booking->status] ?? $booking->status }}
                            </span>
                        </td>
                        <td>
                            <span class="badge" style="{{ $paymentBadge }}">
                                {{ ['unpaid' => 'Belum Dibayar', 'submitted' => 'Menunggu Verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', 'expired' => 'Kedaluwarsa'][$booking->payment?->status ?? ''] ?? 'Tidak Diketahui' }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <a class="action-link" href="{{ route('admin.bookings.show', $booking) }}" style="padding: 6px 14px; font-size: 12px; border-radius: 8px;">
                                Tinjau →
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination" style="margin-top: 16px;">{{ $bookings->links() }}</div>
    @endif
</div>
@endsection
