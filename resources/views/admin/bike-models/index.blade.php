@extends('layouts.gowes')

@section('title', 'Bike Models - GOWES Admin')

@section('content')
<div class="page-heading">
    <div><h1>Bike Models</h1><p class="subtitle">Manage catalog details and model visibility. Rental rates are global.</p></div>
    <a class="action-link" href="{{ route('admin.bike-models.create') }}">Add bike model</a>
</div>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<section class="panel">
    <form class="filter-form" method="GET" action="{{ route('admin.bike-models.index') }}">
        <div class="field">
            <label for="q">Search</label>
            <input id="q" name="q" value="{{ request('q') }}" placeholder="Brand or model name">
        </div>
        <div class="field">
            <label for="category">Category</label>
            <select id="category" name="category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}{{ $category->status === 'inactive' ? ' (inactive)' : '' }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
        </div>
        <button class="action-link" type="submit">Apply filters</button>
    </form>
</section>

<div class="table-wrap">
    <table>
        <thead><tr><th>Bike model</th><th>Category</th><th>Units</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            @forelse ($bikeModels as $bikeModel)
                <tr>
                    <td><strong>{{ $bikeModel->brand }} {{ $bikeModel->name }}</strong></td>
                    <td>{{ $bikeModel->category->name }}</td>
                    <td>{{ $bikeModel->units_count }}</td>
                    <td><span class="badge {{ $bikeModel->status === 'active' ? '' : 'muted' }}">{{ ucfirst($bikeModel->status) }}</span></td>
                    <td><a class="secondary-link" href="{{ route('admin.bike-models.edit', $bikeModel) }}">Edit</a></td>
                </tr>
            @empty
                <tr><td colspan="5">No bike models found. Create an active category first, then add a model.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $bikeModels->links() }}</div>
@endsection
