@extends('layouts.gowes')

@section('title', 'My bookings - GOWES')

@section('content')
<div class="wide-card">
    <div class="page-heading">
        <div><h1>My bookings</h1><p class="subtitle">Your booking and payment history.</p></div>
        <a class="action-link" href="{{ route('bikes.index') }}">Explore bikes</a>
    </div>

    @if (session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
    @if (session('warning'))<div class="error" role="status">{{ session('warning') }}</div>@endif

    @if ($bookings->isEmpty())
        <div class="panel">You do not have any bookings yet.</div>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Reference</th><th>Bike</th><th>Pickup (WIB)</th><th>Total</th><th>Booking</th><th>Payment</th><th></th></tr></thead>
                <tbody>
                @foreach ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->public_reference }}</td>
                        <td>{{ $booking->bike_brand_snapshot }} {{ $booking->bike_model_snapshot }}</td>
                        <td>{{ $booking->pickup_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i') }}</td>
                        <td>Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($booking->status)) }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($booking->payment?->status ?? 'unknown')) }}</td>
                        <td><a class="secondary-link" href="{{ route('bookings.show', $booking) }}">Details</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $bookings->links() }}</div>
    @endif
</div>
@endsection
