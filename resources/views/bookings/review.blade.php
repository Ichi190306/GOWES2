@extends('layouts.gowes')

@section('title', 'Review booking - GOWES')

@section('content')
<div class="wide-card">
    <h1>Review your booking</h1>
    <p class="subtitle">Confirm the bike, time and price before creating the booking.</p>

    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)
                <li class="error">{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <section class="panel">
        <h2>{{ $bikeModel->brand }} {{ $bikeModel->name }}</h2>
        <p>{{ $bikeModel->category->name }}</p>
        <p>Pickup: {{ $quote['pickup_at']->format('d M Y, H:i') }} WIB</p>
        <p>Due: {{ $quote['due_at']->format('d M Y, H:i') }} WIB</p>
        <p>Duration: {{ $durationHours }} hours</p>
        <p>Available units for this interval: <strong>{{ $quote['available_units'] }}</strong></p>
    </section>

    <section class="panel">
        <h2>Price breakdown</h2>
        @if ($durationHours <= 6)
            <p>4-hour base rate: Rp {{ number_format($quote['snapshot']['rates']['four_hours'], 0, ',', '.') }}</p>
            @if ($durationHours > 4)
                <p>{{ $durationHours - 4 }} additional hour(s): Rp {{ number_format(($durationHours - 4) * $quote['snapshot']['rates']['additional_hour'], 0, ',', '.') }}</p>
            @endif
        @else
            <p>24-hour rate: Rp {{ number_format($quote['snapshot']['rates']['twenty_four_hours'], 0, ',', '.') }}</p>
        @endif
        <p class="price">Total: Rp {{ number_format($quote['total_amount'], 0, ',', '.') }}</p>
    </section>

    @if ($quote['available_units'] > 0)
        <form method="POST" action="{{ route('bookings.store') }}" class="panel">
            @csrf
            <input type="hidden" name="bike_model" value="{{ $bikeModel->slug }}">
            <input type="hidden" name="pickup_at" value="{{ $pickupInput }}">
            <input type="hidden" name="duration_hours" value="{{ $durationHours }}">
            <input type="hidden" name="submission_token" value="{{ $submissionToken }}">
            <label style="display:flex;align-items:flex-start;gap:10px">
                <input type="checkbox" name="confirm" value="1" required style="width:auto;margin-top:3px">
                <span>I have reviewed the booking details and understand the 15-minute payment hold.</span>
            </label>
            <div class="form-actions">
                <button class="action-link" type="submit">Confirm booking</button>
                <a class="secondary-link" href="{{ route('bookings.create', $bikeModel->slug) }}">Change details</a>
            </div>
        </form>
    @else
        <div class="panel">
            <p role="status">No unit is available for this time. Choose another pickup time.</p>
            <a class="action-link" href="{{ route('bookings.create', $bikeModel->slug) }}">Choose another time</a>
        </div>
    @endif
</div>
@endsection
