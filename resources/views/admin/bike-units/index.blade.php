@extends('layouts.gowes')

@section('title', 'Bike Units - GOWES Admin')

@section('content')
<div class="page-heading">
    <div><h1>Bike Units</h1><p class="subtitle">Manage each physical bike and its operational status.</p></div>
    <a class="action-link" href="{{ route('admin.bike-units.create') }}">Add bike unit</a>
</div>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<section class="panel">
    <form class="filter-form" method="GET" action="{{ route('admin.bike-units.index') }}">
        <div class="field">
            <label for="q">Search</label>
            <input id="q" name="q" value="{{ request('q') }}" placeholder="Inventory code, brand or model">
        </div>
        <div class="field">
            <label for="status">Operational status</label>
            <select id="status" name="status">
                <option value="">All statuses</option>
                @foreach (['available', 'maintenance', 'inactive'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="condition">Condition</label>
            <select id="condition" name="condition">
                <option value="">All conditions</option>
                @foreach (['good', 'fair', 'poor'] as $condition)
                    <option value="{{ $condition }}" @selected(request('condition') === $condition)>{{ ucfirst($condition) }}</option>
                @endforeach
            </select>
        </div>
        <button class="action-link" type="submit">Apply filters</button>
    </form>
</section>

<div class="table-wrap">
    <table>
        <thead><tr><th>Inventory code</th><th>Bike model</th><th>Condition</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            @forelse ($bikeUnits as $bikeUnit)
                <tr>
                    <td><strong>{{ $bikeUnit->inventory_code }}</strong></td>
                    <td>{{ $bikeUnit->bikeModel->brand }} {{ $bikeUnit->bikeModel->name }}<br><span class="muted-text">{{ $bikeUnit->bikeModel->category->name }}</span></td>
                    <td>{{ ucfirst($bikeUnit->physical_condition) }}</td>
                    <td><span class="badge {{ $bikeUnit->status === 'available' ? '' : 'muted' }}">{{ ucfirst($bikeUnit->status) }}</span></td>
                    <td><a class="secondary-link" href="{{ route('admin.bike-units.edit', $bikeUnit) }}">Edit</a></td>
                </tr>
            @empty
                <tr><td colspan="5">No bike units found. Add a physical bike unit to an existing model.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $bikeUnits->links() }}</div>
@endsection
