@extends('layouts.gowes')

@section('title', 'Booking management - GOWES')

@section('content')
<div class="wide-card">
    <h1>Booking management</h1>
    <p class="subtitle">Search reservations and review their current lifecycle state.</p>
    @if (session('success'))<div class="alert-success" role="status">{{ session('success') }}</div>@endif
    @if (session('warning'))<div class="error" role="status">{{ session('warning') }}</div>@endif

    <form class="filter-form panel" method="GET" action="{{ route('admin.bookings.index') }}">
        <div class="field"><label for="q">Search</label><input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Reference, customer or email"></div>
        <div class="field">
            <label for="status">Booking status</label>
            <select id="status" name="status">
                <option value="">All statuses</option>
                @foreach (['pending_payment', 'confirmed', 'cancelled', 'expired', 'fulfilled'] as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="field"><label for="from">Pickup from</label><input id="from" type="date" name="from" value="{{ $filters['from'] ?? '' }}"></div>
        <div class="field"><label for="to">Pickup to</label><input id="to" type="date" name="to" value="{{ $filters['to'] ?? '' }}"></div>
        <button class="action-link" type="submit">Filter</button>
        <a class="secondary-link" href="{{ route('admin.bookings.index') }}">Clear</a>
    </form>

    @if ($bookings->isEmpty())
        <div class="panel">No bookings found.</div>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Reference</th><th>Customer</th><th>Bike</th><th>Pickup (WIB)</th><th>Total</th><th>Booking</th><th>Payment</th><th></th></tr></thead>
                <tbody>
                @foreach ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->public_reference }}</td>
                        <td>{{ $booking->customer->name }}<br><span class="muted-text">{{ $booking->customer->email }}</span></td>
                        <td>{{ $booking->bike_brand_snapshot }} {{ $booking->bike_model_snapshot }}</td>
                        <td>{{ $booking->pickup_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i') }}</td>
                        <td>Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($booking->status)) }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($booking->payment?->status ?? 'unknown')) }}</td>
                        <td><a class="secondary-link" href="{{ route('admin.bookings.show', $booking) }}">Review</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $bookings->links() }}</div>
    @endif
</div>
@endsection
