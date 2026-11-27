@extends('layouts.gowes')

@section('title', 'Booking '.$booking->public_reference.' - GOWES')

@section('content')
<div class="wide-card">
    <p><a class="secondary-link" href="{{ route('bookings.index') }}">← My bookings</a></p>
    <h1>Booking {{ $booking->public_reference }}</h1>
    <p class="subtitle">Booking: {{ str_replace('_', ' ', ucfirst($booking->status)) }} · Payment: {{ str_replace('_', ' ', ucfirst($booking->payment->status)) }}</p>

    @if (session('success'))<div class="alert-success" role="status">{{ session('success') }}</div>@endif
    @if (session('warning'))<div class="error" role="status">{{ session('warning') }}</div>@endif
    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)<li class="error">{{ $error }}</li>@endforeach
        </ul>
    @endif

    <section class="panel">
        <h2>Booking details</h2>
        <p>{{ $booking->bike_brand_snapshot }} {{ $booking->bike_model_snapshot }} · {{ $booking->bike_category_snapshot }}</p>
        <p>Pickup: {{ $booking->pickup_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i') }} WIB</p>
        <p>Due: {{ $booking->due_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i') }} WIB</p>
        <p>Duration: {{ $booking->duration_hours }} hours</p>
        <p>Total: <strong>Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</strong></p>
        @if ($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT)
            <p>Payment deadline: <strong>{{ $booking->payment_expires_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i:s') }} WIB</strong></p>
        @endif
    </section>

    <section class="panel">
        <h2>Payment</h2>
        @if ($paymentInstructions)
            <p>{!! nl2br(e($paymentInstructions)) !!}</p>
        @else
            <p class="error" role="status">Payment instructions have not been configured. Do not make a transfer. Contact GOWES Admin.</p>
        @endif

        @if ($booking->payment->proof_path)
            <p><a class="secondary-link" href="{{ route('payments.proof', $booking->payment) }}">Download your submitted proof</a></p>
        @endif

        @if (
            $paymentInstructions
            && $booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT
            && $booking->payment_expires_at->isFuture()
            && in_array($booking->payment->status, [\App\Models\Payment::STATUS_UNPAID, \App\Models\Payment::STATUS_REJECTED], true)
        )
            <form method="POST" action="{{ route('bookings.payment-proof.store', $booking) }}" enctype="multipart/form-data" class="panel">
                @csrf
                <label for="proof">Payment proof (JPG, PNG, WebP or PDF; max 5 MB)</label>
                <input id="proof" type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
                <p class="muted-text">A rejected proof can be submitted again before the payment deadline. Previous submissions are retained for audit.</p>
                <button class="action-link" type="submit">Submit payment proof</button>
            </form>
        @elseif ($booking->payment->status === \App\Models\Payment::STATUS_SUBMITTED)
            <p role="status">Payment proof submitted and waiting for Admin review.</p>
        @endif

        @if ($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT)
            <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Cancel this pending booking?')">
                @csrf
                <button class="secondary-link" type="submit">Cancel pending booking</button>
            </form>
        @endif
    </section>

    <section class="panel">
        <h2>Booking history</h2>
        <ol>
            @foreach ($booking->statusHistories as $history)
                <li>{{ str_replace('_', ' ', ucfirst($history->to_status)) }} · {{ $history->created_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i:s') }} WIB
                    @if ($history->reason) — {{ $history->reason }} @endif
                </li>
            @endforeach
        </ol>
    </section>

    <section class="panel">
        <h2>Payment history</h2>
        <ol>
            @foreach ($booking->payment->statusHistories as $history)
                <li>{{ str_replace('_', ' ', ucfirst($history->to_status)) }} · {{ $history->created_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i:s') }} WIB
                    @if ($history->reason) — {{ $history->reason }} @endif
                </li>
            @endforeach
        </ol>
    </section>
</div>
@endsection
