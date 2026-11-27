@extends('layouts.gowes')

@section('title', $bikeModel->brand.' '.$bikeModel->name.' - GOWES')

@section('content')
<div class="wide-card">
    <p><a class="secondary-link" href="{{ route('bikes.index') }}">← Explore Bikes</a></p>
    <div class="detail-grid">
        <div>
            @if ($bikeModel->image_path)
                <img class="bike-photo bike-detail-photo" src="{{ asset('storage/'.$bikeModel->image_path) }}" alt="{{ $bikeModel->brand }} {{ $bikeModel->name }}" style="width:100%;object-fit:cover;padding:0">
            @else
                <div class="bike-photo bike-detail-photo" role="img" aria-label="Photo not yet provided for {{ $bikeModel->brand }} {{ $bikeModel->name }}">
                    <span>{{ strtoupper($bikeModel->category->name) }}<br><br>PHOTO NOT YET PROVIDED</span>
                </div>
            @endif
        </div>
        <div>
            <span class="badge">{{ $bikeModel->category->name }}</span>
            <h1 style="margin-top:14px">{{ $bikeModel->brand }} {{ $bikeModel->name }}</h1>
            <p>{{ $bikeModel->description ?: 'More bike details will be added soon.' }}</p>
            <div class="panel">
                <strong>Rental rates</strong>
                @foreach ($rentalRates as $rate)
                    <p>{{ $rate->label }}: Rp {{ number_format((int) $rate->amount, 0, ',', '.') }}</p>
                @endforeach
            </div>
            <div class="panel">
                <strong>{{ $bikeModel->operational_units_count }} operational unit(s)</strong>
                <p class="muted-text">This is a general fleet count. Availability is checked against individual units for your selected pickup time and rental duration.</p>
            </div>
            @auth
                @if (auth()->user()->isCustomer())
                    <a class="action-link" href="{{ route('bookings.create', $bikeModel->slug) }}">Book this bike</a>
                @endif
            @else
                <a class="action-link" href="{{ route('login') }}">Log in to book</a>
            @endauth
        </div>
    </div>
</div>
@endsection
