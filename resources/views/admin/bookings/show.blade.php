@extends('layouts.gowes')

@section('title', 'Review booking '.$booking->public_reference.' - GOWES')

@section('content')
<div class="wide-card">
    <p><a class="secondary-link" href="{{ route('admin.bookings.index') }}">← Booking management</a></p>
    <h1>{{ $booking->public_reference }}</h1>
    <p class="subtitle">Booking: {{ str_replace('_', ' ', ucfirst($booking->status)) }} · Payment: {{ str_replace('_', ' ', ucfirst($booking->payment->status)) }}</p>

    @if (session('success'))<div class="alert-success" role="status">{{ session('success') }}</div>@endif
    @if (session('warning'))<div class="error" role="status">{{ session('warning') }}</div>@endif
    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)<li class="error">{{ $error }}</li>@endforeach
        </ul>
    @endif

    <section class="panel">
        <h2>Customer</h2>
        <p>{{ $booking->customer->name }} · {{ $booking->customer->email }}</p>
        <h2>Bike and schedule</h2>
        <p>{{ $booking->bike_brand_snapshot }} {{ $booking->bike_model_snapshot }} · {{ $booking->bike_category_snapshot }}</p>
        <p>Internal inventory code: {{ $booking->bikeUnit->inventory_code }}</p>
        <p>Pickup: {{ $booking->pickup_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i') }} WIB</p>
        <p>Due: {{ $booking->due_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i') }} WIB</p>
        <p>Duration: {{ $booking->duration_hours }} hours</p>
        <p>Payment deadline: {{ $booking->payment_expires_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i:s') }} WIB</p>
        <p>Total snapshot: <strong>Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</strong></p>
        <pre style="white-space:pre-wrap">{{ json_encode($booking->rate_snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
    </section>

    <section class="panel">
        <h2>Payment review</h2>
        <p>Status: {{ str_replace('_', ' ', ucfirst($booking->payment->status)) }}</p>
        @if ($booking->payment->proof_path)
            <p><a class="secondary-link" href="{{ route('admin.payments.proof', $booking->payment) }}">Download current proof</a></p>
        @else
            <p>No payment proof submitted.</p>
        @endif

        @if ($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT
            && $booking->payment->status === \App\Models\Payment::STATUS_SUBMITTED
            && $booking->payment_expires_at->isFuture())
            <form method="POST" action="{{ route('admin.bookings.verify-payment', $booking) }}" class="panel">
                @csrf
                <label for="verify-reason">Verification note</label>
                <textarea id="verify-reason" name="reason" minlength="5" maxlength="1000" required></textarea>
                <button class="action-link" type="submit">Verify payment and confirm booking</button>
            </form>
            <form method="POST" action="{{ route('admin.bookings.reject-payment', $booking) }}" class="panel">
                @csrf
                <label for="reject-reason">Rejection reason</label>
                <textarea id="reject-reason" name="reason" minlength="5" maxlength="1000" required></textarea>
                <button type="submit" class="secondary-link">Reject payment</button>
            </form>
        @endif

        @if (in_array($booking->status, [\App\Models\Booking::STATUS_PENDING_PAYMENT, \App\Models\Booking::STATUS_CONFIRMED], true))
            <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}" class="panel">
                @csrf
                <label for="cancel-reason">Administrative cancellation reason</label>
                <textarea id="cancel-reason" name="reason" minlength="5" maxlength="1000" required></textarea>
                <button type="submit" class="secondary-link">Cancel booking</button>
            </form>
        @endif
    </section>

    <section class="panel">
        <h2>Booking history</h2>
        <ol>
            @foreach ($booking->statusHistories as $history)
                <li>{{ str_replace('_', ' ', ucfirst($history->to_status)) }} · {{ $history->created_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i:s') }} WIB · {{ $history->actor?->name ?? 'System' }}
                    @if ($history->reason) — {{ $history->reason }} @endif
                </li>
            @endforeach
        </ol>
    </section>

    <section class="panel">
        <h2>Payment history</h2>
        <ol>
            @foreach ($booking->payment->statusHistories as $history)
                <li>{{ str_replace('_', ' ', ucfirst($history->to_status)) }} · {{ $history->created_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i:s') }} WIB · {{ $history->actor?->name ?? 'System' }}
                    @if ($history->reason) — {{ $history->reason }} @endif
                    @if ($history->proof_path_snapshot)
                        · <a class="secondary-link" href="{{ route('admin.payment-history.proof', $history) }}">Download retained proof</a>
                    @endif
                </li>
            @endforeach
        </ol>
    </section>
</div>
@endsection
