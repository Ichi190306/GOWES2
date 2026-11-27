@extends('layouts.gowes')

@section('title', 'Pesan Sepeda - GOWES')

@section('content')
<div class="wide-card">
    <p><a class="secondary-link" href="{{ route('bikes.show', $bikeModel->slug) }}">← Kembali ke detail sepeda</a></p>
    <h1>Rencanakan perjalanan</h1>
    <p class="subtitle">{{ $bikeModel->brand }} {{ $bikeModel->name }} · {{ $bikeModel->category->name }}</p>
    @unless ($qrisAvailable)
        <p class="error" role="status">QRIS resmi GOWES belum tersedia. Pemesanan baru belum dapat dibuat. Jangan melakukan pembayaran.</p>
    @endunless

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
                <label for="pickup_at">Waktu pengambilan (WIB)</label>
                <input id="pickup_at" type="datetime-local" name="pickup_at" min="{{ $minimumPickup }}" value="{{ old('pickup_at') }}" required>
            </div>
            <div class="field">
                <label for="duration_hours">Durasi sewa</label>
                <select id="duration_hours" name="duration_hours" required>
                    @for ($hours = 4; $hours <= 24; $hours++)
                        <option value="{{ $hours }}" @selected(old('duration_hours', 4) == $hours)>{{ $hours }} jam</option>
                    @endfor
                </select>
            </div>
        </div>
        <p class="muted-text">Pilih durasi 4–24 jam. Tarif 4 jam pertama Rp35.000, setiap tambahan jam Rp10.000, dengan tarif maksimal Rp60.000 untuk durasi 7–24 jam. Waktu ditampilkan dalam WIB.</p>
        <button class="action-link" type="submit" @disabled(! $qrisAvailable)>Periksa ketersediaan dan harga</button>
    </form>
</div>
@endsection
