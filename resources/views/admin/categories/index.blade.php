@extends('layouts.gowes')

@section('title', 'Bike Categories - GOWES Admin')

@section('content')
<div class="page-heading">
    <div>
        <h1>Bike Categories</h1>
        <p class="subtitle">Organize the bikes in your rental fleet.</p>
    </div>
    <a class="action-link" href="{{ route('admin.categories.create') }}">Add category</a>
</div>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<section class="panel">
    <form class="filter-form" method="GET" action="{{ route('admin.categories.index') }}">
        <div class="field">
            <label for="q">Search</label>
            <input id="q" name="q" value="{{ request('q') }}" placeholder="Category name or description">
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
        <thead>
            <tr><th>Category</th><th>Slug</th><th>Models</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td><strong>{{ $category->name }}</strong><br><span class="muted-text">{{ Str::limit($category->description, 90) }}</span></td>
                    <td>{{ $category->slug }}</td>
                    <td>{{ $category->bike_models_count }}</td>
                    <td><span class="badge {{ $category->status === 'active' ? '' : 'muted' }}">{{ ucfirst($category->status) }}</span></td>
                    <td><a class="secondary-link" href="{{ route('admin.categories.edit', $category) }}">Edit</a></td>
                </tr>
            @empty
                <tr><td colspan="5">No categories found. Add one to start organizing your fleet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $categories->links() }}</div>
@endsection
