@extends('layouts.gowes')

@section('title', 'Tinjau Pemesanan - GOWES')

@section('content')
<div class="wide-card">
    <h1>Tinjau pemesanan</h1>
    <p class="subtitle">Pastikan sepeda, waktu, dan harga sebelum membuat pemesanan.</p>
    @unless ($qrisAvailable)
        <p class="error" role="status">QRIS pembayaran belum tersedia. Pemesanan baru belum dapat dibuat. Jangan melakukan pembayaran.</p>
    @endunless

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
        <p>Pengambilan: {{ $quote['pickup_at']->format('d/m/Y, H:i') }} WIB</p>
        <p>Pengembalian: {{ $quote['due_at']->format('d/m/Y, H:i') }} WIB</p>
        <p>Durasi: {{ $durationHours }} jam</p>
        <p>Unit tersedia pada rentang waktu ini: <strong>{{ $quote['available_units'] }}</strong></p>
    </section>

    <section class="panel">
        <h2>Rincian harga</h2>
        @if ($durationHours <= 6)
            <p>Tarif dasar 4 jam: Rp {{ number_format($quote['snapshot']['rates']['four_hours'], 0, ',', '.') }}</p>
            @if ($durationHours > 4)
                <p>{{ $durationHours - 4 }} jam tambahan: Rp {{ number_format(($durationHours - 4) * $quote['snapshot']['rates']['additional_hour'], 0, ',', '.') }}</p>
            @endif
        @else
            <p>Tarif harian (maksimal 24 jam): Rp {{ number_format($quote['snapshot']['rates']['twenty_four_hours'], 0, ',', '.') }}</p>
        @endif
        <p class="price">Total: Rp {{ number_format($quote['total_amount'], 0, ',', '.') }}</p>
    </section>

    @if ($qrisAvailable && $quote['available_units'] > 0)
        <form method="POST" action="{{ route('bookings.store') }}" class="panel">
            @csrf
            <input type="hidden" name="bike_model" value="{{ $bikeModel->slug }}">
            <input type="hidden" name="pickup_at" value="{{ $pickupInput }}">
            <input type="hidden" name="duration_hours" value="{{ $durationHours }}">
            <input type="hidden" name="submission_token" value="{{ $submissionToken }}">
            <label style="display:flex;align-items:flex-start;gap:10px">
                <input type="checkbox" name="confirm" value="1" required style="width:auto;margin-top:3px">
                <span>Saya telah memeriksa detail pemesanan dan memahami bahwa batas pembayaran adalah 15 menit.</span>
            </label>
            <div class="form-actions">
                <button class="action-link" type="submit">Buat pemesanan</button>
                <a class="secondary-link" href="{{ route('bookings.create', $bikeModel->slug) }}">Ubah detail</a>
            </div>
        </form>
    @elseif ($qrisAvailable)
        <div class="panel">
            <p role="status">Tidak ada unit tersedia pada waktu ini. Pilih waktu pengambilan lain.</p>
            <a class="action-link" href="{{ route('bookings.create', $bikeModel->slug) }}">Pilih waktu lain</a>
        </div>
    @endif
</div>
@endsection
