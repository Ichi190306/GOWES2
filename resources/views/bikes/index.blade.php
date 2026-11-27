@extends('layouts.gowes')

@section('title', 'Explore Bikes - GOWES')

@section('content')
<div class="wide-card">
    <div class="page-heading">
        <div><h1>Find your next ride.</h1><p class="subtitle">Explore the GOWES fleet by riding style.</p></div>
    </div>

    <section class="panel">
        <form class="filter-form" method="GET" action="{{ route('bikes.index') }}">
            <div class="field">
                <label for="q">Search bikes</label>
                <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Brand or model">
            </div>
            <div class="field">
                <label for="category">Category</label>
                <select id="category" name="category">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <button class="action-link" type="submit">Explore</button>
            @if (($filters['q'] ?? null) || ($filters['category'] ?? null))
                <a class="secondary-link" href="{{ route('bikes.index') }}">Clear filters</a>
            @endif
        </form>
    </section>

    <section class="panel">
        <h2>Rental rates</h2>
        @foreach ($rentalRates as $rate)
            <p><strong>{{ $rate->label }}:</strong> Rp {{ number_format((int) $rate->amount, 0, ',', '.') }}</p>
        @endforeach
        <p class="muted-text">Booking totals are calculated from the selected rental duration.</p>
    </section>

    @if ($bikeModels->isEmpty())
        <div class="panel">No bikes match those filters yet. Try another category or search.</div>
    @else
        <div class="bike-grid">
            @foreach ($bikeModels as $bikeModel)
                <article class="bike-card">
                    @if ($bikeModel->image_path)
                        <img class="bike-photo" src="{{ asset('storage/'.$bikeModel->image_path) }}" alt="{{ $bikeModel->brand }} {{ $bikeModel->name }}" style="width:100%;object-fit:cover;padding:0">
                    @else
                        <div class="bike-photo" role="img" aria-label="Photo not yet provided for {{ $bikeModel->brand }} {{ $bikeModel->name }}">
                            <span>{{ strtoupper($bikeModel->category->name) }}<br><br>PHOTO NOT YET PROVIDED</span>
                        </div>
                    @endif
                    <div class="bike-card-body">
                        <span class="badge">{{ $bikeModel->category->name }}</span>
                        <h2>{{ $bikeModel->brand }} {{ $bikeModel->name }}</h2>
                        <p class="muted-text">{{ $bikeModel->operational_units_count }} operational unit(s)</p>
                        <a class="secondary-link" href="{{ route('bikes.show', $bikeModel->slug) }}">View bike details</a>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="pagination">{{ $bikeModels->links() }}</div>
    @endif

    <p class="muted-text">Operational unit counts are general fleet information. Availability is checked against individual units for your selected pickup time and rental duration.</p>
</div>
@endsection
