@extends('layouts.gowes')

@section('title', 'Kategori Sepeda - GOWES Admin')

@section('content')
<div class="page-heading">
    <div>
        <h1>Kategori sepeda</h1>
        <p class="subtitle">Kelola kategori armada sewa.</p>
    </div>
    <a class="action-link" href="{{ route('admin.categories.create') }}">Tambah kategori</a>
</div>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<section class="panel">
    <form class="filter-form" method="GET" action="{{ route('admin.categories.index') }}">
        <div class="field">
            <label for="q">Cari</label>
            <input id="q" name="q" value="{{ request('q') }}" placeholder="Nama atau deskripsi kategori">
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
        </div>
        <button class="action-link" type="submit">Terapkan filter</button>
    </form>
</section>

<div class="table-wrap">
    <table>
        <thead>
            <tr><th>Kategori</th><th>Slug</th><th>Model</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td><strong>{{ $category->name }}</strong><br><span class="muted-text">{{ Str::limit($category->description, 90) }}</span></td>
                    <td>{{ $category->slug }}</td>
                    <td>{{ $category->bike_models_count }}</td>
                    <td><span class="badge {{ $category->status === 'active' ? '' : 'muted' }}">{{ $category->status === 'active' ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td><a class="secondary-link" href="{{ route('admin.categories.edit', $category) }}">Ubah</a></td>
                </tr>
            @empty
                <tr><td colspan="5">Kategori tidak ditemukan. Tambahkan kategori untuk mengelola armada.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $categories->links() }}</div>
@endsection
