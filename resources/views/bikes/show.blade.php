@extends('layouts.gowes')

@section('title', $bikeModel->brand.' '.$bikeModel->name.' - GOWES')

@section('content')
<div class="wide-card">
    <p><a class="secondary-link" href="{{ route('bikes.index') }}">← Jelajahi sepeda</a></p>
    <div class="detail-grid">
        <div>
            @if ($bikeModel->image_path)
                <img class="bike-photo bike-detail-photo" src="{{ asset('storage/'.$bikeModel->image_path) }}" alt="{{ $bikeModel->brand }} {{ $bikeModel->name }}" style="width:100%;object-fit:cover;padding:0">
            @else
                <div class="bike-photo bike-detail-photo" role="img" aria-label="Foto belum tersedia untuk {{ $bikeModel->brand }} {{ $bikeModel->name }}">
                    <span>{{ strtoupper($bikeModel->category->name) }}<br><br>FOTO BELUM TERSEDIA</span>
                </div>
            @endif
        </div>
        <div>
            <span class="badge">{{ $bikeModel->category->name }}</span>
            <h1 style="margin-top:14px">{{ $bikeModel->brand }} {{ $bikeModel->name }}</h1>
            <p>{{ $bikeModel->description ?: 'Informasi sepeda akan ditambahkan.' }}</p>
            <div class="panel">
                <strong>Tarif sewa</strong>
                @foreach ($rentalRates as $rate)
                    <p>{{ ['four_hours' => 'Empat jam pertama', 'additional_hour' => 'Setiap jam tambahan', 'twenty_four_hours' => 'Tarif maksimal 7–24 jam'][$rate->rate_key] ?? $rate->label }}: Rp {{ number_format((int) $rate->amount, 0, ',', '.') }}</p>
                @endforeach
            </div>
            <div class="panel">
                <strong>{{ $bikeModel->operational_units_count }} unit operasional</strong>
                <p class="muted-text">Jumlah ini adalah informasi umum armada. Ketersediaan diperiksa pada unit dan rentang waktu yang Anda pilih.</p>
            </div>
            @auth
                @if (auth()->user()->isCustomer())
                    <a class="action-link" href="{{ route('bookings.create', $bikeModel->slug) }}">Pesan sepeda ini</a>
                @endif
            @else
                <a class="action-link" href="{{ route('login') }}">Masuk untuk memesan</a>
            @endauth
        </div>
    </div>
</div>
@endsection
