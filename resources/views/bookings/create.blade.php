@extends('layouts.gowes')

@section('title', 'Book a bike - GOWES')

@section('content')
<div class="wide-card">
    <p><a class="secondary-link" href="{{ route('bikes.show', $bikeModel->slug) }}">← Back to bike details</a></p>
    <h1>Plan your ride</h1>
    <p class="subtitle">{{ $bikeModel->brand }} {{ $bikeModel->name }} · {{ $bikeModel->category->name }}</p>

    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)
                <li class="error">{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('bookings.quote') }}" class="panel">
        @csrf
        <input type="hidden" name="bike_model" value="{{ $bikeModel->slug }}">
        <input type="hidden" name="submission_token" value="{{ old('submission_token', $submissionToken) }}">
        <div class="form-grid">
            <div class="field">
                <label for="pickup_at">Pickup time (WIB)</label>
                <input id="pickup_at" type="datetime-local" name="pickup_at" min="{{ $minimumPickup }}" value="{{ old('pickup_at') }}" required>
            </div>
            <div class="field">
                <label for="duration_hours">Rental duration</label>
                <select id="duration_hours" name="duration_hours" required>
                    @for ($hours = 4; $hours <= 24; $hours++)
                        <option value="{{ $hours }}" @selected(old('duration_hours', 4) == $hours)>{{ $hours }} hours</option>
                    @endfor
                </select>
            </div>
        </div>
        <p class="muted-text">Choose 4–24 hours. Durations from 7 to 24 hours use the capped day rate. Times are shown in Asia/Jakarta (WIB).</p>
        <button class="action-link" type="submit">Check availability and price</button>
    </form>
</div>
@endsection
